<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Update</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 20px;
        }
        .container {
            background-color: #ffffff;
            border-radius: 5px;
            max-width: 700px;
            margin: auto;
            padding: 20px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        .header {
            text-align: center;
            margin-bottom: 20px;
        }
        .header img {
            max-width: 200px;
            height: auto;
        }
        h1, h2 {
            color: #333;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
        }
        table th, table td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }
        table th {
            background-color: #f2f2f2;
        }
        .remarks {
            margin-top: 20px;
            font-weight: bold;
        }
        .footer {
            text-align: center;
            margin-top: 30px;
            font-size: 14px;
            color: #777;
        }
    </style>
</head>
<body>
<div class="container">
    <div class="header">
        @if(isset($landingData['company_logo_header']))
            <img src="{{ $landingData['company_logo_header'] }}" alt="{{ $landingData['company_name'] ?? 'Garg Dental' }}">
        @endif
    </div>

    <div class="content">
        <h1>
            @if($status == 'cancelled')
                Order Cancellation Confirmation
            @elseif($status == 'shipped')
                Your Order Has Been Shipped
            @elseif($status == 'delivered')
                Order Delivered Successfully
            @else
                Order Update
            @endif
        </h1>

        <p>Dear {{ $customerName }},</p>

        @if($status == 'cancelled')
            <p>We are sorry to inform you that your order number <strong>#{{ $orderNumber }}</strong> has been cancelled.</p>
        @elseif($status == 'shipped')
            <p>Your order number <strong>#{{ $orderNumber }}</strong> has been shipped.</p>
                @if($status == 'shipped' && !empty($shippingCarrier))
    <p><strong>Shipping Carrier:</strong> {{ $shippingCarrier }}</p>
                @endif
        @elseif($status == 'delivered')
            <p>Your order number <strong>#{{ $orderNumber }}</strong> has been delivered.</p>
        @endif

        <h2>Order Details:</h2>
        <table>
            <thead>
                <tr>
                    <th>Product</th>
                    <th>Quantity</th>
                    <th>Unit Price</th>
                    <th>Final Price</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($orderItems as $item)
                    <tr>
                        <td>{{ $item['product_name'] ?? 'N/A' }}</td>
                        <td>{{ $item['quantity'] ?? 0 }}</td>
                        <td>{{ isset($item['unit_price']) ? number_format($item['unit_price'], 2) : 'N/A' }}</td>
                        <td>
    @php
        $final = isset($item['final_price']) ? $item['final_price'] : 0;

        // ✅ Add shipping only once for entire order
        if (!empty($shippingCharge)) {
            $final += $shippingCharge;
        }
    @endphp

    {{ number_format($final, 2) }}
</td>

                    </tr>
                @empty
                    <tr>
                        <td colspan="4">No items found for this order.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        @if(!empty($remarks))
            <p class="remarks">Remarks: {{ $remarks }}</p>
        @endif

        <p>If you have any questions regarding your order, please contact our customer support.</p>
         <p style="margin-top:30px">— <br><strong>Team Garg Dental Pvt. Ltd.</strong></p>
        <div class="m_-6208515298623357940contact-info">
                <p><a class="m_-6208515298623357940website" href="https://dentalnepal.com/" target="_blank" data-saferedirecturl="https://www.google.com/url?q=https://gargdental.com/&amp;source=gmail&amp;ust=1758538257036000&amp;usg=AOvVaw1CxFfKXJLyCJLmwlezSw3F">https://dentalnepal.com/</a> | 01-4536276</p>
            </div>
    </div>

    <div class="footer">
        <p>Thank you for choosing {{ $landingData['company_name'] ?? 'Our Company' }}.</p>
        <p>&copy; {{ date('Y') }} {{ $landingData['company_name'] ?? 'Our Company' }}. All rights reserved.</p>
    </div>
</div>
</body>
</html>
