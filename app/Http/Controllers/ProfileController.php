<?php

namespace App\Http\Controllers;

use App\Models\Profile;
use App\Http\Controllers\Controller;
use GuzzleHttp\Handler\Proxy;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProfileController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data = Profile::all();
        return response()->json($data);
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
    public function store(Request $request)
    {
        $user_id = Auth::user()->id;
        $validatedData = $request->validate([
            'user_id'=>'required|exists:users,id',
            'address'=>'required|string|max:255',
            'phone'=>'required',
            'avatar' => 'required|image|mimes:jpeg,png|max:6000'
        ]);
        $validatedData['user_id'] = $user_id;
        if($request->hasFile('avatar')){
            $validatedData['avatar'] = $request->file('avatar')->store('my_photos', 'public');
        }
        $data = Profile::create([
            $validatedData
        ],);
        return response()->json($data);   

    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $data = Profile::where('user_id', $id)->firstOrFail();
        return response()->json($data);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Profile $profile)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Profile $profile)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Profile $profile)
    {
        //
    }
}
