@extends('layouts.app')

@section('title')
    {{ $category->name }}
@endsection

@section('content')
<div class="py-5">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <h2>{{ $category->name }}</h2>
            </div>

            @foreach ($products as $prod)
                <div class="col-md-3 mb-3">
                    <div class="card shadow-sm h-100">
                        {{-- Link to Product Details Page using Named Route --}}
                        <a href="{{ route('product.view', [$category->slug, $prod->slug]) }}">
                            <img src="{{ asset('assets/uploads/products/'.$prod->image) }}" class="card-img-top" alt="Product Image" style="height: 200px; object-fit: cover;">
                        </a>
                        <div class="card-body">
                            {{-- Clickable Name --}}
                            <a href="{{ route('product.view', [$category->slug, $prod->slug]) }}" class="text-decoration-none text-dark">
                                <h5>{{ $prod->name }}</h5>
                            </a>
                            <span class="float-start text-danger fw-bold">{{ $prod->selling_price }} Tk</span>
                            <span class="float-end text-muted"><s>{{ $prod->original_price }} Tk</s></span>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>
@endsection
