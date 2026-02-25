<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Invoice - {{ $ci->ci_number }}</title>
<meta name="viewport" content="width=device-width, initial-scale=1">

<style>
*{box-sizing:border-box;}
body{
    width:800px;
    margin:0 auto;
    font-family:'Segoe UI',Arial,sans-serif;
    font-size:12px;
    background:#f4f6f9;
}

/* PRINT */
@media print{
    body{background:#fff;}
    .print-btn{display:none;}
}

/* ====== PRINT BUTTON ====== */
.print-btn{
    text-align:right;
    margin:10px 0;
}
.print-btn button{
    background:#15803d; /* GREEN */
    color:#fff;
    border:none;
    padding:6px 18px;
    border-radius:20px;
    cursor:pointer;
}

/* ====== PAGE ====== */
.page{
    background:#fff;
    border-radius:10px;
    overflow:hidden;
    box-shadow:0 12px 35px rgba(0,0,0,.15);
}

/* ====== GREEN CUT HEADER ====== */
.header{
    position:relative;
    background:linear-gradient(
        135deg,
        #064e3b,   /* dark green */
        #0f766e,   /* primary */
        #22c55e    /* light green */
    );
    color:#fff;
    padding:24px 26px 60px;
}
.header:after{
    content:'';
    position:absolute;
    bottom:-30px;
    left:0;
    width:100%;
    height:60px;
    background:#fff;
    transform:skewY(-3deg);
}

/* HEADER CONTENT */
.header-inner{
    display:flex;
    align-items:center;
    gap:20px;
}
.logo img{
    height:110px;
    background:#fff;
    padding:6px;
    border-radius:6px;
}
.company h1{
    font-size:30px;
    margin:0;
    font-weight:800;
    letter-spacing:1px;
}
.company p{
    margin:2px 0;
    font-size:13px;
}

/* TITLE */
.invoice-title{
    margin-top:10px;
    font-size:20px;
    font-weight:700;
    background:#fff;
    color:#065f46; /* dark green text */
    display:inline-block;
    padding:6px 18px;
    border-radius:20px;
}

/* ====== BODY ====== */
.body{
    padding:40px 28px 26px;
}

/* INFO BLOCK */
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
    color:#0f766e; /* green */
}
.info-box table{
    width:100%;
}
.info-box td{
    padding:3px 4px;
    font-size:12px;
}
.label{font-weight:600;}

/* ====== ITEMS TABLE ====== */
table.items{
    width:100%;
    border-collapse:collapse;
    margin-top:18px;
}
table.items th{
    background:#ecfdf5; /* very light green */
    color:#065f46;
    padding:8px;
    border:1px solid #bbf7d0;
}
table.items td{
    border:1px solid #bbf7d0;
    padding:7px;
    text-align:center;
}

/* ====== TOTALS ====== */
.totals{
    width:45%;
    margin-left:auto;
    margin-top:14px;
}
.totals table{
    width:100%;
    border-collapse:collapse;
}
.totals td{
    border:1px solid #bbf7d0;
    padding:7px;
}
.totals .label{
    background:#f0fdf4;
    text-align:right;
    font-weight:700;
}
.totals .grand{
    background:#15803d; /* solid green */
    color:#fff;
    font-weight:800;
}

/* WORDS */
.words{
    margin-top:12px;
    font-weight:600;
    color:#065f46;
}

/* SIGN */
.sign{
    margin-top:38px;
    display:flex;
    justify-content:space-between;
}
.sign div{
    width:30%;
    text-align:center;
    border-top:1px solid #9ca3af;
    padding-top:6px;
    font-size:12px;
}
</style>
</head>

<body>

<div class="print-btn">
    <button onclick="window.print()">Print</button>
</div>

@php
$gp = $ci->gatePass;
$customer = $gp->customer;
$items = $gp->items;
@endphp

<div class="page">

<!-- ====== HEADER ====== -->
<div class="header">
    <div class="header-inner">
        <div class="logo">
            <img src="{{ asset('aitemaad_logo_black.png') }}">
        </div>
        <div class="company">
            <h1>{{ $company->company_name }}</h1>
            <p>{{ $company->slogan }}</p>
            <p>{{ $company->address }}</p>
            <p>{{ $company->st_number }} | {{ $company->ntn_number }}</p>
            <p>{{ $company->phone_1 }}</p>
        </div>
    </div>
    <div class="invoice-title">INVOICE</div>
</div>

<!-- ====== BODY ====== -->
<div class="body">

<!-- INFO -->
<div class="info">
    <div class="info-box">
        <h4>Bill To</h4>
        <table>
            <tr><td class="label">Customer</td><td>{{ $customer->name }}</td></tr>
            <tr><td class="label">Address</td><td>{{ $customer->area ?? '' }} {{ $customer->city ?? '' }}</td></tr>
              <tr><td class="label">S.T.Regestration #</td><td>{{ $customer->st_number ?? '-' }}</td></tr>
              <tr><td class="label">NTN #</td><td>{{ $customer->ntn_number ?? '-' }}</td></tr>
        </table>
    </div>

    <div class="info-box">
        <h4>Invoice Details</h4>
        <table>
            <tr><td class="label">Invoice #</td><td>{{ $ci->ci_number }}</td></tr>
            <tr><td class="label">DO #</td><td>{{ $gp->gp_number }}</td></tr>
            <tr><td class="label">Date</td><td>{{ \Carbon\Carbon::parse($gp->date)->format('d-m-Y') }}</td></tr>
            <tr><td class="label">PO #</td><td>{{ $ci->purchase_order_no ?? '-' }}</td></tr>
        </table>
    </div>
</div>

<!-- ITEMS -->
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
@foreach($items as $it)
<tr>
    <td>{{ $sn++ }}</td>
    <td style="text-align:left">{{ $it->product->name }}</td>
    <td>{{ number_format($it->quantity_pcs) }}</td>
    <td>{{ number_format($it->rate,2) }}</td>
    <td>{{ number_format($it->amount,2) }}</td>
</tr>
@endforeach
</tbody>
</table>

<!-- TOTALS -->
<div class="totals">
<table>
<tr>
    <td class="label">Subtotal</td>
    <td>{{ number_format($ci->subtotal_amount,2) }}</td>
</tr>

<tr>
    <td class="label grand">Grand Total</td>
    <td class="grand">{{ number_format($ci->grand_total,2) }}</td>
</tr>
</table>
</div>

  <!-- AMOUNT IN WORDS -->
    @php
        function numToWords($num) {
            $f = new NumberFormatter("en", NumberFormatter::SPELLOUT);
            return ucfirst($f->format($num));
        }
    @endphp

    <div style="margin-top:15px;">
        <strong>Amount in Words:</strong>
        {{ numToWords(round($ci->grand_total)) }} Only
    </div>
    <br>
    <br>
<div class="sign">
    <div>Prepared By</div>
    <div>Checked By</div>
    <div>Authorized Signature</div>
</div>

@include('admin_panel.include.print_footer')

</div>
</div>

</body>
</html>

