@extends('admin.layouts.app')

@section('title', 'ULTG Details')

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-8 offset-md-2">
                <div class="card">
                    <div class="card-header">
                        <h3>ULTG Details: {{ $ultg->name }}</h3>
                    </div>
                    <div class="card-body">
                        <p><strong>UPT:</strong> {{ $ultg->upt->name ?? 'N/A' }}</p>
                        <p><strong>Name:</strong> {{ $ultg->name }}</p>
                        <p><strong>Description:</strong> {{ $ultg->description }}</p>
                        <p><strong>Image:</strong>
                            @if ($ultg->image)
                                <img src="{{ asset('storage/' . $ultg->image) }}" alt="{{ $ultg->name }}" class="img-detail">
                            @else
                                N/A
                            @endif
                        </p>
                        <p><strong>Status:</strong>
                            @if ($ultg->status == 'active')
                                <span class="badge bg-success">Active</span>
                            @else
                                <span class="badge bg-danger">Inactive</span>
                            @endif
                        </p>
                        <p><strong>Created At:</strong> {{ $ultg->created_at->format('M d, Y H:i A') }}</p>
                        <p><strong>Last Updated:</strong> {{ $ultg->updated_at->format('M d, Y H:i A') }}</p>

                        <div class="mt-4">
                            <a href="{{ route('admin.ultg.edit', $ultg->id) }}" class="btn btn-warning">Edit ULTG</a>
                            <a href="{{ route('admin.ultg.index') }}" class="btn btn-secondary">Back to ULTGs</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection