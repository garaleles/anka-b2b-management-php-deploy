<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RefundTransaction extends Model
{
    use HasFactory, HasUuids;

    // Enum definitions
    const TYPE_FULL = 'full';
    const TYPE_PARTIAL = 'partial';
    const TYPE_CANCELLATION = 'cancellation';
    
    const METHOD_CREDIT_CARD = 'credit_card';
    const METHOD_BANK_TRANSFER = 'bank_transfer';
    
    const STATUS_PENDING = 'pending';
    const STATUS_PROCESSING = 'processing';
    const STATUS_COMPLETED = 'completed';
    const STATUS_FAILED = 'failed';

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'order_id',
        'refund_number',
        'refund_type',
        'refund_method',
        'status',
        'amount',
        'payment_id',
        'iban',
        'account_number',
        'bank_name',
        'account_holder',
        'receipt_number',
        'transfer_date',
        'reason',
        'admin_notes',
        'processed_at',
        'completed_at',
    ];

    /**
     * The attributes that should be cast.
     */
    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'transfer_date' => 'date',
            'processed_at' => 'datetime',
            'completed_at' => 'datetime',
        ];
    }

    /**
     * Boot method to generate refund number.
     */
    protected static function boot()
    {
        parent::boot();
        
        static::creating(function ($refund) {
            if (!$refund->refund_number) {
                $refund->refund_number = $refund->generateRefundNumber();
            }
        });
    }

    /**
     * Get the order that owns the refund transaction.
     */
    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    /**
     * Generate unique refund number.
     */
    private function generateRefundNumber(): string
    {
        $date = new \DateTime();
        $year = $date->format('y');
        $month = $date->format('m');
        $day = $date->format('d');
        $timestamp = substr((string) time(), -4);
        
        return "RF{$year}{$month}{$day}{$timestamp}";
    }

    /**
     * Check if refund is completed.
     */
    public function isCompleted(): bool
    {
        return $this->status === self::STATUS_COMPLETED;
    }

    /**
     * Check if refund is pending.
     */
    public function isPending(): bool
    {
        return $this->status === self::STATUS_PENDING;
    }

    /**
     * Check if refund is processing.
     */
    public function isProcessing(): bool
    {
        return $this->status === self::STATUS_PROCESSING;
    }

    /**
     * Check if refund failed.
     */
    public function isFailed(): bool
    {
        return $this->status === self::STATUS_FAILED;
    }

    /**
     * Check if refund is full refund.
     */
    public function isFullRefund(): bool
    {
        return $this->refund_type === self::TYPE_FULL;
    }

    /**
     * Check if refund is partial refund.
     */
    public function isPartialRefund(): bool
    {
        return $this->refund_type === self::TYPE_PARTIAL;
    }

    /**
     * Check if refund method is bank transfer.
     */
    public function isBankTransfer(): bool
    {
        return $this->refund_method === self::METHOD_BANK_TRANSFER;
    }

    /**
     * Scope for completed refunds.
     */
    public function scopeCompleted($query)
    {
        return $query->where('status', self::STATUS_COMPLETED);
    }

    /**
     * Scope for pending refunds.
     */
    public function scopePending($query)
    {
        return $query->where('status', self::STATUS_PENDING);
    }

    /**
     * Scope for processing refunds.
     */
    public function scopeProcessing($query)
    {
        return $query->where('status', self::STATUS_PROCESSING);
    }
}
