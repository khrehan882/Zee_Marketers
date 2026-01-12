@extends('layouts.admin')

@section('title', 'Add Product')

@section('content')

    <div class="card shadow mb-4">
        <div class="card-body">
            <form action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <!-- Product Image Section -->
                <div class="form-section">
                    <h5 class="section-title">Product Image</h5>

                    <div class="row align-items-center">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="productImage" class="font-weight-bold required">Upload Product Image</label>
                                <input type="file" class="form-control-file" id="productImage" name="image"
                                    accept="image/*" onchange="previewImage(event)" />
                            </div>
                        </div>
                        <div class="col-md-3">
                            <!-- Image Preview Box -->
                            <img id="imagePreview" src="" alt="Preview Image"
                                style="max-width: 100%; max-height: 120px; display: none; border: 1px solid #ddd; padding: 5px; border-radius: 5px;" />
                        </div>
                    </div>
                </div>

                <script>
                    function previewImage(event) {
                        var input = event.target;
                        var preview = document.getElementById('imagePreview');

                        if (input.files && input.files[0]) {
                            var reader = new FileReader();

                            reader.onload = function(e) {
                                preview.src = e.target.result;
                                preview.style.display = 'block';
                            }

                            reader.readAsDataURL(input.files[0]);
                        } else {
                            preview.src = '';
                            preview.style.display = 'none';
                        }
                    }
                </script>


                <!-- Basic Information Section -->
                <div class="form-section">
                    <h5 class="section-title">Basic Information</h5>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="keyword" class="font-weight-bold required">Keyword</label>
                                <i class="fas fa-info-circle info-icon" title="Required field"></i>
                                <input type="text" class="form-control" value="{{ old('keyword') }}" id="keyword"
                                    name="keyword" required />
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="productBrand" class="font-weight-bold">Brand Name</label>
                                <i class="fas fa-info-circle info-icon" title="Required field"></i>
                                <input type="text" class="form-control" id="productBrand" name="brand_name"
                                    value="{{ old('brand_name') }}" />
                            </div>
                        </div>

                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="amzSoldBy" class="font-weight-bold required">AMZ Sold By</label>
                                <i class="fas fa-info-circle info-icon" title="Required field"></i>
                                <input type="text" class="form-control" id="amzSoldBy" name="amz_sold_by"
                                    value="{{ old('amz_sold_by') }}" required />
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="productLink" class="font-weight-bold">Product Link</label>
                                <i class="fas fa-info-circle info-icon"></i>
                                <input type="url" class="form-control" id="productLink" name="product_link"
                                    value="{{ old('product_link') }}" />
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="seller" class="font-weight-bold required">Seller</label>
                                <i class="fas fa-info-circle info-icon"></i>
                                <input type="text" class="form-control" id="seller" name="seller" required
                                    value="{{ old('seller') }}" />
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="productPrice" class="font-weight-bold">Product Price</label>
                                <i class="fas fa-info-circle info-icon"></i>
                                <input type="string" class="form-control" id="productPrice" name="product_price"
                                    value="{{ old('product_price') }}" />
                            </div>
                        </div>
                    </div>

                </div>

                <!-- Product Details Section -->
                <div class="form-section">
                    <h5 class="section-title">Product Details</h5>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="commission" class="font-weight-bold required">Commission</label>
                                <i class="fas fa-info-circle info-icon" title="Required field"></i>
                                <input type="number" class="form-control" id="commission" name="commission" value="{{ old('commission') }}" required />
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="market" class="font-weight-bold required">Market</label>
                                <i class="fas fa-info-circle info-icon" title="Required field"></i>
                                <select class="form-control" id="market" name="market" required>
    <option value="">Select Market</option>

    @php
        $markets = [
            'USA','UK','CA','DE','IT','FR','ES','AUS','UAE','SAUDIA ARABIA','MEXICO','JAPAN',

            'HIGH COMMISSION USA','HIGH COMMISSION UK','HIGH COMMISSION CA','HIGH COMMISSION DE',
            'HIGH COMMISSION IT','HIGH COMMISSION FR','HIGH COMMISSION ES','HIGH COMMISSION AUS',
            'HIGH COMMISSION UAE','HIGH COMMISSION SAUDIA ARABIA','HIGH COMMISSION MEXICO','HIGH COMMISSION JAPAN',

            'NO REVIEW USA','NO REVIEW UK','NO REVIEW CA','NO REVIEW DE','NO REVIEW IT','NO REVIEW FR',
            'NO REVIEW ES','NO REVIEW AUS','NO REVIEW UAE','NO REVIEW SAUDIA ARABIA','NO REVIEW MEXICO','NO REVIEW JAPAN',

            'RATING USA','RATING UK','RATING CA','RATING DE','RATING IT','RATING FR','RATING ES',
            'RATING AUS','RATING UAE','RATING SAUDIA ARABIA','RATING MEXICO','RATING JAPAN',

            'FEEDBACK USA','FEEDBACK UK','FEEDBACK CA','FEEDBACK DE','FEEDBACK IT','FEEDBACK FR',
            'FEEDBACK ES','FEEDBACK AUS','FEEDBACK UAE','FEEDBACK SAUDIA ARABIA','FEEDBACK MEXICO','FEEDBACK JAPAN',

            'BAD REVIEW USA','BAD REVIEW UK','BAD REVIEW CA','BAD REVIEW DE','BAD REVIEW IT','BAD REVIEW FR',
            'BAD REVIEW ES','BAD REVIEW AUS',

            'LESS REFUND USA','LESS REFUND UK','LESS REFUND CA','LESS REFUND DE','LESS REFUND IT','LESS REFUND FR',
            'LESS REFUND ES','LESS REFUND AUS','LESS REFUND UAE','LESS REFUND SAUDIA ARABIA',
            'LESS REFUND MEXICO','LESS REFUND JAPAN',

            'WALMART USA','WALMART CA',

            'EBAY USA','EBAY UK','EBAY CA','EBAY DE','EBAY IT','EBAY FR','EBAY ES','EBAY AUS','EBAY UAE',
            'EBAY SAUDIA ARABIA','EBAY MEXICO','EBAY JAPAN',

            'TEMU USA','TEMU UK','TEMU CA','TEMU DE','TEMU IT','TEMU FR','TEMU ES','TEMU AUS',

            'TIKTOK USA','TIKTOK UK','TIKTOK CA','TIKTOK DE','TIKTOK IT','TIKTOK FR','TIKTOK ES',
            'TIKTOK AUS','TIKTOK UAE','TIKTOK SAUDIA ARABIA','TIKTOK MEXICO','TIKTOK JAPAN',
        ];
    @endphp

    @foreach($markets as $market)
        <option value="{{ $market }}" {{ old('market') == $market ? 'selected' : '' }}>
            {{ $market }}
        </option>
    @endforeach
