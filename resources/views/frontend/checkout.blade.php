@extends('layouts.app')

@section('title')
    Checkout
@endsection

@section('content')
<div class="container mt-5">
    <form action="{{ route('place.order') }}" method="POST">
        @csrf
        <div class="row">
            {{-- Billing Details Form --}}
            <div class="col-md-7">
                <div class="card">
                    <div class="card-body">
                        <h6>Basic Details</h6>
                        <hr>
                        <div class="row checkout-form">
                            <div class="col-md-6 mb-3">
                                <label>First Name</label>
                                <input type="text" class="form-control" name="fname" value="{{ Auth::user()->name }}" placeholder="Enter First Name" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label>Last Name</label>
                                <input type="text" class="form-control" name="lname" placeholder="Enter Last Name" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label>Email</label>
                                <input type="email" class="form-control" name="email" value="{{ Auth::user()->email }}" placeholder="Enter Email" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label>Phone Number</label>
                                <input type="text" class="form-control" name="phone" placeholder="Enter Phone Number" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label>Address 1</label>
                                <input type="text" class="form-control" name="address1" placeholder="Enter Address 1" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label>Address 2</label>
                                <input type="text" class="form-control" name="address2" placeholder="Enter Address 2">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label>City</label>
                                <input type="text" class="form-control" name="city" placeholder="Enter City" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label>State</label>
                                <input type="text" class="form-control" name="state" placeholder="Enter State" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label>Country</label>
                                <input type="text" class="form-control" name="country" placeholder="Enter Country" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label>Pin Code</label>
                                <input type="text" class="form-control" name="pincode" placeholder="Enter Pin Code" required>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Order Summary --}}
            <div class="col-md-5">
                <div class="card">
                    <div class="card-body">
                        <h6>Order Details</h6>
                        <hr>
                        @if($cartitems->count() > 0)
                            <table class="table table-striped table-bordered">
                                <thead>
                                    <tr>
                                        <th>Name</th>
                                        <th>Qty</th>
                                        <th>Price</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @php $total = 0; @endphp
                                    @foreach ($cartitems as $item)
                                    <tr>
                                        <td>{{ $item->products->name }}</td>
                                        <td>{{ $item->prod_qty }}</td>
                                        <td>{{ $item->products->selling_price }} Tk</td>
                                    </tr>
                                    @php $total += $item->products->selling_price * $item->prod_qty; @endphp
                                    @endforeach
                                </tbody>
                            </table>
                            <h6 class="px-2">Grand Total <span class="float-end fw-bold">{{ $total }} Tk</span></h6>
                            <hr>
                            <button type="submit" class="btn btn-primary w-100">Place Order | COD</button>
                        @else
                            <h4 class="text-center">No products in cart</h4>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection
