<?php

namespace App\Models;

use App\Enums\CleaningScheduleStatus;
use App\Enums\PresenceStatus;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

class CleaningSchedule extends Model
{
    protected $table = 'cleaning_schedules';

    protected $fillable = [
    'tenant_id',
    'room_id',
    'requested_date',
    'requested_time',
    'presence_status',
    'status',
    'reviewed_by',
    'rescheduled_date',
    'rescheduled_time',
    'note',
    'rejection_reason',
    ];

    protected $casts = [
        'requested_date' => 'date',
        'status' => CleaningScheduleStatus::class,
        'presence_status' => PresenceStatus::class,
    ];

    public function tenant()
    {
        return $this->belongsTo(Tenant::class);
    }

    public function room()
    {
        return $this->belongsTo(Room::class);
    }

    public function reviewer()
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    /**
     * Ambil tanggal dan waktu efektif jadwal (menggunakan jadwal ulang bila status rescheduled).
     */
    public function effectiveDateTime(): Carbon
    {
        $isRescheduled = $this->status === CleaningScheduleStatus::RESCHEDULED
            && ! empty($this->rescheduled_date)
            && ! empty($this->rescheduled_time);

        $date = $isRescheduled
            ? Carbon::parse($this->rescheduled_date)->format('Y-m-d')
            : Carbon::parse($this->requested_date)->format('Y-m-d');

        $time = $isRescheduled
            ? substr((string) $this->rescheduled_time, 0, 5)
            : substr((string) $this->requested_time, 0, 5);

        return Carbon::createFromFormat('Y-m-d H:i', "{$date} {$time}");
    }

    /**
     * Cari jadwal aktif lain yang bentrok dalam jeda minimal (default 20 menit).
     */
    public static function findConflictingSchedule(
        string $date,
        string $time,
        array $statuses,
        ?int $excludeId = null,
        int $bufferMinutes = 20
    ): ?self {
        $targetDateTime = Carbon::createFromFormat(
            'Y-m-d H:i',
            Carbon::parse($date)->format('Y-m-d') . ' ' . substr($time, 0, 5)
        );

        $minDate = $targetDateTime->copy()->subDay()->toDateString();
        $maxDate = $targetDateTime->copy()->addDay()->toDateString();

        $candidates = static::query()
            ->whereIn('status', $statuses)
            ->when($excludeId, fn ($q) => $q->where('id', '!=', $excludeId))
            ->where(function ($q) use ($minDate, $maxDate) {
                $q->whereBetween('requested_date', [$minDate, $maxDate])
                    ->orWhereBetween('rescheduled_date', [$minDate, $maxDate]);
            })
            ->get();

        $bufferSeconds = $bufferMinutes * 60;

        foreach ($candidates as $candidate) {
            $existingDateTime = $candidate->effectiveDateTime();
            if (abs($existingDateTime->timestamp - $targetDateTime->timestamp) < $bufferSeconds) {
                return $candidate;
            }
        }

        return null;
    }

    /**
     * Cari slot waktu terdekat berikutnya yang benar-benar tersedia setelah melewati antrean berurutan.
     */
    public static function findNextAvailableTime(
        Carbon $fromDateTime,
        array $statuses,
        ?int $excludeId = null,
        int $bufferMinutes = 20
    ): Carbon {
        $candidate = $fromDateTime->copy()->addMinutes($bufferMinutes);

        for ($i = 0; $i < 200; $i++) {
            $conflict = static::findConflictingSchedule(
                $candidate->format('Y-m-d'),
                $candidate->format('H:i'),
                $statuses,
                $excludeId,
                $bufferMinutes
            );

            if (! $conflict) {
                break;
            }

            $next = $conflict->effectiveDateTime()->copy()->addMinutes($bufferMinutes);
            if ($next->lte($candidate)) {
                $candidate->addMinutes($bufferMinutes);
            } else {
                $candidate = $next;
            }
        }

        return $candidate;
    }
}
