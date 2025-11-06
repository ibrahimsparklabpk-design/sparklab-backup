<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Role;
use Validator;
use File;
use Hash;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $users = User::latest()->get();
        return view('admin.user.index' , compact('users'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $roles = Role::all();
        return view('admin.user.create' , compact('roles'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validation = validator::make($request->all(), [
            'fullname' => "required",
             'password' => 'nullable|confirmed|min:6',
            'email' => 'required|unique:users,email',
            'role_id' => 'required',
            'description' => 'required'
        ]);

        if($validation->fails()){
            return redirect()->back()->withErrors($validation)->withInput();
        }else{

            $FillName = null;
                if($request->hasFile('user_image')){
                    $file = $request->file('user_image');
                    $FillName = md5($file->getClientOriginalName()) . "." . time() . "." . date("d_y_m") . "." . $file->getClientOriginalExtension();
                    $file->move(public_path('admin/user_image') , $FillName);
                }

            User::create([
                'fullname' => $request->fullname,
                'password' => Hash::make($request->password),
                'email' => $request->email,
                'role_id' => $request->role_id,
                'user_image' => $FillName,
                'description' => $request->description
            ]);

            return redirect()->route('user.index')->with('success' , 'user create successfully!');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
         $roles = Role::all();
        $user = User::find($id);
        return view('admin.user.edit' , compact('user' , 'roles'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $validation = validator::make($request->all(), [
            'fullname' => "required",
            'role_id' => 'required',
            'description' => 'required',
        ]);

        if($validation->fails()){
            return redirect()->back()->withErrors($validation)->withInput();
        }else{
            $FillName = null;
                if($request->hasFile('user_image')){
                    $file = $request->file('user_image');
                    $FillName = md5($file->getClientOriginalName()) . "." . time() . "." . date("d_y_m") . "." . $file->getClientOriginalExtension();
                    $file->move(public_path('admin/user_image') , $FillName);
                }

            $user = User::find($id);
            $currentimage = $user->user_image;
            $user->update([
                'fullname' => $request->fullname,
                'email' => $request->email,
                'role_id' => $request->role_id,
                'user_image' => ($FillName) ? $FillName : $currentimage,
                'description' => $request->description
            ]);

            if($FillName){
                File::delete(public_path('admin/user_image/' . $currentimage ));
            }
            return redirect()->route('user.index')->with('success' , 'user update successfully!');
      }
    }
    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $user = user::find($id);
        $currentimage = $user->user_image;

        if($currentimage){
            file::delete(public_path('admin/user_image/' . $currentimage));
        }
        
        $user->delete();

        return redirect()->back()->with('success' , 'user delete successfully!');
    }

    
}

