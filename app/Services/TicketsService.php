<?php

namespace App\Services;

use App\Models\Ticket;
use App\Models\TicketResponse;
use App\Models\User;
use App\Enums\TicketStatus;
use App\Enums\TicketPriority;
use App\Enums\TicketCategory;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;
use App\Services\CloudinaryService;

class TicketsService
{
    /**
     * Create a new ticket
     */
    public function create(array $data): Ticket
    {
        try {
            $ticketData = [
                'title' => $data['title'],
                'content' => $data['content'],
                'user_id' => $data['userId'],
                'status' => $data['status'] ?? TicketStatus::ACIK,
                'priority' => $data['priority'] ?? TicketPriority::NORMAL,
                'category' => $data['category'] ?? TicketCategory::DIGER,
                'images' => $data['images'] ?? [],
                'documents' => $data['documents'] ?? [],
                'last_response_date' => $data['lastResponseDate'] ?? now(),
                'last_response_by_id' => $data['lastResponseById'] ?? null,
                'is_admin_responded' => $data['isAdminResponded'] ?? false,
                'closed_at' => isset($data['closedAt']) && $data['closedAt'] ? Carbon::parse($data['closedAt']) : null,
                'solved_at' => isset($data['solvedAt']) && $data['solvedAt'] ? Carbon::parse($data['solvedAt']) : null,
            ];

            return Ticket::create($ticketData);
        } catch (\Exception $e) {
            Log::error('Ticket oluşturulurken hata: ' . $e->getMessage());
            throw new \Exception('Ticket oluşturulurken hata oluştu: ' . $e->getMessage());
        }
    }

    /**
     * Update ticket with file uploads (merge with existing)
     */
    public function updateTicketWithFiles(string $id, array $data, array $files): Ticket
    {
        $ticket = $this->findOne($id);

        try {
            // Önce temel alanları güncelle
            $updatedTicket = $this->update($id, $data);

            if (!empty($files)) {
                $images = is_array($updatedTicket->images) ? $updatedTicket->images : [];
                $documents = is_array($updatedTicket->documents) ? $updatedTicket->documents : [];

                /** @var CloudinaryService $cloud */
                $cloud = app(CloudinaryService::class);

                $startIndex = max(count($images), count($documents));

                foreach ($files as $index => $file) {
                    if (str_starts_with($file->getMimeType(), 'image/')) {
                        // Upload image to Cloudinary
                        $res = $cloud->uploadTicketImage($file, (string) $updatedTicket->id, $startIndex + $index);
                        $images[] = [
                            'public_id' => $res['public_id'] ?? null,
                            'url' => $res['secure_url'] ?? ($res['url'] ?? null),
                            'secure_url' => $res['secure_url'] ?? null,
                            'width' => $res['width'] ?? null,
                            'height' => $res['height'] ?? null,
                            'format' => $res['format'] ?? null,
                            'resource_type' => $res['resource_type'] ?? 'image',
                            'bytes' => $res['bytes'] ?? null,
                            'name' => $file->getClientOriginalName(),
                            'type' => $file->getMimeType(),
                        ];
                    } else {
                        // Upload document to Cloudinary (raw)
                        $res = $cloud->uploadTicketDocument($file, (string) $updatedTicket->id, $startIndex + $index);
                        $documents[] = [
                            'public_id' => $res['public_id'] ?? null,
                            'url' => $res['secure_url'] ?? ($res['url'] ?? null),
                            'secure_url' => $res['secure_url'] ?? null,
                            'resource_type' => $res['resource_type'] ?? 'raw',
                            'bytes' => $res['bytes'] ?? null,
                            'name' => $file->getClientOriginalName(),
                            'type' => $file->getMimeType(),
                            'format' => $res['format'] ?? null,
                        ];
                    }
                }

                $updatedTicket->update([
                    'images' => $images,
                    'documents' => $documents,
                ]);
            }

            return $this->findOne($updatedTicket->id);
        } catch (\Exception $e) {
            Log::error('Dosyalı ticket güncellenirken hata: ' . $e->getMessage());
            throw new \Exception('Dosyalı ticket güncellenirken hata oluştu: ' . $e->getMessage());
        }
    }

