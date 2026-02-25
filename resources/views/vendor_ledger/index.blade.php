@include('admin_panel.include.header_include')
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0/dist/css/select2.min.css" rel="stylesheet">

<style>
/* ================= LEDGER UI ================= */
.ledger-container{
    border:1px solid #d0d7de;
    padding:15px;
    max-width:1000px;
    margin:20px auto;
    background:#fff;
    border-radius:6px;
}

.ledger-header{
    text-align:center;
    font-size:20px;
    font-weight:bold;
    padding:10px;
    border-bottom:2px solid #0d9a14;
    color:#0d9a14;
}

.ledger-info{
    display:flex;
    justify-content:space-between;
    padding:10px 0;
    font-weight:600;
    border-bottom:1px solid #dee2e6;
}

table{
    width:100%;
    border-collapse:collapse;
    margin-top:10px;
    font-size:13px;
}

thead th{
    background:#0d9a14;
    color:#fff;
    text-align:center;
    padding:8px;
    border:1px solid #dee2e6;
}

tbody td{
    padding:7px;
    border:1px solid #dee2e6;
    text-align:center;
}

tfoot td{
    background:#f8f9fa;
    font-weight:bold;
    border:1px solid #dee2e6;
    padding:8px;
    text-align:center;
}

.opening-row td{
    background:#fff3cd;
    font-weight:bold;
}

.balance-positive{
    color:#198754;
    font-weight:bold;
}
.balance-negative{
    color:#dc3545;
    font-weight:bold;
}

/* ================= PRINT ================= */
@media print{
    .sidebar,
    .navbar,
    .page-title,
    .card,
    form,
    button{
        display:none !important;
    }

    body{ background:#fff !important; }

    #ledgerResult{ display:block !important; }

    .ledger-container{
        border:none !important;
        max-width:100% !important;
        margin:0 !important;
        padding:0 !important;
    }

    thead th{
        background:#000 !important;
        color:#fff !important;
        -webkit-print-color-adjust:exact;
    }

    .opening-row td{
        background:#eee !important;
        -webkit-print-color-adjust:exact;
    }
}
</style>

<body>
<div class="page-wrapper default-version">

@include('admin_panel.include.sidebar_include')
@include('admin_panel.include.navbar_include')

<div class="body-wrapper">
<div class="bodywrapper__inner">

<h6 class="page-title mb-3">Vendor Ledger</h6>

{{-- ================= FILTER ================= --}}
<form method="GET" action="{{ route('vendor.ledger.index') }}">
<div class="card p-4 mb-4">
    <div class="row g-3">
        <div class="col-md-4">
            <label class="fw-bold">Select Vendor</label>
            <select name="vendor_id" class="form-control select2">
                <option value="">Type vendor name...</option>
                @foreach($vendors as $v)
                    <option value="{{ $v->id }}" {{ $vendorId==$v->id?'selected':'' }}>
                        {{ $v->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="col-md-4">
            <label class="fw-bold">Start Date</label>
            <input type="date" name="from_date" class="form-control" value="{{ $fromDate }}">
        </div>

        <div class="col-md-4">
            <label class="fw-bold">End Date</label>
            <input type="date" name="to_date" class="form-control" value="{{ $toDate }}">
        </div>
    </div>

    <div class="text-center mt-3">
        <button class="btn btn-primary">Search</button>
    </div>
</div>
</form>


{{-- ================= ACTION ================= --}}
@if($vendorId)
<div class="text-end mb-2">
    <button onclick="window.print()" class="btn btn-secondary btn-sm">Print</button>
</div>

{{-- ================= LEDGER ================= --}}
<div id="ledgerResult">
<div class="ledger-container">

    <div class="ledger-header">VENDOR LEDGER</div>

    <div class="ledger-info">
        <span>Vendor: <strong>{{ $vendor->name }}</strong></span>
        <span>
            From {{ \Carbon\Carbon::parse($fromDate)->format('d-m-Y') }}
            To {{ \Carbon\Carbon::parse($toDate)->format('d-m-Y') }}
        </span>
    </div>

    <table>
        <thead>
            <tr>
                <th>Date</th>
                <th>Description</th>
                <th>Reference</th>
                <th>Debit</th>
                <th>Credit</th>
                <th>Balance</th>
            </tr>
            <tr class="opening-row">
                <td colspan="5" class="text-end">Opening Balance</td>
                <td>Rs. {{ number_format($openingBalance,2) }}</td>
            </tr>
        </thead>

        <tbody>
        @php
            $totalDebit = 0;
            $totalCredit = 0;
        @endphp

        @foreach($rows as $row)
            @php
                $totalDebit += $row['debit'];
                $totalCredit += $row['credit'];
            @endphp
            <tr>
                <td>{{ \Carbon\Carbon::parse($row['date'])->format('d-m-Y') }}</td>
                <td>{{ $row['desc'] }}</td>
                <td>{{ $row['ref'] }}</td>
                <td>{{ $row['debit'] ? number_format($row['debit'],2) : '-' }}</td>
                <td>{{ $row['credit'] ? number_format($row['credit'],2) : '-' }}</td>
                <td class="{{ $row['balance'] < 0 ? 'balance-negative':'balance-positive' }}">
                    {{ number_format($row['balance'],2) }}
                </td>
            </tr>
        @endforeach
        </tbody>

        <tfoot>
            <tr>
                <td colspan="3">TOTAL</td>
                <td>{{ number_format($totalDebit,2) }}</td>
                <td>{{ number_format($totalCredit,2) }}</td>
                <td>{{ number_format($openingBalance + $totalDebit - $totalCredit,2) }}</td>
            </tr>
        </tfoot>
    </table>

</div>
</div>
@endif

</div>
</div>
</div>

@include('admin_panel.include.footer_include')

<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0/dist/js/select2.min.js"></script>
<script>
$('.select2').select2({
    width:'100%',
    placeholder:'Type vendor name...',
    allowClear:true
});
</script>
</body>