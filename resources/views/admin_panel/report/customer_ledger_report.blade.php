@include('admin_panel.include.header_include')
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0/dist/css/select2.min.css" rel="stylesheet">
<style>
    /* ================= PRINT FIX ================= 
    @media print {
        .sidebar,
        .navbar-wrapper,
        .btn,
        .card,
        form {
            display: none !important;
        }

        body {
            background: #fff !important;
        }

        .ledger-container {
            margin: 0 !important;
            max-width: 100% !important;
            box-shadow: none !important;
            border: none !important;
        }
    }*/

    /* ================= LEDGER UI ================= */
    .ledger-container {
        border: 1px solid #d0d7de;
        padding: 15px;
        max-width: 1000px;
        margin: 20px auto;
        background: #fff;
        border-radius: 6px;
    }

    .ledger-header {
        text-align: center;
        font-size: 20px;
        font-weight: bold;
        padding: 10px;
        border-bottom: 2px solid #0d6efd;
        color: #0d6efd;
    }

    .ledger-info {
        display: flex;
        justify-content: space-between;
        padding: 10px 0;
        font-weight: 600;
        border-bottom: 1px solid #dee2e6;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 10px;
        font-size: 13px;
    }

    thead th {
        background: #0d6efd;
        color: #fff;
        text-align: center;
        padding: 8px;
        border: 1px solid #dee2e6;
    }

    tbody td {
        padding: 7px;
        border: 1px solid #dee2e6;
        text-align: center;
    }

    tfoot td {
        background: #f8f9fa;
        font-weight: bold;
        border: 1px solid #dee2e6;
        padding: 8px;
        text-align: center;
    }

    .opening-row td {
        background: #fff3cd;
        font-weight: bold;
    }

    .balance-positive {
        color: #198754;
        font-weight: bold;
    }

    .balance-negative {
        color: #dc3545;
        font-weight: bold;
    }
    @media print {

    body {
        background: #fff !important;
    }

    /* Sidebar & Navbar hide */
    .sidebar,
    .navbar,
    .page-title,
    .card,
    form,
    button {
        display: none !important;
    }

    /* Sirf ledger show */
    #ledgerResult {
        display: block !important;
    }

    .ledger-container {
        border: none !important;
        max-width: 100% !important;
        margin: 0 !important;
        padding: 0 !important;
    }

    table {
        font-size: 11px;
        width: 100% !important;
    }

    thead th {
        background: #000 !important;
        color: #fff !important;
        -webkit-print-color-adjust: exact;
    }

    .opening-row td {
        background: #eee !important;
        -webkit-print-color-adjust: exact;
    }
}
</style>

<body>
<div class="page-wrapper default-version">

@include('admin_panel.include.sidebar_include')
@include('admin_panel.include.navbar_include')

<div class="body-wrapper">
<div class="bodywrapper__inner">

<h6 class="page-title mb-3">Customer Ledger</h6>

{{-- FILTER FORM --}}
<div class="card p-4 mb-4">
    <div class="row g-3">
        <div class="col-md-4">
            <label class="fw-bold">Select Customer</label>
           <select id="Customer" class="form-control select2">
    <option value="">Type customer name...</option>
    @foreach($Customers as $Customer)
        <option value="{{ $Customer->id }}">{{ $Customer->name }}</option>
    @endforeach
</select>
        </div>

        <div class="col-md-4">
            <label class="fw-bold">Start Date</label>
            <input type="date" id="start_date" class="form-control">
        </div>

        <div class="col-md-4">
            <label class="fw-bold">End Date</label>
            <input type="date" id="end_date" class="form-control">
        </div>
    </div>

    <div class="text-center mt-3">
        <button type="button" id="searchLedger" class="btn btn-primary">Search</button>
    </div>
</div>

{{-- ACTION BUTTONS --}}
<div class="text-end mb-2" id="actionBtns" style="display:none;">
    <button onclick="window.print()" class="btn btn-secondary btn-sm">
    Print
</button>
</div>

{{-- LEDGER RESULT --}}
<div id="ledgerResult" style="display:none;">
    <div class="ledger-container">

        <div class="ledger-header">CUSTOMER LEDGER</div>

        <div class="ledger-info">
            <span>Customer: <strong id="CustomerName"></strong></span>
            <span>From <span id="startDate"></span> To <span id="endDate"></span></span>
        </div>

        <table>
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Description</th>
                    <th>BILL No</th>
                    <th>Debit</th>
                    <th>Credit</th>
                    <th>Balance</th>
                </tr>
                <tr class="opening-row">
                    <td colspan="5" class="text-end">Opening Balance</td>
                    <td id="openingBalance">Rs. 0</td>
                </tr>
            </thead>

            <tbody id="ledgerData"></tbody>

            <tfoot>
                <tr>
                    <td colspan="3">TOTAL</td>
                    <td id="totalDebit">0</td>
                    <td id="totalCredit">0</td>
                    <td id="closingBalance">0</td>
                </tr>
            </tfoot>
        </table>

    </div>
</div>

</div>
</div>
</div>

@include('admin_panel.include.footer_include')
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0/dist/js/select2.min.js"></script>
<script>
function formatDate(d){
    let date = new Date(d);
    return date.toLocaleDateString('en-GB');
}

$('#searchLedger').click(function () {

    let cid = $('#Customer').val();
    if(!cid){
        alert('Select customer');
        return;
    }

    $.get("{{ route('fetch.customer.ledger') }}", {
        Customer_id: cid,
        start_date: $('#start_date').val(),
        end_date: $('#end_date').val()
    }, function(res){

        $('#ledgerResult').show();
        $('#actionBtns').show();

        $('#CustomerName').text($('#Customer option:selected').text());
        $('#startDate').text(formatDate(res.startDate));
        $('#endDate').text(formatDate(res.endDate));

        let balance = parseFloat(res.opening_balance) || 0;
        let totalDebit = 0;
        let totalCredit = 0;
        let html = '';

        $('#openingBalance').text('Rs. ' + Math.round(balance));

        res.ledger_data.forEach(row => {

            let debit  = parseFloat(row.debit) || 0;
            let credit = parseFloat(row.credit) || 0;

            if(debit){
                balance += debit;
                totalDebit += debit;
            }

            if(credit){
                balance -= credit;
                totalCredit += credit;
            }

            html += `
                <tr>
                    <td>${formatDate(row.date)}</td>
                    <td>${debit ? 'Sale' : 'Payment'}</td>
                    <td>${row.invoice_no ?? '-'}</td>
                    <td>${debit ? 'Rs. ' + Math.round(debit) : '-'}</td>
                    <td>${credit ? 'Rs. ' + Math.round(credit) : '-'}</td>
                    <td class="${balance < 0 ? 'balance-negative':'balance-positive'}">
                        Rs. ${Math.round(balance)}
                    </td>
                </tr>
            `;
        });

        $('#ledgerData').html(html);
        $('#totalDebit').text('Rs. ' + Math.round(totalDebit));
        $('#totalCredit').text('Rs. ' + Math.round(totalCredit));
        $('#closingBalance').text('Rs. ' + Math.round(balance));
    });
});
</script>
<script>
$(document).ready(function(){
    $('.select2').select2({
        width: '100%',
        placeholder: 'Type customer name...',
        allowClear: true
    });
});
</script>