<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Comment; 
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CommentController extends Controller
{
    public function store(Request $request, Post $post)
    {
        // পোস্টটি পাবলিক কি না চেক করা
        if ($post->visibility !== 'public') {
            abort(403);
        }

        $validated = $request->validate([
            'content' => 'required|string',
            'parent_id' => 'nullable|exists:comments,id',
        ]);

        // কমেন্ট তৈরি করা
        $comment = $post->comments()->create([
            'user_id' => Auth::id(),
            'content' => $validated['content'],
            'parent_id' => $validated['parent_id'] ?? null,
        ]);

        // ইউজারের তথ্যসহ লোড করা
        $comment->load('user');

        return response()->json($comment, 201);
    }
}