<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Requests\profileRequest;
use App\Http\Requests\StoreUserRequest;
use App\Http\Requests\storePostsRequest;
use App\Http\Requests\UpdateUserRequest;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Profile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rules\Password;

use function Illuminate\Log\log;

class UserController extends Controller
{

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $users = DB::table('users')->orderBy('created_at', 'desc')->get();
        $user = $users->first();

        if ($user) {
            Log::info('First user name: ' . $user->name);
        }
        return view('pages.users', ['users' => $users]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreUserRequest $request)
    {
        Log::info('in store function UserController.');
        //validate and create user
        $data = $request->validated();
        $data['password'] = bcrypt($data['password']);
        User::create($data);

        return redirect()
            ->route('users.index')
            ->with('success', 'user created.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $data = User::findOrFail($id);
        return response()->json($data);
    }

    public function checkAuth(){
        if (!Auth::user()) {
            return response()->json(['message' => 'Unauthenticated'], 401);
        }
        return response()->json(['message' => Auth::user()]);

    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateUserRequest $request, string $id)
    {
        $user = User::findorFail($id);
        $data = $request->validate();
        if (isset($data['password'])) {
            $data['password'] = bcrypt($data['password']);
        }
        $user->update($data);
        return response()->json($user);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }

    public function getProfile($id)
    {
        $user = User::findOrFail($id);
        $profile = $user->profile;
        return response()->json($profile);
    }

    // TODO: i got an error while try to update profile based on user id (it says undefined method update on null) i have to fix it
    // TODO: i will continue the tutorial from video number 21 (one to many relationship)
    public function updateProfile(profileRequest $request, $id)
    {
        $user = User::findOrFail($id);
        $data = $request->validated();

        $profile = $user->profile;
        $profile->update($data);
        return response()->json($profile);
    }

    public function getPosts($id)
    {
        $user = User::findOrFail($id);
        $posts = $user->posts;
        return response()->json($posts);
    }


    public function createPost(storePostsRequest $request, $id)
    {
        $user = User::findOrFail($id);
        $data = $request->validated();
        $data = $user->posts()->create([
            'title' => 'one to many ship',
            'content' => 'hello world my name is slimane hamdaoui i would like to be the best developer.'
        ]);
        return response()->json($data);
    }

    public function registerUser(Request $request){
        $request->validate([
            'name'=>'required|string|min:2|max:255',
            'email'=>'required|string|email|unique:users,email',
            'password' => 'required|confirmed'
        ]);

        $user = User::create([
            'name'=>$request->name,
            'email'=>$request->email,
            'password'=>Hash::make($request->password)
        ]);

        return response()->json([
            'message'=>'User registred successfully',
            'User'=>$user
        ]);
    }

    public function login(Request $request){

        $request->validate([
            'email'=>'required|email|exists:users,email',
            'password'=>'required|string'
        ]);

        if(!Auth::attempt($request->only('email', 'password'))){
            return response()->json(
                [
                    'message'=>'invalid email or password'
                ], 401
                );
        }

        $user = User::where('email', $request->email)->FirstOrFail();
        $userToken = $user->createToken('auth_token')->plainTextToken;
        return response()->json([
            'message'=>'login successfully',
            'user'=>$user,
            'token'=>$userToken
        ], 201);

    }

    public function logout(Request $request){
        $request->user()->currentAccessToken()->delete();
        return response()->json([
            'message'=>'logout successfully'
        ]);
    }
}
