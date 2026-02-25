@include('admin_panel.include.header_include')

@section('content')

<div class="content-wrapper" style="margin-left:250px; padding:35px;">

    <div class="card p-4">

        <h3 class="mb-4">Edit Customer</h3>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <form action="{{ route('customers.update', $customer->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label">Name</label>
                <input type="text" name="name" value="{{ $customer->name }}" class="form-control">
            </div>

            <div class="mb-3">
                <label class="form-label">City</label>
                <input type="text" name="city" value="{{ $customer->city }}" class="form-control">
            </div>

            <div class="mb-3">
                <label class="form-label">Area</label>
                <input type="text" name="area" value="{{ $customer->area }}" class="form-control">
            </div>

            <div class="mb-3">
                <label class="form-label">Phone</label>
                <input type="text" name="phone" value="{{ $customer->phone }}" class="form-control">
            </div>

            <div class="mb-3">
                <label class="form-label">Opening Balance</label>
                <input type="number" name="opening_balance" value="{{ $customer->opening_balance }}" class="form-control">
            </div>

            <button class="btn btn-primary">Update Customer</button>
            <a href="{{ url('/customers') }}" class="btn btn-secondary">Back</a>

        </form>

    </div>

</div>

@endsection