@extends('layouts.admin')

@section('title', 'Add Order')

@section('content')

<form action="{{ route('orders.store') }}" method="POST" enctype="multipart/form-data">
    @csrf

    <!-- Order Picture Section -->
    <!-- Order Picture Section -->
<div class="row">

    <!-- Order Image -->
    <div class="col-md-4">
        <div class="form-section d-flex align-items-center">
            <div class="flex-grow-1">
                <h5 class="section-title">Order Image</h5>
                <input type="file" name="order_image" class="form-control-file" accept="image/*" 
                       onchange="previewImage(event, 'order_image_preview')">
            </div>
            <div class="ml-3">
                <img id="order_image_preview" src="{{ asset('img/undraw_posting_photo.svg') }}" 
                     style="width:220px;height:220px;object-fit:cover;border:1px solid #ccc;padding:5px;">
            </div>
        </div>
    </div>

    <!-- Review Image -->
    <div class="col-md-4">
        <div class="form-section d-flex align-items-center">
            <div class="flex-grow-1">
                <h5 class="section-title">Review Image</h5>
                <input type="file" name="review_image" class="form-control-file" accept="image/*" 
                       onchange="previewImage(event, 'review_image_preview')">
            </div>
            <div class="ml-3">
                <img id="review_image_preview" src="{{ asset('img/undraw_posting_photo.svg') }}" 
                     style="width:220px;height:220px;object-fit:cover;border:1px solid #ccc;padding:5px;">
            </div>
        </div>
    </div>

    <!-- Refund Image -->
    <div class="col-md-4">
        <div class="form-section d-flex align-items-center">
            <div class="flex-grow-1">
                <h5 class="section-title">Refund Image</h5>
                <input type="file" name="refund_image" class="form-control-file" accept="image/*" 
                       onchange="previewImage(event, 'refund_image_preview')">
            </div>
            <div class="ml-3">
                <img id="refund_image_preview" src="{{ asset('img/undraw_posting_photo.svg') }}" 
                     style="width:220px;height:220px;object-fit:cover;border:1px solid #ccc;padding:5px;">
            </div>
        </div>
    </div>

</div>

    <!-- Order Information -->
<div class="form-section">
    <h5 class="section-title">Order Information</h5>

    <div class="row">
        <div class="col-md-6">
            <label class="font-weight-bold required">Order Number</label>
            <input type="text" name="order_number" class="form-control" required>
        </div>

        <div class="col-md-6">
            <label class="font-weight-bold required">Buyer PayPal</label>
            <input type="email" name="buyer_paypal" class="form-control" required>
        </div>
    </div>

    <div class="row mt-2">
        <div class="col-md-6">
            <label class="font-weight-bold required">PM ID</label>
            <input type="text" name="pm_id" class="form-control" required>
        </div>

        <div class="col-md-6">
            <label class="font-weight-bold required">Date</label>
            <input type="datetime-local" name="order_date" class="form-control" required>
        </div>
    </div>

    <div class="row mt-2">
        <div class="col-md-6">
            <label class="font-weight-bold required">Status</label>
            <select name="status" class="form-control" required>
                <option value="">Select Status</option>
                <option value="ordered">Ordered</option>
                <option value="reviewed">Reviewed</option>
                <option value="refunded">Refunded</option>
                <option value="completed">Completed</option>
                <option value="canceled">Canceled</option>
                <option value="deleted">Deleted</option>
                <option value="on_hold">On Hold</option>
                <option value="scamed">Scamed</option>
            </select>
        </div>

        <div class="col-md-6">
            <label class="font-weight-bold required">Market</label>
            <select class="form-control" name="market" required>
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
                    <option value="{{ $market }}">{{ $market }}</option>
                @endforeach
            </select>
        </div>
    </div>
</div>


    <!-- Remarks -->
    <div class="form-section">
        <h5 class="section-title">Additional Information</h5>

        <textarea name="remarks" class="form-control" rows="4"
            placeholder="Enter any additional remarks"></textarea>
    </div>

    <!-- Submit -->
    <div class="form-section text-center mt-4">
        <button type="submit" class="btn btn-primary btn-lg">
            <i class="fas fa-plus-circle"></i> Add Order
        </button>
        <button type="reset" class="btn btn-secondary btn-lg ml-2">
            Reset
        </button>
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