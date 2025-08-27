<?php

namespace App\Console\Commands;

use App\Models\Order;
use App\Services\OrdersService;
use Illuminate\Console\Command;

class TestOrderEmail extends Command
{
    protected $signature = 'test:order-email {order_id}';
    protected $description = 'Test order confirmation email sending';

    public function handle()
    {
        $orderId = $this->argument('order_id');
        
        $order = Order::with(['orderItems.product', 'user'])->find($orderId);
        
        if (!$order) {
            $this->error("Order with ID {$orderId} not found.");
            return 1;
        }
        
        $this->info("Testing order email for Order: {$order->order_number}");
        $this->info("Payment Method: {$order->payment_method}");
        $this->info("User: {$order->user->name} {$order->user->lastname} ({$order->user->email})");
        
        // OrdersService'i kullanarak email gönder
        $ordersService = app(OrdersService::class);
        
        // Private method'u test etmek için reflection kullan
        $reflection = new \ReflectionClass($ordersService);
        $method = $reflection->getMethod('sendOrderConfirmationEmail');
        $method->setAccessible(true);
        
        try {
            $method->invoke($ordersService, $order);
            $this->info("✅ Order confirmation email sent successfully!");
        } catch (\Exception $e) {
            $this->error("❌ Failed to send email: " . $e->getMessage());
            return 1;
        }
        
        return 0;
    }
}
