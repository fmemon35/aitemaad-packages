@include('admin_panel.include.header_include')
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0/dist/css/select2.min.css" rel="stylesheet">

<body>
<div class="page-wrapper default-version">

@include('admin_panel.include.sidebar_include')
@include('admin_panel.include.navbar_include')

<div class="body-wrapper">
<div class="bodywrapper__inner">

<section class="content mt-3">
<div class="card p-4">

<h3 class="mb-3">Create New Sale</h3>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif
@if(session('error'))
    <div class="alert alert-danger">{{ session('error') }}</div>
@endif

<form action="{{ route('sales.store') }}" method="POST">
@csrf

@if(isset($quotation))
    <input type="hidden" name="quotation_id" value="{{ $quotation->id }}">
@endif

{{-- ================= SALE INFO ================= --}}
<div class="row">

    <div class="col-md-3">
        <label>Sale Type</label>
        <select name="sale_type" id="sale_type" class="form-control" required>
    <option value="">Select</option>
    <option value="tax"
        {{ isset($quotation) && $quotation->sale_type == 'tax' ? 'selected' : '' }}>
        Sales Tax
    </option>
    <option value="non-tax"
        {{ isset($quotation) && $quotation->sale_type == 'non-tax' ? 'selected' : '' }}>
        Without Sales Tax
    </option>
</select>
    </div>

    <div class="col-md-3 d-none" id="tax_rate_box">
        <label>Sales Tax %</label>
        <input type="number" name="tax_rate" class="form-control" value="18" step="0.1">
    </div>

    <div class="col-md-3">
        <label>Date</label>
        <input type="date" name="date" class="form-control" required>
    </div>

    <div class="col-md-3">
        <label>Delivery Time</label>
        <input type="time" name="delivery_time" class="form-control">
    </div>

</div>

<br>

{{-- ================= CUSTOMER ================= --}}
<div class="row">

    <div class="col-md-4">
        <label>Select Customer</label>
        <select name="customer_id" id="customer_select" class="form-control select2" required>
            <option value="">Type customer name...</option>
            @foreach($customers as $c)
                <option value="{{ $c->id }}"
        {{ isset($quotation) && $quotation->customer_id == $c->id ? 'selected' : '' }}>
        {{ $c->name }}
    </option>
            @endforeach
        </select>
    </div>

    <div class="col-md-4">
        <label>Builty #</label>
        <input type="text" name="builty_no" class="form-control">
    </div>

    <div class="col-md-4">
        <label>Purchase Order #</label>
        <input type="text" name="purchase_order_no" class="form-control">
    </div>

    <div class="col-md-4 mt-2">
        <label>Bill Due Date</label>
        <input type="date" name="bill_due_date" class="form-control">
    </div>

</div>

<br>

{{-- ================= ITEMS TABLE ================= --}}
<div class="table-responsive">
<table class="table table-bordered" id="item_table">

<thead>
<tr>
    <th>Product</th>
    <th>Qty (PCS)</th>
    <th>Rate</th>
    <th>Amount</th>
    <th class="tax-col d-none">Tax</th>
    <th class="tax-col d-none">Grand Total</th>
    <th>
        <button type="button" class="btn btn-sm btn-success" id="add_row">+</button>
    </th>
</tr>
</thead>

<tbody>

@if(isset($quotation) && $quotation->items->count())

    @foreach($quotation->items as $index => $item)
    <tr>
        <td>
            <select class="form-control" name="items[{{ $index }}][product_id]" required>
                <option value="">Select</option>
                @foreach($products as $p)
                    <option value="{{ $p->id }}"
                        {{ $p->id == $item->product_id ? 'selected' : '' }}>
                        {{ $p->name }}
                    </option>
                @endforeach
            </select>
        </td>

        <td>
            <input type="number"
                   name="items[{{ $index }}][quantity_pcs]"
                   class="form-control qty"
                   value="{{ $item->quantity_pcs }}"
                   min="1" required>
        </td>

        <td>
            <input type="number"
                   name="items[{{ $index }}][rate]"
                   class="form-control rate"
                   value="{{ $item->rate }}"
                   step="0.01" required>
        </td>

        <td>
            <input type="text" class="form-control amount" readonly>
        </td>

        <td class="tax-col d-none">
            <input type="text" class="form-control tax_amount" readonly>
        </td>

        <td class="tax-col d-none">
            <input type="text" class="form-control row_grand_total" readonly>
        </td>

        <td>
            <button type="button" class="btn btn-danger btn-sm remove_row">X</button>
        </td>
    </tr>
    @endforeach

@else

    {{-- DEFAULT EMPTY ROW --}}
    <tr>
        <td>
            <select class="form-control" name="items[0][product_id]" required>
                <option value="">Select</option>
                @foreach($products as $p)
                    <option value="{{ $p->id }}">{{ $p->name }}</option>
                @endforeach
            </select>
        </td>

        <td>
            <input type="number" name="items[0][quantity_pcs]"
                   class="form-control qty" min="1" required>
        </td>

        <td>
            <input type="number" name="items[0][rate]"
                   class="form-control rate" step="0.01" required>
        </td>

        <td>
            <input type="text" class="form-control amount" readonly>
        </td>

        <td class="tax-col d-none">
            <input type="text" class="form-control tax_amount" readonly>
        </td>

        <td class="tax-col d-none">
            <input type="text" class="form-control row_grand_total" readonly>
        </td>

        <td>
            <button type="button" class="btn btn-danger btn-sm remove_row">X</button>
        </td>
    </tr>

