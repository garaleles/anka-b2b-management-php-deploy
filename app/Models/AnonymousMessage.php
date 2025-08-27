<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Carbon\Carbon;

class AnonymousMessage extends Model
{
    use HasFactory, HasUuids;

    // Enum definitions for Message Status
    const STATUS_UNREAD = 'unread';
    const STATUS_READ = 'read';
    const STATUS_REPLIED = 'replied';
    const STATUS_CLOSED = 'closed';

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'name',
        'email',
        'phone',
        'subject',
        'message',
        'status',
        'admin_reply',
        'replied_at',
        'replied_by',
    ];

    /**
     * The attributes that should be cast.
     */
    protected function casts(): array
    {
        return [
            'replied_at' => 'datetime',
        ];
    }

    /**
     * Get the admin who replied to the message.
     */
    public function repliedByUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'replied_by');
    }

    /**
     * Get all available message statuses.
     */
    public static function getStatuses(): array
    {
        return [
            self::STATUS_UNREAD => 'Okunmadı',
            self::STATUS_READ => 'Okundu',
            self::STATUS_REPLIED => 'Yanıtlandı',
            self::STATUS_CLOSED => 'Kapatıldı',
        ];
    }

    /**
     * Get status label.
     */
    public function getStatusLabel(): string
    {
        $statuses = self::getStatuses();
        return $statuses[$this->status] ?? $this->status;
    }

    /**
     * Get status color for UI.
     */
    public function getStatusColor(): string
    {
        return match ($this->status) {
            self::STATUS_UNREAD => 'red',
            self::STATUS_READ => 'yellow',
            self::STATUS_REPLIED => 'green',
            self::STATUS_CLOSED => 'gray',
            default => 'gray',
        };
    }

    /**
     * Mark message as read.
     */
    public function markAsRead(): void
    {
        if ($this->status === self::STATUS_UNREAD) {
            $this->update(['status' => self::STATUS_READ]);
        }
    }

    /**
     * Reply to message.
     */
    public function reply(string $adminReply, string $adminId): void
    {
        $this->update([
            'admin_reply' => $adminReply,
            'replied_at' => Carbon::now(),
            'replied_by' => $adminId,
            'status' => self::STATUS_REPLIED,
        ]);
    }

    /**
     * Close message.
     */
    public function close(): void
    {
        $this->update(['status' => self::STATUS_CLOSED]);
    }

    /**
     * Reopen message.
     */
    public function reopen(): void
    {
        $this->update(['status' => self::STATUS_READ]);
    }

    /**
     * Check if message is unread.
     */
    public function isUnread(): bool
    {
        return $this->status === self::STATUS_UNREAD;
    }

    /**
     * Check if message is read.
     */
    public function isRead(): bool
    {
        return $this->status === self::STATUS_READ;
    }

    /**
     * Check if message is replied.
     */
    public function isReplied(): bool
    {
        return $this->status === self::STATUS_REPLIED;
    }

    /**
     * Check if message is closed.
     */
    public function isClosed(): bool
    {
        return $this->status === self::STATUS_CLOSED;
    }

    /**
     * Check if message has reply.
     */
    public function hasReply(): bool
    {
        return !empty($this->admin_reply);
    }

    /**
     * Get time ago format.
     */
    public function getTimeAgoAttribute(): string
    {
        return $this->created_at->diffForHumans();
    }

    /**
     * Get formatted created date.
     */
    public function getFormattedDateAttribute(): string
    {
        return $this->created_at->format('d.m.Y H:i');
    }

    /**
     * Get formatted replied date.
     */
    public function getFormattedRepliedDateAttribute(): ?string
    {
        return $this->replied_at?->format('d.m.Y H:i');
    }

    /**
     * Get message excerpt.
     */
    public function getExcerptAttribute(): string
    {
        return strlen($this->message) > 100 
            ? substr($this->message, 0, 97) . '...'
            : $this->message;
    }

    /**
     * Get contact info.
     */
    public function getContactInfoAttribute(): string
    {
        $contact = $this->name . ' (' . $this->email . ')';
        if ($this->phone) {
            $contact .= ' - ' . $this->phone;
        }
        return $contact;
    }

    /**
     * Scope for unread messages.
     */
    public function scopeUnread($query)
    {
        return $query->where('status', self::STATUS_UNREAD);
    }

    /**
     * Scope for read messages.
     */
    public function scopeRead($query)
    {
        return $query->where('status', self::STATUS_READ);
    }

    /**
     * Scope for replied messages.
     */
    public function scopeReplied($query)
    {
        return $query->where('status', self::STATUS_REPLIED);
    }

    /**
     * Scope for closed messages.
     */
    public function scopeClosed($query)
    {
        return $query->where('status', self::STATUS_CLOSED);
    }

    /**
     * Scope for open messages (not closed).
     */
    public function scopeOpen($query)
    {
        return $query->where('status', '!=', self::STATUS_CLOSED);
    }

    /**
     * Scope by status.
     */
    public function scopeByStatus($query, $status)
    {
        return $query->where('status', $status);
    }

    /**
     * Scope for recent messages.
     */
    public function scopeRecent($query, int $days = 7)
    {
        return $query->where('created_at', '>=', Carbon::now()->subDays($days));
    }

    /**
     * Scope ordered by created date.
     */
    public function scopeOrdered($query, string $direction = 'desc')
    {
        return $query->orderBy('created_at', $direction);
    }

    /**
     * Get statistics.
     */
    public static function getStatistics(): array
    {
        return [
            'total' => static::count(),
            'unread' => static::unread()->count(),
            'read' => static::read()->count(),
            'replied' => static::replied()->count(),
            'closed' => static::closed()->count(),
            'today' => static::whereDate('created_at', Carbon::today())->count(),
            'this_week' => static::where('created_at', '>=', Carbon::now()->startOfWeek())->count(),
            'this_month' => static::where('created_at', '>=', Carbon::now()->startOfMonth())->count(),
        ];
    }
}
