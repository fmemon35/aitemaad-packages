@include('admin_panel.include.header_include')

<style>
/* ================= PRINT (SAFE) ================= */
@media print {

    body {
        background: #fff !important;
    }

    /* Hide sidebar + navbar + buttons */
    header,
    nav,
    .navbar-wrapper,
    .sidebar,
    .navbar,
    .no-print {
        display: none !important;
    }

    .page-wrapper,
    .body-wrapper,
    .bodywrapper__inner {
        margin: 0 !important;
        padding: 0 !important;
        width: 100% !important;
    }

    table {
        width: 100%;
        border-collapse: collapse;
    }

    thead {
        display: table-header-group;
    }

    tfoot {
        display: table-footer-group;
    }

    tr {
        page-break-inside: avoid;
    }

    @page {
        size: A4;
        margin: 8mm;
    }
}

/* ================= SCREEN ================= */
.report-header {
    text-align: center;
    font-size: 18px;
    font-weight: bold;
}

.report-sub {
    text-align: center;
    font-size: 13px;
    margin-bottom: 10px;
}

.table th {
    background: #0d6efd;
    color: #fff;
    text-align: center;
}

.table td {
    text-align: center;
}

.report-footer {
    text-align: center;
    font-size: 12px;
    margin-top: 8px;
    color: #666;
}
</style>

<body>
<div class="page-wrapper default-version">

@include('admin_panel.include.sidebar_include')
@include('admin_panel.include.navbar_include')

<div class="body-wrapper">
<div class="bodywrapper__inner">

<h5 class="mb-3 no-print">Daily Sales Report</h5>

{{-- FILTER --}}
<form method="GET" class="row g-2 mb-3 no-print">
    <div class="col-md-3">
        <input type="date" name="start_date" value="{{ request('start_date') }}" class="form-control">
    </div>
    <div class="col-md-3">
        <input type="date" name="end_date" value="{{ request('end_date') }}" class="form-control">
    </div>
    <div class="col-md-2">
        <button class="btn btn-primary w-100">Search</button>
    </div>
</form>

{{-- PRINT / PDF BUTTONS --}}
<div class="d-flex justify-content-end gap-2 mb-2 no-print">
    <button onclick="window.print()" class="btn btn-secondary btn-sm">Print</button>
    <button id="downloadPdf" class="btn btn-danger btn-sm">PDF</button>
</div>

{{-- ================= REPORT ================= --}}
<div class="card">
<div class="card-body">

    <div class="report-header">DAILY SALES REPORT</div>
    <div class="report-sub">
        Period: {{ request('start_date') }} to {{ request('end_date') }}
    </div>

    @if(request('start_date') && request('end_date'))
        <div class="mb-2 fw-bold">
            Total Sales: Rs. {{ number_format($totalSales) }} |
            Total Pcs: {{ number_format($totalPcs) }}
        </div>
    @endif

    <div class="table-responsive">
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Customer</th>
                    <th>Sale Type</th>
                    <th>Invoice / GP</th>
                    <th>Total Pcs</th>
                    <th>Total Amount</th>
                </tr>
            </thead>

            <tbody>
            @forelse($sales as $sale)
                <tr>
                    <td>{{ \Carbon\Carbon::parse($sale->date)->format('d-m-Y') }}</td>
                    <td>{{ $sale->customer->name ?? '-' }}</td>
                    <td>{{ strtoupper($sale->sale_type) }}</td>
                    <td>{{ $sale->ci_number ?? $sale->gp_number }}</td>
                    <td>{{ number_format($sale->total_pcs ?? 0) }}</td>
                    <td>Rs. {{ number_format($sale->grand_total) }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6">No sales found</td>
                </tr>
            @endforelse
            </tbody>

            
                <tr>
                    <th colspan="4">TOTAL</th>
                    <th>{{ number_format($totalPcs) }}</th>
                    <th>Rs. {{ number_format($totalSales) }}</th>
                </tr>
           
        </table>
    </div>

    <div class="report-footer">
        Printed on {{ now()->format('d-m-Y h:i A') }}
    </div>

</div>
</div>

</div>
</div>
</div>

@include('admin_panel.include.footer_include')

{{-- PDF --}}
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>

<script>
document.getElementById('downloadPdf')?.addEventListener('click', function () {
    const { jsPDF } = window.jspdf;
    let element = document.querySelector('.card-body');

    html2canvas(element, { scale: 2 }).then(canvas => {
        let pdf = new jsPDF('p','mm','a4');
        let img = canvas.toDataURL('image/png');
        let w = pdf.internal.pageSize.getWidth();
        let h = (canvas.height * w) / canvas.width;
        pdf.addImage(img,'PNG',0,0,w,h);
        pdf.save('Daily-Sales-Report.pdf');
    });
});
</script>

</body>