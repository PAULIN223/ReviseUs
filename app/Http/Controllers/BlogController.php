<?php

namespace App\Http\Controllers;

use App\Models\BlogPost;
use Illuminate\Http\Request;

class BlogController extends Controller
{
    public function index()
    {
        $blogPosts = BlogPost::latest()->paginate(10);
        return view('blog.index', compact('blogPosts'));
    }

    public function show($id)
    {
        $blogPost = BlogPost::findOrFail($id);
        return view('blog.show', compact('blogPost'));
    }
}
