<?php

namespace App\Services;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\RefundTransaction;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Exception;

class OrdersService
{
    /**
     * Create a new order with stock validation.
     */
    public function create(array $data, string $userId): Order
    {
        return DB::transaction(function () use ($data, $userId) {
            // Validate stock availability
            $this->validateStock($data['order_items']);

            // Calculate totals (fallback if not provided)
            $totals = $this->calculateOrderTotals($data['order_items']);

            // Create order
            $order = Order::create([
                'user_id' => $userId,
                'shipping_address' => $data['shipping_address'],
                'payment_method' => $data['payment_method'],
                'payment_result' => $data['payment_result'] ?? null,
                'tax_price' => $data['tax_price'] ?? $totals['tax_price'],
                'shipping_price' => $data['shipping_price'] ?? 0,
                'subtotal' => $data['subtotal'] ?? $totals['subtotal'],
                'total' => $data['total'] ?? $totals['total'],
                'status' => $data['status'] ?? Order::STATUS_BEKLIYOR,
                'is_paid' => $data['is_paid'] ?? false,
                'paid_at' => $data['paid_at'] ?? null,
                'is_delivered' => $data['is_delivered'] ?? false,
                'delivered_at' => $data['delivered_at'] ?? null,
                'notes' => $data['notes'] ?? null,
                'cart_summary' => $data['cart_summary'] ?? null,
                'tracking_number' => $data['tracking_number'] ?? null,
                'invoice_number' => $data['invoice_number'] ?? null,
            ]);

            // Create order items
            foreach ($data['order_items'] as $itemData) {
                $product = Product::with('images')->findOrFail($itemData['product_id']);
                
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $product->id,
                    'name' => $product->name,
                    'price' => $product->price,
                    'quantity' => $itemData['quantity'],
                    'image' => $product->main_image,
                ]);

                // Update product stock
                $product->decrement('stock', $itemData['quantity']);
            }

            // Send order confirmation email
            $this->sendOrderConfirmationEmail($order);

            Log::info('Sipariş oluşturuldu', ['order_id' => $order->id, 'user_id' => $userId]);

            return $order->load(['orderItems.product', 'user']);
        });
    }

    /**
     * Find all orders with filtering and pagination.
     */
    public function findAll(array $filters = [], array $sortOptions = [], int $page = 1, int $limit = 10): array
    {
        $query = Order::with(['orderItems.product', 'user', 'refundTransactions'])
            ->active();

        // Apply filters
        $query = $this->applyFilters($query, $filters);

        // Apply sorting
        $query = $this->applySorting($query, $sortOptions);

        // Get paginated results
        $orders = $query->paginate($limit, ['*'], 'page', $page);

        return [
            'data' => $orders->items(),
            'total' => $orders->total(),
            'current_page' => $orders->currentPage(),
            'per_page' => $orders->perPage(),
            'last_page' => $orders->lastPage(),
        ];
    }

    /**
     * Find order by ID.
     */
    public function findById(string $id): ?Order
    {
        return Order::with(['orderItems.product', 'user', 'refundTransactions'])
            ->active()
            ->find($id);
    }

    /**
     * Find orders by user ID.
     */
    public function findByUserId(string $userId, array $filters = [], int $page = 1, int $limit = 10): array
    {
        $query = Order::with(['orderItems.product', 'refundTransactions'])
            ->where('user_id', $userId)
            ->active();

        // Apply filters
        $query = $this->applyFilters($query, $filters);

        // Apply default sorting (newest first)
        $query->orderBy('created_at', 'desc');

        // Get paginated results
        $orders = $query->paginate($limit, ['*'], 'page', $page);

        return [
            'data' => $orders->items(),
            'total' => $orders->total(),
            'current_page' => $orders->currentPage(),
            'per_page' => $orders->perPage(),
            'last_page' => $orders->lastPage(),
        ];
    }

    /**
     * Update order.
     */
    public function update(string $id, array $data): Order
    {
        return DB::transaction(function () use ($id, $data) {
            $order = Order::findOrFail($id);

            // Update order
            $order->update($data);

            // Log status change
            if (isset($data['status'])) {
                Log::info('Sipariş durumu güncellendi', [
                    'order_id' => $id,
                    'old_status' => $order->getOriginal('status'),
                    'new_status' => $data['status']
                ]);

                // Send status update email
                $this->sendOrderStatusUpdateEmail($order);
            }

            return $order->load(['orderItems.product', 'user', 'refundTransactions']);
        });
    }

    /**
     * Mark order as paid.
     */
    public function markAsPaid(string $id): Order
    {
        return DB::transaction(function () use ($id) {
            $order = Order::findOrFail($id);

            $order->update([
                'is_paid' => true,
                'paid_at' => now(),
                'status' => Order::STATUS_HAZIRLANIYOR,
            ]);

            Log::info('Sipariş ödendi olarak işaretlendi', ['order_id' => $id]);

            // Send payment confirmation email
            $this->sendPaymentConfirmationEmail($order);

            return $order->load(['orderItems.product', 'user', 'refundTransactions']);
        });
    }

    /**
     * Mark order as delivered.
     */
    public function markAsDelivered(string $id): Order
    {
        return DB::transaction(function () use ($id) {
            $order = Order::findOrFail($id);

            $order->update([
                'is_delivered' => true,
                'delivered_at' => now(),
                'status' => Order::STATUS_TESLIM_EDILDI,
            ]);

            Log::info('Sipariş teslim edildi olarak işaretlendi', ['order_id' => $id]);

            // Send delivery confirmation email
            $this->sendDeliveryConfirmationEmail($order);

            return $order->load(['orderItems.product', 'user', 'refundTransactions']);
        });
    }

    /**
     * Cancel order.
     */
    public function cancel(string $id, string $reason = null): Order
    {
        return DB::transaction(function () use ($id, $reason) {
            $order = Order::findOrFail($id);

            if (!$order->canBeCancelled()) {
                throw new Exception('Bu sipariş iptal edilemez');
            }

            // Restore stock
            foreach ($order->orderItems as $item) {
                $item->product->increment('stock', $item->quantity);
            }

            $order->update([
                'status' => Order::STATUS_IPTAL_EDILDI,
                'notes' => $reason ? "İptal sebebi: {$reason}" : null,
            ]);

            Log::info('Sipariş iptal edildi', ['order_id' => $id, 'reason' => $reason]);

            // Send cancellation email
            $this->sendOrderCancellationEmail($order, $reason);

            return $order->load(['orderItems.product', 'user', 'refundTransactions']);
        });
    }

    /**
     * Return order (full return).
     */
    public function returnOrder(string $id, string $reason = null): Order
    {
        return DB::transaction(function () use ($id, $reason) {
            $order = Order::findOrFail($id);

            if (!$order->canBeReturned()) {
                throw new Exception('Bu sipariş iade edilemez');
            }

            // Restore stock and mark items as returned
            foreach ($order->orderItems as $item) {
                $item->product->increment('stock', $item->quantity);
                $item->update([
                    'is_returned' => true,
                    'returned_quantity' => $item->quantity,
                    'returned_at' => now(),
                ]);
            }

            $order->update([
                'status' => Order::STATUS_IADE_EDILDI,
                'return_reason' => $reason,
                'returned_at' => now(),
            ]);

            Log::info('Sipariş iade edildi', ['order_id' => $id, 'reason' => $reason]);

            // Send return confirmation email
            $this->sendOrderReturnEmail($order, $reason);

            return $order->load(['orderItems.product', 'user', 'refundTransactions']);
        });
    }

    /**
     * Partial return of order items.
     */
    public function partialReturn(string $id, array $returnItems, string $reason = null): Order
    {
        return DB::transaction(function () use ($id, $returnItems, $reason) {
            $order = Order::findOrFail($id);

            if (!$order->canBeReturned()) {
                throw new Exception('Bu sipariş iade edilemez');
            }

            $hasFullyReturnedItems = false;
            $hasPartiallyReturnedItems = false;

            foreach ($returnItems as $returnItem) {
                $orderItem = $order->orderItems()->find($returnItem['order_item_id']);
                
                if (!$orderItem) {
                    continue;
                }

                $returnQuantity = min($returnItem['quantity'], $orderItem->remaining_quantity);
                
                if ($returnQuantity <= 0) {
                    continue;
                }

                // Restore stock
                $orderItem->product->increment('stock', $returnQuantity);

                // Update order item
                $newReturnedQuantity = $orderItem->returned_quantity + $returnQuantity;
                $orderItem->update([
                    'returned_quantity' => $newReturnedQuantity,
                    'is_returned' => $newReturnedQuantity >= $orderItem->quantity,
                    'returned_at' => now(),
                ]);

                if ($orderItem->isFullyReturned()) {
                    $hasFullyReturnedItems = true;
                } else {
                    $hasPartiallyReturnedItems = true;
                }
            }

            // Determine order status
            $allItemsReturned = $order->orderItems->every(fn($item) => $item->isFullyReturned());
            $status = $allItemsReturned ? Order::STATUS_IADE_EDILDI : Order::STATUS_KISMI_IADE;

            $order->update([
                'status' => $status,
                'return_reason' => $reason,
                'returned_at' => now(),
            ]);

            Log::info('Sipariş kısmi iade edildi', ['order_id' => $id, 'reason' => $reason]);

            // Send partial return email
            $this->sendPartialReturnEmail($order, $returnItems, $reason);

            return $order->load(['orderItems.product', 'user', 'refundTransactions']);
        });
    }

    /**
     * Create refund transaction.
     */
    public function createRefund(string $orderId, array $refundData): RefundTransaction
    {
        return DB::transaction(function () use ($orderId, $refundData) {
            $order = Order::findOrFail($orderId);

            $refund = RefundTransaction::create([
                'order_id' => $order->id,
                'refund_type' => $refundData['refund_type'],
                'refund_method' => $refundData['refund_method'],
                'amount' => $refundData['amount'],
                'payment_id' => $refundData['payment_id'] ?? null,
                'iban' => $refundData['iban'] ?? null,
                'account_number' => $refundData['account_number'] ?? null,
                'bank_name' => $refundData['bank_name'] ?? null,
                'account_holder' => $refundData['account_holder'] ?? null,
                'receipt_number' => $refundData['receipt_number'] ?? null,
                'transfer_date' => $refundData['transfer_date'] ?? null,
                'reason' => $refundData['reason'] ?? null,
                'admin_notes' => $refundData['admin_notes'] ?? null,
                'status' => RefundTransaction::STATUS_PENDING,
            ]);

            Log::info('İade işlemi oluşturuldu', ['refund_id' => $refund->id, 'order_id' => $orderId]);

            // Send refund notification email
            $this->sendRefundNotificationEmail($refund);

            return $refund->load('order');
        });
    }

    /**
     * Soft delete order.
     */
    public function softDelete(string $id, string $reason = null): Order
    {
        $order = Order::findOrFail($id);

        $order->update([
            'is_deleted' => true,
            'deleted_at' => now(),
            'delete_reason' => $reason,
        ]);

        Log::info('Sipariş silindi', ['order_id' => $id, 'reason' => $reason]);

        return $order;
    }

    /**
     * Restore soft deleted order.
     */
    public function restore(string $id): Order
    {
        $order = Order::findOrFail($id);

        $order->update([
            'is_deleted' => false,
            'deleted_at' => null,
            'delete_reason' => null,
        ]);

        Log::info('Sipariş geri yüklendi', ['order_id' => $id]);

        return $order->load(['orderItems.product', 'user', 'refundTransactions']);
    }

    /**
     * Update order status
     */
    public function updateStatus(string $id, string $status): Order
    {
        try {
            Log::info('updateStatus başlıyor', ['order_id' => $id, 'status' => $status]);
            
            $order = $this->findById($id);
            if (!$order) {
                Log::error('Sipariş bulunamadı', ['order_id' => $id]);
                throw new \Exception('Sipariş bulunamadı');
            }

            Log::info('Sipariş bulundu, güncelleniyor', ['order_id' => $id, 'current_status' => $order->status, 'new_status' => $status]);
            
            $order->update(['status' => $status]);
            
            Log::info('Sipariş durumu güncellendi', ['order_id' => $id, 'new_status' => $status]);

            return $order->fresh();
        } catch (\Exception $e) {
            Log::error('updateStatus hatası', ['order_id' => $id, 'status' => $status, 'error' => $e->getMessage(), 'trace' => $e->getTraceAsString()]);
            throw $e;
        }
    }

    /**
     * Update payment status
     */
    public function updatePaymentStatus(string $id, bool $isPaid): Order
    {
        $order = $this->findById($id);
        if (!$order) {
            throw new \Exception('Sipariş bulunamadı');
        }

        $order->update(['is_paid' => $isPaid]);
        
        Log::info('Ödeme durumu güncellendi', ['order_id' => $id, 'is_paid' => $isPaid]);

        return $order->fresh();
    }

    /**
     * Hard delete order
     */
    public function delete(string $id): bool
    {
        $order = $this->findById($id);
        if (!$order) {
            throw new \Exception('Sipariş bulunamadı');
        }

        // İlişkili kayıtları da sil
        $order->orderItems()->delete();
        $order->refundTransactions()->delete();
        
        $result = $order->delete();
        
        Log::info('Sipariş kalıcı olarak silindi', ['order_id' => $id]);

        return $result;
    }

    /**
     * Generate PDF for order.
     */
    public function generatePDF(string $id): string
    {
        $order = $this->findById($id);
        
        if (!$order) {
            throw new Exception('Sipariş bulunamadı');
        }

        // TODO: Implement PDF generation logic
        // This would typically use a package like dompdf or tcpdf
        
        Log::info('Sipariş PDF oluşturuldu', ['order_id' => $id]);
        
        return "pdf_path_placeholder";
    }

    /**
     * Get order statistics.
     */
    public function getStatistics(): array
    {
        return [
            'total_orders' => Order::active()->count(),
            'pending_orders' => Order::active()->where('status', Order::STATUS_BEKLIYOR)->count(),
            'processing_orders' => Order::active()->where('status', Order::STATUS_HAZIRLANIYOR)->count(),
            'shipped_orders' => Order::active()->where('status', Order::STATUS_KARGOLANDI)->count(),
            'delivered_orders' => Order::active()->where('status', Order::STATUS_TESLIM_EDILDI)->count(),
            'cancelled_orders' => Order::active()->where('status', Order::STATUS_IPTAL_EDILDI)->count(),
            'returned_orders' => Order::active()->whereIn('status', [Order::STATUS_IADE_EDILDI, Order::STATUS_KISMI_IADE])->count(),
            'total_revenue' => Order::active()->whereNotIn('status', [Order::STATUS_IPTAL_EDILDI, Order::STATUS_IADE_EDILDI, Order::STATUS_KISMI_IADE])->sum('total'),
            'pending_refunds' => RefundTransaction::pending()->count(),
        ];
    }

    /**
     * Validate stock availability.
     */
    private function validateStock(array $orderItems): void
    {
        foreach ($orderItems as $item) {
            $product = Product::find($item['product_id']);
            
            if (!$product) {
                throw new Exception("Ürün bulunamadı: {$item['product_id']}");
            }

            if ($product->stock < $item['quantity']) {
                throw new Exception("Yetersiz stok: {$product->name} (Mevcut: {$product->stock}, İstenen: {$item['quantity']})");
            }
        }
    }

    /**
     * Calculate order totals.
     */
    private function calculateOrderTotals(array $orderItems): array
    {
        $subtotal = 0;

        foreach ($orderItems as $item) {
            $product = Product::find($item['product_id']);
            if ($product) {
                $subtotal += $product->price * $item['quantity'];
            }
        }

        $taxRate = 0.18; // 18% KDV
        $taxPrice = $subtotal * $taxRate;
        $total = $subtotal + $taxPrice;

        return [
            'subtotal' => $subtotal,
            'tax_price' => $taxPrice,
            'total' => $total,
        ];
    }

    /**
     * Apply filters to query.
     */
    private function applyFilters(Builder $query, array $filters): Builder
    {
        if (!empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        if (!empty($filters['is_paid'])) {
            $query->where('is_paid', $filters['is_paid']);
        }

        if (!empty($filters['is_delivered'])) {
            $query->where('is_delivered', $filters['is_delivered']);
        }

        if (!empty($filters['payment_method'])) {
            $query->where('payment_method', $filters['payment_method']);
        }

        if (!empty($filters['order_number'])) {
            $query->where('order_number', 'like', "%{$filters['order_number']}%");
        }

        if (!empty($filters['user_id'])) {
            $query->where('user_id', $filters['user_id']);
        }

        if (!empty($filters['date_from'])) {
            $query->whereDate('created_at', '>=', $filters['date_from']);
        }

        if (!empty($filters['date_to'])) {
            $query->whereDate('created_at', '<=', $filters['date_to']);
        }

        if (!empty($filters['min_total'])) {
            $query->where('total', '>=', $filters['min_total']);
        }

        if (!empty($filters['max_total'])) {
            $query->where('total', '<=', $filters['max_total']);
        }

        if (!empty($filters['search'])) {
            $search = $filters['search'];
            $query->where(function ($q) use ($search) {
                $q->where('order_number', 'like', "%{$search}%")
                  ->orWhere('notes', 'like', "%{$search}%")
                  ->orWhereHas('user', function ($userQuery) use ($search) {
                      $userQuery->where('name', 'like', "%{$search}%")
                                ->orWhere('lastname', 'like', "%{$search}%")
                                ->orWhere('email', 'like', "%{$search}%")
                                ->orWhere('companyname', 'like', "%{$search}%");
                  });
            });
        }

        return $query;
    }

    /**
     * Apply sorting to query.
     */
    private function applySorting(Builder $query, array $sortOptions): Builder
    {
        $sortBy = $sortOptions['sort_by'] ?? 'created_at';
        $sortOrder = $sortOptions['sort_order'] ?? 'desc';

        $allowedSortFields = [
            'created_at', 'updated_at', 'order_number', 'status', 
            'total', 'is_paid', 'is_delivered', 'paid_at', 'delivered_at'
        ];

        if (in_array($sortBy, $allowedSortFields)) {
            $query->orderBy($sortBy, $sortOrder);
        } else {
            $query->orderBy('created_at', 'desc');
        }

        return $query;
    }

    /**
     * Send order confirmation email.
     */
    private function sendOrderConfirmationEmail(Order $order): void
    {
        try {
            $user = $order->user;
            $companyInfo = \App\Models\CompanyInfo::getInstance();
            
            // Şirket adını başlığa ekle
            $subject = "{$companyInfo->company_name} - Sipariş Onayı - {$order->order_number}";
            
            // PDF oluştur
            $pdfData = $this->generateOrderPdfData($order);
            $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('orders.pdf', $pdfData);
            $pdf->setPaper('A4', 'portrait');
            
            // Email template data
            $emailData = [
                'order' => $order,
                'user' => $user,
                'companyInfo' => $companyInfo
            ];

            \Illuminate\Support\Facades\Mail::send('emails.order-confirmation', $emailData, function ($mail) use ($user, $subject, $pdf, $order) {
                $mail->to($user->email, "{$user->name} {$user->lastname}")
                     ->subject($subject)
                     ->attachData($pdf->output(), "siparis-{$order->order_number}.pdf", [
                         'mime' => 'application/pdf',
                     ]);
            });

            Log::info('Sipariş onay e-postası gönderildi', [
                'order_id' => $order->id,
                'email' => $user->email,
                'order_number' => $order->order_number
            ]);
            
        } catch (Exception $e) {
            Log::error('Sipariş onay e-postası gönderilemedi', [
                'order_id' => $order->id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            // E-posta hatası sipariş oluşturma işlemini etkilemesin
        }
    }

    /**
     * Generate PDF data for order
     */
    private function generateOrderPdfData(Order $order): array
    {
        // CompanyInfo'yu al
        $companyInfo = \App\Models\CompanyInfo::getInstance();

        // Logo'yu cache'le
        $logoBase64 = null;
        if ($companyInfo->logo_url) {
            $cacheKey = 'company_logo_base64_' . md5($companyInfo->logo_url);
            $logoBase64 = \Cache::remember($cacheKey, 3600, function() use ($companyInfo) {
                try {
                    $logoContent = file_get_contents($companyInfo->logo_url);
                    return $logoContent ? base64_encode($logoContent) : null;
                } catch (\Exception $e) {
                    return null;
                }
            });
        }

        // Status ve payment method text'leri
        $statusText = match($order->status) {
            Order::STATUS_BEKLIYOR => 'Beklemede',
            Order::STATUS_HAZIRLANIYOR => 'Hazırlanıyor',
            Order::STATUS_KARGOLANDI => 'Kargolandı',
            Order::STATUS_TESLIM_EDILDI => 'Teslim Edildi',
            Order::STATUS_IPTAL_EDILDI => 'İptal Edildi',
            default => $order->status
        };

        $paymentMethodText = match($order->payment_method) {
            Order::PAYMENT_METHOD_CARI_HESAP => 'Cari Hesap',
            Order::PAYMENT_METHOD_HAVALE => 'Banka Transferi',
            Order::PAYMENT_METHOD_KREDI_KARTI => 'Kredi Kartı',
            default => $order->payment_method
        };

        return [
            'order' => $order,
            'companyInfo' => $companyInfo,
            'logoBase64' => $logoBase64,
            'customerDiscountRate' => $order->user->discount_rate ?? 0,
            'statusText' => $statusText,
            'paymentMethodText' => $paymentMethodText,
        ];
    }

    /**
     * Send order status update email.
     */
    private function sendOrderStatusUpdateEmail(Order $order): void
    {
        try {
            // TODO: Implement email sending logic
            Log::info('Sipariş durum güncelleme e-postası gönderildi', ['order_id' => $order->id]);
        } catch (Exception $e) {
            Log::error('Sipariş durum güncelleme e-postası gönderilemedi', [
                'order_id' => $order->id,
                'error' => $e->getMessage()
            ]);
        }
    }

    /**
     * Send payment confirmation email.
     */
    private function sendPaymentConfirmationEmail(Order $order): void
    {
        try {
            // TODO: Implement email sending logic
            Log::info('Ödeme onay e-postası gönderildi', ['order_id' => $order->id]);
        } catch (Exception $e) {
            Log::error('Ödeme onay e-postası gönderilemedi', [
                'order_id' => $order->id,
                'error' => $e->getMessage()
            ]);
        }
    }

    /**
     * Send delivery confirmation email.
     */
    private function sendDeliveryConfirmationEmail(Order $order): void
    {
        try {
            // TODO: Implement email sending logic
            Log::info('Teslimat onay e-postası gönderildi', ['order_id' => $order->id]);
        } catch (Exception $e) {
            Log::error('Teslimat onay e-postası gönderilemedi', [
                'order_id' => $order->id,
                'error' => $e->getMessage()
            ]);
        }
    }

    /**
     * Send order cancellation email.
     */
    private function sendOrderCancellationEmail(Order $order, string $reason = null): void
    {
        try {
            // TODO: Implement email sending logic
            Log::info('Sipariş iptal e-postası gönderildi', ['order_id' => $order->id]);
        } catch (Exception $e) {
            Log::error('Sipariş iptal e-postası gönderilemedi', [
                'order_id' => $order->id,
                'error' => $e->getMessage()
            ]);
        }
    }

    /**
     * Send order return email.
     */
    private function sendOrderReturnEmail(Order $order, string $reason = null): void
    {
        try {
            // TODO: Implement email sending logic
            Log::info('Sipariş iade e-postası gönderildi', ['order_id' => $order->id]);
        } catch (Exception $e) {
            Log::error('Sipariş iade e-postası gönderilemedi', [
                'order_id' => $order->id,
                'error' => $e->getMessage()
            ]);
        }
    }

    /**
     * Send partial return email.
     */
    private function sendPartialReturnEmail(Order $order, array $returnItems, string $reason = null): void
    {
        try {
            // TODO: Implement email sending logic
            Log::info('Kısmi iade e-postası gönderildi', ['order_id' => $order->id]);
        } catch (Exception $e) {
            Log::error('Kısmi iade e-postası gönderilemedi', [
                'order_id' => $order->id,
                'error' => $e->getMessage()
            ]);
        }
    }

    /**
     * Send refund notification email.
     */
    private function sendRefundNotificationEmail(RefundTransaction $refund): void
    {
        try {
            // TODO: Implement email sending logic
            Log::info('İade bildirimi e-postası gönderildi', ['refund_id' => $refund->id]);
        } catch (Exception $e) {
            Log::error('İade bildirimi e-postası gönderilemedi', [
                'refund_id' => $refund->id,
                'error' => $e->getMessage()
            ]);
        }
    }

    // ============================================================================
    // CUSTOMER SPECIFIC METHODS
    // ============================================================================

    /**
     * Get customer orders with pagination and filtering
     */
    public function getCustomerOrders(string $userId, array $options = []): LengthAwarePaginator
    {
        $perPage = $options['per_page'] ?? 10;
        $status = $options['status'] ?? null;
        $search = $options['search'] ?? null;
        $paymentMethod = $options['payment_method'] ?? null;
        $isPaid = $options['is_paid'] ?? null;
        $dateFrom = $options['date_from'] ?? null;
        $dateTo = $options['date_to'] ?? null;
        $minTotal = $options['min_total'] ?? null;
        $maxTotal = $options['max_total'] ?? null;
        $sortBy = $options['sort_by'] ?? 'created_at';
        $sortOrder = $options['sort_order'] ?? 'desc';

        $query = Order::with(['orderItems.product'])
            ->where('user_id', $userId)
            ->active();

        // Apply filters
        if ($status) {
            $query->where('status', $status);
        }

        if ($paymentMethod) {
            $query->where('payment_method', $paymentMethod);
        }

        if ($isPaid !== null && $isPaid !== '') {
            $query->where('is_paid', (bool) $isPaid);
        }

        if ($dateFrom) {
            $query->whereDate('created_at', '>=', $dateFrom);
        }

        if ($dateTo) {
            $query->whereDate('created_at', '<=', $dateTo);
        }

        if ($minTotal) {
            $query->where('total', '>=', $minTotal);
        }

        if ($maxTotal) {
            $query->where('total', '<=', $maxTotal);
        }

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('order_number', 'like', "%{$search}%")
                  ->orWhere('notes', 'like', "%{$search}%")
                  ->orWhereHas('orderItems', function ($q) use ($search) {
                      $q->where('name', 'like', "%{$search}%");
                  })
                  ->orWhereJsonContains('shipping_address->name', $search)
                  ->orWhereJsonContains('shipping_address->lastname', $search)
                  ->orWhereJsonContains('shipping_address->address_name', $search);
            });
        }

        // Apply sorting
        $allowedSortFields = ['created_at', 'updated_at', 'order_number', 'status', 'total', 'paid_at'];
        if (in_array($sortBy, $allowedSortFields)) {
            $query->orderBy($sortBy, $sortOrder);
        } else {
            $query->orderBy('created_at', 'desc');
        }

        return $query->paginate($perPage);
    }

    /**
     * Get customer order statistics
     */
    public function getCustomerOrderStats(string $userId): array
    {
        $baseQuery = Order::where('user_id', $userId)->active();

        return [
            'total_orders' => $baseQuery->clone()->count(),
            'pending_orders' => $baseQuery->clone()->where('status', Order::STATUS_BEKLIYOR)->count(),
            'processing_orders' => $baseQuery->clone()->where('status', Order::STATUS_HAZIRLANIYOR)->count(),
            'shipped_orders' => $baseQuery->clone()->where('status', Order::STATUS_KARGOLANDI)->count(),
            'delivered_orders' => $baseQuery->clone()->where('status', Order::STATUS_TESLIM_EDILDI)->count(),
            'cancelled_orders' => $baseQuery->clone()->where('status', Order::STATUS_IPTAL_EDILDI)->count(),
            'total_spent' => $baseQuery->clone()->whereNotIn('status', [Order::STATUS_IPTAL_EDILDI, Order::STATUS_IADE_EDILDI])->sum('total'),
            'average_order_value' => $baseQuery->clone()->paid()->avg('total') ?? 0,
        ];
    }

    /**
     * Get customer order details
     */
    public function getCustomerOrderDetails(string $userId, string $orderId): Order
    {
        $order = Order::with(['orderItems.product', 'refundTransactions'])
            ->where('user_id', $userId)
            ->where('id', $orderId)
            ->active()
            ->first();

        if (!$order) {
            throw new \Illuminate\Database\Eloquent\ModelNotFoundException('Sipariş bulunamadı');
        }

        return $order;
    }

    /**
     * Cancel customer order
     */
    public function cancelCustomerOrder(string $userId, string $orderId): Order
    {
        $order = Order::where('user_id', $userId)
            ->where('id', $orderId)
            ->active()
            ->first();

        if (!$order) {
            throw new \Illuminate\Database\Eloquent\ModelNotFoundException('Sipariş bulunamadı');
        }

        if (!$order->canBeCancelled()) {
            throw new \Exception('Bu sipariş iptal edilemez. Sadece "Beklemede" durumundaki siparişler iptal edilebilir.');
        }

        return $this->cancel($orderId, 'Müşteri tarafından iptal edildi');
    }
}
