@extends('admin.layouts.app')

@section('title', 'Admin Dashboard')

@section('content')
    <div class="p-4">
        <h1 class="text-2xl font-bold mb-4 text-gray-100">Dashboard</h1>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 mb-4">
            <div class="card rounded-lg shadow-lg">
                <div class="flex items-center justify-between">
                    <div>
                        <div class="text-3xl font-bold">{{ $userCount }}</div>
                        <div class="text-gray-600">Users</div>
                    </div>
                    <div class="text-blue-500 text-4xl"><i data-feather="users"></i></div>
                </div>
            </div>
            <div class="card rounded-lg shadow-lg">
                <div class="flex items-center justify-between">
                    <div>
                        <div class="text-3xl font-bold">{{ $roleCount }}</div>
                        <div class="text-gray-600">Roles</div>
                    </div>
                    <div class="text-green-500 text-4xl"><i data-feather="shield"></i></div>
                </div>
            </div>
            <div class="card rounded-lg shadow-lg">
                <div class="flex items-center justify-between">
                    <div>
                        <div class="text-3xl font-bold">{{ $permissionCount }}</div>
                        <div class="text-gray-600">Permissions</div>
                    </div>
                    <div class="text-yellow-500 text-4xl"><i data-feather="key"></i></div>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 mb-4">
            <div class="card rounded-lg shadow-lg">
                <div class="flex items-center justify-between">
                    <div>
                        <div class="text-3xl font-bold">{{ $uptCount }}</div>
                        <div class="text-gray-600">UPT Entries</div>
                    </div>
                    <div class="text-red-500 text-4xl"><i data-feather="server"></i></div>
                </div>
            </div>
            <div class="card rounded-lg shadow-lg">
                <div class="flex items-center justify-between">
                    <div>
                        <div class="text-3xl font-bold">{{ $ultgCount }}</div>
                        <div class="text-gray-600">ULTG Entries</div>
                    </div>
                    <div class="text-purple-500 text-4xl"><i data-feather="layers"></i></div>
                </div>
            </div>
            <div class="card rounded-lg shadow-lg">
                <div class="flex items-center justify-between">
                    <div>
                        <div class="text-3xl font-bold">{{ $routeCount }}</div>
                        <div class="text-gray-600">Routes</div>
                    </div>
                    <div class="text-indigo-500 text-4xl"><i data-feather="git-branch"></i></div>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div class="card rounded-lg shadow-lg">
                <div class="bg-gray-200 dark:bg-gray-700 text-gray-800 dark:text-gray-200 font-semibold p-4 rounded-t-lg">Recent Activities</div>
                <div class="p-4">
                    <!-- Activity Log Widget - To be implemented with spatie/laravel-activitylog -->
                    <p class="text-gray-700 dark:text-gray-300">No recent activities to display.</p>
                </div>
            </div>
            <div class="card rounded-lg shadow-lg">
                <div class="bg-gray-200 dark:bg-gray-700 text-gray-800 dark:text-gray-200 font-semibold p-4 rounded-t-lg">User Registration Trends</div>
                <div class="p-4">
                    <canvas id="userChart"></canvas>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        // Example Chart.js implementation
        const ctx = document.getElementById('userChart').getContext('2d');
        const userChart = new Chart(ctx, {
            type: 'line',
            data: {
                labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul'],
                datasets: [{
                    label: 'New Users',
                    data: [65, 59, 80, 81, 56, 55, 40],
                    fill: false,
                    borderColor: 'rgb(75, 192, 192)',
                    tension: 0.1
                }]
            },
            options: {
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });
    </script>
@endpush