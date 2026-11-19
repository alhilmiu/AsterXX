<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Invoice {{ $invoice->invoice_number }}</title>
    <style>
        @page {
            margin: 32px 36px 56px 36px;
        }
        body {
            font-family: DejaVu Sans, Helvetica, Arial, sans-serif;
            font-size: 11px;
            color: #1e293b;
            line-height: 1.5;
            margin: 0;
            padding: 0;
        }
        /* Corporate Navy Header Banner */
        .header-banner {
            background-color: #080E1D;
            color: #F8FAFC;
            padding: 22px 26px;
            border-bottom: 4px solid #2864F0;
            margin-bottom: 22px;
        }
        .header-table {
            width: 100%;
            border-collapse: collapse;
        }
        .header-table td {
            vertical-align: middle;
        }
        .brand-logo {
            height: 36px;
            width: auto;
            display: block;
            margin-bottom: 6px;
        }
        .company-sub {
            font-size: 9.5px;
            color: #A7B4C8;
            line-height: 1.4;
        }
        .doc-badge {
            text-align: right;
        }
        .doc-type {
            font-size: 20px;
            font-weight: bold;
            color: #60A5FA;
            letter-spacing: 1px;
            margin: 0;
        }
        .doc-num {
            font-size: 12px;
            font-weight: bold;
            color: #F8FAFC;
            margin-top: 3px;
        }
        .status-pill {
            display: inline-block;
            margin-top: 6px;
            padding: 3px 10px;
            font-size: 9px;
            font-weight: bold;
            text-transform: uppercase;
            background-color: #111D35;
            color: #60A5FA;
            border: 1px solid #2864F0;
        }
        /* Meta & Client Info Box */
        .meta-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 18px;
        }
        .meta-box {
            background-color: #f8fafc;
            border: 1px solid #e2e8f0;
            padding: 12px 15px;
            vertical-align: top;
        }
        .section-label {
            font-size: 9px;
            font-weight: bold;
            text-transform: uppercase;
            color: #2864F0;
            letter-spacing: 0.5px;
            margin-bottom: 4px;
        }
        .client-name {
            font-size: 13px;
            font-weight: bold;
            color: #080E1D;
            margin-bottom: 2px;
        }
        .meta-row {
            width: 100%;
            border-collapse: collapse;
        }
        .meta-row td {
            padding: 2px 0;
            font-size: 10.5px;
        }
        .meta-key {
            color: #64748b;
            width: 45%;
        }
        .meta-val {
            color: #0f172a;
            font-weight: bold;
            text-align: right;
        }
        /* Items Table */
        .items-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 18px;
        }
        .items-table thead {
            display: table-header-group;
        }
        .items-table tr {
            page-break-inside: avoid;
        }
        .items-table th {
            background-color: #080E1D;
            color: #F8FAFC;
            padding: 9px 10px;
            font-size: 10px;
            font-weight: bold;
            text-transform: uppercase;
            text-align: left;
            border-bottom: 2px solid #2864F0;
        }
        .items-table td {
            padding: 9px 10px;
            border-bottom: 1px solid #e2e8f0;
            vertical-align: top;
            word-wrap: break-word;
        }
        .items-table tbody tr:nth-child(even) {
            background-color: #f8fafc;
        }
        .item-name {
            font-weight: bold;
            color: #0f172a;
            font-size: 11px;
        }
        .item-desc {
            font-size: 9.5px;
            color: #475569;
            margin-top: 3px;
            white-space: pre-line;
        }
        /* Summary & Notes */
        .summary-wrapper {
            width: 100%;
            border-collapse: collapse;
            page-break-inside: avoid;
        }
        .notes-col {
            width: 52%;
            vertical-align: top;
            padding-right: 16px;
        }
        .totals-col {
            width: 48%;
            vertical-align: top;
        }
        .notes-box {
            background-color: #f8fafc;
            border: 1px solid #e2e8f0;
            padding: 10px 12px;
            margin-bottom: 10px;
            font-size: 9.5px;
            color: #334155;
        }
        .totals-table {
            width: 100%;
            border-collapse: collapse;
            border: 1px solid #cbd5e1;
        }
        .totals-table td {
            padding: 6px 12px;
            font-size: 10.5px;
            border-bottom: 1px solid #e2e8f0;
        }
        .totals-final td {
            background-color: #080E1D;
            color: #F8FAFC;
            font-size: 11.5px;
            font-weight: bold;
            padding: 9px 12px;
        }
        .totals-outstanding td {
            background-color: #f1f5f9;
            font-size: 11.5px;
            font-weight: bold;
            padding: 9px 12px;
            border-bottom: none;
        }
        /* Payments History Table */
        .payments-section {
            margin-top: 16px;
            page-break-inside: avoid;
        }
        .payments-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 9.5px;
        }
        .payments-table th {
            background-color: #0D1528;
            color: #F8FAFC;
            padding: 6px 8px;
            text-align: left;
            font-weight: bold;
        }
        .payments-table td {
            padding: 6px 8px;
            border-bottom: 1px solid #e2e8f0;
        }
        /* Fixed Footer */
        .footer {
            position: fixed;
            bottom: -36px;
            left: 0;
            right: 0;
            height: 28px;
            border-top: 1px solid #cbd5e1;
            padding-top: 6px;
            font-size: 9px;
            color: #64748b;
        }
    </style>
