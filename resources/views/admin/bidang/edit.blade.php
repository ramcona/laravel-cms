@extends('admin.layouts.app')

@section('title', 'Edit Bidang')

@section('content')
    <div class="p-4">
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-lg">
            <div class="p-4 border-b border-gray-200 dark:border-gray-700">
                <h3 class="text-xl font-semibold text-gray-900 dark:text-gray-100">Edit Bidang: {{ $bidang->name }}</h3>
            </div>
            <div class="p-4">
                @if ($errors->any())
                    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4" role="alert">
                        <ul class="mb-0 list-disc list-inside">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('admin.bidangs.update', $bidang->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="mb-4">
                        <label for="ultg_id" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Select ULTG</label>
                        <select name="ultg_id" id="ultg_id" class="form-select" required>
                            <option value="">-- Select ULTG --</option>
                            @foreach ($ultgs as $ultg)
                                <option value="{{ $ultg->id }}" {{ old('ultg_id', $bidang->ultg_id) == $ultg->id ? 'selected' : '' }}>{{ $ultg->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-4">
                        <label for="name" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Name</label>
                        <input type="text" class="form-input" id="name" name="name" value="{{ old('name', $bidang->name) }}" required>
                    </div>
                    <div class="flex space-x-2">
                        <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">Update Bidang</button>
                        <a href="{{ route('admin.bidangs.index') }}" class="bg-gray-600 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection