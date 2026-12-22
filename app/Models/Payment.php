<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Payment extends Model
{
    public const METHODS = ['cash', 'online_transfer'];
    public const STATUSES = ['unpaid', 'pending_verification', 'paid', 'refunded'];

    protected $fillable = [
        'booking_id',
        'method',
        'amount',
        'status',
        'reference',
        'receipt_path',
        'paid_at',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'paid_at' => 'datetime',
    ];

    public function booking(): BelongsTo
    {
        return $this->belongsTo(Booking::class);
    }

    /** Admin may approve: cash is paid at pick-up, online transfer must be verified first */
    public function allowsApproval(): bool
    {
        return $this->method === 'cash' || $this->status === 'paid';
    }
}