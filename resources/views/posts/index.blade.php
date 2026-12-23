@extends('layouts.app')


@section('content')

<h1>Ini adalah Halaman Posts</h1>

<a href="/posts/create" class="btn btn-primary">Create Post</a>

<table class="table table-striped">
    <thead>
        <tr>
            <th>Judul Artikel</th>
            <th>Status</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($posts as $post)
        <tr>
            <td>{{ $post->title }}</td>
            <td>{{ $post->status }}</td>
        </tr>
        @empty
        <tr>
            <td colspan="2">Belum ada artikel.</td>
        </tr>
        @endforelse

    </tbody>
    
</table>
{{ $posts->links() }}



@endsection