</select>

                            </div>
                        </div>

                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="salesLimitPerDay" class="font-weight-bold required">Remaining Orders</label>
                                <i class="fas fa-info-circle info-icon" title="Required field"></i>
                                <input type="number" class="form-control" id="salesLimitPerDay"
                                    name="sales_limit_per_day" value="{{ old('sales_limit_per_day', 2) }}" required />
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="salesLimitOverall" class="font-weight-bold required">Overall Orders</label>
                                <i class="fas fa-info-circle info-icon" title="Required field"></i>
                                <input type="number" class="form-control" id="salesLimitOverall"
                                    name="sales_limit_overall" value="{{ old('sales_limit_overall', 10) }}" required />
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
                        <textarea class="form-control" id="refundConditions" name="refund_conditions" rows="3">Refund after review : Product + pp fee is covered. {{ old('refund_conditions') }}</textarea>
                    </div>


                    <div class="form-group">
                        <label for="commissionConditions" class="font-weight-bold">Commission Conditions</label>
                        <i class="fas fa-info-circle info-icon"></i>
                        <textarea class="form-control" id="commissionConditions" name="commission_conditions" rows="2">Commission after refund. No commission if review deleted</textarea>
                    </div>

                    <div class="form-group">
                        <label for="instructions" class="font-weight-bold">Instructions</label>
                        <i class="fas fa-info-circle info-icon"></i>
                        <textarea class="form-control" id="instructions" name="instructions" rows="3">
1: 5 star positive review needed of 2-3 lines. 2:Review after 7 days of receiving product 3: Refund takes 4-7 working days once review goes live. Weekends are excluded. Product + PP Fee covered. 4: Sold by must be same while buyer placing the order.</textarea
                      >
                    </div>

                    <div class="form-group">
    <label for="pictureVideoInstructions" class="font-weight-bold">
        Picture/Video Review Commission Instructions
    </label>
    <i class="fas fa-info-circle info-icon"></i>
    <textarea
        class="form-control"
        id="pictureVideoInstructions"
        name="picture_video_instructions"
        rows="2"
    >{{ old('picture_video_instructions') }}</textarea>
                    </div>

                </div>

                <!-- Submit Button -->
                <div class="form-section text-center">
                    <button type="submit" class="btn btn-primary btn-lg">
                        <i class="fas fa-plus-circle"></i> Submit
                    </button>
                </div>
            </form>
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

@endsection
