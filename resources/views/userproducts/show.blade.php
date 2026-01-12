<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <title>@yield('title', 'Dashboard')</title>

    <link rel="stylesheet" href="{{ asset('vendor/fontawesome-free/css/all.min.css') }}">
    <link href="{{ asset('css/sb-admin-2.min.css') }}" rel="stylesheet">
    <link href="{{ asset('css/style.css') }}" rel="stylesheet">
</head>

@extends('layouts.app')

@section('content')
    <div class="container-fluid">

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
                                    <label class="font-weight-bold">Keyword</label>
                                    <input readonly class="form-control" value="{{ $product->keyword }}">
                                </div>
                            </div>


                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="font-weight-bold">Brand Name</label>
                                    <input readonly class="form-control" value="{{ $product->brand_name }}">
                                </div>
                            </div>


                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="font-weight-bold">AMZ Sold By</label>
                                    <input readonly class="form-control" value="{{ $product->amz_sold_by }}">
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="font-weight-bold">Product Link</label>
                                    <input readonly class="form-control" value="{{ $product->product_link }}">
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="font-weight-bold">Seller</label>
                                    <textarea readonly class="form-control">{{ $product->seller }}</textarea>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="font-weight-bold">Product Price</label>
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
                                <label class="font-weight-bold">Commission</label>
                                <input readonly class="form-control" value="{{ $product->commission }}">
                            </div>

                            <div class="col-md-6">
                                <label class="font-weight-bold">Market</label>
                                <input readonly class="form-control" value="{{ $product->market }}">
                            </div>
                        </div>

                        <div class="row mt-2">
                            <div class="col-md-6">
                                <label class="font-weight-bold">Sales Limit Per Day</label>
                                <textarea readonly class="form-control">{{ $product->sales_limit_per_day }}</textarea>
                            </div>

                            <div class="col-md-6">
                                <label class="font-weight-bold">Sales Limit Overall</label>
                                <textarea readonly class="form-control">{{ $product->sales_limit_overall }}</textarea>
                            </div>
                        </div>
                    </div>

                    <!-- Conditions & Instructions -->
                    <div class="form-section">
                        <h5 class="section-title">Conditions & Instructions</h5>

                        <label class="font-weight-bold">Refund Conditions</label>
                        <textarea readonly class="form-control">{{ $product->refund_conditions }}</textarea>

                        <label class="font-weight-bold mt-2">Commission Conditions</label>
                        <textarea readonly class="form-control">{{ $product->commission_conditions }}</textarea>

                        <label class="font-weight-bold mt-2">Instructions</label>
                        <textarea readonly class="form-control">{{ $product->instructions }}</textarea>

                        <label class="font-weight-bold mt-2">Picture / Video Instructions</label>
                        <textarea readonly class="form-control">{{ $product->picture_video_instructions }}</textarea>
                    </div>

                    <a href="{{ route('user.products') }}" class="btn btn-secondary mt-3">
                        ← Back to Products
                    </a>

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

            // SweetAlert Toast
            Swal.fire({
                toast: true,
                position: 'top-end',
                icon: 'success',
                title: 'Product information copied!',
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

@push('scripts')
    {{-- Scripts --}}
    <script src="{{ asset('vendor/jquery/jquery.min.js') }}"></script>
    <script src="{{ asset('vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('js/sb-admin-2.min.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
@endpush
