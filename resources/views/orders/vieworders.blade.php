@extends('layouts.admin')

@section('title', 'View Order')

@section('content')

    <div class="container-fluid">

        <!-- View Order Card -->
        <div class="card shadow mb-4">
            <div class="card-body">
                <form>

                    <!-- Order Images Section -->
                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-section">
                                <h5 class="section-title">Order Image</h5>
                                <div class="form-group">
                                    <img class="product-view-img"
                                        src="{{ $order->order_image ? asset('storage/' . $order->order_image) : asset('img/undraw_posting_photo.svg') }}"
                                        style="width: 90%; max-width: 500px;" />
                                </div>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="form-section">
                                <h5 class="section-title">Review Image</h5>
                                <div class="form-group">
                                    <img class="product-view-img"
                                        src="{{ $order->review_image ? asset('storage/' . $order->review_image) : asset('img/undraw_posting_photo.svg') }}"
                                        style="width: 90%; max-width: 500px;" />
                                </div>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="form-section">
                                <h5 class="section-title">Refund Image</h5>
                                <div class="form-group">
                                    <img class="product-view-img"
                                        src="{{ $order->refund_image ? asset('storage/' . $order->refund_image) : asset('img/undraw_posting_photo.svg') }}"
                                        style="width: 90%; max-width: 500px;" />
                                </div>
                            </div>
                        </div>
                    </div>


                    <!-- Basic Information Section -->
                    <div class="form-section mt-4">
                        <div class="d-flex align-items-center">
                            <h5 class="section-title mb-0">Basic Information</h5>
                            <button type="button" class="copy-btn ml-2" id="copyOrderInfo">
                                <i class="fas fa-copy"></i>
                            </button>
                        </div>

                        <textarea id="orderCopyText" style="position:absolute; left:-9999px; white-space:pre;">
Order Number: {{ $order->order_number }}
Buyer PayPal: {{ $order->buyer_paypal }}
Market: {{ $order->market ?? '-' }}
</textarea>


                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Order Number</label>
                                    <input type="text" readonly class="form-control" value="{{ $order->order_number }}">
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Buyer PayPal</label>
                                    <input type="text" readonly class="form-control" value="{{ $order->buyer_paypal }}">
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>PM ID</label>
                                    <input type="text" readonly class="form-control" value="{{ $order->pm_id }}">
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Date</label>
                                    <input type="text" readonly class="form-control"
                                        value="{{ \Carbon\Carbon::parse($order->order_date)->format('d/m/Y') }}">
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Status</label>
                                    <input type="text" readonly class="form-control"
                                        value="{{ ucfirst($order->status) }}">
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Market</label>
                                    <input type="text" readonly class="form-control"
                                        value="{{ $order->market ?? '-' }}">
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Remarks Section -->
                    <div class="form-section mt-4">
                        <h5 class="section-title">Remarks</h5>
                        <div class="form-group">
                            <textarea readonly class="form-control" rows="3">{{ $order->remarks ?? '-' }}</textarea>
                        </div>
                    </div>

                </form>
            </div>
        </div>

    </div>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        document.getElementById('copyOrderInfo').addEventListener('click', function() {
            const copyText = document.getElementById('orderCopyText');

            copyText.focus();
            copyText.select();
            document.execCommand("copy");

            Swal.fire({
                toast: true,
                position: 'top-end',
                icon: 'success',
                title: 'Order information copied!',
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
