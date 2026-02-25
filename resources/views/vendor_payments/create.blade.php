@include('admin_panel.include.header_include')

<body>
<div class="page-wrapper default-version">
@include('admin_panel.include.sidebar_include')
@include('admin_panel.include.navbar_include')

<div class="body-wrapper">
<div class="bodywrapper__inner">

<div class="d-flex mb-4 flex-wrap gap-3 justify-content-between align-items-center">
    <h6 class="page-title">Vendor Payments</h6>
</div>

@if (session()->has('success'))
<div class="alert alert-success">
    <strong>Success!</strong> {{ session('success') }}
</div>
@endif

<div class="container bg-white p-4 shadow rounded">
<h4 class="text-center mb-4">Vendor Payment Form</h4>

<form action="{{ route('vendor.payments.store') }}" method="POST">
@csrf

{{-- ================= VENDOR + AMOUNT ================= --}}
<div class="row mb-3">

    <div class="col-md-6">
        <label class="form-label text-dark">Select Vendor</label>
        <select id="vendor" name="vendor_id" class="form-select select2-basic" required>
            <option selected disabled>Select Vendor</option>
            @foreach($vendors as $v)
                <option value="{{ $v->id }}">{{ $v->name }}</option>
            @endforeach
        </select>
    </div>

    <div class="col-md-6">
        <label class="form-label text-dark">Amount</label>
        <input type="number" name="amount" id="amount" class="form-control" required>
    </div>

</div>

{{-- ================= DATE + PAYMENT TYPE ================= --}}
<div class="row mb-3">

    <div class="col-md-6">
        <label class="form-label text-dark">Payment Date</label>
        <input type="date" name="payment_date" class="form-control"
               value="{{ date('Y-m-d') }}" required>
    </div>

    <div class="col-md-6">
        <label class="form-label text-dark">Payment Type</label>
        <select name="payment_type" class="form-select">
            <option value="cash">Cash</option>
            <option value="bank">Bank</option>
            <option value="cheque">Cheque</option>
            <option value="online">Online</option>
        </select>
    </div>

</div>

{{-- ================= REMARKS ================= --}}
<div class="mb-3">
    <label class="form-label text-dark">Remarks / Reference</label>
    <input type="text" name="remarks" class="form-control">
</div>

{{-- ================= VENDOR BALANCE ================= --}}
<div class="text-end fw-bold text-secondary mb-3">
    Vendor Balance:
    <span id="vendor_balance" class="text-dark">PKR 0</span>
</div>

{{-- ================= LAST PURCHASES ================= --}}
<h6 class="mt-4 mb-2">Last Purchases</h6>

<div class="table-responsive sales-scroll-wrapper">
<table class="table table-bordered table-hover" id="lastPurchasesTable">
<thead class="text-center">
<tr>
    <th style="width:60px;">Select</th>
    <th style="width:120px;">Date</th>
    <th style="width:160px;">Purchase #</th>
    <th style="width:140px;">Amount</th>
</tr>
</thead>
<tbody></tbody>
</table>
</div>

<br>

<div class="d-flex justify-content-center gap-3">
    <button type="submit" class="btn btn-success">Save Payment</button>
</div>

</form>
</div>

</div>
</div>
</div>

@include('admin_panel.include.footer_include')

{{-- ================= SCRIPTS ================= --}}
<script>
let selectedAmount = 0;
let selectedRefs = [];

/* LOAD BALANCE + PURCHASES */
$('#vendor').on('change', function () {

    let vendorId = $(this).val();
    if (!vendorId) return;

    // BALANCE
    fetch(`/vendor-balance-ajax/${vendorId}`)
        .then(res => res.json())
        .then(data => {
            $('#vendor_balance').text('PKR ' + Number(data.balance).toLocaleString());
        });

    // LAST PURCHASES
    $('#lastPurchasesTable tbody').html('<tr><td colspan="4">Loading...</td></tr>');

    $.get(`/vendor-last-purchases/${vendorId}`, function (rows) {

        let html = '';
        rows.forEach(p => {
            html += `
            <tr>
                <td class="text-center">
                    <input type="checkbox"
                           class="purchase-check"
                           data-amount="${p.amount}"
                           data-ref="${p.purchase_no}">
                </td>
                <td>${p.date}</td>
                <td>${p.purchase_no}</td>
                <td class="text-end">${Number(p.amount).toLocaleString()}</td>
            </tr>`;
        });

        $('#lastPurchasesTable tbody').html(html || '<tr><td colspan="4">No Purchases Found</td></tr>');
    });
});

/* CHECKBOX LOGIC */
$(document).on('change', '.purchase-check', function () {

    let amount = parseFloat($(this).data('amount'));
    let ref    = $(this).data('ref');

    if (this.checked) {
        selectedAmount += amount;
        if (!selectedRefs.includes(ref)) selectedRefs.push(ref);
    } else {
        selectedAmount -= amount;
        selectedRefs = selectedRefs.filter(r => r !== ref);
    }

    $('#amount').val(selectedAmount.toFixed(2));
    $('input[name="remarks"]').val(selectedRefs.join(', '));
});

/* SELECT2 */
$('.select2-basic').select2({ width: '100%' });
</script>

</body>