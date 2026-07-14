<?php

namespace App\Http\Controllers\API\V1;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Log;
use Illuminate\Http\Request;
use App\CentralLogics\Helpers;
use App\Models\Cart;
use App\Models\CustomerAddressBook;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\Models\SystemSetting;
use App\Models\Order;
use App\Jobs\ProcessOrder;
use App\Models\DeliveryInformation;
use App\Models\OrderCancelReasons;
use App\Models\OrderItem;
use App\Models\OrderItemCancel;
use App\Models\OrderReturn;
use App\Models\Product;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Mail;
use App\Mail\OrderCancelledMail;

class OrderController extends Controller
{
    public function get_orders(Request $request)
    {
        $customerId = Auth::user()->id;
        $status = $request->query('status', 'processing');

        try {
            if (!in_array($status, ['processing', 'shipped', 'delivered', 'cancelled', 'returned'])) {
                return response()->json([
                    'success' => false,
                    'message' => 'Invalid order status requested.'
                ], 400);
            }

            $query = Order::where('customer_id', $customerId)
                        ->where('order_status', $status)
                        ->with('orderItems.product', 'orderItems.review', 'deliveryInfo');

            if ($status === 'cancelled') {
                $query->with('cancelDetails');
            }

            $orders = $query->latest()->get();

            foreach ($orders as $order) {
                $returnAvailable = false;

                if ($order->deliveryInfo && $order->deliveryInfo->delivery_date) {
                    $deliveryDate = \Carbon\Carbon::parse($order->deliveryInfo->delivery_date);
                    $daysSinceDelivery = $deliveryDate->diffInDays(now());

                    $returnAvailable = $daysSinceDelivery <= 3;
                }

                $order->return_available = $returnAvailable;
            }

            return response()->json([
                'success' => true,
                'message' => ucfirst($status) . ' orders fetched successfully!',
                'orders' => [
                    'count' => $orders->count(),
                    'orders' => $orders
                ]
            ], 200);

        } catch (\Exception $e) {
            Log::error('Exception occurred while fetching orders', ['error' => $e->getMessage()]);

            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch orders',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    // public function add_to_order(Request $request)
    // {        
    //     $validator = Validator::make($request->all(), [
    //         'payment_method' => 'required|in:C,E,NP', // C = Cash, E = eSewa, NP = Nepal Pay
    //         'billing_address' => 'required|integer|exists:customer_address_book,id',
    //         'shipping_address' => 'required|integer|exists:customer_address_book,id',
    //         'invoice_email' => 'required|email',
    //         'selected_items' => 'required|array',
    //         'selected_items.*' => 'integer|exists:cart_items,id',
    //     ]);

    //     if ($validator->fails()) {
    //         return response()->json(['success' => false, 'message' => 'Validation errors', 'errors' => Helpers::error_processor($validator)], 403);
    //     }

    //     $tax_amount = 0;
    //     $shipping = 0;
    //     $discount = 0;
    //     $tax_rate = 0.13;
    //     $landing_data = Helpers::get_landing_data();
    //     $customer_user = Auth::user();  
    //     $customerId = $customer_user->id;  
    //     $customerPhone = $customer_user->phone;
    //     $customername = $customer_user->full_name;

    //     $payment_method = $request->input('payment_method');
    //     if ($payment_method === 'C') {
    //         $paymentmethodName = "Cash On Delivery";
    //     } elseif ($payment_method === 'E') {
    //         $paymentmethodName = "e-Sewa";
    //     } elseif ($payment_method === 'NP') {
    //         $paymentmethodName = "Nepal Pay";
    //     } else {
    //         $paymentmethodName = "Unknown";
    //     }

    //     try {
    //         DB::beginTransaction();

    //         $freeShippingOption = optional(SystemSetting::where('key', 'free_shipping_option')->first())->value;
    //         $freeShippingThreshold = optional(SystemSetting::where('key', 'free_shipping_threshold')->first())->value;

    //         $billingAddress = $this->getAddress($customerId, $request->billing_address);
    //         $shippingAddress = $this->getAddress($customerId, $request->shipping_address);
    //         $invoiceEmail = $request->invoice_email;

    //         $billingInfo = $this->createDeliveryInformation($customerId, $billingAddress, $invoiceEmail, 'billing');
    //         $shippingInfo = $this->createDeliveryInformation($customerId, $shippingAddress, $invoiceEmail, 'shipping');

    //         $newOrderId = Helpers::generateOrderId();

    //         $shipping_snapshot = [
    //             'free_shipping_option' => $freeShippingOption,
    //             'free_shipping_threshold' => $freeShippingThreshold,
    //         ];

    //         $cart = Cart::where('customer_id', $customerId)->first();
    //         if (!$cart) {
    //             return response()->json(['error' => 'Cart not found'], 404);
    //         }

    //         $selectedItems = $cart->items()->whereIn('id', $request->selected_items)->get();

    //         if ($selectedItems->isEmpty()) {
    //             return response()->json(['error' => 'No selected cart items found.'], 400);
    //         }

    //         $subtotal = $selectedItems->sum(function ($item) {
    //             return $item->product->actual_price * $item->quantity;
    //         });

    //         $subtotal_without_tax = $subtotal - ($tax_rate * $subtotal);
    //         $total_tax = $subtotal - $subtotal_without_tax;

    //         $total_discount = $selectedItems->sum(function ($item) {
    //             return $item->product->discount * $item->quantity;
    //         });

    //         if ($shippingAddress->city->apply_shipping == 0) {
    //             $shipping = 0;
    //         } else {
    //             if ($freeShippingOption == "free_threshold") {
    //                 if ($subtotal < $freeShippingThreshold) {
    //                     $shipping = $shippingAddress->city->shipping_cost;
    //                 } else {
    //                     $shipping = 0;
    //                 }
    //             } else if ($freeShippingOption == "no_free_threshold") {
    //                 $shipping = $shippingAddress->city->shipping_cost;
    //             }
    //         }
    //         $grandtotal = $subtotal + $shipping - $total_discount;

    //         $order = Order::create([
    //             'order_id' => $newOrderId,
    //             'customer_id' => $customerId,
    //             'shipping_delivery_information_id' => $shippingInfo->id,
    //             'billing_delivery_information_id' => $billingInfo->id,
    //             'payment_method' => $payment_method,
    //             'subtotal_without_tax' => $subtotal_without_tax,
    //             'tax' => $total_tax,
    //             'subtotal' => $subtotal,
    //             'shipping_cost' => $shipping,
    //             'shipping_snapshot' => json_encode($shipping_snapshot),
    //             'discount' => $total_discount ?? $discount,
    //             'total_amount' => $grandtotal,
    //             'order_status' => 'processing',
    //             'payment_status' => 'unpaid',
    //         ]);

    //         $billingInfo->update(['order_id' => $order->order_id]);
    //         $shippingInfo->update(['order_id' => $order->order_id]);

    //         $this->createOrderItems($order->order_id, $discount, $cart, $request->selected_items);

    //         $shippingDetails = $this->formatShippingAddress($shippingAddress);

    //         ProcessOrder::dispatch(
    //             $landing_data, 
    //             $customername, 
    //             $invoiceEmail, 
    //             $newOrderId
    //         );

    //         $this->updateCartAfterOrder($cart, $subtotal, $request);

    //         DB::commit();

    //         return response()->json([
    //             'success' => true,
    //             'message' => 'Order placed successfully',
    //             'order_id' => $order->order_id
    //         ], 201);

    //     } catch (\Exception $e) {
    //         DB::rollBack();
    //         Log::error('Failed to dispatch order: ' . $e->getMessage());

    //         return response()->json([
    //             'success' => false,
    //             'message' => 'Failed to place order. Please try again.',
    //             'error' => $e->getMessage()
    //         ], 500);
    //     }
    // }
    
    
    
      public function add_to_order(Request $request)
{
    $validator = Validator::make($request->all(), [
        'payment_method' => 'required|in:C,E,NP,IPS',
        'billing_address' => 'required|integer|exists:customer_address_book,id',
        'shipping_address' => 'required|integer|exists:customer_address_book,id',
        'invoice_email' => 'required|email',
        'selected_items' => 'required|array',
        'selected_items.*' => 'integer|exists:cart_items,id',
        'transaction_id' => 'nullable|string'
    ]);

    if ($validator->fails()) {
        return response()->json([
            'success' => false,
            'message' => 'Validation errors',
            'errors' => Helpers::error_processor($validator)
        ], 403);
    }

    $tax_rate = 0.13;
    $landing_data = Helpers::get_landing_data();
    $customer = Auth::user(); // previously $customer_user
    $customerId = $customer->id;

    $payment_method = $request->input('payment_method');
    $paymentmethodName = match ($payment_method) {
        'C'   => "Cash On Delivery",
        'E'   => "e-Sewa",
        'NP'  => "Nepal Pay",
        'IPS' => "connectIPS",
        default => "Unknown"
    };

    try {
        DB::beginTransaction();

        // Get system settings
        $freeShippingOption = optional(SystemSetting::where('key', 'free_shipping_option')->first())->value;
        $freeShippingInValleyThreshold = optional(SystemSetting::where('key', 'free_shipping_threshold_inside_of_valley')->first())->value;
        $freeShippingOutValleyThreshold = optional(SystemSetting::where('key', 'free_shipping_threshold_out_of_valley')->first())->value;

        // Get addresses
        $billingAddress = $this->getAddress($customerId, $request->billing_address);
        $shippingAddress = $this->getAddress($customerId, $request->shipping_address);
        $invoiceEmail = $request->invoice_email;

        $billingInfo = $this->createDeliveryInformation($customerId, $billingAddress, $invoiceEmail, 'billing');
        $shippingInfo = $this->createDeliveryInformation($customerId, $shippingAddress, $invoiceEmail, 'shipping');

        $newOrderId = Helpers::generateOrderId();
        $transactionId = $request->input('transaction_id', '');

        // Check if shipping is inside valley
        $response = Http::withToken($request->token ?? '')->post(url('api/v1/customer/check-valley'), [
            'address_id' => $request->shipping_address,
        ]);
        $data = $response->json();
        $valleyCheck = $data['inside_valley'] ?? false;
        $shipping_snapshot = $valleyCheck ? $freeShippingInValleyThreshold : $freeShippingOutValleyThreshold;

        // Get cart and selected items
        $cart = Cart::where('customer_id', $customerId)->first();
        if (!$cart) {
            return response()->json(['success' => false, 'message' => 'Cart not found'], 404);
        }

        $selectedItems = $cart->items()->whereIn('id', $request->selected_items)->get();
        if ($selectedItems->isEmpty()) {
            return response()->json(['success' => false, 'message' => 'No selected cart items found.'], 400);
        }

        // Calculate totals
        $subtotal = $selectedItems->sum(fn($item) => $item->product->actual_price * $item->quantity);
        // $subtotal_without_tax = round($subtotal / (1 + $tax_rate), 2);
        $subtotal_without_tax = $subtotal - ($tax_rate * $subtotal);
        $total_tax = $subtotal - $subtotal_without_tax;
        $total_discount = $selectedItems->sum(fn($item) => $item->product->discount * $item->quantity);

        // Shipping calculation
        $shipping = 0;
        if ($shippingAddress->city->apply_shipping != 0) {
            if ($freeShippingOption === "free_threshold") {
                $shipping = ($subtotal < floatval($shipping_snapshot)) ? $shippingAddress->city->shipping_cost : 0;
            } else {
                $shipping = $shippingAddress->city->shipping_cost;
            }
        }

        $grandtotal = $subtotal + $shipping - $total_discount;
        
        
        $payment_status = 'unpaid'; // Default for COD
        if (in_array($payment_method, ['E', 'NP', 'IPS'])) {
            $payment_status = 'pending'; // Online payments start as pending
        }

        // Create order
        $order = Order::create([
            'order_id' => $newOrderId,
            'customer_id' => $customerId,
            'transaction_id' => $transactionId,
            'shipping_delivery_information_id' => $shippingInfo->id,
            'billing_delivery_information_id' => $billingInfo->id,
            'payment_method' => $payment_method,
            'subtotal_without_tax' => $subtotal_without_tax,
            'tax' => $total_tax,
            'subtotal' => $subtotal,
            'shipping_cost' => $shipping,
            'shipping_snapshot' => json_encode($shipping_snapshot),
            'discount' => $total_discount ?? 0,
            'total_amount' => $grandtotal,
            'order_status' => 'processing',
            'payment_status' => $payment_status, // ← CORRECTED
        ]);

        $billingInfo->update(['order_id' => $order->order_id]);
        $shippingInfo->update(['order_id' => $order->order_id]);

        $this->createOrderItems($order->order_id, $total_discount, $cart, $request->selected_items);
        $this->updateCartAfterOrder($cart, $subtotal, $request);

        // Dispatch order processing for Cash On Delivery
        if ($payment_method === 'C') {
            ProcessOrder::dispatch(
                $landing_data,
                $customer->full_name,
                $invoiceEmail,
                $order->order_id
            );
        }

        DB::commit();

        // IPS redirect
        if ($payment_method === 'IPS') {
            $ipsUrl = $this->generateIpsPaymentUrl($order, $grandtotal, $customer);
            
                ProcessOrder::dispatch(
                $landing_data,
                $customer->full_name,
                $invoiceEmail,
                $order->order_id
              );
              
            return response()->json([
                'success' => true,
                'message' => 'Redirect to IPS for payment',
                'order_id' => $order->order_id,
                'payment_url' => $ipsUrl,
                'payment_status' => 'pending', // ← Add this
                'transaction_id' => $transactionId, // ← And this
            ], 201);
        }

        return response()->json([
            'success' => true,
            'message' => 'Order placed successfully',
            'order_id' => $order->order_id
        ], 201);

    } catch (\Exception $e) {
        DB::rollBack();
        Log::error('Failed to place order', [
            'error' => $e->getMessage(),
            'trace' => $e->getTraceAsString(),
            'request' => $request->all()
        ]);

        return response()->json([
            'success' => false,
            'message' => 'Failed to place order. Please try again.',
            'error' => $e->getMessage()
        ], 500);
    }
}


/**
 * Generate ConnectIPS payment redirect URL
 */
protected function generateIpsPaymentUrl($order, $amount, $customer)
{
    $merchantId = config('connectips.merchant_id');
    $appId = config('connectips.app_id');
    $appPassword = config('connectips.app_password');
    $callbackUrl = config('connectips.callback_url');
    $apiUrl = config('connectips.api_url');

    $txnAmt = (int) ($amount);

    $data = [
        'MERCHANTID'  => $merchantId,
        'APPID'       => $appId,
        'APPPASSWORD' => $appPassword,
        'REFERENCEID' => $order->order_id,
        'TXNAMT'      => $txnAmt,
        'CURRENCY'    => 'NPR',
        'RETURNURL'   => $callbackUrl,
        'CUSTNAME'    => $customer->full_name,
        'CUSTEMAIL'   => $customer->email ?? '',
        'CUSTPHONE'   => $customer->phone ?? '',
    ];

    // Create signature with helper
    $signature = \App\Helpers\ConnectIPSToken::generateToken(
        $merchantId,
        $appId,
        $order->order_id,
        $txnAmt
    );

    $data['SIGNATURE'] = $signature;

    return $apiUrl . '?' . http_build_query($data);
}


    private function getAddress($customerId, $addressId)
    {
        $address = CustomerAddressBook::where('customer_id', $customerId)->find($addressId);
        if (!$address) {
            throw new \Exception('Address not found');
        }
        return $address;
    }

    private function createDeliveryInformation($customerId, $address, $email, $type)
    {
        return DeliveryInformation::create([
            'customer_id' => $customerId,
            'full_name' => $address->full_name,
            'invoice_email' => $email,
            'phone' => $address->phone,
            'province_id' => $address->province_id,
            'city_id' => $address->city_id,
            'zone_id' => $address->zone_id,
            'address' => $address->address,
            'landmark' => $address->landmark,
            'address_type' => $address->address_type,
            'type' => $type,
        ]);
    }

    private function createOrderItems($orderId, $discount, $cart, $selectedItems)
    {
        $tax_rate = 0.13;
        $items = $cart->items->whereIn('id', $selectedItems);
        foreach ($items as $item) {
            $price_with_tax = $item->product->actual_price;
            $quantity = $item->quantity;

            //Reverse Calculation
            $price_without_tax = $price_with_tax - ($tax_rate * $price_with_tax);
            $tax_amount_per_quantity = $price_with_tax - $price_without_tax;

            //Calculate Totals
            $subtotal_without_tax = $price_without_tax * $quantity;
            $total_tax = $tax_amount_per_quantity * $quantity;
            $subtotal_with_tax = $subtotal_without_tax + $total_tax;
            $discount_amount = $item->product->discount * $quantity;

            OrderItem::create([
                'order_id' => $orderId,
                'product_code' => $item->product_code,
                'quantity' => $quantity,
                'price' => $item->product->sell_price,
                'actual_price' => $price_with_tax,
                'subtotal_without_tax' => $subtotal_without_tax,
                'tax' => $total_tax,
                'subtotal' => $subtotal_with_tax,
                'discount' => $discount_amount ?? $discount
            ]);
            
            $product = $item->product;
            $quantityOrdered = $item->quantity;

            $product->available_quantity = max(0, $product->available_quantity - $quantityOrdered);
            $product->stock_quantity = max(0, $product->stock_quantity - $quantityOrdered);
            $product->save();
        }
        $cart->items()->whereIn('id', $selectedItems)->delete();
    }

    private function formatShippingAddress($address)
    {
        return $address->address . ',' .
            $address->zone->zone_name . ',' .
            $address->city->city . ',' .
            $address->province->province_name;
    }

    private function updateCartAfterOrder($cart, $subtotal, $request)
    {
        $cart->update([
            'subtotal' => max(0, $cart->subtotal - $subtotal)
        ]);
    }

    //   public function buy_now(Request $request)
    // {
    //     $validator = Validator::make($request->all(), [
    //         'payment_method' => 'required|in:C,E,NP,IPS',
    //         'billing_address' => 'required|integer|exists:customer_address_book,id',
    //         'shipping_address' => 'required|integer|exists:customer_address_book,id',
    //         'invoice_email' => 'required|email',
    //         'buy_now_item.product_code' => 'required|string|exists:products,product_code',
    //         'buy_now_item.quantity' => 'required|min:1',
    //     ]);

    //     if ($validator->fails()) {
    //         return response()->json(['success' => false, 'message' => 'Validation errors', 'errors' => Helpers::error_processor($validator)], 403);
    //     }

    //     $tax_amount = 0;
    //     $shipping = 0;
    //     $discount = 0;
    //     $tax_rate = 0.13;
    //     $landing_data = Helpers::get_landing_data();
    //     $customer = Auth::user();
    //     $customerId = $customer->id;

    //     try {
    //         DB::beginTransaction();

    //         $freeShippingOption = optional(SystemSetting::where('key', 'free_shipping_option')->first())->value;
    //         $freeShippingThreshold = optional(SystemSetting::where('key', 'free_shipping_threshold')->first())->value;

    //         $payment_method = $request->input('payment_method');
    //         if ($payment_method === 'C') {
    //             $paymentmethodName = "Cash On Delivery";
    //         } elseif ($payment_method === 'E') {
    //             $paymentmethodName = "e-Sewa";
    //         } elseif ($payment_method === 'NP') {
    //             $paymentmethodName = "Nepal Pay";
    //         } elseif ($payment_method === 'IPS') {
    //             $paymentmethodName = "connectIPS";
    //         } else {
    //             $paymentmethodName = "Unknown";
    //         }

    //         $billingAddress = $this->getAddress($customerId, $request->billing_address);
    //         $shippingAddress = $this->getAddress($customerId, $request->shipping_address);
    //         $invoiceEmail = $request->invoice_email;

    //         $billingInfo = $this->createDeliveryInformation($customerId, $billingAddress, $invoiceEmail, 'billing');
    //         $shippingInfo = $this->createDeliveryInformation($customerId, $shippingAddress, $invoiceEmail, 'shipping');

    //         $orderId = Helpers::generateOrderId();
    //         $transactionId = $request->input('transaction_id', '');

    //         $shipping_snapshot = [
    //             'free_shipping_option' => $freeShippingOption,
    //             'free_shipping_threshold' => $freeShippingThreshold,
    //         ];

    //         $item = $request->buy_now_item;
    //         $product = Product::where('product_code', $item['product_code'])->first();
    //         $subtotal = $item['quantity'] * $product->actual_price;
    //         $subtotal_without_tax = $subtotal - ($tax_rate * $subtotal);
    //         $tax_amount = $tax_rate * $subtotal;
    //         $discount = $item['quantity'] * $product->discount;
    //         if ($shippingAddress->city->apply_shipping == 0) {
    //             $shipping = 0;
    //         } else {
    //             // if ($freeShippingOption == "free_threshold") {
    //             //     if ($subtotal < $freeShippingThreshold) {
    //             //         $shipping = $shippingAddress->city->shipping_cost;
    //             //     } else {
    //             //         $shipping = 0;
    //             //     }
    //             // } else if ($freeShippingOption == "no_free_threshold") {
    //             //     $shipping = $shippingAddress->city->shipping_cost;
    //             // }

    //             $shipping = $shippingAddress->city->shipping_cost;
    //         }
    //         $grandtotal = ($subtotal + $shipping) - $discount;

    //         $order = Order::create([
    //             'order_id' => $orderId,
    //             'customer_id' => $customerId,
    //             'transaction_id' => $transactionId ?? "",
    //             'shipping_delivery_information_id' => $shippingInfo->id,
    //             'billing_delivery_information_id' => $billingInfo->id,
    //             'payment_method' => $payment_method,
    //             'subtotal_without_tax' => $subtotal_without_tax,
    //             'subtotal' => $subtotal,
    //             'tax' => $tax_amount,
    //             'shipping_cost' => $shipping,
    //             'shipping_snapshot' => json_encode($shipping_snapshot),
    //             'discount' => $product->discount ?? $discount,
    //             'total_amount' => $grandtotal,
    //             'order_status' => 'processing',
    //             'payment_status' => $payment_method === 'IPS' ? 'unpaid' : 'pending',
    //         ]);

    //         $billingInfo->update(['order_id' => $order->order_id]);
    //         $shippingInfo->update(['order_id' => $order->order_id]);

    //         // Create single order item
    //         OrderItem::create([
    //             'order_id' => $order->order_id,
    //             'product_code' => $item['product_code'],
    //             'quantity' => $item['quantity'],
    //             'price' => $product->sell_price,
    //             'actual_price' => $product->actual_price,
    //             'subtotal_without_tax' => $subtotal_without_tax,
    //             'tax' => $tax_amount,
    //             'subtotal' => $subtotal,
    //             'discount' => $product->discount ?? $discount,
    //             'shipping_cost' => $shipping
    //         ]);

    //         $product->available_quantity = max(0, $product->available_quantity - $item['quantity']);
    //         $product->stock_quantity = max(0, $product->stock_quantity - $item['quantity']);
    //         $product->save();

    //         $shippingDetails = $this->formatShippingAddress($shippingAddress);

    //         ProcessOrder::dispatch(
    //             $landing_data,
    //             $customer->full_name,
    //             $invoiceEmail,
    //             $order->order_id
    //         );

    //         DB::commit();

    //         // IPS redirect
    //         if ($payment_method === 'IPS') {
    //             $ipsUrl = $this->generateIpsPaymentUrl($order, $grandtotal, $customer);

    //             return response()->json([
    //                 'success' => true,
    //                 'message' => 'Redirect to IPS for payment',
    //                 'order_id' => $order->order_id,
    //                 'payment_url' => $ipsUrl
    //             ], 201);
    //         }


    //         return response()->json([
    //             'success' => true,
    //             'message' => 'Order placed successfully',
    //             'order_id' => $order->order_id
    //         ], 201);
    //     } catch (\Exception $e) {
    //         DB::rollBack();
    //         Log::error('Buy now failed: ' . $e->getMessage());

    //         return response()->json([
    //             'success' => false,
    //             'message' => 'Failed to place order',
    //             'error' => $e->getMessage()
    //         ], 500);
    //     }
    // }
    
    
    public function buy_now(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'payment_method' => 'required|in:C,E,NP,IPS',
            'billing_address' => 'required|integer|exists:customer_address_book,id',
            'shipping_address' => 'required|integer|exists:customer_address_book,id',
            'invoice_email' => 'required|email',
            'buy_now_item.product_code' => 'required|string|exists:products,product_code',
            'buy_now_item.quantity' => 'required|min:1',
            'token' => 'sometimes|string'
        ]);

        if ($validator->fails()) {
            return response()->json(['success' => false, 'message' => 'Validation errors', 'errors' => Helpers::error_processor($validator)], 403);
        }

        $tax_amount = 0;
        $shipping = 0;
        $discount = 0;
        $tax_rate = 0.13;
        $landing_data = Helpers::get_landing_data();
        $customer = Auth::user();
        $customerId = $customer->id;

        try {
            DB::beginTransaction();

            $freeShippingOption = optional(SystemSetting::where('key', 'free_shipping_option')->first())->value;
            $freeShippingInValleyThreshold = optional(SystemSetting::where('key', 'free_shipping_threshold_inside_of_valley')->first())->value;
            $freeShippingOutValleyThreshold = optional(SystemSetting::where('key', 'free_shipping_threshold_out_of_valley')->first())->value;

            $payment_method = $request->input('payment_method');
            if ($payment_method === 'C') {
                $paymentmethodName = "Cash On Delivery";
            } elseif ($payment_method === 'E') {
                $paymentmethodName = "e-Sewa";
            } elseif ($payment_method === 'NP') {
                $paymentmethodName = "Nepal Pay";
            } elseif ($payment_method === 'IPS') {
                $paymentmethodName = "connectIPS";
            } else {
                $paymentmethodName = "Unknown";
            }

            $billingAddress = $this->getAddress($customerId, $request->billing_address);
            $shippingAddress = $this->getAddress($customerId, $request->shipping_address);
            $invoiceEmail = $request->invoice_email;

            $billingInfo = $this->createDeliveryInformation($customerId, $billingAddress, $invoiceEmail, 'billing');
            $shippingInfo = $this->createDeliveryInformation($customerId, $shippingAddress, $invoiceEmail, 'shipping');

            $orderId = Helpers::generateOrderId();
            $transactionId = $request->input('transaction_id', '');

            // $shipping_snapshot = [
            //     'free_shipping_option' => $freeShippingOption,
            //     'free_shipping_threshold_out_of_valley' => $freeShippingThreshold,
            //     'free_shipping_threshold_inside_of_valley' => $freeShippingThreshold,
            // ];

            $response = Http::withToken($request->token) 
                ->post(url('api/v1/customer/check-valley'), [
                    'address_id' => $request->shipping_address,
                ]);

            $data = $response->json();
            $valleyCheck = $data['inside_valley'] ?? false;
            if ($valleyCheck) {
                $shipping_snapshot = $freeShippingInValleyThreshold;
            } else {
                $shipping_snapshot = $freeShippingOutValleyThreshold;
            }



            $item = $request->buy_now_item;
            $product = Product::where('product_code', $item['product_code'])->first();
            $subtotal = $item['quantity'] * $product->actual_price;
            $subtotal_without_tax = $subtotal - ($tax_rate * $subtotal);
            $tax_amount = $tax_rate * $subtotal;
            $discount = $item['quantity'] * $product->discount;
            if ($shippingAddress->city->apply_shipping == 0) {
                $shipping = 0;
            } else {
                if ($freeShippingOption == "free_threshold") {
                     if ($subtotal < floatval($shipping_snapshot)) {
                        $shipping = $shippingAddress->city->shipping_cost;
                    } else {
                        $shipping = 0;
                    }
                } else if ($freeShippingOption == "no_free_threshold") {
                    $shipping = $shippingAddress->city->shipping_cost;
                }

                // $shipping = $shippingAddress->city->shipping_cost;
            }

            $grandtotal = ($subtotal + $shipping) - $discount;


$payment_status = 'unpaid'; // Default for COD
if (in_array($payment_method, ['E', 'NP', 'IPS'])) {
    $payment_status = 'pending'; // Online payments start as pending
}


            $order = Order::create([
                'order_id' => $orderId,
                'customer_id' => $customerId,
                'transaction_id' => $transactionId ?? "",
                'shipping_delivery_information_id' => $shippingInfo->id,
                'billing_delivery_information_id' => $billingInfo->id,
                'payment_method' => $payment_method,
                'subtotal_without_tax' => $subtotal_without_tax,
                'subtotal' => $subtotal,
                'tax' => $tax_amount,
                'shipping_cost' => $shipping,
                'shipping_snapshot' => json_encode($shipping_snapshot),
                'discount' => $product->discount ?? $discount,
                'total_amount' => $grandtotal,
                'order_status' => 'processing',
                'payment_status' => $payment_status, // ← CORRECTED
            ]);

            $billingInfo->update(['order_id' => $order->order_id]);
            $shippingInfo->update(['order_id' => $order->order_id]);

            // Create single order item
            OrderItem::create([
                'order_id' => $order->order_id,
                'product_code' => $item['product_code'],
                'quantity' => $item['quantity'],
                'price' => $product->sell_price,
                'actual_price' => $product->actual_price,
                'subtotal_without_tax' => $subtotal_without_tax,
                'tax' => $tax_amount,
                'subtotal' => $subtotal,
                'discount' => $product->discount ?? $discount,
                'shipping_cost' => $shipping
            ]);

            $product->available_quantity = max(0, $product->available_quantity - $item['quantity']);
            $product->stock_quantity = max(0, $product->stock_quantity - $item['quantity']);
            $product->save();

            $shippingDetails = $this->formatShippingAddress($shippingAddress);
            if($payment_method === 'C'){
            ProcessOrder::dispatch(
                $landing_data,
                $customer->full_name,
                $invoiceEmail,
                $order->order_id
            );
            }
            DB::commit();

            // IPS redirect
            if ($payment_method === 'IPS') {
                $ipsUrl = $this->generateIpsPaymentUrl($order, $grandtotal, $customer);
            
                ProcessOrder::dispatch(
                $landing_data,
                $customer->full_name,
                $invoiceEmail,
                $order->order_id
              );
              
                return response()->json([
                    'success' => true,
                    'message' => 'Redirect to IPS for payment',
                    'order_id' => $order->order_id,
                    'payment_url' => $ipsUrl,
                    'payment_status' => 'pending', // ← Add this
                    'transaction_id' => $transactionId, // ← And this
                ], 201);
            }


            return response()->json([
                'success' => true,
                'message' => 'Order placed successfully',
                'order_id' => $order->order_id
            ], 201);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Buy now failed: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Failed to place order',
                'error' => $e->getMessage()
            ], 500);
        }
    }
    
    
        public function checkValley(Request $request)
    {
        $request->validate([
            'address_id' => 'required|integer|exists:customer_address_book,id',
        ]);

        $customer = Auth::user();
        $address = $this->getAddress($customer->id, $request->address_id);
        Log::info('valley for address', [
            'address' => $address->toArray()
        ]);

        $isValley = Helpers::isInsideValley($address->city->city ?? $address->city->id ?? null);
        Log::info('Checking valley for address', [
            'id' => $address->id,
            'city' => $address->city->city ?? $address->city->id ?? null
        ]);

        return response()->json([
            'success' => true,
            'inside_valley' => $isValley,
        ]);
    }




    public function get_order_cancel_reasons()
    {
        $reasons = OrderCancelReasons::active()
            ->where('reason_type', 'cancel')
            ->where('reason_for', 'customer')
            ->get();
        
        try {
            return response()->json(['success' => true, 'message' => 'Cancel Reasons fetched successfully.', 'reasons' => $reasons], 200);
        } catch (\Exception $e) {
            Log::error('Exception occurred while fetching cancel reasons', ['error' => $e->getMessage()]);
            return response()->json([
                'success' => false,
                'message' => 'Failed to get cancel reasons',
                'error' => $e->getMessage()
            ], 500);
        }
        
    }
    
    public function get_order_return_reasons()
    {
        $reasons = OrderCancelReasons::active()
            ->where('reason_type', 'return')
            ->where('reason_for', 'customer')
            ->get();
        
        try {
            return response()->json(['success' => true, 'message' => 'Return Reasons fetched successfully.', 'reasons' => $reasons], 200);
        } catch (\Exception $e) {
            Log::error('Exception occurred while fetching return reasons', ['error' => $e->getMessage()]);
            return response()->json([
                'success' => false,
                'message' => 'Failed to get return reasons',
                'error' => $e->getMessage()
            ], 500);
        }
        
    }

    // public function add_to_cancel(Request $request)
    // {
    //     $validator = Validator::make($request->all(), [     
    //         'order_id' => 'required|integer|exists:orders,order_id',
    //         'reason_id' => 'required|integer|exists:order_cancel_reasons,id',
    //         'reason_description' => 'required|string',
    //         'policy_checked' => 'required|in:Y,N'
    //     ]);
        
    //     if ($validator->fails()) {
    //         return response()->json(['success' => false, 'message' => 'Validation errors', 'errors' => Helpers::error_processor($validator)], 403);
    //     }
        
    //     $customer = Auth::user();
    //     $customerId = $customer->id;
    //     try {
    //         DB::beginTransaction();
    //         $order = Order::where('order_id', $request->order_id)->where('customer_id', $customerId)->first();
    //         if (!in_array($order->order_status, ['processing'])) {
    //             return response()->json([
    //                 'success' => false,
    //                 'message' => 'Order cannot be cancelled in its current status.'
    //             ], 403);
    //         }
    //         $order->order_status = 'cancelled';
    //         $order->save();
            
    //         // Restore stock
    //         $orderItems = OrderItem::where('order_id', $order->order_id)->get();

    //         foreach ($orderItems as $item) {
    //             $product = Product::where('product_code', $item->product_code)->first();
    //             if ($product) {
    //                 $product->available_quantity += $item->quantity;
    //                 $product->stock_quantity += $item->quantity;
    //                 $product->save();
    //             }
    //         }

    //         OrderItemCancel::create([
    //             'order_id' => $request->order_id,
    //             'cancel_reason' => $request->reason_id,
    //             'reason_description' => $request->reason_description,
    //             'policy_checked' => $request->policy_checked,
    //             'cancelled_by' => 'customer',
    //         ]);

    //         DB::commit();

    //         return response()->json([
    //             'success' => true,
    //             'message' => 'Order cancelled successfully',
    //             'order_id' => $request->order_id
    //         ], 201);

    //     } catch (\Exception $e) {
    //         DB::rollBack();

    //         return response()->json([
    //             'success' => false,
    //             'message' => 'Failed to cancel order',
    //             'error' => $e->getMessage()
    //         ], 500);
    //     }
    // }
    
    public function add_to_cancel(Request $request)
    {
        // 1. Validate request
        $validator = Validator::make($request->all(), [
            'order_id' => 'required|integer|exists:orders,order_id',
            'reason_id' => 'required|integer|exists:order_cancel_reasons,id',
            'reason_description' => 'required|string',
            'policy_checked' => 'required|in:Y,N'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation errors',
                'errors' => Helpers::error_processor($validator)
            ], 403);
        }

        $customer = Auth::user();
        $customerId = $customer->id;

        try {
            DB::beginTransaction();

            // 2. Fetch order
            $order = Order::where('order_id', $request->order_id)
                          ->where('customer_id', $customerId)
                          ->first();

            if (!$order) {
                return response()->json([
                    'success' => false,
                    'message' => 'Order not found.'
                ], 404);
            }

            if (!in_array($order->order_status, ['processing'])) {
                return response()->json([
                    'success' => false,
                    'message' => 'Order cannot be cancelled in its current status.'
                ], 403);
            }

            // 3. Update order status
            $order->order_status = 'cancelled';
            $order->save();

            // 4. Restore stock
            $orderItems = OrderItem::where('order_id', $order->order_id)->get();
            foreach ($orderItems as $item) {
                $product = Product::where('product_code', $item->product_code)->first();
                if ($product) {
                    $product->available_quantity += $item->quantity;
                    $product->stock_quantity += $item->quantity;
                    $product->save();
                }
            }

            // 5. Save cancellation reason
            OrderItemCancel::create([
                'order_id' => $request->order_id,
                'cancel_reason' => $request->reason_id,
                'reason_description' => $request->reason_description,
                'policy_checked' => $request->policy_checked,
                'cancelled_by' => 'customer',
            ]);

            DB::commit();

            // 6. Prepare order items array for email
            $orderItemsArray = $orderItems->map(function($item) {
            $unitPrice = $item->price ?? 0;  // Price per unit
            $finalPrice = $item->subtotal ?? ($unitPrice * $item->quantity); // Total for this item

            return [
            'product_name' => $item->product->product_name ?? $item->product_code ?? 'N/A', // Use product relation
            'quantity'     => $item->quantity,
            'unit_price'   => $unitPrice,
            'final_price'  => $finalPrice,
            ];
            })->toArray();


            // 7. Landing data for email (optional)
            $landingData = [
                'company_name' => 'Garg Dental',
                'company_logo_header' => asset('https://gargdental.omsok.com/storage/app/public/system/2025-04-11-67f8daa12c707.png')
            ];

            // 8. Queue cancellation email
            try {
                Mail::to($customer->email)
                    ->queue(new OrderCancelledMail(
                        $order->order_id,
                        $request->reason_description,
                        $orderItemsArray,
                        $customer->full_name,
                        $landingData
                    ));
            } catch (\Exception $e) {
                \Log::error('Order Cancel Mail Error: ' . $e->getMessage());
            }

            return response()->json([
                'success' => true,
                'message' => 'Order cancelled successfully',
                'order_id' => $request->order_id
            ], 201);

        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => 'Failed to cancel order',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function add_to_return(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'order_id' => 'required|integer|exists:orders,order_id',
            'reason_id' => 'required|integer|exists:order_cancel_reasons,id',
            'reason_description' => 'required|string',
            'images' => 'nullable|array', // multiple images
            'images.*' => 'image|mimes:jpg,jpeg,png,gif|max:2048' // प्रत्येक image validate
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation errors',
                'errors' => Helpers::error_processor($validator)
            ], 403);
        }

        $customer = Auth::user();
        $customerId = $customer->id;

        try {
            DB::beginTransaction();

            $order = Order::where('order_id', $request->order_id)
                ->where('customer_id', $customerId)
                ->first();

            if (!in_array($order->order_status, ['delivered'])) {
                return response()->json([
                    'success' => false,
                    'message' => 'Order cannot be returned in its current status.'
                ], 403);
            }

            $order->order_status = 'returned';
            $order->save();

            $returnId = Helpers::generateReturnId();

            // images save
            $imagePaths = [];
            if ($request->hasFile('images')) {
                foreach ($request->file('images') as $image) {
                    $filename = time() . '_' . $image->getClientOriginalName();
                    $image->storeAs('returns', $filename, 'public');
                    $imagePaths[] = $filename;
                }
            }

            OrderReturn::create([
                'return_id' => $returnId,
                'order_id' => $request->order_id,
                'return_reason' => $request->reason_id,
                'return_description' => $request->reason_description,
                'images' => !empty($imagePaths) ? json_encode($imagePaths) : null,
                Log::info('Return images', ['paths' => $imagePaths])
            ]);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Order return process initiated.',
                'return_id' => $returnId
            ], 201);
        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => 'Failed to return order',
                'error' => $e->getMessage()
            ], 500);
        }
    }
    
    
