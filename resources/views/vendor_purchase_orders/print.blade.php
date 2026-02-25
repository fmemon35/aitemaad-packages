<!DOCTYPE html>
<html>
<head>
    <title>Purchase Order {{ $po->po_number }}</title>
    <meta charset="utf-8">

    <style>
:root{
    --primary-dark:#5f0f06;
    --primary:#b40606;
    --primary-light:#b94010;

    --light-bg:#fff5f5;
    --border-light:#f2c7c7;
    --text-dark:#5f0f06;
    --muted:#6b7280;
}

*{ box-sizing:border-box; }

body{
    font-family:"Segoe UI", Arial, sans-serif;
    font-size:13px;
    background:#f3f4f6;
    margin:0;
    padding:20px;
    color:#000;
}

.page{
    width:800px;
    margin:auto;
    background:#fff;
    border-radius:14px;
    overflow:hidden;
    box-shadow:0 15px 40px rgba(0,0,0,.15);
}

/* ================= HEADER ================= */
.header{
    position:relative;
    background:linear-gradient(135deg,var(--primary-dark),var(--primary),var(--primary-light));
    color:#fff;
    padding:28px 30px 60px;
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
    font-size:28px;
    font-weight:800;
    letter-spacing:1px;
}
.company p{
    margin:2px 0;
    font-size:13px;
}

.po-title{
    margin-top:10px;
    display:inline-block;
    background:#fff;
    color:var(--primary-dark);
    padding:6px 18px;
    border-radius:20px;
    font-weight:700;
    font-size:18px;
}

/* ================= BODY ================= */
.body{
    padding:45px 30px 30px;
}

/* INFO CARDS */
.info{
    display:flex;
    justify-content:space-between;
    gap:20px;
}
.card{
    width:48%;
    border:1px solid var(--border-light);
    border-radius:10px;
    padding:12px;
    background:#fff;
}
.card h4{
    margin:0 0 8px;
    font-size:14px;
    color:var(--primary);
    border-bottom:1px solid var(--border-light);
    padding-bottom:4px;
}
.card table{
    width:100%;
    font-size:12px;
}
.card td{
    padding:3px 2px;
}
.label{
    font-weight:600;
    color:var(--text-dark);
}

/* ITEMS TABLE */
table.items{
    width:100%;
    border-collapse:collapse;
    margin-top:18px;
}
table.items th{
    background:var(--light-bg);
    color:var(--text-dark);
    padding:8px;
    border:1px solid var(--border-light);
    font-size:13px;
}
table.items td{
    border:1px solid var(--border-light);
    padding:7px;
    text-align:center;
    font-size:13px;
}
table.items td.left{
    text-align:left;
}

/* TOTALS */
.totals{
    width:42%;
    margin-left:auto;
    margin-top:15px;
}
.totals table{
    width:100%;
    border-collapse:collapse;
}
.totals td{
    border:1px solid var(--border-light);
    padding:7px;
    font-size:13px;
}
.totals .label{
    text-align:right;
    background:#f9fafb;
}
.totals .grand{
    background:var(--primary);
    color:#fff;
    font-weight:800;
    font-size:14px;
}

/* REMARKS */
.remarks{
    margin-top:20px;
    padding:12px;
    border:1px dashed var(--primary-light);
    border-radius:8px;
    font-size:13px;
    background:#fff7f7;
}
.remarks strong{
    color:var(--primary);
}

/* SIGNATURES */
.signatures{
    margin-top:45px;
    display:flex;
    justify-content:space-between;
}
.sign{
    width:30%;
    text-align:center;
    border-top:2px solid var(--primary-light);
    padding-top:6px;
    font-size:12px;
    color:#333;
}

/* PRINT */
.print-btn{
    text-align:center;
    margin-top:20px;
}
.print-btn button{
    background:var(--primary);
    color:#fff;
    border:none;
    padding:8px 24px;
    border-radius:20px;
    cursor:pointer;
}

