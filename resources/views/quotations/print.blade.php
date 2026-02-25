<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Quotation - {{ $quotation->quotation_number }}</title>

<style>
*{box-sizing:border-box}
body{
    width:800px;
    margin:0 auto;
    font-family:'Segoe UI',Arial,sans-serif;
    font-size:12px;
    background:#f4f6f9;
}

/* PRINT */
@media print{
    body{background:#fff}
    .print-btn{display:none}
}

/* PRINT BUTTON */
.print-btn{text-align:right;margin:10px 0}
.print-btn button{
    background:#0f766e;
    color:#fff;
    border:none;
    padding:6px 18px;
    border-radius:20px;
    cursor:pointer;
}

/* PAGE */
.page{
    background:#fff;
    border-radius:12px;
    overflow:hidden;
    box-shadow:0 12px 35px rgba(0,0,0,.15);
}

/* HEADER */
.header{
    position:relative;
    background:linear-gradient(135deg,#064e3b,#0f766e,#10b981);
    color:#fff;
    padding:26px 28px 70px;
}
.header:after{
    content:'';
    position:absolute;
    bottom:-35px;
    left:0;
    width:100%;
    height:70px;
    background:#fff;
    transform:skewY(-3deg);
}
.header-inner{
    display:flex;
    align-items:center;
    gap:20px;
}
.logo img{
    height:90px;
    background:#fff;
    padding:6px;
    border-radius:6px;
}
.company h1{
    margin:0;
    font-size:30px;
    font-weight:800;
    letter-spacing:1px;
}
.company p{
    margin:2px 0;
    font-size:13px;
}

/* BODY */
.body{
    padding:46px 30px 30px;
}

/* TITLE */
.title{
    display:inline-block;
    background:#ecfdf5;
    color:#065f46;
    font-size:20px;
    font-weight:800;
    padding:6px 22px;
    border-radius:20px;
    margin-bottom:20px;
}

/* INFO */
.info{
    display:flex;
    justify-content:space-between;
    gap:20px;
}
.info-box{
    width:48%;
    border:1px solid #d1fae5;
    border-radius:8px;
    padding:10px;
}
.info-box h4{
    margin:0 0 6px;
    font-size:13px;
    color:#047857;
}
.info-box td{
    padding:3px 4px;
}
.label{font-weight:600}

/* ITEMS */
table.items{
    width:100%;
    border-collapse:collapse;
    margin-top:18px;
}
table.items th{
    background:#d1fae5;
    color:#065f46;
    padding:8px;
    border:1px solid #a7f3d0;
}
table.items td{
    border:1px solid #a7f3d0;
    padding:7px;
    text-align:center;
}

/* TOTALS */
.totals{
    width:45%;
    margin-left:auto;
    margin-top:14px;
}
.totals table{
    width:100%;
}

.totals td{
    border:1px solid #a7f3d0;
    padding:7px;
}
.totals .label{
    background:#ecfdf5;
    text-align:right;
    font-weight:700;
}
.totals .grand{
    background:#10b981;
    color:#fff;
    font-weight:800;
}

/* WORDS */
.words{margin-top:12px;font-weight:600}

/* SIGN */
.sign{
    margin-top:38px;
    display:flex;
    justify-content:space-between;
}
.sign div{
    width:30%;
    text-align:center;
    border-top:1px solid #999;
    padding-top:6px;
}
</style>
</head>

<body>

<div class="print-btn">
    <button onclick="window.print()">Print</button>
</div>

<div class="page">

{{-- HEADER --}}
<div class="header">
    <div class="header-inner">
        <div class="logo">
            <img src="{{ asset('aitemaad_logo_black.png') }}">
        </div>
        <div class="company">
            <h1>Aitemaad Packages</h1>
            <p>Manufacturer of Glass Bottles</p>
            <p>Hyderabad – Pakistan</p>
        </div>
    </div>
</div>

<div class="body">

<div class="title">QUOTATION</div>

{{-- INFO --}}
<div class="info">
    <div class="info-box">
        <h4>Customer</h4>
        <table>
            <tr><td class="label">Name</td><td>{{ $quotation->customer->name }}</td></tr>
            <tr><td class="label">Phone</td><td>{{ $quotation->customer->phone ?? '-' }}</td></tr>
        </table>
    </div>

    <div class="info-box">
        <h4>Quotation Info</h4>
        <table>
            <tr><td class="label">Quotation #</td><td>{{ $quotation->quotation_number }}</td></tr>
            <tr><td class="label">Date</td>
                <td>{{ \Carbon\Carbon::parse($quotation->quotation_date)->format('d-m-Y') }}</td></tr>
            <tr><td class="label">Type</td>
                <td>{{ strtoupper($quotation->sale_type) }}</td></tr>
        </table>
    </div>
</div>

{{-- ITEMS --}}
<table class="items">
<thead>
<tr>
    <th>SN</th>
    <th>Description</th>
    <th>Qty (PCS)</th>
    <th>Rate</th>
    <th>Amount</th>
</tr>
</thead>
<tbody>
@php $sn=1; @endphp
@foreach($quotation->items as $item)
<tr>
    <td>{{ $sn++ }}</td>
    <td>{{ $item->product->name }}</td>
    <td>{{ $item->quantity_pcs }}</td>
    <td>{{ number_format($item->rate,2) }}</td>
    <td>{{ number_format($item->amount,2) }}</td>
</tr>
@endforeach
</tbody>
</table>

{{-- TOTALS --}}
<div class="totals">
<table>
<tr>
    <td class="label">Subtotal</td>
    <td>{{ number_format($quotation->subtotal_amount,2) }}</td>
</tr>

@if($quotation->sale_type === 'tax')
<tr>
    <td class="label">Sales Tax ({{ $quotation->tax_rate }}%)</td>
    <td>{{ number_format($quotation->tax_amount,2) }}</td>
</tr>
@endif

<tr>
    <td class="label grand">Grand Total</td>
    <td class="grand">{{ number_format($quotation->grand_total,2) }}</td>
</tr>
</table>
</div>

<div class="words">
<strong>Amount:</strong> Rs {{ number_format($quotation->grand_total,2) }} /-
</div>

{{-- SIGN --}}
<div class="sign">
    <div>Prepared By</div>
    <div>Checked By</div>
    <div>Approved By</div>
</div>

</div>
</div>

</body>
</html>