@include('admin_panel.include.header_include')

<body>
<div class="page-wrapper default-version">

@include('admin_panel.include.sidebar_include')
@include('admin_panel.include.navbar_include')

<div class="body-wrapper">
<div class="bodywrapper__inner">

{{-- ================= PAGE HEADER ================= --}}
<div class="d-flex mb-3 justify-content-between align-items-center">
    <h6 class="page-title">Customers</h6>
    <button class="btn btn-sm btn-outline--primary" data-bs-toggle="modal" data-bs-target="#addCustomerModal">
        <i class="las la-plus"></i> Add New Customer
    </button>
</div>

{{-- ================= ALERTS ================= --}}
@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

@if($errors->any())
    <div class="alert alert-danger">{{ $errors->first() }}</div>
@endif

{{-- ================= SEARCH ================= --}}
<div class="mb-3">
    <input type="text" id="customerSearch" class="form-control"
           placeholder="Search by Name, City, Area, Phone, ST #, NTN #">
</div>

{{-- ================= TABLE ================= --}}
<div class="card">
<div class="card-body p-0">
<div class="table-responsive">

<table class="table table--light" id="customerTable">
<thead>
<tr>
    <th>#</th>
    <th>Name</th>
    <th>City</th>
    <th>Area</th>
    <th>Phone</th>
    <th>ST #</th>
    <th>NTN #</th>
    <th>Opening</th>
    <th>Balance</th>
    <th class="no-search">Action</th>
</tr>
</thead>

<tbody>
@foreach($customers as $c)
<tr>
    <td>{{ $loop->iteration }}</td>
    <td>{{ $c->name }}</td>
    <td>{{ $c->city }}</td>
    <td>{{ $c->area }}</td>
    <td>{{ $c->phone }}</td>
    <td>{{ $c->st_number }}</td>
    <td>{{ $c->ntn_number }}</td>
    <td>{{ $c->opening_balance }}</td>
    <td>{{ $c->balance }}</td>
    <td class="no-search">
        <button class="btn btn-sm btn-outline-primary editCustomerBtn"
            data-id="{{ $c->id }}"
            data-name="{{ $c->name }}"
            data-city="{{ $c->city }}"
            data-area="{{ $c->area }}"
            data-phone="{{ $c->phone }}"
            data-st="{{ $c->st_number }}"
            data-ntn="{{ $c->ntn_number }}"
            data-opening="{{ $c->opening_balance }}"
            data-bs-toggle="modal"
            data-bs-target="#editCustomerModal">
            Edit
        </button>
    </td>
</tr>
@endforeach
</tbody>
</table>

</div>
</div>
</div>

</div>
</div>
</div>

@include('admin_panel.include.footer_include')

{{-- ================= ADD CUSTOMER ================= --}}
<div class="modal fade" id="addCustomerModal">
<div class="modal-dialog">
<form method="POST" action="{{ route('customers.store') }}">
@csrf
<div class="modal-content">
<div class="modal-header"><h5>Add Customer</h5></div>
<div class="modal-body">

<label>Name *</label>
<input class="form-control mb-2 @error('name') is-invalid @enderror"
       name="name" value="{{ old('name') }}" required>
@error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror

<label>City</label>
<input class="form-control mb-2" name="city" value="{{ old('city') }}">

<label>Area</label>
<input class="form-control mb-2" name="area" value="{{ old('area') }}">

<label>Phone</label>
<input class="form-control mb-2" name="phone" value="{{ old('phone') }}">

<label>ST #</label>
<input class="form-control mb-2" name="st_number" value="{{ old('st_number') }}">

<label>NTN #</label>
<input class="form-control mb-2" name="ntn_number" value="{{ old('ntn_number') }}">

<label>Opening Balance</label>
<input class="form-control mb-2" name="opening_balance" value="{{ old('opening_balance') }}">

</div>
<div class="modal-footer">
<button class="btn btn-primary w-100">Save</button>
</div>
</div>
</form>
</div>
</div>

{{-- ================= EDIT CUSTOMER ================= --}}
<div class="modal fade" id="editCustomerModal">
<div class="modal-dialog">
<form method="POST" action="{{ route('customers.update') }}">
@csrf
<div class="modal-content">
<div class="modal-header"><h5>Edit Customer</h5></div>
<div class="modal-body">

<input type="hidden" id="edit_customer_id" name="customer_id">

<label>Name *</label>
<input class="form-control mb-2 @error('name') is-invalid @enderror"
       id="edit_name" name="name" required>
@error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror

<label>City</label>
<input class="form-control mb-2" id="edit_city" name="city">

<label>Area</label>
<input class="form-control mb-2" id="edit_area" name="area">

<label>Phone</label>
<input class="form-control mb-2" id="edit_phone" name="phone">

<label>ST #</label>
<input class="form-control mb-2" id="edit_st" name="st_number">

<label>NTN #</label>
<input class="form-control mb-2" id="edit_ntn" name="ntn_number">

<label>Opening Balance</label>
<input class="form-control mb-2" id="edit_opening_balance" name="opening_balance">

</div>
<div class="modal-footer">
<button class="btn btn-primary w-100">Update</button>
</div>
</div>
</form>
</div>
</div>

{{-- ================= SCRIPTS ================= --}}
<script>
$('.editCustomerBtn').click(function(){
    $('#edit_customer_id').val($(this).data('id'));
    $('#edit_name').val($(this).data('name'));
    $('#edit_city').val($(this).data('city'));
    $('#edit_area').val($(this).data('area'));
    $('#edit_phone').val($(this).data('phone'));
    $('#edit_st').val($(this).data('st'));
    $('#edit_ntn').val($(this).data('ntn'));
    $('#edit_opening_balance').val($(this).data('opening'));
});
</script>

<script>
let timer;
document.getElementById('customerSearch').addEventListener('keyup', function(){
    clearTimeout(timer);
    timer = setTimeout(()=>{
        let val = this.value.toLowerCase();
        let rows = [...document.querySelectorAll('#customerTable tbody tr')];
        rows.forEach(r=>{
            r.classList.remove('highlight-row');
            r.querySelectorAll('td:not(.no-search)').forEach(td=>{
                td.innerHTML = td.textContent;
            });
        });
        if(!val) return;
        let match=[], no=[];
        rows.forEach(r=>{
            if(r.textContent.toLowerCase().includes(val)){
                match.push(r);
                r.classList.add('highlight-row');
                r.querySelectorAll('td:not(.no-search)').forEach(td=>{
                    td.innerHTML = td.textContent.replace(
                        new RegExp(`(${val})`,'ig'),
                        '<mark>$1</mark>'
                    );
                });
            } else no.push(r);
        });
        [...match,...no].forEach(r=>r.parentNode.appendChild(r));
    },200);
});
</script>

@if($errors->any())
<script>
document.addEventListener('DOMContentLoaded',()=>{
    new bootstrap.Modal(
        document.getElementById('addCustomerModal')
    ).show();
});
</script>
@endif

<style>
.highlight-row{background:#fff9db;}
mark{background:#ffe066;}
</style>

</body>