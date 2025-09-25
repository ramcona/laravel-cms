@extends('admin.layouts.app')

@section('title', 'Sync Routes')

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-8 offset-md-2">
                <div class="card">
                    <div class="card-header">
                        <h3>Synchronize Application Routes</h3>
                    </div>
                    <div class="card-body">
                        @if (session('success'))
                            <div class="alert alert-success">{{ session('success') }}</div>
                        @endif
                        @if (session('error'))
                            <div class="alert alert-danger">{{ session('error') }}</div>
                        @endif

                        <p>Click the button below to synchronize all application routes with the route management system.</p>
                        <form action="{{ route('admin.routes.sync') }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-primary">Sync Routes Now</button>
                            <a href="{{ route('admin.routes.index') }}" class="btn btn-secondary">Back to Route Management</a>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection