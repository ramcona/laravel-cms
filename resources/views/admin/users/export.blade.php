@extends('admin.layouts.app')

@section('title', 'Export Users')

@push('style')
    <!-- CSS Libraries -->
@endpush

@section('content')<div class="main-content">
        <section class="section">
            <div class="section-header">
                <h1>Export Users</h1>
                <div class="section-header-breadcrumb">
                    <div class="breadcrumb-item active"><a href="#">Dashboard</a></div>
                    <div class="breadcrumb-item"><a href="#">Users</a></div>
                    <div class="breadcrumb-item">Export Users</div>
                </div>
            </div>

            <div class="section-body">
                <h2 class="section-title">Export Users</h2>
                <p class="section-lead">
                    This page allows you to export user data to an Excel or CSV file.
                </p>

                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <h4>Export Options</h4>
                            </div>
                            <div class="card-body">
                                <form action="{{ route('admin.users.export') }}" method="POST">
                                    @csrf
                                    <div class="form-group row mb-4">
                                        <label class="col-form-label text-md-right col-12 col-md-3 col-lg-3">File Type</label>
                                        <div class="col-sm-12 col-md-7">
                                            <select class="form-control selectric" name="type">
                                                <option value="xlsx">Excel (XLSX)</option>
                                                <option value="csv">CSV</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="form-group row mb-4">
                                        <div class="col-md-7 offset-md-3">
                                            <button type="submit" class="btn btn-primary">Export</button>
                                            <a href="{{ route('admin.users.index') }}" class="btn btn-secondary">Cancel</a>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
@endsection

@push('scripts')
    <!-- JS Libraies -->

    <!-- Page Specific JS File -->
@endpush
