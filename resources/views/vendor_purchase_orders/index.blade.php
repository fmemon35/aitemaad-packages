@include('admin_panel.include.header_include')

<body>
<div class="page-wrapper default-version">

@include('admin_panel.include.sidebar_include')
@include('admin_panel.include.navbar_include')

<div class="body-wrapper">
<div class="bodywrapper__inner">

{{-- PAGE HEADER --}}
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="page-title mb-0">Vendor Purchase Orders</h4>

    <a href="{{ route('vendor.po.create') }}" class="btn btn-success">
        <i class="fas fa-plus"></i> New Purchase Order
    </a>
</div>

{{-- SUCCESS MESSAGE --}}
@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

{{-- TABLE CARD --}}
<div class="card shadow-sm border-0">
<div class="card-body table-responsive floating-scroll-wrap">

<table class="table table-bordered table-striped align-middle text-center wide-table">
<thead class="table-dark">
<tr>
    <th width="60">#</th>
    <th>PO No</th>
    <th>Date</th>
    <th>Vendor</th>
    <th>Type</th>
    <th>Subtotal</th>
    <th>Tax</th>
    <th>Grand Total</th>
    <th width="220">Actions</th>
</tr>
</thead>

<tbody>
@forelse($purchaseOrders as $index => $po)
<tr>
    <td>
{{ $purchaseOrders->total() - (($purchaseOrders->currentPage()-1) * $purchaseOrders->perPage()) - $index }}
</td>

    <td class="fw-bold text-primary">
        {{ $po->po_number }}
    </td>

    <td>
        {{ optional($po->po_date)->format('d-m-Y') }}
    </td>

    <td>
        {{ $po->vendor->name ?? '-' }}
    </td>

    <td>
        <span class="badge {{ $po->sale_type === 'tax' ? 'bg-primary' : 'bg-secondary' }}">
            {{ strtoupper($po->sale_type) }}
        </span>
    </td>

    <td>{{ number_format($po->subtotal, 2) }}</td>
    <td>{{ number_format($po->tax_amount ?? 0, 2) }}</td>

    <td class="fw-bold">
        {{ number_format($po->grand_total, 2) }}
    </td>

    <td class="text-nowrap">
        <a href="{{ route('vendor.po.print', $po->id) }}"
           class="btn btn-sm btn-outline-info">
            Print
        </a>
        <a href="{{ route('vendor-po.edit',$po->id) }}"
   class="btn btn-sm btn-primary">
   Edit
</a>
        <button class="btn btn-sm btn-outline-danger delete-po"
                data-url="{{ route('vendor.po.delete', $po->id) }}">
            Delete
        </button>
    </td>
</tr>
@empty
<tr>
    <td colspan="9">No Purchase Orders found.</td>
</tr>
@endforelse
</tbody>
</table>

{{-- PAGINATION --}}
<div class="d-flex justify-content-end mt-3">
    {{ $purchaseOrders->links() }}
</div>

</div>
</div>

</div>
</div>
</div>

@include('admin_panel.include.footer_include')


{{-- DELETE CONFIRMATION --}}
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
$(document).on('click','.delete-po',function(){

    let url = $(this).data('url');

    Swal.fire({
        title: 'Delete Purchase Order?',
        text: 'This action cannot be undone!',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        confirmButtonText: 'Yes, Delete'
    }).then((result)=>{
        if(!result.isConfirmed) return;

        $.ajax({
            url: url,
            type: 'DELETE',
            data: { _token: '{{ csrf_token() }}' },
            success: function(res){
                Swal.fire('Deleted', res.message, 'success');
                setTimeout(()=>location.reload(),700);
            },
            error: function(){
                Swal.fire('Error','Delete failed','error');
            }
        });
    });
});
</script>

</body>