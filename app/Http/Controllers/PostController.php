<?php

namespace App\Http\Controllers;
use App\Models\Post;

class PostController extends Controller
{
    public function index()
    {
        // Fetch all posts from the database
        $posts = Post::all();

        // Return the view with the posts data
        return view('posts.index', compact('posts'));
    }
}
