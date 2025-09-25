<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\RouteManagement;
use Spatie\Permission\Models\Permission;
use Illuminate\Support\Facades\Route;

class RouteController extends Controller
{
    public function __construct()
    {
        $this->middleware(['permission:view-routes'])->only(['index', 'show']);
        $this->middleware(['permission:edit-routes'])->only(['edit', 'update']);
        $this->middleware(['permission:sync-routes'])->only(['sync']);
        $this->middleware(['permission:assign-route-permissions'])->only(['assignPermissions']);
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $routes = RouteManagement::paginate(10);
        return view('admin.routes.index', compact('routes'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // Not typically used for dynamic route management
        abort(404);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Not typically used for dynamic route management
        abort(404);
    }

    /**
     * Display the specified resource.
     */
    public function show(RouteManagement $routeManagement)
    {
        return view('admin.routes.show', compact('routeManagement'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(RouteManagement $routeManagement)
    {
        $permissions = Permission::all();
        $routePermissions = explode(',', $routeManagement->middleware);
        return view('admin.routes.edit', compact('routeManagement', 'permissions', 'routePermissions'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, RouteManagement $routeManagement)
    {
        $request->validate([
            'description' => 'nullable|string',
            'is_active' => 'boolean',
            'permissions' => 'nullable|array',
            'permissions.*' => 'exists:permissions,name',
        ]);

        $routeManagement->update([
            'description' => $request->description,
            'is_active' => $request->is_active,
            'middleware' => implode(',', $request->permissions ?? []),
        ]);

        return redirect()->route('admin.routes.index')->with('success', 'Route updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(RouteManagement $routeManagement)
    {
        $routeManagement->delete();
        return redirect()->route('admin.routes.index')->with('success', 'Route deleted successfully.');
    }

    public function sync()
    {
        $routes = Route::getRoutes();
        $syncedCount = 0;

        foreach ($routes as $route) {
            $routeName = $route->getName();
            $routePath = $route->uri();
            $methods = implode(',', $route->methods());
            $action = $route->getActionName();
            $middleware = implode(',', $route->gatherMiddleware());

            if ($routeName && str_starts_with($routeName, 'admin.')) {
                RouteManagement::updateOrCreate(
                    ['route_name' => $routeName],
                    [
                        'route_path' => $routePath,
                        'method' => $methods,
                        'controller' => class_basename($route->getControllerClass()),
                        'action' => $action,
                        'middleware' => $middleware,
                        'description' => '',
                        'is_active' => true,
                    ]
                );
                $syncedCount++;
            }
        }

        return redirect()->route('admin.routes.index')->with('success', $syncedCount . ' routes synchronized successfully.');
    }

    public function assignPermissions(Request $request, RouteManagement $routeManagement)
    {
        $request->validate([
            'permissions' => 'nullable|array',
            'permissions.*' => 'exists:permissions,name',
        ]);

        $routeManagement->update([
            'middleware' => implode(',', $request->permissions ?? []),
        ]);

        return redirect()->route('admin.routes.show', $routeManagement->id)->with('success', 'Permissions assigned to route successfully.');
    }

    public function test(RouteManagement $routeManagement)
    {
        // This method would typically involve simulating a request or providing information
        // about the route's accessibility based on its permissions and the current user's roles.
        // For now, it's a placeholder.
        return view('admin.routes.test', compact('routeManagement'));
    }
}
