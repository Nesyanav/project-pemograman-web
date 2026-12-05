<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm">
    <div class="container-fluid"> <span class="navbar-brand">Dashboard Admin</span>
        <div class="ms-auto d-flex align-items-center"> <span class="me-3">{{ Auth::user()->name }}</span>
            <form method="POST" action="{{ route('logout') }}"> @csrf <button type="submit" class="btn btn-danger btn-sm">Logout</button> </form>
        </div>
    </div>
</nav>