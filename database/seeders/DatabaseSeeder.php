<?php

namespace Database\Seeders;

use App\Enums\InvoiceStatus;
use App\Enums\RoomStatus;
use App\Enums\Role;
use App\Models\Room;
use Database\Seeders\DamageReportSeeder;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            UserSeederWithCheck::class,
            RoomSeederWithCheck::class,
            TenantSeederWithCheck::class,
            InvoiceSeederWithCheck::class,
            DamageReportSeeder::class,
            OperationalDataSeeder::class,
        ]);

        Room::all()->each->syncOccupancyStatus();
    }
}