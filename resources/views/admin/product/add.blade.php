@extends('layouts.admin')

@section('content')
<div class="container py-5">
    <div class="card">
        <div class="card-header">
            <h4>Add Product
                <a href="{{ route('products.index') }}" class="btn btn-danger float-end">Back</a>
            </h4>
        </div>
        <div class="card-body">
            <form action="{{ route('products.insert') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="row">
                    <!-- Category Select Dropdown -->
                    <div class="col-md-12 mb-3">
                        <select class="form-select" name="category_id" required>
                            <option value="">Select a Category</option>
                            @foreach($category as $item)
                                <option value="{{ $item->id }}">{{ $item->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>Name</label>
                        <input type="text" class="form-control" name="name" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label>Slug</label>
                        <input type="text" class="form-control" name="slug" required>
                    </div>

                    <div class="col-md-12 mb-3">
                        <label>Small Description</label>
                        <textarea name="small_description" rows="3" class="form-control" required></textarea>
                    </div>
                    <div class="col-md-12 mb-3">
                        <label>Description</label>
                        <textarea name="description" rows="3" class="form-control" required></textarea>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>Original Price</label>
                        <input type="number" class="form-control" name="original_price" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label>Selling Price</label>
                        <input type="number" class="form-control" name="selling_price" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>Quantity</label>
                        <input type="number" class="form-control" name="qty" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label>Tax</label>
                        <input type="number" class="form-control" name="tax" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="status">
                            <label class="form-check-label">Status (Hidden)</label>
                        </div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="trending">
                            <label class="form-check-label">Trending</label>
                        </div>
                    </div>

                    <div class="col-md-12 mb-3">
                        <label>Meta Title</label>
                        <input type="text" class="form-control" name="meta_title" required>
                    </div>
                    <div class="col-md-12 mb-3">
                        <label>Meta Keywords</label>
                        <textarea name="meta_keywords" rows="3" class="form-control" required></textarea>
                    </div>
                    <div class="col-md-12 mb-3">
                        <label>Meta Description</label>
                        <textarea name="meta_description" rows="3" class="form-control" required></textarea>
                    </div>

                    <div class="col-md-12 mb-3">
                        <label>Image</label>
                        <input type="file" name="image" class="form-control" required>
                    </div>

                    <div class="col-md-12">
                        <button type="submit" class="btn btn-primary">Submit</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
