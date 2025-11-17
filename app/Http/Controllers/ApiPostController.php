<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Requests\storePostsRequest;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ApiPostController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
       $posts = DB::table('posts')->orderBy('created_at', 'desc')->get();
        return response()->json($posts);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(storePostsRequest $request)
    {
        Post::create($request->validated());
        return response()->json(['message' => 'Post created.']);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $post = Post::find($id);
        return response()->json($post);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $post = Post::updateOrcreate(
            ['id'=>$id],
            [
                'title' => $request->input('title'),
                'content' => $request->input('content')
            ]
        );
        return response()->json(['message' => 'Post updated.']);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $post = Post::find($id);
        $post->delete();
        return response()->json(['message' => 'Post deleted.']);
    }
}
