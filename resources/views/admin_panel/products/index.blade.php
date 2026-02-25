@include('admin_panel.include.header_include')

<body>
<div class="page-wrapper default-version">

    @include('admin_panel.include.sidebar_include')
    @include('admin_panel.include.navbar_include')

    <div class="body-wrapper">
        <div class="bodywrapper__inner">

            <div class="d-flex mb-30 flex-wrap gap-3 justify-content-between align-items-center">
                <h6 class="page-title">Products</h6>

                <button type="button" class="btn btn-sm btn-outline--primary" data-bs-toggle="modal" data-bs-target="#addModal">
                    <i class="las la-plus"></i> Add New
                </button>
            </div>

            @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            <div class="card b-radius--10">
                <div class="card-body p-0">
                    <div class="table-responsive--sm table-responsive">

                        <table class="table table--light display">
                            <thead>
                                <tr>
                                    <th>S.N</th>
                                    <th>Name</th>
                                    <th>Category</th>
                                    <th>Unit</th>
                                    <th>Rate</th>
                                    <th>Action</th>
                                </tr>
                            </thead>

                            <tbody>
                                @foreach ($products as $p)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $p->name }}</td>
                                    <td>{{ $p->category }}</td>
                                    <td>{{ $p->unit }}</td>
                                    <td>{{ $p->rate }}</td>
                                    <td>
                                        <button class="btn btn-sm btn-outline-primary editBtn"
                                            data-id="{{ $p->id }}"
                                            data-name="{{ $p->name }}"
                                            data-category="{{ $p->category }}"
                                            data-unit="{{ $p->unit }}"
                                            data-default_rate="{{ $p->default_rate }}"
                                            data-rate="{{ $p->rate }}"
                                            data-bs-toggle="modal"
                                            data-bs-target="#editModal">
                                            Edit
                                        </button>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>

                    </div>
                </div>
            </div>

        </div>
    </div>

</div>

@include('admin_panel.include.footer_include')

{{-- ADD PRODUCT --}}
<div class="modal fade" id="addModal">
    <div class="modal-dialog">
        <form id="productForm"
                action="{{ route('products.store') }}"
                method="POST"
                enctype="multipart/form-data">
            @csrf
            <div class="modal-content">
                <div class="modal-header"><h5>Add Products</h5></div>

                <div class="modal-body">
                    <input class="form-control mb-2" name="name" placeholder="Name" required>
                    <input class="form-control mb-2" name="category" placeholder="Category">
                    <input class="form-control mb-2" name="unit" placeholder="Unit">
                    <input class="form-control mb-2" name="default_rate" placeholder="Default Rate">
                    <input class="form-control mb-2" name="rate" placeholder="Rate">
                </div>

                <div class="modal-footer">
                    <button type="submit" id="submitBtn"
                        class="btn btn--primary w-100 h-45">
                            Submit
                            </button>
                </div>
            </div>
        </form>
    </div>
</div>

{{-- EDIT PRODUCT --}}
<div class="modal fade" id="editModal">
    <div class="modal-dialog">
        <form method="POST" action="{{ route('products.update') }}">
            @csrf
            <div class="modal-content">
                <div class="modal-header"><h5>Edit Product</h5></div>

                <div class="modal-body">

                    <input type="hidden" id="edit_id" name="product_id">

                    <input class="form-control mb-2" id="edit_name" name="name">
                    <input class="form-control mb-2" id="edit_category" name="category">
                    <input class="form-control mb-2" id="edit_unit" name="unit">
                    <input class="form-control mb-2" id="edit_default_rate" name="default_rate">
                    <input class="form-control mb-2" id="edit_rate" name="rate">

                </div>

                <div class="modal-footer">
                    <button class="btn btn-primary w-100">Update</button>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
$('.editBtn').click(function() {
    $('#edit_id').val($(this).data('id'));
    $('#edit_name').val($(this).data('name'));
    $('#edit_category').val($(this).data('category'));
    $('#edit_unit').val($(this).data('unit'));
    $('#edit_default_rate').val($(this).data('default_rate'));
    $('#edit_rate').val($(this).data('rate'));
});
</script>
<script>
document.getElementById('productForm').addEventListener('submit', function () {

    let btn = document.getElementById('submitBtn');

    // Disable button
    btn.disabled = true;

    // Change text
    btn.innerText = 'Saving...';

});
</script>