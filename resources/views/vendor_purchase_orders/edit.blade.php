@include('admin_panel.include.header_include')
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0/dist/css/select2.min.css" rel="stylesheet">

<style>
.po-card{ border-radius:14px; }
.po-title{ font-weight:700; color:#065f46; }
.table thead th{
    background:#f1f5f9;
    font-weight:600;
    text-align:center;
}
.amount,#subtotal_view,#tax_amount_view,#grand_total_view{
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
    <h4 class="bg-primary text-white text-center">
        [ Edit Purchase Order ]
    </h4>
</div>

<form action="{{ route('vendor-po.update') }}" method="POST" id="poForm">
@csrf

<input type="hidden" name="po_id" value="{{ $po->id }}">

{{-- ================= HEADER ================= --}}
<div class="row g-3 mb-3">

<div class="col-md-3">
<label class="form-label fw-semibold">Vendor</label>
<select name="vendor_id" class="form-control select2" required>
@foreach($vendors as $v)
<option value="{{ $v->id }}"
{{ $po->vendor_id==$v->id?'selected':'' }}>
{{ $v->name }}
</option>
@endforeach
</select>
</div>

<div class="col-md-2">
<label>PO Type</label>
<select name="sale_type" id="sale_type" class="form-control">
<option value="non-tax" {{ $po->sale_type=='non-tax'?'selected':'' }}>
Without Tax
</option>
<option value="tax" {{ $po->sale_type=='tax'?'selected':'' }}>
With Tax
</option>
</select>
</div>

<div class="col-md-2">
<label>PO Date</label>
<input type="date" name="po_date"
value="{{ \Carbon\Carbon::parse($po->po_date)->format('Y-m-d') }}"
class="form-control">
</div>

<div class="col-md-2">
<label>Delivery Date</label>
<input type="date" name="delivery_date"
value="{{ \Carbon\Carbon::parse($po->delivery_date)->format('Y-m-d') }}"
class="form-control">
</div>

<div class="col-md-3">
<label>Payment Terms</label>
<input type="text" name="payment_terms"
value="{{ $po->payment_terms }}"
class="form-control">
</div>

<div class="col-md-6">
<label>Remarks</label>
<textarea name="remarks"
class="form-control"
rows="3">{{ $po->remarks }}</textarea>
</div>

</div>

{{-- TAX --}}
<div class="row g-3 mb-3 {{ $po->sale_type=='tax'?'':'d-none' }}" id="tax_box">
<div class="col-md-2">
<label>Tax %</label>
<input type="number" name="tax_rate"
id="tax_rate"
class="form-control"
value="{{ $po->tax_rate ?? 18 }}">
</div>
</div>

{{-- ================= ITEMS TABLE ================= --}}
<div class="table-responsive">
<table class="table table-bordered" id="items_table">

<thead>
<tr>
<th style="width:40%">Product</th>
<th>Qty</th>
<th>Rate</th>
<th>Amount</th>
<th>
<button type="button" class="btn btn-success btn-sm" id="add_row">+</button>
</th>
</tr>
</thead>

<tbody>

@foreach($po->items as $i=>$item)
<tr>

<td>
<select name="items[{{ $i }}][product_id]" class="form-control">
@foreach($products as $p)
<option value="{{ $p->id }}"
{{ $item->product_id==$p->id?'selected':'' }}>
{{ $p->name }}
</option>
@endforeach
</select>
</td>

<td>
<input type="number"
name="items[{{ $i }}][quantity]"
value="{{ $item->quantity }}"
class="form-control qty">
</td>

<td>
<input type="number"
name="items[{{ $i }}][rate]"
value="{{ $item->rate }}"
class="form-control rate">
</td>

<td>
<input type="text"
value="{{ $item->amount }}"
class="form-control amount"
readonly>
</td>

<td class="text-center">
<button type="button"
class="btn btn-danger btn-sm remove_row">X</button>
</td>

</tr>
@endforeach

</tbody>

<tfoot>
<tr>
<th colspan="3" class="text-end">Subtotal</th>
<th><input id="subtotal_view" class="form-control" readonly></th>
<th></th>
</tr>

<tr id="tax_row" class="{{ $po->sale_type=='tax'?'':'d-none' }}">
<th colspan="3" class="text-end">Tax</th>
<th><input id="tax_amount_view" class="form-control" readonly></th>
<th></th>
</tr>

<tr>
<th colspan="3" class="text-end">Grand Total</th>
<th><input id="grand_total_view" class="form-control" readonly></th>
<th></th>
</tr>
</tfoot>

</table>
</div>

<div class="text-end mt-3">
<button class="btn btn-primary prevent-double-submit px-5">
Update Purchase Order
</button>
</div>

</form>
</div>
</section>

</div></div></div>

@include('admin_panel.include.footer_include')
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0/dist/js/select2.min.js"></script>

<script>
let row = {{ count($po->items) }};
let taxRate = {{ $po->tax_rate ?? 0 }};

/* ADD ROW */
$('#add_row').click(function(){

let html = `
<tr>
<td>
<select name="items[${row}][product_id]" class="form-control">
@foreach($products as $p)
<option value="{{ $p->id }}">{{ $p->name }}</option>
@endforeach
</select>
</td>
<td><input class="form-control qty" name="items[${row}][quantity]"></td>
<td><input class="form-control rate" name="items[${row}][rate]"></td>
<td><input class="form-control amount" readonly></td>
<td><button type="button" class="btn btn-danger remove_row">X</button></td>
</tr>`;

$('#items_table tbody').append(html);
row++;
});

/* REMOVE */
$(document).on('click','.remove_row',function(){
$(this).closest('tr').remove();
recalc();
});

/* CALC */
function recalc(){

let subtotal=0;

$('#items_table tbody tr').each(function(){
let q=parseFloat($(this).find('.qty').val())||0;
let r=parseFloat($(this).find('.rate').val())||0;
let a=q*r;

$(this).find('.amount').val(a.toFixed(2));
subtotal+=a;
});

let tax=subtotal*taxRate/100;
let grand=subtotal+tax;

$('#subtotal_view').val(subtotal.toFixed(2));
$('#tax_amount_view').val(tax.toFixed(2));
$('#grand_total_view').val(grand.toFixed(2));
}

$(document).on('input','.qty,.rate',recalc);

/* TAX */
$('#sale_type').change(function(){
let isTax=this.value==='tax';
$('#tax_box,#tax_row').toggleClass('d-none',!isTax);
taxRate=isTax?parseFloat($('#tax_rate').val())||0:0;
recalc();
});

$('#tax_rate').on('input',function(){
taxRate=parseFloat(this.value)||0;
recalc();
});

$('.select2').select2({width:'100%'});
recalc();
</script>