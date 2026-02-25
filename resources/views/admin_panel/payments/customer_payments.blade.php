@include('admin_panel.include.header_include')

<body>
    <div class="page-wrapper default-version">
        @include('admin_panel.include.sidebar_include')
        @include('admin_panel.include.navbar_include')

        <div class="body-wrapper">
            <div class="bodywrapper__inner">

                <div class="d-flex mb-4 flex-wrap gap-3 justify-content-between align-items-center">
                    <h6 class="page-title">Customer Payments</h6>
                </div>

                @if (session()->has('success'))
                <div class="alert alert-success">
                    <strong>Success!</strong> {{ session('success') }}.
                </div>
                @endif

                <div class="container bg-white p-4 shadow rounded">
                    <h4 class="text-center mb-4">Customer Payment Form</h4>

                    <form action="{{ route('customer.payment.store') }}" method="POST">
                        @csrf

                        {{-- CUSTOMER + PAYMENT --}}
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label text-dark">Select Customer</label>
                                <select id="customer" name="customer_id" class="form-select select2-basic" required>
                                    <option selected disabled>Select Customer</option>
                                    @foreach($customers as $c)
                                        <option value="{{ $c->id }}">{{ $c->name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label text-dark">Amount</label>
                                <input type="number" name="amount" id="amount" class="form-control" required>
                            </div>
                        </div>

                        {{-- DATE + BANK --}}
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label text-dark">Date</label>
                                <input type="date" name="date" class="form-control" value="{{ date('Y-m-d') }}">
                            </div>

                            <div class="col-md-6">
                                <label class="form-label text-dark">Bank / Reference</label>
                                <input type="text" name="bank" class="form-control">
                            </div>
                        </div>

                        {{-- DETAIL --}}
                        <div class="mb-3">
                            <label class="form-label text-dark">BILL NUMBER</label>
                            <input type="text" name="detail" class="form-control">
                        </div>

                        {{-- BALANCE --}}
                        <div class="text-end fw-bold text-secondary mb-3">
                            Customer Balance: <span id="customer_balance" class="text-dark">PKR 0</span>
                        </div>

                 <h6 class="mt-4 mb-2">Last 10 Sales</h6>

<div class="table-responsive sales-scroll-wrapper">
    <table class="table table-bordered table-hover" id="lastSalesTable">
        <thead class="sales-table-head text-center">
            <tr>
                <th style="width:60px;">Select</th>
                <th style="width:120px;">Date</th>
                <th style="width:120px;">BILL #</th>
                <th style="width:140px;">Amount</th>
            </tr>
        </thead>
        <tbody></tbody>
    </table>
</div>
<br>                        

                        <div class="d-flex justify-content-center gap-3">
                            <button type="submit" class="btn btn-success">Save Payment</button>
                        </div>

                    </form>
                </div>

            </div>
        </div>
    </div>

    @include('admin_panel.include.footer_include')

<script>
const routeTemplate = "{{ route('get.customer.balance', ['id' => 'CID']) }}";

function fetchCustomer(customerId) {
    let url = routeTemplate.replace('CID', customerId);

    fetch(url)
        .then(res => res.json())
        .then(data => {

            // Balance Load
            document.getElementById('customer_balance').innerText = "PKR " + data.balance;

            // Last 5 sales table
            let tbody = document.querySelector('#sales_table tbody');
            tbody.innerHTML = "";

            if (data.sales && data.sales.length > 0) {
                data.sales.forEach(row => {
                    tbody.innerHTML += `
                        <tr>
                            <td>${row.date}</td>
                            <td>${row.total_amount}</td>
                        </tr>
                    `;
                });
            } else {
                tbody.innerHTML = '<tr><td colspan="2">No Sales Found</td></tr>';
            }
        })
        .catch(err => console.error("Error:", err));
}

$(document).ready(function() {
    $('#customer').select2();
    $('#customer').on('change', function() {
        fetchCustomer($(this).val());
    });
});
document.querySelector('[name="customer_id"]').addEventListener('change', function () {

    let customerId = this.value;
    if (!customerId) return;

    fetch(`/customer-balance-ajax/${customerId}`)
        .then(res => res.json())
        .then(data => {
            document.getElementById('customer_balance').value =
                Number(data.balance).toLocaleString();
        });
});

</script>
<script>
let selectedAmount = 0;
let selectedRefs = [];

// LOAD LAST SALES WHEN CUSTOMER CHANGES
$('select[name="customer_id"]').on('change', function () {

    let customerId = $(this).val();
    if (!customerId) return;

    $('#lastSalesTable tbody').html('<tr><td colspan="4">Loading...</td></tr>');

    $.get("{{ route('customer.last.sales', ':id') }}".replace(':id', customerId),
        function (sales) {

        let rows = '';

        sales.forEach(sale => {
            rows += `
                <tr>
                    <td class="text-center">
                        <input type="checkbox"
                               class="sale-check"
                               data-amount="${sale.amount}"
                               data-ref="${sale.reference}">
                    </td>
                    <td>${sale.date}</td>
                    <td>${sale.reference}</td>
                    <td class="text-end">${sale.amount.toLocaleString()}</td>
                </tr>
            `;
        });

        $('#lastSalesTable tbody').html(rows);
    });
});

// CHECKBOX LOGIC
$(document).on('change', '.sale-check', function () {

    let amount = parseFloat($(this).data('amount'));
    let ref    = $(this).data('ref');

    if (this.checked) {
        selectedAmount += amount;
        if (ref && !selectedRefs.includes(ref)) {
            selectedRefs.push(ref);
        }
    } else {
        selectedAmount -= amount;
        selectedRefs = selectedRefs.filter(r => r !== ref);
    }

    // SET VALUES
    $('input[name="amount"]').val(selectedAmount.toFixed(2));
    $('input[name="detail"]').val(selectedRefs.join(', '));
});
</script>

</body>