    /**
     * Get all tickets with filters and pagination
     */
    public function findAll(array $filters = [], array $pagination = []): array
    {
        $page = $pagination['page'] ?? 1;
        $limit = min($pagination['limit'] ?? 10, 100); // Max 100
        $sortBy = $pagination['sortBy'] ?? 'created_at';
        $sortOrder = $pagination['sortOrder'] ?? 'desc';

        $query = Ticket::with(['user', 'lastResponseBy', 'responses.user']);

        // Apply filters
        if (!empty($filters['status'])) {
            $query->byStatus($filters['status']);
        }

        if (!empty($filters['priority'])) {
            $query->byPriority($filters['priority']);
        }

        if (!empty($filters['category'])) {
            $query->byCategory($filters['category']);
        }

        if (!empty($filters['userId'])) {
            $query->byUser($filters['userId']);
        }

        if (isset($filters['isAdminResponded'])) {
            $query->adminResponded($filters['isAdminResponded']);
        }

        if (!empty($filters['search'])) {
            $query->search($filters['search']);
        }

        if (!empty($filters['dateFrom']) || !empty($filters['dateTo'])) {
            $query->dateRange($filters['dateFrom'], $filters['dateTo']);
        }

        // Apply sorting
        $query->orderBy($sortBy, $sortOrder);

        // Get total count before pagination
        $total = $query->count();

        // Apply pagination
        $tickets = $query->skip(($page - 1) * $limit)
                        ->take($limit)
                        ->get();

        $totalPages = ceil($total / $limit);

        return [
            'tickets' => $tickets,
            'total' => $total,
            'totalPages' => $totalPages,
        ];
    }

    /**
     * Find ticket by ID
     */
    public function findOne(string $id): Ticket
    {
        $ticket = Ticket::with(['user', 'lastResponseBy', 'responses.user'])
                        ->find($id);

        if (!$ticket) {
            throw new \Exception('Ticket bulunamadı');
        }

        return $ticket;
    }

    /**
     * Update ticket
     */
    public function update(string $id, array $data): Ticket
    {
        $ticket = $this->findOne($id);

        try {
            $updateData = [];

            if (isset($data['title'])) $updateData['title'] = $data['title'];
            if (isset($data['content'])) $updateData['content'] = $data['content'];
            if (isset($data['userId'])) $updateData['user_id'] = $data['userId'];
            if (isset($data['status'])) $updateData['status'] = $data['status'];
            if (isset($data['priority'])) $updateData['priority'] = $data['priority'];
            if (isset($data['category'])) $updateData['category'] = $data['category'];
            if (isset($data['images'])) $updateData['images'] = $data['images'];
            if (isset($data['documents'])) $updateData['documents'] = $data['documents'];
            if (isset($data['lastResponseDate'])) $updateData['last_response_date'] = Carbon::parse($data['lastResponseDate']);
            if (isset($data['lastResponseById'])) $updateData['last_response_by_id'] = $data['lastResponseById'];
            if (isset($data['isAdminResponded'])) $updateData['is_admin_responded'] = $data['isAdminResponded'];

            // Handle status changes
            if (isset($data['status'])) {
                if ($data['status'] === TicketStatus::KAPATILDI && !$ticket->closed_at) {
                    $updateData['closed_at'] = now();
                }
                if ($data['status'] === TicketStatus::COZULDU && !$ticket->solved_at) {
                    $updateData['solved_at'] = now();
                }
            }

            if (isset($data['closedAt'])) {
                $updateData['closed_at'] = $data['closedAt'] ? Carbon::parse($data['closedAt']) : null;
            }
            if (isset($data['solvedAt'])) {
                $updateData['solved_at'] = $data['solvedAt'] ? Carbon::parse($data['solvedAt']) : null;
            }

            $ticket->update($updateData);
            return $this->findOne($id);
        } catch (\Exception $e) {
            Log::error('Ticket güncellenirken hata: ' . $e->getMessage());
            throw new \Exception('Ticket güncellenirken hata oluştu: ' . $e->getMessage());
        }
    }

