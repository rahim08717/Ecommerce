@extends('layouts.app')

@section('title')
    Track Order
@endsection

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0">Track Your Order</h4>
                </div>
                <div class="card-body">
                    <form action="{{ route('order.track.submit') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label">Enter Phone Number OR Tracking Invoice ID</label>
                            <div class="input-group">
                                <input type="text" name="tracking_no" class="form-control" placeholder="Example: 1234567890 or INV-1234" required>
                                <button type="submit" class="btn btn-primary"> <i class="fa fa-search"></i> Track Now</button>
                            </div>
                        </div>
                    </form>

                    @if (session('status'))
                        <div class="alert alert-danger mt-3">
                            {{ session('status') }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
