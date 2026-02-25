@include('admin_panel.include.header_include')

<body>
<div class="page-wrapper default-version">

@include('admin_panel.include.sidebar_include')
@include('admin_panel.include.navbar_include')

<div class="body-wrapper">
<div class="bodywrapper__inner">

{{-- PAGE HEADER --}}
<div class="d-flex justify-content-between align-items-center mb-3">
    <h6 class="page-title">Expense Report</h6>
</div>

{{-- FILTER --}}
<div class="card p-3 mb-3">
<form method="GET" class="row g-3 align-items-end">

    <div class="col-md-3">
        <label>Start Date</label>
        <input type="date" name="start_date" class="form-control"
               value="{{ request('start_date') }}">
    </div>

    <div class="col-md-3">
        <label>End Date</label>
        <input type="date" name="end_date" class="form-control"
               value="{{ request('end_date') }}">
    </div>

    <div class="col-md-3">
        <label>Report Type</label>
        <select name="mode" class="form-control">
            <option value="entry" {{ request('mode')=='entry'?'selected':'' }}>
                Entry Wise
            </option>
            <option value="title" {{ request('mode')=='title'?'selected':'' }}>
                Title Wise
            </option>
        </select>
    </div>

    <div class="col-md-2">
        <button class="btn btn-primary w-100">Search</button>
    </div>

</form>
</div>

{{-- SHOW ONLY AFTER SEARCH --}}
@if($searched)

{{-- PERIOD --}}
<div class="alert alert-info fw-bold">
    Report Period:
    {{ \Carbon\Carbon::parse($startDate)->format('d-m-Y') }}
    →
    {{ \Carbon\Carbon::parse($endDate)->format('d-m-Y') }}
</div>

{{-- TOTAL --}}
<div class="alert alert-success fw-bold">
    Total Expenses: Rs. {{ number_format($total) }}
</div>

{{-- ENTRY WISE --}}
@if($mode === 'entry')

<div class="card">
<div class="card-body p-0">
<div class="table-responsive">

<table class="table table--light">
<thead>
<tr>
    <th>Date</th>
    <th>Title</th>
    <th>Remarks</th>
    <th>Amount</th>
    <th width="120">Action</th>
</tr>
</thead>
<tbody>

@forelse($expenses as $e)
<tr>
    <td>{{ \Carbon\Carbon::parse($e->expense_date)->format('d-m-Y') }}</td>
    <td>{{ $e->title }}</td>
    <td>{{ $e->remarks }}</td>
    <td class="text-danger fw-bold">Rs. {{ number_format($e->amount) }}</td>
    <td>
        <button class="btn btn-sm btn-outline-primary editBtn"
            data-id="{{ $e->id }}"
            data-title="{{ $e->title }}"
            data-amount="{{ $e->amount }}"
            data-date="{{ $e->expense_date }}"
            data-remarks="{{ $e->remarks }}"
            data-bs-toggle="modal"
            data-bs-target="#editExpenseModal">
            Edit
        </button>
    </td>
</tr>
@empty
<tr>
    <td colspan="5" class="text-center text-muted">No expenses found</td>
</tr>
@endforelse

</tbody>
</table>

</div>
</div>
</div>

{{-- TITLE WISE --}}
@else

<div class="card">
<div class="card-body p-0">
<div class="table-responsive">

<table class="table table--light">
<thead>
<tr>
    <th>Title</th>
    <th>Total Amount</th>
</tr>
</thead>
<tbody>

@forelse($summary as $row)
<tr>
    <td>{{ $row->title }}</td>
    <td class="fw-bold text-danger">
        Rs. {{ number_format($row->total_amount) }}
    </td>
</tr>
@empty
<tr>
    <td colspan="2" class="text-center text-muted">No data</td>
</tr>
@endforelse

</tbody>
</table>

</div>
</div>
</div>

@endif
@endif

</div>
</div>
</div>

@include('admin_panel.include.footer_include')

{{-- EDIT MODAL --}}
<div class="modal fade" id="editExpenseModal">
<div class="modal-dialog">
<form method="POST" action="{{ route('expenses.update') }}">
@csrf
<input type="hidden" name="id" id="edit_id">

<div class="modal-content">
<div class="modal-header">
<h5>Edit Expense</h5>
</div>

<div class="modal-body">
<label>Title</label>
<input class="form-control mb-2" name="title" id="edit_title" required>

<label>Amount</label>
<input type="number" class="form-control mb-2"
       name="amount" id="edit_amount" required>

<label>Date</label>
<input type="date" class="form-control mb-2"
       name="expense_date" id="edit_date" required>

<label>Remarks</label>
<textarea class="form-control"
          name="remarks" id="edit_remarks"></textarea>
</div>

<div class="modal-footer">
<button class="btn btn-primary w-100">Update Expense</button>
</div>
</div>
</form>
</div>
</div>

<script>
$('.editBtn').click(function () {
    $('#edit_id').val($(this).data('id'));
    $('#edit_title').val($(this).data('title'));
    $('#edit_amount').val($(this).data('amount'));
    $('#edit_date').val($(this).data('date'));
    $('#edit_remarks').val($(this).data('remarks'));
});
</script>

</body>