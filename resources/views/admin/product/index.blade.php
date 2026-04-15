@extends('admin.layout.layout')
@section('title', 'Products')

@section('content')
<div class="flex items-center justify-between mb-6">
    <div>
        <div class="page-heading">Products</div>
        <div class="page-sub">{{ $products->count() }} item{{ $products->count() != 1 ? 's' : '' }} in your portfolio</div>
    </div>
    <a href="{{ route('admin.product.create') }}" class="btn btn-primary">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
        New Product
    </a>
</div>

<div class="card">
    @if($products->isEmpty())
        <div style="padding:60px 20px;text-align:center">
            <div style="color:var(--text-dim);font-size:14px">No products yet.</div>
            <a href="{{ route('admin.product.create') }}" class="btn btn-primary" style="margin-top:16px">Add your first product</a>
        </div>
    @else
        <table class="data-table">
            <thead>
                <tr>
                    <th>Title</th>
                    <th>Category</th>
                    <th>Description</th>
                    <th>Updated</th>
                    <th style="text-align:right">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($products as $product)
                <tr>
                    <td class="col-primary">{{ Str::limit($product->title, 25) }}</td>
                    <td>
                        <span class="badge badge-accent">{{ Str::limit($product->category->name, 18) }}</span>
                    </td>
                    <td>{{ Str::limit($product->description, 35) }}</td>
                    <td style="color:var(--text-dim);font-size:12px">{{ $product->updated_at->diffForHumans() }}</td>
                    <td>
                        <div style="display:flex;gap:6px;justify-content:flex-end">
                            <a href="{{ route('admin.product.show', $product) }}" class="btn btn-info-ghost btn-sm">View</a>
                            <a href="{{ route('admin.product.edit', $product) }}" class="btn btn-warning-ghost btn-sm">Edit</a>
                            <form action="{{ route('admin.product.destroy', $product) }}" method="POST" style="display:inline">
                                @csrf @method('DELETE')
                                <button class="btn btn-danger-ghost btn-sm" onclick="return confirm('Delete this product?')">Delete</button>
                            </form>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</div>
@endsection