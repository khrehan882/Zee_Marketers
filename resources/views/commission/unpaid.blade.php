@extends('layouts.admin')

@section('title', 'Onhold Order')

@section('content')

    <div class="container-fluid">

        <!-- Page Heading -->
        <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <h1 class="h3 mb-0 text-gray-800">Unpaid Commissions</h1>
            <div class="d-flex align-items-center">
                <span class="mr-3 text-gray-600">Total Unpaid:</span>
                <span class="card-counter">{{ $orders->total() }}</span>
            </div>
        </div>



        <!-- Filters Section -->
        <!-- Filters Section -->
<form method="GET" action="{{ route('unpaidcommission') }}">
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Filters</h6>
        </div>
        <div class="card-body">
            <div class="row">
                <!-- Order Number -->
                <div class="col-md-4 mb-3">
                    <div class="form-group">
                        <label class="font-weight-bold">Order Number</label>
                        <input type="text" class="form-control" name="order_number" placeholder="Enter Order Number" value="{{ request('order_number') }}">
                    </div>
                </div>

                <!-- Month -->
                <div class="col-md-4 mb-3">
                    <div class="form-group">
                        <label class="font-weight-bold">Month</label>
                        <select class="form-control" name="month">
                            <option value="">Select Month</option>
                            @foreach ([
                                'January','February','March','April','May','June',
                                'July','August','September','October','November','December'
                            ] as $month)
                                <option value="{{ $month }}" {{ request('month') == $month ? 'selected' : '' }}>{{ $month }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <!-- PM ID -->
                <div class="col-md-4 mb-3">
                    <div class="form-group">
                        <label class="font-weight-bold">PM ID</label>
                        <input type="text" class="form-control" name="pm_id" placeholder="Enter PM ID" value="{{ request('pm_id') }}">
                    </div>
                </div>

                <!-- Search Button -->
                <div class="col-md-4 mb-3">
                    <button type="submit" class="btn btn-primary btn-block">
                        <i class="fas fa-search fa-sm"></i> Search
                    </button>
                </div>
            </div>
        </div>
    </div>
</form>


        <!-- Unpaid Commissions Table -->
        <div class="card shadow mb-4">
            <div class="card-header py-3 d-flex justify-content-between align-items-center">
                <h6 class="m-0 font-weight-bold text-primary">Unpaid Commissions List</h6>

            </div>
            <div class="card-body">
                <div class="table-container">
                    <table class="table table-bordered" id="unpaidCommissionsTable" width="100%" cellspacing="0">
                        <thead>
                            <tr>
                                <th>
                                    <input type="checkbox" id="selectAll">
                                </th>
                                <th>ORDER NUMBER</th>
                                <th>PM ID</th>
                                <th>Date</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                       <tbody>
    @forelse ($orders as $order)
        <tr>
            <td>
                <input type="checkbox" class="commission-checkbox">
            </td>

            <td>{{ $order->order_number }}</td>

            <td>{{ $order->pm_id }}</td>

            <td>{{ \Carbon\Carbon::parse($order->order_date)->format('d/m/Y') }}</td>

            <td>
                <form action="{{ route('commissions.updateStatus', $order->id) }}" method="POST">
                    @csrf
                    @method('PATCH')

                    <select name="commission_status"
                        class="form-control"
                        onchange="this.form.submit()">

                        <option value="unpaid"
                            {{ $order->commission_status == 'unpaid' ? 'selected' : '' }}>
                            Unpaid
                        </option>

                        <option value="paid"
                            {{ $order->commission_status == 'paid' ? 'selected' : '' }}>
                            Paid
                        </option>
                    </select>
                </form>
            </td>
        </tr>
    @empty
        <tr>
            <td colspan="5" class="text-center text-muted">
                No paid commissions found
            </td>
        </tr>
    @endforelse
</tbody>


                    </table>

                </div>

                <!-- Pagination -->
                <div class="d-flex justify-content-between mt-3">
                    <div class="text-muted">
                        Showing {{ $orders->firstItem() }} to {{ $orders->lastItem() }} of {{ $orders->total() }} orders
                    </div>
                    {{ $orders->links('pagination::bootstrap-4') }}
                </div>
            </div>
        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    @if (session('success'))
        <script>
            Swal.fire({
                toast: true,
                position: 'top-end',
                icon: 'success',
                title: '{{ session('success') }}',
                showConfirmButton: false,
                timer: 3000,
                timerProgressBar: true,
                didOpen: (toast) => {
                    toast.addEventListener('mouseenter', Swal.stopTimer)
                    toast.addEventListener('mouseleave', Swal.resumeTimer)
                }
            });
        </script>
    @endif

@endsection
