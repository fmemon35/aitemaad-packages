@include('admin_panel.include.header_include')
@include('admin_panel.include.sidebar_include')

<div class="content-wrapper" style="margin-left:250px;padding:20px;">
<section class="content mt-3">
<div class="card p-4">

<h3 class="mb-3">Edit Sale (GP # {{ $sale->gp_number }})</h3>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif
@if(session('error'))
    <div class="alert alert-danger">{{ session('error') }}</div>
@endif

<form action="{{ route('sales.update', $sale->id) }}" method="POST">
@csrf

{{-- ================= SALE INFO ================= --}}
<div class="row">

    <div class="col-md-3">
        <label>Sale Type</label>
        <input type="text" class="form-control"
               value="{{ strtoupper($sale->sale_type) }}" readonly>
    </div>

    @if($sale->sale_type === 'tax')
    <div class="col-md-3">
        <label>Sales Tax %</label>
        <input type="number" name="tax_rate"
               class="form-control"
               value="{{ $sale->tax_rate ?? 18 }}"
               step="0.01">
    </div>
    @endif

    <div class="col-md-3">
        <label>Date</label>
        <input type="date" class="form-control"
               value="{{ $sale->date->format('Y-m-d') }}" readonly>
    </div>

</div>

<br>

{{-- ================= CUSTOMER / DELIVERY ================= --}}
<div class="row">

    <div class="col-md-4">
        <label>Customer</label>
        <input type="text" class="form-control"
               value="{{ $sale->customer->name }}" readonly>
    </div>

    <div class="col-md-4">
        <label>Builty #</label>
        <input type="text" name="builty_no"
               class="form-control"
               value="{{ $sale->builty_no }}">
    </div>

    <div class="col-md-4">
        <label>Purchase Order #</label>
        <input type="text" name="purchase_order"
               class="form-control"
               value="{{ $sale->purchase_order_no }}">
    </div>

</div>

<div class="row mt-3">

    <div class="col-md-4">
        <label>Delivery Time</label>
        <input type="time" name="delivery_time"
               class="form-control"
               value="{{ optional($sale->delivery_time)->format('H:i') }}">
    </div>

    <div class="col-md-4">
        <label>Bill Due Date</label>
        <input type="date" name="bill_due_date"
               class="form-control"
               value="{{ optional($sale->bill_due_date)->format('Y-m-d') }}">
    </div>

</div>

<br>

{{-- ================= ITEMS TABLE (PCS ONLY) ================= --}}
<div class="table-responsive">
<table class="table table-bordered" id="item_table">
<thead>
<tr>
    <th>Product</th>
    <th>Quantity (PCS)</th>
    <th>Rate</th>
    <th>Amount</th>
    <th>
        <button type="button" class="btn btn-sm btn-success" id="add_row">+</button>
    </th>
</tr>
</thead>

<tbody>
@php $row = 0; @endphp
@foreach($sale->items as $item)
<tr>
    <td>
        <select name="items[{{ $row }}][product_id]"
                class="form-control" required>
            <option value="">Select</option>
            @foreach($products as $p)
                <option value="{{ $p->id }}"
                    {{ $item->product_id == $p->id ? 'selected' : '' }}>
                    {{ $p->name }}
                </option>
            @endforeach
        </select>
    </td>

    <td>
        <input type="number"
               name="items[{{ $row }}][quantity_pcs]"
               class="form-control qty"
               value="{{ $item->quantity_pcs }}"
               min="1" required>
    </td>

    <td>
        <input type="number"
               name="items[{{ $row }}][rate]"
               class="form-control rate"
               value="{{ $item->rate }}"
               step="0.01" required>
    </td>

    <td>
        <input type="text"
               class="form-control amount"
               value="{{ number_format($item->amount,2) }}"
               readonly>
    </td>

    <td>
        <button type="button"
                class="btn btn-danger btn-sm remove_row">X</button>
    </td>
</tr>
@php $row++; @endphp
@endforeach
</tbody>
</table>
</div>

<br>

<div class="text-right">
    <button type="submit" class="btn btn-warning">
        Update Sale
    </button>
</div>

</form>
</div>
</section>
</div>

@include('admin_panel.include.footer_include')

{{-- ================= JS ================= --}}
<script>
let row = {{ $row }};

// ADD ROW
document.getElementById('add_row').addEventListener('click', function () {

    let html = `
    <tr>
        <td>
            <select name="items[${row}][product_id]"
                    class="form-control" required>
                <option value="">Select</option>
                @foreach($products as $p)
                    <option value="{{ $p->id }}">{{ $p->name }}</option>
                @endforeach
            </select>
        </td>

        <td>
            <input type="number"
                   name="items[${row}][quantity_pcs]"
                   class="form-control qty"
                   value="1" min="1">
        </td>

        <td>
            <input type="number"
                   name="items[${row}][rate]"
                   class="form-control rate"
                   value="0" step="0.01">
        </td>

        <td>
            <input type="text"
                   class="form-control amount"
                   readonly>
        </td>

        <td>
            <button type="button"
                    class="btn btn-danger btn-sm remove_row">X</button>
        </td>
    </tr>`;

    document.querySelector('#item_table tbody')
        .insertAdjacentHTML('beforeend', html);

    row++;
});

// REMOVE ROW
document.addEventListener('click', function(e){
    if(e.target.classList.contains('remove_row')){
        e.target.closest('tr').remove();
    }
});

// AUTO CALCULATION (PCS × RATE)
document.addEventListener('input', function(e){

    if(e.target.classList.contains('qty') ||
       e.target.classList.contains('rate')){

        let tr = e.target.closest('tr');

        let qty  = parseFloat(tr.querySelector('.qty').value) || 0;
        let rate = parseFloat(tr.querySelector('.rate').value) || 0;

        let amount = qty * rate;
        tr.querySelector('.amount').value = amount.toFixed(2);
    }
});
</script>