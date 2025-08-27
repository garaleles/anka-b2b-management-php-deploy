<?php

namespace App\Services;

use App\Models\Message;
use App\Models\AnonymousMessage;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;

class MessagesService
{
    public function create(array $data): Message
    {
        // Gönderen kontrolü
        $sender = User::find($data['sender_id']);
        if (!$sender) {
            throw new \Exception("Gönderen kullanıcı bulunamadı: {$data['sender_id']}");
        }

        // Alıcı kontrolü
        $receiver = User::find($data['receiver_id']);
        if (!$receiver) {
            throw new \Exception("Alıcı kullanıcı bulunamadı: {$data['receiver_id']}");
        }

        // Kendine mesaj gönderme kontrolü
        if ($data['sender_id'] === $data['receiver_id']) {
            throw new \Exception('Kendinize mesaj gönderemezsiniz');
        }

        $messageData = [
            'sender_id' => $data['sender_id'],
            'receiver_id' => $data['receiver_id'],
            'content' => $data['content'],
            'is_read' => $data['is_read'] ?? false,
            'timestamp' => isset($data['timestamp']) ? $data['timestamp'] : now(),
        ];

        return Message::create($messageData);
    }

    public function findAll(array $filters = [], int $page = 1, int $limit = 20): array
    {
        $query = Message::with(['sender', 'receiver']);

        // Filtreler
        if (!empty($filters['sender_id'])) {
            $query->where('sender_id', $filters['sender_id']);
        }

        if (!empty($filters['receiver_id'])) {
            $query->where('receiver_id', $filters['receiver_id']);
        }

        if (isset($filters['is_read'])) {
            $query->where('is_read', $filters['is_read']);
        }

        if (!empty($filters['conversation_with'])) {
            $userId = $filters['sender_id'] ?? $filters['receiver_id'];
            $query->where(function ($q) use ($userId, $filters) {
                $q->where(function ($subQ) use ($userId, $filters) {
                    $subQ->where('sender_id', $userId)
                         ->where('receiver_id', $filters['conversation_with']);
                })->orWhere(function ($subQ) use ($userId, $filters) {
                    $subQ->where('sender_id', $filters['conversation_with'])
                         ->where('receiver_id', $userId);
                });
            });
        }

        // Sıralama - En yeni mesajlar önce
        $query->orderBy('timestamp', 'desc');

        // Sayfalama
        $total = $query->count();
        $messages = $query->skip(($page - 1) * $limit)->take($limit)->get();
        $totalPages = ceil($total / $limit);

        return [
            'messages' => $messages,
            'total' => $total,
            'total_pages' => $totalPages
        ];
    }

    public function findOne(string $id): Message
    {
        $message = Message::with(['sender', 'receiver'])->find($id);

        if (!$message) {
            throw new \Exception("Mesaj bulunamadı: {$id}");
        }

        return $message;
    }

    public function getConversation(string $userId, string $otherUserId, int $page = 1, int $limit = 50): array
    {
        // Kullanıcı kontrolü
        $user = User::find($userId);
        $otherUser = User::find($otherUserId);

        if (!$user) {
            throw new \Exception("Kullanıcı bulunamadı: {$userId}");
        }
        if (!$otherUser) {
            throw new \Exception("Kullanıcı bulunamadı: {$otherUserId}");
        }

        $query = Message::with(['sender', 'receiver'])
            ->where(function ($q) use ($userId, $otherUserId) {
                $q->where(function ($subQ) use ($userId, $otherUserId) {
                    $subQ->where('sender_id', $userId)
                         ->where('receiver_id', $otherUserId);
                })->orWhere(function ($subQ) use ($userId, $otherUserId) {
                    $subQ->where('sender_id', $otherUserId)
                         ->where('receiver_id', $userId);
                });
            })
            ->orderBy('timestamp', 'desc');

        // Sayfalama
        $total = $query->count();
        $messages = $query->skip(($page - 1) * $limit)->take($limit)->get();
        $totalPages = ceil($total / $limit);

        return [
            'messages' => $messages->reverse()->values(),
            'total' => $total,
            'total_pages' => $totalPages
        ];
    }

