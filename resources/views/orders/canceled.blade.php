@extends('layouts.admin')

@section('title', 'Canceled Orders')

@section('content')

    <div class="container-fluid">

        <!-- Page Heading -->
        <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <h1 class="h3 mb-0 text-gray-800">Canceled Orders</h1>
        </div>

        <!-- Filters Section -->
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Filters</h6>
            </div>

            <div class="card-body">
                <form method="GET" action="{{ route('canceled') }}">
                    <div class="row">

                        <!-- Order Number -->
                        <div class="col-md-4 mb-3">
                            <label class="font-weight-bold">Order Number</label>
                            <input type="text" class="form-control" name="order_number"
                                value="{{ request('order_number') }}" placeholder="Enter Order Number">
                        </div>

                        <!-- Buyer Paypal -->
                        <div class="col-md-4 mb-3">
                            <label class="font-weight-bold">Paypal</label>
                            <input type="text" class="form-control" name="buyer_paypal"
                                value="{{ request('buyer_paypal') }}" placeholder="Enter Buyer's Paypal">
                        </div>

                        <!-- Search -->
                        <div class="col-md-4 mb-3 d-flex align-items-end">
                            <button class="btn btn-primary btn-block">
                                <i class="fas fa-search"></i> Search
                            </button>
                        </div>

                    </div>
                </form>
            </div>
        </div>

        <!-- Orders Table -->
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

                                <td class="d-flex align-items-center">
                                        <!-- View -->
                                        <a href="{{ route('orders.show', $order->id) }}" class="btn btn-sm btn-info mx-1">
                                            <i class="fas fa-eye"></i>
                                        </a>

                                        <!-- Edit (NEW) -->
                                        <a href="{{ route('orders.edit', $order->id) }}?from={{ request()->fullUrl() }}"
                                            class="btn btn-sm btn-primary">
                                            <i class="fas fa-edit"></i>
                                        </a>

                                    </td>

                                <td>
                                    <form action="{{ route('orders.updateStatus', $order->id) }}" method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <select name="status" class="form-control" onchange="this.form.submit()">
                                            <option value="ordered" {{ $order->status == 'ordered' ? 'selected' : '' }}>
                                                Ordered
                                            </option>
                                            <option value="reviewed" {{ $order->status == 'reviewed' ? 'selected' : '' }}>
                                                Reviewed</option>
                                            <option value="refunded" {{ $order->status == 'refunded' ? 'selected' : '' }}>
                                                Refunded</option>
                                            <option value="completed"
                                                {{ $order->status == 'completed' ? 'selected' : '' }}>
                                                Completed</option>
                                            <option value="canceled" {{ $order->status == 'canceled' ? 'selected' : '' }}>
                                                Canceled</option>
                                            <option value="deleted" {{ $order->status == 'deleted' ? 'deleted' : '' }}>
                                                Deleted</option>
                                            <option value="on_hold" {{ $order->status == 'on_hold' ? 'selected' : '' }}>On
                                                Hold
                                            </option>
                                            <option value="scamed" {{ $order->status == 'scamed' ? 'selected' : '' }}>
                                                Scamed
                                            </option>
                                        </select>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="text-center text-muted">
                                    No canceled orders found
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
