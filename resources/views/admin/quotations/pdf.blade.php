<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Quotation {{ $quotation->quotation_number }}</title>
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
            width: 42%;
        }
        .meta-val {
            color: #0f172a;
            font-weight: bold;
            text-align: right;
        }
        /* Subject Box */
        .subject-bar {
            background-color: #0D1528;
            color: #F8FAFC;
            padding: 10px 15px;
            margin-bottom: 16px;
            border-left: 4px solid #2864F0;
        }
        .subject-title {
            font-size: 12px;
            font-weight: bold;
            color: #ffffff;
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
            width: 54%;
            vertical-align: top;
            padding-right: 16px;
        }
        .totals-col {
            width: 46%;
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
            padding: 7px 12px;
            font-size: 10.5px;
            border-bottom: 1px solid #e2e8f0;
        }
        .totals-final td {
            background-color: #080E1D;
            color: #F8FAFC;
            font-size: 12px;
            font-weight: bold;
            padding: 10px 12px;
            border-bottom: none;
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
                    <div class="doc-type">QUOTATION</div>
                    <div class="doc-num">{{ $quotation->quotation_number }}</div>
                    <div class="status-pill">{{ $quotation->status->label() }}</div>
                </td>
            </tr>
        </table>
    </div>

    <!-- Client & Quotation Meta Information -->
    <table class="meta-table">
        <tr>
            <td class="meta-box" style="width: 54%;">
                <div class="section-label">Ditujukan Kepada (Klien)</div>
                <div class="client-name">{{ $quotation->client->name ?? '-' }}</div>
                @if(!empty($quotation->client->client_code))
                    <div style="font-size: 9.5px; color: #64748b; margin-bottom: 4px;">Kode Klien: {{ $quotation->client->client_code }}</div>
                @endif
                <div style="font-size: 10px; color: #334155;">
                    @if(!empty($quotation->client->email)) Email: {{ $quotation->client->email }}<br> @endif
                    @if(!empty($quotation->client->phone)) Telp: {{ $quotation->client->phone }}<br> @endif
                    @if(!empty($quotation->client->address)) Alamat: {{ $quotation->client->address }} @endif
                </div>
            </td>
            <td style="width: 2%;"></td>
            <td class="meta-box" style="width: 44%;">
                <div class="section-label">Informasi Dokumen</div>
                <table class="meta-row">
                    <tr>
                        <td class="meta-key">Nomor Quotation</td>
                        <td class="meta-val">{{ $quotation->quotation_number }}</td>
                    </tr>
                    <tr>
                        <td class="meta-key">Tanggal Terbit</td>
                        <td class="meta-val">{{ $quotation->issue_date ? $quotation->issue_date->format('d M Y') : $quotation->created_at->format('d M Y') }}</td>
                    </tr>
                    <tr>
                        <td class="meta-key">Berlaku Hingga</td>
                        <td class="meta-val">{{ $quotation->valid_until ? $quotation->valid_until->format('d M Y') : 'Tanpa Batas' }}</td>
                    </tr>
                    <tr>
                        <td class="meta-key">Mata Uang</td>
                        <td class="meta-val">{{ $quotation->currency ?? 'IDR' }} (Rupiah)</td>
                    </tr>
                    <tr>
                        <td class="meta-key">Disiapkan Oleh</td>
                        <td class="meta-val">{{ $quotation->createdBy->name ?? 'Admin AsterX' }}</td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>

    <!-- Subject Bar -->
    <div class="subject-bar">
        <span style="font-size: 9px; text-transform: uppercase; color: #60A5FA; font-weight: bold; display: block;">Subjek Penawaran</span>
        <span class="subject-title">{{ $quotation->subject }}</span>
    </div>

    <!-- Quotation Items Table -->
    <table class="items-table">
        <thead>
            <tr>
                <th style="width: 6%; text-align: center;">No</th>
                <th style="width: 46%;">Deskripsi Layanan / Item</th>
                <th style="width: 12%; text-align: center;">Qty</th>
                <th style="width: 18%; text-align: right;">Harga Satuan</th>
                <th style="width: 18%; text-align: right;">Subtotal</th>
            </tr>
        </thead>
        <tbody>
            @foreach($quotation->items as $idx => $item)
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
                @if(!empty($quotation->notes))
                    <div class="notes-box">
                        <div class="section-label">Catatan Penawaran (Notes)</div>
                        <div style="white-space: pre-line;">{{ $quotation->notes }}</div>
                    </div>
                @endif

                @if(!empty($quotation->terms))
                    <div class="notes-box">
                        <div class="section-label">Syarat &amp; Ketentuan (Terms &amp; Conditions)</div>
                        <div style="white-space: pre-line;">{{ $quotation->terms }}</div>
                    </div>
                @endif
            </td>
            <td class="totals-col">
                <table class="totals-table">
                    <tr>
                        <td style="color: #475569;">Subtotal</td>
                        <td style="text-align: right; font-weight: bold;">Rp {{ number_format((float) $quotation->subtotal, 0, ',', '.') }}</td>
                    </tr>
                    @if((float) $quotation->discount_amount > 0)
                        <tr>
                            <td style="color: #dc2626;">
                                Diskon
                                @if(in_array($quotation->discount_type, ['percent', 'percentage'], true))
                                    ({{ number_format((float) $quotation->discount_value, 0) }}%)
                                @endif
                            </td>
                            <td style="text-align: right; color: #dc2626; font-weight: bold;">- Rp {{ number_format((float) $quotation->discount_amount, 0, ',', '.') }}</td>
                        </tr>
                    @endif
                    @if((float) $quotation->tax_amount > 0 || $quotation->tax_enabled)
                        <tr>
                            <td style="color: #475569;">Pajak / PPN ({{ number_format((float) $quotation->tax_rate, 2, ',', '.') }}%)</td>
                            <td style="text-align: right; font-weight: bold;">+ Rp {{ number_format((float) $quotation->tax_amount, 0, ',', '.') }}</td>
                        </tr>
                    @endif
                    <tr class="totals-final">
                        <td>Total Akhir</td>
                        <td style="text-align: right; color: #60A5FA;">Rp {{ number_format((float) $quotation->total, 0, ',', '.') }}</td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>

    <!-- Footer -->
    <div class="footer">
        <table style="width: 100%; border-collapse: collapse;">
            <tr>
                <td>{{ $companyName }} &mdash; {{ $companyTagline }} | Dokumen resmi penawaran harga.</td>
                <td style="text-align: right;">{{ $quotation->quotation_number }}</td>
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
