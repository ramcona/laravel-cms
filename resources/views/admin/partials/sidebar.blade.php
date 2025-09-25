<div id="sidebar" class="sidebar bg-white dark:bg-gray-800 text-gray-900 dark:text-gray-100 w-56 space-y-6 py-7 px-2 absolute inset-y-0 left-0 transform -translate-x-full md:relative md:translate-x-0 transition-all duration-200 ease-in-out">
    <div class="text-xl font-extrabold text-center border-b border-gray-200 dark:border-gray-700 pb-4">
        <span class="sidebar-text">Admin</span>
    </div>
    <nav>
        <a class="flex items-center py-2.5 px-4 rounded transition duration-200 hover:bg-gray-200 dark:hover:bg-gray-700 hover:text-blue-600 {{ request()->routeIs('admin.dashboard') ? 'bg-gray-200 dark:bg-gray-700 text-blue-600' : '' }}" href="{{ route('admin.dashboard') }}">
            <i data-feather="home" class="mr-3"></i>
            <span class="sidebar-text">Dashboard</span>
        </a>

        <div class="mt-4">
            <p class="uppercase text-xs text-gray-400 dark:text-gray-500 px-4 mb-2 sidebar-text">Access Management</p>
            <a class="flex items-center py-2.5 px-4 rounded transition duration-200 hover:bg-gray-200 dark:hover:bg-gray-700 hover:text-blue-600 {{ request()->routeIs('admin.users.*') ? 'bg-gray-200 dark:bg-gray-700 text-blue-600' : '' }}" href="{{ route('admin.users.index') }}">
                <i data-feather="users" class="mr-3"></i>
                <span class="sidebar-text">Users</span>
            </a>
            <a class="flex items-center py-2.5 px-4 rounded transition duration-200 hover:bg-gray-200 dark:hover:bg-gray-700 hover:text-blue-600 {{ request()->routeIs('admin.roles.*') ? 'bg-gray-200 dark:bg-gray-700 text-blue-600' : '' }}" href="{{ route('admin.roles.index') }}">
                <i data-feather="shield" class="mr-3"></i>
                <span class="sidebar-text">Roles</span>
            </a>
            <a class="flex items-center py-2.5 px-4 rounded transition duration-200 hover:bg-gray-200 dark:hover:bg-gray-700 hover:text-blue-600 {{ request()->routeIs('admin.permissions.*') ? 'bg-gray-200 dark:bg-gray-700 text-blue-600' : '' }}" href="{{ route('admin.permissions.index') }}">
                <i data-feather="key" class="mr-3"></i>
                <span class="sidebar-text">Permissions</span>
            </a>
        </div>

        <div class="mt-4">
            <p class="uppercase text-xs text-gray-400 dark:text-gray-500 px-4 mb-2 sidebar-text">Data Management</p>
            <a class="flex items-center py-2.5 px-4 rounded transition duration-200 hover:bg-gray-200 dark:hover:bg-gray-700 hover:text-blue-600 {{ request()->routeIs('admin.upt.*') ? 'bg-gray-200 dark:bg-gray-700 text-blue-600' : '' }}" href="{{ route('admin.upt.index') }}">
                <i data-feather="server" class="mr-3"></i>
                <span class="sidebar-text">UPT</span>
            </a>
            <a class="flex items-center py-2.5 px-4 rounded transition duration-200 hover:bg-gray-200 dark:hover:bg-gray-700 hover:text-blue-600 {{ request()->routeIs('admin.ultg.*') ? 'bg-gray-200 dark:bg-gray-700 text-blue-600' : '' }}" href="{{ route('admin.ultg.index') }}">
                <i data-feather="layers" class="mr-3"></i>
                <span class="sidebar-text">ULTG</span>
            </a>
            <a class="flex items-center py-2.5 px-4 rounded transition duration-200 hover:bg-gray-200 dark:hover:bg-gray-700 hover:text-blue-600 {{ request()->routeIs('admin.bidangs.*') ? 'bg-gray-200 dark:bg-gray-700 text-blue-600' : '' }}" href="{{ route('admin.bidangs.index') }}">
                <i data-feather="git-pull-request" class="mr-3"></i>
                <span class="sidebar-text">Bidang</span>
            </a>
            <a class="flex items-center py-2.5 px-4 rounded transition duration-200 hover:bg-gray-200 dark:hover:bg-gray-700 hover:text-blue-600 {{ request()->routeIs('admin.employees.*') ? 'bg-gray-200 dark:bg-gray-700 text-blue-600' : '' }}" href="{{ route('admin.employees.index') }}">
                <i data-feather="users" class="mr-3"></i>
                <span class="sidebar-text">Employees</span>
            </a>
        </div>

        <div class="mt-4">
            <p class="uppercase text-xs text-gray-400 dark:text-gray-500 px-4 mb-2 sidebar-text">Settings</p>
            <a class="flex items-center py-2.5 px-4 rounded transition duration-200 hover:bg-gray-200 dark:hover:bg-gray-700 hover:text-blue-600 {{ request()->routeIs('admin.routes.*') ? 'bg-gray-200 dark:bg-gray-700 text-blue-600' : '' }}" href="{{ route('admin.routes.index') }}">
                <i data-feather="git-branch" class="mr-3"></i>
                <span class="sidebar-text">Routes</span>
            </a>
        </div>
    </nav>
</div>