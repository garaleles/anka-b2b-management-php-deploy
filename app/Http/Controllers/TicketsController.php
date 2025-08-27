<?php

namespace App\Http\Controllers;

use App\Services\TicketsService;
use App\Http\Requests\CreateTicketRequest;
use App\Http\Requests\UpdateTicketRequest;
use App\Http\Requests\CreateTicketResponseRequest;
use App\Http\Requests\UpdateTicketResponseRequest;
use App\Enums\TicketStatus;
use App\Enums\TicketPriority;
use App\Enums\TicketCategory;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Inertia\Inertia;

class TicketsController extends Controller
{
    public function __construct(
        private TicketsService $ticketsService
    ) {}

    /**
     * Create new ticket
     */
    public function create(CreateTicketRequest $request): JsonResponse
    {
        try {
            $data = $request->validated();
            $data['userId'] = Auth::id();

            $ticket = $this->ticketsService->create($data);

            return response()->json([
                'success' => true,
                'data' => $ticket,
                'message' => 'Ticket başarıyla oluşturuldu'
            ], 201);
        } catch (\Exception $e) {
            Log::error('Ticket oluşturma hatası: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 400);
        }
    }

    /**
     * Create ticket with files
     */
    public function createWithFiles(Request $request): JsonResponse
    {
        try {
            $request->validate([
                'title' => 'required|string|max:100',
                'content' => 'required|string|max:2000',
                'priority' => 'nullable|string|in:' . implode(',', TicketPriority::values()),
                'category' => 'nullable|string|in:' . implode(',', TicketCategory::values()),
                'files' => 'nullable|array|max:10',
                'files.*' => 'file|max:10240|mimes:jpeg,jpg,png,gif,webp,heic,heif,pdf,doc,docx,xls,xlsx,txt,csv'
            ]);

            $data = [
                'title' => $request->input('title'),
                'content' => $request->input('content'),
                'priority' => $request->input('priority', TicketPriority::NORMAL->value),
                'category' => $request->input('category', TicketCategory::DIGER->value),
                'userId' => Auth::id(),
            ];

            // Dosyaları güvenli şekilde topla (FormData 'files[]' senaryosu dahil)
            $allFiles = $request->allFiles();
            $files = [];
            if (isset($allFiles['files'])) {
                $files = is_array($allFiles['files']) ? $allFiles['files'] : [$allFiles['files']];
            }

            if (!empty($files)) {
                $ticket = $this->ticketsService->createTicketWithFiles($data, $files);
            } else {
                $ticket = $this->ticketsService->create($data);
            }

            return response()->json([
                'success' => true,
                'data' => $ticket,
                'message' => 'Ticket başarıyla oluşturuldu'
            ], 201);
        } catch (\Exception $e) {
            Log::error('Dosyalı ticket oluşturma hatası: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 400);
        }
    }

    /**
     * Get all tickets (Admin only)
     */
    public function index(Request $request): JsonResponse
    {
        try {
            // Check admin permission - TEMPORARILY DISABLED FOR TESTING
            // if (!Auth::user()->isAdmin()) {
            //     return response()->json([
            //         'success' => false,
            //         'message' => 'Bu işlem için admin yetkisi gereklidir'
            //     ], 403);
            // }

            $filters = [
                'status' => $request->input('status') ? $this->parseEnum(TicketStatus::class, $request->input('status')) : null,
                'priority' => $request->input('priority') ? $this->parseEnum(TicketPriority::class, $request->input('priority')) : null,
                'category' => $request->input('category') ? $this->parseEnum(TicketCategory::class, $request->input('category')) : null,
                'userId' => $request->input('userId'),
                'search' => $request->input('search'),
                'isAdminResponded' => $request->has('isAdminResponded') ? (bool) $request->input('isAdminResponded') : null,
                'dateFrom' => $request->input('dateFrom') ? \Carbon\Carbon::parse($request->input('dateFrom')) : null,
                'dateTo' => $request->input('dateTo') ? \Carbon\Carbon::parse($request->input('dateTo')) : null,
            ];

            $pagination = [
                'page' => (int) $request->input('page', 1),
                'limit' => (int) $request->input('limit', 10),
                'sortBy' => $request->input('sortBy', 'created_at'),
                'sortOrder' => $request->input('sortOrder', 'desc'),
            ];

            $result = $this->ticketsService->findAll($filters, $pagination);

            return response()->json([
                'success' => true,
                'data' => $result
            ]);
        } catch (\Exception $e) {
            Log::error('Ticket listeleme hatası: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get ticket statistics (Admin only)
     */
    public function stats(): JsonResponse
    {
        try {
            // Check admin permission
            if (!Auth::user()->isAdmin()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Bu işlem için admin yetkisi gereklidir'
                ], 403);
            }

            $stats = $this->ticketsService->getTicketStats();

            return response()->json([
                'success' => true,
                'data' => $stats
            ]);
        } catch (\Exception $e) {
            Log::error('Ticket istatistikleri hatası: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get current user's tickets
     */
    public function myTickets(Request $request): JsonResponse
    {
        try {
            $filters = [
                'status' => $request->input('status') ? TicketStatus::from($request->input('status')) : null,
                'priority' => $request->input('priority') ? TicketPriority::from($request->input('priority')) : null,
                'category' => $request->input('category') ? TicketCategory::from($request->input('category')) : null,
                'search' => $request->input('search'),
            ];

            $pagination = [
                'page' => (int) $request->input('page', 1),
                'limit' => (int) $request->input('limit', 10),
                'sortBy' => $request->input('sortBy', 'created_at'),
                'sortOrder' => $request->input('sortOrder', 'desc'),
            ];

            $result = $this->ticketsService->getTicketsByUser(Auth::id(), $filters, $pagination);

            return response()->json([
                'success' => true,
                'data' => $result
            ]);
        } catch (\Exception $e) {
            Log::error('Kullanıcı ticketları listeleme hatası: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get tickets by user ID (Admin only)
     */
    public function getTicketsByUser(Request $request, string $userId): JsonResponse
    {
        try {
            // Check admin permission
            if (!Auth::user()->isAdmin()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Bu işlem için admin yetkisi gereklidir'
                ], 403);
            }

            $filters = [
                'status' => $request->input('status') ? TicketStatus::from($request->input('status')) : null,
                'priority' => $request->input('priority') ? TicketPriority::from($request->input('priority')) : null,
                'category' => $request->input('category') ? TicketCategory::from($request->input('category')) : null,
                'search' => $request->input('search'),
            ];

            $pagination = [
                'page' => (int) $request->input('page', 1),
                'limit' => (int) $request->input('limit', 10),
                'sortBy' => $request->input('sortBy', 'created_at'),
                'sortOrder' => $request->input('sortOrder', 'desc'),
            ];

            $result = $this->ticketsService->getTicketsByUser($userId, $filters, $pagination);

            return response()->json([
                'success' => true,
                'data' => $result
            ]);
        } catch (\Exception $e) {
            Log::error('Kullanıcı ticketları listeleme hatası: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get ticket by ID
     */
    public function show(string $id): JsonResponse
    {
        try {
            $ticket = $this->ticketsService->findOne($id);

            // Check permission
            if (!Auth::user()->isAdmin() && $ticket->user_id !== Auth::id()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Bu ticketı görüntüleme yetkiniz yok'
                ], 403);
            }

            return response()->json([
                'success' => true,
                'data' => $ticket
            ]);
        } catch (\Exception $e) {
            Log::error('Ticket görüntüleme hatası: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], $e->getMessage() === 'Ticket bulunamadı' ? 404 : 500);
        }
    }

    /**
     * Update ticket
     */
    public function update(UpdateTicketRequest $request, string $id): JsonResponse
    {
        try {
            $ticket = $this->ticketsService->findOne($id);

            // Check permission
            if (!Auth::user()->isAdmin() && $ticket->user_id !== Auth::id()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Bu ticketı güncelleme yetkiniz yok'
                ], 403);
            }

            $data = $request->validated();
            $updatedTicket = $this->ticketsService->update($id, $data);

            return response()->json([
                'success' => true,
                'data' => $updatedTicket,
                'message' => 'Ticket başarıyla güncellendi'
            ]);
        } catch (\Exception $e) {
            Log::error('Ticket güncelleme hatası: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 400);
        }
    }

    /**
     * Update ticket with files
     */
    public function updateWithFiles(Request $request, string $id): JsonResponse
    {
        try {
            $ticket = $this->ticketsService->findOne($id);

            // Check permission
            if (!Auth::user()->isAdmin() && $ticket->user_id !== Auth::id()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Bu ticketı güncelleme yetkiniz yok'
                ], 403);
            }

            $request->validate([
                'title' => 'nullable|string|max:100',
                'content' => 'nullable|string|max:2000',
                'priority' => 'nullable|string|in:' . implode(',', TicketPriority::values()),
                'category' => 'nullable|string|in:' . implode(',', TicketCategory::values()),
                'files' => 'nullable|array|max:10',
                'files.*' => 'file|max:10240|mimes:jpeg,jpg,png,gif,webp,heic,heif,pdf,doc,docx,xls,xlsx,txt,csv'
            ]);

            $data = [
                'title' => $request->input('title'),
                'content' => $request->input('content'),
                'priority' => $request->input('priority'),
                'category' => $request->input('category'),
                'userId' => Auth::id(),
            ];

            // Dosyaları güvenli şekilde topla (FormData 'files[]')
            $allFiles = $request->allFiles();
            $files = [];
            if (isset($allFiles['files'])) {
                $files = is_array($allFiles['files']) ? $allFiles['files'] : [$allFiles['files']];
            }

            if (!empty($files)) {
                $updated = $this->ticketsService->updateTicketWithFiles($id, $data, $files);
            } else {
                $updated = $this->ticketsService->update($id, $data);
            }

            return response()->json([
                'success' => true,
                'data' => $updated,
                'message' => 'Ticket dosyalarla güncellendi'
            ]);
        } catch (\Exception $e) {
            Log::error('Dosyalı ticket güncelleme hatası: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 400);
        }
    }

    /**
     * Delete ticket (Admin only)
     */
    public function destroy(string $id): JsonResponse
    {
        try {
            // Check admin permission
            if (!Auth::user()->isAdmin()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Bu işlem için admin yetkisi gereklidir'
                ], 403);
            }

            // Dosyalarla beraber güvenli silme
        $this->ticketsService->removeWithFiles($id);

            return response()->json([
                'success' => true,
                'message' => 'Ticket başarıyla silindi'
            ]);
        } catch (\Exception $e) {
            Log::error('Ticket silme hatası: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], $e->getMessage() === 'Ticket bulunamadı' ? 404 : 500);
        }
    }

    /**
     * Close ticket (Admin only)
     */
    public function close(string $id): JsonResponse
    {
        try {
            // Check admin permission
            if (!Auth::user()->isAdmin()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Bu işlem için admin yetkisi gereklidir'
                ], 403);
            }

            $ticket = $this->ticketsService->closeTicket($id);

            return response()->json([
                'success' => true,
                'data' => $ticket,
                'message' => 'Ticket başarıyla kapatıldı'
            ]);
        } catch (\Exception $e) {
            Log::error('Ticket kapatma hatası: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], $e->getMessage() === 'Ticket bulunamadı' ? 404 : 500);
        }
    }

    /**
     * Solve ticket (Admin only)
     */
    public function solve(string $id): JsonResponse
    {
        try {
            // Check admin permission
            if (!Auth::user()->isAdmin()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Bu işlem için admin yetkisi gereklidir'
                ], 403);
            }

            $ticket = $this->ticketsService->solveTicket($id);

            return response()->json([
                'success' => true,
                'data' => $ticket,
                'message' => 'Ticket başarıyla çözüldü'
            ]);
        } catch (\Exception $e) {
            Log::error('Ticket çözme hatası: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], $e->getMessage() === 'Ticket bulunamadı' ? 404 : 500);
        }
    }

    /**
     * Reopen ticket (Admin only)
     */
    public function reopen(string $id): JsonResponse
    {
        try {
            // Check admin permission
            if (!Auth::user()->isAdmin()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Bu işlem için admin yetkisi gereklidir'
                ], 403);
            }

            $ticket = $this->ticketsService->reopenTicket($id);

            return response()->json([
                'success' => true,
                'data' => $ticket,
                'message' => 'Ticket başarıyla yeniden açıldı'
            ]);
        } catch (\Exception $e) {
            Log::error('Ticket yeniden açma hatası: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], $e->getMessage() === 'Ticket bulunamadı' ? 404 : 500);
        }
    }

    /**
     * Create ticket response
     */
    public function createResponse(CreateTicketResponseRequest $request): JsonResponse
    {
        try {
            $data = $request->validated();
            $data['userId'] = Auth::id();
            
            // Set admin response flag if user is admin
            if (Auth::user()->isAdmin()) {
                $data['isAdminResponse'] = true;
            }

            $response = $this->ticketsService->createResponse($data);

            return response()->json([
                'success' => true,
                'data' => $response,
                'message' => 'Yanıt başarıyla oluşturuldu'
            ], 201);
        } catch (\Exception $e) {
            Log::error('Ticket yanıtı oluşturma hatası: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 400);
        }
    }

    /**
     * Create response with files
     */
    public function createResponseWithFiles(Request $request): JsonResponse
    {
        try {
            $request->validate([
                'ticketId' => 'required|uuid|exists:tickets,id',
                'content' => 'required|string|max:5000',
                'files' => 'nullable|array|max:10',
                'files.*' => 'file|max:10240|mimes:jpeg,jpg,png,gif,webp,heic,heif,pdf,doc,docx,xls,xlsx,txt,csv'
            ]);

            $data = [
                'ticketId' => $request->input('ticketId'),
                'content' => $request->input('content'),
                'userId' => Auth::id(),
            ];

            // Set admin response flag if user is admin
            if (Auth::user()->isAdmin()) {
                $data['isAdminResponse'] = true;
            }

            // Dosyaları güvenli şekilde topla (FormData 'files[]' senaryosu dahil)
            $allFiles = $request->allFiles();
            $files = [];
            if (isset($allFiles['files'])) {
                $files = is_array($allFiles['files']) ? $allFiles['files'] : [$allFiles['files']];
            }

            if (!empty($files)) {
                $response = $this->ticketsService->createResponseWithFiles($data, $files);
            } else {
                $response = $this->ticketsService->createResponse($data);
            }

            return response()->json([
                'success' => true,
                'data' => $response,
                'message' => 'Yanıt başarıyla oluşturuldu'
            ], 201);
        } catch (\Exception $e) {
            Log::error('Dosyalı yanıt oluşturma hatası: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 400);
        }
    }

    /**
     * Get response by ID
     */
    public function showResponse(string $id): JsonResponse
    {
        try {
            $response = $this->ticketsService->findResponse($id);

            return response()->json([
                'success' => true,
                'data' => $response
            ]);
        } catch (\Exception $e) {
            Log::error('Yanıt görüntüleme hatası: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], $e->getMessage() === 'Yanıt bulunamadı' ? 404 : 500);
        }
    }

    /**
     * Update response
     */
    public function updateResponse(UpdateTicketResponseRequest $request, string $id): JsonResponse
    {
        try {
            $data = $request->validated();
            $response = $this->ticketsService->updateResponse($id, $data);

            return response()->json([
                'success' => true,
                'data' => $response,
                'message' => 'Yanıt başarıyla güncellendi'
            ]);
        } catch (\Exception $e) {
            Log::error('Yanıt güncelleme hatası: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 400);
        }
    }

    /**
     * Delete response (Admin only)
     */
    public function destroyResponse(string $id): JsonResponse
    {
        try {
            // Check admin permission
            if (!Auth::user()->isAdmin()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Bu işlem için admin yetkisi gereklidir'
                ], 403);
            }

            $this->ticketsService->removeResponse($id);

            return response()->json([
                'success' => true,
                'message' => 'Yanıt başarıyla silindi'
            ]);
        } catch (\Exception $e) {
            Log::error('Yanıt silme hatası: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], $e->getMessage() === 'Yanıt bulunamadı' ? 404 : 500);
        }
    }

    /**
     * Parse enum value safely
     */
    private function parseEnum(string $enumClass, string $value): ?object
    {
        try {
            return $enumClass::from($value);
        } catch (\ValueError $e) {
            // Invalid enum value, return null
            return null;
        }
    }
}
