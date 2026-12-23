<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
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
            'cover' => 'nullable|image|mimes:jpg,png|max:2048'
        ]);
        
        if ($request->hasFile('cover')) {
            $data['cover'] = $request->file('cover')
                                ->store('covers', 'public');
        }

        // dd($data);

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
        $titlePage = "Halaman Edit Post";
        $post = Post::find($id);

        $categories = Category::get();

        return view('posts.edit', compact('titlePage','post', 'categories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $data = $request->validate([
            'category_id' => 'required',
            'title' => 'required|max:200',
            'content' => 'required|min:20',
            'status' => 'required|in:draft,published',
        ]);

        $data['slug'] = Str::slug($data['title']);

        $post = Post::find($id);

        if(empty($post)){
            abort(404);
        }

        if ($request->hasFile('cover')) {
            $data['cover'] = $request->file('cover')
                                ->store('covers', 'public');
            Storage::disk('public')->delete($post->cover);
        }

        $post->update($data);

        return redirect('/posts')->with('success', 'Artikel berhasil diperbaharui');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $post = Post::find($id);

        if(empty($post)){
            abort(404);
        }

        $post->delete();

        return redirect('/posts')->with('success', 'Artikel berhasil dihapus');
    }
}
