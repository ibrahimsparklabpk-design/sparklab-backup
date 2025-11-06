<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Module;
use App\Models\Role;
use App\Models\RolePermission;
use Validator;
class RoleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $roles = Role::all();
        return view('admin.role.index' , compact('roles'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $modules = module::all();
        return view('admin.role.create' , compact('modules'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
            $validation = Validator::make($request->all(), [
                'name' => 'required',
            ]);

            if($validation->fails()){
                return redirect()->back()->withErrors($validation)->withInput();
            }else{
                $role = Role::create([
                    'name' => $request->name,
                ]);

                if($request->has('permissions')){
                    foreach($request->permissions as $module_id => $perm){
                        RolePermission::create([
                            "role_id" => $role->id,
                            "module_id" => $module_id,
                            "pview" => isset($perm['pview']) ? 1 : 0,
                            "pcreate" => isset($perm['pcreate']) ? 1 : 0,
                            "pedit" => isset($perm['pedit']) ? 1 : 0,
                            "pdelete" => isset($perm['pdelete']) ? 1 : 0,
                        ]);
                    }
                  }

                     return redirect()->route('role.index')->with('success' , 'Role created successfully!');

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
        $role = Role::find($id);
        $modules = Module::all();
        $permissions = RolePermission::where('role_id' , $role->id)->get()->keyBy('module_id');
        return view("admin.role.edit" , compact('modules' , 'role' , 'permissions' ));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $validation = Validator::make($request->all() , [
            'name' => 'required',
        ]);

        if($validation->fails()){
            return redirect()->back()->withErrors($validation)->withInput();
        }else{
            $role = Role::find($id);
            $role->update([
                'name' => $request->name,
            ]);

            $permissions = RolePermission::where('role_id' , $role->id)->delete();

            if($request->has('permissions')){
                foreach($request->permissions as $module_id => $perm){
                    RolePermission::create([
                        "role_id" => $role->id,
                        "module_id" => $module_id,
                        "pview" => isset($perm["pview"])? 1 : 0,
                        "pcreate" => isset($perm['pcreate']) ? 1 : 0,
                        "pedit" => isset($perm['pedit']) ? 1 : 0,
                        "pdelete" => isset($perm['pdelete']) ? 1 : 0,
                    ]);


                }
                return redirect()->route('role.index')->with('success' , 'Role update successfully!');
            }
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
