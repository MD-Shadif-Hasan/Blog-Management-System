<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Tag;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class PostController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        if ($user) {
            $user->load(['likes', 'bookmarks']);
        }

        $posts = Post::where('visibility', 'public')
            ->orWhere('user_id', Auth::id())
            ->with(['user', 'tags'])
            ->latest()
            ->get();

        $posts = $posts->map(function ($post) use ($user) {
            $post->loadCount('likes');
            return array_merge($post->toArray(), [
                'is_liked' => $user ? $user->likes->contains('post_id', $post->id) : false,
                'is_bookmarked' => $user ? $user->bookmarks->contains('post_id', $post->id) : false,
            ]);
        });

        return response()->json($posts);
    }

    public function myPosts()
    {
        $posts = Post::where('user_id', Auth::id())
            ->with(['user', 'tags'])
            ->latest()
            ->get();

        $user = Auth::user();
        if ($user) {
            $user->load(['likes', 'bookmarks']);
        }

        $posts = $posts->map(function ($post) use ($user) {
            $post->loadCount('likes');
            return array_merge($post->toArray(), [
                'is_liked' => $user ? $user->likes->contains('post_id', $post->id) : false,
                'is_bookmarked' => $user ? $user->bookmarks->contains('post_id', $post->id) : false,
            ]);
        });

        return response()->json($posts);
    }

    public function show(Post $post)
    {
        
        if ($post->visibility === 'private' && (int)$post->user_id !== (int)Auth::id()) {
            return response()->json(['message' => 'Unauthorized access'], 403);
        }

        $post->load(['user', 'tags', 'comments.user', 'comments.children']);
        $post->loadCount('likes');

        $user = Auth::user();
        return response()->json(array_merge($post->toArray(), [
            'is_liked' => $user ? $user->likes->contains('post_id', $post->id) : false,
            'is_bookmarked' => $user ? $user->bookmarks->contains('post_id', $post->id) : false,
        ]));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'visibility' => 'required|in:public,private',
            'tags' => 'nullable|array',
        ]);

        $post = Auth::user()->posts()->create($validated);

        if ($request->hasFile('image')) {
            $post->image = $request->file('image')->store('posts', 'public');
            $post->save();
        }

        if (isset($validated['tags'])) {
            $tagIds = [];
            foreach ($validated['tags'] as $tagName) {
                $tag = Tag::firstOrCreate(['name' => $tagName]);
                $tagIds[] = $tag->id;
            }
            $post->tags()->sync($tagIds);
        }

        return response()->json($post->load('tags'), 201);
    }

    public function update(Request $request, Post $post)
    {
       
        if ((int)$post->user_id !== (int)Auth::id()) {
            return response()->json(['message' => 'Unauthorized Action'], 403);
        }

        $validated = $request->validate([
            'title' => 'sometimes|required|string|max:255',
            'content' => 'sometimes|required|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'visibility' => 'sometimes|required|in:public,private',
            'tags' => 'nullable|array',
        ]);

        $post->update($validated);

        if ($request->hasFile('image')) {
            if ($post->image) {
                Storage::disk('public')->delete($post->image);
            }
            $post->image = $request->file('image')->store('posts', 'public');
            $post->save();
        }

        if (isset($validated['tags'])) {
            $tagIds = [];
            foreach ($validated['tags'] as $tagName) {
                $tag = Tag::firstOrCreate(['name' => $tagName]);
                $tagIds[] = $tag->id;
            }
            $post->tags()->sync($tagIds);
        }

        return response()->json($post->load('tags'));
    }

    public function destroy(Post $post)
    {
        if ((int)$post->user_id !== (int)Auth::id()) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        if ($post->image) {
            Storage::disk('public')->delete($post->image);
        }

        $post->delete();
        return response()->json(['message' => 'Post deleted successfully'], 200);
    }
}