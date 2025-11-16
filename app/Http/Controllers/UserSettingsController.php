<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Bookmark;
use App\Models\Content;
use App\Models\Gallery;
use Illuminate\Support\Facades\Auth;

class UserSettingsController extends Controller
{
    public function index()
    {
        return view('user.settings.index');
    }

    public function profile()
    {
        $user = Auth::user();
        return view('user.settings.profile', compact('user'));
    }

    public function updateProfile(Request $request)
    {
        $user = Auth::user();
        
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
        ]);
        
        $user->name = $request->name;
        $user->email = $request->email;
        
        if ($request->filled('password')) {
            $request->validate([
                'password' => 'required|string|min:8|confirmed',
            ]);
            $user->password = bcrypt($request->password);
        }
        
        $user->save();
        
        return redirect()->route('user.settings.profile')->with('success', 'Profile updated successfully');
    }

    public function bookmarks()
    {
        $user = Auth::user();
        
        // Get all bookmarks for the current user
        $bookmarks = Bookmark::where('user_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->get();
        
        $bookmarkedItems = [];
        
        foreach ($bookmarks as $bookmark) {
            $item = null;
            
            if ($bookmark->bookmarkable_type === 'App\\Models\\Content') {
                $content = Content::find($bookmark->bookmarkable_id);
                if ($content) {
                    $item = [
                        'id' => $content->id,
                        'type' => 'photo',
                        'title' => $content->title,
                        'description' => $content->description,
                        'thumbnail' => $content->thumbnail,
                        'url' => route('view.foto.detail', $content->id),
                        'data' => $content,
                        'interactions' => [
                            'likes' => $content->likes_count,
                            'bookmarks' => $content->bookmarks_count,
                            'shares' => $content->shares_count,
                            'comments' => $content->comments_count,
                            'user_liked' => $content->isLikedBy($user->id),
                            'user_bookmarked' => true // Already bookmarked
                        ],
                        'created_at' => $content->created_at
                    ];
                }
            } elseif ($bookmark->bookmarkable_type === 'App\\Models\\Gallery') {
                $gallery = Gallery::find($bookmark->bookmarkable_id);
                if ($gallery) {
                    $item = [
                        'id' => $gallery->id,
                        'type' => 'gallery',
                        'title' => $gallery->title,
                        'description' => $gallery->description,
                        'thumbnail' => $gallery->thumbnail,
                        'url' => route('view.gallery.detail', $gallery->id),
                        'data' => $gallery,
                        'interactions' => [
                            'likes' => $gallery->likes_count,
                            'bookmarks' => $gallery->bookmarks_count,
                            'shares' => $gallery->shares_count,
                            'comments' => $gallery->comments_count,
                            'user_liked' => $gallery->isLikedBy($user->id),
                            'user_bookmarked' => true // Already bookmarked
                        ],
                        'created_at' => $gallery->created_at
                    ];
                }
            }
            
            if ($item) {
                $bookmarkedItems[] = $item;
            }
        }
        
        return view('user.settings.bookmarks', compact('bookmarkedItems'));
    }
}