    public function getUserConversations(string $userId): array
    {
        // Kullanıcı kontrolü
        $user = User::find($userId);
        if (!$user) {
            throw new \Exception("Kullanıcı bulunamadı: {$userId}");
        }

        // Kullanıcının mesajlaştığı tüm kullanıcıları bul
        $conversations = Message::with(['sender', 'receiver'])
            ->where('sender_id', $userId)
            ->orWhere('receiver_id', $userId)
            ->orderBy('timestamp', 'desc')
            ->get();

        // Benzersiz kullanıcıları ve son mesajları grupla
        $conversationMap = [];

        foreach ($conversations as $message) {
            $otherUser = $message->sender_id === $userId ? $message->receiver : $message->sender;
            $otherUserId = $otherUser->id;

            if (!isset($conversationMap[$otherUserId])) {
                // Bu kullanıcıyla okunmamış mesaj sayısını hesapla
                $unreadCount = Message::where('sender_id', $otherUserId)
                    ->where('receiver_id', $userId)
                    ->where('is_read', false)
                    ->count();

                $conversationMap[$otherUserId] = [
                    'user' => $otherUser,
                    'last_message' => $message,
                    'unread_count' => $unreadCount
                ];
            }
        }

        return array_values($conversationMap);
    }

    public function update(string $id, array $data): Message
    {
        $message = $this->findOne($id);

        // Gönderen değiştiriliyorsa kontrol et
        if (!empty($data['sender_id'])) {
            $sender = User::find($data['sender_id']);
            if (!$sender) {
                throw new \Exception("Gönderen kullanıcı bulunamadı: {$data['sender_id']}");
            }
        }

        // Alıcı değiştiriliyorsa kontrol et
        if (!empty($data['receiver_id'])) {
            $receiver = User::find($data['receiver_id']);
            if (!$receiver) {
                throw new \Exception("Alıcı kullanıcı bulunamadı: {$data['receiver_id']}");
            }
        }

        $updateData = array_filter($data, function($value) {
            return $value !== null;
        });

        if (isset($updateData['timestamp'])) {
            $updateData['timestamp'] = $updateData['timestamp'];
        }

        $message->update($updateData);
        return $message->fresh(['sender', 'receiver']);
    }

    public function remove(string $id): void
    {
        $message = $this->findOne($id);
        $message->delete();
    }

    public function markAsRead(string $id): Message
    {
        $message = $this->findOne($id);
        $message->update(['is_read' => true]);
        return $message->fresh(['sender', 'receiver']);
    }

    public function markAsUnread(string $id): Message
    {
        $message = $this->findOne($id);
        $message->update(['is_read' => false]);
        return $message->fresh(['sender', 'receiver']);
    }

    public function markConversationAsRead(string $userId, string $otherUserId): void
    {
        // Kullanıcı kontrolü
        $user = User::find($userId);
        $otherUser = User::find($otherUserId);

        if (!$user) {
            throw new \Exception("Kullanıcı bulunamadı: {$userId}");
        }
        if (!$otherUser) {
            throw new \Exception("Kullanıcı bulunamadı: {$otherUserId}");
        }

        // Diğer kullanıcıdan gelen okunmamış mesajları okundu olarak işaretle
        Message::where('sender_id', $otherUserId)
            ->where('receiver_id', $userId)
            ->where('is_read', false)
            ->update(['is_read' => true]);
    }

    public function getUnreadCount(string $userId): int
    {
        // Kullanıcı kontrolü
        $user = User::find($userId);
        if (!$user) {
            throw new \Exception("Kullanıcı bulunamadı: {$userId}");
        }

        return Message::where('receiver_id', $userId)
            ->where('is_read', false)
            ->count();
    }

    public function getUnreadMessages(string $userId): Collection
    {
        // Kullanıcı kontrolü
        $user = User::find($userId);
        if (!$user) {
            throw new \Exception("Kullanıcı bulunamadı: {$userId}");
        }

        return Message::with(['sender', 'receiver'])
            ->where('receiver_id', $userId)
            ->where('is_read', false)
            ->orderBy('timestamp', 'desc')
            ->get();
    }

