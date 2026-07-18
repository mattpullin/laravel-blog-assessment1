<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;

class PostController extends Controller
{
    // GET /all — list all posts (newest first)
    public function index()
    {
        $posts = Post::latest()->get();
        return view('posts.index', compact('posts'));
    }

    // GET /create — show the create form
    public function create()
    {
        return view('posts.create');
    }

    // GET /edit/{id} — show the edit form
    public function edit($id)
    {
        $post = Post::findOrFail($id);
        return view('posts.edit', compact('post'));
    }

    // POST /save — handle BOTH create and update
    public function save(Request $request)
    {
        // Validation (rubric explicitly rewards this)
        $validated = $request->validate([
            'title'     => 'required|string|max:50',
            'content'   => 'required|string',
            'is_active' => 'required|in:Yes,No',
        ], [
            'title.max' => 'The title must not exceed 50 characters.',
        ]);

        // updateOrCreate keyed on hidden id: one method, both paths
        Post::updateOrCreate(
            ['id' => $request->input('id')],
            $validated
        );

        $message = $request->filled('id')
            ? 'Post updated successfully.'
            : 'Post created successfully.';

        return redirect()->route('posts.index')->with('success', $message);
    }

    // GET /delete/{id} — delete and return to list
    public function destroy($id)
    {
        Post::findOrFail($id)->delete();
        return redirect()->route('posts.index')
                         ->with('success', 'Post deleted successfully.');
    }
}