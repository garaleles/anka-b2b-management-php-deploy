<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Enums\TicketStatus;
use App\Enums\TicketPriority;
use App\Enums\TicketCategory;

class Ticket extends Model
{
    use HasUuids;

    protected $table = 'tickets';

    protected $fillable = [
        'title',
        'content',
        'user_id',
        'status',
        'priority',
        'category',
        'images',
        'documents',
        'last_response_date',
        'last_response_by_id',
        'is_admin_responded',
        'closed_at',
        'solved_at',
    ];

    protected $casts = [
        'status' => TicketStatus::class,
        'priority' => TicketPriority::class,
        'category' => TicketCategory::class,
        'images' => 'array',
        'documents' => 'array',
        'is_admin_responded' => 'boolean',
        'last_response_date' => 'datetime',
        'closed_at' => 'datetime',
        'solved_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public $incrementing = false;
    protected $keyType = 'string';

    // Relationships
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function lastResponseBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'last_response_by_id');
    }

    public function responses(): HasMany
    {
        return $this->hasMany(TicketResponse::class)->orderBy('created_at', 'asc');
    }

    // Scopes
    public function scopeByStatus($query, TicketStatus $status)
    {
        return $query->where('status', $status);
    }

    public function scopeByPriority($query, TicketPriority $priority)
    {
        return $query->where('priority', $priority);
    }

    public function scopeByCategory($query, TicketCategory $category)
    {
        return $query->where('category', $category);
    }

    public function scopeByUser($query, string $userId)
    {
        return $query->where('user_id', $userId);
    }

    public function scopeSearch($query, string $search)
    {
        return $query->where(function ($q) use ($search) {
            $q->where('title', 'LIKE', "%{$search}%")
              ->orWhere('content', 'LIKE', "%{$search}%");
        });
    }

    public function scopeAdminResponded($query, bool $isAdminResponded)
    {
        return $query->where('is_admin_responded', $isAdminResponded);
    }

    public function scopeDateRange($query, $dateFrom = null, $dateTo = null)
    {
        if ($dateFrom) {
            $query->where('created_at', '>=', $dateFrom);
        }
        if ($dateTo) {
            $query->where('created_at', '<=', $dateTo);
        }
        return $query;
    }

    // Helper methods
    public function isActive(): bool
    {
        return $this->status->isActive();
    }

    public function isClosed(): bool
    {
        return $this->status === TicketStatus::KAPATILDI;
    }

    public function isSolved(): bool
    {
        return $this->status === TicketStatus::COZULDU;
    }

    public function isOpen(): bool
    {
        return $this->status === TicketStatus::ACIK;
    }

    public function canReceiveResponses(): bool
    {
        return $this->status->isActive();
    }

    // Boot method to handle model events
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($ticket) {
            if (!$ticket->status) {
                $ticket->status = TicketStatus::ACIK;
            }
            if (!$ticket->priority) {
                $ticket->priority = TicketPriority::NORMAL;
            }
            if (!$ticket->category) {
                $ticket->category = TicketCategory::DIGER;
            }
            $ticket->last_response_date = now();
        });
    }
}
