<nav class="bg-gray-900 text-white">
    <div class="mx-auto flex max-w-7xl flex-col gap-3 px-4 py-4 sm:px-6 md:flex-row md:items-center md:justify-between lg:px-8">
        <span class="text-lg font-semibold">Training Institute</span>
        <div class="flex flex-wrap items-center gap-2">
            @guest
                <a class="rounded-md px-3 py-2 text-sm font-medium hover:bg-gray-700 {{ request()->routeIs('register') ? 'bg-gray-700' : '' }}" href="{{ route('register') }}">Register</a>
                <a class="rounded-md px-3 py-2 text-sm font-medium hover:bg-gray-700 {{ request()->routeIs('login') ? 'bg-gray-700' : '' }}" href="{{ route('login') }}">Login</a>
            @endguest

            @auth
                <a class="rounded-md px-3 py-2 text-sm font-medium hover:bg-gray-700 {{ request()->routeIs('courses.*') ? 'bg-gray-700' : '' }}" href="{{ route('courses.index') }}">Courses</a>
                <a class="rounded-md px-3 py-2 text-sm font-medium hover:bg-gray-700 {{ request()->routeIs('students.*') ? 'bg-gray-700' : '' }}" href="{{ route('students.index') }}">Students</a>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="cursor-pointer rounded-md px-3 py-2 text-sm font-medium hover:bg-gray-700">Log Out</button>
                </form>
            @endauth
        </div>
    </div>
</nav>
