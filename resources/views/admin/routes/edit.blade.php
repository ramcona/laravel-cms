@extends('admin.layouts.app')

@section('title', 'Edit Route')

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-8 offset-md-2">
                <div class="card">
                    <div class="card-header">
                        <h3>Edit Route: {{ $routeManagement->route_name }}</h3>
                    </div>
                    <div class="card-body">
                        @if ($errors->any())
                            <div class="alert alert-danger">
                                <ul class="mb-0">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form action="{{ route('admin.routes.update', $routeManagement->id) }}" method="POST">
                            @csrf
                            @method('PUT')
                            <div class="mb-3">
                                <label for="route_name" class="form-label">Route Name</label>
                                <input type="text" class="form-control" id="route_name" name="route_name" value="{{ old('route_name', $routeManagement->route_name) }}" readonly>
                            </div>
                            <div class="mb-3">
                                <label for="route_path" class="form-label">Route Path</label>
                                <input type="text" class="form-control" id="route_path" name="route_path" value="{{ old('route_path', $routeManagement->route_path) }}" readonly>
                            </div>
                            <div class="mb-3">
                                <label for="method" class="form-label">Method</label>
                                <input type="text" class="form-control" id="method" name="method" value="{{ old('method', $routeManagement->method) }}" readonly>
                            </div>
                            <div class="mb-3">
                                <label for="controller" class="form-label">Controller</label>
                                <input type="text" class="form-control" id="controller" name="controller" value="{{ old('controller', $routeManagement->controller) }}" readonly>
                            </div>
                            <div class="mb-3">
                                <label for="action" class="form-label">Action</label>
                                <input type="text" class="form-control" id="action" name="action" value="{{ old('action', $routeManagement->action) }}" readonly>
                            </div>
                            <div class="mb-3">
                                <label for="description" class="form-label">Description</label>
                                <textarea class="form-control" id="description" name="description" rows="3">{{ old('description', $routeManagement->description) }}</textarea>
                            </div>
                            <div class="mb-3 form-check">
                                <input type="checkbox" class="form-check-input" id="is_active" name="is_active" value="1" {{ old('is_active', $routeManagement->is_active) ? 'checked' : '' }}>
                                <label class="form-check-label" for="is_active">Is Active</label>
                            </div>
                            <div class="mb-3">
                                <label for="permissions" class="form-label">Assign Permissions</label>
                                <select name="permissions[]" id="permissions" class="form-select" multiple>
                                    @foreach ($permissions as $permission)
                                        <option value="{{ $permission->name }}" {{ in_array($permission->name, old('permissions', $routePermissions)) ? 'selected' : '' }}>{{ $permission->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <button type="submit" class="btn btn-primary">Update Route</button>
                            <a href="{{ route('admin.routes.index') }}" class="btn btn-secondary">Cancel</a>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection