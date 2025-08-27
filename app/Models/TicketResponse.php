<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TicketResponse extends Model
{
    use HasUuids;

    protected $table = 'ticket_responses';

    protected $fillable = [
        'ticket_id',
        'user_id',
        'content',
        'images',
        'documents',
        'is_admin_response',
    ];

    protected $casts = [
        'images' => 'array',
        'documents' => 'array',
        'is_admin_response' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public $incrementing = false;
    protected $keyType = 'string';

    // Relationships
    public function ticket(): BelongsTo
    {
        return $this->belongsTo(Ticket::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // Scopes
    public function scopeAdminResponses($query)
    {
        return $query->where('is_admin_response', true);
    }

    public function scopeUserResponses($query)
    {
        return $query->where('is_admin_response', false);
    }

    // Helper methods
    public function isAdminResponse(): bool
    {
        return $this->is_admin_response;
    }

    public function isUserResponse(): bool
    {
        return !$this->is_admin_response;
    }

    // Boot method to handle model events
    protected static function boot()
    {
        parent::boot();

        static::created(function ($response) {
            // Update ticket's last response information
            $ticket = $response->ticket;
            if ($ticket) {
                $ticket->update([
                    'last_response_date' => $response->created_at,
                    'last_response_by_id' => $response->user_id,
                    'is_admin_responded' => $response->is_admin_response || $ticket->is_admin_responded,
                ]);
            }
        });
    }
}