    /**
     * Delete ticket
     */
    public function remove(string $id): void
    {
        $ticket = $this->findOne($id);
        $ticket->delete();
    }

    /**
     * Create ticket response
     */
    public function createResponse(array $data): TicketResponse
    {
        $ticket = $this->findOne($data['ticketId']);

        if ($ticket->status === TicketStatus::KAPATILDI) {
            throw new \Exception('Kapatılmış ticket\'a yanıt verilemez');
        }

        try {
            $responseData = [
                'ticket_id' => $data['ticketId'],
                'user_id' => $data['userId'],
                'content' => $data['content'],
                'images' => $data['images'] ?? [],
                'documents' => $data['documents'] ?? [],
                'is_admin_response' => $data['isAdminResponse'] ?? false,
            ];

            $response = TicketResponse::create($responseData);

            // Update ticket status if it's open
            if ($ticket->status === TicketStatus::ACIK) {
                $ticket->update(['status' => TicketStatus::ISLEMDE]);
            }

            return $response;
        } catch (\Exception $e) {
            Log::error('Yanıt oluşturulurken hata: ' . $e->getMessage());
            throw new \Exception('Yanıt oluşturulurken hata oluştu: ' . $e->getMessage());
        }
    }

    /**
     * Find response by ID
     */
    public function findResponse(string $id): TicketResponse
    {
        $response = TicketResponse::with(['ticket', 'user'])->find($id);

        if (!$response) {
            throw new \Exception('Yanıt bulunamadı');
        }

        return $response;
    }

    /**
     * Update response
     */
    public function updateResponse(string $id, array $data): TicketResponse
    {
        $response = $this->findResponse($id);

        try {
            $updateData = [];

            if (isset($data['ticketId'])) $updateData['ticket_id'] = $data['ticketId'];
            if (isset($data['userId'])) $updateData['user_id'] = $data['userId'];
            if (isset($data['content'])) $updateData['content'] = $data['content'];
            if (isset($data['images'])) $updateData['images'] = $data['images'];
            if (isset($data['documents'])) $updateData['documents'] = $data['documents'];
            if (isset($data['isAdminResponse'])) $updateData['is_admin_response'] = $data['isAdminResponse'];

            $response->update($updateData);
            return $this->findResponse($id);
        } catch (\Exception $e) {
            Log::error('Yanıt güncellenirken hata: ' . $e->getMessage());
            throw new \Exception('Yanıt güncellenirken hata oluştu: ' . $e->getMessage());
        }
    }

    /**
     * Delete response
     */
    public function removeResponse(string $id): void
    {
        $response = $this->findResponse($id);
        // Silmeden önce ilişikli dosyaları kaldır
        $this->deleteResponseFiles($response);
        $response->delete();
    }

    /**
     * Get tickets by user
     */
    public function getTicketsByUser(string $userId, array $filters = [], array $pagination = []): array
    {
        $filters['userId'] = $userId;
        return $this->findAll($filters, $pagination);
    }

    /**
     * Get ticket statistics
     */
    public function getTicketStats(): array
    {
        $total = Ticket::count();

        // Status statistics
        $statusStats = [];
        foreach (TicketStatus::cases() as $status) {
            $statusStats[$status->value] = Ticket::where('status', $status)->count();
        }

        // Priority statistics
        $priorityStats = [];
        foreach (TicketPriority::cases() as $priority) {
            $priorityStats[$priority->value] = Ticket::where('priority', $priority)->count();
        }

        // Category statistics
        $categoryStats = [];
        foreach (TicketCategory::cases() as $category) {
            $categoryStats[$category->value] = Ticket::where('category', $category)->count();
        }

        return [
            'total' => $total,
            'byStatus' => $statusStats,
            'byPriority' => $priorityStats,
            'byCategory' => $categoryStats,
        ];
    }

    /**
     * Close ticket
     */
    public function closeTicket(string $id): Ticket
    {
        return $this->update($id, [
            'status' => TicketStatus::KAPATILDI,
            'closedAt' => now()->toISOString()
        ]);
    }

