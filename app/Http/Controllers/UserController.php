<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Divisi;
use Illuminate\Http\Request;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('surat.admin.contents.user-view', [
            "title" => 'view-user',
            "users" => User::all()
        ]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('surat.admin.contents.user-add',[
            "title" => 'add-user',
            "divisis" => Divisi::all()
        ]);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        // return request()->all();
        $validatedData = $request->validate([
            'name' => ['required', 'max:255'],
            'username' => ['required', 'min:5', 'max:100', 'unique:users', 'without_spaces'],
            'email' => ['required', 'email:dns', 'unique:users'],
            'password' => ['required', 'min:5', 'max:255'],
            'divisi_id' => ['required'],
            'isadmin' => ['required'],
            'ismgr' => ['required'],
            'ismgmt' => ['required']
        ]);

        $validatedData['password'] = Hash::make($validatedData['password']);
        User::create($validatedData);
        $request->session()->flash('success', 'Registrasi berhasil!');
        return redirect('/view-admin-user');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\User  $user
     * @return \Illuminate\Http\Response
     */
    public function show(User $user)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\User  $user
     * @return \Illuminate\Http\Response
     */
    public function edit(User $user)
    {
        return view('surat.admin.contents.user-edit',[
            'title' => 'edit-user',
            "divisis" => Divisi::all(),
            'user' => $user
        ]);
        // dd($user);
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\User  $user
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, User $user)
    {
        $validatedData = $request->validate([
            'name' => ['required', 'max:255'],
            'email' => ['required', 'email:dns'],
            'password' => ['required', 'min:5', 'max:255'],
            'divisi_id' => ['required'],
            'isadmin' => ['required'],
            'ismgr' => ['required'],
            'ismgmt' => ['required']
        ]);

        // dd($validatedData);
        $validatedData['password'] = Hash::make($validatedData['password']);
        // User::create($validatedData);
        User::where('id', $user->id)->update($validatedData);
        $request->session()->flash('success', 'Update berhasil!');
        return redirect('/view-admin-user');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\User  $user
     * @return \Illuminate\Http\Response
     */
    public function destroy(User $user)
    {
        //
    }
}