    public function getSentMessages(string $userId, int $page = 1, int $limit = 20): array
    {
        // Kullanıcı kontrolü
        $user = User::find($userId);
        if (!$user) {
            throw new \Exception("Kullanıcı bulunamadı: {$userId}");
        }

        $query = Message::with(['sender', 'receiver'])
            ->where('sender_id', $userId)
            ->orderBy('timestamp', 'desc');

        // Sayfalama
        $total = $query->count();
        $messages = $query->skip(($page - 1) * $limit)->take($limit)->get();
        $totalPages = ceil($total / $limit);

        return [
            'messages' => $messages,
            'total' => $total,
            'total_pages' => $totalPages
        ];
    }

    public function getReceivedMessages(string $userId, int $page = 1, int $limit = 20): array
    {
        // Kullanıcı kontrolü
        $user = User::find($userId);
        if (!$user) {
            throw new \Exception("Kullanıcı bulunamadı: {$userId}");
        }

        $query = Message::with(['sender', 'receiver'])
            ->where('receiver_id', $userId)
            ->orderBy('timestamp', 'desc');

        // Sayfalama
        $total = $query->count();
        $messages = $query->skip(($page - 1) * $limit)->take($limit)->get();
        $totalPages = ceil($total / $limit);

        return [
            'messages' => $messages,
            'total' => $total,
            'total_pages' => $totalPages
        ];
    }

    public function deleteConversation(string $userId, string $otherUserId): void
    {
        // Kullanıcı kontrolü
        $user = User::find($userId);
        $otherUser = User::find($otherUserId);

        if (!$user) {
            throw new \Exception("Kullanıcı bulunamadı: {$userId}");
        }
        if (!$otherUser) {
            throw new \Exception("Kullanıcı bulunamadı: {$otherUserId}");
        }

        // İki kullanıcı arasındaki tüm mesajları sil
        Message::where(function ($q) use ($userId, $otherUserId) {
            $q->where('sender_id', $userId)->where('receiver_id', $otherUserId);
        })->orWhere(function ($q) use ($userId, $otherUserId) {
            $q->where('sender_id', $otherUserId)->where('receiver_id', $userId);
        })->delete();
    }

    public function searchMessages(string $userId, string $searchTerm, int $page = 1, int $limit = 20): array
    {
        // Kullanıcı kontrolü
        $user = User::find($userId);
        if (!$user) {
            throw new \Exception("Kullanıcı bulunamadı: {$userId}");
        }

        $query = Message::with(['sender', 'receiver'])
            ->where(function ($q) use ($userId) {
                $q->where('sender_id', $userId)->orWhere('receiver_id', $userId);
            })
            ->where('content', 'LIKE', "%{$searchTerm}%")
            ->orderBy('timestamp', 'desc');

        // Sayfalama
        $total = $query->count();
        $messages = $query->skip(($page - 1) * $limit)->take($limit)->get();
        $totalPages = ceil($total / $limit);

        return [
            'messages' => $messages,
            'total' => $total,
            'total_pages' => $totalPages
        ];
    }

    public function getMessageStats(): array
    {
        $totalMessages = Message::count();
        $totalUnreadMessages = Message::where('is_read', false)->count();
        
        $totalUsersQuery = DB::select('
            SELECT COUNT(DISTINCT user_id) as count FROM (
                SELECT sender_id as user_id FROM messages
                UNION
                SELECT receiver_id as user_id FROM messages
            ) as users
        ');
        
        $totalUsers = $totalUsersQuery[0]->count ?? 0;
        $averageMessagesPerUser = $totalUsers > 0 ? round($totalMessages / $totalUsers, 2) : 0;

        return [
            'total_messages' => $totalMessages,
            'total_unread_messages' => $totalUnreadMessages,
            'total_users' => $totalUsers,
            'average_messages_per_user' => $averageMessagesPerUser
        ];
    }

    // Anonim mesaj fonksiyonları
    public function createAnonymousMessage(array $data): AnonymousMessage
    {
        $anonymousMessage = AnonymousMessage::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'] ?? null,
            'subject' => $data['subject'],
            'message' => $data['message'],
            'status' => 'unread',
        ]);

        // Admin'e yeni mesaj bildirimi gönder (asenkron - ana işlemi etkilemesin)
        // TODO: Email service implementation
        
