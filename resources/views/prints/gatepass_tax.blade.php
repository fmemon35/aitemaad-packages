<!doctype html>
<html>
<head>
<meta charset="utf-8" />
<title>Delivery Challan - {{ $gp->gp_number }}</title>
<meta name="viewport" content="width=device-width,initial-scale=1" />

<style>
:root {
    --primary: #1b4f72;
    --primary-light: #e8f1f8;
    --border-soft: #d0d7de;
    --text-main: #1f2937;
    --muted: #6b7280;
    --table-header-bg: #edf4fb;
}

* { box-sizing: border-box; }

body {
    width: 760px;
    margin: 0 auto;
    font-family: Arial, sans-serif;
    font-size: 12px;
    background: #f5f7fa;
    color: var(--text-main);
}

.page {
    background: #fff;
    padding: 20px 24px 28px;
    margin: 14px 0;
    border-radius: 8px;
    box-shadow: 0 2px 12px rgba(0,0,0,.12);
}

.print-controls {
    text-align: right;
    margin-bottom: 8px;
}

.print-controls button {
    padding: 6px 18px;
    background: var(--primary);
    color: #fff;
    border: none;
    border-radius: 18px;
    font-size: 12px;
    cursor: pointer;
}

@media print {
    .print-controls { display: none; }
    body { background: #fff; }
    .page { box-shadow: none; margin: 0; }
}

/* HEADER */
.header-top {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
}

.logo-box img {
    height: 110px !important;
}

.company1-name {
    font-size: 30px !important;
    font-weight: 900 !important;
    color: var(--primary);
    letter-spacing: 1px;
}

.company-info {
    font-size: 11px;
    color: var(--muted);
}

.title {
    text-align: center;
    font-size: 18px;
    font-weight: 800;
    margin: 12px 0 16px;
    color: var(--primary);
    letter-spacing: 1px;
}

/* INFO */
.top-row {
    display: flex;
    justify-content: space-between;
    gap: 14px;
    margin-bottom: 14px;
}

.box {
    border: 1px solid var(--border-soft);
    border-radius: 6px;
    padding: 10px;
    width: 48%;
}

.box strong {
    color: var(--primary);
}

.field {
    margin-bottom: 6px;
    font-size: 11px;
}

.value {
    background: var(--primary-light);
    padding: 4px 6px;
    border-radius: 4px;
    border: 1px solid var(--border-soft);
}

/* TABLE */
table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 14px;
}

th, td {
    border: 1px solid var(--border-soft);
    padding: 6px;
    text-align: center;
}

th {
    background: var(--table-header-bg);
    color: var(--primary);
    font-weight: 700;
}

tr:nth-child(even) td {
    background: #f9fafb;
}

.summary-row td {
    font-weight: 700;
    background: #eef4ff;
    color: var(--primary);
}

/* FOOTER */
.totals-line {
    margin-top: 10px;
    font-size: 12px;
}

.sign-row {
    width: 100%;
    margin-top: 32px;
}

.sign {
    width: 45%;
    border-top: 1px solid var(--border-soft);
    text-align: center;
    padding-top: 6px;
}
</style>
</head>

<body>

<div class="print-controls">
    <button onclick="window.print()">Print</button>
</div>

<div class="page">

    {{-- HEADER --}}
    <div class="header-top">
        <div class="logo-box">
            <img src="{{ asset('aitemaad_logo_black.png') }}" alt="Company Logo">
        </div>

         <div>
            <div class="company1-name">{{ $company->company_name }}</div>
            <div class="company-info">
                {{ $company->slogan }}
                
            </div>
            <div class="company-info">
                {{ $company->address }}
                
            </div>
        </div>

        <div class="company-info" style="text-align:right">
            {{ $company->phone_1 }}<br>
            {{ $company->phone_2 }}<br>
        
        </div>
    </div>

    <div class="title">DELIVERY CHALLAN</div>

    {{-- INFO --}}
    <div class="top-row">

        <div class="box">
            <strong>Customer</strong><br>
            {{ $gp->customer->name ?? '-' }}<br>
            Phone: {{ $gp->customer->phone ?? '-' }}
        </div>

        <div class="box">
            <div class="field"><strong>Challan #</strong> <div class="value">{{ $gp->gp_number }}</div></div>
            <div class="field"><strong>Builty #</strong> <div class="value">{{ $gp->builty_no ?? '-' }}</div></div>
            <div class="field"><strong>PO #</strong> <div class="value">{{ $gp->purchase_order_no ?? '-' }}</div></div>
            <div class="field"><strong>Date</strong>
                <div class="value">{{ \Carbon\Carbon::parse($gp->date)->format('d-m-Y') }}</div>
            </div>
            <div class="field"><strong>Time</strong>
                <div class="value">{{ $gp->delivery_time ?? '-' }}</div>
            </div>
        </div>

    </div>

    {{-- ITEMS --}}
    @php $sn = 1; $totalPcs = 0; @endphp

    <table>
        <thead>
            <tr>
                <th width="50">SN</th>
                <th>Description</th>
                <th width="140">Quantity (PCS)</th>
            </tr>
        </thead>
        <tbody>

        @foreach($gp->items as $item)
            @php $totalPcs += $item->quantity_pcs; @endphp
            <tr>
                <td>{{ $sn++ }}</td>
                <td>{{ $item->product->name ?? '-' }}</td>
                <td>{{ number_format($item->quantity_pcs) }}</td>
            </tr>
        @endforeach

        @for($i = $sn; $i <= 4; $i++)
            <tr><td>&nbsp;</td><td></td><td></td></tr>
        @endfor

        <tr class="summary-row">
            <td colspan="2">Total</td>
            <td>{{ number_format($totalPcs) }}</td>
        </tr>

        </tbody>
    </table>

    <div class="totals-line">
        <strong>Total Quantity:</strong> {{ number_format($totalPcs) }} PCS
    </div>

    <br>
    <br>
    {{-- SIGNATURE --}}
    <table class="sign-row">
        <tr>
            <td class="sign">Receiver Signature</td>
            <td></td>
            <td class="sign">Authorized Signature</td>
        </tr>
    </table>
   
    @include('admin_panel.include.print_footer')

</div>
</body>
</html>