<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Requests\storePostsRequest;
use App\Models\Post;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ApiPostController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $post = Auth::user()->posts->sortByDesc('priority');
       return response()->json($post);
    }

    public function addFavorite($id){
        $post = Post::findOrFail($id);
        Auth::user()->favoritePosts()->syncWithoutDetaching($id);
        return response()->json(['message'=>'success',
                                    'post'=>$post]);    
    }

    public function getPostByPriority(){
       $posts = Auth::user()->posts()->orderByRaw("FIELD(priority, 'high', 'medium', 'low')")->get();
        return response()->json($posts, 200);
    }
    /**
     * Store a newly created resource in storage.
     */
    public function store(storePostsRequest $request)
    {
        $user_id = Auth::user()->id;
        $validatedData = $request->validated();
        $validatedData['user_id'] = $user_id;
        Post::create($validatedData);
        return response()->json(['message' => 'post created successfully']);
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

    public function showProfiles()
    {
        //
    }

    /**
     * this function return all favorite posts by authenticated user.
     * @return \Illuminate\Http\JsonResponse
     */
    public function favoritePosts(){
          $user = Auth::user();
          $posts = $user->favoritePosts()->get();
          return response()->json($posts);
    }

    /**
     * this function user by admin api to get all the posts for all users.
     * @param $user_id
     * @return \Illuminate\Http\JsonResponse
     */
    public function favoritePostFor($user_id){
        $user = User::findOrFail($user_id);
        $posts = $user->favoritePosts()->get();
        if($posts){
            return response()->json($posts);
        }
        return response()->json(['message' => 'Unauthenticated'], 401);
        }

        /**
         * this return all users that put this post as favorite
         * @param $post_id
         * @return \Illuminate\Http\JsonResponse
         */
    public function postFavoriteBy($post_id){
        $post = Post::findOrFail($post_id);
        $users = $post->favoriteBy()->get();
        return response()->json($users);
    }
}
