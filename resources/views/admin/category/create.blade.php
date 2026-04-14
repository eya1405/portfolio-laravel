@extends('admin.layout.layout')

@section('content')
<h2>Add Category</h2>

<form action="{{ route('admin.category.store') }}" method="POST">
    @csrf

    {{-- Name --}}
    <div class="mb-3">
        <label>Name</label>
        <input type="text" name="name" class="form-control">

        @error('name')
            <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>

    <button class="btn btn-success">Save</button>
</form>
@endsection