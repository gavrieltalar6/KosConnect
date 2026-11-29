<?php

namespace Database\Seeders;

use App\Models\CleaningSchedule;
use App\Models\RoomTransferRequest;
use App\Models\Tenant;
use App\Enums\CleaningScheduleStatus;
use App\Enums\PresenceStatus;
use App\Enums\RoomTransferRequestStatus;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class OperationalDataSeeder extends Seeder
{
    public function run()
    {
        // Get all tenants to associate data
        $tenants = Tenant::all();
        $admin = DB::table('users')->where('role', 'pemilik')->first();

        foreach ($tenants as $tenant) {
            // 1. Cleaning Schedules (3-4 per tenant)
            for ($i = 1; $i <= 3; $i++) {
                CleaningSchedule::create([
                    'tenant_id' => $tenant->id,
                    'room_id' => $tenant->room_id,
                    'requested_date' => now()->addDays(rand(1, 30)),
                    'requested_time' => sprintf('%02d:00', rand(8, 17)),
                    'presence_status' => rand(0, 1) ? PresenceStatus::OCCUPIED : PresenceStatus::VACANT,
                    'status' => $this->getRandomStatus(CleaningScheduleStatus::class),
                    'reviewed_by' => $admin?->id,
                    'note' => 'Permintaan kebersihan rutin #' . $i,
                ]);
            }

            // 2. Room Transfer Requests (1 per 2 tenants)
            if ($tenant->id % 2 == 0) {
                $targetRoom = DB::table('rooms')->where('status', 'available')->inRandomOrder()->first();
                if ($targetRoom) {
                    RoomTransferRequest::create([
                        'tenant_id' => $tenant->id,
                        'from_room_id' => $tenant->room_id,
                        'to_room_id' => $targetRoom->id,
                        'status' => $this->getRandomStatus(RoomTransferRequestStatus::class),
                        'reason' => 'Ingin suasana baru atau pindah lantai.',
                        'move_date' => now()->addDays(rand(7, 14)),
                        'processed_by' => $admin?->id,
                    ]);
                }
            }
        }
    }

    private function getRandomStatus($enumClass)
    {
        $cases = $enumClass::cases();
        return $cases[array_rand($cases)];
    }
}