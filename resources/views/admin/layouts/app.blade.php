<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Admin Panel</title>
    @vite(['resources/css/app.css', 'resources/js/app.js', 'resources/js/admin.js'])
</head>
<body>
    <div class="flex min-h-screen bg-gray-900">
        <!-- Sidebar-->
        @include('admin.partials.sidebar')

        <!-- Page content wrapper-->
        <div class="flex-1 flex flex-col">
            <!-- Top navigation-->
            @include('admin.partials.navbar')

            <!-- Page content-->
            <div class="p-6">
                @include('admin.partials.alerts')
                @include('admin.partials.breadcrumbs')
                @yield('content')
            </div>

            <!-- Footer -->
            <footer class="bg-gray-800 py-4 mt-auto">
                <div class="container mx-auto px-4">
                    <div class="flex items-center justify-between text-sm">
                        <div class="text-gray-600">Copyright &copy; Your Website 2025</div>
                        <div>
                            <a href="#" class="text-blue-600 hover:text-blue-800">Privacy Policy</a>
                            &middot;
                            <a href="#" class="text-blue-600 hover:text-blue-800">Terms &amp; Conditions</a>
                        </div>
                    </div>
                </div>
            </footer>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/feather-icons/dist/feather.min.js"></script>
    <script>
        feather.replace()
    </script>
    @stack('scripts')
    @include('admin.partials.confirmation-modal')
</body>
</html>
