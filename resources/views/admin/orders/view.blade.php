@extends('layouts.admin')

@section('content')
<div class="container py-5">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h4>Order View
                        <a href="{{ url('orders') }}" class="btn btn-warning float-end">Back</a>
                    </h4>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6 order-details">
                            <h4>Shipping Details</h4>
                            <hr>
                            <label>First Name</label>
                            <div class="border p-2">{{ $order->fname }}</div>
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
                                        <th>Name</th>
                                        <th>Qty</th>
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
                                                <img src="{{ asset('assets/uploads/products/'.$item->products->image) }}" width="50px" alt="Product Image">
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                            <h4 class="px-2">Grand Total: <span class="float-end">{{ $order->total_price }} Tk</span></h4>

                            {{-- Order Status Update Form --}}
                            <div class="mt-5 px-2">
                                <label>Order Status</label>
                                <form action="{{ url('update-order/'.$order->id) }}" method="POST">
                                    @csrf
                                    @method('PUT')
                                    <select class="form-select" name="order_status">
                                        <option {{ $order->status == '0'? 'selected':'' }} value="0">Pending</option>
                                        <option {{ $order->status == '1'? 'selected':'' }} value="1">Completed</option>
                                        <option {{ $order->status == '2'? 'selected':'' }} value="2">Shipped</option>
                                        <option {{ $order->status == '3'? 'selected':'' }} value="3">Cancelled</option>
                                    </select>
                                    <button type="submit" class="btn btn-primary mt-3 float-end">Update</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