        return $anonymousMessage;
    }

    public function findAllAnonymousMessages(int $page = 1, int $limit = 20, ?string $status = null, ?string $search = null, string $sortBy = 'created_at', string $sortOrder = 'desc'): array
    {
        $query = AnonymousMessage::query();

        // Status filtresi
        if ($status) {
            $query->where('status', $status);
        }

        // Arama filtresi
        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'LIKE', "%{$search}%")
                  ->orWhere('email', 'LIKE', "%{$search}%")
                  ->orWhere('subject', 'LIKE', "%{$search}%")
                  ->orWhere('message', 'LIKE', "%{$search}%");
            });
        }

        // Sıralama
        $allowedSortFields = ['created_at', 'name', 'subject', 'status', 'email'];
        $allowedSortOrders = ['asc', 'desc'];
        
        if (!in_array($sortBy, $allowedSortFields)) {
            $sortBy = 'created_at';
        }
        
        if (!in_array($sortOrder, $allowedSortOrders)) {
            $sortOrder = 'desc';
        }

        $query->orderBy($sortBy, $sortOrder);

        // Sayfalama için toplam sayıyı al
        $total = $query->count();
        
        // Sayfalama
        $messages = $query->skip(($page - 1) * $limit)->take($limit)->get();
        $totalPages = ceil($total / $limit);

        return [
            'messages' => $messages,
            'total' => $total,
            'total_pages' => $totalPages,
            'current_page' => $page,
            'per_page' => $limit
        ];
    }

    public function findOneAnonymousMessage(string $id): AnonymousMessage
    {
        $message = AnonymousMessage::find($id);

        if (!$message) {
            throw new \Exception("Anonim mesaj bulunamadı: {$id}");
        }

        return $message;
    }

    public function updateAnonymousMessageStatus(string $id, string $status): AnonymousMessage
    {
        $message = $this->findOneAnonymousMessage($id);
        $message->update(['status' => $status]);
        return $message->fresh();
    }

    public function replyToAnonymousMessage(string $id, string $reply, string $adminUserId): AnonymousMessage
    {
        $message = $this->findOneAnonymousMessage($id);

        $message->update([
            'admin_reply' => $reply,
            'replied_at' => now(),
            'replied_by' => $adminUserId,
            'status' => 'replied'
        ]);

        // Müşteriye yanıt e-postası gönder
        try {
            $this->sendReplyEmail($message);
        } catch (\Exception $e) {
            // E-posta gönderimi başarısız olsa bile ana işlemi etkilemesin
            \Log::error('Reply email failed', [
                'message_id' => $message->id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
        }

        return $message->fresh();
    }

    public function deleteAnonymousMessage(string $id): void
    {
        $message = $this->findOneAnonymousMessage($id);
        $message->delete();
    }

    public function getAnonymousMessageStats(): array
    {
        return [
            'total' => AnonymousMessage::count(),
            'unread' => AnonymousMessage::where('status', 'unread')->count(),
            'read' => AnonymousMessage::where('status', 'read')->count(),
            'replied' => AnonymousMessage::where('status', 'replied')->count(),
            'closed' => AnonymousMessage::where('status', 'closed')->count(),
        ];
    }

    /**
     * Send reply email to anonymous message sender
     */
    private function sendReplyEmail(AnonymousMessage $message): void
    {
        try {
            $subject = "Re: {$message->subject}";
            $body = "
Merhaba {$message->name},

Bizimle paylaştığınız mesajınıza yanıtımız:

{$message->admin_reply}

---
Orijinal Mesajınız:
{$message->message}

---
Bu e-posta otomatik olarak gönderilmiştir.
İyi günler,
" . config('app.name') . "";

            Mail::raw($body, function ($mail) use ($message, $subject) {
                $mail->to($message->email, $message->name)
                     ->subject($subject);
            });

            \Log::info('Reply email sent successfully', [
                'message_id' => $message->id,
                'email' => $message->email
            ]);

        } catch (\Exception $e) {
            \Log::error('Failed to send reply email', [
                'message_id' => $message->id,
                'email' => $message->email,
                'error' => $e->getMessage()
            ]);
            throw $e;
        }
    }
}
