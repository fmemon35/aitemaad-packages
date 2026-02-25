@include('admin_panel.include.header_include')
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0/dist/css/select2.min.css" rel="stylesheet">

<style>
.po-card{
    border-radius:14px;
}
.po-title{
    font-weight:700;
    color:#065f46;
}
.table thead th{
    background:#f1f5f9;
    font-weight:600;
    text-align:center;
    vertical-align:middle;
}
.table td{
    vertical-align:middle;
}
.amount,
#subtotal_view,
#tax_amount_view,
#grand_total_view{
    background:#f8fafc;
    font-weight:600;
}
</style>

<body>
<div class="page-wrapper default-version">
@include('admin_panel.include.sidebar_include')
@include('admin_panel.include.navbar_include')

<div class="body-wrapper">
<div class="bodywrapper__inner">

<section class="content mt-3">
<div class="card po-card p-4">

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="bg-success text-white text-center">[  Create Purchase Order  ]</h4>
</div>

@if(session('error'))
    <div class="alert alert-danger">{{ session('error') }}</div>
@endif

<form action="{{ route('vendor.po.store') }}" method="POST" id="poForm">
@csrf

{{-- ================= HEADER ================= --}}
<div class="row g-3 mb-3">

    <div class="col-md-3">
        <label class="form-label fw-semibold">Vendor</label>
        <select name="vendor_id" class="form-control select2" required>
            <option value="">Select Vendor</option>
            @foreach($vendors as $v)
                <option value="{{ $v->id }}">{{ $v->name }}</option>
            @endforeach
        </select>
    </div>

    <div class="col-md-2">
        <label class="form-label fw-semibold">PO Type</label>
        <select name="sale_type" id="sale_type" class="form-control" required>
            <option value="non-tax">Without Tax</option>
            <option value="tax">With Tax</option>
        </select>
    </div>

    <div class="col-md-2">
        <label class="form-label fw-semibold">PO Date</label>
        <input type="date" name="po_date" class="form-control" required>
    </div>

    <div class="col-md-2">
        <label class="form-label fw-semibold">Delivery Date</label>
        <input type="date" name="delivery_date" class="form-control">
    </div>

    <div class="col-md-3">
        <label class="form-label fw-semibold">Payment Terms</label>
        <input type="text" name="payment_terms" class="form-control" placeholder="e.g. 30 Days">
    </div>
    
    <div class="col-md-6">
        <label class="form-label fw-semibold">
        Remarks / Special Instructions
        </label>
            <textarea name="remarks"
              class="form-control"
              rows="3"
              placeholder="• Packing instructions
                        • Delivery timing
                        • Quality notes"></textarea>
     </div>
</div>

{{-- TAX --}}
<div class="row g-3 mb-3 d-none" id="tax_box">
    <div class="col-md-2">
        <label class="form-label fw-semibold">Tax %</label>
        <input type="number" name="tax_rate" id="tax_rate" class="form-control" value="18">
    </div>
</div>

{{-- ================= ITEMS TABLE ================= --}}
<div class="table-responsive">
<table class="table table-bordered align-middle" id="items_table">
<thead>
<tr>
    <th style="width:40%">Product</th>
    <th style="width:12%">Qty</th>
    <th style="width:12%">Rate</th>
    <th style="width:16%">Amount</th>
    <th style="width:6%">
        <button type="button" class="btn btn-success btn-sm" id="add_row">+</button>
    </th>
</tr>
</thead>

<tbody>
<tr>
    <td>
        <select name="items[0][product_id]" class="form-control" required>
            <option value="">Select</option>
            @foreach($products as $p)
                <option value="{{ $p->id }}">{{ $p->name }}</option>
            @endforeach
        </select>
    </td>
    <td><input type="number" name="items[0][quantity]" class="form-control qty" step="0.01" required></td>
    <td><input type="number" name="items[0][rate]" class="form-control rate" step="0.01" required></td>
    <td><input type="text" class="form-control amount" readonly></td>
    <td class="text-center">
        <button type="button" class="btn btn-danger btn-sm remove_row">✕</button>
    </td>
</tr>
</tbody>

<tfoot>
<tr>
    <th colspan="3" class="text-end">Subtotal</th>
    <th>
        <input type="text" id="subtotal_view" class="form-control" readonly>
        <input type="hidden" name="subtotal" id="subtotal">
    </th>
    <th></th>
</tr>

<tr id="tax_row" class="d-none">
    <th colspan="3" class="text-end">Tax</th>
    <th>
        <input type="text" id="tax_amount_view" class="form-control" readonly>
        <input type="hidden" name="tax_amount" id="tax_amount">
    </th>
    <th></th>
</tr>

<tr>
    <th colspan="3" class="text-end">Grand Total</th>
    <th>
        <input type="text" id="grand_total_view" class="form-control" readonly>
        <input type="hidden" name="grand_total" id="grand_total">
    </th>
    <th></th>
</tr>
</tfoot>
</table>
</div>

<div class="text-end mt-4">
    <button class="btn btn-primary prevent-double-submit px-5" id="saveBtn">
        Save Purchase Order
    </button>
</div>

</form>
</div>
</section>

</div>
</div>
</div>

@include('admin_panel.include.footer_include')
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0/dist/js/select2.min.js"></script>
<script>
let row = 1;
let taxRate = 0;

/* ================= ADD ROW ================= */
$('#add_row').on('click', function () {

    let html = `
    <tr>
        <td>
            <select name="items[${row}][product_id]" class="form-control" required>
                <option value="">Select</option>
                @foreach($products as $p)
                    <option value="{{ $p->id }}">{{ $p->name }}</option>
                @endforeach
            </select>
        </td>
        <td><input type="number" name="items[${row}][quantity]" class="form-control qty" step="0.01" required></td>
        <td><input type="number" name="items[${row}][rate]" class="form-control rate" step="0.01" required></td>
        <td><input type="text" class="form-control amount" readonly></td>
        <td class="text-center"><button type="button" class="btn btn-danger btn-sm remove_row">X</button></td>
    </tr>`;
    $('#items_table tbody').append(html);
    row++;
});

/* ================= REMOVE ROW ================= */
$(document).on('click', '.remove_row', function () {
    $(this).closest('tr').remove();
    recalc();
});

/* ================= CALC ================= */
function recalc() {
    let subtotal = 0;

    $('#items_table tbody tr').each(function () {
        let q = parseFloat($(this).find('.qty').val()) || 0;
        let r = parseFloat($(this).find('.rate').val()) || 0;
        let a = q * r;
        $(this).find('.amount').val(a.toFixed(2));
        subtotal += a;
    });

    let tax = subtotal * taxRate / 100;
    let grand = subtotal + tax;

    $('#subtotal_view').val(subtotal.toFixed(2));
    $('#subtotal').val(subtotal.toFixed(2));

    $('#tax_amount_view').val(tax.toFixed(2));
    $('#tax_amount').val(tax.toFixed(2));

    $('#grand_total_view').val(grand.toFixed(2));
    $('#grand_total').val(grand.toFixed(2));
}

$(document).on('input', '.qty,.rate', recalc);

/* ================= TAX TOGGLE ================= */
$('#sale_type').change(function () {
    let isTax = this.value === 'tax';
    $('#tax_box,#tax_row').toggleClass('d-none', !isTax);
    taxRate = isTax ? parseFloat($('#tax_rate').val()) || 0 : 0;
    recalc();
});

$('#tax_rate').on('input', function () {
    taxRate = parseFloat(this.value) || 0;
    recalc();
});

/* ================= INIT ================= */
$('.select2').select2({ width:'100%' });
</script>