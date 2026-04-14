@extends('admin.layout.layout')

@section('content')

<div class="container">

    <h2 class="mb-4">Products</h2>

    {{-- Create button --}}
    <div class="row mb-3 justify-content-center">
        <div class="col-12 d-flex justify-content-end">
            <a class="btn btn-sm btn-primary" href="{{ route('admin.product.create') }}">
                Create
            </a>
        </div>
    </div>

    {{-- Products list --}}
    @foreach($products as $product)
        <div class="row mb-2 align-items-center border p-2 rounded">

            {{-- Category name --}}
            <div class="col-md">
                {{ Str::limit($product->category->name, 20) }}
            </div>

            {{-- Title --}}
            <div class="col-md">
                {{ Str::limit($product->title, 20) }}
            </div>

            {{-- Description --}}
            <div class="col-md">
                {{ Str::limit($product->description, 30) }}
            </div>

            {{-- Date --}}
            <div class="col-md">
                {{ $product->updated_at->diffForHumans() }}
            </div>

            {{-- Actions --}}
            <div class="col-md-auto d-flex gap-2">

                <a href="{{ route('admin.product.show', $product) }}" class="btn btn-info btn-sm">
                    View
                </a>

                <a href="{{ route('admin.product.edit', $product) }}" class="btn btn-warning btn-sm">
                    Edit
                </a>

                <form action="{{ route('admin.product.destroy', $product) }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-danger btn-sm">Delete</button>
                </form>

            </div>

        </div>
    @endforeach

</div>

@endsection