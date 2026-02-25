@include('admin_panel.include.header_include')

<body>
<div class="page-wrapper default-version">

@include('admin_panel.include.sidebar_include')
@include('admin_panel.include.navbar_include')

<div class="body-wrapper">
<div class="bodywrapper__inner">

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="page-title mb-0">Vendor Purchases</h4>

    <a href="{{ route('vendor.purchases.create') }}" class="btn btn-success">
        <i class="fas fa-plus"></i> New Purchase
    </a>
</div>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<div class="card shadow-sm border-0">
<div class="card-body table-responsive">

<table class="table table-bordered table-hover align-middle text-center">
<thead class="table-dark">
<tr>
    <th>#</th>
    <th>Purchase No</th>
    <th>Date</th>
    <th>Vendor</th>
    <th>Subtotal</th>
    <th>Tax</th>
    <th>Grand Total</th>
</tr>
</thead>

<tbody>
@forelse($purchases as $index => $p)
<tr class="purchase-row" data-id="{{ $p->id }}" style="cursor:pointer;">
    <td>{{ $purchases->firstItem() + $index }}</td>
    <td class="fw-bold text-primary">{{ $p->purchase_no }}</td>
    <td>{{ \Carbon\Carbon::parse($p->purchase_date)->format('d-m-Y') }}</td>
    <td>{{ $p->vendor->name ?? '-' }}</td>
    <td>{{ number_format($p->subtotal,2) }}</td>
    <td>{{ number_format($p->tax_amount ?? 0,2) }}</td>
    <td class="fw-bold">{{ number_format($p->grand_total,2) }}</td>
</tr>
@empty
<tr>
    <td colspan="7">No purchases found.</td>
</tr>
@endforelse
</tbody>
</table>

{{-- PAGINATION --}}
<div class="mt-3">
    {{ $purchases->links() }}
</div>

</div>
</div>

</div>
</div>
</div>

{{-- ================= MODAL ================= --}}
<div class="modal fade" id="purchaseModal" tabindex="-1">
    <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">

            <div class="modal-header bg-dark text-white">
                <h5 class="modal-title">Purchase Details</h5>
                <button type="button" class="btn-close btn-close-white"
                        data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body" id="purchaseModalBody">
                <div class="text-center py-5">Loading...</div>
            </div>

        </div>
    </div>
</div>

@include('admin_panel.include.footer_include')

<script>
/* ================= CLICK ROW → LOAD MODAL ================= */
$(document).on('click', '.purchase-row', function () {

    let id = $(this).data('id');

    $('#purchaseModalBody').html('<div class="text-center py-5">Loading...</div>');
    $('#purchaseModal').modal('show');

    $.get("{{ url('/vendor-purchases') }}/" + id, function (res) {
        $('#purchaseModalBody').html(res);
    }).fail(function () {
        $('#purchaseModalBody').html('<div class="alert alert-danger">Failed to load purchase.</div>');
    });

});
</script>

</body>