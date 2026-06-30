<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Invoice #INV-{{ $invoice->id }}</title>
    <style>
        body {
            font-family: 'Helvetica Neue', 'Helvetica', Helvetica, Arial, sans-serif;
            color: #2D3748;
            margin: 0;
            padding: 0;
            font-size: 13px;
            line-height: 1.5;
        }
        .invoice-container {
            max-width: 800px;
            margin: 0 auto;
            padding: 20px;
        }
        /* Header structure using a table for clean alignment */
        .header-table {
            width: 100%;
            border-bottom: 2px solid #E2E8F0;
            padding-bottom: 20px;
            margin-bottom: 25px;
        }
        .header-logo-cell {
            text-align: left;
            vertical-align: top;
        }
        .header-logo-text {
            font-size: 24px;
            font-weight: 800;
            color: #4F46E5;
            letter-spacing: -0.5px;
        }
        .header-subtext {
            font-size: 11px;
            color: #718096;
            margin-top: 4px;
        }
        .header-meta-cell {
            text-align: right;
            vertical-align: top;
        }
        .invoice-title {
            font-size: 20px;
            font-weight: 800;
            color: #1A202C;
            text-transform: uppercase;
            margin: 0;
        }
        .invoice-id {
            font-size: 16px;
            color: #4F46E5;
            font-weight: 700;
            margin: 4px 0 0 0;
        }

        /* Detail column layout using table */
        .details-table {
            width: 100%;
            margin-bottom: 30px;
        }
        .details-cell {
            width: 50%;
            vertical-align: top;
        }
        .section-title {
            font-size: 10px;
            font-weight: 700;
            text-transform: uppercase;
            color: #A0AEC0;
            letter-spacing: 1px;
            margin-bottom: 8px;
            border-bottom: 1px solid #EDF2F7;
            padding-bottom: 4px;
            width: 90%;
        }
        .detail-row {
            margin-bottom: 6px;
        }
        .detail-label {
            font-size: 11px;
            color: #718096;
        }
        .detail-value {
            font-weight: 600;
            color: #2D3748;
        }

        /* Line items table styling */
        .items-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 30px;
        }
        .items-table th {
            background-color: #F7FAFC;
            border-bottom: 2px solid #E2E8F0;
            color: #4A5568;
            font-size: 10px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            padding: 10px;
            text-align: left;
        }
        .items-table td {
            border-bottom: 1px solid #E2E8F0;
            padding: 12px 10px;
            font-size: 12px;
            color: #4A5568;
        }
        .items-table .text-right {
            text-align: right;
        }

        /* Financial summary block */
        .summary-wrapper {
            width: 100%;
            margin-top: 15px;
        }
        .summary-table {
            width: 280px;
            float: right;
            border-collapse: collapse;
        }
        .summary-row td {
            padding: 6px 8px;
            font-size: 12px;
        }
        .summary-label {
            color: #718096;
            text-align: left;
        }
        .summary-value {
            font-weight: 600;
            color: #2D3748;
            text-align: right;
        }
        .summary-divider {
            border-top: 1px solid #E2E8F0;
        }
        .balance-due-row td {
            padding-top: 10px;
            font-size: 14px;
            font-weight: 800;
        }
        .balance-due-label {
            color: #1A202C;
        }
        .balance-due-value {
            color: #E53E3E;
        }

        /* Clearfloat */
        .clearfix::after {
            content: "";
            clear: both;
            display: table;
        }

        /* Footer terms/notes */
        .footer-note {
            margin-top: 60px;
            border-top: 1px solid #E2E8F0;
            padding-top: 15px;
            text-align: center;
            font-size: 11px;
            color: #A0AEC0;
        }
    </style>
