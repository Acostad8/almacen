<!-- Navbar -->
<nav class="main-header navbar navbar-expand navbar-white navbar-light mb-4">
    <!-- Left navbar links -->
    <ul class="navbar-nav">
        <li class="nav-item">
            <a class="nav-link" data-widget="pushmenu" href="#" role="button">
                <i class="fas fa-bars"></i>
            </a>
        </li>
        <li class="nav-item d-none d-sm-inline-block">
            <a href="{{ route('welcome') }}" class="nav-link">Home</a>
        </li>
        <li class="nav-item d-none d-sm-inline-block">
            <a href="#" class="nav-link">Contact</a>
        </li>
    </ul>

    <!-- Right navbar links -->
    <ul class="navbar-nav ml-auto">
        <!-- User info -->
        <li class="nav-item d-flex align-items-center">
            <div class="image">
                @php
                    $userPhotoPath = 'uploads/users/' . Auth::user()->photo;
                @endphp
                @if (!empty(Auth::user()->photo) && file_exists(public_path($userPhotoPath)))
                    <img class="img-circle elevation-2" src="{{ asset($userPhotoPath) }}" alt="{{ Auth::user()->name }}" style="width:35px; height:35px;">
                @else
                    <img src="{{ asset('backend/dist/img/user2-160x160.jpg') }}" class="img-circle elevation-2" alt="User Image" style="width:35px; height:35px;">
                @endif
            </div>
            <span class="ml-2">{{ Auth::user()->name }}</span>
        </li>

        <!-- Logout -->
        <li class="nav-item">
            <a class="nav-link" href="#" role="button"
                onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                <i class="fas fa-sign-out-alt"></i>
            </a>
        </li>
        <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
            @csrf
        </form>
    </ul>
</nav>