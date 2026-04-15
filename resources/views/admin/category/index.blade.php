@extends('admin.layout.layout')
@section('title', 'Categories')

@section('content')
<div class="flex items-center justify-between mb-6">
    <div>
        <div class="page-heading">Categories</div>
        <div class="page-sub">{{ $categories->count() }} categor{{ $categories->count() != 1 ? 'ies' : 'y' }} defined</div>
    </div>
    <a href="{{ route('admin.category.create') }}" class="btn btn-primary">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
        New Category
    </a>
</div>

<div class="card">
    @if($categories->isEmpty())
        <div style="padding:60px 20px;text-align:center">
            <div style="color:var(--text-dim);font-size:14px">No categories yet.</div>
            <a href="{{ route('admin.category.create') }}" class="btn btn-primary" style="margin-top:16px">Add your first category</a>
        </div>
    @else
        <table class="data-table">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Slug</th>
                    <th>Created</th>
                    <th style="text-align:right">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($categories as $category)
                <tr>
                    <td class="col-primary">{{ $category->name }}</td>
                    <td style="font-family:monospace;font-size:12px;color:var(--text-dim)">{{ $category->slug }}</td>
                    <td style="color:var(--text-dim);font-size:12px">{{ $category->created_at->diffForHumans() }}</td>
                    <td>
                        <div style="display:flex;gap:6px;justify-content:flex-end">
                            <a href="{{ route('admin.category.show', $category) }}" class="btn btn-info-ghost btn-sm">View</a>
                            <a href="{{ route('admin.category.edit', $category) }}" class="btn btn-warning-ghost btn-sm">Edit</a>
                            <form action="{{ route('admin.category.destroy', $category) }}" method="POST" style="display:inline">
                                @csrf @method('DELETE')
                                <button class="btn btn-danger-ghost btn-sm" onclick="return confirm('Delete this category?')">Delete</button>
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