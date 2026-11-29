<?php

namespace Database\Seeders;

use App\Enums\InvoiceStatus;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class InvoiceSeederWithCheck extends Seeder
{
    public function run(): void
    {
        $invoices = [
            [
                'tenant_id' => 1,
                'period' => '2024-01',
                'amount' => 500000.00,
                'due_date' => '2024-01-15',
                'status' => InvoiceStatus::UNPAID->value,
                'paid_at' => null,
            ],
            [
                'tenant_id' => 1,
                'period' => '2024-02',
                'amount' => 500000.00,
                'due_date' => '2024-02-15',
                'status' => InvoiceStatus::PAID->value,
                'paid_at' => '2024-02-10',
            ],
            [
                'tenant_id' => 2,
                'period' => '2024-01',
                'amount' => 550000.00,
                'due_date' => '2024-01-15',
                'status' => InvoiceStatus::UNPAID->value,
                'paid_at' => null,
            ],
            [
                'tenant_id' => 3,
                'period' => '2024-01',
                'amount' => 600000.00,
                'due_date' => '2024-01-15',
                'status' => InvoiceStatus::UNPAID->value,
                'paid_at' => null,
            ],
            [
                'tenant_id' => 4,
                'period' => '2024-01',
                'amount' => 600000.00,
                'due_date' => '2024-01-15',
                'status' => InvoiceStatus::UNPAID->value,
                'paid_at' => null,
            ],
            [
                'tenant_id' => 5,
                'period' => '2024-01',
                'amount' => 550000.00,
                'due_date' => '2024-01-15',
                'status' => InvoiceStatus::UNPAID->value,
                'paid_at' => null,
            ],
        ];

        foreach ($invoices as $invoice) {
            $period = trim($invoice['period']);
            if (!DB::table('invoices')
                    ->where('tenant_id', $invoice['tenant_id'])
                    ->where('period', $period)
                    ->exists()) {
                DB::table('invoices')->insert($invoice);
            }
        }
    }
}