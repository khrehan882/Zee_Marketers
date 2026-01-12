@extends('layouts.admin')

@section('title', 'Edit Order')

@section('content')

    <div class="container-fluid">

        <div class="card shadow mb-4">
            <div class="card-body">

                <form action="{{ route('orders.update', $order->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <!-- Order Images Section -->
                    <div class="row">
                        @foreach (['order_image' => 'Order Image', 'review_image' => 'Review Image', 'refund_image' => 'Refund Image'] as $field => $label)
                            <div class="col-md-4">
                                <div class="form-section d-flex align-items-center">
                                    <div class="flex-grow-1">
                                        <h5 class="section-title">{{ $label }}</h5>
                                        <input type="file" name="{{ $field }}" class="form-control-file"
                                            accept="image/*" onchange="previewImage(event, '{{ $field }}_preview')">
                                    </div>
                                    <div class="ml-3">
                                        <img id="{{ $field }}_preview"
                                            src="{{ $order->$field ? asset('storage/' . $order->$field) : asset('img/undraw_posting_photo.svg') }}"
                                            style="width:150px;height:150px;object-fit:cover;border:1px solid #ccc;padding:5px;">
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <!-- Basic Information -->
                    <div class="form-section mt-4">
                        <h5 class="section-title">Basic Information</h5>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Order Number</label>
                                    <input type="text" class="form-control" value="{{ $order->order_number }}" readonly>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Buyer PayPal</label>
                                    <input type="text" name="buyer_paypal" class="form-control"
                                        value="{{ $order->buyer_paypal }}">
                                </div>
                            </div>
                        </div>

                        <div class="row mt-2">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>PM ID</label>
                                    <input type="text" name="pm_id" class="form-control" value="{{ $order->pm_id }}">
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Date</label>
                                    <input type="date" name="order_date" class="form-control"
                                        value="{{ optional($order->order_date)->format('Y-m-d') }}">
                                </div>
                            </div>
                        </div>

                        <div class="row mt-2">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Status</label>
                                    <select name="status" class="form-control">
                                        @foreach (['ordered', 'reviewed', 'completed', 'refunded', 'canceled', 'on_hold', 'scamed'] as $status)
                                            <option value="{{ $status }}"
                                                {{ $order->status === $status ? 'selected' : '' }}>
                                                {{ ucfirst($status) }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <!-- Market Field -->
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Market</label>
                                    <select name="market" class="form-control">
                                        @php
                                            $markets = [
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
                                            ];
                                        @endphp

                                        @foreach ($markets as $market)
                                            <option value="{{ $market }}"
                                                {{ $order->market === $market ? 'selected' : '' }}>{{ $market }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Remarks -->
                    <div class="form-section mt-4">
                        <h5 class="section-title">Additional Information</h5>
                        <div class="form-group">
                            <textarea name="remarks" class="form-control" rows="3">{{ $order->remarks }}</textarea>
                        </div>
                    </div>

                    <!-- Hidden field to preserve previous page URL -->
                    <input type="hidden" name="from" value="{{ url()->previous() }}">

                    <!-- Buttons -->
                    <div class="mt-4 text-right">
                        <a href="{{ url()->previous() }}" class="btn btn-secondary">Cancel</a>
                        <button type="submit" class="btn btn-primary">Update Order</button>
                    </div>
                </form>

                <script>
                    function previewImage(event, previewId) {
                        const input = event.target;
                        const preview = document.getElementById(previewId);
                        if (input.files && input.files[0]) {
                            const reader = new FileReader();
                            reader.onload = function(e) {
                                preview.src = e.target.result;
                            }
                            reader.readAsDataURL(input.files[0]);
                        }
                    }
                </script>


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
