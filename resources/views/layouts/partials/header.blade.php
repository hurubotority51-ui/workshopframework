<nav class="navbar custom-navbar d-flex justify-content-between align-items-center px-4">

    <!-- Left -->
    <div class="navbar-left">
        <h5 class="app-title mb-0">📚 Library Management</h5>
    </div>

    <!-- Right -->
    <div class="navbar-right d-flex align-items-center">

        @auth
        <div class="dropdown">
            <a class="user-dropdown dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                👤 {{ Auth::user()->name }}
            </a>

            <ul class="dropdown-menu dropdown-menu-end shadow rounded-3">
                <li>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button class="dropdown-item text-danger">
                            🚪 Logout
                        </button>
                    </form>
                </li>
            </ul>
        </div>
        @endauth

    </div>

</nav>
