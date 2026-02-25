<div class="container-fluid">

{{-- HEADER --}}
<div class="row mb-3">
    <div class="col-md-6">
        <strong>Purchase No:</strong> {{ $purchase->purchase_no }} <br>
        <strong>Date:</strong> {{ $purchase->purchase_date->format('d-m-Y') }}
    </div>
    <div class="col-md-6 text-end">
        <strong>Vendor:</strong> {{ $purchase->vendor->name }} <br>
        <strong>Remarks:</strong> {{ $purchase->remarks ?? '-' }}
    </div>
</div>

{{-- ITEMS --}}
<div class="table-responsive">
<table class="table table-bordered align-middle text-center">
<thead class="table-secondary">
<tr>
    <th>#</th>
    <th class="text-start">Product</th>
    <th>Qty</th>
    <th>Rate</th>
    <th>Amount</th>
</tr>
</thead>

<tbody>
@foreach($purchase->items as $i => $item)
<tr>
    <td>{{ $i + 1 }}</td>
    <td class="text-start">{{ $item->product->name }}</td>
    <td>{{ number_format($item->quantity,2) }}</td>
    <td>{{ number_format($item->rate,2) }}</td>
    <td>{{ number_format($item->amount,2) }}</td>
</tr>
@endforeach
</tbody>

<tfoot class="table-light fw-bold">
<tr>
    <td colspan="4" class="text-end">Subtotal</td>
    <td>{{ number_format($purchase->subtotal,2) }}</td>
</tr>

@if($purchase->tax_amount > 0)
<tr>
    <td colspan="4" class="text-end">Tax</td>
    <td>{{ number_format($purchase->tax_amount,2) }}</td>
</tr>
@endif

<tr>
    <td colspan="4" class="text-end">Grand Total</td>
    <td>{{ number_format($purchase->grand_total,2) }}</td>
</tr>
</tfoot>
</table>
</div>

</div>