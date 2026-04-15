@extends('admin.layout.layout')
@section('title', 'Dashboard')

@section('content')

@php
    $heroCount = \App\Models\Hero::count();
    $categoryCount = \App\Models\Category::count();
    $productCount = \App\Models\Product::count();
    $recentProducts = \App\Models\Product::with('category')->latest()->take(5)->get();
    $recentCategories = \App\Models\Category::latest()->take(5)->get();
@endphp

<div class="page-header">
    <div class="page-heading">Welcome back, {{ explode(' ', auth()->user()->name)[0] }} 👋</div>
    <div class="page-sub">Here's what's happening with your portfolio today.</div>
</div>

{{-- STATS --}}
<div style="display:grid;grid-template-columns:repeat(3,1fr);gap:16px;margin-bottom:28px">

    <div style="background:var(--surface);border:1px solid var(--border);border-radius:var(--radius-lg);padding:20px;display:flex;align-items:center;gap:16px">
        <div style="width:44px;height:44px;border-radius:10px;background:var(--accent-soft);display:flex;align-items:center;justify-content:center;flex-shrink:0">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="var(--accent)" stroke-width="1.8">
                <circle cx="12" cy="8" r="4"/><path d="M4 20c0-4 3.6-7 8-7s8 3 8 7"/>
            </svg>
        </div>
        <div>
            <div style="font-size:11px;text-transform:uppercase;letter-spacing:0.8px;color:var(--text-dim);font-weight:500">Hero Sections</div>
            <div style="font-family:'Space Grotesk',sans-serif;font-size:28px;font-weight:600;color:var(--text);line-height:1.2;margin-top:2px">{{ $heroCount }}</div>
        </div>
    </div>

    <div style="background:var(--surface);border:1px solid var(--border);border-radius:var(--radius-lg);padding:20px;display:flex;align-items:center;gap:16px">
        <div style="width:44px;height:44px;border-radius:10px;background:rgba(17,205,239,0.1);display:flex;align-items:center;justify-content:center;flex-shrink:0">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="var(--info)" stroke-width="1.8">
                <path d="M3 6h18M3 12h18M3 18h12"/>
            </svg>
        </div>
        <div>
            <div style="font-size:11px;text-transform:uppercase;letter-spacing:0.8px;color:var(--text-dim);font-weight:500">Categories</div>
            <div style="font-family:'Space Grotesk',sans-serif;font-size:28px;font-weight:600;color:var(--text);line-height:1.2;margin-top:2px">{{ $categoryCount }}</div>
        </div>
    </div>

    <div style="background:var(--surface);border:1px solid var(--border);border-radius:var(--radius-lg);padding:20px;display:flex;align-items:center;gap:16px">
        <div style="width:44px;height:44px;border-radius:10px;background:rgba(45,206,137,0.1);display:flex;align-items:center;justify-content:center;flex-shrink:0">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="var(--success)" stroke-width="1.8">
                <rect x="2" y="3" width="9" height="9" rx="1"/><rect x="13" y="3" width="9" height="9" rx="1"/>
                <rect x="2" y="13" width="9" height="9" rx="1"/><rect x="13" y="13" width="9" height="9" rx="1"/>
            </svg>
        </div>
        <div>
            <div style="font-size:11px;text-transform:uppercase;letter-spacing:0.8px;color:var(--text-dim);font-weight:500">Products</div>
            <div style="font-family:'Space Grotesk',sans-serif;font-size:28px;font-weight:600;color:var(--text);line-height:1.2;margin-top:2px">{{ $productCount }}</div>
        </div>
    </div>

</div>

{{-- QUICK ACTIONS --}}
<div style="margin-bottom:28px">
    <div style="font-size:11px;text-transform:uppercase;letter-spacing:0.8px;color:var(--text-dim);font-weight:500;margin-bottom:14px">Quick Actions</div>
    <div style="display:flex;gap:10px;flex-wrap:wrap">
        <a href="{{ route('admin.hero.index') }}" class="btn btn-ghost btn-sm">
            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="8" r="4"/><path d="M4 20c0-4 3.6-7 8-7s8 3 8 7"/></svg>
            Edit Hero
        </a>
        <a href="{{ route('admin.category.create') }}" class="btn btn-ghost btn-sm">
            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
            New Category
        </a>
        <a href="{{ route('admin.product.create') }}" class="btn btn-primary btn-sm">
            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
            New Product
        </a>
        <a href="{{ route('index') }}" target="_blank" class="btn btn-ghost btn-sm">
            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/><polyline points="15 3 21 3 21 9"/><line x1="10" y1="14" x2="21" y2="3"/></svg>
            View Portfolio
        </a>
    </div>
</div>

{{-- TWO COLUMN --}}
<div style="display:grid;grid-template-columns:1fr 1fr;gap:20px">

    {{-- Recent Products --}}
    <div class="card">
        <div class="card-header">
            <div class="card-title">Recent Products</div>
            <a href="{{ route('admin.product.index') }}" style="font-size:12px;color:var(--accent);text-decoration:none">View all</a>
        </div>
        @if($recentProducts->isEmpty())
            <div style="padding:32px 20px;text-align:center;color:var(--text-dim);font-size:13px">No products yet</div>
        @else
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Title</th>
                        <th>Category</th>
                        <th>Added</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($recentProducts as $p)
                    <tr>
                        <td class="col-primary">{{ Str::limit($p->title, 22) }}</td>
                        <td>{{ $p->category->name ?? '—' }}</td>
                        <td>{{ $p->created_at->diffForHumans() }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>

    {{-- Categories --}}
    <div class="card">
        <div class="card-header">
            <div class="card-title">Categories</div>
            <a href="{{ route('admin.category.create') }}" style="font-size:12px;color:var(--accent);text-decoration:none">+ Add</a>
        </div>
        @if($recentCategories->isEmpty())
            <div style="padding:32px 20px;text-align:center;color:var(--text-dim);font-size:13px">No categories yet</div>
        @else
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Slug</th>
                        <th>Created</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($recentCategories as $c)
                    <tr>
                        <td class="col-primary">{{ $c->name }}</td>
                        <td>{{ $c->slug }}</td>
                        <td>{{ $c->created_at->diffForHumans() }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>

</div>

@endsection