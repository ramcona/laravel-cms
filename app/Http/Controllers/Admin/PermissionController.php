<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use App\Http\Requests\PermissionRequest;

use Maatwebsite\Excel\Facades\Excel;
use App\Exports\PermissionsExport;
use App\Imports\PermissionsImport;

class PermissionController extends Controller
{
    public function __construct()
    {
        $this->middleware(['permission:view-permissions'])->only(['index', 'show']);
        $this->middleware(['permission:create-permissions'])->only(['create', 'store']);
        $this->middleware(['permission:edit-permissions'])->only(['edit', 'update']);
        $this->middleware(['permission:delete-permissions'])->only(['destroy']);
        $this->middleware(['permission:export-permissions'])->only(['export']);
        $this->middleware(['permission:import-permissions'])->only(['import']);
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $permissions = Permission::withCount('roles')->paginate(10);
        return view('admin.permissions.index', compact('permissions'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.permissions.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(PermissionRequest $request)
    {
        Permission::create(['name' => $request->name, 'guard_name' => 'web']);
        return redirect()->route('admin.permissions.index')->with('success', 'Permission created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Permission $permission)
    {
        return view('admin.permissions.show', compact('permission'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Permission $permission)
    {
        $roles = Role::all();
        $permissionRoles = $permission->roles->pluck('name')->toArray();
        return view('admin.permissions.edit', compact('permission', 'roles', 'permissionRoles'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(PermissionRequest $request, Permission $permission)
    {
        $permission->update(['name' => $request->name]);
        $permission->syncRoles($request->roles);
        return redirect()->route('admin.permissions.index')->with('success', 'Permission updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Permission $permission)
    {
        $permission->delete();
        return redirect()->route('admin.permissions.index')->with('success', 'Permission deleted successfully.');
    }

    public function bulkOperations(Request $request)
    {
        $request->validate([
            'action' => 'required|in:delete',
            'permissions' => 'required|array',
            'permissions.*' => 'exists:permissions,id',
        ]);

        foreach ($request->permissions as $permissionId) {
            $permission = Permission::find($permissionId);
            if ($permission) {
                switch ($request->action) {
                    case 'delete':
                        $permission->delete();
                        break;
                }
            }
        }

        return redirect()->route('admin.permissions.index')->with('success', 'Bulk operation completed successfully.');
    }

    public function export()
    {
        return Excel::download(new PermissionsExport, 'permissions.xlsx');
    }

    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls,csv',
        ]);

        Excel::import(new PermissionsImport, $request->file('file'));

        return redirect()->route('admin.permissions.index')->with('success', 'Permissions imported successfully.');
    }
}
