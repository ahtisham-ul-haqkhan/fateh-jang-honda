<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Receipt #{{ $sale->invoice_number }} — Fateh Jang Honda</title>
    <link rel="icon" type="image/png" href="{{ asset('images/honda-logo.png') }}">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        * {
            box-sizing: border-box;
        }
        body {
            margin: 0;
            padding: 16px 8px;
            background: #e5e7eb;
            font-family: Arial, Helvetica, sans-serif;
            color: #000;
            font-size: 11px;
        }
        .toolbar {
            max-width: 310px;
            margin: 0 auto 12px;
            display: flex;
            justify-content: space-between;
            gap: 8px;
        }
        .btn {
            border: 1px solid #111;
            background: #fff;
            color: #111;
            padding: 6px 12px;
            font-size: 12px;
            font-weight: 600;
            border-radius: 6px;
            cursor: pointer;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }
        .btn-primary {
            background: #cc0000;
            border-color: #cc0000;
            color: #fff;
        }
        .receipt {
            width: 80mm;
            max-width: 310px;
            margin: 0 auto;
            background: #fff;
            padding: 10px 8px 14px;
            box-shadow: 0 4px 18px rgba(0, 0, 0, 0.12);
        }
        .header-top {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 4px;
        }
        .vert-meta {
            writing-mode: vertical-rl;
            transform: rotate(180deg);
            font-size: 10px;
            line-height: 1.15;
            font-weight: 700;
            white-space: nowrap;
        }
        .vert-meta-right {
            writing-mode: vertical-rl;
            font-size: 10px;
            line-height: 1.15;
            font-weight: 700;
            white-space: nowrap;
        }
        .logo-wrap {
            flex: 1;
            text-align: center;
        }
        .logo-wrap img {
            max-width: 120px;
            max-height: 58px;
            object-fit: contain;
            filter: grayscale(100%) contrast(130%);
        }
        .brand-title {
            text-align: center;
            font-size: 17px;
            font-weight: 900;
            letter-spacing: 2px;
            margin-top: 2px;
        }
        .center-text {
            text-align: center;
        }
        .address-line {
            font-size: 10.5px;
            font-weight: 700;
            line-height: 1.3;
        }
        .cashier-line {
            font-size: 10px;
            font-weight: 600;
            margin-top: 3px;
        }
        .customer-heading {
            text-align: center;
            font-size: 14px;
            font-weight: 700;
            margin: 4px 0 6px;
        }
        .inv-meta {
            display: flex;
            justify-content: space-between;
            font-size: 10px;
            font-weight: 700;
            margin-bottom: 4px;
        }
        table.items-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 9.5px;
            table-layout: fixed;
        }
        table.items-table th,
        table.items-table td {
            border: 1px solid #000;
            padding: 3px 2px;
            vertical-align: top;
            word-wrap: break-word;
            overflow-wrap: break-word;
        }
        table.items-table th {
            font-weight: 700;
            text-align: center;
            background: #f8f8f8;
        }
        .text-right { text-align: right; }
        .text-center { text-align: center; }
        .totals-block {
            margin-top: 6px;
            font-size: 13px;
            font-weight: 700;
        }
        .totals-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 2px;
        }
        .net-bill-box {
            border: 1.5px solid #000;
            margin: 6px 0;
        }
        .net-bill-top {
            display: flex;
            align-items: stretch;
        }
        .net-bill-label {
            width: 58px;
            border-right: 1px solid #000;
            text-align: center;
            font-size: 11px;
            font-weight: 800;
            line-height: 1.15;
            padding: 4px 2px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }
        .net-bill-amount {
            flex: 1;
            display: flex;
            align-items: baseline;
            justify-content: flex-end;
            gap: 4px;
            padding: 4px 6px;
            font-family: 'Courier New', Courier, monospace;
            font-size: 24px;
            font-weight: 900;
            letter-spacing: 0.5px;
        }
        .net-bill-amount span.rs {
            font-family: Arial, Helvetica, sans-serif;
            font-size: 12px;
            font-weight: 800;
        }
        .amount-words {
            border-top: 1px solid #000;
            padding: 2px 4px;
            font-size: 9px;
            font-weight: 600;
        }
        .cash-block {
            font-size: 13px;
            font-weight: 700;
            margin: 6px 0 8px;
        }
        .terms {
            font-size: 9.5px;
            line-height: 1.45;
            margin-bottom: 10px;
        }
        .fbr-footer {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 6px;
            margin-bottom: 6px;
        }
        .fbr-left {
            display: flex;
            align-items: center;
            gap: 6px;
            flex: 1;
        }
        .fbr-badge {
            border: 2px solid #000;
            padding: 3px 4px;
            text-align: center;
            font-weight: 900;
            line-height: 1;
        }
        .fbr-badge .fbr-top {
            font-size: 10px;
            letter-spacing: 1px;
        }
        .fbr-badge .fbr-pos {
            font-size: 16px;
            letter-spacing: 1px;
        }
        .fbr-badge .fbr-sub {
            font-size: 5.5px;
            letter-spacing: 0.3px;
        }
        .fbr-details {
            font-size: 8.5px;
            line-height: 1.3;
            font-weight: 700;
        }
        .qr-box {
            width: 58px;
            height: 58px;
            flex-shrink: 0;
        }
        .footer-note {
            text-align: center;
            font-size: 8.5px;
            line-height: 1.35;
            font-weight: 600;
        }

        @media print {
            body {
                background: #fff;
                padding: 0;
            }
            .toolbar {
                display: none !important;
            }
            .receipt {
                box-shadow: none;
                margin: 0;
                width: 80mm;
                max-width: none;
                padding: 2mm;
            }
            @page {
                size: 80mm auto;
                margin: 2mm;
            }
        }
    </style>
