@extends('layouts.app')

@section('title')
    Order Details
@endsection

@section('content')
<div class="container py-5">
    <div class="row">
        <div class="col-md-12">

            {{-- Success Message showing area --}}
            @if(session('status'))
                <div class="alert alert-success mb-3">
                    {{ session('status') }}
                </div>
            @endif

            <div class="card shadow">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0">Order View
                        <a href="{{ route('frontend.index') }}" class="btn btn-warning text-dark btn-sm float-end ms-3">Back</a>
                        <a href="{{ route('download.invoice', $order->id) }}" class="btn btn-light btn-sm float-end">
                            <i class="fa fa-download"></i> Download Invoice
                        </a>
                    </h4>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6 order-details">
                            <h4>Shipping Details</h4>
                            <hr>
                            <label>First Name</label>
                            <div class="border p-2">{{ $order->fname }}</div>
                            <label>Last Name</label>
                            <div class="border p-2">{{ $order->lname }}</div>
                            <label>Email</label>
                            <div class="border p-2">{{ $order->email }}</div>
                            <label>Contact No.</label>
                            <div class="border p-2">{{ $order->phone }}</div>
                            <label>Address</label>
                            <div class="border p-2">
                                {{ $order->address1 }}, {{ $order->address2 }},
                                {{ $order->city }}, {{ $order->state }}, {{ $order->country }}
                            </div>
                            <label>Zip Code</label>
                            <div class="border p-2">{{ $order->pincode }}</div>
                        </div>
                        <div class="col-md-6">
                            <h4>Order Details</h4>
                            <hr>
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th>Product Name</th>
                                        <th>Quantity</th>
                                        <th>Price</th>
                                        <th>Image</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($order->orderItems as $item)
                                        <tr>
                                            <td>{{ $item->products->name }}</td>
                                            <td>{{ $item->qty }}</td>
                                            <td>{{ $item->price }} Tk</td>
                                            <td>
                                                <img src="{{ asset('assets/uploads/products/'.$item->products->image) }}" width="50px" alt="Img">
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                            <h4 class="px-2">Grand Total: <span class="float-end">{{ $order->total_price }} Tk</span></h4>
                            <h6 class="px-2 mt-3">Payment Mode: Cash on Delivery</h6>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
