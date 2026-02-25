<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Sales Tax Invoice - {{ $st->st_number }}</title>

<style>
    body{
        width:790px;
        margin:0 auto;
        font-family:Arial, sans-serif;
        font-size:12px;
        background:#fff;
    }

    .print-controls{text-align:right;margin:10px 0;}
    .print-controls button{
        padding:6px 12px;
        background:#000;color:#fff;border:none;border-radius:4px;
        cursor:pointer;
    }
    @media print{.print-controls{display:none;}}

    .title-main{text-align:center;font-size:20px;font-weight:bold;}
    .title-sub{text-align:center;font-size:11px;margin-bottom:10px;}

    .flex-row{display:flex;justify-content:space-between;margin-bottom:5px;}

    .row2{display:flex;width:100%;margin-top:8px;}
    .left-box,.right-box{
        width:50%;
        border:1px solid #000;
        padding:6px;
        border-radius:3px;
    }
    .right-box{margin-left:5px;}

    table{width:100%;border-collapse:collapse;margin-top:10px;}
    table th,table td{
        border:1px solid #000;
        padding:6px;
        text-align:center;
        font-size:12px;
    }
    table th{background:#f0f0f0;font-weight:bold;}

    .sign-area{
        display:flex;
        justify-content:flex-end;
        margin-top:80px;
    }
    .sign-line{
        border-top:1px solid #000;
        padding-top:6px;
        margin-top:20px;
        width:220px;
        text-align:center;
    }
</style>
</head>

<body>

<div class="print-controls">
    <button onclick="window.print()">Print</button>
</div>

{{-- HEADER --}}
<div class="flex-row">
    <div>
        <strong>ORIGINAL / DUPLICATE</strong><br>
        <strong>Time of Supply:</strong>
{{ $st->gatePass->delivery_time ? \Carbon\Carbon::parse($st->gatePass->delivery_time)->format('H:i') : '-' }}
    </div>
    <div>
        <strong>Serial No:</strong> {{ $st->st_number }}<br>
        <strong>Date:</strong> {{ \Carbon\Carbon::parse($st->date)->format('d-m-Y') }}
    </div>
</div>

<p class="title-main">SALES TAX INVOICE</p>
<p class="title-sub">(Under Section 23 of Sales Tax Act 1990)</p>

{{-- SUPPLIER / BUYER --}}
<div class="row2">
    <div class="left-box">
        <strong>Supplier Name & Address:</strong><br>
        SHOUKAT GLASS WORKS<br>
        Plot No. P-23, S.I.T.E Hyderabad<br><br>

        <strong>Phone:</strong><br>
        Office 0222731797<br>
        Factory 0223886239<br>
        0334-4140919<br><br>

        <strong>ST Reg. No:</strong> 32-77-8761-846-81<br>
        <strong>NTN:</strong> 7969483-1
    </div>

    <div class="right-box">
        <strong>Buyer Name & Address:</strong><br>
        {{ $st->gatePass->customer->name }}<br>
        {{ $st->gatePass->customer->city ?? '' }}<br><br>

        <strong>Phone:</strong> {{ $st->gatePass->customer->phone ?? '-' }}<br><br>

        <strong>ST Reg. No:</strong> {{ $st->gatePass->customer->st_number ?? '-' }}<br>
        <strong>NTN:</strong> {{ $st->gatePass->customer->ntn_number ?? '-' }}
    </div>
</div>

{{-- INITIAL TOTALS --}}
@php
$minRows = 6;
$rowCount = $st->gatePass->items->count();

$totalQty = 0;
$totalGross = 0;
$totalValue = 0;
$totalTax = 0;
$grandTotal = 0;
@endphp

{{-- ITEMS TABLE --}}
<table>
    <thead>
        <tr>
            <th style="width:60px;">Qty</th>
            <th style="width:80px;">Gross</th>
            <th>Description of Goods</th>
            <th style="width:80px;">Rate</th>
            <th style="width:100px;">Value of Goods</th>
            <th style="width:80px;">Tax %</th>
            <th style="width:100px;">Sales Tax</th>
            <th style="width:100px;">Total</th>
        </tr>
    </thead>

    <tbody>
    @foreach($st->gatePass->items as $item)
        @php
            $isPc    = $item->unit_type === 'pc';
            $isGross = $item->unit_type === 'gross';

            $qty   = $item->quantity_pcs ?? 0;
            $gross = $item->gross_decimal ?? 0;
            $rate  = $item->rate ?? 0;

            $value = $isPc ? ($qty * $rate) : ($gross * $rate);
            $taxRate = $st->tax_rate;
            $taxAmount = ($value * $taxRate) / 100;
            $total = $value + $taxAmount;

            $totalQty   += $qty;
            $totalGross += $gross;
            $totalValue += $value;
            $totalTax   += $taxAmount;
            $grandTotal += $total;
        @endphp

        <tr>
            <td>{{ $isPc ? number_format($qty) : '-' }}</td>
            <td>{{ $isGross ? number_format($gross,3) : '-' }}</td>
            <td>{{ $item->product->name }}</td>
            <td>{{ number_format($rate,2) }}</td>
            <td>{{ number_format($value,2) }}</td>
            <td>{{ $taxRate }}%</td>
            <td>{{ number_format($taxAmount,2) }}</td>
            <td>{{ number_format($total,2) }}</td>
        </tr>
    @endforeach

    {{-- EMPTY ROWS --}}
    @for($i=$rowCount;$i<$minRows;$i++)
        <tr>
            <td>&nbsp;</td><td></td><td></td><td></td>
            <td></td><td></td><td></td><td></td>
        </tr>
    @endfor

    {{-- FOOTER TOTAL --}}
    <tr style="font-weight:bold;background:#f0f0f0;">
        <td>{{ number_format($totalQty) }}</td>
        <td>{{ number_format($totalGross,3) }}</td>
        <td colspan="2">TOTAL</td>
        <td>{{ number_format($totalValue,2) }}</td>
        <td></td>
        <td>{{ number_format($totalTax,2) }}</td>
        <td>{{ number_format($grandTotal,2) }}</td>
    </tr>
    </tbody>
</table>

{{-- SIGNATURE --}}
<div class="sign-area">
    <div class="sign-line">Supplier Stamp /  Authorized Signature</div>
   
</div>
@include('admin_panel.include.print_footer')
</body>
</html>