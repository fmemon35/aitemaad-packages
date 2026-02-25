@include('admin_panel.include.header_include')

<style>
/* ================= PRINT (SAFE & MULTI-PAGE) ================= */
@media print {

    body {
        background: #fff !important;
    }

    /* Hide system UI */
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
    background: #198754;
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

<h6 class="page-title mb-3 no-print">Daily Payments</h6>

{{-- FILTER --}}
<form method="GET" class="row g-2 mb-3 no-print">
    <div class="col-md-3">
        <input type="date" name="start_date" value="{{ request('start_date') }}" class="form-control">
    </div>
    <div class="col-md-3">
        <input type="date" name="end_date" value="{{ request('end_date') }}" class="form-control">
    </div>
    <div class="col-md-2">
        <button class="btn btn--primary w-100">Search</button>
    </div>
</form>

{{-- PRINT / PDF --}}
<div class="d-flex justify-content-end gap-2 mb-2 no-print">
    <button onclick="window.print()" class="btn btn-secondary btn-sm">
        <i class="la la-print"></i> Print
    </button>
    <button id="downloadPdf" class="btn btn-danger btn-sm">
        <i class="la la-file-pdf"></i> PDF
    </button>
</div>

{{-- ================= REPORT ================= --}}
<div class="card">
<div class="card-body">

    <div class="report-header">DAILY PAYMENTS REPORT</div>
    <div class="report-sub">
        Period: {{ request('start_date') }} to {{ request('end_date') }}
    </div>

    @if(request('start_date') && request('end_date'))
        <div class="mb-2 fw-bold text-success">
            Total Payments: Rs. {{ number_format($totalAmount) }}
        </div>
    @endif

    <div class="table-responsive">
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>SN</th>
                    <th>Date</th>
                    <th>Customer</th>
                    <th>Amount</th>
                </tr>
            </thead>

            <tbody>
            @forelse($payments as $payment)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ \Carbon\Carbon::parse($payment->payment_date)->format('d-m-Y') }}</td>
                    <td>{{ $payment->customer->name ?? '-' }}</td>
                    <td class="text-success">
                        Rs. {{ number_format($payment->amount_paid) }}
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4">No payments found</td>
                </tr>
            @endforelse
            </tbody>

            <tfoot>
                <tr>
                    <th colspan="3">TOTAL</th>
                    <th>Rs. {{ number_format($totalAmount) }}</th>
                </tr>
            </tfoot>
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
        pdf.save('Daily-Payments-Report.pdf');
    });
});
</script>

</body>