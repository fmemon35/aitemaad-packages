@include('admin_panel.include.header_include')
@include('admin_panel.include.sidebar_include')

<div class="content-wrapper" style="margin-left:250px; padding:20px;">

    <section class="content mt-3">

        <div class="card p-4">
            <h3 class="mb-3">Create New Sale</h3>

            {{-- SUCCESS MESSAGE --}}
            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            {{-- SALE FORM START --}}
            <form action="{{ route('sales.store') }}" method="POST">
                @csrf

                {{-- TOP ROW --}}
                <div class="row">

                    {{-- SALE TYPE --}}
                    <div class="col-md-4">
                        <label>Sale Type</label>
                        <select name="sale_type" id="sale_type" class="form-control" required>
                            <option value="">Select</option>
                            <option value="tax">Sales Tax Wali</option>
                            <option value="non-tax">Without Sales Tax</option>
                        </select>
                    </div>

                    {{-- RATE TYPE --}}
                    <div class="col-md-4">
                        <label>Rate Type</label>
                        <select name="rate_type" id="rate_type" class="form-control" required>
                            <option value="">Select</option>
                            <option value="pc">By Piece</option>
                            <option value="gross">By Gross (1 Gross = 144 Pcs)</option>
                        </select>
                    </div>

                    {{-- DATE --}}
                    <div class="col-md-4">
                        <label>Date</label>
                        <input type="date" name="date" class="form-control" required>
                    </div>

                </div>

                <br>

                {{-- CUSTOMER / COMPANY --}}
                <div class="row">

                    {{-- CUSTOMER (TAX) --}}
                    <div class="col-md-4" id="customer_box">
                        <label>Select Customer</label>
                        <select name="customer_id" class="form-control">
                            <option value="">Select Customer</option>
                            @foreach($customers as $c)
                                <option value="{{ $c->id }}">{{ $c->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    {{-- COMPANY (NON TAX) --}}
                    <div class="col-md-4 d-none" id="company_box">
                        <label>Company Name</label>
                        <input type="text" name="company_name" class="form-control" placeholder="Enter Company Name">
                    </div>

                </div>

                <br>

                {{-- ITEMS TABLE --}}
                <table class="table table-bordered" id="item_table">
                    <thead>
                        <tr>
                            <th style="width: 30%">Product</th>
                            <th style="width: 15%">Quantity (pcs)</th>
                            <th style="width: 15%">Rate</th>
                            <th style="width: 15%">Amount</th>
                            <th style="width: 10%">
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

                            <td><input type="number" name="items[0][quantity]" min="1" class="form-control qty"></td>

                            <td><input type="number" name="items[0][rate]" step="0.01" class="form-control rate"></td>

                            <td><input type="text" class="form-control amount" readonly></td>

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
console.log("SALE PAGE SCRIPT LOADED SUCCESSFULLY");

let row = 1;

// ADD ROW
document.getElementById("add_row").addEventListener("click", function() {

    let table = document.querySelector("#item_table tbody");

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

        <td><input type="number" name="items[${row}][quantity]" class="form-control qty"></td>

        <td><input type="number" name="items[${row}][rate]" class="form-control rate"></td>

        <td><input type="text" class="form-control amount" readonly></td>

        <td><button type="button" class="btn btn-danger btn-sm remove_row">X</button></td>
    </tr>
    `;

    table.insertAdjacentHTML("beforeend", html);
    row++;
});

// REMOVE ROW
document.addEventListener("click", function(e) {
    if (e.target.classList.contains("remove_row")) {
        e.target.closest("tr").remove();
    }
});

// AUTO AMOUNT CALCULATION
document.addEventListener("input", function(e) {

    if (e.target.classList.contains("qty") || e.target.classList.contains("rate")) {

        let tr = e.target.closest("tr");

        let qty = parseFloat(tr.querySelector(".qty").value) || 0;
        let rate = parseFloat(tr.querySelector(".rate").value) || 0;

        let rateType = document.getElementById("rate_type").value;
        let amount = 0;

        if (rateType === "pc") {
            amount = qty * rate;
        }
        else if (rateType === "gross") {
            amount = (qty / 144) * rate;
        }

        tr.querySelector(".amount").value = amount.toFixed(2);
    }
});

// SWITCH TAX / NON TAX
document.getElementById("sale_type").addEventListener("change", function() {

    if (this.value === "tax") {
        document.getElementById("customer_box").classList.remove("d-none");
        document.getElementById("company_box").classList.add("d-none");
    }
    else {
        document.getElementById("customer_box").classList.add("d-none");
        document.getElementById("company_box").classList.remove("d-none");
    }

});
</script>

