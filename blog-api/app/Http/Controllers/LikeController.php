<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Like;
use Illuminate\Support\Facades\Auth;

class LikeController extends Controller
{
    public function toggle(Post $post)
    {
        // চেক করুন ইউজার লাইক দিয়েছে কি না
        $like = Like::where('user_id', Auth::id())->where('post_id', $post->id)->first();

        if ($like) {
            $like->delete(); // আগে লাইক থাকলে সেটি রিমুভ হবে
            $liked = false;
        } else {
            Like::create([
                'user_id' => Auth::id(), 
                'post_id' => $post->id
            ]); // লাইক না থাকলে নতুন লাইক তৈরি হবে
            $liked = true;
        }

        $likesCount = $post->likes()->count();

        return response()->json(['liked' => $liked, 'likes_count' => $likesCount]);
    }
}