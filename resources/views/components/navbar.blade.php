<nav class="bg-gray-900 text-white">

    <div class="max-w-7xl mx-auto px-4 py-4 flex flex-col
                gap-4 md:flex-row md:items-center md:justify-between">

        <span class="text-lg font-bold">
            Training Institute
        </span>

        <div class="flex flex-wrap items-center gap-2">

            <a href="{{ url('/') }}"
               class="px-3 py-2 rounded-md hover:bg-gray-700
               {{ request()->is('/') ? 'bg-blue-600' : '' }}">
                Home
            </a>

            @guest

                <a href="{{ route('register') }}"
                   class="px-3 py-2 rounded-md hover:bg-gray-700
                   {{ request()->routeIs('register') ? 'bg-blue-600' : '' }}">
                    Register
                </a>

                <a href="{{ route('login') }}"
                   class="px-3 py-2 rounded-md hover:bg-gray-700
                   {{ request()->routeIs('login') ? 'bg-blue-600' : '' }}">
                    Login
                </a>

            @endguest

            @auth

                <a href="{{ route('courses.index') }}"
                   class="px-3 py-2 rounded-md hover:bg-gray-700
                   {{ request()->routeIs('courses.*') ? 'bg-blue-600' : '' }}">
                    Courses
                </a>

                <a href="{{ route('students.index') }}"
                   class="px-3 py-2 rounded-md hover:bg-gray-700
                   {{ request()->routeIs('students.*') ? 'bg-blue-600' : '' }}">
                    Students
                </a>

                <span class="text-gray-300 text-sm">
                    Welcome, {{ auth()->user()->name }}
                </span>

                <form action="{{ route('logout') }}"
                      method="POST">

                    @csrf

                    <button type="submit"
                            class="px-3 py-2 rounded-md
                                   hover:bg-gray-700 cursor-pointer">

                        Logout

                    </button>

                </form>

            @endauth

        </div>

    </div>

</nav>