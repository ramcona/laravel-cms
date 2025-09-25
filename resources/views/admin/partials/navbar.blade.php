<nav class="bg-white dark:bg-gray-800 shadow-md py-4 px-6 flex justify-between items-center">
    <form class="flex items-center" role="search">
        <input class="block w-full rounded-md border-gray-300 dark:border-gray-700 bg-gray-100 dark:bg-gray-700 text-gray-900 dark:text-gray-100 focus:ring-blue-500 focus:border-blue-500 mr-2 p-2" type="search" placeholder="Search" aria-label="Search">
    </form>

    <div class="flex items-center">
        <div class="relative inline-block w-10 mr-3 align-middle select-none transition duration-200 ease-in">
            <input type="checkbox" name="toggle" id="theme-toggle" class="toggle-checkbox absolute block w-6 h-6 rounded-full bg-white border-4 appearance-none cursor-pointer"/>
            <label for="theme-toggle" class="toggle-label block overflow-hidden h-6 rounded-full bg-gray-300 dark:bg-gray-700 cursor-pointer"></label>
            <span class="absolute top-1 left-1 text-gray-700 dark:text-gray-300"><i data-feather="sun"></i></span>
            <span class="absolute top-1 right-1 text-gray-300 dark:text-gray-700"><i data-feather="moon"></i></span>
        </div>

        <div class="relative">
            <a href="#" class="flex items-center text-gray-700 dark:text-gray-300 hover:text-blue-600 dark:hover:text-blue-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-opacity-50">
                <img src="https://github.com/mdo.png" alt="" width="32" height="32" class="rounded-full mr-2">
                <strong>{{ Auth::user()->name ?? 'Admin' }}</strong>
            </a>
            <ul class="absolute right-0 mt-2 w-48 bg-white dark:bg-gray-700 rounded-md shadow-lg py-1 z-10 hidden group-hover:block">
                <li><a class="flex items-center px-4 py-2 text-sm text-gray-700 dark:text-gray-200 hover:bg-gray-100 dark:hover:bg-gray-600" href="{{ route('admin.profile') }}"><i data-feather="user" class="mr-2"></i> Profile</a></li>
                <li><a class="flex items-center px-4 py-2 text-sm text-gray-700 dark:text-gray-200 hover:bg-gray-100 dark:hover:bg-gray-600" href="#"><i data-feather="settings" class="mr-2"></i> Settings</a></li>
                <li><hr class="border-gray-200 dark:border-gray-600 my-1"></li>
                <li>
                    <form action="{{ route('admin.logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="flex items-center w-full px-4 py-2 text-sm text-gray-700 dark:text-gray-200 hover:bg-gray-100 dark:hover:bg-gray-600"><i data-feather="log-out" class="mr-2"></i> Logout</button>
                    </form>
                </li>
            </ul>
        </div>
    </div>
</nav>