</head>
<body>
    <div class="toolbar">
        <a href="{{ route('pos.sales') }}" class="btn">
            <i class="bi bi-arrow-left"></i> POS Sales
        </a>
        <button type="button" class="btn btn-primary" onclick="window.print()">
            <i class="bi bi-printer"></i> Print Receipt
        </button>
    </div>

    <div class="receipt">
        <div class="header-top">
            <div class="vert-meta">NTN:<br>3995569-9</div>
            <div class="logo-wrap">
                <img src="{{ asset('images/honda-logo.png') }}" alt="Honda">
                <!-- <div class="brand-title">HONDA</div> -->
            </div>
            <div class="vert-meta-right">STRN:<br>2300399556915</div>
        </div>

        <div class="center-text address-line">
            Kohat Road, Fateh Jang Attock<br>
            03015116687 &nbsp;&nbsp; 03355116687
        </div>

        <div class="cashier-line">{{ $sale->creator?->name ?? 'Admin' }}</div>
        <div class="customer-heading">{{ $sale->customer_name }}</div>

        <div class="inv-meta">
            <span>Inv. No. {{ $sale->invoice_number }}</span>
            <span>{{ $sale->sold_at->timezone('Asia/Karachi')->format('d/m/Y h:i:s A') }}</span>
        </div>

        <table class="items-table">
            <thead>
                <tr>
                    <th style="width: 7%;">S#</th>
                    <th style="width: 15%;">Cod</th>
                    <th style="width: 28%;">Description</th>
                    <th style="width: 15%;">Price</th>
                    <th style="width: 12%;">Tax</th>
                    <th style="width: 8%;">Qty</th>
                    <th style="width: 15%;">Total</th>
                </tr>
            </thead>
            <tbody>
                @php $totalQty = 0; @endphp
                @foreach ($sale->items as $item)
                    @php $totalQty += $item->quantity; @endphp
                    <tr>
                        <td class="text-center">{{ $loop->iteration }}</td>
                        <td>{{ $item->part_number }}</td>
                        <td>{{ $item->part_name }}</td>
                        <td class="text-right">{{ number_format((float) $item->unit_price, 1) }}</td>
                        <td class="text-right">
                            {{ number_format((float) $item->gst_percentage, 1) }}%<br>
                            {{ number_format((float) $item->tax_amount, 2) }}
                        </td>
                        <td class="text-center">{{ number_format((float) $item->quantity, 1) }}</td>
                        <td class="text-right">{{ number_format((float) $item->line_total, 1) }}</td>
                    </tr>
                @endforeach

                @if ((float) $sale->labor_fee > 0)
                    @php $totalQty += 1; @endphp
                    <tr>
                        <td class="text-center">{{ $sale->items->count() + 1 }}</td>
                        <td>LABOR</td>
                        <td>Mechanic Mazdoori{{ $sale->mechanic ? ' (' . $sale->mechanic->name . ')' : '' }}</td>
                        <td class="text-right">{{ number_format((float) $sale->labor_fee, 1) }}</td>
                        <td class="text-right">0.0%</td>
                        <td class="text-center">1.0</td>
                        <td class="text-right">{{ number_format((float) $sale->labor_fee, 1) }}</td>
                    </tr>
                @endif

                <tr>
                    <td colspan="4" class="text-right"><strong></strong></td>
                    <td class="text-right"><strong>{{ number_format((float) $sale->tax_total, 2) }}</strong></td>
                    <td class="text-center"><strong>{{ number_format((float) $totalQty, 1) }}</strong></td>
                    <td class="text-right"><strong>{{ number_format((float) ($sale->subtotal + $sale->tax_total), 1) }}</strong></td>
                </tr>
            </tbody>
        </table>

        <div class="totals-block">
            <div class="totals-row">
                <span>Total :</span>
                <span>{{ number_format((float) $sale->subtotal, 2) }}</span>
            </div>
            <div class="totals-row">
                <span>Taxes :</span>
                <span>{{ number_format((float) $sale->tax_total, 2) }}</span>
            </div>
            @if ((float) $sale->discount > 0)
                <div class="totals-row">
                    <span>Discount :</span>
                    <span>-{{ number_format((float) $sale->discount, 2) }}</span>
                </div>
            @endif
            <div class="totals-row">
                <span>FBR POS Fee :</span>
                <span>{{ number_format((float) $sale->fbr_pos_fee, 1) }}</span>
            </div>
        </div>

        <div class="net-bill-box">
            <div class="net-bill-top">
                <div class="net-bill-label">
                    <span>NET</span>
                    <span>TOTAL</span>
                    <span>BILL</span>
                </div>
                <div class="net-bill-amount">
                    <span>{{ number_format((float) $sale->grand_total, 2, '.', '') }}</span>
                    <span class="rs">Rs</span>
                </div>
            </div>
            <div class="amount-words">{{ $sale->amountInWords() }}</div>
        </div>

        <div class="cash-block">
            <div class="totals-row">
                <span>Cash Received:</span>
                <span>{{ number_format((float) $sale->cash_received, 2) }}</span>
            </div>
            <div class="totals-row">
                <span>Change Return:</span>
                <span>{{ number_format((float) $sale->change_return, 2) }}</span>
            </div>
        </div>

        <div class="terms">
            1) Items once sold will not be taken back<br>
            2) Exchange within 3 day with original Invoice.
        </div>

        <div class="fbr-footer">
            <div class="fbr-left">
                <div class="fbr-badge">
                    <div class="fbr-top">FBR</div>
                    <div class="fbr-pos">POS</div>
                    <div class="fbr-sub">INVOICING SYSTEM</div>
                </div>
                <div class="fbr-details">
                    FBR Invoice No.<br>
                    {{ $sale->fbr_invoice_no ?? $sale->invoice_number }}<br>
                    NTN: &nbsp;&nbsp; 3995569-9<br>
                    STRN: &nbsp; 2300399556915
                </div>
            </div>
            <div id="receiptQrCode" class="qr-box"></div>
        </div>

        <div class="footer-note">
            Thank You to Visit Fateh Jang Honda Centre<br>
            {{ $sale->sold_at->timezone('Asia/Karachi')->format('d/m/Y h:i:s A') }}. Hope to see you soon.
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/qrcodejs@1.0.0/qrcode.min.js"></script>
    <script>
        (function () {
            const qrTarget = document.getElementById('receiptQrCode');
            if (qrTarget && typeof QRCode !== 'undefined') {
                new QRCode(qrTarget, {
                    text: @json($sale->fbr_invoice_no ?? $sale->invoice_number),
                    width: 58,
                    height: 58,
                    colorDark: '#000000',
                    colorLight: '#ffffff',
                    correctLevel: QRCode.CorrectLevel.M
                });
            }

            @if (request()->boolean('autoprint'))
                window.addEventListener('load', function () {
                    setTimeout(function () {
                        window.print();
                    }, 250);
                });
            @endif
        })();
    </script>
</body>
</html>
