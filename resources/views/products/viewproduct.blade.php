@extends('layouts.admin')

@section('title', 'Disabled Product')

@section('content')

    <div class="container-fluid">

        <!-- Add Product Form -->
        <div class="card shadow mb-4">


            <div class="card-body">
                <form>
                    <!-- Product Image Section -->
                    <div class="form-section">
                        <h5 class="section-title">Product Image</h5>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <img class="product-view-img"
                                        src="{{ $product->image ? asset('storage/' . $product->image) : asset('img/undraw_posting_photo.svg') }}">

                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Basic Information Section -->
                    <div class="form-section">
                        <div class="d-flex">
                            <h5 class="section-title">Basic Information</h5>
                            <button type="button" class="copy-btn" id="copyBasicInfo">
                                <i class="fas fa-copy"></i>
                            </button>
                        </div>



                        <div class="row">

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="keyword" class="font-weight-bold required">Keyword</label>
                                    <i class="fas fa-info-circle info-icon" title="Required field"></i>
                                    <input readonly type="text" class="form-control" value="{{ $product->keyword }}">

                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="productBrand" class="font-weight-bold">Brand Name</label>
                                    <i class="fas fa-info-circle info-icon" title="Required field"></i>
                                    <input readonly type="text" class="form-control" value="{{ $product->brand_name }}">

                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="amzSoldBy" class="font-weight-bold required">AMZ Sold By</label>
                                    <i class="fas fa-info-circle info-icon" title="Required field"></i>
                                    <input readonly type="text" class="form-control" value="{{ $product->amz_sold_by }}">

                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="productLink" class="font-weight-bold">Product Link</label>
                                    <i class="fas fa-info-circle info-icon"></i>
                                    <input readonly type="url" class="form-control"
                                        value="{{ $product->product_link }}">

                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="seller" class="font-weight-bold required">seller</label>
                                    <i class="fas fa-info-circle info-icon"></i>
                                    <textarea readonly class="form-control">{{ $product->seller }}</textarea>

                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="productPrice" class="font-weight-bold">Product Price</label>
                                    <i class="fas fa-info-circle info-icon"></i>
                                    <textarea readonly class="form-control">{{ $product->product_price }}</textarea>

                                </div>
                            </div>
                        </div>
                    </div>

                    <textarea id="basicInfoCopyText" style="position:absolute; left:-9999px; white-space:pre;">
Product ID: {{ $product->id }}
Keyword: {{ $product->keyword }}
Brand Name: {{ $product->brand_name }}
AMZ Sold By: {{ $product->amz_sold_by }}
Product Link: {{ $product->product_link }}
Product Price: {{ $product->product_price }}
Market: {{ $product->market }}
Commission: {{ $product->commission }}
</textarea>



                    <!-- Product Details Section -->
                    <div class="form-section">
                        <h5 class="section-title">Product Details</h5>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="commission" class="font-weight-bold required">Commission</label>
                                    <i class="fas fa-info-circle info-icon" title="Required field"></i>
                                    <input readonly type="number" class="form-control" value="{{ $product->commission }}">

                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="market" class="font-weight-bold required">Market</label>
                                    <i class="fas fa-info-circle info-icon" title="Required field"></i>
                                    <select class="form-control" disabled>
                                        <option>{{ $product->market }}</option>
                                    </select>

                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="salesLimitPerDay" class="font-weight-bold required">Sales Limit Per
                                        Day</label>
                                    <i class="fas fa-info-circle info-icon" title="Required field"></i>
                                    <textarea readonly class="form-control">{{ $product->sales_limit_per_day }}</textarea>

                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="salesLimitOverall" class="font-weight-bold required">Sales Limit
                                        Overall</label>
                                    <i class="fas fa-info-circle info-icon" title="Required field"></i>
                                    <textarea readonly class="form-control">{{ $product->sales_limit_overall }}</textarea>

                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Conditions & Instructions Section -->
                    <div class="form-section">
                        <h5 class="section-title">Conditions & Instructions</h5>

                        <div class="form-group">
                            <label for="refundConditions" class="font-weight-bold">Refund Conditions</label>
                            <i class="fas fa-info-circle info-icon"></i>
                            <textarea readonly class="form-control">{{ $product->refund_conditions }}</textarea>

                        </div>

                        <div class="form-group">
                            <label for="commissionConditions" class="font-weight-bold">Commission Conditions</label>
                            <i class="fas fa-info-circle info-icon"></i>
                            <textarea readonly class="form-control">{{ $product->commission_conditions }}</textarea>

                        </div>

                        <div class="form-group">
                            <label for="instructions" class="font-weight-bold">Instructions</label>
                            <i class="fas fa-info-circle info-icon"></i>
                            <textarea readonly class="form-control">{{ $product->instructions }}</textarea>

                        </div>

                        <div class="form-group">
                            <label for="pictureVideoInstructions" class="font-weight-bold">Picture/Video Review Commission
                                Instructions</label>
                            <i class="fas fa-info-circle info-icon"></i>
                            <textarea readonly class="form-control">{{ $product->picture_video_instructions }}</textarea>

                        </div>
                    </div>
                </form>
            </div>
        </div>

    </div>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        document.getElementById('copyBasicInfo').addEventListener('click', function() {
            const copyText = document.getElementById('basicInfoCopyText');

            copyText.focus();
            copyText.select();
            document.execCommand("copy");

            Swal.fire({
                toast: true,
                position: 'top-end',
                icon: 'success',
                title: 'Basic information copied!',
                showConfirmButton: false,
                timer: 2500,
                timerProgressBar: true,
                didOpen: (toast) => {
                    toast.addEventListener('mouseenter', Swal.stopTimer);
                    toast.addEventListener('mouseleave', Swal.resumeTimer);
                }
            });
        });
    </script>


@endsection
