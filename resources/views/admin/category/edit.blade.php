
@extends('admin.layout.layout')

@section('content')
<h2>Edit Category</h2>

<form action="{{ route('admin.category.update', $category) }}" method="POST">
    @csrf
    @method('PUT')

    {{-- Name --}}
    <div class="mb-3">
        <label>Name</label>
        <input type="text" name="name" class="form-control"
               value="{{ $category->name }}">

        @error('name')
            <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>

    <button class="btn btn-primary">Update</button>
</form>
@endsection---

