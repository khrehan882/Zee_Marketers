@extends('layouts.admin')

@section('title', 'Deleted Product')

@section('content')

    <!-- Begin Page Content -->
    <div class="container-fluid">

        <!-- Page Heading -->
        <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <h1 class="h3 mb-0 text-gray-800">Deleted Products</h1>
            <div class="d-flex align-items-center">
                <span class="mr-3 text-gray-600">Total Deleted Products:</span>
                <span class="card-counter">{{ number_format($deletedCount) }}</span>
            </div>
        </div>


        <!-- Filters Section -->
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Filters</h6>
            </div>

            <div class="card-body">
                <form method="GET" action="">
                    <div class="row">

                        <!-- Product ID + Keyword -->
                        <div class="col-md-4 mb-3">
                            <label class="font-weight-bold">Products Id</label>
                            <div class="form-group">
                                <input type="text" class="form-control" name="product_id" placeholder="Enter Product ID"
                                    value="{{ request('product_id') }}">
                            </div>

                            <div class="form-group">
                                <label><strong>Keywords</strong></label>
                                <input type="text" class="form-control" name="keyword" placeholder="Product Keywords"
                                    value="{{ request('keyword') }}">
                            </div>
                        </div>

                        <!-- Market + Seller -->
                        <div class="col-md-4 mb-3">
                            <label class="font-weight-bold">Market</label>
                            <div class="form-group">
                                <select class="form-control" name="market">
                                    <option value="">Select Market</option>
                                    @foreach (['USA', 'UK', 'DE', 'CA', 'AUS', 'ES', 'IT', 'Japan', 'KSA', 'FR', 'Feedback CA', 'Feedback DE', 'Feedback UK', 'Feedback USA', 'High Commission AUS', 'High Commission CA', 'High Commission DE', 'High Commission ES', 'High Commission FR', 'High Commission IT', 'High Commission UK', 'High Commission USA', 'No Review CA', 'No Review DE', 'No Review ES', 'No Review FR', 'No Review IT', 'No Review KSA', 'No Review UAE', 'No Review UK', 'No Review USA', 'Rating AUS', 'Rating CA', 'Rating DE', 'Rating ES', 'Rating FR', 'Rating IT', 'Rating Japan', 'Rating KSA', 'Rating UAE', 'Rating UK', 'Rating USA'] as $market)
                                        <option value="{{ $market }}"
                                            {{ request('market') == $market ? 'selected' : '' }}>
                                            {{ $market }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <label class="font-weight-bold">Seller</label>
                            <div class="form-group">
                                <input type="text" class="form-control" name="seller" placeholder="Enter Seller Name"
                                    value="{{ request('seller') }}">
                            </div>

                        </div>

                        <!-- Search Button -->
                        <div class="col-md-4 mb-3 d-flex align-items-end">
                            <button type="submit" class="btn btn-primary btn-block">
                                <i class="fas fa-search fa-sm"></i> Search
                            </button>
                        </div>

                    </div>
                </form>

                <!-- Deleted Products Table -->
                <div class="card shadow mb-4">
                    <div class="card-header py-3 d-flex justify-content-between align-items-center">
                        <h6 class="m-0 font-weight-bold text-primary">Deleted Products List</h6>

                    </div>
                    <div class="card-body">
                        <div class="table-container">
                            <table class="table table-bordered" id="productsTable" width="100%" cellspacing="0">
                                <thead>
                                    <tr>
                                        <th>SELLER</th>
                                        <th>MARKET</th>
                                        <th>SALE LIMIT</th>
                                        <th>REM. ORDERS</th>
                                        <th>COMISSIONS</th>
                                        <th>KEYWORDS</th>
                                        <th>LINK</th>
                                        <th>PRODUCT ID</th>
                                        <th>IMAGE</th>
                                        <th>ACTION</th>
                                        <th>STATUS</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($deletedProducts as $product)
                                        <tr>
                                            <td>{{ $product->seller }}</td>
                                            <td>{{ $product->market }}</td>
                                            <td>{{ $product->sales_limit_per_day }}</td>
                                            <td>{{ $product->sales_limit_overall }}</td>
                                            <td>{{ $product->commission }}</td>
                                            <td>{{ $product->keyword }}</td>
                                            <td>
                                                @if ($product->product_link)
                                                    <a href="{{ $product->product_link }}" target="_blank">Link</a>
                                                @else
                                                    N/A
                                                @endif
                                            </td>
                                            <td>{{ $product->id }}</td>
                                            <td>
                                                @if ($product->image)
                                                    <img src="{{ asset('storage/' . $product->image) }}" width="45">
                                                @else
                                                    No Image
                                                @endif
                                            </td>
                                            <td class="action d-flex align-items-center">
                                                <form method="POST"
                                                    action="{{ route('products.forceDelete', $product->id) }}"
                                                    class="d-inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button class="btn btn-sm btn-danger"><i
                                                            class="fas fa-trash"></i></button>
                                                </form>
                                            </td>
                                            <td><span class="btn btn-secondary btn-sm">Deleted</span></td>
                                        </tr>
                                    @endforeach
                                </tbody>

                            </table>
                        </div>

                        <!-- Pagination -->
                        <div class="d-flex justify-content-between align-items-center mt-3">
                            <div class="text-muted">
                                Showing {{ $deletedProducts->firstItem() }} to {{ $deletedProducts->lastItem() }} of
                                {{ $deletedProducts->total() }} deleted products
                            </div>

                            <div>
                                {{ $deletedProducts->links('pagination::bootstrap-4') }}
                            </div>
                        </div>

                    </div>
                </div>

                <!-- Success Message -->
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



            </div>

        @endsection
