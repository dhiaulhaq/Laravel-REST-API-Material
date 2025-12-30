<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Post;
use App\Http\Resources\PostResource;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;

class PostController extends Controller
{
    public function index()
    {
        $posts = Post::latest()->paginate(5);
        return new PostResource(true, 'Post List', $posts);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'image'         => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'title'         => 'required',
            'description'   => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        $image = $request->file('image');
        $image->storeAs('posts', $image->hashName());

        $post = Post::create([
            'image'         => $image->hashName(),
            'title'         => $request->title,
            'description'   => $request->description,
        ]);

        return new PostResource(true, 'New Post Created!', $post);
    }

    public function show($id)
    {
        $post = Post::find($id);
        return new PostResource(true, 'Post Displayed!', $post);
    }

    public function update(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'image'         => 'image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'title'         => 'required',
            'description'   => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        $post = Post::find($id);

        if ($request->hasFile('image')) {
            Storage::delete('posts/' . basename($post->image));

            $image = $request->file('image');
            $image->storeAs('posts', $image->hashName());

            $post->update([
                'image'         => $image->hashName(),
                'title'         => $request->title,
                'description'   => $request->description,
            ]);

        } else {
            $post->update([
                'title'         => $request->title,
                'description'   => $request->description,
            ]);
        }

        return new PostResource(true, 'Post Updated!', $post);
    }

    public function destroy($id)
    {
        $post = Post::find($id);
        Storage::delete('posts/'.basename($post->image));
        $post->delete();

        return new PostResource(true, 'Post Deleted!', null);
    }
}
