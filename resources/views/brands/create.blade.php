@extends('template.master')
@section('pageTitle')
    Welcome to visit OnlineStore CPanel
@endsection
@section('headerBlock')
    <link rel="stylesheet" href="{{ asset('css/form.css') }}">
@endsection
@section('rightTitle')
    Welcome to visit OnlineStore CPanel
@endsection
@section('content')
    <div class="form-container">
        <div class="form-header">
        <h2>Add New Product</h2>
        </div>

        <form class="product-form" action="{{ route('brands.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
        <div class="form-grid">
            <!-- Brand -->
            <div class="form-group">
            <label for="brand">Brand</label>
            <input type="text" id="brandName" name="brandName" placeholder="e.g., Apple, Sony" required>
            </div>

            <!-- Description -->
            <div class="form-group full-width">
            <label for="description">Description</label>
            <textarea id="description" name="description" placeholder="Provide Brand details..."></textarea>
            </div>
        </div>

        <!-- Form Actions -->
        <div class="form-actions">
            <button type="reset" class="btn btn-reset">Reset</button>
            <button type="submit" class="btn btn-submit">submit</button>
        </div>

        </form>
    </div>
@endsection
