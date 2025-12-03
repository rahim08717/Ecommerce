@extends('layouts.app')

@section('title')
    Order Status
@endsection

@section('content')
<div class="container py-5">
    <div class="row">
        <div class="col-md-12">
            <div class="card shadow">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0">Order View
                        <a href="{{ route('frontend.index') }}" class="btn btn-light btn-sm float-end">Back to Home</a>
                    </h4>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <h4>Shipping Details</h4>
                            <hr>
                            <label class="mt-2">First Name</label>
                            <div class="border p-2">{{ $order->fname }}</div>
                            <label class="mt-2">Last Name</label>
                            <div class="border p-2">{{ $order->lname }}</div>
                            <label class="mt-2">Email</label>
                            <div class="border p-2">{{ $order->email }}</div>
                            <label class="mt-2">Contact No.</label>
                            <div class="border p-2">{{ $order->phone }}</div>
                            <label class="mt-2">Shipping Address</label>
                            <div class="border p-2">
                                {{ $order->address1 }}, {{ $order->address2 }}<br>
                                {{ $order->city }}, {{ $order->state }}, {{ $order->country }}
                            </div>
                            <label class="mt-2">Zip Code</label>
                            <div class="border p-2">{{ $order->pincode }}</div>
                        </div>
                        <div class="col-md-6">
                            <h4>Order Details</h4>
                            <hr>
                            <label class="mt-2">Tracking No.</label>
                            <div class="border p-2 fw-bold text-success">{{ $order->tracking_no }}</div>

                            <label class="mt-2">Total Price</label>
                            <div class="border p-2 fw-bold">{{ $order->total_price }} Tk</div>

                            <label class="mt-2">Current Status</label>
                            <div class="border p-2">
                                @if($order->status == '0')
                                    <span class="badge bg-warning text-dark fs-6">Pending</span>
                                @elseif($order->status == '1')
                                    <span class="badge bg-success fs-6">Completed</span>
                                @elseif($order->status == '2')
                                    <span class="badge bg-info fs-6">Shipped</span>
                                @elseif($order->status == '3')
                                    <span class="badge bg-danger fs-6">Cancelled</span>
                                @endif
                            </div>

                            <label class="mt-2">Order Date</label>
                            <div class="border p-2">{{ date('d-m-Y', strtotime($order->created_at)) }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
