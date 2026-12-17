<header class="bg-gray-900 text-white shadow">
    <nav
        class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-3 flex flex-col md:flex-row items-center justify-between gap-3"
    >
        <a
            href="{{ route('courses.index') }}"
            class="text-lg sm:text-xl font-bold tracking-tight text-white hover:text-gray-200 transition"
        >
            Training Institute
        </a>

        <div class="flex flex-wrap items-center justify-center gap-2">
            @auth
                <a
                    href="{{ route('students.index') }}"
                    class="px-3 py-2 rounded-md text-sm font-medium transition {{ request()->routeIs('students.*') ? 'bg-gray-700 text-white' : 'text-gray-300 hover:bg-gray-800 hover:text-white' }}"
                >
                    Students
                </a>

                <a
                    href="{{ route('courses.index') }}"
                    class="px-3 py-2 rounded-md text-sm font-medium transition {{ request()->routeIs('courses.*') ? 'bg-gray-700 text-white' : 'text-gray-300 hover:bg-gray-800 hover:text-white' }}"
                >
                    Courses
                </a>

                <form
                    action="{{ route('logout') }}"
                    method="POST"
                    class="inline"
                >
                    @csrf
                    <button
                        type="submit"
                        class="px-3 py-2 rounded-md text-sm font-medium text-gray-300 hover:bg-gray-800 hover:text-white transition cursor-pointer"
                    >
                        Log Out
                    </button>
                </form>
            @endauth

            @guest
                <a
                    href="{{ route('login') }}"
                    class="px-3 py-2 rounded-md text-sm font-medium transition {{ request()->routeIs('login') ? 'bg-gray-700 text-white' : 'text-gray-300 hover:bg-gray-800 hover:text-white' }}"
                >
                    Login
                </a>

                <a
                    href="{{ route('register') }}"
                    class="px-3 py-2 rounded-md text-sm font-medium transition {{ request()->routeIs('register') ? 'bg-gray-700 text-white' : 'text-gray-300 hover:bg-gray-800 hover:text-white' }}"
                >
                    Register
                </a>
            @endguest
        </div>
    </nav>
</header>
