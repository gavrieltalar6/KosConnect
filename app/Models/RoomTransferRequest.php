<?php

namespace App\Models;

use App\Enums\RoomTransferRequestStatus;
use Illuminate\Database\Eloquent\Model;

class RoomTransferRequest extends Model
{
    protected $table = 'room_transfer_requests';

    protected $fillable = [
        'tenant_id',
        'from_room_id',
        'to_room_id',
        'status',
        'reason',
        'rejection_reason',
        'move_date',
        'processed_by',
    ];

    protected $casts = [
        'status' => RoomTransferRequestStatus::class,
        'move_date' => 'date',
    ];

    public function tenant()
    {
        return $this->belongsTo(Tenant::class);
    }

    public function fromRoom()
    {
        return $this->belongsTo(Room::class, 'from_room_id');
    }

    public function toRoom()
    {
        return $this->belongsTo(Room::class, 'to_room_id');
    }

    public function processedBy()
    {
        return $this->belongsTo(User::class, 'processed_by');
    }
}
