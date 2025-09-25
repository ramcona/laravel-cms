<nav aria-label="breadcrumb" class="mt-3">
    <ol class="flex text-gray-700 dark:text-gray-300">
        <li class="flex items-center"><a href="{{ route('admin.dashboard') }}" class="text-blue-600 hover:text-blue-800">Dashboard</a></li>
        {{-- Dynamic breadcrumbs will be added here based on the current route --}}
        @if (isset($breadcrumbs))
            @foreach ($breadcrumbs as $breadcrumb)
                @if ($loop->last)
                    <li class="flex items-center"><span class="mx-2">/</span><span class="text-gray-500">{{ $breadcrumb['name'] }}</span></li>
                @else
                    <li class="flex items-center"><span class="mx-2">/</span><a href="{{ $breadcrumb['url'] }}" class="text-blue-600 hover:text-blue-800">{{ $breadcrumb['name'] }}</a></li>
                @endif
            @endforeach
        @endif
    </ol>
</nav>
