@include('admin_panel.include.header_include')

<body>
<div class="page-wrapper default-version">

@include('admin_panel.include.sidebar_include')
@include('admin_panel.include.navbar_include')

<div class="body-wrapper">
<div class="bodywrapper__inner">

{{-- ===== PAGE TITLE ===== --}}
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="page-title mb-0">Vendors</h4>
</div>

{{-- ===== ALERTS ===== --}}
@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

{{-- ===== CREATE VENDOR ===== --}}
<div class="card mb-4 shadow-sm border-0">
<div class="card-header fw-bold">Add New Vendor</div>
<div class="card-body">

<form action="{{ route('vendors.store') }}" method="POST">
@csrf

<div class="row g-3">
    <div class="col-md-3">
        <label>Vendor Name *</label>
        <input type="text" name="name" class="form-control" required>
    </div>

    <div class="col-md-2">
        <label>Phone</label>
        <input type="text" name="phone" class="form-control">
    </div>

    <div class="col-md-3">
        <label>Address</label>
        <input type="text" name="address" class="form-control">
    </div>

    <div class="col-md-2">
        <label>Opening Balance</label>
        <input type="number" name="opening_balance" class="form-control" step="0.01">
    </div>

    <div class="col-md-1">
        <label>NTN #</label>
        <input type="text" name="ntn_no" class="form-control">
    </div>

    <div class="col-md-1">
        <label>ST #</label>
        <input type="text" name="sales_tax_no" class="form-control">
    </div>
</div>

<div class="text-end mt-3">
    <button class="btn btn-success prevent-double-submit">Save Vendor</button>
</div>

</form>
</div>
</div>

{{-- ===== VENDOR LIST ===== --}}
<div class="card shadow-sm border-0">
<div class="card-header fw-bold">Vendor List</div>
<div class="card-body table-responsive">

<table class="table table-bordered table-striped align-middle text-center">
<thead class="bg-light fw-semibold">
<tr>
    <th>#</th>
    <th>Name</th>
    <th>Phone</th>
    <th>Opening Balance</th>
    <th>NTN</th>
    <th>ST</th>
    <th width="120">Action</th>
</tr>
</thead>

<tbody>
@forelse($vendors as $index => $v)
<tr>
    <td>{{ $index + 1 }}</td>
    <td class="fw-bold">{{ $v->name }}</td>
    <td>{{ $v->phone ?? '-' }}</td>
    <td>{{ number_format($v->opening_balance, 0) }}</td>
    <td>{{ $v->ntn_no ?? '-' }}</td>
    <td>{{ $v->sales_tax_no ?? '-' }}</td>
    <td class="d-flex gap-1 justify-content-center">

    <!-- EDIT -->
   <button class="btn btn-sm btn-primary open-edit-modal"

    data-title="Edit Vendor"
    data-action="{{ route('vendors.update') }}"

    data-fields='{
        "vendor_id":"{{ $v->id }}",
        "name":"{{ $v->name }}",
        "phone":"{{ $v->phone }}",
        "address":"{{ $v->address }}",
        "opening_balance":"{{ $v->opening_balance }}",
        "ntn_no":"{{ $v->ntn_no }}",
        "sales_tax_no":"{{ $v->sales_tax_no }}"
    }'>

    Edit
</button>

    <!-- DELETE -->
    <button class="btn btn-sm btn-danger delete-vendor"
            data-url="{{ route('vendors.delete', $v->id) }}">
        Delete
    </button>

</td>
</tr>
@empty
<tr>
    <td colspan="7">No vendors found.</td>
</tr>
@endforelse
</tbody>
</table>

</div>
</div>

</div>
</div>
</div>
{{-- ===== UNIVERSAL EDIT MODAL ===== --}}
<div class="modal fade" id="universalEditModal">
<div class="modal-dialog">
<form id="universalEditForm" method="POST">
@csrf

<div class="modal-content">

    <div class="modal-header">
        <h5 id="modalTitle">Edit</h5>
    </div>

    <div class="modal-body" id="modalBody">
        <!-- fields dynamically load honge -->
    </div>

    <div class="modal-footer">
        <button type="submit"
            class="btn btn-success w-100 prevent-double-submit">
            Update
        </button>
    </div>

</div>
</form>
</div>
</div>
@include('admin_panel.include.footer_include')

{{-- DELETE --}}
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
$(document).on('click','.delete-vendor',function(){

    let url = $(this).data('url');

    Swal.fire({
        title: 'Delete Vendor?',
        text: 'This will remove vendor permanently',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        confirmButtonText: 'Yes, delete'
    }).then((result)=>{
        if(!result.isConfirmed) return;

        $.ajax({
            url: url,
            type: 'DELETE',
            data: {_token:'{{ csrf_token() }}'},
            success: function(res){
                Swal.fire('Deleted',res.message,'success');
                setTimeout(()=>location.reload(),700);
            }
        });
    });
});
</script>