    /**
     * Solve ticket
     */
    public function solveTicket(string $id): Ticket
    {
        return $this->update($id, [
            'status' => TicketStatus::COZULDU,
            'solvedAt' => now()->toISOString()
        ]);
    }

    /**
     * Reopen ticket
     */
    public function reopenTicket(string $id): Ticket
    {
        return $this->update($id, [
            'status' => TicketStatus::ACIK,
            'closedAt' => null,
            'solvedAt' => null
        ]);
    }

    /**
     * Create ticket with file uploads
     */
    public function createTicketWithFiles(array $data, array $files): Ticket
    {
        try {
            // First create the ticket
            $ticket = $this->create($data);

            if (!empty($files)) {
                $images = [];
                $documents = [];

                /** @var CloudinaryService $cloud */
                $cloud = app(CloudinaryService::class);

                foreach ($files as $index => $file) {
                    if (str_starts_with($file->getMimeType(), 'image/')) {
                        // Upload image to Cloudinary
                        $res = $cloud->uploadTicketImage($file, (string) $ticket->id, $index);
                        $images[] = [
                            'public_id' => $res['public_id'] ?? null,
                            'url' => $res['secure_url'] ?? ($res['url'] ?? null),
                            'secure_url' => $res['secure_url'] ?? null,
                            'width' => $res['width'] ?? null,
                            'height' => $res['height'] ?? null,
                            'format' => $res['format'] ?? null,
                            'resource_type' => $res['resource_type'] ?? 'image',
                            'bytes' => $res['bytes'] ?? null,
                            'name' => $file->getClientOriginalName(),
                            'type' => $file->getMimeType(),
                        ];
                    } else {
                        // Upload document to Cloudinary (raw)
                        $res = $cloud->uploadTicketDocument($file, (string) $ticket->id, $index);
                        $documents[] = [
                            'public_id' => $res['public_id'] ?? null,
                            'url' => $res['secure_url'] ?? ($res['url'] ?? null),
                            'secure_url' => $res['secure_url'] ?? null,
                            'resource_type' => $res['resource_type'] ?? 'raw',
                            'bytes' => $res['bytes'] ?? null,
                            'name' => $file->getClientOriginalName(),
                            'type' => $file->getMimeType(),
                            'format' => $res['format'] ?? null,
                        ];
                    }
                }

                // Update ticket with file information
                $updateData = [];
                if (!empty($images)) $updateData['images'] = $images;
                if (!empty($documents)) $updateData['documents'] = $documents;

                if (!empty($updateData)) {
                    $ticket->update($updateData);
                }
            }

            return $this->findOne($ticket->id);
        } catch (\Exception $e) {
            Log::error('Dosyalı ticket oluşturulurken hata: ' . $e->getMessage());
            throw new \Exception('Dosyalı ticket oluşturulurken hata oluştu: ' . $e->getMessage());
        }
    }

    /**
     * Create response with file uploads
     */
    public function createResponseWithFiles(array $data, array $files): TicketResponse
    {
        try {
            // First create the response
            $response = $this->createResponse($data);

            if (!empty($files)) {
                $images = [];
                $documents = [];

                /** @var CloudinaryService $cloud */
                $cloud = app(CloudinaryService::class);

                foreach ($files as $index => $file) {
                    if (str_starts_with($file->getMimeType(), 'image/')) {
                        // Upload response image to Cloudinary
                        $res = $cloud->uploadTicketResponseImage($file, (string) $response->id, $index);
                        $images[] = [
                            'public_id' => $res['public_id'] ?? null,
                            'url' => $res['secure_url'] ?? ($res['url'] ?? null),
                            'secure_url' => $res['secure_url'] ?? null,
                            'width' => $res['width'] ?? null,
                            'height' => $res['height'] ?? null,
                            'format' => $res['format'] ?? null,
                            'resource_type' => $res['resource_type'] ?? 'image',
                            'bytes' => $res['bytes'] ?? null,
                            'name' => $file->getClientOriginalName(),
                            'type' => $file->getMimeType(),
                        ];
                    } else {
                        // Upload response document to Cloudinary (raw)
                        $res = $cloud->uploadTicketResponseDocument($file, (string) $response->id, $index);
                        $documents[] = [
                            'public_id' => $res['public_id'] ?? null,
                            'url' => $res['secure_url'] ?? ($res['url'] ?? null),
                            'secure_url' => $res['secure_url'] ?? null,
                            'resource_type' => $res['resource_type'] ?? 'raw',
                            'bytes' => $res['bytes'] ?? null,
                            'name' => $file->getClientOriginalName(),
                            'type' => $file->getMimeType(),
                            'format' => $res['format'] ?? null,
                        ];
                    }
                }

                // Update response with file information
                $updateData = [];
                if (!empty($images)) $updateData['images'] = $images;
                if (!empty($documents)) $updateData['documents'] = $documents;

                if (!empty($updateData)) {
                    $response->update($updateData);
                }
            }

            return $this->findResponse($response->id);
        } catch (\Exception $e) {
            Log::error('Dosyalı yanıt oluşturulurken hata: ' . $e->getMessage());
            throw new \Exception('Dosyalı yanıt oluşturulurken hata oluştu: ' . $e->getMessage());
        }
    }

