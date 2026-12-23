@extends('layouts.app')

@section('content')

<h1>{{ $titlePage }}</h1>

@if ($errors->any())
    <div class="alert alert-danger">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form class="form form-input" enctype="multipart/form-data" action="/posts" method="POST">
    @csrf
    <div class="mb-2">
        <label class="form-label" for="category_id">Category</label>
        <select class="form-select" aria-label="Category" name="category_id">
            @foreach ($categories as $category)
                <option @if ($category->id) == old('category_id') selected @endif value="{{ $category->id }}">{{ $category->name }}</option>
            @endforeach
        </select>
        @error('category_id')
        <div class="invalid-feedback">
            {{ $message }}
        </div>
        @enderror
    </div>

    <div class="mb-2">
        <label class="form-label" for="title">Title</label>
        <input value="{{ old('title') }}" class="form-control @error('title') is-invalid @enderror" type="text" name="title" id="title">
        @error('title')
        <div class="invalid-feedback">
            {{$message}}
        </div>
        @enderror
    </div>

    <div class="mb-3">
        <label for="cover" class="form-label">Cover</label>
        <input class="form-control" type="file" id="cover" name="cover">
    </div>

    <div class="mb-2">
        <label class="form-label" for="status">Status</label>
        <input value="{{ old('status') }}" class="form-control @error('status') is-invalid @enderror" type="text" name="status" id="status">
        @error('status')
        <div class="invalid-feedback">
            {{$message}}
        </div>
        @enderror
    </div>

    <div class="mb-2">
        <label class="form-label" for="konten">Konten</label>
        <textarea class="form-control @error('konten') is-invalid @enderror" name="content" id="konten" cols="30" rows="10">{{ old('content') }}</textarea>
        @error('content')
        <div class="invalid-feedback">
            {{$message}}
        </div>
        @enderror
    </div>

    {{-- <br> --}}
    
    <button type="submit" class="btn btn-primary" >Save</button>
</form>



@endsection