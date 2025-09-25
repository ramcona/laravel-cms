@extends('admin.layouts.app')

@section('title', 'UPT Details')

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-8 offset-md-2">
                <div class="card">
                    <div class="card-header">
                        <h3>UPT Details: {{ $upt->name }}</h3>
                    </div>
                    <div class="card-body">
                        <p><strong>Name:</strong> {{ $upt->name }}</p>
                        <p><strong>Description:</strong> {{ $upt->description }}</p>
                        <p><strong>Image:</strong>
                            @if ($upt->image)
                                <img src="{{ asset('storage/' . $upt->image) }}" alt="{{ $upt->name }}" class="img-detail">
                            @else
                                N/A
                            @endif
                        </p>
                        <p><strong>Status:</strong>
                            @if ($upt->status == 'active')
                                <span class="badge bg-success">Active</span>
                            @else
                                <span class="badge bg-danger">Inactive</span>
                            @endif
                        </p>
                        <p><strong>Created At:</strong> {{ $upt->created_at->format('M d, Y H:i A') }}</p>
                        <p><strong>Last Updated:</strong> {{ $upt->updated_at->format('M d, Y H:i A') }}</p>

                        <div class="mt-4">
                            <a href="{{ route('admin.upt.edit', $upt->id) }}" class="btn btn-warning">Edit UPT</a>
                            <a href="{{ route('admin.upt.index') }}" class="btn btn-secondary">Back to UPTs</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection