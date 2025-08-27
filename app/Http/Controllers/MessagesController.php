<?php

namespace App\Http\Controllers;

use App\Http\Requests\CreateMessageRequest;
use App\Http\Requests\UpdateMessageRequest;
use App\Http\Requests\CreateAnonymousMessageRequest;
use App\Http\Requests\ReplyAnonymousMessageRequest;
use App\Services\MessagesService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;
use Inertia\Response;

class MessagesController extends Controller
{
    public function __construct(
        private MessagesService $messagesService
    ) {}

    public function create(CreateMessageRequest $request)
    {
        try {
            $data = $request->validated();
            // Kullanıcı kendi mesajını gönderebilir
            $data['sender_id'] = Auth::id();
            
            $message = $this->messagesService->create($data);

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'data' => $message,
                    'message' => 'Mesaj başarıyla gönderildi'
                ], 201);
            }

            return redirect()->back()->with('success', 'Mesaj başarıyla gönderildi');
        } catch (\Exception $e) {
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => $e->getMessage()
                ], 400);
            }

            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function index(Request $request)
    {
        // Admin kontrolü
        if (!Auth::user()->isAdmin()) {
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Bu işlem için yetkiniz bulunmamaktadır'
                ], 403);
            }
            abort(403);
        }

        try {
            $page = (int) $request->get('page', 1);
            $limit = (int) $request->get('limit', 20);
            $search = $request->get('search', '');
            $status = $request->get('status', '');
            $sortBy = $request->get('sortBy', 'created_at');
            $sortOrder = $request->get('sortOrder', 'desc');
            
            // Anonymous mesajları getir
            $result = $this->messagesService->findAllAnonymousMessages(
                $page,
                $limit,
                $status,
                $search,
                $sortBy,
                $sortOrder
            );

            $stats = $this->messagesService->getAnonymousMessageStats();

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'data' => $result,
                    'stats' => $stats
                ]);
            }

            return Inertia::render('Admin/Messages', [
                'messages' => $result,
                'stats' => $stats,
                'filters' => [
                    'search' => $search,
                    'status' => $status,
                    'page' => $page,
                    'limit' => $limit,
                    'sortBy' => $sortBy,
                    'sortOrder' => $sortOrder
                ]
            ]);
        } catch (\Exception $e) {
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => $e->getMessage()
                ], 400);
            }

            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function getUserConversations(Request $request)
    {
        try {
            $conversations = $this->messagesService->getUserConversations(Auth::id());

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'data' => $conversations
                ]);
            }

            return Inertia::render('Messages/Conversations', [
                'conversations' => $conversations
            ]);
        } catch (\Exception $e) {
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => $e->getMessage()
                ], 400);
            }

            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function getUnreadCount(Request $request)
    {
        try {
            $count = $this->messagesService->getUnreadCount(Auth::id());

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'data' => ['count' => $count]
                ]);
            }

            return response()->json(['count' => $count]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 400);
        }
    }

    public function getUnreadMessages(Request $request)
    {
        try {
            $messages = $this->messagesService->getUnreadMessages(Auth::id());

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'data' => $messages
                ]);
            }

            return Inertia::render('Messages/Unread', [
                'messages' => $messages
            ]);
        } catch (\Exception $e) {
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => $e->getMessage()
                ], 400);
            }

            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function getSentMessages(Request $request)
    {
        try {
            $page = (int) $request->get('page', 1);
            $limit = (int) $request->get('limit', 20);
            
            $result = $this->messagesService->getSentMessages(Auth::id(), $page, $limit);

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'data' => $result
                ]);
            }

            return Inertia::render('Messages/Sent', [
                'messages' => $result
            ]);
        } catch (\Exception $e) {
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => $e->getMessage()
                ], 400);
            }

            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function getReceivedMessages(Request $request)
    {
        try {
            $page = (int) $request->get('page', 1);
            $limit = (int) $request->get('limit', 20);
            
            $result = $this->messagesService->getReceivedMessages(Auth::id(), $page, $limit);

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'data' => $result
                ]);
            }

            return Inertia::render('Messages/Received', [
                'messages' => $result
            ]);
        } catch (\Exception $e) {
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => $e->getMessage()
                ], 400);
            }

            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function searchMessages(Request $request)
    {
        try {
            $searchTerm = $request->get('q');
            if (!$searchTerm || strlen(trim($searchTerm)) < 2) {
                throw new \Exception('Arama terimi en az 2 karakter olmalıdır');
            }

            $page = (int) $request->get('page', 1);
            $limit = (int) $request->get('limit', 20);
            
            $result = $this->messagesService->searchMessages(Auth::id(), trim($searchTerm), $page, $limit);

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'data' => $result
                ]);
            }

            return Inertia::render('Messages/Search', [
                'messages' => $result,
                'searchTerm' => $searchTerm
            ]);
        } catch (\Exception $e) {
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => $e->getMessage()
                ], 400);
            }

            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function getMessageStats(Request $request)
    {
        // Admin kontrolü
        if (!Auth::user()->isAdmin()) {
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Bu işlem için yetkiniz bulunmamaktadır'
                ], 403);
            }
            abort(403);
        }

        try {
            $stats = $this->messagesService->getMessageStats();

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'data' => $stats
                ]);
            }

            return Inertia::render('Messages/Stats', [
                'stats' => $stats
            ]);
        } catch (\Exception $e) {
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => $e->getMessage()
                ], 400);
            }

            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    // Anonim mesaj endpoint'leri
    public function createAnonymousMessage(CreateAnonymousMessageRequest $request)
    {
        try {
            $data = $request->validated();
            $message = $this->messagesService->createAnonymousMessage($data);

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'data' => $message,
                    'message' => 'Mesajınız başarıyla gönderildi'
                ], 201);
            }

            return redirect()->back()->with('success', 'Mesajınız başarıyla gönderildi');
        } catch (\Exception $e) {
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => $e->getMessage()
                ], 400);
            }

            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function findAllAnonymousMessages(Request $request)
    {
        // Admin kontrolü
        if (!Auth::user()->isAdmin()) {
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Bu işlem için yetkiniz bulunmamaktadır'
                ], 403);
            }
            abort(403);
        }

        try {
            $page = (int) $request->get('page', 1);
            $limit = (int) $request->get('limit', 25);
            $status = $request->get('status');
            $search = $request->get('search');
            $sortBy = $request->get('sortBy', 'created_at');
            $sortOrder = $request->get('sortOrder', 'desc');
            
            $result = $this->messagesService->findAllAnonymousMessages($page, $limit, $status, $search, $sortBy, $sortOrder);

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'data' => $result
                ]);
            }

            return Inertia::render('Admin/Messages', [
                'initialMessages' => $result['messages'],
                'initialPagination' => [
                    'current_page' => $result['current_page'],
                    'total_pages' => $result['total_pages'],
                    'total' => $result['total']
                ]
            ]);
        } catch (\Exception $e) {
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => $e->getMessage()
                ], 400);
            }

            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function getAnonymousMessageStats(Request $request)
    {
        // Admin kontrolü
        if (!Auth::user()->isAdmin()) {
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Bu işlem için yetkiniz bulunmamaktadır'
                ], 403);
            }
            abort(403);
        }

        try {
            $stats = $this->messagesService->getAnonymousMessageStats();

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'data' => $stats
                ]);
            }

            return response()->json($stats);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 400);
        }
    }

    public function findOneAnonymousMessage(Request $request, string $id)
    {
        // Admin kontrolü
        if (!Auth::user()->isAdmin()) {
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Bu işlem için yetkiniz bulunmamaktadır'
                ], 403);
            }
            abort(403);
        }

        try {
            $message = $this->messagesService->findOneAnonymousMessage($id);

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'data' => $message
                ]);
            }

            return Inertia::render('Messages/Anonymous/Show', [
                'message' => $message
            ]);
        } catch (\Exception $e) {
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => $e->getMessage()
                ], 404);
            }

            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function updateAnonymousMessageStatus(Request $request, string $id)
    {
        // Admin kontrolü
        if (!Auth::user()->isAdmin()) {
            return response()->json([
                'success' => false,
                'message' => 'Bu işlem için yetkiniz bulunmamaktadır'
            ], 403);
        }

        try {
            $status = $request->input('status');
            $message = $this->messagesService->updateAnonymousMessageStatus($id, $status);

            return response()->json([
                'success' => true,
                'data' => $message,
                'message' => 'Mesaj durumu güncellendi'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 400);
        }
    }

    public function replyToAnonymousMessage(ReplyAnonymousMessageRequest $request, string $id)
    {
        // Admin kontrolü
        if (!Auth::user()->isAdmin()) {
            return response()->json([
                'success' => false,
                'message' => 'Bu işlem için yetkiniz bulunmamaktadır'
            ], 403);
        }

        try {
            $data = $request->validated();
            $message = $this->messagesService->replyToAnonymousMessage($id, $data['reply'], Auth::id());

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'data' => $message,
                    'message' => 'Yanıt başarıyla gönderildi'
                ]);
            }

            return redirect()->back()->with('success', 'Yanıt başarıyla gönderildi');
        } catch (\Exception $e) {
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => $e->getMessage()
                ], 400);
            }

            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function deleteAnonymousMessage(Request $request, string $id)
    {
        // Admin kontrolü
        if (!Auth::user()->isAdmin()) {
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Bu işlem için yetkiniz bulunmamaktadır'
                ], 403);
            }
            abort(403);
        }

        try {
            $this->messagesService->deleteAnonymousMessage($id);

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Mesaj başarıyla silindi'
                ]);
            }

            return redirect()->back()->with('success', 'Mesaj başarıyla silindi');
        } catch (\Exception $e) {
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => $e->getMessage()
                ], 400);
            }

            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function getConversation(Request $request, string $otherUserId)
    {
        try {
            $page = (int) $request->get('page', 1);
            $limit = (int) $request->get('limit', 50);
            
            $result = $this->messagesService->getConversation(Auth::id(), $otherUserId, $page, $limit);

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'data' => $result
                ]);
            }

            return Inertia::render('Messages/Conversation', [
                'conversation' => $result,
                'otherUserId' => $otherUserId
            ]);
        } catch (\Exception $e) {
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => $e->getMessage()
                ], 400);
            }

            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function show(Request $request, string $id)
    {
        try {
            $message = $this->messagesService->findOne($id);
            $user = Auth::user();

            // Kullanıcı kendi gönderdiği veya aldığı mesajları görebilir, admin tüm mesajları görebilir
            if (!$user->isAdmin() && $message->sender_id !== $user->id && $message->receiver_id !== $user->id) {
                if ($request->expectsJson()) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Bu mesaja erişim yetkiniz bulunmamaktadır'
                    ], 403);
                }
                abort(403);
            }

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'data' => $message
                ]);
            }

            return Inertia::render('Messages/Show', [
                'message' => $message
            ]);
        } catch (\Exception $e) {
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => $e->getMessage()
                ], 404);
            }

            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function update(UpdateMessageRequest $request, string $id)
    {
        try {
            $message = $this->messagesService->findOne($id);
            $user = Auth::user();

            // Kullanıcı kendi gönderdiği mesajı veya admin tüm mesajları güncelleyebilir
            if (!$user->isAdmin() && $message->sender_id !== $user->id) {
                if ($request->expectsJson()) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Bu mesajı güncelleme yetkiniz bulunmamaktadır'
                    ], 403);
                }
                abort(403);
            }

            $data = $request->validated();
            
            // Normal kullanıcı kendi mesaj güncelleme işleminde senderId değiştiremez
            if (!$user->isAdmin()) {
                $data['sender_id'] = $user->id;
            }

            $updatedMessage = $this->messagesService->update($id, $data);

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'data' => $updatedMessage,
                    'message' => 'Mesaj başarıyla güncellendi'
                ]);
            }

            return redirect()->back()->with('success', 'Mesaj başarıyla güncellendi');
        } catch (\Exception $e) {
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => $e->getMessage()
                ], 400);
            }

            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function destroy(Request $request, string $id)
    {
        try {
            $message = $this->messagesService->findOne($id);
            $user = Auth::user();

            // Kullanıcı kendi gönderdiği mesajı veya admin tüm mesajları silebilir
            if (!$user->isAdmin() && $message->sender_id !== $user->id) {
                if ($request->expectsJson()) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Bu mesajı silme yetkiniz bulunmamaktadır'
                    ], 403);
                }
                abort(403);
            }

            $this->messagesService->remove($id);

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Mesaj başarıyla silindi'
                ]);
            }

            return redirect()->back()->with('success', 'Mesaj başarıyla silindi');
        } catch (\Exception $e) {
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => $e->getMessage()
                ], 400);
            }

            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function markAsRead(Request $request, string $id)
    {
        try {
            $message = $this->messagesService->findOne($id);
            $user = Auth::user();

            // Kullanıcı kendi aldığı mesajı okundu olarak işaretleyebilir
            if (!$user->isAdmin() && $message->receiver_id !== $user->id) {
                return response()->json([
                    'success' => false,
                    'message' => 'Bu mesajı okundu olarak işaretleme yetkiniz bulunmamaktadır'
                ], 403);
            }

            $updatedMessage = $this->messagesService->markAsRead($id);

            return response()->json([
                'success' => true,
                'data' => $updatedMessage,
                'message' => 'Mesaj okundu olarak işaretlendi'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 400);
        }
    }

    public function markAsUnread(Request $request, string $id)
    {
        try {
            $message = $this->messagesService->findOne($id);
            $user = Auth::user();

            // Kullanıcı kendi aldığı mesajı okunmadı olarak işaretleyebilir
            if (!$user->isAdmin() && $message->receiver_id !== $user->id) {
                return response()->json([
                    'success' => false,
                    'message' => 'Bu mesajı okunmadı olarak işaretleme yetkiniz bulunmamaktadır'
                ], 403);
            }

            $updatedMessage = $this->messagesService->markAsUnread($id);

            return response()->json([
                'success' => true,
                'data' => $updatedMessage,
                'message' => 'Mesaj okunmadı olarak işaretlendi'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 400);
        }
    }

    public function markConversationAsRead(Request $request, string $otherUserId)
    {
        try {
            $this->messagesService->markConversationAsRead(Auth::id(), $otherUserId);

            return response()->json([
                'success' => true,
                'message' => 'Konuşma okundu olarak işaretlendi'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 400);
        }
    }

    public function deleteConversation(Request $request, string $otherUserId)
    {
        try {
            $this->messagesService->deleteConversation(Auth::id(), $otherUserId);

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Konuşma başarıyla silindi'
                ]);
            }

            return redirect()->back()->with('success', 'Konuşma başarıyla silindi');
        } catch (\Exception $e) {
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => $e->getMessage()
                ], 400);
            }

            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }
}
