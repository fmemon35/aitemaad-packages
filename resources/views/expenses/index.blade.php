@include('admin_panel.include.header_include')

<style>
    .expense-card {
        border-radius: 10px;
        box-shadow: 0 8px 25px rgba(0,0,0,0.08);
        border: none;
    }

    .expense-header {
        background: linear-gradient(135deg, #0d6efd, #0a58ca);
        color: #fff;
        padding: 15px 20px;
        border-radius: 10px 10px 0 0;
        font-weight: 600;
    }

    .expense-label {
        font-weight: 600;
        font-size: 14px;
    }
</style>

<body>
<div class="page-wrapper default-version">

    @include('admin_panel.include.sidebar_include')
    @include('admin_panel.include.navbar_include')

    <div class="body-wrapper">
        <div class="bodywrapper__inner">

            {{-- PAGE TITLE --}}
            <h5 class="page-title mb-4">Add Expense</h5>

            {{-- ALERTS --}}
            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger">{{ session('error') }}</div>
            @endif

            {{-- EXPENSE CARD --}}
            <div class="card expense-card">

                <div class="expense-header">
                    Expense Entry
                </div>

                <div class="card-body">

                    <form method="POST" action="{{ route('expenses.store') }}">
                        @csrf

                        <div class="row g-3">

                            <div class="col-md-3">
                                <label class="expense-label">Expense Date</label>
                                <input type="date"
                                       name="expense_date"
                                       class="form-control"
                                       value="{{ $today }}"
                                       required>
                            </div>

                            <div class="col-md-4">
                                <label class="expense-label">Expense Title</label>
                                <input list="expenseTitles"
                                       name="title"
                                       class="form-control"
                                       placeholder="Select or type new title"
                                       required>

                                <datalist id="expenseTitles">
                                    @foreach($titles as $title)
                                        <option value="{{ $title }}">
                                    @endforeach
                                </datalist>
                            </div>

                            <div class="col-md-3">
                                <label class="expense-label">Category</label>
                                <input type="text"
                                       name="category"
                                       class="form-control"
                                       placeholder="Optional">
                            </div>

                            <div class="col-md-2">
                                <label class="expense-label">Amount</label>
                                <input type="number"
                                       name="amount"
                                       class="form-control"
                                       required>
                            </div>

                            <div class="col-md-12">
                                <label class="expense-label">Note</label>
                                <input type="text"
                                       name="note"
                                       class="form-control"
                                       placeholder="Optional">
                            </div>

                        </div>

                        {{-- BUTTON RIGHT --}}
                        <div class="row mt-4">
                            <div class="col-md-4">
                                <button class="btn btn-primary px-4">
                                    <i class="las la-save"></i> Save Expense
                                </button>
                            </div>
                        </div>

                    </form>

                </div>
            </div>

        </div>
    </div>
</div>

@include('admin_panel.include.footer_include')
</body>