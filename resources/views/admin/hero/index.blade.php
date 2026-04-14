@extends('admin.layout.layout')

@section('title', 'Hero')

@section('content')
<div class="container mt-4">
  <div class="card">
    <div class="card-header fs-4 fw-bold">Hero</div>

    <div class="card-body">

      <div class="row mb-2 align-items-center small">

        <!-- Image -->
        <div class="col-md-1">
          @if(!empty($hero?->image))
            <img src="{{ asset('build/storage/' . $hero->image) }}" class="w-75" alt="hero image">
          @else
            <img src="{{ asset('build/assets/img/hero-bg.jpg') }}" class="w-75" alt="default avatar">
          @endif
        </div>

        <!-- Title -->
        <div class="col-md">
          {{ \Illuminate\Support\Str::limit($hero->title ?? 'No title', 50) }}
        </div>

        <!-- Slogan -->
        <div class="col-md">
          {{ \Illuminate\Support\Str::limit($hero->slogan ?? 'No slogan', 50) }}
        </div>

        <!-- Button link -->
        <div class="col-md">
          {{ \Illuminate\Support\Str::limit($hero->btn_link ?? 'No btn link', 50) }}
        </div>

        <!-- Edit button -->
        <div class="col-md-auto d-flex justify-content-end gap-2">
          <a class="btn btn-sm btn-outline-secondary"
             href="{{ route('admin.hero.edit', $hero->id) }}">
            Edit
          </a>
        </div>

      </div>

    </div>
  </div>
</div>
@endsection