//      public function get_return_orders_list()
// {
  
//     try {
//         $orderReturns = OrderReturn::with(['order.customer'])
//             ->get();

//         return response()->json([
//             'success' => true,
//             'message' => 'Return List fetched successfully.',
//             'returns' => $orderReturns
//         ], 200);

//     } catch (\Exception $e) {
//         Log::error('Exception occurred while fetching return orders', [
//             'error' => $e->getMessage()
//         ]);

//         return response()->json([
//             'success' => false,
//             'message' => 'Failed to get return orders',
//             'error' => $e->getMessage()
//         ], 500);
//     }
// }

public function get_return_orders_list()
    {

        try {
             $customerId = Auth::id(); // get logged-in user's ID

        $orderReturns = OrderReturn::whereIn('order_id', function ($query) use ($customerId) {
            $query->select('order_id')
                  ->from('orders')
                  ->where('customer_id', $customerId);
        })->get();

        Log::info('Fetched return orders for user', [
            'user_id' => $customerId,
            'count' => $orderReturns->count()
        ]);
      
            return response()->json([
                'success' => true,
                'message' => 'Return List fetched successfully.',
                'returns' => $orderReturns
            ], 200);
        } catch (\Exception $e) {
            Log::error('Exception occurred while fetching return orders', [
                'error' => $e->getMessage()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Failed to get return orders',
                'error' => $e->getMessage()
            ], 500);
        }
    }

}

