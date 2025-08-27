<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Carbon\Carbon;

class Message extends Model
{
    use HasFactory, HasUuids;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'sender_id',
        'receiver_id',
        'content',
        'is_read',
        'timestamp',
    ];

    /**
     * The attributes that should be cast.
     */
    protected function casts(): array
    {
        return [
            'is_read' => 'boolean',
            'timestamp' => 'datetime',
        ];
    }

    /**
     * Boot method to set default timestamp.
     */
    protected static function boot()
    {
        parent::boot();
        
        static::creating(function ($message) {
            if (!$message->timestamp) {
                $message->timestamp = Carbon::now();
            }
        });
    }

    /**
     * Get the sender of the message.
     */
    public function sender(): BelongsTo
    {
        return $this->belongsTo(User::class, 'sender_id');
    }

    /**
     * Get the receiver of the message.
     */
    public function receiver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'receiver_id');
    }

    /**
     * Mark message as read.
     */
    public function markAsRead(): void
    {
        if (!$this->is_read) {
            $this->update(['is_read' => true]);
        }
    }

    /**
     * Mark message as unread.
     */
    public function markAsUnread(): void
    {
        if ($this->is_read) {
            $this->update(['is_read' => false]);
        }
    }

    /**
     * Check if message is read.
     */
    public function isRead(): bool
    {
        return $this->is_read;
    }

    /**
     * Check if message is unread.
     */
    public function isUnread(): bool
    {
        return !$this->is_read;
    }

    /**
     * Get time ago format.
     */
    public function getTimeAgoAttribute(): string
    {
        return $this->timestamp->diffForHumans();
    }

    /**
     * Get formatted timestamp.
     */
    public function getFormattedTimestampAttribute(): string
    {
        return $this->timestamp->format('d.m.Y H:i');
    }

    /**
     * Get conversation between two users.
     */
    public static function getConversation(string $user1Id, string $user2Id)
    {
        return static::where(function ($query) use ($user1Id, $user2Id) {
                        $query->where('sender_id', $user1Id)
                              ->where('receiver_id', $user2Id);
                    })
                    ->orWhere(function ($query) use ($user1Id, $user2Id) {
                        $query->where('sender_id', $user2Id)
                              ->where('receiver_id', $user1Id);
                    })
                    ->orderBy('timestamp')
                    ->get();
    }

    /**
     * Get user's conversations.
     */
    public static function getUserConversations(string $userId)
    {
        return static::where('sender_id', $userId)
                    ->orWhere('receiver_id', $userId)
                    ->with(['sender', 'receiver'])
                    ->orderBy('timestamp', 'desc')
                    ->get()
                    ->groupBy(function ($message) use ($userId) {
                        return $message->sender_id === $userId 
                            ? $message->receiver_id 
                            : $message->sender_id;
                    });
    }

    /**
     * Get unread message count for user.
     */
    public static function getUnreadCount(string $userId): int
    {
        return static::where('receiver_id', $userId)
                    ->where('is_read', false)
                    ->count();
    }

    /**
     * Mark all messages as read for user.
     */
    public static function markAllAsReadForUser(string $userId): void
    {
        static::where('receiver_id', $userId)
              ->where('is_read', false)
              ->update(['is_read' => true]);
    }

    /**
     * Send message between users.
     */
    public static function sendMessage(string $senderId, string $receiverId, string $content): self
    {
        return static::create([
            'sender_id' => $senderId,
            'receiver_id' => $receiverId,
            'content' => $content,
            'is_read' => false,
        ]);
    }

    /**
     * Scope for messages between specific users.
     */
    public function scopeBetweenUsers($query, $user1Id, $user2Id)
    {
        return $query->where(function ($query) use ($user1Id, $user2Id) {
                        $query->where('sender_id', $user1Id)
                              ->where('receiver_id', $user2Id);
                    })
                    ->orWhere(function ($query) use ($user1Id, $user2Id) {
                        $query->where('sender_id', $user2Id)
                              ->where('receiver_id', $user1Id);
                    });
    }

    /**
     * Scope for user's messages (sent or received).
     */
    public function scopeForUser($query, $userId)
    {
        return $query->where('sender_id', $userId)
                    ->orWhere('receiver_id', $userId);
    }

    /**
     * Scope for sent messages.
     */
    public function scopeSent($query, $userId)
    {
        return $query->where('sender_id', $userId);
    }

    /**
     * Scope for received messages.
     */
    public function scopeReceived($query, $userId)
    {
        return $query->where('receiver_id', $userId);
    }

    /**
     * Scope for read messages.
     */
    public function scopeRead($query)
    {
        return $query->where('is_read', true);
    }

    /**
     * Scope for unread messages.
     */
    public function scopeUnread($query)
    {
        return $query->where('is_read', false);
    }

    /**
     * Scope for recent messages.
     */
    public function scopeRecent($query, int $days = 7)
    {
        return $query->where('timestamp', '>=', Carbon::now()->subDays($days));
    }

    /**
     * Scope ordered by timestamp.
     */
    public function scopeOrdered($query, string $direction = 'desc')
    {
        return $query->orderBy('timestamp', $direction);
    }
}
