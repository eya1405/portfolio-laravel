@extends('admin.layout.layout')

@section('content')

<div class="container">

    <h2>Product Details</h2>

    <div class="border p-3 rounded">

        <p><strong>Category:</strong> {{ $product->category->name }}</p>

        <p><strong>Title:</strong> {{ $product->title }}</p>

        <p><strong>Description:</strong> {{ $product->description }}</p>

        <p><strong>Image:</strong></p>
        <img src="{{ asset('storage/'.$product->image) }}" width="200">

        <br><br>

        <a href="{{ route('admin.product.index') }}" class="btn btn-secondary">
            Back
        </a>

    </div>

</div>

@endsection---