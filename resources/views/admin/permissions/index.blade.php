@extends('admin.layouts.app')

@section('title', 'Permission Management')

@section('content')
    <div class="p-4">
        <div class="card rounded-lg shadow-lg">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-xl font-semibold text-gray-100">Permission Management</h3>
                <div class="flex space-x-2">
                    <a href="{{ route('admin.permissions.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">Add New Permission</a>
                    <a href="{{ route('admin.permissions.export') }}" class="bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-4 rounded">Export</a>
                    <button type="button" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded" onclick="toggleModal('importPermissionsModal')">
                        Import
                    </button>
                </div>
            </div>
            <div class="p-4">
                @if (session('success'))
                    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
                        <span class="block sm:inline">{{ session('success') }}</span>
                    </div>
                @endif
                @if (session('error'))
                    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4" role="alert">
                        <span class="block sm:inline">{{ session('error') }}</span>
                    </div>
                @endif

                <div class="overflow-x-auto">
                    <table class="min-w-full bg-gray-800 text-gray-100 shadow-md rounded-lg overflow-hidden">
                        <thead class="bg-gray-700">
                            <tr>
                                <th class="py-3 px-4 text-left text-xs font-medium uppercase tracking-wider">#</th>
                                <th class="py-3 px-4 text-left text-xs font-medium uppercase tracking-wider">Name</th>
                                <th class="py-3 px-4 text-left text-xs font-medium uppercase tracking-wider">Roles</th>
                                <th class="py-3 px-4 text-left text-xs font-medium uppercase tracking-wider">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-700">
                            @forelse ($permissions as $permission)
                                <tr>
                                    <td class="py-3 px-4 whitespace-nowrap">{{ $loop->iteration }}</td>
                                    <td class="py-3 px-4 whitespace-nowrap">{{ $permission->name }}</td>
                                    <td class="py-3 px-4 whitespace-nowrap">{{ $permission->roles_count }}</td>
                                    <td class="py-3 px-4 whitespace-nowrap text-sm font-medium">
                                        <a href="{{ route('admin.permissions.show', $permission->id) }}" class="text-blue-600 hover:text-blue-900 mr-2">View</a>
                                        <a href="{{ route('admin.permissions.edit', $permission->id) }}" class="text-yellow-600 hover:text-yellow-900 mr-2">Edit</a>
                                        <button type="button" class="text-red-600 hover:text-red-900 mr-2" onclick="showConfirmationModal(event, '{{ route('admin.permissions.destroy', $permission->id) }}', 'Are you sure you want to delete this permission?', 'DELETE')">Delete</button>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="py-3 px-4 text-center text-gray-400">No permissions found.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="mt-4 flex justify-center">
                    {{ $permissions->links() }}
                </div>
            </div>
        </div>
    </div>

<!-- Import Permissions Modal -->
<div id="importPermissionsModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden">
    <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white dark:bg-gray-800">
        <div class="flex justify-between items-center pb-3">
            <h3 class="text-lg leading-6 font-medium text-gray-900 dark:text-gray-100">Import Permissions</h3>
            <button type="button" class="text-gray-400 hover:text-gray-500 dark:hover:text-gray-300" onclick="toggleModal('importPermissionsModal')">
                <span class="sr-only">Close</span>
                <svg class="h-6 w-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>
        <div class="mt-2">
            <form action="{{ route('admin.permissions.import') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="mb-4">
                    <label for="file" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Choose Excel File</label>
                    <input type="file" id="file" name="file" class="mt-1 block w-full text-sm text-gray-500 dark:text-gray-400
                        file:mr-4 file:py-2 file:px-4
                        file:rounded-md file:border-0
                        file:text-sm file:font-semibold
                        file:bg-blue-50 file:text-blue-700
                        hover:file:bg-blue-100" required>
                </div>
                <div class="flex justify-end mt-4">
                    <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">Import</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection