@extends('admin.layouts.app')

@section('title', 'Route Management')

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h3>Route Management</h3>
                        <a href="{{ route('admin.routes.sync') }}" class="btn btn-primary">Sync Routes</a>
                    </div>
                    <div class="card-body">
                        @if (session('success'))
                            <div class="alert alert-success">{{ session('success') }}</div>
                        @endif
                        @if (session('error'))
                            <div class="alert alert-danger">{{ session('error') }}</div>
                        @endif

                        <div class="table-responsive">
                            <table class="table table-bordered table-hover">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Route Name</th>
                                        <th>Path</th>
                                        <th>Method</th>
                                        <th>Controller@Action</th>
                                        <th>Middleware</th>
                                        <th>Status</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($routes as $route)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td>{{ $route->route_name }}</td>
                                            <td>{{ $route->route_path }}</td>
                                            <td>{{ $route->method }}</td>
                                            <td>{{ $route->controller }}@{{ $route->action }}</td>
                                            <td>{{ $route->middleware }}</td>
                                            <td>
                                                @if ($route->is_active)
                                                    <span class="badge bg-success">Active</span>
                                                @else
                                                    <span class="badge bg-danger">Inactive</span>
                                                @endif
                                            </td>
                                            <td>
                                                <a href="{{ route('admin.routes.show', $route->id) }}" class="btn btn-sm btn-info">View</a>
                                                <a href="{{ route('admin.routes.edit', $route->id) }}" class="btn btn-sm btn-warning">Edit</a>
                                                <form action="{{ route('admin.routes.destroy', $route->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this route?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                                                </form>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="8" class="text-center">No routes found.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                        <div class="d-flex justify-content-center">
                            {{ $routes->links() }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection