<?php

namespace App\Http\Controllers\Application;

use App\Http\Controllers\Controller;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class PostController extends Controller
{
    public function index(Request $request)
    {
        $posts = Post::where('mother_id', $request->user()->id)->orderBy('created_at', 'desc')->get();
        return response()->json($posts);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'topic' => 'required|string|max:255',
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'published' => 'boolean',
            'published_date' => 'nullable|date',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $post = new Post();
        $post->mother_id = $request->user()->id;
        $post->topic = $request->topic;
        $post->title = $request->title;
        $post->content = $request->content;
        $post->published = $request->published ?? false;
        $post->published_date = $request->published ? now() : null;
        $post->total_reaction = 0;
        $post->total_comment = 0;
        $post->save();

        return response()->json(['message' => 'Post created successfully', 'post' => $post], 201);
    }

    public function show(Request $request, $id)
    {
        $post = Post::where('mother_id', $request->user()->id)->find($id);

        if (!$post) {
            return response()->json(['message' => 'Post not found'], 404);
        }

        return response()->json($post);
    }

    public function update(Request $request, $id)
    {
        $post = Post::where('mother_id', $request->user()->id)->find($id);

        if (!$post) {
            return response()->json(['message' => 'Post not found'], 404);
        }

        $validator = Validator::make($request->all(), [
            'topic' => 'sometimes|required|string|max:255',
            'title' => 'sometimes|required|string|max:255',
            'content' => 'sometimes|required|string',
            'published' => 'boolean',
            'published_date' => 'nullable|date',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        if ($request->has('topic')) $post->topic = $request->topic;
        if ($request->has('title')) $post->title = $request->title;
        if ($request->has('content')) $post->content = $request->content;
        if ($request->has('published')) {
            $post->published = $request->published;
            $post->published_date = $request->published ? now() : null;
        }

        $post->save();

        return response()->json(['message' => 'Post updated successfully', 'post' => $post]);
    }

    public function destroy(Request $request, $id)
    {
        $post = Post::where('mother_id', $request->user()->id)->find($id);

        if (!$post) {
            return response()->json(['message' => 'Post not found'], 404);
        }

        $post->delete();

        return response()->json(['message' => 'Post deleted successfully']);
    }
}
