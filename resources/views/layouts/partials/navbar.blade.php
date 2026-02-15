<nav class="navbar navbar-expand-lg navbar-light bg-light">
    <div class="navbar-brand">Koleksi Buku</div>

    <ul class="navbar-nav ml-auto">
        <li class="nav-item">
            <span class="nav-link">{{ auth()->user()?->name }}</span>
        </li>
        <li class="nav-item">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button class="btn btn-sm btn-danger">Logout</button>
            </form>
        </li>
    </ul>
</nav>