@media print{
    body{ background:#fff; }
    .print-btn{ display:none; }
}
</style>
</head>

<body>

<div class="page">

    {{-- ================= HEADER ================= --}}
    <div class="header">
        <div class="header-inner">
            <div class="logo">
                <img src="{{ asset('aitemaad_logo_black.png') }}">
            </div>
            <div class="company">
                <h1>AITEMAAD PACKAGES</h1>
                <p>176-N, UPPER MALL SCHEME, LAHORE-PAKISTAN</p>
                <p>S.T.Regestration No: 35301-2151235-7 | NTN:  A279375-6 </p>
                <div class="po-title">PURCHASE ORDER</div>
            </div>
        </div>
    </div>

    {{-- ================= BODY ================= --}}
    <div class="body">

        {{-- INFO --}}
        <div class="info">
            <div class="card">
                <h4>Vendor Information</h4>
                <table>
                    <tr>
                        <td class="label">Vendor</td>
                        <td>{{ $po->vendor->name }}</td>
                    </tr>
                    <tr>
                        <td class="label">Address</td>
                        <td>{{ $po->vendor->address }}</td>
                    </tr>
                    <tr>
                        <td class="label">Contact #</td>
                        <td>{{ $po->vendor->phone }}</td>
                    </tr>
                    <tr>
                        <td class="label">ST No</td>
                        <td>{{ $po->vendor->sales_tax_no ?? '-' }}</td>
                    </tr>
                    <tr>
                        <td class="label">NTN</td>
                        <td>{{ $po->vendor->ntn_no ?? '-' }}</td>
                    </tr>
                </table>
            </div>

            <div class="card">
                <h4>PO Information</h4>
                <table>
                    <tr>
                        <td class="label">PO No</td>
                        <td>{{ $po->po_number }}</td>
                    </tr>
                    <tr>
                        <td class="label">PO Date</td>
                        <td>{{ \Carbon\Carbon::parse($po->po_date)->format('d-m-Y') }}</td>
                    </tr>
                    <tr>
                        <td class="label">Type</td>
                        <td>{{ strtoupper($po->sale_type) }}</td>
                    </tr>
                    <tr>
                        <td class="label">Delivery Date</td>
                        <td>{{ $po->delivery_date ?? '-' }}</td>
                    </tr>
                    <tr>
                        <td class="label">Payment Terms</td>
                        <td>{{ $po->payment_terms ?? '-' }}</td>
                    </tr>
                </table>
            </div>
        </div>

        {{-- ITEMS --}}
        <table class="items">
            <thead>
            <tr>
                <th>#</th>
                <th>Product</th>
                <th>Qty</th>
                <th>Rate</th>
                <th>Amount</th>
            </tr>
            </thead>
            <tbody>
            @foreach($po->items as $i => $item)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td class="left">{{ $item->product->name }}</td>
                    <td>{{ number_format($item->quantity,2) }}</td>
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
                    <td>{{ number_format($po->subtotal,2) }}</td>
                </tr>

                @if($po->sale_type === 'tax')
                <tr>
                    <td class="label">Tax</td>
                    <td>{{ number_format($po->tax_amount,2) }}</td>
                </tr>
                @endif

                <tr>
                    <td class="label grand">Grand Total</td>
                    <td class="grand">{{ number_format($po->grand_total,2) }}</td>
                </tr>
            </table>
        </div>

        {{-- ================= REMARKS ================= --}}
@if($po->remarks)
<div class="remarks">
    <strong>Remarks / Instructions:</strong><br>
    {!! nl2br(e($po->remarks)) !!}
</div>
@endif

        {{-- SIGNATURES --}}
        <div class="signatures">
            <div class="sign">Prepared By</div>
            <div class="sign">Approved By</div>
            <div class="sign">Vendor Signature</div>
        </div>

        <div class="print-btn">
            <button onclick="window.print()">Print Purchase Order</button>
        </div>

    </div>
</div>

</body>
</html>