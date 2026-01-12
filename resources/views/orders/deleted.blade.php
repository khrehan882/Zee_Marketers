@extends('layouts.admin')

@section('title', 'Deleted Orders')

@section('content')

    <div class="container-fluid">

        <!-- Page Heading -->
        <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <h1 class="h3 mb-0 text-gray-800">Deleted Orders</h1>
        </div>

        <!-- Filters -->
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Filters</h6>
            </div>

            <div class="card-body">
                <form method="GET" action="{{ route('deleted') }}">
                    <div class="row">

                        <div class="col-md-4 mb-3">
                            <label class="font-weight-bold">Order Number</label>
                            <input type="text" class="form-control" name="order_number"
                                value="{{ request('order_number') }}">
                        </div>

                        <div class="col-md-4 mb-3">
                            <label class="font-weight-bold">Paypal</label>
                            <input type="text" class="form-control" name="buyer_paypal"
                                value="{{ request('buyer_paypal') }}">
                        </div>

                        <div class="col-md-4 mb-3 d-flex align-items-end">
                            <button class="btn btn-primary btn-block">
                                <i class="fas fa-search"></i> Search
                            </button>
                        </div>

                    </div>
                </form>
            </div>
        </div>

        <!-- Table -->
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Orders List</h6>
            </div>

            <div class="card-body">
                <table class="table table-bordered" width="100%">
                    <thead>
                        <tr>
                            <th>ORDER NO</th>
                            <th>PM ID</th>
                            <th>PAYPAL</th>
                            <th>MARKET</th>
                            <th>DATE</th>
                            <th>IMAGE</th>
                            <th>REMARKS</th>
                            <th>ACTION</th>
                            <th>STATUS</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($orders as $order)
                            <tr>
                                <td>{{ $order->order_number }}</td>
                                <td>{{ $order->pm_id }}</td>
                                <td>{{ $order->buyer_paypal }}</td>
                                <td>{{ $order->market ?? '-' }}</td>
                                <td>{{ \Carbon\Carbon::parse($order->order_date)->format('d/m/Y') }}</td>

                                <td>
                                    @if ($order->order_image)
                                        <img src="{{ asset('storage/' . $order->order_image) }}" width="80">
                                    @else
                                        -
                                    @endif
                                </td>

                                <td>{{ $order->remarks ?? '-' }}</td>

                                <td class="d-flex">
                                    <!-- Permanent Delete -->
                                    <form method="POST" action="{{ route('orders.forceDelete', $order->id) }}"
                                        class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-danger">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </td>


                                <td>
                                    <span class="badge badge-danger">Deleted</span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="text-center text-muted">
                                    No deleted orders found
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>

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