    /**
     * Remove ticket with files
     */
    public function removeWithFiles(string $id): void
    {
        $ticket = $this->findOne($id);

        // Delete ticket files
        $this->deleteTicketFiles($ticket);

        // Delete response files
        foreach ($ticket->responses as $response) {
            $this->deleteResponseFiles($response);
        }

        // Delete the ticket
        $ticket->delete();
    }

    /**
     * Delete ticket files from storage
     */
    private function deleteTicketFiles(Ticket $ticket): void
    {
        try {
            /** @var CloudinaryService $cloud */
            $cloud = app(CloudinaryService::class);

            if ($ticket->images) {
                foreach ($ticket->images as $image) {
                    if (!empty($image['public_id'])) {
                        try { $cloud->deleteFile($image['public_id']); } catch (\Exception $e) { Log::warning('Cloudinary image delete failed: ' . $e->getMessage()); }
                    } elseif (isset($image['path']) && Storage::disk('public')->exists($image['path'])) {
                        Storage::disk('public')->delete($image['path']);
                    }
                }
            }

            if ($ticket->documents) {
                foreach ($ticket->documents as $document) {
                    if (!empty($document['public_id'])) {
                        try { $cloud->deleteFile($document['public_id']); } catch (\Exception $e) { Log::warning('Cloudinary doc delete failed: ' . $e->getMessage()); }
                    } elseif (isset($document['path']) && Storage::disk('public')->exists($document['path'])) {
                        Storage::disk('public')->delete($document['path']);
                    }
                }
            }
        } catch (\Exception $e) {
            Log::warning('Ticket dosyaları silme uyarısı: ' . $e->getMessage());
        }
    }

    /**
     * Delete response files from storage
     */
    private function deleteResponseFiles(TicketResponse $response): void
    {
        try {
            /** @var CloudinaryService $cloud */
            $cloud = app(CloudinaryService::class);

            if ($response->images) {
                foreach ($response->images as $image) {
                    if (!empty($image['public_id'])) {
                        try { $cloud->deleteFile($image['public_id']); } catch (\Exception $e) { Log::warning('Cloudinary response image delete failed: ' . $e->getMessage()); }
                    } elseif (isset($image['path']) && Storage::disk('public')->exists($image['path'])) {
                        Storage::disk('public')->delete($image['path']);
                    }
                }
            }

            if ($response->documents) {
                foreach ($response->documents as $document) {
                    if (!empty($document['public_id'])) {
                        try { $cloud->deleteFile($document['public_id']); } catch (\Exception $e) { Log::warning('Cloudinary response doc delete failed: ' . $e->getMessage()); }
                    } elseif (isset($document['path']) && Storage::disk('public')->exists($document['path'])) {
                        Storage::disk('public')->delete($document['path']);
                    }
                }
            }
        } catch (\Exception $e) {
            Log::warning('Yanıt dosyaları silme uyarısı: ' . $e->getMessage());
        }
    }
}