</head>
<body>
    <div class="invoice-container">
        <!-- Header -->
        <table class="header-table">
            <tr>
                <td class="header-logo-cell">
                    <div class="header-logo-text">Tailor Management</div>
                    <div class="header-subtext">Premium Custom Stitching & Design</div>
                </td>
                <td class="header-meta-cell">
                    <h1 class="invoice-title">Invoice</h1>
                    <div class="invoice-id">#INV-{{ $invoice->id }}</div>
                    <div class="header-subtext" style="margin-top: 6px;">
                        Date: {{ $invoice->created_at->format('M d, Y') }}
                    </div>
                </td>
            </tr>
        </table>

        <!-- Details Grid -->
        <table class="details-table">
            <tr>
                <!-- Client Details -->
                <td class="details-cell">
                    <div class="section-title">Bill To</div>
                    <div class="detail-row">
                        <span class="detail-label">Name:</span>
                        <span class="detail-value">{{ $invoice->order->customer->name }}</span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">Phone:</span>
                        <span class="detail-value">{{ $invoice->order->customer->phone }}</span>
                    </div>
                    @if($invoice->order->customer->email)
                        <div class="detail-row">
                            <span class="detail-label">Email:</span>
                            <span class="detail-value">{{ $invoice->order->customer->email }}</span>
                        </div>
                    @endif
                    @if($invoice->order->customer->address)
                        <div class="detail-row" style="margin-top: 8px;">
                            <span class="detail-label" style="display: block; margin-bottom: 2px;">Address:</span>
                            <span class="detail-value" style="font-weight: normal; color: #4A5568;">
                                {{ $invoice->order->customer->address }}
                            </span>
                        </div>
                    @endif
                </td>

                <!-- Order Details -->
                <td class="details-cell">
                    <div class="section-title">Order Info</div>
                    <div class="detail-row">
                        <span class="detail-label">Order Number:</span>
                        <span class="detail-value" style="color: #4F46E5;">{{ $invoice->order->order_number }}</span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">Order Date:</span>
                        <span class="detail-value">{{ $invoice->order->created_at->format('M d, Y') }}</span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">Delivery Date:</span>
                        <span class="detail-value">{{ \Carbon\Carbon::parse($invoice->order->delivery_date)->format('M d, Y') }}</span>
                    </div>
                    @if($invoice->order->rackLocation)
                        <div class="detail-row" style="margin-top: 8px;">
                            <span class="detail-label">Storage Location:</span>
                            <span class="detail-value" style="color: #2D3748; background-color: #EDF2F7; padding: 2px 6px; border-radius: 4px;">
                                {{ $invoice->order->rackLocation->rack_name }} - Position {{ $invoice->order->rackLocation->rack_no }}
                            </span>
                        </div>
                    @endif
                </td>
            </tr>
        </table>

        <!-- Items Table -->
        <table class="items-table">
            <thead>
                <tr>
                    <th>Item & Dress Type</th>
                    <th>Service Category</th>
                    <th class="text-right">Quantity</th>
                    <th class="text-right">Unit Price</th>
                    <th class="text-right">Total Price</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td style="font-weight: 600; color: #2D3748;">
                        {{ $invoice->order->dress_type }}
                        @if($invoice->order->measurement)
                            <div style="font-size: 10px; font-weight: normal; color: #718096; margin-top: 4px;">
                                Specs: {{ Str::limit($invoice->order->measurement, 50) }}
                            </div>
                        @endif
                    </td>
                    <td>
                        {{ $invoice->order->service?->name ?? 'Custom Tailoring' }}
                    </td>
                    <td class="text-right">
                        {{ $invoice->order->quantity }}
                    </td>
                    <td class="text-right">
                        ${{ number_format($invoice->order->price, 2) }}
                    </td>
                    <td class="text-right" style="font-weight: 600; color: #2D3748;">
                        ${{ number_format($invoice->order->price * $invoice->order->quantity, 2) }}
                    </td>
                </tr>
            </tbody>
        </table>

        <!-- Summary -->
        <div class="summary-wrapper clearfix">
            <table class="summary-table">
                <tr class="summary-row">
                    <td class="summary-label">Total Amount:</td>
                    <td class="summary-value">${{ number_format($invoice->total_amount, 2) }}</td>
                </tr>
                <tr class="summary-row">
                    <td class="summary-label">Advance Paid:</td>
                    <td class="summary-value" style="color: #319795;">${{ number_format($invoice->advance_amount, 2) }}</td>
                </tr>
                <tr class="summary-row summary-divider balance-due-row">
                    <td class="summary-label balance-due-label">Balance Due:</td>
                    <td class="summary-value balance-due-value">${{ number_format($invoice->balance_amount, 2) }}</td>
                </tr>
            </table>
        </div>

        <!-- Footer -->
        <div class="footer-note">
            <p>Thank you for your business! If you have any questions, please contact us at +91 9497820885</p>
            <p style="margin-top: 6px; font-size: 9px; color: #CBD5E0;">Powered by Tailor Management System</p>
        </div>
    </div>
</body>
</html>
