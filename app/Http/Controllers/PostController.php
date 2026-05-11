<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Post;
use App\Models\Contact;

class PostController extends Controller
{
    public function create()
    {
        return view('create-post');
    }

    public function store(Request $request)
    {
        Post::create([
            'title' => $request->title,
            'category' => $request->category,
            'content' => $request->content,
            'image' => $request->image
        ]);

        return redirect('/');
    }

    public function delete($id)
    {
        $post = Post::findOrFail($id);

        $post->delete();

        return redirect('/');
    }

    public function edit($id)
    {
        $post = Post::findOrFail($id);

        return view('edit-post', compact('post'));
    }

    public function update(Request $request, $id)
    {
        $post = Post::findOrFail($id);

        $post->update([
            'title' => $request->title,
            'category' => $request->category,
            'content' => $request->content,
            'image' => $request->image
        ]);

        return redirect('/');
    }
    public function contact(Request $request)
    {
        Contact::create([

            'name' => $request->name,

            'email' => $request->email,

            'message' => $request->message
        ]);

        return redirect('/contact');
    }
}