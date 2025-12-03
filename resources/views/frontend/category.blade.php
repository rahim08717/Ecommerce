@extends('layouts.app')

@section('title')
    All Categories
@endsection

@section('content')
    <div class="py-5">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <h2 class="mb-4">All Categories</h2>
                </div>

                @foreach ($category as $cate)
                    <div class="col-md-3 mb-3">
                        {{-- Link to Specific Category Page using Named Route --}}
                        <a href="{{ route('view.category', $cate->slug) }}" class="text-decoration-none text-dark">
                            <div class="card shadow-sm h-100">
                                <img src="{{ asset('assets/uploads/category/'.$cate->image) }}" class="card-img-top" alt="Category Image" style="height: 150px; object-fit: cover;">
                                <div class="card-body">
                                    <h5>{{ $cate->name }}</h5>
                                    <p class="small">
                                        {{ $cate->description }}
                                    </p>
                                </div>
                            </div>
                        </a>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
@endsection
