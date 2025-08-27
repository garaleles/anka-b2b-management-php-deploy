<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    use HasFactory, HasUuids;

    // Enum definitions
    const PAYMENT_METHOD_KREDI_KARTI = 'kredi_karti';
    const PAYMENT_METHOD_HAVALE = 'havale';
    const PAYMENT_METHOD_CARI_HESAP = 'cari_hesap';
    
    const STATUS_BEKLIYOR = 'bekliyor';
    const STATUS_HAZIRLANIYOR = 'hazirlaniyor';
    const STATUS_KARGOLANDI = 'kargolandi';
    const STATUS_TESLIM_EDILDI = 'teslim_edildi';
    const STATUS_IPTAL_EDILDI = 'iptal_edildi';
    const STATUS_IADE_EDILDI = 'iade_edildi';
    const STATUS_KISMI_IADE = 'kismi_iade';

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'order_number',
        'user_id',
        'shipping_address',
        'payment_method',
        'payment_result',
        'tax_price',
        'shipping_price',
        'subtotal',
        'total',
        'status',
        'is_paid',
        'paid_at',
        'is_delivered',
        'delivered_at',
        'notes',
        'cart_summary',
        'tracking_number',
        'cargo_company',
        'invoice_number',
        'return_reason',
        'returned_at',
        'refund_amount',
        'refunded_at',
        'is_deleted',
        'deleted_at',
        'delete_reason',
    ];

    /**
     * The attributes that should be cast.
     */
    protected function casts(): array
    {
        return [
            'shipping_address' => 'json',
            'payment_result' => 'json',
            'cart_summary' => 'json',
            'tax_price' => 'decimal:2',
            'shipping_price' => 'decimal:2',
            'subtotal' => 'decimal:2',
            'total' => 'decimal:2',
            'refund_amount' => 'decimal:2',
            'is_paid' => 'boolean',
            'is_delivered' => 'boolean',
            'is_deleted' => 'boolean',
            'paid_at' => 'datetime',
            'delivered_at' => 'datetime',
            'returned_at' => 'datetime',
            'refunded_at' => 'datetime',
            'deleted_at' => 'datetime',
        ];
    }

    /**
     * Boot method to generate order number.
     */
    protected static function boot()
    {
        parent::boot();
        
        static::creating(function ($order) {
            if (!$order->order_number) {
                $order->order_number = $order->generateOrderNumber();
            }
        });
    }

    /**
     * Get the user that owns the order.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the order items for the order.
     */
    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    /**
     * Get the refund transactions for the order.
     */
    public function refundTransactions(): HasMany
    {
        return $this->hasMany(RefundTransaction::class);
    }

    /**
     * Generate unique order number.
     */
    private function generateOrderNumber(): string
    {
        $date = new \DateTime();
        $year = $date->format('y');
        $month = $date->format('m');
        $day = $date->format('d');
        $timestamp = substr((string) time(), -4);
        
        return "TB{$year}{$month}{$day}{$timestamp}";
    }

    /**
     * Check if order is paid.
     */
    public function isPaid(): bool
    {
        return $this->is_paid;
    }

    /**
     * Check if order is delivered.
     */
    public function isDelivered(): bool
    {
        return $this->is_delivered;
    }

    /**
     * Check if order can be cancelled.
     */
    public function canBeCancelled(): bool
    {
        return in_array($this->status, [
            self::STATUS_BEKLIYOR,
            self::STATUS_HAZIRLANIYOR
        ]);
    }

    /**
     * Check if order can be returned.
     */
    public function canBeReturned(): bool
    {
        return $this->status === self::STATUS_TESLIM_EDILDI;
    }

    /**
     * Get total items count.
     */
    public function getTotalItemsAttribute(): int
    {
        return $this->orderItems->sum('quantity');
    }

    /**
     * Scope for active orders (not deleted).
     */
    public function scopeActive($query)
    {
        return $query->where('is_deleted', false);
    }

    /**
     * Scope for paid orders.
     */
    public function scopePaid($query)
    {
        return $query->where('is_paid', true);
    }

    /**
     * Scope for delivered orders.
     */
    public function scopeDelivered($query)
    {
        return $query->where('is_delivered', true);
    }
}
