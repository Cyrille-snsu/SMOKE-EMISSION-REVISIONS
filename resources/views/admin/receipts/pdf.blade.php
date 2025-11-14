<!DOCTYPE html>
<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>Emission Test Receipt - {{ $schedule->id }}</title>
    <style>
        body { 
            font-family: Arial, sans-serif; 
            font-size: 12px; 
            line-height: 1.5;
        }
        .header { 
            text-align: center; 
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 2px solid #000;
        }
        .header h1 { 
            margin: 0; 
            font-size: 20px; 
            color: #1a365d; 
        }
        .header p { 
            margin: 5px 0 0; 
            color: #4a5568; 
        }
        .receipt-info {
            margin: 20px 0;
        }
        .receipt-info p {
            margin: 5px 0;
        }
        table { 
            width: 100%; 
            border-collapse: collapse; 
            margin: 15px 0;
        }
        th, td { 
            border: 1px solid #000; 
            padding: 8px; 
            text-align: left; 
        }
        th { 
            background-color: #f0f0f0; 
            font-weight: 600; 
        }
        .text-right { 
            text-align: right; 
        }
        .text-center { 
            text-align: center; 
        }
        .total-box {
            margin: 20px 0;
            padding: 10px;
            border: 1px solid #000;
            background-color: #f9f9f9;
        }
        .footer {
            margin-top: 30px;
            padding-top: 10px;
            border-top: 1px solid #000;
            font-size: 10px;
            text-align: center;
        }
        .watermark {
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%) rotate(-45deg);
            font-size: 80px;
            opacity: 0.1;
            z-index: -1;
            white-space: nowrap;
        }
    </style>
</head>
<body>
    <div class="watermark">OFFICIAL RECEIPT</div>
    
    <div class="header">
        <h1>SUPER CARRY EMISSION TESTING CENTER</h1>
        <p>123 Test Street, Test City, Philippines</p>
        <p>Contact: (123) 456-7890 | Email: info@emissiontest.ph</p>
    </div>

    <div class="receipt-info">
        <p><strong>Receipt #:</strong> {{ strtoupper(Str::random(8)) }}</p>
        <p><strong>Date:</strong> {{ now()->format('F j, Y h:i A') }}</p>
        <p><strong>Customer:</strong> {{ $schedule->user->name }}</p>
        <p><strong>Vehicle:</strong> {{ $schedule->vehicle->make }} {{ $schedule->vehicle->model }} ({{ $schedule->vehicle->plate_number }})</p>
        <p><strong>Test Type:</strong> {{ ucfirst($schedule->test_type) }}</p>
        <p><strong>Scheduled Date:</strong> {{ \Carbon\Carbon::parse($schedule->test_date)->format('F j, Y') }} at {{ $schedule->test_time }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th>Description</th>
                <th class="text-right">Amount (Pesos)</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>Emission Testing Fee</td>
                <td class="text-right">{{ number_format($schedule->total_amount, 2) }}</td>
            </tr>
            <tr>
                <td class="text-right"><strong>Total Amount:</strong></td>
                <td class="text-right"><strong>{{ number_format($schedule->total_amount, 2) }}</strong></td>
            </tr>
            <tr>
                <td class="text-right"><strong>Amount Paid:</strong></td>
                <td class="text-right"><strong>{{ number_format($schedule->total_amount, 2) }}</strong></td>
            </tr>
            <tr>
                <td class="text-right"><strong>Change:</strong></td>
                <td class="text-right"><strong>0.00</strong></td>
            </tr>
        </tbody>
    </table>

    <div class="total-box">
        <p class="text-center"><strong>AMOUNT IN WORDS:</strong></p>
        <p class="text-center">{{ $amountInWords }} PESOS ONLY</p>
    </div>

    <div style="margin-top: 30px;">
        <p>Payment Method: {{ ucfirst($schedule->payment_method ?? 'Cash') }}</p>
        <p>Payment Status: <strong>PAID</strong></p>
        <p>Transaction ID: {{ $schedule->transaction_id ?? 'N/A' }}</p>
    </div>

    <div style="margin-top: 50px;">
        <div style="width: 50%; float: left; text-align: center;">
            <p>_________________________</p>
            <p>Customer's Signature</p>
        </div>
        <div style="width: 50%; float: right; text-align: center;">
            <p>_________________________</p>
            <p>Authorized Representative</p>
        </div>
        <div style="clear: both;"></div>
    </div>

    <div class="footer">
        <p><strong>PLEASE PRESENT THIS RECEIPT TO THE STAFF UPON ARRIVAL</strong></p>
        <p>This is a computer-generated receipt. No signature required.</p>
        <p>For inquiries, please contact our customer service.</p>
    </div>
</body>
</html>
