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

<h2 class="fw-bold text-primary text-center mb-4" style="font-size:32px;">
    Edit Quotation
</h2>

@if(session('error'))
<div class="alert alert-danger">{{ session('error') }}</div>
@endif

<form action="{{ route('quotations.update') }}" method="POST">
@csrf

<input type="hidden" name="quotation_id"
       value="{{ $quotation->id }}">

{{-- ================= INFO ================= --}}
<div class="row">

<div class="col-md-3">
<label>Quotation Type</label>
<select name="sale_type" id="sale_type"
        class="form-control" required>

<option value="tax"
{{ $quotation->sale_type=='tax'?'selected':'' }}>
With Sales Tax
</option>

<option value="non-tax"
{{ $quotation->sale_type=='non-tax'?'selected':'' }}>
Without Sales Tax
</option>

</select>
</div>

<div class="col-md-3 {{ $quotation->sale_type=='tax'?'':'d-none' }}"
     id="tax_rate_box">
<label>Sales Tax %</label>
<input type="number"
       name="tax_rate"
       class="form-control"
       value="{{ $quotation->tax_rate ?? 18 }}"
       step="0.1">
</div>

<div class="col-md-3">
<label>Date</label>
<input type="date"
       name="quotation_date"
       class="form-control"
       value="{{ \Carbon\Carbon::parse($quotation->quotation_date)->format('Y-m-d') }}"
       required>
</div>

</div>

<br>

{{-- ================= CUSTOMER ================= --}}
<div class="row">
<div class="col-md-4">
<label>Select Customer</label>

<select name="customer_id" class="form-control select2" required>
<option value="">Type customer name...</option>

@foreach($customers as $c)
<option value="{{ $c->id }}"
{{ $quotation->customer_id==$c->id?'selected':'' }}>
{{ $c->name }}
</option>
@endforeach

</select>
</div>
</div>

<br>

{{-- ================= ITEMS ================= --}}
<div class="table-responsive">
<table class="table table-bordered" id="item_table">

<thead>
<tr>
<th>Product</th>
<th>Qty (PCS)</th>
<th>Rate</th>
<th>Amount</th>
<th class="tax-col">Tax</th>
<th class="tax-col">Grand Total</th>
<th>
<button type="button"
        class="btn btn-success btn-sm"
        id="add_row">+</button>
</th>
</tr>
</thead>

<tbody>

@foreach($quotation->items as $i=>$item)
<tr>

<td>
<select class="form-control"
name="items[{{ $i }}][product_id]" required>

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
name="items[{{ $i }}][quantity_pcs]"
value="{{ $item->quantity_pcs }}"
class="form-control qty"
min="1">
</td>

<td>
<input type="number"
name="items[{{ $i }}][rate]"
value="{{ $item->rate }}"
class="form-control rate"
step="0.01">
</td>

<td>
<input type="text"
class="form-control amount"
readonly>
</td>

<td class="tax-col">
<input type="text"
class="form-control tax_amount"
readonly>
</td>

<td class="tax-col">
<input type="text"
class="form-control row_grand_total"
readonly>
</td>

<td>
<button type="button"
class="btn btn-danger btn-sm remove_row">X</button>
</td>

</tr>
@endforeach

</tbody>
</table>
</div>

{{-- ================= TOTALS ================= --}}
<table class="table mt-3" style="max-width:400px;margin-left:auto;">
<tr>
<th class="text-end">Subtotal</th>
<td><input type="text" id="subtotal" class="form-control" readonly></td>
</tr>

<tr class="tax-footer">
<th class="text-end">Total Sales Tax</th>
<td><input type="text" id="total_tax" class="form-control" readonly></td>
</tr>

<tr>
<th class="text-end fw-bold">Grand Total</th>
<td><input type="text" id="final_total" class="form-control fw-bold" readonly></td>
</tr>
</table>

<div class="text-end mt-3">
<button class="btn btn-primary prevent-double-submit">
Update Quotation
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

{{-- ================= JS ================= --}}
<script>

let row = {{ count($quotation->items) }};
let taxRate = 0;

/* ADD ROW */
$('#add_row').click(function(){

let html = `
<tr>
<td>
<select class="form-control" name="items[${row}][product_id]">
<option value="">Select</option>
@foreach($products as $p)
<option value="{{ $p->id }}">{{ $p->name }}</option>
@endforeach
</select>
</td>

<td><input type="number"
name="items[${row}][quantity_pcs]"
class="form-control qty"></td>

<td><input type="number"
name="items[${row}][rate]"
class="form-control rate"></td>

<td><input class="form-control amount" readonly></td>
<td class="tax-col"><input class="form-control tax_amount" readonly></td>
<td class="tax-col"><input class="form-control row_grand_total" readonly></td>

<td><button type="button"
class="btn btn-danger btn-sm remove_row">X</button></td>
</tr>`;

$('#item_table tbody').append(html);
row++;
recalcAll();
});

/* REMOVE */
$(document).on('click','.remove_row',function(){
$(this).closest('tr').remove();
recalcAll();
});

/* CALCULATION */
function recalcAll(){

let subtotal=0,totalTax=0;

$('#item_table tbody tr').each(function(){

let qty=parseFloat($(this).find('.qty').val())||0;
let rate=parseFloat($(this).find('.rate').val())||0;

let amount=qty*rate;
let tax=amount*taxRate/100;
let grand=amount+tax;

$(this).find('.amount').val(amount.toFixed(2));
$(this).find('.tax_amount').val(tax.toFixed(2));
$(this).find('.row_grand_total').val(grand.toFixed(2));

subtotal+=amount;
totalTax+=tax;

});

$('#subtotal').val(subtotal.toFixed(2));
$('#total_tax').val(totalTax.toFixed(2));
$('#final_total').val((subtotal+totalTax).toFixed(2));
}

/* INPUT */
$(document).on('input','.qty,.rate',recalcAll);

/* SALE TYPE */
$('#sale_type').change(function(){

let isTax=this.value==='tax';

$('.tax-col,.tax-footer').toggleClass('d-none',!isTax);
$('#tax_rate_box').toggleClass('d-none',!isTax);

taxRate=isTax ? parseFloat($('[name=tax_rate]').val())||0 : 0;

recalcAll();

});

$('[name=tax_rate]').on('input',function(){
taxRate=parseFloat(this.value)||0;
recalcAll();
});

/* INIT */
$(document).ready(function(){

$('.select2').select2({width:'100%'});

if($('#sale_type').val()==='tax'){
taxRate=parseFloat($('[name=tax_rate]').val())||0;
}else{
$('.tax-col,.tax-footer').addClass('d-none');
}

recalcAll();

});
</script>

</body>