</head>
<body>
    @php
        $companyName = \App\Models\SiteSetting::get('company_name', 'AsterX Solution');
        $companyTagline = \App\Models\SiteSetting::get('company_tagline', 'Truly Made for You.');
        $companyEmail = \App\Models\SiteSetting::get('company_email', 'admin@asterx.dev');
        $companyPhone = \App\Models\SiteSetting::get('whatsapp_number') ?: \App\Models\SiteSetting::get('company_phone', '');
        $companyAddress = implode(', ', array_filter([
            \App\Models\SiteSetting::get('company_address'),
            \App\Models\SiteSetting::get('company_city'),
        ]));
        $logoJpg = public_path('images/logo-asterx-pdf.jpg');
        $verifiedPayments = $invoice->payments->filter(fn ($p) => ($p->status->value ?? (string) $p->status) === 'verified');
        $validPaid = (float) $invoice->amount_paid;
        $outstanding = (float) $invoice->amount_due;
    @endphp

    <!-- Header Banner -->
    <div class="header-banner">
        <table class="header-table">
            <tr>
                <td style="width: 60%;">
                    @if(file_exists($logoJpg))
                        <img src="{{ $logoJpg }}" alt="{{ $companyName }}" class="brand-logo">
                    @else
                        <div style="font-size: 18px; font-weight: bold; color: #ffffff;">{{ $companyName }}</div>
                    @endif
                    <div class="company-sub">
                        <strong>{{ $companyName }}</strong> &mdash; {{ $companyTagline }}<br>
                        @if($companyEmail) Email: {{ $companyEmail }} @endif
                        @if($companyPhone) &bull; Telp/WA: {{ $companyPhone }} @endif
                        @if($companyAddress) <br>{{ $companyAddress }} @endif
                    </div>
                </td>
                <td style="width: 40%;" class="doc-badge">
                    <div class="doc-type">INVOICE</div>
                    <div class="doc-num">{{ $invoice->invoice_number }}</div>
                    <div class="status-pill">{{ $invoice->status->label() }}</div>
                </td>
            </tr>
        </table>
    </div>

    <!-- Client & Invoice Meta Information -->
    <table class="meta-table">
        <tr>
            <td class="meta-box" style="width: 52%;">
                <div class="section-label">Ditagihkan Kepada (Klien)</div>
                <div class="client-name">{{ $invoice->client->name ?? '-' }}</div>
                @if(!empty($invoice->client->client_code))
                    <div style="font-size: 9.5px; color: #64748b; margin-bottom: 4px;">Kode Klien: {{ $invoice->client->client_code }}</div>
                @endif
                <div style="font-size: 10px; color: #334155;">
                    @if(!empty($invoice->client->email)) Email: {{ $invoice->client->email }}<br> @endif
                    @if(!empty($invoice->client->phone)) Telp: {{ $invoice->client->phone }}<br> @endif
                    @if(!empty($invoice->client->address)) Alamat: {{ $invoice->client->address }} @endif
                </div>
            </td>
            <td style="width: 2%;"></td>
            <td class="meta-box" style="width: 46%;">
                <div class="section-label">Rincian Tagihan</div>
                <table class="meta-row">
                    <tr>
                        <td class="meta-key">Nomor Invoice</td>
                        <td class="meta-val">{{ $invoice->invoice_number }}</td>
                    </tr>
                    <tr>
                        <td class="meta-key">Referensi Order</td>
                        <td class="meta-val">{{ $invoice->order->order_number ?? '-' }}</td>
                    </tr>
                    <tr>
                        <td class="meta-key">Tanggal Penerbitan</td>
                        <td class="meta-val">{{ $invoice->issue_date ? $invoice->issue_date->format('d M Y') : ($invoice->issued_at ? $invoice->issued_at->format('d M Y') : $invoice->created_at->format('d M Y')) }}</td>
                    </tr>
                    <tr>
                        <td class="meta-key">Tanggal Jatuh Tempo</td>
                        <td class="meta-val">{{ $invoice->due_date ? $invoice->due_date->format('d M Y') : '-' }}</td>
                    </tr>
                    <tr>
                        <td class="meta-key">Status Invoice</td>
                        <td class="meta-val">{{ $invoice->status->label() }}</td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>

    <!-- Invoice Items Table -->
    <table class="items-table">
        <thead>
            <tr>
                <th style="width: 6%; text-align: center;">No</th>
                <th style="width: 46%;">Deskripsi Item / Layanan</th>
                <th style="width: 12%; text-align: center;">Qty</th>
                <th style="width: 18%; text-align: right;">Harga Satuan</th>
                <th style="width: 18%; text-align: right;">Subtotal</th>
            </tr>
        </thead>
        <tbody>
            @foreach($invoice->items as $idx => $item)
                <tr>
                    <td style="text-align: center; color: #64748b;">{{ $idx + 1 }}</td>
                    <td>
                        <div class="item-name">{{ $item->item_name_snapshot }}</div>
                        @if(!empty($item->description_snapshot))
                            <div class="item-desc">{{ $item->description_snapshot }}</div>
                        @endif
                    </td>
                    <td style="text-align: center;">
                        {{ (float) $item->quantity == (int) $item->quantity ? number_format($item->quantity, 0, ',', '.') : number_format($item->quantity, 2, ',', '.') }}
                        {{ $item->unit ?? 'unit' }}
                    </td>
                    <td style="text-align: right;">Rp {{ number_format((float) $item->unit_price, 0, ',', '.') }}</td>
                    <td style="text-align: right; font-weight: bold; color: #0f172a;">Rp {{ number_format((float) $item->line_subtotal, 0, ',', '.') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <!-- Summary, Notes & Terms -->
    <table class="summary-wrapper">
        <tr>
            <td class="notes-col">
                @if(!empty($invoice->notes))
                    <div class="notes-box">
                        <div class="section-label">Catatan Pembayaran (Notes)</div>
                        <div style="white-space: pre-line;">{{ $invoice->notes }}</div>
                    </div>
                @endif

                @if(!empty($invoice->terms))
                    <div class="notes-box">
                        <div class="section-label">Syarat &amp; Ketentuan (Terms &amp; Conditions)</div>
                        <div style="white-space: pre-line;">{{ $invoice->terms }}</div>
                    </div>
                @endif
            </td>
            <td class="totals-col">
                <table class="totals-table">
                    <tr>
                        <td style="color: #475569;">Subtotal</td>
                        <td style="text-align: right; font-weight: bold;">Rp {{ number_format((float) $invoice->subtotal, 0, ',', '.') }}</td>
                    </tr>
                    @if((float) $invoice->discount_amount > 0)
                        <tr>
                            <td style="color: #dc2626;">
                                Diskon
                                @if(in_array($invoice->discount_type, ['percent', 'percentage'], true))
                                    ({{ number_format((float) $invoice->discount_value, 0) }}%)
                                @endif
                            </td>
                            <td style="text-align: right; color: #dc2626; font-weight: bold;">- Rp {{ number_format((float) $invoice->discount_amount, 0, ',', '.') }}</td>
                        </tr>
                    @endif
                    @if((float) $invoice->tax_amount > 0 || $invoice->tax_enabled)
                        <tr>
                            <td style="color: #475569;">Pajak / PPN ({{ number_format((float) $invoice->tax_rate, 2, ',', '.') }}%)</td>
                            <td style="text-align: right; font-weight: bold;">+ Rp {{ number_format((float) $invoice->tax_amount, 0, ',', '.') }}</td>
                        </tr>
                    @endif
                    <tr class="totals-final">
                        <td>Total Invoice</td>
                        <td style="text-align: right; color: #60A5FA;">Rp {{ number_format((float) $invoice->total, 0, ',', '.') }}</td>
                    </tr>
                    <tr>
                        <td style="color: #16a34a; font-weight: bold;">Total Pembayaran Valid</td>
                        <td style="text-align: right; color: #16a34a; font-weight: bold;">Rp {{ number_format($validPaid, 0, ',', '.') }}</td>
                    </tr>
                    <tr class="totals-outstanding">
                        <td style="color: {{ $outstanding > 0 ? '#dc2626' : '#0f172a' }};">Outstanding (Sisa Tagihan)</td>
                        <td style="text-align: right; color: {{ $outstanding > 0 ? '#dc2626' : '#16a34a' }};">Rp {{ number_format($outstanding, 0, ',', '.') }}</td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>

    <!-- Verified Payment History Summary -->
    @if($verifiedPayments->isNotEmpty())
        <div class="payments-section">
            <div class="section-label" style="margin-bottom: 6px;">Ringkasan Riwayat Pembayaran Terverifikasi (Valid)</div>
            <table class="payments-table">
                <thead>
                    <tr>
                        <th style="width: 20%;">Tanggal Bayar</th>
                        <th style="width: 25%;">Metode Pembayaran</th>
                        <th style="width: 30%;">Referensi / Catatan</th>
                        <th style="width: 25%; text-align: right;">Nominal Terverifikasi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($verifiedPayments as $pay)
                        <tr>
                            <td>{{ $pay->payment_date ? $pay->payment_date->format('d M Y') : '-' }}</td>
                            <td>{{ $pay->payment_method->label() }}</td>
                            <td>{{ $pay->external_reference ?: ($pay->notes ?: '-') }}</td>
                            <td style="text-align: right; font-weight: bold; color: #16a34a;">Rp {{ number_format((float) $pay->amount, 0, ',', '.') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif

    <!-- Footer -->
    <div class="footer">
        <table style="width: 100%; border-collapse: collapse;">
            <tr>
                <td>{{ $companyName }} &mdash; {{ $companyTagline }} | Dokumen tagihan resmi.</td>
                <td style="text-align: right;">{{ $invoice->invoice_number }}</td>
            </tr>
        </table>
    </div>

    <script type="text/php">
        if (isset($pdf)) {
            $font = $fontMetrics->getFont("DejaVu Sans", "normal");
            $pdf->page_text(500, 812, "Hal. {PAGE_NUM} / {PAGE_COUNT}", $font, 8, array(0.39, 0.45, 0.54));
        }
    </script>
</body>
</html>
