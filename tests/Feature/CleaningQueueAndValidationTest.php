<?php

namespace Tests\Feature;

use App\Enums\CleaningScheduleStatus;
use App\Enums\PresenceStatus;
use App\Enums\Role;
use App\Enums\RoomStatus;
use App\Enums\TenantStatus;
use App\Models\CleaningSchedule;
use App\Models\Room;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class CleaningQueueAndValidationTest extends TestCase
{
    use RefreshDatabase;

    private function createPengurus(): User
    {
        return User::create([
            'name' => 'Pengurus Test',
            'email' => 'pengurus_' . uniqid() . '@test.com',
            'password' => Hash::make('password123'),
            'role' => Role::PENGURUS,
            'is_active' => true,
        ]);
    }

    private function createPenghuniWithRoom(string $roomNumber): array
    {
        $room = Room::create([
            'room_number' => $roomNumber,
            'floor' => 1,
            'monthly_price' => 750000,
            'status' => RoomStatus::OCCUPIED,
        ]);

        $user = User::create([
            'name' => 'Penghuni ' . $roomNumber,
            'email' => 'penghuni_' . uniqid() . '@test.com',
            'password' => Hash::make('password123'),
            'role' => Role::PENGGUNI,
            'is_active' => true,
        ]);

        $tenant = Tenant::create([
            'user_id' => $user->id,
            'room_id' => $room->id,
            'full_name' => 'Penghuni ' . $roomNumber,
            'phone' => '081234567890',
            'origin_address' => 'Jakarta',
            'guardian_phone' => '089876543210',
            'check_in_date' => now()->toDateString(),
            'due_day' => 10,
            'status' => TenantStatus::ACTIVE,
        ]);

        return [$user, $tenant, $room];
    }

    public function test_cleaning_booking_requires_at_least_20_minute_gap(): void
    {
        [$user1, $tenant1, $room1] = $this->createPenghuniWithRoom('K-01');
        [$user2] = $this->createPenghuniWithRoom('K-02');

        $targetDate = now()->addDay()->format('Y-m-d');

        // Pengajuan yang masih PENDING belum memblokir penghuni lain untuk memilih jam yang sama
        CleaningSchedule::create([
            'tenant_id' => $tenant1->id,
            'room_id' => $room1->id,
            'requested_date' => $targetDate,
            'requested_time' => '02:00',
            'presence_status' => PresenceStatus::OCCUPIED,
            'status' => CleaningScheduleStatus::PENDING,
        ]);

        $sameSlotWhilePending = $this->actingAs($user2)->post(route('penghuni.cleaning.store'), [
            'requested_date' => $targetDate,
            'requested_time' => '02:00',
            'presence_status' => 'occupied',
        ]);
        $sameSlotWhilePending->assertRedirect(route('penghuni.cleaning.index'));
        $sameSlotWhilePending->assertSessionHas('success');
        $this->assertDatabaseCount('cleaning_schedules', 2);

        // Setelah salah satu jadwal APPROVED, barulah berlaku jeda minimal 20 menit
        CleaningSchedule::where('tenant_id', $tenant1->id)->update([
            'status' => CleaningScheduleStatus::APPROVED,
        ]);

        // 02:19 (19 menit setelah 02:00 yang sudah approved) harus ditolak
        $tooSoon = $this->actingAs($user2)->post(route('penghuni.cleaning.store'), [
            'requested_date' => $targetDate,
            'requested_time' => '02:19',
            'presence_status' => 'occupied',
        ]);
        $tooSoon->assertSessionHas('error');
        $this->assertDatabaseCount('cleaning_schedules', 2);

        // 01:41 (19 menit sebelum 02:00 yang sudah approved) harus ditolak
        $tooCloseBefore = $this->actingAs($user2)->post(route('penghuni.cleaning.store'), [
            'requested_date' => $targetDate,
            'requested_time' => '01:41',
            'presence_status' => 'occupied',
        ]);
        $tooCloseBefore->assertSessionHas('error');
        $this->assertDatabaseCount('cleaning_schedules', 2);

        // 02:20 (tepat 20 menit setelah 02:00) harus diterima
        $exact20After = $this->actingAs($user2)->post(route('penghuni.cleaning.store'), [
            'requested_date' => $targetDate,
            'requested_time' => '02:20',
            'presence_status' => 'vacant',
        ]);
        $exact20After->assertRedirect(route('penghuni.cleaning.index'));
        $exact20After->assertSessionHas('success');
        $this->assertDatabaseCount('cleaning_schedules', 3);
    }

    public function test_pengurus_cleaning_index_and_report_support_filters(): void
    {
        $pengurus = $this->createPengurus();
        [$user1, $tenant1, $room1] = $this->createPenghuniWithRoom('K-03');

        CleaningSchedule::create([
            'tenant_id' => $tenant1->id,
            'room_id' => $room1->id,
            'requested_date' => now()->addDay()->format('Y-m-d'),
            'requested_time' => '09:00',
            'presence_status' => PresenceStatus::OCCUPIED,
            'status' => CleaningScheduleStatus::PENDING,
            'note' => 'Tolong sapu',
        ]);

        CleaningSchedule::create([
            'tenant_id' => $tenant1->id,
            'room_id' => $room1->id,
            'requested_date' => now()->subDay()->format('Y-m-d'),
            'requested_time' => '10:00',
            'presence_status' => PresenceStatus::VACANT,
            'status' => CleaningScheduleStatus::DONE,
            'note' => 'Sudah bersih',
        ]);

        $this->actingAs($pengurus)
            ->get(route('pengurus.cleaning.index', ['status' => 'pending', 'search' => 'K-03']))
            ->assertStatus(200)
            ->assertSee('Kamar K-03')
            ->assertSee('Tolong sapu');

        $this->actingAs($pengurus)
            ->get(route('pengurus.cleaning.report', ['status' => 'done', 'search' => 'Sudah bersih']))
            ->assertStatus(200)
            ->assertSee('Kamar K-03')
            ->assertSee('Sudah bersih');
    }

    public function test_phone_inputs_reject_non_numeric_values(): void
    {
        $pengurus = $this->createPengurus();
        [$penghuniUser] = $this->createPenghuniWithRoom('K-04');

        $createResponse = $this->actingAs($pengurus)->post(route('pemilik.tenants.store'), [
            'full_name' => 'Penghuni Invalid Phone',
            'email' => 'invalidphone@test.com',
            'password' => 'secret123',
            'password_confirmation' => 'secret123',
            'phone' => '0812abc345',
            'origin_address' => 'Bandung',
            'guardian_phone' => '0899-8877',
            'check_in_date' => now()->toDateString(),
            'due_day' => 10,
        ]);

        $createResponse->assertSessionHasErrors(['phone', 'guardian_phone']);

        $profileResponse = $this->actingAs($penghuniUser)->put(route('penghuni.profile.update'), [
            'name' => 'Penghuni K-04',
            'email' => $penghuniUser->email,
            'origin_address' => 'Jakarta',
            'guardian_phone' => '08abc123',
        ]);

        $profileResponse->assertSessionHasErrors(['guardian_phone']);
    }

    public function test_penghuni_dashboard_displays_room_number_and_cleaning_history_loads(): void
    {
        [$penghuniUser] = $this->createPenghuniWithRoom('K-09');

        $this->actingAs($penghuniUser)
            ->get(route('penghuni.dashboard'))
            ->assertStatus(200)
            ->assertSee('Kamar K-09');

        $this->actingAs($penghuniUser)
            ->get(route('penghuni.cleaning.index'))
            ->assertStatus(200)
            ->assertSee('Riwayat Pengajuan');
    }

    public function test_conflict_suggests_next_truly_available_slot_past_consecutive_bookings(): void
    {
        [$user1, $tenant1, $room1] = $this->createPenghuniWithRoom('K-10');
        [$user2, $tenant2, $room2] = $this->createPenghuniWithRoom('K-11');
        [$user3] = $this->createPenghuniWithRoom('K-12');

        $targetDate = now()->addDay()->format('Y-m-d');

        CleaningSchedule::create([
            'tenant_id' => $tenant1->id,
            'room_id' => $room1->id,
            'requested_date' => $targetDate,
            'requested_time' => '14:00',
            'presence_status' => PresenceStatus::OCCUPIED,
            'status' => CleaningScheduleStatus::APPROVED,
        ]);

        CleaningSchedule::create([
            'tenant_id' => $tenant2->id,
            'room_id' => $room2->id,
            'requested_date' => $targetDate,
            'requested_time' => '14:20',
            'presence_status' => PresenceStatus::VACANT,
            'status' => CleaningScheduleStatus::APPROVED,
        ]);

        // 14:04 bentrok dengan 14:00, dan karena 14:20 juga sudah terisi, sistem harus menyarankan 14:40 WIB
        $response = $this->actingAs($user3)->post(route('penghuni.cleaning.store'), [
            'requested_date' => $targetDate,
            'requested_time' => '14:04',
            'presence_status' => 'occupied',
        ]);

        $response->assertSessionHas('error');
        $this->assertStringContainsString('14:40 WIB', session('error'));
    }

    public function test_pemilik_can_view_and_update_pengurus_detail(): void
    {
        $pemilik = User::create([
            'name' => 'Pemilik Test',
            'email' => 'pemilik_' . uniqid() . '@test.com',
            'password' => Hash::make('password123'),
            'role' => Role::PEMILIK,
            'is_active' => true,
        ]);
        $pengurus = $this->createPengurus();

        $this->actingAs($pemilik)
            ->get(route('pemilik.pengurus.edit', $pengurus))
            ->assertStatus(200)
            ->assertSee('Perbarui Data Pengurus')
            ->assertSee($pengurus->email);

        $this->actingAs($pemilik)
            ->put(route('pemilik.pengurus.update', $pengurus), [
                'name' => 'Pengurus Updated',
                'email' => 'pengurus_updated@test.com',
                'is_active' => '0',
            ])
            ->assertRedirect(route('pemilik.pengurus.index'));

        $this->assertDatabaseHas('users', [
            'id' => $pengurus->id,
            'name' => 'Pengurus Updated',
            'email' => 'pengurus_updated@test.com',
            'is_active' => false,
        ]);
    }

    public function test_room_price_rejects_symbols_and_letters_with_custom_warning(): void
    {
        $pemilik = User::create([
            'name' => 'Pemilik Test',
            'email' => 'pemilik_' . uniqid() . '@test.com',
            'password' => Hash::make('password123'),
            'role' => Role::PEMILIK,
            'is_active' => true,
        ]);

        $room = Room::create([
            'room_number' => 'K-99',
            'floor' => 1,
            'monthly_price' => 500000,
            'status' => RoomStatus::AVAILABLE,
        ]);

        $response = $this->actingAs($pemilik)->put(route('pemilik.rooms.update', $room), [
            'room_number' => 'K-99',
            'floor' => '1',
            'monthly_price' => '500e-1',
            'status' => RoomStatus::AVAILABLE->value,
        ]);

        $response->assertSessionHasErrors([
            'monthly_price' => 'Kolom tidak boleh berisi simbol dan huruf.',
        ]);
    }

    public function test_reminders_damage_and_cleaning_pages_render_updated_filters(): void
    {
        $pemilik = User::create([
            'name' => 'Pemilik Filter',
            'email' => 'pemilik_filter_' . uniqid() . '@test.com',
            'password' => Hash::make('password123'),
            'role' => Role::PEMILIK,
            'is_active' => true,
        ]);

        $this->actingAs($pemilik)
            ->get(route('pengurus.reminders.index', ['reminder_status' => 'unpaid']))
            ->assertStatus(200)
            ->assertSee('Pengingat Nonaktif (0)')
            ->assertSee('Belum Lunas (0)')
            ->assertSee('Telegram Terhubung (0)');

        $this->actingAs($pemilik)
            ->get(route('pemilik.damage_reports.index'))
            ->assertStatus(200)
            ->assertSee('Dibatalkan (0)');

        $this->actingAs($pemilik)
            ->get(route('pemilik.cleaning_reports.index'))
            ->assertStatus(200)
            ->assertSee('Semua Status (0)');
    }

    public function test_paid_invoices_show_payment_detail_with_method_and_note(): void
    {
        $pemilik = User::create([
            'name' => 'Pemilik Invoice',
            'email' => 'pemilik_inv_' . uniqid() . '@test.com',
            'password' => Hash::make('password123'),
            'role' => Role::PEMILIK,
            'is_active' => true,
        ]);
        $pengurus = $this->createPengurus();
        [$penghuniUser, $tenant, $room] = $this->createPenghuniWithRoom('K-55');

        $invoice = \App\Models\Invoice::create([
            'tenant_id' => $tenant->id,
            'room_id' => $room->id,
            'period' => '2026-12',
            'amount' => 750000,
            'due_date' => now()->addDays(5)->toDateString(),
            'status' => \App\Enums\InvoiceStatus::PAID,
            'paid_at' => now(),
        ]);

        \App\Models\Payment::create([
            'invoice_id' => $invoice->id,
            'recorded_by' => $pengurus->id,
            'amount' => 750000,
            'paid_at' => now(),
            'method' => 'Transfer BCA',
            'note' => 'Sudah lunas via transfer',
        ]);

        $this->actingAs($pemilik)
            ->get(route('pemilik.invoices.index'))
            ->assertStatus(200)
            ->assertSee('Detail Pembayaran')
            ->assertSee('Transfer BCA')
            ->assertSee('Sudah lunas via transfer');

        $this->actingAs($penghuniUser)
            ->get(route('penghuni.invoices.index'))
            ->assertStatus(200)
            ->assertSee('Detail Pembayaran')
            ->assertSee('Transfer BCA')
            ->assertSee('Sudah lunas via transfer');
    }

    public function test_pengurus_can_reject_damage_report_and_it_appears_in_history_with_ditolak_status(): void
    {
        $pemilik = User::create([
            'name' => 'Pemilik Damage',
            'email' => 'pemilik_dmg_' . uniqid() . '@test.com',
            'password' => Hash::make('password123'),
            'role' => Role::PEMILIK,
            'is_active' => true,
        ]);
        $pengurus = $this->createPengurus();
        [$penghuniUser, $tenant, $room] = $this->createPenghuniWithRoom('K-77');

        $report = \App\Models\DamageReport::create([
            'tenant_id' => $tenant->id,
            'room_id' => $room->id,
            'title' => 'Lampu Teras Mati',
            'description' => 'Lampu depan redup',
            'location_type' => 'own_room',
            'status' => \App\Enums\DamageReportStatus::OPEN,
        ]);

        // Laporan aktif memiliki tombol Tolak
        $this->actingAs($pengurus)
            ->get(route('pengurus.damage_reports.index'))
            ->assertStatus(200)
            ->assertSee('Tolak');

        // Pengurus menolak laporan dengan alasan
        $this->actingAs($pengurus)
            ->put(route('pengurus.damage_reports.update', $report), [
                'status' => 'rejected',
                'rejection_reason' => 'Kerusakan tidak ditemukan saat dicek',
            ])
            ->assertRedirect(route('pengurus.damage_reports.index'));

        $this->assertDatabaseHas('damage_reports', [
            'id' => $report->id,
            'status' => 'rejected',
            'rejection_reason' => 'Kerusakan tidak ditemukan saat dicek',
        ]);

        // Muncul di Riwayat Kerusakan pengurus dengan status Ditolak
        $this->actingAs($pengurus)
            ->get(route('pengurus.damage_reports.history', ['status' => 'rejected']))
            ->assertStatus(200)
            ->assertSee('Lampu Teras Mati')
            ->assertSee('Ditolak');

        // Muncul juga di Riwayat Kerusakan pemilik & Laporan Kerusakan penghuni
        $this->actingAs($pemilik)
            ->get(route('pemilik.damage_reports.index', ['status' => 'rejected']))
            ->assertStatus(200)
            ->assertSee('Lampu Teras Mati')
            ->assertSee('Ditolak');

        $this->actingAs($penghuniUser)
            ->get(route('penghuni.damage_reports.index', ['status' => 'rejected']))
            ->assertStatus(200)
            ->assertSee('Lampu Teras Mati')
            ->assertSee('Ditolak');
    }
}
