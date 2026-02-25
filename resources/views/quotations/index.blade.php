@include('admin_panel.include.header_include')


<body>
<div class="page-wrapper default-version">

@include('admin_panel.include.sidebar_include')
@include('admin_panel.include.navbar_include')

<div class="body-wrapper">
<div class="bodywrapper__inner">

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="page-title mb-0">Quotations</h4>
    <a href="{{ route('quotations.create') }}" class="btn btn-success">
        <i class="fas fa-plus"></i> New Quotation
    </a>
</div>

<div class="card shadow-sm border-0">
<div class="card-body table-responsive">

<table class="table table-bordered table-striped align-middle">
<thead class="bg-success text-white text-center">
<tr>
    <th>#</th>
    <th>Quotation No</th>
    <th>Date</th>
    <th>Customer</th>
    <th>Type</th>
    <th>Total Amount</th>
    <th>Status</th>
    <th style="width:260px;" >Actions</th>
</tr>
</thead>

<tbody class="text-center">
@forelse($quotations as $index => $q)
<tr>
    <td>{{ $index + 1 }}</td>

    <td class="fw-bold">{{ $q->quotation_number }}</td>

    <td>{{ \Carbon\Carbon::parse($q->quotation_date)->format('d-m-Y') }}</td>

    <td>{{ $q->customer->name ?? '-' }}</td>

    <td>
        <span class="badge {{ $q->sale_type === 'tax' ? 'bg-primary' : 'bg-secondary' }}">
            {{ strtoupper($q->sale_type) }}
        </span>
    </td>

    <td class="fw-semibold">
        Rs. {{ number_format($q->grand_total ?? $q->subtotal, 0) }}
    </td>

    <td>
        @if($q->is_converted)
            <span class="badge bg-success">Converted</span>
        @else
            <span class="badge bg-warning text-dark">Pending</span>
        @endif
    </td>

    <td>
        {{-- PRINT --}}
        <a href="{{ route('quotations.print.panel', $q->id) }}"
           class="btn btn-sm btn-outline-info"
           target="_blank">
            Print
        </a>
        {{-- EDIT --}}
        @if(!$q->is_converted)
        <a href="{{ route('quotations.edit',$q->id) }}"
        class="btn btn-sm btn-primary">
            Edit
            </a>
            @endif

        {{-- CONVERT --}}
        @if(!$q->is_converted)
            <a href="{{ route('sales.create', ['quotation_id' => $q->id]) }}"
               class="btn btn-sm btn-outline-success">
                Convert
            </a>
        @else
            <button class="btn btn-sm btn-outline-secondary" disabled>
                Converted
            </button>
        @endif

     

        {{-- DELETE --}}
        <button class="btn btn-sm btn-danger delete-quotation"
                data-url="{{ route('quotations.delete', $q->id) }}">
            Delete
        </button>
    </td>
</tr>
@empty
<tr>
    <td colspan="8">No quotations found.</td>
</tr>
@endforelse
</tbody>
</table>

</div>
</div>

</div>
</div>

</div>

@include('admin_panel.include.footer_include')

{{-- DELETE SCRIPT --}}
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
$(document).on('click','.delete-quotation',function(){

    let url = $(this).data('url');

    Swal.fire({
        title: 'Delete Quotation?',
        text: 'This action cannot be undone!',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        confirmButtonText: 'Yes, Delete'
    }).then((result)=>{
        if(!result.isConfirmed) return;

        $.ajax({
            url: url,
            type: 'DELETE',
            data: { _token: '{{ csrf_token() }}' },
            success: function(res){
                Swal.fire('Deleted', res.message, 'success');
                setTimeout(()=>location.reload(),800);
            },
            error: function(){
                Swal.fire('Error','Delete failed','error');
            }
        });
    });
});
</script>