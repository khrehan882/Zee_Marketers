<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">

    <title>Products - ZEE Marketers</title>

    <!-- Custom fonts for this template-->
    <link rel="stylesheet" href="{{ asset('vendor/fontawesome-free/css/all.min.css') }}">
    <link
        href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i"
        rel="stylesheet">

    <!-- Custom styles for this template-->
    <link href="{{ asset('css/sb-admin-2.min.css') }}" rel="stylesheet">
    <link href="{{ asset('css/style.css') }}" rel="stylesheet">

</head>

<body>
    <!-- Page Wrapper -->
    <div id="wrapper">

        <!-- Content Wrapper -->
        <div id="content-wrapper" class="d-flex flex-column">

            <!-- Main Content -->
            <div id="content">

                <!-- Topbar -->
                <nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">
                    <h2 class="ml-3 mb-0">ZEE MARKETERS</h2>
                </nav>
                <!-- End of Topbar -->

                <!-- Begin Page Content -->
                <div class="container-fluid">

                    <!-- Page Heading -->
                    <div class="d-sm-flex align-items-center justify-content-between mb-4">
                        <h1 class="h3 mb-0 text-gray-800">Products</h1>
                    </div>

                    <!-- Filters Section (optional – future use) -->
                    <div class="card shadow mb-4">
                        <div class="card-header py-3">
                            <h6 class="m-0 font-weight-bold text-primary">Filters</h6>
                        </div>
                        <div class="card-body">
                            <form method="GET" action="{{ route('user.products') }}">
                                <div class="row">

                                    <div class="col-md-4 mb-3">
                                        <label class="font-weight-bold">Product ID</label>
                                        <input type="text" name="product_id" class="form-control"
                                            value="{{ request('product_id') }}">
                                    </div>

                                    <div class="col-md-4 mb-3">
                                        <label class="font-weight-bold">Keyword</label>
                                        <input type="text" name="keyword" class="form-control"
                                            value="{{ request('keyword') }}">
                                    </div>

                                    <div class="col-md-4 mb-3">
                                        <label class="font-weight-bold">Market</label>
                                        <select name="market" class="form-control">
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

                                    <div class="col-md-12 d-flex justify-content-center align-items-end mt-3">
                                        <button class="btn btn-primary px-5">
                                            <i class="fas fa-search"></i> Search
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
                            <div class="table-responsive">
                                <table class="table table-bordered" width="100%">
                                    <thead>
                                        <tr>
                                            <th>SELLER</th>
                                            <th>MARKET</th>
                                            <th>DAILY LIMIT</th>
                                            <th>OVERALL LIMIT</th>
                                            <th>COMMISSION</th>
                                            <th>KEYWORDS</th>
                                            <th>Link</th>
                                            <th>PRODUCT ID</th>
                                            <th>IMAGE</th>
                                            <th>ACTION</th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                        @forelse ($products as $product)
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
        <a href="javascript:void(0);" onclick="openImageModal('{{ asset('storage/' . $product->image) }}')" style="cursor: pointer;">
            <img src="{{ asset('storage/' . $product->image) }}" width="50" height="50" style="object-fit: cover;">
        </a>
    @else
        No Image
    @endif
</td>
                                                <td>
                                                    <a href="{{ route('user.products.show', $product->id) }}"
                                                        class="btn btn-sm btn-info">
                                                        <i class="fas fa-eye"></i> View
                                                    </a>

                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="9" class="text-center text-muted">
                                                    No active products found
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>

                            <!-- Pagination -->
                            <div class="d-flex justify-content-between align-items-center mt-3">
                                <div class="text-muted">
                                    Showing {{ $products->firstItem() }} to {{ $products->lastItem() }}
                                    of {{ $products->total() }} products
                                </div>

                                <div>
                                    {{ $products->links('pagination::bootstrap-4') }}
                                </div>
                            </div>

                        </div>
                    </div>

                </div>
                <!-- /.container-fluid -->

            </div>
            <!-- End of Main Content -->

            <!-- Footer -->
            <footer class="sticky-footer bg-white">
                <div class="container my-auto">
                    <div class="copyright text-center my-auto">
                        <span>Copyright &copy; ZEE Marketers 2026 | Developed by <a href="www.deepsoltech.com">DeepSol Technologies</a></span> 
                    </div>
                </div>
            </footer>

        </div>
        <!-- End of Content Wrapper -->

    </div>
    
    
    
    
    
    
    <!-- Image Modal -->
<div class="modal fade" id="imageModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body text-center">
                <img id="modalImage" src="" class="img-fluid" style="max-height: 70vh;">
            </div>
        </div>
    </div>
</div>
    
    
    
    
    

    {{-- Scripts --}}
    <script src="{{ asset('vendor/jquery/jquery.min.js') }}"></script>
    <script src="{{ asset('vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('js/sb-admin-2.min.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>




<script>
    function openImageModal(imageUrl) {
        document.getElementById('modalImage').src = imageUrl;
        $('#imageModal').modal('show');
    }
</script>











</body>
