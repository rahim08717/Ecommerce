@extends('layouts.admin')

@section('content')
<div class="container py-5">
    <div class="card">
        <div class="card-header">
            <h4>Edit Product
                <a href="{{ route('products.index') }}" class="btn btn-danger float-end">Back</a>
            </h4>
        </div>
        <div class="card-body">
            <form action="{{ route('products.update', $product->id) }}" method="POST" enctype="multipart/form-data">
                @method('PUT')
                @csrf
                <div class="row">
                    <div class="col-md-12 mb-3">
                        <select class="form-select" name="category_id">
                            <option value="">Select a Category</option>
                            @foreach($category as $item)
                                <option value="{{ $item->id }}" {{ $product->category_id == $item->id ? 'selected':'' }}>
                                    {{ $item->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Same fields as Add page but with value="{{ $product->field }}" -->
                    <div class="col-md-6 mb-3">
                        <label>Name</label>
                        <input type="text" class="form-control" name="name" value="{{ $product->name }}">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label>Slug</label>
                        <input type="text" class="form-control" name="slug" value="{{ $product->slug }}">
                    </div>
                    <div class="col-md-12 mb-3">
                        <label>Small Description</label>
                        <textarea name="small_description" class="form-control">{{ $product->small_description }}</textarea>
                    </div>
                    <div class="col-md-12 mb-3">
                        <label>Description</label>
                        <textarea name="description" class="form-control">{{ $product->description }}</textarea>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label>Original Price</label>
                        <input type="number" class="form-control" name="original_price" value="{{ $product->original_price }}">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label>Selling Price</label>
                        <input type="number" class="form-control" name="selling_price" value="{{ $product->selling_price }}">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label>Quantity</label>
                        <input type="number" class="form-control" name="qty" value="{{ $product->qty }}">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label>Tax</label>
                        <input type="number" class="form-control" name="tax" value="{{ $product->tax }}">
                    </div>
                    <div class="col-md-6 mb-3">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="status" {{ $product->status == "1" ? 'checked' : '' }}>
                            <label class="form-check-label">Status</label>
                        </div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="trending" {{ $product->trending == "1" ? 'checked' : '' }}>
                            <label class="form-check-label">Trending</label>
                        </div>
                    </div>

                    <div class="col-md-12 mb-3">
                        <label>Meta Title</label>
                        <input type="text" class="form-control" name="meta_title" value="{{ $product->meta_title }}">
                    </div>
                    <div class="col-md-12 mb-3">
                        <label>Meta Keywords</label>
                        <textarea name="meta_keywords" class="form-control">{{ $product->meta_keywords }}</textarea>
                    </div>
                    <div class="col-md-12 mb-3">
                        <label>Meta Description</label>
                        <textarea name="meta_description" class="form-control">{{ $product->meta_description }}</textarea>
                    </div>

                    <div class="col-md-12 mb-3">
                        <label>Current Image</label>
                        @if($product->image)
                            <img src="{{ asset('assets/uploads/products/'.$product->image) }}" width="100px">
                        @endif
                        <br>
                        <label>Change Image</label>
                        <input type="file" name="image" class="form-control">
                    </div>

                    <div class="col-md-12">
                        <button type="submit" class="btn btn-primary">Update</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
