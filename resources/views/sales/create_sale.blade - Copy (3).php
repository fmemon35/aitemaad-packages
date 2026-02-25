@include('admin_panel.include.header_include')
@include('admin_panel.include.sidebar_include')

<div class="content-wrapper" style="margin-left: 250px; padding:20px;">

    <section class="content mt-3">

        <div class="card p-4">
            <h3 class="mb-3">Create New Sale</h3>

            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            <form action="{{ route('sales.store') }}" method="POST">
                @csrf

                {{-- TOP SALE INFO --}}
                <div class="row">

                    <div class="col-md-3">
                        <label>Sale Type</label>
                        <select name="sale_type" id="sale_type" class="form-control" required>
                            <option value="">Select</option>
                            <option value="tax">Sales Tax Wali</option>
                            <option value="non-tax">Without Sales Tax</option>
                        </select>
                    </div>

                    <div class="col-md-3">
                        <label>Rate Type</label>
                        <select name="rate_type" id="rate_type" class="form-control" required>
                            <option value="">Select</option>
                            <option value="pc">By Piece</option>
                            <option value="gross">By Gross (1 Gross = 144 pcs)</option>
                        </select>
                    </div>

                    <div class="col-md-3">
                        <label>Date</label>
                        <input type="date" name="date" class="form-control" required>
                    </div>

                    <div class="col-md-3">
                        <label>Delivery Time</label>
                        <input type="time" name="delivery_time" class="form-control" required>
                    </div>

                </div>

                <br>

                {{-- CUSTOMER --}}
                <div class="row">

                    <div class="col-md-4">
                        <label>Select Customer</label>
                        <select name="customer_id" class="form-control" required>
                            <option value="">Select Customer</option>
                            @foreach($customers as $c)
                            <option value="{{ $c->id }}">{{ $c->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-4">
                        <label>Builty #</label>
                        <input type="text" name="builty_no" class="form-control">
                    </div>

                    <div class="col-md-4">
                        <label>Purchase Order #</label>
                        <input type="text" name="purchase_order" class="form-control">
                    </div>

                </div>

                <br>

                <div class="row">

                    <div class="col-md-4 d-none" id="company_box">
                        <label>Company Name (Non-Tax)</label>
                        <input type="text" name="company_name" class="form-control">
                    </div>

                    <div class="col-md-4">
                        <label>Bill Due Date</label>
                        <input type="date" name="bill_due_date" class="form-control">
                    </div>

                </div>

                <br>

                {{-- ITEMS TABLE --}}
                <table class="table table-bordered" id="item_table">
                    <thead>
                        <tr>
                            <th>Product</th>
                            <th>CTN</th>
                            <th>PCS/CTN</th>
                            <th>Total PCS</th>
                            <th>Total Gross</th>
                            <th>Rate</th>
                            <th>Amount</th>
                            <th>
                                <button type="button" class="btn btn-sm btn-success" id="add_row">+</button>
                            </th>
                        </tr>
                    </thead>
                    <tbody>

                        <tr>
                            <td>
                                <select class="form-control" name="items[0][product_id]" required>
                                    <option value="">Select</option>
                                    @foreach($products as $p)
                                    <option value="{{ $p->id }}">{{ $p->name }}</option>
                                    @endforeach
                                </select>
                            </td>

                            <td><input type="number" name="items[0][ctn]" class="form-control ctn" min="1" required></td>

                            <td><input type="number" name="items[0][pcs_per_ctn]" class="form-control pcs" min="1" required></td>

                            <td><input type="number" class="form-control total_pcs" name="items[0][total_pcs]" readonly></td>

                            <td><input type="text" class="form-control gross" name="items[0][gross]" readonly></td>

                            <td><input type="number" name="items[0][rate]" class="form-control rate" step="0.01" required></td>

                            <td><input type="text" class="form-control amount" name="items[0][amount]" readonly></td>

                            <td><button type="button" class="btn btn-danger btn-sm remove_row">X</button></td>
                        </tr>

                    </tbody>
                </table>

                <br>

                <div class="text-right">
                    <button class="btn btn-primary">Save Sale</button>
                </div>

            </form>
        </div>

    </section>
</div>

@include('admin_panel.include.footer_include')

<script>
let row = 1;

// ADD ROW
document.getElementById('add_row').addEventListener('click', function () {
    let table = document.querySelector('#item_table tbody');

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

        <td><input type="number" name="items[${row}][ctn]" class="form-control ctn" min="1" required></td>
        <td><input type="number" name="items[${row}][pcs_per_ctn]" class="form-control pcs" min="1" required></td>

        <td><input type="number" name="items[${row}][total_pcs]" class="form-control total_pcs" readonly></td>

        <td><input type="text" name="items[${row}][gross]" class="form-control gross" readonly></td>

        <td><input type="number" name="items[${row}][rate]" class="form-control rate" step="0.01" required></td>

        <td><input type="text" name="items[${row}][amount]" class="form-control amount" readonly></td>

        <td><button type="button" class="btn btn-danger btn-sm remove_row">X</button></td>
    </tr>`;
    table.insertAdjacentHTML('beforeend', html);
    row++;
});

// REMOVE ROW
document.addEventListener('click', function(e) {
    if (e.target.classList.contains('remove_row')) {
        e.target.closest('tr').remove();
    }
});

// AUTO CALCULATION (WITH RATE-TYPE LOGIC)
document.addEventListener('input', function(e) {

    if (e.target.classList.contains('ctn') ||
        e.target.classList.contains('pcs') ||
        e.target.classList.contains('rate')) {

        let tr = e.target.closest('tr');

        let ctn  = parseFloat(tr.querySelector('.ctn').value) || 0;
        let pcs  = parseFloat(tr.querySelector('.pcs').value) || 0;
        let rate = parseFloat(tr.querySelector('.rate').value) || 0;

        // 🔹 TOTAL PCS
        let total_pcs = ctn * pcs;
        tr.querySelector('.total_pcs').value = total_pcs;

        // 🔹 TOTAL GROSS (144 pcs = 1 Gross)
        let gross = total_pcs / 144;
        tr.querySelector('.gross').value = gross.toFixed(3);

        // 🔹 APPLY RATE TYPE LOGIC
        let rateType = document.getElementById('rate_type').value;

        let amount = 0;
        if (rateType === "pc") {
            amount = total_pcs * rate;        // PCS × Rate
        } else if (rateType === "gross") {
            amount = gross * rate;            // GROSS × Rate
        }

        tr.querySelector('.amount').value = amount.toFixed(2);
    }
});

// WHEN RATE TYPE CHANGES → RECALCULATE ALL ROWS
document.getElementById('rate_type').addEventListener('change', function () {
    document.querySelectorAll('#item_table tbody tr').forEach(function(tr) {

        let ctn  = parseFloat(tr.querySelector('.ctn').value) || 0;
        let pcs  = parseFloat(tr.querySelector('.pcs').value) || 0;
        let rate = parseFloat(tr.querySelector('.rate').value) || 0;

        let total_pcs = ctn * pcs;
        tr.querySelector('.total_pcs').value = total_pcs;

        let gross = total_pcs / 144;
        tr.querySelector('.gross').value = gross.toFixed(3);

        let rateType = document.getElementById('rate_type').value;

        let amount = (rateType === "pc") ? total_pcs * rate : gross * rate;
        tr.querySelector('.amount').value = amount.toFixed(2);
    });
});

// SALE TYPE SWITCH
document.getElementById('sale_type').addEventListener('change', function () {
    if (this.value === "non-tax") {
        document.getElementById('company_box').classList.remove('d-none');
    } else {
        document.getElementById('company_box').classList.add('d-none');
    }
});
</script>