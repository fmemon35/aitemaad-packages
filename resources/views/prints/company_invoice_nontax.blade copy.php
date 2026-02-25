<!doctype html>
<html>
<head>
    <meta charset="utf-8" />
    <title>Company Invoice - {{ $ci->ci_number }}</title>
    <meta name="viewport" content="width=device-width,initial-scale=1" />

    <style>
        @page { size: 148mm 210mm; margin: 8mm; }
        body {
            font-family: "DejaVu Sans", Arial, sans-serif;
            width: 148mm;
            margin: 0;
            padding: 6mm;
            font-size: 12px;
            color: #000;
        }

        .header {
            text-align: center;
            border-bottom: 1px solid #000;
            padding-bottom: 5px;
            margin-bottom: 8px;
        }

        .company-name {
            font-weight: 700;
            font-size: 18px;
            text-transform: uppercase;
        }

        .company-info {
            font-size: 11px;
        }

        .title {
            text-align:center;
            margin-top:4px;
            font-size: 15px;
            font-weight: bold;
        }

        .section { margin-top: 5px; margin-bottom: 5px; }

        .row {
            display: flex;
            justify-content: space-between;
        }

        table.items {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
            font-size: 12px;
        }

        table.items th, table.items td {
            border: 1px solid #000;
            padding: 5px;
            text-align: center;
        }

        table.items th { background: #eee; font-weight: 700; }

        .totals {
            margin-top: 12px;
            width: 100%;
            text-align: right;
        }

        .totals div {
            margin-bottom: 4px;
            font-size: 13px;
        }

        .totals span.label {
            font-weight: 700;
        }

        /* SIGNATURE BOXES */
        .signatures {
            margin-top: 25px;
            width: 100%;
            display: flex;
            justify-content: space-between;
            text-align: center;
        }

        .sig-box {
            width: 32%;
            border-top: 1px solid #000;
            padding-top: 5px;
            font-size: 12px;
            font-weight: bold;
        }

        .print-controls {
            position: fixed;
            top: 6px;
            right: 6px;
        }

        .btn {
            padding: 5px 8px;
            background: #0d6efd;
            color: #fff;
            border-radius: 4px;
            text-decoration: none;
            font-size: 12px;
        }

        .btn.secondary { background: #6c757d; }

        @media print { .print-controls { display: none; } }
    </style>
</head>

<body>

<div class="print-controls">
    <a href="#" class="btn" onclick="window.print(); return false;">Print</a>
    <a href="#" class="btn secondary" onclick="window.close(); return false;">Close</a>
</div>

{{-- ⭐ HEADER = USER PROVIDED COMPANY NAME --}}
<div class="header">
    <div class="company-name">{{ strtoupper($ci->company_name) }}</div>
    <div class="company-info">
        Address: Shop #12, Industrial Area, Lahore — Phone: 0300-0000000
    </div>
</div>

<div class="title">COMPANY INVOICE (NON TAX)</div>
<hr style="margin:6px 0;">

<div class="section">
    <div class="row">
        <div><strong>Invoice No:</strong> {{ $ci->ci_number }}</div>
        <div><strong>Date:</strong> {{ \Carbon\Carbon::parse($ci->date)->format('d-m-Y') }}</div>
    </div>

    <div class="row" style="margin-top:5px;">
        <div><strong>Gate Pass No:</strong> {{ $ci->gatePass->gp_number }}</div>
    </div>

    {{-- ⭐ CUSTOMER NAME --}}
    <div style="margin-top:5px;">
        <strong>Customer:</strong> {{ optional($ci->gatePass->customer)->name }}
    </div>
</div>

<table class="items">
    <thead>
        <tr>
            <th>#</th>
            <th>Product</th>
            <th>Qty (pcs)</th>
            <th>Rate</th>
            <th>Amount</th>
        </tr>
    </thead>

    <tbody>
        @php $i = 1; @endphp

        @foreach($ci->gatePass->items as $item)
        <tr>
            <td>{{ $i++ }}</td>
            <td>{{ $item->product->name }}</td>
            <td>{{ number_format($item->quantity_pcs) }}</td>
            <td>{{ number_format($item->rate, 2) }}</td>
            <td>{{ number_format($item->amount, 2) }}</td>
        </tr>
        @endforeach
    </tbody>
</table>

<div class="totals">
    <div>
        <span class="label">Total Amount:</span>
        {{ number_format($ci->total_amount, 2) }}
    </div>
</div>

{{-- ⭐ SIGNATURE BOXES --}}
<div class="signatures">
    <div class="sig-box">Prepared By</div>
    <div class="sig-box">Checked By</div>
    <div class="sig-box">Received By</div>
</div>
@include('admin_panel.include.print_footer')
</body>

<script>
window.onload = () => { setTimeout(() => window.focus(), 300); };
</script>

</html>