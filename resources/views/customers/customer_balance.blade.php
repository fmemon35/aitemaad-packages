@include('admin_panel.include.header_include')

<body>
<div class="page-wrapper default-version">

    @include('admin_panel.include.sidebar_include')
    @include('admin_panel.include.navbar_include')

    <div class="body-wrapper">
        <div class="bodywrapper__inner">

            <div class="d-flex justify-content-between align-items-center mb-4">
                <h4 class="page-title mb-0">Customer Balance</h4>
            </div>

            {{-- Search --}}
            <div class="mb-3">
                <input type="text"
                       id="customerSearch"
                       class="form-control"
                       placeholder="Search Customer by Name...">
            </div>

            <div class="row g-4">

                {{-- LEFT: CUSTOMER LIST --}}
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-header bg-gradient-primary text-white fw-semibold">
                            <i class="fas fa-users me-2"></i> Customers List
                        </div>
                        <div class="card-body p-0 customer-list-scroll">
                            <div class="table-responsive">
                                <table class="table mb-0">
                                    <thead class="bg-light text-center text-dark fw-semibold">
                                        <tr>
                                            <th>Name</th>
                                            <th>Balance</th>
                                        </tr>
                                    </thead>
                                    <tbody id="customerList">
    @forelse($customers as $c)
        <tr class="clickable-row" data-id="{{ $c->id }}">
            <td>
                <a href="javascript:void(0);" class="customer-link">
                    {{ $c->name }}
                </a>
            </td>
            <td class="text-end {{ $c->closing_balance >= 0 ? 'text-success' : 'text-danger' }}">
                {{ number_format($c->closing_balance, 0) }}
            </td>
        </tr>
    @empty
        <tr>
            <td colspan="2" class="text-center">No customers found.</td>
        </tr>
    @endforelse
</tbody>

                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- RIGHT: LEDGER --}}
                <div class="col-md-8">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-header bg-gradient-secondary text-white fw-semibold"
                             id="customerDetailTitle">
                            <i class="fas fa-file-alt me-2"></i> Select a customer to view details
                        </div>
                        <div class="card-body" id="customerDetailContent">
                            <div class="alert alert-info">
                                Click a customer from the left panel to view their full ledger.
                            </div>
                        </div>
                    </div>
                </div>

            </div> {{-- row end --}}

        </div> {{-- inner --}}
    </div> {{-- body-wrapper --}}

</div> {{-- page-wrapper --}}

@include('admin_panel.include.footer_include')

