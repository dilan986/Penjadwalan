<?php
$current_page = basename($_SERVER['PHP_SELF']);
?>
<!-- Main Sidebar Container -->
<aside class="main-sidebar sidebar-dark-primary elevation-4">
    <!-- Brand Logo -->
    <a href="index.php" class="brand-link">
        <!-- <img src="../assets/img/l.png" alt="" class="brand-image img-circle elevation-3" style="opacity: .8"> -->
        <span class="brand-text font-weight-light">Penjadwalan</span>
    </a>

    <!-- Sidebar -->
    <div class="sidebar">


        <!-- Sidebar Menu -->
        <nav class="mt-2">
            <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
                <!-- Add icons to the links using the .nav-icon class with font-awesome or any other icon font library -->
                <p class="text-secondary">ADMIN</p>
                <li class="nav-item has-treeview">
                    <a href="index.php" class="nav-link <?php if ($current_page == 'index.php') echo 'active';
                                                        else echo 'inactive'; ?>">
                        <i class="nav-icon fas fa-tachometer-alt"></i>
                        <p>
                            Home
                        </p>
                    </a>
                </li>
                <li class="nav-item has-treeview">
                    <a href="admin.php" class="nav-link <?php if ($current_page == 'admin.php') echo 'active';
                                                        else echo 'inactive'; ?>">
                        <i class="nav-icon far fa-user"></i>
                        <p>
                            Data Admin
                            <span class="badge badge-info right"></span>
                        </p>
                    </a>
                </li>
                <li class="nav-item has-treeview">
                    <a href="jadwal.php" class="nav-link <?php if ($current_page == 'jadwal.php') echo 'active';
                                                            else echo 'inactive'; ?>">
                        <i class="nav-icon far fa-calendar-alt"></i>
                        <p>
                            Jadwal
                            <span class="badge badge-info right"></span>
                        </p>
                    </a>
                </li>
                <li class="nav-item has-treeview">
                    <a href="kegiatan.php" class="nav-link <?php if ($current_page == 'kegiatan.php') echo 'active';
                                                            else echo 'inactive'; ?>">
                        <i class="nav-icon fas fa-tasks fa-3x"></i>
                        <p>
                            Kegiatan
                        </p>
                    </a>
                </li>
                <li class="nav-item has-treeview">
                    <a href="ruangan.php" class="nav-link <?php if ($current_page == 'ruangan.php') echo 'active';
                                                            else echo 'inactive'; ?>">
                        <i class="nav-icon fas fa-home"></i>
                        <p>
                            Ruangan
                        </p>
                    </a>
                </li>
                <li class="nav-item has-treeview">
                    <a href="advokat.php" class="nav-link <?php if ($current_page == 'advokat.php') echo 'active';
                                                            else echo 'inactive'; ?>">
                        <i class="nav-icon fas fa-balance-scale"></i>
                        <p>
                            Advokat
                        </p>
                    </a>
                </li>
                <!-- <li class="nav-item has-treeview">
                    <a href="klien.php" class="nav-link <?php if ($current_page == 'klien.php') echo 'active';
                                                        else echo 'inactive'; ?>">
                        <i class="nav-icon fas fa-user-friends"></i>
                        <p>
                            Klien
                        </p>
                    </a>
                </li> -->
                <li class="nav-item has-treeview">
                    <a href="konsultasi.php" class="nav-link <?php if ($current_page == 'konsultasi.php') echo 'active';
                                                                else echo 'inactive'; ?>">
                        <i class="nav-icon fas fa-comments"></i>
                        <p>
                            Jadwal Konsultasi
                        </p>
                    </a>
                </li>
            </ul>
        </nav>

        <!-- /.sidebar-menu -->
    </div>
    <!-- /.sidebar -->
</aside>