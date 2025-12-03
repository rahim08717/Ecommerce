@extends('layouts.admin')

@section('content')
<div class="container py-5">
    <div class="card">
        <div class="card-header">
            <h4>Edit Category
                 <a href="{{ route('categories.index') }}" class="btn btn-danger float-end">Back</a>
            </h4>
        </div>
        <div class="card-body">
            <form action="{{ route('categories.update', $category->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT') {{-- Important for Update --}}

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label>Name</label>
                        <input type="text" value="{{ $category->name }}" class="form-control" name="name" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label>Slug</label>
                        <input type="text" value="{{ $category->slug }}" class="form-control" name="slug" required>
                    </div>
                    <div class="col-md-12 mb-3">
                        <label>Description</label>
                        <textarea name="description" rows="3" class="form-control" required>{{ $category->description }}</textarea>
                    </div>
                    <div class="col-md-6 mb-3">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="status" {{ $category->status == "1" ? 'checked' : '' }}>
                            <label class="form-check-label">Status (Hidden)</label>
                        </div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="popular" {{ $category->popular == "1" ? 'checked' : '' }}>
                            <label class="form-check-label">Popular</label>
                        </div>
                    </div>

                    <div class="col-md-12"><hr><h5>SEO Tags</h5></div>

                    <div class="col-md-12 mb-3">
                        <label>Meta Title</label>
                        <input type="text" value="{{ $category->meta_title }}" class="form-control" name="meta_title" required>
                    </div>
                    <div class="col-md-12 mb-3">
                        <label>Meta Keywords</label>
                        <textarea name="meta_keywords" rows="3" class="form-control" required>{{ $category->meta_keywords }}</textarea>
                    </div>
                    <div class="col-md-12 mb-3">
                        <label>Meta Description</label>
                        <textarea name="meta_desc" rows="3" class="form-control" required>{{ $category->meta_desc }}</textarea>
                    </div>
                    <div class="col-md-12 mb-3">
                        <label>Current Image</label>
                        @if($category->image)
                            <img src="{{ asset('assets/uploads/category/'.$category->image) }}" class="cate-image" width="100px">
                        @endif
                        <br><br>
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
