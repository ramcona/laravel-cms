<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Http\Requests\UserRequest;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\UsersExport;
use App\Imports\UsersImport;

class UserController extends Controller
{
    public function __construct()
    {
        $this->middleware(['permission:view-users'])->only(['index', 'show']);
        $this->middleware(['permission:create-users'])->only(['create', 'store']);
        $this->middleware(['permission:edit-users'])->only(['edit', 'update']);
        $this->middleware(['permission:delete-users'])->only(['destroy']);
        $this->middleware(['permission:assign-roles'])->only(['assignRoles']);
        $this->middleware(['permission:bulk-users'])->only(['bulkOperations']);
        $this->middleware(['permission:export-users'])->only(['export']);
        $this->middleware(['permission:import-users'])->only(['import', 'importForm']);
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $users = User::query();

        if ($request->has('search') && $request->input('search') != '') {
            $users->where('name', 'like', '%' . $request->input('search') . '%')
                  ->orWhere('email', 'like', '%' . $request->input('search') . '%');
        }

        if ($request->has('status') && $request->input('status') != '') {
            if ($request->input('status') == 'active') {
                $users->whereNull('deleted_at');
            } else {
                $users->whereNotNull('deleted_at');
            }
        }

        $users = $users->paginate(10);

        return view('admin.users.index', compact('users'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $roles = Role::all();
        return view('admin.users.create', compact('roles'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(UserRequest $request)
    {
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        $user->assignRole($request->roles);

        return redirect()->route('admin.users.index')->with('success', 'User created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(User $user)
    {
        return view('admin.users.show', compact('user'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(User $user)
    {
        $roles = Role::all();
        $userRoles = $user->roles->pluck('name')->toArray();
        return view('admin.users.edit', compact('user', 'roles', 'userRoles'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UserRequest $request, User $user)
    {
        $user->update([
            'name' => $request->name,
            'email' => $request->email,
        ]);

        if ($request->filled('password')) {
            $user->update([
                'password' => Hash::make($request->password),
            ]);
        }

        $user->syncRoles($request->roles);

        return redirect()->route('admin.users.index')->with('success', 'User updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(User $user)
    {
        $user->delete();

        return redirect()->route('admin.users.index')->with('success', 'User deleted successfully.');
    }

    public function assignRoles(Request $request, User $user)
    {
        $request->validate([
            'roles' => 'array',
            'roles.*' => 'exists:roles,name',
        ]);

        $user->syncRoles($request->roles);

        return redirect()->route('admin.users.show', $user->id)->with('success', 'Roles assigned successfully.');
    }

    public function activate(User $user)
    {
        $user->restore();
        return redirect()->route('admin.users.index')->with('success', 'User activated successfully.');
    }

    public function deactivate(User $user)
    {
        $user->delete();
        return redirect()->route('admin.users.index')->with('success', 'User deactivated successfully.');
    }

    public function bulkOperations(Request $request)
    {
        $request->validate([
            'action' => 'required|in:activate,deactivate,delete',
            'users' => 'required|array',
            'users.*' => 'exists:users,id',
        ]);

        foreach ($request->users as $userId) {
            $user = User::withTrashed()->find($userId);
            if ($user) {
                switch ($request->action) {
                    case 'activate':
                        $user->restore();
                        break;
                    case 'deactivate':
                        $user->delete();
                        break;
                    case 'delete':
                        $user->forceDelete();
                        break;
                }
            }
        }

        return redirect()->route('admin.users.index')->with('success', 'Bulk operation completed successfully.');
    }

    public function export()
    {
        return Excel::download(new UsersExport, 'users.xlsx');
    }

    

    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls,csv',
        ]);

        Excel::import(new UsersImport, $request->file('file'));

        return redirect()->route('admin.users.index')->with('success', 'Users imported successfully.');
    }
}
