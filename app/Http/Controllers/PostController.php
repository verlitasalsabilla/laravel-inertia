<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;
use Inertia\Inertia;

class PostController extends Controller
{
    // Menampilkan daftar post dan menerapkan pencarian jika kata kunci diberikan.
    public function index(Request $request)
    {
        $search = trim((string) $request->input('search', ''));

        $query = Post::query();

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('content', 'like', "%{$search}%");
            });
        }

        $posts = $query->latest()->get();

        return Inertia::render('Post/Index', [
            'posts' => $posts,
            'search' => $search,
        ]);
    }

    // Membuka formulir untuk membuat post baru.
    public function create()
    {
        return Inertia::render('Post/Create');
    }

    // Memvalidasi lalu menyimpan post baru sebelum kembali ke daftar.
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
        ]);

        Post::create([
            'title' => $validated['title'],
            'content' => $validated['content'],
        ]);

        return redirect()->route('posts.index')->with('message', 'Data berhasil ditambahkan');
    }

    // Menampilkan formulir edit dengan data post yang dipilih.
    public function edit(Post $post)
    {
        return Inertia::render('Post/Edit', [
            'post' => $post,
        ]);
    }

    // Memvalidasi perubahan lalu memperbarui post yang dipilih.
    public function update(Request $request, Post $post)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
        ]);

        $post->update([
            'title' => $validated['title'],
            'content' => $validated['content'],
        ]);

        return redirect()->route('posts.index')->with('message', 'Data berhasil diupdate');
    }

    // Menghapus post yang dipilih dan mengembalikan pengguna ke daftar.
    public function destroy(Post $post)
    {
        $post->delete();

        return redirect()->route('posts.index')->with('message', 'Data berhasil dihapus');
    }
}

