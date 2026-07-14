<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Cancelled</title>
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
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            max-width: 600px;
            margin: auto;
            padding: 20px;
        }
        .header {
            text-align: center;
            margin-bottom: 20px;
        }
        .header img {
            max-width: 100%;
            height: auto;
        }
        .content {
            margin-bottom: 20px;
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
        a {
            display: inline-block;
            margin-top: 20px;
            padding: 10px 15px;
            background-color: #007BFF;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            text-align: center;
        }
        .footer {
            text-align: center;
            margin-top: 20px;
            font-size: 14px;
            color: #777;
        }
    </style>
</head>
<body>


<div class="container" style="font-family: Arial, sans-serif; background-color:#f4f4f4; padding:20px;">
    <div class="header" style="text-align:center; margin-bottom:20px;">
        @if(isset($landingData['company_logo_header']))
            <img src="{{ $landingData['company_logo_header'] }}" alt="{{ $landingData['company_name'] ?? 'Garg Dental' }}" style="max-width:200px; max-height:200px;">
        @endif
    </div>
    
    <div class="content">
        <h1>Order Cancellation Confirmation</h1>
        <p>Dear {{ $customerName }},</p>
        <p>Your order number <strong>{{ $orderNumber }}</strong> has been cancelled.</p>
    
        <h2>Order Cancelled Details:</h2>
        <table style="width:100%; border-collapse: collapse; margin:20px 0;">
            <thead>
                <tr>
                    <th style="border:1px solid #ddd; padding:8px;">Product</th>
                    <th style="border:1px solid #ddd; padding:8px;">Quantity</th>
                    <th style="border:1px solid #ddd; padding:8px;">Unit Price</th>
                    <th style="border:1px solid #ddd; padding:8px;">Final Price</th>
                </tr>
            </thead>
            <tbody>
                @if(is_array($orderItems) && count($orderItems) > 0)
                    @foreach ($orderItems as $item)
                        <tr>
                            <td style="border:1px solid #ddd; padding:8px;">{{ $item['product_name'] ?? 'N/A' }}</td>
                            <td style="border:1px solid #ddd; padding:8px;">{{ $item['quantity'] ?? 'N/A' }}</td>
                            <td>{{ isset($item['unit_price']) ? number_format($item['unit_price'], 2) : 'N/A' }}</td>
                            <td>{{ isset($item['final_price']) ? number_format($item['final_price'], 2) : 'N/A' }}</td>
                        </tr>
                    @endforeach
                @else
                    <tr>
                        <td colspan="4" style="border:1px solid #ddd; padding:8px;">No order items available</td>
                    </tr>
                @endif
            </tbody>
        </table>

        <p><b>Remarks:</b> {{ $remarks }}</p>
        <p>If you have any questions about your cancellation, please contact our customer service team.</p>
        <p style="margin-top:30px">— <br><strong>Team Garg Dental Pvt. Ltd.</strong></p>
        <div class="m_-6208515298623357940contact-info">
                <p><a class="m_-6208515298623357940website" href="https://dentalnepal.com/" target="_blank" data-saferedirecturl="https://www.google.com/url?q=https://gargdental.com/&amp;source=gmail&amp;ust=1758538257036000&amp;usg=AOvVaw1CxFfKXJLyCJLmwlezSw3F">https://dentalnepal.com/</a> | 01-4536276</p>
            </div>
    </div>
    
    <div class="footer" style="text-align:center; margin-top:20px; font-size:14px; color:#777;">
        <p>Thank you for trusting {{ $landingData['company_name'] ?? 'Garg Dental' }} — your smile is our priority!</p>
        <p>&copy; {{ date('Y') }} {{ $landingData['company_name'] ?? 'Garg Dental' }}. All rights reserved.</p>
    </div>
</div>

</body>
</html>