{{-- Extra CSS --}}
<style>
    .clickable-row:hover {
        background-color: #f7faff;
        cursor: pointer;
        transition: 0.3s ease-in-out;
    }

    .customer-link {
        text-decoration: none;
        color: #007bff;
        font-weight: 500;
    }

    .customer-link:hover {
        text-decoration: underline;
    }

    .bg-gradient-primary {
        background: linear-gradient(45deg, #1e88e5, #42a5f5);
    }

    .bg-gradient-secondary {
        background: linear-gradient(45deg, #6c757d, #a0a5ab);
    }

    .customer-list-scroll {
        max-height: 500px;
        overflow-y: auto;
    }

    .table td,
    .table th {
        vertical-align: middle;
    }
</style>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    // 🔎 SEARCH LEFT SIDE CUSTOMERS
    document.getElementById("customerSearch").addEventListener("keyup", function () {
        let query = this.value.toLowerCase();
        let rows = document.querySelectorAll("#customerList tr");

        rows.forEach(function (row) {
            let nameCell = row.querySelector(".customer-link");
            if (!nameCell) return;

            let name = nameCell.textContent.toLowerCase();
            row.style.display = name.includes(query) ? "" : "none";
        });
    });

    // 🧾 LOAD LEDGER ON CUSTOMER CLICK
    $('.clickable-row').on('click', function () {
        let customerId   = $(this).data('id');
        let customerName = $(this).find('.customer-link').text();

        $('#customerDetailTitle').html(
            `<i class="fas fa-user me-2"></i> ${customerName} - Ledger`
        );
        $('#customerDetailContent').html(`<div class="text-center">Loading...</div>`);

        $.ajax({
            url: '{{ route("customer.ledger", ":id") }}'.replace(':id', customerId),
            method: 'GET',
            success: function (response) {

                if (!response || response.length === 0) {
                    $('#customerDetailContent').html(
                        `<div class="alert alert-warning">No records found for this customer.</div>`
                    );
                    return;
                }

                let rowsHtml = response.map(entry => {
                    let amount = entry.amount ? Number(entry.amount).toLocaleString() : '-';

                    let actionButtons = '';

                    if (entry.row_type === 'sale') {
                        // 🔧 ACTIONS FOR SALE ROWS
                        let editBtn = `
                            <button class="btn btn-sm btn-outline-primary edit-sale-btn" 
                                    data-id="${entry.id}">
                                Edit
                            </button>`;

                        let printBtn = entry.print_url ? `
                            <a href="${entry.print_url}" target="_blank"
                               class="btn btn-sm btn-outline-info">
                                Print Panel
                            </a>` : '';

                        let deleteBtn = `
                            <button class="btn btn-sm btn-danger delete-sale-btn"
                                    data-delete-url="${entry.delete_url}">
                                Delete
                            </button>`;

                        actionButtons = editBtn + ' ' + printBtn + ' ' + deleteBtn;
                  } else if (entry.row_type === 'payment') {

                         let deletePaymentBtn = `
                             <button class="btn btn-sm btn-danger delete-payment-btn"
                             data-delete-url="${entry.delete_url}">
                              Delete
                            </button>`;

                             actionButtons = deletePaymentBtn;
                    }

                    return `
                        <tr>
                            <td>${entry.date}</td>
                            <td>${entry.type}</td>
                            <td>Rs. ${amount}</td>
                            <td>${entry.remarks ?? '-'}</td>
                            <td>${actionButtons}</td>
                        </tr>
                    `;
                }).join('');

                $('#customerDetailContent').html(`
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped mb-0">
                            <thead class="bg-white text-center fw-semibold text-dark">
                                <tr>
                                    <th>Date</th>
                                    <th>Type</th>
                                    <th>Amount</th>
                                    <th>Refrence</th>
                                    <th style="width:200px;">Action</th>
                                </tr>
                            </thead>
                            <tbody class="text-center">
                                ${rowsHtml}
                            </tbody>
                        </table>
                    </div>
                `);
            },
            error: function () {
                $('#customerDetailContent').html(
                    `<div class="alert alert-danger">Failed to load ledger data.</div>`
                );
            }
        });
    });

    // ❌ DELETE SALE (ALL TABLES)
   $(document).on('click', '.delete-sale-btn', function () {
    let deleteUrl = $(this).data('delete-url');

    Swal.fire({
        title: 'Are you sure?',
        text: 'This will permanently delete sale and all related records!',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Yes, delete it!',
        cancelButtonText: 'Cancel'
    }).then((result) => {
        if (!result.isConfirmed) return;

        $.ajax({
            url: deleteUrl,
            type: 'DELETE',
            data: {
                _token: '{{ csrf_token() }}'
            },
            success: function (res) {
                Swal.fire({
                    icon: 'success',
                    title: 'Deleted',
                    text: res.message || 'Sale deleted',
                    timer: 1600,
                    showConfirmButton: false
                });
                setTimeout(function () { location.reload(); }, 900);
            },
            error: function (xhr) {
                let msg = 'Delete failed.';
                try { msg = xhr.responseJSON.message || msg; } catch(e) {}
                Swal.fire('Error', msg, 'error');
            }
        });
    });
});

    document.addEventListener('click', function (e) {
    if (e.target.classList.contains('edit-sale-btn')) {
        let id = e.target.dataset.id;

        let url = window.routes.saleEdit.replace(':id', id);
        window.location.href = url;
    }
});

// ❌ DELETE PAYMENT
$(document).on('click', '.delete-payment-btn', function () {

    let deleteUrl = $(this).data('delete-url');

    Swal.fire({
        title: 'Delete Payment?',
        text: 'This will remove the payment and adjust customer balance.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Yes, delete',
        cancelButtonText: 'Cancel'
    }).then((result) => {

        if (!result.isConfirmed) return;

        $.ajax({
            url: deleteUrl,
            type: 'DELETE',
            data: {
                _token: '{{ csrf_token() }}'
            },
            success: function (res) {
                Swal.fire({
                    icon: 'success',
                    title: 'Deleted',
                    text: res.message || 'Payment deleted successfully',
                    timer: 1500,
                    showConfirmButton: false
                });
                setTimeout(() => location.reload(), 800);
            },
            error: function (xhr) {
                let msg = 'Delete failed';
                try { msg = xhr.responseJSON.message || msg; } catch(e){}
                Swal.fire('Error', msg, 'error');
            }
        });
    });
});
</script>
<script>
    window.routes = {
        saleEdit: "{{ route('sales.edit', ':id') }}"
    };
</script>
