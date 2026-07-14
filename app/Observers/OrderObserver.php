<?php 
namespace App\Observers; 

use App\Models\Order; 

class OrderObserver 
{ 
public function updated(Order $order) 
{ 
    \Log::info("OBSERVER RUNNING: current status " . $order->order_status); 
    
    if ($order->isDirty('order_status') && $order->order_status == 'delivered') { 
        \Log::info("ORDER DELIVERED - updating sell_count"); 
        
        foreach ($order->orderItems as $item) { 
            if ($item->product) { 
                // Use raw SQL to ensure update happens
                $result = \DB::statement("
                    UPDATE products 
                    SET sell_count = COALESCE(sell_count, 0) + ? 
                    WHERE id = ?
                ", [$item->quantity, $item->product->id]);
                
                \Log::info("Raw update result: " . ($result ? 'SUCCESS' : 'FAILED'));
                \Log::info("SELL COUNT ADDED: product_id=" . $item->product->id . 
                          ", quantity=" . $item->quantity);
                
                // Verify the update
                $updatedProduct = \DB::table('products')
                    ->where('id', $item->product->id)
                    ->first();
                \Log::info("Verified sell_count: " . $updatedProduct->sell_count);
            } 
        } 
    } 
} 
}