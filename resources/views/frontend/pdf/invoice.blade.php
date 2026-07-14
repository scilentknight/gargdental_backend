<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Invoice - {{ $landing_data['company_name'] }}</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Arial', 'Helvetica', sans-serif;
            line-height: 1.5;
            color: #000;
            background-color: #fff;
            font-size: 14px;
        }
        
        .container {
            width: 100%;
            max-width: 800px;
            margin: auto;
            /*padding-left: 20px; */
            background: white;
        }
        
        /* Header Section */
        .header {
            border-bottom: 2px solid #000;
            padding-bottom: 20px;
            margin-bottom: 30px;
            width: 100%;
        }
        .header td {
            vertical-align: top;
        }
        
        .company-info h1 {
            font-size: 24px;
            font-weight: bold;
            margin-bottom: 5px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        
        .company-info p {
            font-size: 12px;
            color: #333;
            margin-bottom: 3px;
        }
        
        .invoice-title h2 {
            font-size: 28px;
            font-weight: bold;
            margin-bottom: 10px;
            text-transform: uppercase;
            letter-spacing: 2px;
            text-align: right;
        }
        
        .invoice-number {
            font-size: 16px;
            font-weight: bold;
            margin-bottom: 5px;
            text-align: right;
        }
        
        .invoice-date {
            font-size: 12px;
            color: #666;
            text-align: right;
        }
        
        /* Info Section (Now Table) */
        .info-table {
            width: 100%;
            margin-bottom: 20px;
            border-collapse: collapse;
        }
        .info-table td {
            vertical-align: top;
            padding: 0 10px;
            width: 50%;
        }
        
        .info-box h3 {
            font-size: 14px;
            font-weight: bold;
            text-transform: uppercase;
            border-bottom: 1px solid #000;
            padding-bottom: 8px;
            margin-bottom: 15px;
            letter-spacing: 0.5px;
        }
        
        .info-row {
            margin-bottom: 8px;
        }
        
        .info-label {
            font-weight: bold;
            display: inline-block;
            width: 100px;
            color: #333;
        }
        
        .info-value {
            display: inline-block;
        }
        
        .status-badge {
            display: inline-block;
            padding: 4px 10px;
            border: 1px solid #000;
            font-size: 11px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .status-badge.processing { background-color: #fff; color: #000; }
        .status-badge.shipped { background-color: #f0f0f0; color: #000; }
        .status-badge.delivered { background-color: #e0e0e0; color: #000; }
        .status-badge.cancelled { background-color: #fff; color: #666; border-color: #666; }
        .status-badge.paid { background-color: #000; color: #fff; }
        .status-badge.unpaid { background-color: #fff; color: #000; }
        .status-badge.due { background-color: #f5f5f5; color: #333; }
        
        /* Items Table */
        .items-section { margin-bottom: 30px; }
        .items-title {
            font-size: 16px;
            font-weight: bold;
            text-transform: uppercase;
            border-bottom: 2px solid #000;
            padding-bottom: 10px;
            margin-bottom: 20px;
            letter-spacing: 1px;
        }
        .items-table {
            width: 100%;
            border-collapse: collapse;
            border: 2px solid #000;
        }
        .items-table th {
            background-color: #000;
            color: #fff;
            padding: 12px 10px;
            text-align: left;
            font-weight: bold;
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .items-table td {
            padding: 10px;
            border-bottom: 1px solid #ccc;
            vertical-align: top;
        }
        .items-table tbody tr:last-child td { border-bottom: none; }
        .items-table .text-center { text-align: center; }
        .items-table .text-right { text-align: right; font-weight: bold; }
        .product-name { font-weight: bold; margin-bottom: 3px; }
        .product-sku { font-size: 11px; color: #666; }
        
        /* Totals Section */
        .totals-section { margin-top: 20px; border-top: 1px solid #000; padding-top: 15px; }
        .totals-table {
            width: 300px;
            margin-left: auto;
            border-collapse: collapse;
        }
        .totals-table td {
            padding: 8px 15px;
            border-bottom: 1px solid #ddd;
        }
        .totals-table .label { font-weight: bold; text-align: right; color: #333; }
        .totals-table .amount { text-align: right; font-weight: bold; width: 120px; }
        .grand-total { border-top: 2px solid #000; border-bottom: 2px solid #000; background-color: #f5f5f5; }
        .grand-total td { padding: 12px 15px; font-size: 16px; font-weight: bold; }
        
        /* Additional Info */
        .additional-info {
            margin: 20px 0;
            padding: 15px;
            border-left: 3px solid #000;
            background-color: #f9f9f9;
        }
        
        /* Footer */
        .footer {
            margin-top: 50px;
            text-align: center;
            border-top: 1px solid #ccc;
            padding-top: 20px;
            font-size: 12px;
            color: #666;
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Header -->
        <table class="header" width="100%">
            <tr>
                <td width="60%">
                    <div class="company-info">
                        <h1>{{ $landing_data['company_name'] }}</h1>
                        <p>123 Dental Plaza, Medical District</p>
                        <p>Kathmandu, Nepal 44600</p>
                        <p>Phone: +977-1-1234567 | Email: info@gargdental.com</p>
                        <p>VAT No: 123456789 | PAN: 987654321</p>
                    </div>
                </td>
                <td width="40%" align="right">
                    <div class="invoice-title">
                        <h2>Invoice</h2>
                        <div class="invoice-number">#{{ $order->order_id }}</div>
                        <div class="invoice-date">Date: {{ now()->format('F j, Y') }}</div>
                        <div class="invoice-date">Generated: {{ now()->format('M j, Y H:i:s') }}</div>
                    </div>
                </td>
            </tr>
        </table>
        
        <!-- Customer and Order Info (Table-based) -->
        <table class="info-table">
            <tr>
                <td>
                    <div class="info-box">
                        <h3>Bill To</h3>
                        <div class="info-row"><span class="info-label">Name:</span><span class="info-value">{{ $order->customer->full_name }}</span></div>
                        <div class="info-row"><span class="info-label">Email:</span><span class="info-value">{{ $order->customer->email }}</span></div>
                        <div class="info-row"><span class="info-label">Phone:</span><span class="info-value">{{ $order->customer->phone }}</span></div>
                        <div class="info-row"><span class="info-label">Customer Since:</span><span class="info-value">{{ $order->customer->created_at->format('M j, Y') }}</span></div>
                        <div class="info-row"><span class="info-label">Address:</span>
                            <span class="info-value">
                                {{ $order->deliveryInformation->address }}<br>
                                {{ $order->deliveryInformation->zone->zone_name }}, {{ $order->deliveryInformation->city->city }}<br>
                                {{ $order->deliveryInformation->province->province_name }}
                            </span>
                        </div>
                    </div>
                </td>
                <td>
                    <div class="info-box">
                        <h3>Order Details</h3>
                        <div class="info-row"><span class="info-label">Order ID:</span><span class="info-value">{{ $order->order_id }}</span></div>
                        <div class="info-row"><span class="info-label">Order Date:</span><span class="info-value">{{ $order->created_at->format('F j, Y') }}</span></div>
                        <div class="info-row"><span class="info-label">Status:</span><span class="info-value"><span class="status-badge {{ $order->order_status }}">{{ ucfirst($order->order_status) }}</span></span></div>
                        <div class="info-row"><span class="info-label">Payment:</span>
                            <span class="info-value">
                                <span class="status-badge {{ $order->payment_status }}">{{ ucfirst($order->payment_status) }}</span>
                                @if ($order->orderPayment && $order->orderPayment->due_amount > 0)
                                    <span class="status-badge due">Due Remaining</span>
                                @endif
                            </span>
                        </div>
                        <div class="info-row"><span class="info-label">Total Items:</span><span class="info-value">{{ $order->total_items }}</span></div>
                        @if($order->order_status == 'delivered' && $order->delivered_at)
                        <div class="info-row"><span class="info-label">Delivery:</span><span class="info-value">{{ $order->delivered_at->format('F j, Y') }}</span></div>
                        @endif
                    </div>
                </td>
            </tr>
        </table>
        
        <!-- Order Cancelled Info -->
        @if($order->order_status == 'cancelled' && $order->cancellation_reason)
        <div class="additional-info">
            <strong>⚠️ Order Cancelled</strong><br>
            <strong>Reason:</strong> {{ $order->cancellation_reason }}
        </div>
        @endif
        
        <!-- Items Table -->
        <div class="items-section">
            <div class="items-title">Items Ordered</div>
            <table class="items-table">
                <thead>
                    <tr>
                        <th width="8%">No.</th>
                        <th width="50%">Product Description</th>
                        <th width="10%" class="text-center">Qty</th>
                        <th width="16%" class="text-right">Unit Price</th>
                        <th width="16%" class="text-right">Amount</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($order->orderItems as $item)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>
                            <div class="product-name">{{ $item->product->product_name }}</div>
                            @if($item->product->sku)
                                <div class="product-sku">SKU: {{ $item->product->sku }}</div>
                            @endif
                        </td>
                        <td class="text-center">{{ $item->quantity }}</td>
                        <td class="text-right">Rs. {{ number_format($item->actual_price, 2) }}</td>
                        <td class="text-right">Rs. {{ number_format($item->subtotal_without_tax, 2) }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        
        <!-- Totals -->
        <div class="totals-section">
            <table class="totals-table">
                <tr><td class="label">Subtotal:</td><td class="amount">Rs. {{ number_format($order->subtotal_without_tax, 2) }}</td></tr>
                <tr><td class="label">Tax (13%):</td><td class="amount">Rs. {{ number_format($order->tax, 2) }}</td></tr>
                <tr><td class="label">Shipping:</td><td class="amount">Rs. {{ number_format($order->shipping_cost, 2) }}</td></tr>
                @if($order->discount > 0)
                <tr><td class="label">Discount:</td><td class="amount">- Rs. {{ number_format($order->discount, 2) }}</td></tr>
                @endif
                <tr class="grand-total"><td class="label">TOTAL AMOUNT:</td><td class="amount">Rs. {{ number_format($order->total_amount, 2) }}</td></tr>
            </table>
        </div>
        
        <!-- Payment Info -->
        @if ($order->orderPayment && $order->orderPayment->due_amount > 0)
        <div class="additional-info">
            <strong>💰 Payment Information</strong><br>
            <strong>Amount Paid:</strong> Rs. {{ number_format($order->total_amount - $order->orderPayment->due_amount, 2) }}<br>
            <strong>Due Amount:</strong> Rs. {{ number_format($order->orderPayment->due_amount, 2) }}
        </div>
        @endif
        
        <!-- Footer -->
        <div class="footer">
            <p><strong>Thank you for your business!</strong></p>
            <p>For any queries regarding this invoice, please contact us at info@gargdental.com or call +977-1-1234567</p>
            <p>Payment Terms: Net 30 days | All prices are in Nepalese Rupees (NPR)</p>
            @if($order->payment_status == 'unpaid')
            <p><strong>Note:</strong> Please ensure payment is made within the specified terms. Late payments may incur additional charges.</p>
            @endif
        </div>
    </div>
</body>
</html>
