<?php

namespace Database\Seeders;

use App\Models\DamageReport;
use App\Models\User;
use App\Enums\DamageReportStatus;
use Illuminate\Database\Seeder;

class DamageReportSeeder extends Seeder
{
    public function run()
    {
        // Assuming tenant 1 and default user (admin) exist
        $user = User::find(1);

        // Sample data: mix of kamar sendiri (own_room) and ruangan bersama (shared_area)
        DamageReport::create([
            'tenant_id' => 1,
            'room_id' => 1,
            'title' => 'Lampu tidak working',
            'description' => 'Lampu di kamar 101 tidak menyala',
            'location_type' => 'own_room',
            'shared_area_detail' => null,
            'status' => DamageReportStatus::OPEN->value,
            'handled_by' => $user->id,
            'resolved_at' => null,
        ]);

        DamageReport::create([
            'tenant_id' => 1,
            'room_id' => 1,
            'title' => 'Kerusakan pada AC',
            'description' => 'AC di ruang tamu tidak dingin',
            'location_type' => 'shared_area',
            'shared_area_detail' => 'Lantai 1 - Ruang Tamu',
            'status' => DamageReportStatus::RESOLVED->value,
            'handled_by' => $user->id,
            'resolved_at' => now(),
        ]);

        DamageReport::create([
            'tenant_id' => 1,
            'room_id' => 2,
            'title' => 'Cairan tumpah di lantai',
            'description' => 'Air minum tumpah di lantai kamar 205',
            'location_type' => 'own_room',
            'shared_area_detail' => null,
            'status' => DamageReportStatus::OPEN->value,
            'handled_by' => $user->id,
            'resolved_at' => null,
        ]);

        DamageReport::create([
            'tenant_id' => 1,
            'room_id' => 3,
            'title' => 'Jendela pecah',
            'description' => 'Jendela kamar 302 pecah karena angin',
            'location_type' => 'own_room',
            'shared_area_detail' => null,
            'status' => DamageReportStatus::RESOLVED->value,
            'handled_by' => $user->id,
            'resolved_at' => now(),
        ]);

        DamageReport::create([
            'tenant_id' => 1,
            'room_id' => 4,
            'title' => 'Kerusakan pada toilet',
            'description' => 'Toilet di ruang bersama 404 tidak menyaring',
            'location_type' => 'shared_area',
            'shared_area_detail' => 'Lantai 2 - Ruang Bersama',
            'status' => DamageReportStatus::OPEN->value,
            'handled_by' => $user->id,
            'resolved_at' => null,
        ]);

        DamageReport::create([
            'tenant_id' => 1,
            'room_id' => 5,
            'title' => 'Sistem listrik error',
            'description' => 'Listrik di kamar 501 berkering',
            'location_type' => 'own_room',
            'shared_area_detail' => null,
            'status' => DamageReportStatus::RESOLVED->value,
            'handled_by' => $user->id,
            'resolved_at' => now(),
        ]);
    }
}