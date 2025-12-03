@extends('layouts.app')

@section('title')
    Welcome to {{ $appSetting->website_name ?? 'E-Shop' }}
@endsection

@section('content')

    {{-- 1. Dynamic Image Slider --}}
    <div id="carouselExampleIndicators" class="carousel slide" data-bs-ride="carousel">
        <div class="carousel-indicators">
            <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="0" class="active"></button>
            <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="1"></button>
            <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="2"></button>
        </div>

        <div class="carousel-inner">
            {{-- Slider 1 --}}
            <div class="carousel-item active">
                @if($appSetting && $appSetting->slider1)
                    <img src="{{ asset('assets/uploads/slider/'.$appSetting->slider1) }}" class="d-block w-100" style="height: 500px; object-fit: cover;" alt="Slider 1">
                @else
                    {{-- Fallback Image if not uploaded --}}
                    <div class="d-flex align-items-center justify-content-center bg-secondary text-white" style="height: 500px;">
                        <h3>Slider 1 Not Uploaded</h3>
                    </div>
                @endif
            </div>

            {{-- Slider 2 --}}
            <div class="carousel-item">
                @if($appSetting && $appSetting->slider2)
                    <img src="{{ asset('assets/uploads/slider/'.$appSetting->slider2) }}" class="d-block w-100" style="height: 500px; object-fit: cover;" alt="Slider 2">
                @else
                    <div class="d-flex align-items-center justify-content-center bg-secondary text-white" style="height: 500px;">
                        <h3>Slider 2 Not Uploaded</h3>
                    </div>
                @endif
            </div>

            {{-- Slider 3 --}}
            <div class="carousel-item">
                @if($appSetting && $appSetting->slider3)
                    <img src="{{ asset('assets/uploads/slider/'.$appSetting->slider3) }}" class="d-block w-100" style="height: 500px; object-fit: cover;" alt="Slider 3">
                @else
                    <div class="d-flex align-items-center justify-content-center bg-secondary text-white" style="height: 500px;">
                        <h3>Slider 3 Not Uploaded</h3>
                    </div>
                @endif
            </div>
        </div>

        <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Previous</span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Next</span>
        </button>
    </div>

    {{-- 2. Top Categories Section --}}
    <div class="py-5">
        <div class="container">
            <div class="row">
                <div class="col-md-12 text-center mb-4">
                    <h3 class="fw-bold">Top Categories</h3>
                    <div class="underline mx-auto" style="width: 100px; height: 3px; background-color: #0d6efd;"></div>
                </div>

                @foreach ($trending_category as $tcategory)
                    <div class="col-md-2 col-6 mb-3">
                        <a href="{{ route('view.category', $tcategory->slug) }}" class="text-decoration-none text-dark">
                            <div class="card text-center h-100 border-0 shadow-sm category-card-hover p-3">
                                <div class="card-body p-0">
                                    <img src="{{ asset('assets/uploads/category/'.$tcategory->image) }}" class="rounded-circle mb-3 border-3 border-light shadow-sm" style="width: 100px; height: 100px; object-fit: cover;" alt="Category">
                                    <h6 class="fw-bold">{{ $tcategory->name }}</h6>
                                </div>
                            </div>
                        </a>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    {{-- 3. Trending Products Section --}}
    <div class="py-5 bg-light">
        <div class="container">
            <div class="row">
                <div class="col-md-12 d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <h3 class="fw-bold mb-0">Trending Products</h3>
                        <div class="underline" style="width: 50px; height: 3px; background-color: #0d6efd; margin-top: 5px;"></div>
                    </div>
                    <a href="{{ route('frontend.category') }}" class="btn btn-outline-primary btn-sm px-4 rounded-pill">View All</a>
                </div>

                @foreach ($featured_products as $prod)
                    <div class="col-md-3 col-sm-6 mb-4">
                        <div class="card product-card shadow-sm border-0 h-100 position-relative overflow-hidden">
                            {{-- Trending Badge --}}
                            <span class="badge bg-danger position-absolute top-0 start-0 m-2 px-2 py-1 rounded-1">Hot</span>

                            {{-- Product Image --}}
                            <div class="text-center p-3 bg-white">
                                <a href="{{ route('product.view', [$prod->category->slug, $prod->slug]) }}">
                                    <img src="{{ asset('assets/uploads/products/'.$prod->image) }}" class="img-fluid" style="height: 180px; object-fit: contain;" alt="Product Image">
                                </a>
                            </div>

                            <div class="card-body d-flex flex-column">
                                {{-- Category Name --}}
                                <p class="mb-1 text-muted small text-uppercase fw-bold" style="font-size: 11px;">{{ $prod->category->name }}</p>

                                {{-- Product Name --}}
                                <h5 class="card-title mb-auto">
                                    <a href="{{ route('product.view', [$prod->category->slug, $prod->slug]) }}" class="text-decoration-none text-dark fw-bold" style="font-size: 16px;">
                                        {{ Str::limit($prod->name, 40) }}
                                    </a>
                                </h5>

                                {{-- Price Section --}}
                                <div class="d-flex justify-content-between align-items-center mt-3">
                                    <div>
                                        <span class="text-primary fw-bold fs-5">{{ $prod->selling_price }} ৳</span>
                                        @if($prod->original_price > $prod->selling_price)
                                            <span class="text-muted text-decoration-line-through ms-2 small">{{ $prod->original_price }} ৳</span>
                                        @endif
                                    </div>
                                </div>
                            </div>

                            {{-- View Button --}}
                            <div class="card-footer bg-white border-0 p-0">
                                <a href="{{ route('product.view', [$prod->category->slug, $prod->slug]) }}" class="btn btn-primary w-100 rounded-0 py-2">
                                    <i class="fa fa-eye me-1"></i> View Details
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    {{-- Extra Styling for Hover Effects --}}
    <style>
        .category-card-hover {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        .category-card-hover:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.1) !important;
        }
        .product-card {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        .product-card:hover {
            box-shadow: 0 10px 25px rgba(0,0,0,0.15) !important;
            transform: translateY(-5px);
        }
        .product-card .btn-primary {
            opacity: 0;
            transform: translateY(100%);
            transition: all 0.3s ease;
        }
        .product-card:hover .btn-primary {
            opacity: 1;
            transform: translateY(0);
        }
    </style>
@endsection
