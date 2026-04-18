<!DOCTYPE html>
<html>
<head>
    <style>
        body { font-family: 'Helvetica', sans-serif; padding: 40px; }
        .header { display: flex; justify-content: space-between; border-bottom: 2px solid #333; padding-bottom: 20px; }
        .invoice-title { font-size: 30px; font-weight: bold; color: #4f46e5; }
        .details { margin-top: 30px; }
        .table { width: 100%; border-collapse: collapse; margin-top: 40px; }
        .table th, .table td { border: 1px solid #eee; padding: 12px; text-align: left; }
        .footer { margin-top: 60px; text-align: center; color: #666; font-size: 12px; }
        .total { font-size: 20px; font-weight: bold; color: #111; margin-top: 20px; text-align: right; }
    </style>
</head>
<body>
    <div class="header">
        <div class="invoice-title">INVOICE</div>
        <p>Invoice #: {{ $invoice->invoice_number }}</p>
    </div>
    
    <div class="details">
        <div style="float: left;">
            <h3>From:</h3>
            <p><strong>Nexus Enterprise ERP</strong><br>123 Business Way<br>Tech City, TC 10101</p>
        </div>
        <div style="float: right;">
            <h3>Bill To:</h3>
            <p><strong>{{ $invoice->client->name }}</strong><br>{{ $invoice->client->company }}<br>{{ $invoice->client->email }}</p>
        </div>
        <div style="clear: both;"></div>
    </div>

    <table class="table">
        <thead style="background: #f9f9f9;">
            <tr>
                <th>Description</th>
                <th style="text-align: right;">Amount</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>Professional Services - Business Operations Support</td>
                <td style="text-align: right;">${{ number_format($invoice->amount, 2) }}</td>
            </tr>
        </tbody>
    </table>

    <div class="total">
        Grand Total: ${{ number_format($invoice->amount, 2) }}
    </div>

    <div class="footer">
        <p>Please pay the total amount by {{ \Carbon\Carbon::parse($invoice->due_date)->format('F d, Y') }}.</p>
        <p>Thank you for your business!</p>
    </div>
</body>
</html>
