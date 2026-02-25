@include('admin_panel.include.header_include')
@include('admin_panel.include.sidebar_include')

<style>
.print-panel-wrapper {
    margin-left: 250px;
    padding: 35px;
    background: #f4f6f9;
    min-height: 100vh;
}

/* Card */
.print-card {
    background: #ffffff !important;
    border-radius: 16px;
    box-shadow: 0 15px 40px rgba(0,0,0,.15);
    border: none;
    padding: 35px;
}

/* Text visibility force */
.print-card h2,
.print-card h4,
.print-card h5,
.print-card p {
    color: #1f2937 !important;
}

/* Headings */
.panel-heading {
    font-size: 30px;
    font-weight: 800;
}

.print-title {
    font-size: 20px;
    font-weight: 700;
    margin-top: 10px;
}

.print-subtitle {
    font-size: 14px;
    color: #6b7280 !important;
}

/* Success icon */
.success-icon {
    font-size: 64px;
    color: #16a34a;
}

/* Buttons */
.print-btn-group {
    display: flex;
    justify-content: center;
    gap: 18px;
    flex-wrap: wrap;
    margin-top: 25px;
}

.print-btn {
    min-width: 260px;
    padding: 14px 20px;
    border-radius: 12px;
    font-size: 15px;
}

/* Back button */
.back-btn {
    margin-top: 35px;
}
</style>

<div class="print-panel-wrapper">

    <div class="print-card text-center">

        {{-- ====== HEADING ====== --}}
        <h2 class="panel-heading">Print Panel</h2>
        <p class="print-subtitle">
            Sale documents & invoices
        </p>

        {{-- ====== SUCCESS ====== --}}
        <div class="mt-4">
            <i class="las la-check-circle success-icon"></i>
            <h4 class="print-title">Sale Saved Successfully</h4>
            <p class="print-subtitle">
                Select a document below to print
            </p>
        </div>

        {{-- ====== BUTTONS ====== --}}
        <div class="print-btn-group">

            {{-- ================= TAX SALE ================= --}}
            @if($gp->type === 'tax')

                {{-- Gate Pass --}}
                <a target="_blank"
                   href="{{ route('print.document', ['type' => 'gp_tax', 'id' => $gp->id]) }}"
                   class="btn btn-primary print-btn">
                    <i class="las la-truck me-1"></i> Print Gate Pass
                </a>

                {{-- Company Invoice (Tax – merged) --}}
                @if($gp->companyInvoice)
                    <a target="_blank"
                       href="{{ route('print.document', ['type' => 'ci_tax', 'id' => $gp->companyInvoice->id]) }}"
                       class="btn btn-warning print-btn">
                        <i class="las la-file-invoice me-1"></i> Company Invoice (Tax)
                    </a>
                @endif

            {{-- ================= NON-TAX SALE ================= --}}
            @else

                {{-- Gate Pass --}}
                <a target="_blank"
                   href="{{ route('print.document', ['type' => 'gp_nontax', 'id' => $gp->id]) }}"
                   class="btn btn-primary print-btn">
                    <i class="las la-truck me-1"></i> Print Gate Pass
                </a>

                {{-- Company Invoice --}}
                @if($gp->companyInvoice)
                    <a target="_blank"
                       href="{{ route('print.document', ['type' => 'ci_nontax', 'id' => $gp->companyInvoice->id]) }}"
                       class="btn btn-success print-btn">
                        <i class="las la-file-invoice me-1"></i> Company Invoice
                    </a>
                @endif

            @endif

        </div>

        {{-- ====== BACK ====== --}}
        <div class="back-btn">
            <a href="{{ route('sales.create') }}" class="btn btn-dark px-4 py-2">
                <i class="las la-plus-circle"></i> Create New Sale
            </a>
        </div>

    </div>
</div>

@include('admin_panel.include.footer_include')