<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Http\Requests\RoleRequest;

use Maatwebsite\Excel\Facades\Excel;
use App\Exports\RolesExport;
use App\Imports\RolesImport;

class RoleController extends Controller
{
    public function __construct()
    {
        $this->middleware(['permission:view-roles'])->only(['index', 'show']);
        $this->middleware(['permission:create-roles'])->only(['create', 'store']);
        $this->middleware(['permission:edit-roles'])->only(['edit', 'update']);
        $this->middleware(['permission:delete-roles'])->only(['destroy']);
        $this->middleware(['permission:assign-permissions'])->only(['assignPermissions']);
        $this->middleware(['permission:export-roles'])->only(['export']);
        $this->middleware(['permission:import-roles'])->only(['import']);
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $roles = Role::withCount('users', 'permissions')->paginate(10);
        return view('admin.roles.index', compact('roles'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.roles.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(RoleRequest $request)
    {
        Role::create(['name' => $request->name, 'guard_name' => 'web']);
        return redirect()->route('admin.roles.index')->with('success', 'Role created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Role $role)
    {
        return view('admin.roles.show', compact('role'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Role $role)
    {
        $permissions = Permission::all();
        $rolePermissions = $role->permissions->pluck('name')->toArray();
        return view('admin.roles.edit', compact('role', 'permissions', 'rolePermissions'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(RoleRequest $request, Role $role)
    {
        $role->update(['name' => $request->name]);
        $role->syncPermissions($request->permissions);
        return redirect()->route('admin.roles.index')->with('success', 'Role updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Role $role)
    {
        $role->delete();
        return redirect()->route('admin.roles.index')->with('success', 'Role deleted successfully.');
    }

    public function assignPermissions(Request $request, Role $role)
    {
        $request->validate([
            'permissions' => 'array',
            'permissions.*' => 'exists:permissions,name',
        ]);

        $role->syncPermissions($request->permissions);

        return redirect()->route('admin.roles.show', $role->id)->with('success', 'Permissions assigned successfully.');
    }

    public function clone(Role $role)
    {
        $newRole = $role->replicate();
        $newRole->name = $role->name . ' (Clone)';
        $newRole->save();
        $newRole->syncPermissions($role->permissions);

        return redirect()->route('admin.roles.index')->with('success', 'Role cloned successfully.');
    }

    public function export()
    {
        return Excel::download(new RolesExport, 'roles.xlsx');
    }

    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls,csv',
        ]);

        Excel::import(new RolesImport, $request->file('file'));

        return redirect()->route('admin.roles.index')->with('success', 'Roles imported successfully.');
    }
}
