<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Bookmark;
use Illuminate\Support\Facades\Auth; 

class BookmarkController extends Controller
{
    public function toggle(Post $post)
    {
        $bookmark = Bookmark::where('user_id', Auth::id())
                            ->where('post_id', $post->id)
                            ->first();

        if ($bookmark) {
            $bookmark->delete();
            $bookmarked = false;
        } else {
            Bookmark::create([
                'user_id' => Auth::id(),
                'post_id' => $post->id
            ]);
            $bookmarked = true;
        }

        return response()->json(['bookmarked' => $bookmarked]);
    }
}