@endif

</tbody>

<tfoot>
<tr style="font-weight:bold;background:#f8f9fa">
    <td colspan="3" class="text-right">TOTAL</td>
    <td><input type="text" id="subtotal" class="form-control" readonly></td>
    <td class="tax-col d-none"><input type="text" id="total_tax" class="form-control" readonly></td>
    <td class="tax-col d-none"><input type="text" id="final_total" class="form-control" readonly></td>
    <td></td>
</tr>
</tfoot>

</table>
</div>

<br>

<div class="text-right">
    <button type="submit" id="saveSaleBtn" class="btn btn-primary">
        Save Sale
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
let row = {{ isset($quotation) ? $quotation->items->count() : 1 }};
let taxRate = 0;

/* ================= ADD ROW ================= */
document.getElementById('add_row').addEventListener('click', function () {

let html = `
<tr>
<td>
<select class="form-control" name="items[${row}][product_id]" required>
<option value="">Select</option>
@foreach($products as $p)
<option value="{{ $p->id }}">{{ $p->name }}</option>
@endforeach
</select>
</td>

<td>
<input type="number" name="items[${row}][quantity_pcs]"
       class="form-control qty" min="1" required>
</td>

<td>
<input type="number" name="items[${row}][rate]"
       class="form-control rate" step="0.01" required>
</td>

<td>
<input type="text" class="form-control amount" readonly>
</td>

<td class="tax-col ${document.getElementById('sale_type').value === 'tax' ? '' : 'd-none'}">
<input type="text" class="form-control tax_amount" readonly>
</td>

<td class="tax-col ${document.getElementById('sale_type').value === 'tax' ? '' : 'd-none'}">
<input type="text" class="form-control row_grand_total" readonly>
</td>

<td>
<button type="button" class="btn btn-danger btn-sm remove_row">X</button>
</td>
</tr>`;

document.querySelector('#item_table tbody').insertAdjacentHTML('beforeend', html);
row++;
recalcAll();
});

/* ================= REMOVE ROW ================= */
document.addEventListener('click', function(e) {
    if (e.target.classList.contains('remove_row')) {
        e.target.closest('tr').remove();
        recalcAll();
    }
});

/* ================= RECALCULATION ================= */
function recalcAll() {

let subtotal = 0;
let totalTax = 0;

document.querySelectorAll('#item_table tbody tr').forEach(tr => {

    let qty  = parseFloat(tr.querySelector('.qty')?.value) || 0;
    let rate = parseFloat(tr.querySelector('.rate')?.value) || 0;

    let amount = qty * rate;
    let tax = amount * taxRate / 100;
    let grand = amount + tax;

    tr.querySelector('.amount').value = amount.toFixed(2);

    if (tr.querySelector('.tax_amount')) {
        tr.querySelector('.tax_amount').value = tax.toFixed(2);
        tr.querySelector('.row_grand_total').value = grand.toFixed(2);
    }

    subtotal += amount;
    totalTax += tax;
});

document.getElementById('subtotal').value = subtotal.toFixed(2);

if (document.getElementById('total_tax')) {
    document.getElementById('total_tax').value = totalTax.toFixed(2);
    document.getElementById('final_total').value = (subtotal + totalTax).toFixed(2);
}
}

/* ================= EVENTS ================= */
document.addEventListener('input', function(e) {
    if (e.target.classList.contains('qty') || e.target.classList.contains('rate')) {
        recalcAll();
    }
});

document.getElementById('sale_type').addEventListener('change', function () {

    let isTax = this.value === 'tax';

    // show / hide tax rate input
    document.getElementById('tax_rate_box')
        .classList.toggle('d-none', !isTax);

    // show / hide tax columns in table
    document.querySelectorAll('.tax-col').forEach(el => {
        el.classList.toggle('d-none', !isTax);
    });

    // tax rate value
    taxRate = isTax
        ? parseFloat(document.querySelector('[name="tax_rate"]').value || 0)
        : 0;

    recalcAll();
});

/* ================= SELECT2 ================= */
$(document).ready(function () {
$('#customer_select').select2({
    placeholder: "Type customer name...",
    allowClear: true,
    width: '100%'
});
});

/* ================= SUBMIT LOCK ================= */
document.querySelector('form').addEventListener('submit', function () {
let btn = document.getElementById('saveSaleBtn');
btn.disabled = true;
btn.innerText = 'Saving...';
});
document.addEventListener('DOMContentLoaded', function () {
    recalcAll();
});

document.addEventListener('DOMContentLoaded', function () {
    document.getElementById('sale_type').dispatchEvent(new Event('change'));
});

</script>