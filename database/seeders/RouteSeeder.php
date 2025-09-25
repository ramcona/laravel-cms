<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\RouteManagement;
use Illuminate\Support\Facades\Route;

class RouteSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        RouteManagement::truncate(); // Clear existing routes

        $routes = Route::getRoutes();

        foreach ($routes as $route) {
            $routeName = $route->getName();
            $routePath = $route->uri();
            $methods = implode(',', $route->methods());
            $action = $route->getActionName();
            $middleware = implode(',', $route->gatherMiddleware());

            // Only store named routes that are not internal Laravel routes
            if ($routeName && !str_starts_with($routeName, 'ignition.') && !str_starts_with($routeName, 'sanctum.')) {
                RouteManagement::create([
                    'route_name' => $routeName,
                    'route_path' => $routePath,
                    'method' => $methods,
                    'controller' => class_basename($route->getControllerClass()),
                    'action' => $action,
                    'middleware' => $middleware,
                    'description' => '',
                    'is_active' => true,
                ]);
            }
        }
    }
}
