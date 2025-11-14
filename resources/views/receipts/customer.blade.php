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
            padding: 20px;
        }
        .header { 
            text-align: center; 
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 2px solid #000;
        }
        .header h1 { 
            margin: 0; 
            font-size: 20px; 
            color: #1a365d; 
            margin-bottom: 5px;
        }
        .header p { 
            margin: 3px 0; 
            color: #4a5568;
            font-size: 14px;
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
        .text-right { text-align: right; }
        .text-center { text-align: center; }
        .total-box {
            margin: 20px 0;
            padding: 10px;
            border: 1px solid #000;
            background-color: #f9f9f9;
        }
        .footer {
            margin-top: 30px;
            padding-top: 15px;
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
            pointer-events: none;
        }
        .note {
            margin: 20px 0;
            padding: 10px;
            background-color: #fff8e1;
            border-left: 4px solid #ffc107;
            font-size: 11px;
        }
        .signature {
            margin-top: 40px;
            text-align: right;
        }
        .signature-line {
            border-top: 1px solid #000;
            width: 200px;
            margin: 40px 0 5px auto;
            text-align: center;
            padding-top: 5px;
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
        <p><strong>Email:</strong> {{ $schedule->user->email }}</p>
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
                <td>Emission Testing Fee (Total)</td>
                <td class="text-right">{{ number_format($schedule->total_amount, 2) }}</td>
            </tr>
            <tr>
                <td>Downpayment (50%)</td>
                <td class="text-right">{{ number_format($schedule->downpayment_amount, 2) }}</td>
            </tr>
            <tr>
                <td class="text-right"><strong>Remaining Balance:</strong></td>
                <td class="text-right"><strong>{{ number_format($schedule->getRemainingBalance(), 2) }}</strong></td>
            </tr>
            <tr>
                <td class="text-right"><strong>Amount Paid:</strong></td>
                <td class="text-right"><strong>{{ number_format($schedule->downpayment_amount, 2) }}</strong></td>
            </tr>
        </tbody>
    </table>

    <div class="total-box">
        <p class="text-center"><strong>AMOUNT IN WORDS:</strong></p>
        <p class="text-center">{{ $amountInWords }}</p>
    </div>

    <div class="note">
        <p><strong>IMPORTANT:</strong> Please present this receipt along with a valid ID when you arrive for your scheduled emission test.</p>
        <p>For any questions or rescheduling, please contact our office at least 24 hours before your appointment.</p>
    </div>

    <div class="signature">
        <div class="signature-line">Authorized Signature</div>
    </div>

    <div class="footer">
        <p><strong>THANK YOU FOR CHOOSING SUPER CARRY EMISSION TESTING CENTER</strong></p>
        <p>This is a computer-generated receipt. No signature required.</p>
        <p>For inquiries, please contact our customer service at (123) 456-7890 or email info@emissiontest.ph</p>
    </div>
</body>
</html>
