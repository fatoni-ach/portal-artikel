<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PostController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $titlePage = 'Daftar Artikel Terbaru';

        $posts = Post::with('category')->latest()->paginate(10);

        return view('posts.index', compact('titlePage', 'posts'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $titlePage = 'Halaman Create Post';

        $categories = Category::get();

        return view('posts.create', compact('titlePage', 'categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // dd($request->all());
        $data = $request->validate([
            'category_id' => 'required',
            'title' => 'required|max:200',
            'content' => 'required|min:20',
            'status' => 'required|in:draft,published',
        ]);

        // dd($data);
        $data['slug'] = Str::slug($data['title']);

        Post::create($data);

        return redirect('/posts')->with('success', 'Artikel berhasil disimpan');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
