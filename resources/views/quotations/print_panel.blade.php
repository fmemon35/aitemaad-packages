@include('admin_panel.include.header_include')
@include('admin_panel.include.sidebar_include')

<style>
.print-wrapper{
    margin-left:250px;
    padding:40px;
    background:#f4f6f9;
    min-height:100vh;
}
.print-card{
    background:#fff;
    border-radius:16px;
    padding:40px;
    text-align:center;
    box-shadow:0 15px 40px rgba(0,0,0,.15);
}
.print-card h2{
    font-size:32px;
    font-weight:800;
    color:#047857;
}
.print-card p{
    color:#6b7280;
    margin-bottom:30px;
}
.btn-group{
    display:flex;
    justify-content:center;
    gap:18px;
    flex-wrap:wrap;
}
.print-btn{
    min-width:260px;
    padding:14px;
    font-size:15px;
    border-radius:12px;
}
</style>

<div class="print-wrapper">
<div class="print-card">

    <h2>Quotation Panel</h2>
    <p>
        Quotation <strong>{{ $quotation->quotation_number }}</strong><br>
        Customer: {{ $quotation->customer->name }}
    </p>

    <div class="btn-group">

        {{-- PRINT --}}
        <a href="{{ route('quotations.print', $quotation->id) }}"
           target="_blank"
           class="btn btn-success print-btn">
            🖨️ Print Quotation
        </a>

        {{-- CONVERT TO SALE --}}
       @if($quotation->is_converted)
     <button class="btn btn-secondary" disabled>
        ✔ Already Converted to Sale
        </button>
        @else
        <a href="{{ route('sales.create', ['quotation_id' => $quotation->id]) }}"
   class="btn btn-success">
    ♻️ Convert to Sale
</a>
        @endif

        {{-- NEW QUOTATION --}}
        <a href="{{ route('quotations.create') }}"
           class="btn btn-dark print-btn">
            ➕ New Quotation
        </a>

    </div>

</div>
</div>

@include('admin_panel.include.footer_include')