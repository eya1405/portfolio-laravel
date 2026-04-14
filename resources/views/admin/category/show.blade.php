@extends('admin.layout.layout')

@section('content')
<h2>Category Details</h2>

<div class="card p-3">

    <p><strong>ID:</strong> {{ $category->id }}</p>
    <p><strong>Name:</strong> {{ $category->name }}</p>
    <p><strong>Slug:</strong> {{ $category->slug }}</p>

    <hr>

    <h4>Products in this category</h4>

    @if($category->products->count())
        <ul>
            @foreach($category->products as $product)
                <li>{{ $product->title }}</li>
            @endforeach
        </ul>
    @else
        <p>No products found.</p>
    @endif

    <a href="{{ route('admin.category.index') }}" class="btn btn-secondary mt-3">
        Back
    </a>

</div>
@endsection