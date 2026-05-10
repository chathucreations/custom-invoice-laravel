<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Invoice {{ $invoice->invoice_number }}</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
            color: #333;
            line-height: 1.5;
            padding: 40px;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 40px;
            padding-bottom: 20px;
            border-bottom: 3px solid #1e3a5f;
        }

        .company-info {
            flex: 1;
        }

        .company-logo {
            max-width: 150px;
            max-height: 80px;
            margin-bottom: 10px;
        }

        .company-name {
            font-size: 24px;
            font-weight: bold;
            color: #1e3a5f;
            margin-bottom: 5px;
        }

        .company-details {
            font-size: 12px;
            color: #666;
        }

        .invoice-title {
            text-align: right;
        }

        .invoice-title h1 {
            font-size: 36px;
            color: #1e3a5f;
            font-weight: 300;
            letter-spacing: 2px;
        }

        .invoice-meta {
            font-size: 13px;
            color: #666;
            margin-top: 10px;
        }

        .invoice-meta p {
            margin-bottom: 3px;
        }

        .addresses {
            display: flex;
            justify-content: space-between;
            margin-bottom: 30px;
        }

        .address-box {
            width: 45%;
        }

        .address-box h3 {
            font-size: 12px;
            text-transform: uppercase;
            color: #1e3a5f;
            letter-spacing: 1px;
            margin-bottom: 10px;
            padding-bottom: 5px;
            border-bottom: 1px solid #eee;
        }

        .address-box p {
            font-size: 13px;
            color: #555;
        }

        .address-box strong {
            color: #333;
            font-size: 14px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }

        thead th {
            background-color: #1e3a5f;
            color: #fff;
            padding: 12px 15px;
            text-align: left;
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        thead th.text-center {
            text-align: center;
        }

        thead th.text-right {
            text-align: right;
        }

        tbody td {
            padding: 12px 15px;
            font-size: 13px;
            border-bottom: 1px solid #eee;
        }

        tbody td.text-center {
            text-align: center;
        }

        tbody td.text-right {
            text-align: right;
        }

        tbody tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        .totals {
            float: right;
            width: 300px;
        }

        .totals table {
            margin-bottom: 0;
        }

        .totals td {
            padding: 8px 15px;
            font-size: 13px;
        }

        .totals tr:last-child {
            background-color: #1e3a5f;
            color: #fff;
        }

        .totals tr:last-child td {
            font-weight: bold;
            font-size: 16px;
            border: none;
        }

        .totals .label {
            text-align: right;
            color: #666;
        }

        .totals .value {
            text-align: right;
        }

        .totals tr:last-child .label,
        .totals tr:last-child .value {
            color: #fff;
        }

        .payment-summary {
            clear: both;
            margin-top: 30px;
            padding: 15px;
            background-color: #f5f7fa;
            border-left: 3px solid #1e3a5f;
        }

        .payment-summary h3 {
            font-size: 14px;
            color: #1e3a5f;
            margin-bottom: 10px;
            text-transform: uppercase;
        }

        .payment-summary table {
            margin-bottom: 0;
        }

        .payment-summary td {
            padding: 6px 15px;
            font-size: 13px;
        }

        .payment-summary .balance {
            color: #dc3545;
            font-weight: bold;
        }

        .payment-summary .paid {
            color: #28a745;
        }

        .transactions {
            clear: both;
            margin-top: 30px;
        }

        .transactions h3 {
            font-size: 14px;
            color: #1e3a5f;
            margin-bottom: 10px;
            text-transform: uppercase;
        }

        .transactions table {
            font-size: 12px;
        }

        .transactions thead th {
            background-color: #2c5282;
            padding: 8px 12px;
        }

        .transactions tbody td {
            padding: 8px 12px;
        }

        .footer {
            clear: both;
            margin-top: 60px;
            padding-top: 20px;
            border-top: 1px solid #eee;
            text-align: center;
            font-size: 11px;
            color: #999;
        }

        .notes {
            margin-top: 40px;
            padding: 15px;
            background-color: #f9f9f9;
            border-left: 3px solid #1e3a5f;
        }

        .notes h4 {
            font-size: 12px;
            text-transform: uppercase;
            color: #1e3a5f;
            margin-bottom: 5px;
        }

        .notes p {
            font-size: 12px;
            color: #666;
        }

        .clearfix::after {
            content: "";
            display: table;
            clear: both;
        }
    </style>
</head>
<body>
    <div class="header">
        <div class="company-info">
            @if($company && $company->logo)
                <img src="{{ public_path('storage/' . $company->logo) }}" alt="Logo" class="company-logo">
            @endif
            @if($company)
                <div class="company-name">{{ $company->name }}</div>
                <div class="company-details">
                    @if($company->address)
                        {{ $company->address }}<br>
                    @endif
                    @if($company->email)
                        {{ $company->email }}<br>
                    @endif
                    @if($company->phone)
                        {{ $company->phone }}
                    @endif
                </div>
            @endif
        </div>
        <div class="invoice-title">
            <h1>INVOICE</h1>
            <div class="invoice-meta">
                <p><strong>Invoice #:</strong> {{ $invoice->invoice_number }}</p>
                <p><strong>Date:</strong> {{ $invoice->invoice_date->format('M d, Y') }}</p>
                @if($invoice->due_date)
                    <p><strong>Due Date:</strong> {{ $invoice->due_date->format('M d, Y') }}</p>
                @endif
                <p><strong>Status:</strong> {{ $invoice->status }}</p>
            </div>
        </div>
    </div>

    <div class="addresses">
        <div class="address-box">
            <h3>Bill To</h3>
            <p>
                <strong>{{ $invoice->customer->name }}</strong><br>
                @if($invoice->customer->address)
                    {{ $invoice->customer->address }}<br>
                @endif
                @if($invoice->customer->email)
                    {{ $invoice->customer->email }}<br>
                @endif
                @if($invoice->customer->phone)
                    {{ $invoice->customer->phone }}
                @endif
            </p>
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th style="width: 5%;">#</th>
                <th style="width: 45%;">Description</th>
                <th class="text-center" style="width: 15%;">Qty</th>
                <th class="text-right" style="width: 17%;">Unit Price</th>
                <th class="text-right" style="width: 18%;">Amount</th>
            </tr>
        </thead>
        <tbody>
            @foreach($invoice->items as $index => $item)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $item->item_name }}</td>
                    <td class="text-center">{{ $item->quantity }}</td>
                    <td class="text-right">Rs. {{ number_format($item->unit_price, 2) }}</td>
                    <td class="text-right">Rs. {{ number_format($item->line_total, 2) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="clearfix">
        <div class="totals">
            <table>
                <tr>
                    <td class="label">Subtotal</td>
                    <td class="value">Rs. {{ number_format($invoice->subtotal, 2) }}</td>
                </tr>
                @if($invoice->discount > 0)
                    <tr>
                        <td class="label">Discount</td>
                        <td class="value">-Rs. {{ number_format($invoice->discount, 2) }}</td>
                    </tr>
                @endif
                <tr>
                    <td class="label">Total Amount</td>
                    <td class="value">Rs. {{ number_format($invoice->total, 2) }}</td>
                </tr>
                @if($invoice->paid_amount > 0)
                    <tr>
                        <td class="label">Total Paid</td>
                        <td class="value paid">Rs. {{ number_format($invoice->paid_amount, 2) }}</td>
                    </tr>
                    <tr>
                        <td class="label">Balance Due</td>
                        <td class="value balance">Rs. {{ number_format($invoice->balance, 2) }}</td>
                    </tr>
                @endif
            </table>
        </div>
    </div>

    @if($invoice->transactions->count() > 0)
        <div class="transactions">
            <h3>Payment History</h3>
            <table>
                <thead>
                    <tr>
                        <th style="width: 20%;">Date</th>
                        <th style="width: 25%;">Payment Method</th>
                        <th style="width: 20%;">Amount</th>
                        <th style="width: 35%;">Notes</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($invoice->transactions as $transaction)
                        <tr>
                            <td>{{ $transaction->payment_date->format('M d, Y') }}</td>
                            <td>{{ $transaction->payment_method ?? '-' }}</td>
                            <td class="text-right">Rs. {{ number_format($transaction->amount, 2) }}</td>
                            <td>{{ $transaction->notes ?? '-' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif

    @if($invoice->notes)
        <div class="notes">
            <h4>Notes</h4>
            <p>{{ $invoice->notes }}</p>
        </div>
    @endif

    <div class="footer">
        <p>Thank you for your business!</p>
    </div>
</body>
</html>
