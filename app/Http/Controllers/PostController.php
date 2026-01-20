<?php

namespace App\Http\Controllers;
use App\Models\Post;
use Illuminate\Support\Facades\DB;

use App\Http\Controllers\Controller;
use App\Http\Requests\AddTagPostRequests;
use App\Http\Requests\storePostsRequest;
use App\Models\Tag;
use Illuminate\Http\Request;

class PostController extends Controller
{

    // TODO: i will use the better way to handle validation later
    // TODO: i will learn about how to statistics and analytics and charts later
    // TODO: i will learn about testing later
    // TODO: i will integrate docker and ci/cd later
    // TODO: i will use better way to handle crud operations later
    // TODO: i will learn about form requests later
    // TODO: i will learn about authentication and authorization later
    // TODO: i will learn about policies later
    public function store(storePostsRequest $request)
    {
        Post::create($request->validated());
        return redirect()->route('posts.index')->with('success', 'Post created.');
    }

    public function index(){
        $posts = DB::table('posts')->orderBy('created_at', 'desc')->get();
        return view('pages.posts', ['posts' => $posts]);
    }

    public function edit($id)
    {
        $posts = DB::table('posts')->orderBy('created_at', 'desc')->get();
        $post = Post::find($id);
        $editMode = true;
        return view('pages.posts', compact('post', 'posts', 'editMode'));
    }

    public function update(Request $request, $id)
    {
        $post = Post::updateOrcreate(
            ['id'=>$id],
            [
                'user_id' => $request->input('user_id'),
                'title' => $request->input('title'),
                'content' => $request->input('content')
            ]
        );
        return redirect()->route('posts.index')->with('success', 'Post updated.');
    }

    public function totalPosts()
    {
        return Post::count();
    }

    public function destroy($id)
    {
        $post = Post::find($id);
        if($post){
            $post->delete();
            return redirect()->route('posts.index')->with('success', 'Post deleted.');
        } else {
            return redirect()->route('posts.index')->with('error', 'Post not found.');
        }
    }

    public function addTags(AddTagPostRequests $request, $id, $idtag){
        $post = Post::findOrFail($id);
        $post->tags()->attach($idtag);    
        return response()->json('tags added successfully!', 200);
    }

    public function getPostTags($id){
        $post = Post::findOrFail($id);
        $tags = $post->tags;
        return response()->json($tags);
    }

    public function getTagPosts($id){
        $tag = Tag::findOrFail($id);
        $posts = $tag->posts;
        return response()->json($posts);
    }

    public function getAllPost(){
        $posts = Post::all();
        return response()->json([
            'message'=>'you must be and admin',
            'posts'=>$posts
        ]);
    }

}
