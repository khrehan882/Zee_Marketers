@extends('layouts.admin')

@section('title', 'Add Product')

@section('content')

    <div class="card shadow mb-4">
        <div class="card-body">
            <form action="{{ isset($product) ? route('products.update', $product->id) : route('products.store') }}"
                method="POST" enctype="multipart/form-data">
                @csrf
                @if (isset($product))
                    @method('PUT')
                @endif

                <!-- Hidden input for smart redirect -->
                <input type="hidden" name="from" value="{{ $from }}">

                <!-- Product Image Section -->
                <div class="form-section">
                    <h5 class="section-title">Product Image</h5>
                    <div class="row align-items-center">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="productImage" class="font-weight-bold required">Upload Product Image</label>
                                <input type="file" class="form-control" id="productImage" name="image" accept="image/*"
                                    onchange="previewImage(event)" />
                            </div>
                        </div>
                        <div class="col-md-3">
                            <img id="imagePreview"
                                src="{{ isset($product) && $product->image ? asset('storage/' . $product->image) : '' }}"
                                style="max-width:100%; max-height:120px; {{ isset($product) && $product->image ? '' : 'display:none;' }}">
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
                                <input type="text" class="form-control" id="keyword" name="keyword"
                                    value="{{ old('keyword', $product->keyword ?? '') }}" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="productBrand" class="font-weight-bold">Brand Name</label>
                                <input type="text" class="form-control" id="productBrand" name="brand_name"
                                    value="{{ old('brand_name', $product->brand_name ?? '') }}">
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="amzSoldBy" class="font-weight-bold required">AMZ Sold By</label>
                                <input type="text" class="form-control" id="amzSoldBy" name="amz_sold_by"
                                    value="{{ old('amz_sold_by', $product->amz_sold_by ?? '') }}" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="productLink" class="font-weight-bold">Product Link</label>
                                <input type="url" class="form-control" id="productLink" name="product_link"
                                    value="{{ old('product_link', $product->product_link ?? '') }}">
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="seller" class="font-weight-bold required">Seller</label>
                                <input type="text" class="form-control" id="seller" name="seller"
                                    value="{{ old('seller', $product->seller ?? '') }}">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="productPrice" class="font-weight-bold">Product Price</label>
                                <input type="number" class="form-control" id="productPrice" name="product_price"
                                    value="{{ old('product_price', $product->product_price ?? '') }}">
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
                                <input type="number" class="form-control" id="commission" name="commission" step="0.01"
                                    value="{{ old('commission', $product->commission ?? '') }}" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="market" class="font-weight-bold required">Market</label>
                                <select class="form-control" id="market" name="market" required>
                                    @php
                                        $markets = [
                                            'USA',
                                            'UK',
                                            'DE',
                                            'CA',
                                            'AUS',
                                            'ES',
                                            'IT',
                                            'Japan',
                                            'KSA',
                                            'FR',
                                            'Feedback CA',
                                            'Feedback DE',
                                            'Feedback UK',
                                            'Feedback USA',
                                            'High Commission AUS',
                                            'High Commission CA',
                                            'High Commission DE',
                                            'High Commission ES',
                                            'High Commission FR',
                                            'High Commission IT',
                                            'High Commission UK',
                                            'High Commission USA',
                                            'No Review CA',
                                            'No Review DE',
                                            'No Review ES',
                                            'No Review FR',
                                            'No Review IT',
                                            'No Review KSA',
                                            'No Review UAE',
                                            'No Review UK',
                                            'No Review USA',
                                            'Rating AUS',
                                            'Rating CA',
                                            'Rating DE',
                                            'Rating ES',
                                            'Rating FR',
                                            'Rating IT',
                                            'Rating Japan',
                                            'Rating KSA',
                                            'Rating UAE',
                                            'Rating UK',
                                            'Rating USA',
                                        ];
                                    @endphp
                                    @foreach ($markets as $market)
                                        <option value="{{ $market }}"
                                            {{ old('market', $product->market ?? '') == $market ? 'selected' : '' }}>
                                            {{ $market }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="salesLimitPerDay" class="font-weight-bold required">Remaining Orders</label>
                                <input type="number" class="form-control" id="salesLimitPerDay"
                                    name="sales_limit_per_day"
                                    value="{{ old('sales_limit_per_day', $product->sales_limit_per_day ?? 2) }}" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="salesLimitOverall" class="font-weight-bold required">Overall Orders</label>
                                <input type="number" class="form-control" id="salesLimitOverall"
                                    name="sales_limit_overall"
                                    value="{{ old('sales_limit_overall', $product->sales_limit_overall ?? 10) }}"
                                    required>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Conditions & Instructions -->
                <div class="form-section">
                    <h5 class="section-title">Conditions & Instructions</h5>
                    <div class="form-group">
                        <label for="refundConditions" class="font-weight-bold">Refund Conditions</label>
                        <textarea class="form-control" id="refundConditions" name="refund_conditions" rows="3">{{ old('refund_conditions', $product->refund_conditions ?? '') }}</textarea>
                    </div>

                    <div class="form-group">
                        <label for="commissionConditions" class="font-weight-bold">Commission Conditions</label>
                        <textarea class="form-control" id="commissionConditions" name="commission_conditions" rows="2">{{ old('commission_conditions', $product->commission_conditions ?? '') }}</textarea>
                    </div>

                    <div class="form-group">
                        <label for="instructions" class="font-weight-bold">Instructions</label>
                        <textarea class="form-control" id="instructions" name="instructions" rows="3">{{ old('instructions', $product->instructions ?? '') }}</textarea>
                    </div>

                    <div class="form-group">
                        <label for="pictureVideoInstructions" class="font-weight-bold">Picture/Video Review Commission
                            Instructions</label>
                        <textarea class="form-control" id="pictureVideoInstructions" name="picture_video_instructions" rows="2">{{ old('picture_video_instructions', $product->picture_video_instructions ?? '') }}</textarea>
                    </div>
                </div>

                <!-- Submit -->
                <div class="form-section text-center">
                    <button type="submit" class="btn btn-primary btn-lg">
                        <i class="fas fa-save"></i> {{ isset($product) ? 'Update Product' : 'Add Product' }}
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
