<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>PENERIMAAN SISWA BARU | SD Islam Terpadu Hidayah Klaten</title>

    <!-- Ikon Favicon -->
    <link rel="icon" href="{{ asset('favicon-16x16') }}">

    <style>
        .nav-sidebar>.nav-item {
            margin-bottom: 5px;
        }

        .nav-treeview>.nav-item>.nav-link {
            padding-left: 30px;
            font-size: 14px;
        }

        .menu-separator {
            border-top: 1px solid rgba(255, 255, 255, 1);
            margin: px 0;
        }
    </style>
</head>

<!-- Google Font: Source Sans Pro -->
<link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
<!-- Font Awesome Icons -->
<link rel="stylesheet" href="{{ asset('template/plugins/fontawesome-free/css/all.min.css') }} ">
<!-- overlayScrollbars -->
<link rel="stylesheet" href="{{ asset('template/plugins/overlayScrollbars/css/OverlayScrollbars.min.css') }} ">
<!-- Theme style -->
<link rel="stylesheet" href="{{ asset('template/dist/css/adminlte.min.css') }} ">
</head>

<body class="hold-transition light-mode sidebar-mini layout-fixed layout-navbar-fixed layout-footer-fixed">
    <div class="wrapper">

        <!-- Preloader -->
        <!-- <div class="preloader flex-column justify-content-center align-items-center">
      <img class="animation__wobble" src="{{ asset('template/dist/img/foto') }} " alt="AdminLTELogo" height="60" width="60">
    </div> -->

        <!-- Navbar -->
        <nav class="main-header navbar navbar-expand navbar-warning" style="background-color:seagreen;">

            <!-- Left navbar links -->
            <ul class="navbar-nav">
                <li class="nav-item">
                    <a class="nav-link" style="color: white;" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
                </li>
                <li class="nav-item d-none d-sm-inline-block">
                    <a href="/beranda/profil panitia" class="nav-link" style=" font-weight: bold; color: White;">Profil</a>
                </li>
                <li class="nav-item d-none d-sm-inline-block" style="margin-left: 170px;">
                    <a class="nav-link" style=" font-weight: bold; color: White;">PENERIMAAN SISWA BARU</a>
                </li>
            </ul>

            <!-- Right navbar links -->
            <ul class="navbar-nav ml-auto">
                <!-- Navbar Search -->
                <li class="nav-item d-none d-sm-inline-block">
                    <a href="/logout" class="nav-link" style=" font-weight: bold; color: White;">
                        <i class="fas fa-sign-out-alt"></i> Logout
                    </a>
                </li>

        </nav>
        <!-- /.navbar -->

        <!-- Main Sidebar Container -->
        <aside class="main-sidebar" style="background-color:cadetblue;">
            <!-- Brand Logo -->
            <a class="brand-link elevation-1" style="text-align: center;">
                <span class="brand-text font-weight" style="color:aliceblue;">SD Islam Terpadu Hidayah</span>
            </a>

            <!-- Sidebar -->
            <div class="sidebar">
                <!-- Sidebar user panel (optional) -->
                <div class="user-panel mt-3 pb-3 mb-0 d-flex">
                    <div class="image">
                        <img src="{{ asset('template/dist/img/user2-128x128.jpg' )}}" class="img-circle elevation-2" alt="User profile picture">
                    </div>

                    <div class="info">
                        @if(session()->has('user'))
                        <?php $user = session('user'); ?>
                        <a class="d-block" style="font-weight: bold; color: white;">{{ $user->name }}</a>
                        @else
                        <p>User not authenticated</p>
                        @endif
                    </div>
                </div>


                <div class="menu-separator mb-3"></div>
                <!-- Sidebar Menu -->
                <nav class="mt-2">
                    <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
                        <li class="nav-item">
                            <a href="/beranda/panitia" class="nav-link {{ Request::is('beranda/panitia') ? 'active' : '' }}" style="font-weight: bold; color: white; {{ Request::is('beranda/panitia') ? 'background-color: rgba(255,255,255,0.1);' : '' }}">
                                <i class="nav-icon fa fa-home" aria-hidden="true"></i>
                                <p>DASHBOARD</p>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="/panitia/form nilai" class="nav-link {{ Request::is('panitia/form nilai') ? 'active' : '' }}" style="font-weight: bold; color: white; {{ Request::is('panitia/form nilai') ? 'background-color: rgba(255,255,255,0.1);' : '' }}">
                                <i class="nav-icon fa fa-book" aria-hidden="true"></i>
                                <p>SELEKSI CALON SISWA</p>
                            </a>
                        </li>

                        <li class="nav-item {{ Request::is('laporan/*') ? 'menu-open' : '' }}">
                            <a href="#" class="nav-link {{ Request::is('laporan/*') ? 'active' : '' }}" style="font-weight: bold; color: white; {{ Request::is('laporan/*') ? 'background-color: rgba(255,255,255,0.1);' : '' }}">
                                <i class="nav-icon fa fa-print" aria-hidden="true"></i>
                                <p>
                                    LAPORAN SELEKSI
                                    <i class="fas fa-angle-left right"></i>
                                </p>
                            </a>
                            <ul class="nav nav-treeview">
                                <li class="nav-item">
                                    <a href="/laporan/hasil casis" class="nav-link {{ Request::is('laporan/hasil casis') ? 'active' : '' }}" style="font-weight: bold; color: white; {{ Request::is('laporan/hasil casis') ? 'background-color: rgba(255,255,255,0.1);' : '' }}">
                                        <i class="far fa-circle nav-icon"></i>
                                        <p>Hasil Seleksi</p>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="/laporan/siswa lulus" class="nav-link {{ Request::is('laporan/siswa lulus') ? 'active' : '' }}" style="font-weight: bold; color: white; {{ Request::is('laporan/siswa lulus') ? 'background-color: rgba(255,255,255,0.1);' : '' }}">
                                        <i class="far fa-circle nav-icon"></i>
                                        <p>Siswa Diterima</p>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="/laporan/siswa/tidak lulus" class="nav-link {{ Request::is('laporan/siswa/tidak lulus') ? 'active' : '' }}" style="font-weight: bold; color: white; {{ Request::is('laporan/siswa/tidak lulus') ? 'background-color: rgba(255,255,255,0.1);' : '' }}">
                                        <i class="far fa-circle nav-icon"></i>
                                        <p>Siswa Tidak Diterima</p>
                                    </a>
                                </li>
                            </ul>
                        </li>
                    </ul>
                </nav>
                <!-- /.sidebar-menu -->
            </div>
            <!-- /.sidebar -->
        </aside>

        <!-- Content Wrapper. Contains page content -->
        @yield('content')
        <!-- /.content-wrapper -->
        <aside class="main-sidebar" style="background-color:cadetblue;">
            <!-- Brand Logo -->
            <a class="brand-link elevation-1" style="text-align: center;">
                <span class="brand-text font-weight" style="color:aliceblue;">SD Islam Terpadu Hidayah</span>
            </a>

            <!-- Sidebar -->
            <div class="sidebar">
                <!-- Sidebar user panel (optional) -->
                <div class="user-panel mt-3 pb-3 mb-0 d-flex">
                    <div class="image">
                        <img src="{{ asset('template/dist/img/user2-128x128.jpg' )}}" class="img-circle elevation-2" alt="User profile picture">
                    </div>

                    <div class="info">
                        @if(session()->has('user'))
                        <?php $user = session('user'); ?>
                        <a class="d-block" style="font-weight: bold; color: white;">{{ $user->name }}</a>
                        @else
                        <p>User not authenticated</p>
                        @endif
                    </div>
                </div>

                <div class="menu-separator mb-3"></div>
                <!-- Sidebar Menu -->
                <nav class="mt-2">
                    <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
                        <li class="nav-item">
                            <a href="/beranda/panitia" class="nav-link {{ Request::is('beranda/panitia') ? 'active' : '' }}" style="font-weight: bold; color: white; {{ Request::is('beranda/panitia') ? 'background-color: rgba(255,255,255,0.1);' : '' }}">
                                <i class="nav-icon fa fa-home" aria-hidden="true"></i>
                                <p>DASHBOARD</p>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="/panitia/form nilai" class="nav-link {{ Request::is('panitia/form nilai') ? 'active' : '' }}" style="font-weight: bold; color: white; {{ Request::is('panitia/form nilai') ? 'background-color: rgba(255,255,255,0.1);' : '' }}">
                                <i class="nav-icon fa fa-book" aria-hidden="true"></i>
                                <p>SELEKSI CALON SISWA</p>
                            </a>
                        </li>

                        <li class="nav-item {{ Request::is('laporan/*') && !Request::is('laporan/daftar-ulang') ? 'menu-open' : '' }}">
                            <a href="#" class="nav-link {{ Request::is('laporan/*') && !Request::is('laporan/daftar-ulang') ? 'active' : '' }}" style="font-weight: bold; color: white; {{ Request::is('laporan/*') && !Request::is('laporan/daftar-ulang') ? 'background-color: rgba(255,255,255,0.1);' : '' }}">
                                <i class="nav-icon fa fa-print" aria-hidden="true"></i>
                                <p>
                                    LAPORAN SELEKSI
                                    <i class="fas fa-angle-left right"></i>
                                </p>
                            </a>
                            <ul class="nav nav-treeview">
                                <li class="nav-item">
                                    <a href="/laporan/hasil casis" class="nav-link {{ Request::is('laporan/hasil casis') ? 'active' : '' }}" style="font-weight: bold; color: white; {{ Request::is('laporan/hasil casis') ? 'background-color: #007bff;' : '' }}">
                                        <i class="far fa-circle nav-icon"></i>
                                        <p>Hasil Seleksi</p>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="/laporan/siswa lulus" class="nav-link {{ Request::is('laporan/siswa lulus') ? 'active' : '' }}" style="font-weight: bold; color: white; {{ Request::is('laporan/siswa lulus') ? 'background-color: #007bff;' : '' }}">
                                        <i class="far fa-circle nav-icon"></i>
                                        <p>Siswa Diterima</p>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="/laporan/siswa/tidak lulus" class="nav-link {{ Request::is('laporan/siswa/tidak lulus') ? 'active' : '' }}" style="font-weight: bold; color: white; {{ Request::is('laporan/siswa/tidak lulus') ? 'background-color: #007bff;' : '' }}">
                                        <i class="far fa-circle nav-icon"></i>
                                        <p>Siswa Tidak Diterima</p>
                                    </a>
                                </li>
                            </ul>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('panitia.daftar_ulang.index') }}" class="nav-link {{ Request::routeIs('panitia.daftar_ulang.index') ? 'active' : '' }}" style="font-weight: bold; color: white; {{ Request::routeIs('panitia.daftar_ulang.index') ? 'background-color: rgba(255,255,255,0.1);' : '' }}">
                                <i class="nav-icon fa fa-redo" aria-hidden="true"></i>
                                <p>DAFTAR ULANG</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="/laporan/daftar-ulang" class="nav-link {{ Request::is('laporan/daftar-ulang') ? 'active' : '' }}" style="font-weight: bold; color: white; {{ Request::is('laporan/daftar-ulang') ? 'background-color: rgba(255,255,255,0.1);' : '' }}">
                                <i class="far fa-file nav-icon"></i>
                                <p>CETAK DAFTAR ULANG</p>
                            </a>
                        </li>
                    </ul>
                </nav>
                <!-- /.sidebar-menu -->
            </div>
            <!-- /.sidebar -->
        </aside>
        <!-- /.control-sidebar -->
        <footer class="main-footer">
            <strong><a href="https://adminlte.io"></a>PENERIMAAN SISWA BARU | SD Islam Terpadu Hidayah Klaten</strong>

            <div class="float-right d-none d-sm-inline-block">
                <!-- <b>Versio</b>  -->
            </div>
        </footer>
        <!-- Main Footer -->

    </div>
    <!-- ./wrapper -->

    <!-- REQUIRED SCRIPTS -->
    <!-- jQuery -->
    <script src="{{ asset('template/plugins/jquery/jquery.min.js')}} "></script>
    <!-- Bootstrap -->
    <script src="{{ asset('template/plugins/bootstrap/js/bootstrap.bundle.min.js')}} "></script>
    <!-- overlayScrollbars -->
    <script src="{{ asset('template/plugins/overlayScrollbars/js/jquery.overlayScrollbars.min.js')}} "></script>
    <!-- AdminLTE App -->
    <script src="{{ asset('template/dist/js/adminlte.js')}}"></script>

    <!-- PAGE PLUGINS -->
    <!-- jQuery Mapael -->
    <script src="{{ asset('template/plugins/jquery-mousewheel/jquery.mousewheel.js')}} "></script>
    <script src="{{ asset('template/plugins/raphael/raphael.min.js')}} "></script>
    <script src="{{ asset('template/plugins/jquery-mapael/jquery.mapael.min.js')}} "></script>
    <script src="{{ asset('template/plugins/jquery-mapael/maps/usa_states.min.js')}} "></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

    <!-- ChartJS -->
    <script src="{{ asset('template/plugins/chart.js/Chart.min.js')}} "></script>

    <!-- AdminLTE for demo purposes -->
    <script src="{{ asset('template/dist/js/demo.js')}} "></script>
    <!-- AdminLTE dashboard demo (This is only for demo purposes) -->
    <script src="{{ asset('template/dist/js/pages/dashboard2.js')}} "></script>
</body>

</html>