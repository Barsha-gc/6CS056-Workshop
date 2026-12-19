
<nav class="bg-gray-900 text-white px-4 py-4 sm:px-6">
    <div class="max-w-7xl mx-auto flex flex-col gap-4 md:flex-row md:items-center md:justify-between">

        <a class="text-2xl font-bold tracking-wide hover:text-blue-300 transition"
           href="/">
            Training Institute
        </a>

        <div class="flex flex-col gap-3 md:flex-row md:items-center md:gap-6">

            @auth
                <a class="px-3 py-2 rounded-md transition hover:bg-gray-700 {{ request()->routeIs('students.*') ? 'bg-gray-700 text-blue-300' : 'text-gray-200' }}"
                   href="{{ route('students.index') }}">
                    Students
                </a>

                <a class="px-3 py-2 rounded-md transition hover:bg-gray-700 {{ request()->routeIs('courses.*') ? 'bg-gray-700 text-blue-300' : 'text-gray-200' }}"
                   href="{{ route('courses.index') }}">
                    Courses
                </a>

                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit"
                            class="w-full px-4 py-2 rounded-md bg-red-600 text-white hover:bg-red-700 transition cursor-pointer">
                        Logout
                    </button>
                </form>
            @endauth

            @guest
                <a class="px-3 py-2 rounded-md hover:bg-gray-700 transition"
                   href="{{ route('register') }}">
                    Register
                </a>

                <a class="px-3 py-2 rounded-md hover:bg-gray-700 transition"
                   href="{{ route('login') }}">
                    Login
                </a>
            @endguest

        </div>
    </div>
</nav>
