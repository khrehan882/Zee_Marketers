@extends('layouts.admin')

@section('title', 'Active Product')

@section('content')
    <!-- Begin Page Content -->
    <div class="container-fluid">

        <script>
            @if (session('success'))
                Swal.fire({
                    icon: 'success',
                    title: 'Success',
                    text: "{{ session('success') }}",
                    timer: 2500,
                    showConfirmButton: false
                });
            @endif

            @if (session('error'))
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: "{{ session('error') }}",
                    timer: 2500,
                    showConfirmButton: false
                });
            @endif
        </script>


        <!-- Page Heading -->
        <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <h1 class="h3 mb-0 text-gray-800">Active Products</h1>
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
                                    @foreach ([
            'USA',
            'UK',
            'CA',
            'DE',
            'IT',
            'FR',
            'ES',
            'AUS',
            'UAE',
            'SAUDIA ARABIA',
            'MEXICO',
            'JAPAN',

            'HIGH COMMISSION USA',
            'HIGH COMMISSION UK',
            'HIGH COMMISSION CA',
            'HIGH COMMISSION DE',
            'HIGH COMMISSION IT',
            'HIGH COMMISSION FR',
            'HIGH COMMISSION ES',
            'HIGH COMMISSION AUS',
            'HIGH COMMISSION UAE',
            'HIGH COMMISSION SAUDIA ARABIA',
            'HIGH COMMISSION MEXICO',
            'HIGH COMMISSION JAPAN',

            'NO REVIEW USA',
            'NO REVIEW UK',
            'NO REVIEW CA',
            'NO REVIEW DE',
            'NO REVIEW IT',
            'NO REVIEW FR',
            'NO REVIEW ES',
            'NO REVIEW AUS',
            'NO REVIEW UAE',
            'NO REVIEW SAUDIA ARABIA',
            'NO REVIEW MEXICO',
            'NO REVIEW JAPAN',

            'RATING USA',
            'RATING UK',
            'RATING CA',
            'RATING DE',
            'RATING IT',
            'RATING FR',
            'RATING ES',
            'RATING AUS',
            'RATING UAE',
            'RATING SAUDIA ARABIA',
            'RATING MEXICO',
            'RATING JAPAN',

            'FEEDBACK USA',
            'FEEDBACK UK',
            'FEEDBACK CA',
            'FEEDBACK DE',
            'FEEDBACK IT',
            'FEEDBACK FR',
            'FEEDBACK ES',
            'FEEDBACK AUS',
            'FEEDBACK UAE',
            'FEEDBACK SAUDIA ARABIA',
            'FEEDBACK MEXICO',
            'FEEDBACK JAPAN',

            'BAD REVIEW USA',
            'BAD REVIEW UK',
            'BAD REVIEW CA',
            'BAD REVIEW DE',
            'BAD REVIEW IT',
            'BAD REVIEW FR',
            'BAD REVIEW ES',
            'BAD REVIEW AUS',

            'LESS REFUND USA',
            'LESS REFUND UK',
            'LESS REFUND CA',
            'LESS REFUND DE',
            'LESS REFUND IT',
            'LESS REFUND FR',
            'LESS REFUND ES',
            'LESS REFUND AUS',
            'LESS REFUND UAE',
            'LESS REFUND SAUDIA ARABIA',
            'LESS REFUND MEXICO',
            'LESS REFUND JAPAN',

            'WALMART USA',
            'WALMART CA',

            'EBAY USA',
            'EBAY UK',
            'EBAY CA',
            'EBAY DE',
            'EBAY IT',
            'EBAY FR',
            'EBAY ES',
            'EBAY AUS',
            'EBAY UAE',
            'EBAY SAUDIA ARABIA',
            'EBAY MEXICO',
            'EBAY JAPAN',

            'TEMU USA',
            'TEMU UK',
            'TEMU CA',
            'TEMU DE',
            'TEMU IT',
            'TEMU FR',
            'TEMU ES',
            'TEMU AUS',

            'TIKTOK USA',
            'TIKTOK UK',
            'TIKTOK CA',
            'TIKTOK DE',
            'TIKTOK IT',
            'TIKTOK FR',
            'TIKTOK ES',
            'TIKTOK AUS',
            'TIKTOK UAE',
            'TIKTOK SAUDIA ARABIA',
            'TIKTOK MEXICO',
            'TIKTOK JAPAN',
        ] as $market)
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
            </div>
        </div>




        <!-- Products Table -->
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Products List</h6>
            </div>
            <div class="card-body">
                <div class="table-container">
                    <table class="table table-bordered" id="productsTable" width="100%" cellspacing="0">
                        <thead>
                            <tr>
                                <th>SELLER</th>
                                <th>MARKET</th>
                                <th>Rem Orders Today</th>
                                <th>Overall Orders</th>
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
                            @forelse($products as $product)
                                <tr>
                                    <td>{{ $product->seller ?? 'N/A' }}</td>
                                    <td>{{ $product->market }}</td>
                                    <td>{{ $product->sales_limit_per_day }}</td>
                                    <td>{{ $product->sales_limit_overall }}</td>
                                    <td>{{ $product->commission }}</td>
                                    <td class="keywords-cell">{{ $product->keyword }}</td>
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
        <a href="javascript:void(0);" onclick="showImage('{{ asset('storage/' . $product->image) }}')">
            <img class="Product-img" src="{{ asset('storage/' . $product->image) }}" width="50" height="50" style="cursor: pointer;">
        </a>
    @else
        No Image
    @endif
</td>
                                    <td class="action d-flex align-items-center">
                                        <a href="{{ route('products.show', $product->id) }}"
                                            class="btn btn-sm btn-info mx-1">
                                            <i class="fas fa-eye"></i>
                                        </a>

                                        <a href="{{ route('products.edit', [$product->id, 'from' => 'active']) }}"
                                            class="btn btn-sm btn-primary mx-1">
                                            <i class="fas fa-edit"></i>
                                        </a>



                                        <form method="POST" action="{{ route('products.destroy', $product->id) }}"
                                            class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-sm btn-danger">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>

                                    </td>
                                    <td>
                                        <form action="{{ route('products.disable', $product->id) }}" method="POST">
                                            @csrf
                                            <button class="btn btn-danger btn-sm">Disable</button>
                                        </form>
                                    </td>





                                </tr>
                            @empty
                                <tr>
                                    <td colspan="11" class="text-center text-muted">
                                        No products found
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>

                    </table>

                </div>

                <!-- Pagination -->
                <div class="d-flex justify-content-between align-items-center mt-3">
                    <div class="text-muted">
                        Showing {{ $products->firstItem() }} to {{ $products->lastItem() }} of {{ $products->total() }}
                        products
                    </div>

                    <div>
                        {{ $products->links('pagination::bootstrap-4') }}
                    </div>
                </div>


            </div>
        </div>

    </div>
    
    
    
    
    <!-- Simple Image Modal -->
<div class="modal fade" id="imageModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content bg-transparent border-0">
            <!-- Close button -->
            <button type="button" class="close text-white position-absolute" data-dismiss="modal" style="top: 10px; right: 10px; z-index: 1; font-size: 24px;">
                &times;
            </button>
            <!-- Image -->
            <div class="modal-body p-0">
                <img id="modalImage" src="" class="img-fluid">
            </div>
        </div>
    </div>
</div>

<script>
function showImage(imageUrl) {
    document.getElementById('modalImage').src = imageUrl;
    $('#imageModal').modal('show');
}
</script>
    
    
    
    
    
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

@endsection
