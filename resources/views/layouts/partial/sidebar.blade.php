<!-- Main Sidebar Container -->
<aside class="main-sidebar sidebar-dark-primary elevation-4">
    <!-- Brand Logo -->
    <a href="index3.html" class="brand-link">
        <img src="{{ asset('backend/dist/img/Elegance Prive Logo - circulo.png') }}" alt="AdminLTE Logo"
            class="brand-image img-circle elevation-3" style="opacity: .8">
        <span class="brand-text font-weight-light">AUTHENTIC</span>
    </a>

    <!-- Sidebar -->
    <div class="sidebar">
        <!-- SidebarSearch Form -->
        <div class="form-inline">
            <div class="input-group" data-widget="sidebar-search">
                <input class="form-control form-control-sidebar" type="search" placeholder="Search" aria-label="Search">
                <div class="input-group-append">
                    <button class="btn btn-sidebar">
                        <i class="fas fa-search fa-fw"></i>
                    </button>
                </div>
            </div>
        </div>

        <!-- Sidebar Menu -->
        <nav class="mt-2">
            <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
                <li class="nav-item">
                    {{-- <a href="pages/widgets.html" class="nav-link"> --}}
                        <a href="{{ route('categorias.index') }}" class="nav-link">
                            <i class="nav-icon fas fa-tags"></i>
                            <p>
                                Categorias
                            </p>
                        </a>
                </li>
                <li class="nav-item">
                    {{-- <a href="pages/widgets.html" class="nav-link"> --}}
                        <a href="{{ route('productos.index') }}" class="nav-link">
                            <!-- <i class="nav-icon fas fa-th"></i> -->
                            <i class="nav-icon fas fa-box-open"></i>
                            <p>
                                Productos
                            </p>
                        </a>
                </li>
                <li class="nav-item">
                    {{-- <a href="pages/widgets.html" class="nav-link"> --}}
                        <a href="{{ route('proveedores.index') }}" class="nav-link">
                            <!-- <i class="nav-icon fas fa-th"></i> -->
                            <i class="nav-icon fas fa-people-carry"></i>
                            <p>
                                Proveedores
                            </p>
                        </a>
                </li>
                
                <!-- <li class="nav-item">
                    {{-- <a href="pages/widgets.html" class="nav-link"> --}}
                        <a href="{{ route('clientes.index') }}" class="nav-link">
                            <i class="nav-icon fas fa-user-circle"></i>
                            <p>
                                Clientes
                            </p>
                        </a>
                </li>
                <li class="nav-item">
                    {{-- <a href="pages/widgets.html" class="nav-link"> --}}
                        <a href="{{ route('facturas.index') }}" class="nav-link">
                            <i class="nav-icon fas fas fa-file-alt"></i>
                            <p>
                                Facturas
                            </p>
                        </a>
                </li> -->

        </nav>
        <!-- /.sidebar-menu -->
    </div>
    <!-- /.sidebar -->
</aside>