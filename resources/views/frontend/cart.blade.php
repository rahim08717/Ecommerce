@extends('layouts.app')

@section('title')
    My Cart
@endsection

@section('content')
<div class="py-3 mb-4 shadow-sm bg-warning border-top">
    <div class="container">
        <h6 class="mb-0">
            <a href="{{ route('frontend.index') }}">Home</a> /
            <a href="{{ route('cart.view') }}">Cart</a>
        </h6>
    </div>
</div>

<div class="container my-5">
    <div class="card shadow product_data">
        <div class="card-body">
            @php $total = 0; @endphp
            @if($cartitems->count() > 0)
                <div class="table-responsive">
                    <table class="table table-bordered text-center">
                        <thead>
                            <tr>
                                <th>Image</th>
                                <th>Product Name</th>
                                <th>Price</th>
                                <th>Quantity</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($cartitems as $item)
                            <tr class="product_data">
                                <td class="align-middle">
                                    <img src="{{ asset('assets/uploads/products/'.$item->products->image) }}" height="70px" width="70px" alt="Image">
                                </td>
                                <td class="align-middle">
                                    <h6>{{ $item->products->name }}</h6>
                                </td>
                                <td class="align-middle">
                                    <h6>{{ $item->products->selling_price }} Tk</h6>
                                </td>
                                <td class="align-middle">
                                    <input type="hidden" class="prod_id" value="{{ $item->prod_id }}">
                                    @if($item->products->qty >= $item->prod_qty)
                                        <div class="input-group text-center mb-3" style="width:130px; margin:auto;">
                                            <button class="input-group-text changeQuantity decrement-btn">-</button>
                                            <input type="text" name="quantity" value="{{ $item->prod_qty }}" class="form-control qty-input text-center" />
                                            <button class="input-group-text changeQuantity increment-btn">+</button>
                                        </div>
                                        @php $total += $item->products->selling_price * $item->prod_qty; @endphp
                                    @else
                                        <h6>Out of Stock</h6>
                                    @endif
                                </td>
                                <td class="align-middle">
                                    <button class="btn btn-danger delete-cart-item"> <i class="fa fa-trash"></i> Remove</button>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="card-footer bg-white">
                    <h6 class="float-end"> Total Price: {{ $total }} Tk
                        <a href="{{ route('checkout') }}" class="btn btn-outline-success float-end ms-3">Proceed to Checkout</a>
                    </h6>
                </div>
            @else
                <div class="card-body text-center">
                    <h2>Your <i class="fa fa-shopping-cart"></i> Cart is empty</h2>
                    <a href="{{ route('frontend.category') }}" class="btn btn-outline-primary float-end">Continue Shopping</a>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
