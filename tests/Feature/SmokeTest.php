<?php

namespace Tests\Feature;

use App\Models\Reservation;
use App\Models\Room;
use App\Models\User;
use App\Notifications\ReservationStatusChanged;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class SmokeTest extends TestCase
{
    use DatabaseTransactions;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seedTestData();
    }

    private function seedTestData(): void
    {
        $admin = User::firstOrCreate(
            ['email' => 'admin@febi.uinmybsk.ac.id'],
            [
                'name' => 'Administrator FEBI',
                'nim_nip' => '198001012005011001',
                'program_studi' => 'Dosen / Tendik',
                'phone' => '081150001001',
                'password' => 'password',
                'role' => 'admin',
                'is_active' => true,
            ]
        );

        $mahasiswa = User::firstOrCreate(
            ['email' => 'mahasiswa@febi.uinmybsk.ac.id'],
            [
                'name' => 'Ahmad Fathir',
                'nim_nip' => '220101010001',
                'program_studi' => 'Manajemen',
                'phone' => '081250002002',
                'password' => 'password',
                'role' => 'user',
                'is_active' => true,
            ]
        );

        $rizky = User::firstOrCreate(
            ['email' => 'rizky@febi.uinmybsk.ac.id'],
            [
                'name' => 'Muhammad Rizky',
                'nim_nip' => '220101010045',
                'program_studi' => 'Ekonomi Syariah',
                'phone' => '081250004004',
                'password' => 'password',
                'role' => 'user',
                'is_active' => true,
            ]
        );

        $rooms = [
            ['name' => 'Aula Utama FEBI', 'code' => 'AULA-01', 'location' => 'Gedung A · Lantai 1', 'capacity' => 200],
            ['name' => 'Ruang Rapat Dekan', 'code' => 'RPD-01', 'location' => 'Gedung A · Lantai 2', 'capacity' => 20],
            ['name' => 'Ruang Seminar FEBI', 'code' => 'SEM-01', 'location' => 'Gedung B · Lantai 1', 'capacity' => 60],
            ['name' => 'Laboratorium Komputer 1', 'code' => 'LAB-01', 'location' => 'Gedung B · Lantai 2', 'capacity' => 40],
            ['name' => 'Ruang Kelas B.101', 'code' => 'RKB-101', 'location' => 'Gedung B · Lantai 1', 'capacity' => 45],
            ['name' => 'Ruang Sidang Skripsi', 'code' => 'RSD-01', 'location' => 'Gedung A · Lantai 3', 'capacity' => 15],
            ['name' => 'Ruang Diskusi Mahasiswa', 'code' => 'RDM-01', 'location' => 'Gedung C · Lantai 1', 'capacity' => 25],
            ['name' => 'Auditorium Mini FEBI', 'code' => 'AUD-01', 'location' => 'Gedung C · Lantai 2', 'capacity' => 100],
        ];

        foreach ($rooms as $data) {
            Room::firstOrCreate(['code' => $data['code']], $data + [
                'facilities' => ['AC', 'WiFi'],
                'description' => 'Ruangan untuk pengujian otomatis.',
            ]);
        }

        $seminar = Room::where('code', 'SEM-01')->firstOrFail();
        $diskusi = Room::where('code', 'RDM-01')->firstOrFail();
        $lab = Room::where('code', 'LAB-01')->firstOrFail();

        Reservation::firstOrCreate(
            ['code' => 'RSV-FIX-CONFLICT'],
            [
                'user_id' => $mahasiswa->id,
                'room_id' => $seminar->id,
                'date' => today()->toDateString(),
                'start_time' => '08:00',
                'end_time' => '10:00',
                'participants' => 50,
                'purpose' => 'Seminar fixture untuk uji bentrok jadwal.',
                'status' => 'approved',
                'reviewed_by' => $admin->id,
                'reviewed_at' => now(),
            ]
        );

        Reservation::firstOrCreate(
            ['code' => 'RSV-FIX-PENDING-1'],
            [
                'user_id' => $mahasiswa->id,
                'room_id' => $diskusi->id,
                'date' => today()->addDays(5)->toDateString(),
                'start_time' => '09:00',
                'end_time' => '11:00',
                'participants' => 20,
                'purpose' => 'Rapat fixture untuk uji pembatalan.',
                'status' => 'pending',
            ]
        );

        Reservation::firstOrCreate(
            ['code' => 'RSV-FIX-PENDING-2'],
            [
                'user_id' => $rizky->id,
                'room_id' => $lab->id,
                'date' => today()->addDays(6)->toDateString(),
                'start_time' => '13:00',
                'end_time' => '15:00',
                'participants' => 20,
                'purpose' => 'Pelatihan fixture untuk uji persetujuan.',
                'status' => 'pending',
            ]
        );
    }

    private function admin(): User
    {
        return User::where('email', 'admin@febi.uinmybsk.ac.id')->firstOrFail();
    }

    private function mahasiswa(): User
    {
        return User::where('email', 'mahasiswa@febi.uinmybsk.ac.id')->firstOrFail();
    }

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get(route('dashboard'))->assertRedirect(route('login'));
        $this->get(route('rooms.index'))->assertRedirect(route('login'));
        $this->get(route('admin.dashboard'))->assertRedirect(route('login'));
    }

    public function test_public_pages_render(): void
    {
        $this->get(route('home'))->assertOk();
        $this->get(route('login'))->assertOk();
        $this->get(route('register'))->assertOk();
    }

    public function test_user_pages_render(): void
    {
        $user = $this->mahasiswa();

        $this->actingAs($user)->get(route('dashboard'))->assertOk();
        $this->actingAs($user)->get(route('rooms.index'))->assertOk();
        $this->actingAs($user)->get(route('rooms.index', ['capacity' => 20, 'facility' => 'AC']))->assertOk();
        $this->actingAs($user)->get(route('rooms.show', Room::first()))->assertOk();
        $this->actingAs($user)->get(route('schedule'))->assertOk();
        $this->actingAs($user)->get(route('reservations.index'))->assertOk();
        $this->actingAs($user)->get(route('reservations.create'))->assertOk();
        $this->actingAs($user)->get(route('reservations.show', Reservation::where('user_id', $user->id)->first()))->assertOk();
        $this->actingAs($user)->get(route('profile.edit'))->assertOk();
    }

    public function test_admin_pages_render(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)->get(route('admin.dashboard'))->assertOk();
        $this->actingAs($admin)->get(route('admin.reservations.index'))->assertOk();
        $this->actingAs($admin)->get(route('admin.reservations.index', ['status' => 'pending', 'q' => 'RSV']))->assertOk();
        $this->actingAs($admin)->get(route('admin.reservations.show', Reservation::first()))->assertOk();
        $this->actingAs($admin)->get(route('admin.rooms.index'))->assertOk();
        $this->actingAs($admin)->get(route('admin.rooms.index', ['status' => 'aktif']))->assertOk();
        $this->actingAs($admin)->get(route('admin.rooms.create'))->assertOk();
        $this->actingAs($admin)->get(route('admin.rooms.edit', Room::first()))->assertOk();
        $this->actingAs($admin)->get(route('admin.users.index'))->assertOk();
        $this->actingAs($admin)->get(route('admin.users.index', ['role' => 'admin']))->assertOk();
    }

    public function test_user_cannot_access_admin(): void
    {
        $this->actingAs($this->mahasiswa())->get(route('admin.dashboard'))->assertForbidden();
    }

    public function test_admin_can_manage_registrants(): void
    {
        $admin = $this->admin();
        $target = User::where('email', 'mahasiswa@febi.uinmybsk.ac.id')->firstOrFail();

        $this->actingAs($admin)->get(route('admin.users.show', $target))->assertOk();
        $this->actingAs($admin)->get(route('admin.users.edit', $target))->assertOk();
        $this->actingAs($admin)->get(route('admin.requesters.index'))->assertOk();
        $this->actingAs($admin)->get(route('admin.requesters.index', [
            'status' => 'pending',
            'q' => 'Ahmad',
            'program_studi' => 'Manajemen',
            'sort' => 'terbanyak',
        ]))->assertOk();
        $this->actingAs($admin)->get(route('admin.reservations.index', ['user_id' => $target->id]))->assertOk();

        $this->actingAs($admin)->put(route('admin.users.update', $target), [
            'name' => 'Ahmad Fathir Updated',
            'email' => $target->email,
            'nim_nip' => $target->nim_nip,
            'program_studi' => 'Sistem Informasi',
            'phone' => '081299990000',
            'role' => 'user',
            'is_active' => '1',
        ])->assertRedirect(route('admin.users.show', $target));

        $this->assertSame('Ahmad Fathir Updated', $target->fresh()->name);
        $this->assertSame('Sistem Informasi', $target->fresh()->program_studi);

        $this->actingAs($admin)->patch(route('admin.users.reset-password', $target), [
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
        ])->assertRedirect();

        $this->assertTrue(Hash::check('rahasia123', $target->fresh()->password));
    }

    public function test_admin_can_delete_registrant_but_not_self(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)->delete(route('admin.users.destroy', $admin))->assertForbidden();

        $temporary = User::create([
            'name' => 'Pendaftar Sementara',
            'email' => 'sementara@febi.uinmybsk.ac.id',
            'nim_nip' => '229999999999',
            'program_studi' => 'Sistem Informasi',
            'phone' => '081200000000',
            'password' => 'password',
            'role' => 'user',
        ]);

        $this->actingAs($admin)
            ->delete(route('admin.users.destroy', $temporary))
            ->assertRedirect(route('admin.users.index'));

        $this->assertDatabaseMissing('users', ['id' => $temporary->id]);
    }

    public function test_room_booking_rejects_conflict(): void
    {
        $user = $this->mahasiswa();
        $room = Room::where('code', 'SEM-01')->firstOrFail();

        $this->actingAs($user)
            ->from(route('reservations.create'))
            ->post(route('reservations.store'), [
                'room_id' => $room->id,
                'date' => today()->toDateString(),
                'start_time' => '08:30',
                'end_time' => '09:30',
                'participants' => 10,
                'purpose' => 'Uji validasi bentrok jadwal seminar.',
            ])
            ->assertRedirect(route('reservations.create'))
            ->assertSessionHasErrors('start_time');
    }

    public function test_room_booking_succeeds_for_free_slot(): void
    {
        $user = $this->mahasiswa();
        $room = Room::where('code', 'AULA-01')->firstOrFail();

        $this->actingAs($user)
            ->post(route('reservations.store'), [
                'room_id' => $room->id,
                'date' => today()->toDateString(),
                'start_time' => '15:00',
                'end_time' => '16:00',
                'participants' => 25,
                'purpose' => 'Uji pengajuan reservasi pada slot kosong.',
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('reservations', [
            'room_id' => $room->id,
            'status' => 'pending',
            'start_time' => '15:00',
        ]);
    }

    public function test_admin_can_approve_and_reject(): void
    {
        $admin = $this->admin();
        $pending = Reservation::where('status', 'pending')->firstOrFail();

        $this->actingAs($admin)
            ->post(route('admin.reservations.approve', $pending), ['admin_note' => 'Disetujui untuk kegiatan.'])
            ->assertRedirect();

        $this->assertSame('approved', $pending->fresh()->status);

        $pending2 = Reservation::where('status', 'pending')->firstOrFail();

        $this->actingAs($admin)
            ->post(route('admin.reservations.reject', $pending2), ['admin_note' => 'Jadwal tidak sesuai.'])
            ->assertRedirect();

        $this->assertSame('rejected', $pending2->fresh()->status);
    }

    public function test_status_change_sends_in_app_and_email_notifications(): void
    {
        Notification::fake();

        $admin = $this->admin();
        $reservation = Reservation::where('code', 'RSV-FIX-PENDING-2')->firstOrFail();

        $this->actingAs($admin)
            ->post(route('admin.reservations.approve', $reservation), ['admin_note' => 'Disetujui untuk kegiatan.'])
            ->assertRedirect();

        Notification::assertSentTo(
            $reservation->user,
            ReservationStatusChanged::class,
            fn (ReservationStatusChanged $notification, array $channels) => $channels === ['database']
                && $notification->status === 'approved'
        );

        Notification::assertSentTo(
            $reservation->user,
            ReservationStatusChanged::class,
            fn (ReservationStatusChanged $notification, array $channels) => $channels === ['mail']
                && $notification->status === 'approved'
        );
    }

    public function test_user_can_view_and_read_in_app_notifications(): void
    {
        $user = $this->mahasiswa();
        $reservation = Reservation::where('code', 'RSV-FIX-PENDING-1')->firstOrFail();

        $user->notify(new ReservationStatusChanged($reservation, 'pending', ['database']));

        $notification = $user->notifications()->firstOrFail();

        $this->actingAs($user)
            ->get(route('notifications.index'))
            ->assertOk()
            ->assertSee('Pengajuan Reservasi Diterima');

        $this->actingAs($user)
            ->post(route('notifications.read', $notification->id))
            ->assertRedirect(route('reservations.show', $reservation));

        $this->assertNotNull($notification->fresh()->read_at);

        $user->notify(new ReservationStatusChanged($reservation, 'approved', ['database']));

        $this->actingAs($user)
            ->post(route('notifications.read-all'))
            ->assertRedirect();

        $this->assertSame(0, $user->unreadNotifications()->count());
    }

    public function test_notification_email_view_renders(): void
    {
        $user = $this->mahasiswa();
        $reservation = Reservation::where('code', 'RSV-FIX-PENDING-1')->firstOrFail();

        $html = view('emails.reservation-status', [
            'reservation' => $reservation,
            'recipient' => $user,
            'status' => 'rejected',
            'statusLabel' => 'Ditolak',
            'url' => route('reservations.show', $reservation),
        ])->render();

        $this->assertStringContainsString('Reservasi Anda ditolak', $html);
        $this->assertStringContainsString($reservation->code, $html);
        $this->assertStringContainsString($reservation->room->name, $html);
    }

    public function test_user_can_cancel_future_reservation(): void
    {
        $user = $this->mahasiswa();
        $reservation = Reservation::where('user_id', $user->id)
            ->where('status', 'pending')
            ->whereDate('date', '>=', today())
            ->firstOrFail();

        $this->actingAs($user)
            ->post(route('reservations.cancel', $reservation))
            ->assertRedirect();

        $this->assertSame('cancelled', $reservation->fresh()->status);
    }

    public function test_admin_can_manage_rooms(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)->post(route('admin.rooms.store'), [
            'name' => 'Ruang Uji Otomatis',
            'code' => 'UJI-99',
            'location' => 'Gedung Uji · Lantai 9',
            'capacity' => 30,
            'facilities' => ['AC', 'WiFi', 'Proyektor'],
            'description' => 'Ruangan untuk pengujian otomatis.',
            'photo' => null,
            'is_active' => '1',
        ])->assertRedirect(route('admin.rooms.index'));

        $room = Room::where('code', 'UJI-99')->firstOrFail();
        $this->assertSame('ruang-uji-otomatis-uji-99', $room->slug);

        $this->actingAs($admin)->put(route('admin.rooms.update', $room), [
            'name' => 'Ruang Uji Otomatis Diperbarui',
            'code' => 'UJI-99',
            'location' => 'Gedung Uji · Lantai 8',
            'capacity' => 35,
            'facilities' => ['AC', 'WiFi'],
            'description' => 'Diperbarui.',
            'photo' => null,
            'is_active' => '1',
        ])->assertRedirect(route('admin.rooms.index'));

        $this->assertSame(35, $room->fresh()->capacity);

        $this->actingAs($admin)->patch(route('admin.rooms.toggle', $room))->assertRedirect();
        $this->assertFalse($room->fresh()->is_active);

        $this->actingAs($admin)->delete(route('admin.rooms.destroy', $room))->assertRedirect();
        $this->assertDatabaseMissing('rooms', ['id' => $room->id]);
    }

    public function test_admin_can_toggle_user(): void
    {
        $admin = $this->admin();
        $target = User::where('email', 'rizky@febi.uinmybsk.ac.id')->firstOrFail();
        $original = $target->is_active;

        $this->actingAs($admin)->patch(route('admin.users.toggle', $target))->assertRedirect();

        $this->assertNotSame($original, $target->fresh()->is_active);
    }

    public function test_profile_can_be_updated(): void
    {
        $user = $this->mahasiswa();

        $this->actingAs($user)->put(route('profile.update'), [
            'name' => 'Ahmad Fathir Updated',
            'email' => $user->email,
            'nim_nip' => $user->nim_nip,
            'program_studi' => $user->program_studi,
            'phone' => '081299999999',
        ])->assertRedirect();

        $this->assertSame('Ahmad Fathir Updated', $user->fresh()->name);
    }

    public function test_error_page_renders(): void
    {
        $this->get('/halaman-tidak-ada')->assertNotFound();
    }
}
