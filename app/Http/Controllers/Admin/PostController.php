<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Post;
use Illuminate\Http\Request;

// Posts: list (index), add (store), edit (update) and delete (destroy).
// The add, edit and delete forms open in Bootstrap modals on the index page.
class PostController extends Controller
{
    // The same rules check the Add form and the Edit form
    private const RULES = [
        'title' => 'required|string|max:255',
        'description' => 'required|string|max:5000',
    ];

    public function index(Request $request)
    {
        $search = $request->query('search');

        $posts = Post::with('user')
            ->when($search, fn ($query) => $query->where('title', 'like', "%{$search}%"))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.posts.index', compact('posts', 'search'));
    }

    public function store(Request $request)
    {
        $data = $request->validate(self::RULES);

        // Creating through the relation fills in user_id with the logged-in user
        $post = $request->user()->posts()->create($data);

        return back()->with('success', "Post \"{$post->title}\" added.");
    }

    public function update(Request $request, Post $post)
    {
        $data = $request->validate(self::RULES);
        $post->update($data);

        return back()->with('success', "Post \"{$post->title}\" updated.");
    }

    public function destroy(Post $post)
    {
        $post->delete();

        return back()->with('success', "Post \"{$post->title}\" deleted.");
    }
}
