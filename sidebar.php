<!-- Sidebar -->
<ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">

    <!-- Sidebar - Brand -->
    <a class="sidebar-brand d-flex align-items-center justify-content-center" href="index.php">
        <div class="sidebar-brand-icon">
            <!-- <i class="fas fa-laugh-wink"></i> -->
            <!-- <img src="img/Logo_padang.png" alt="" style="width: 50px;"> -->
        </div>
        <div class="sidebar-brand-text mx-3">SPK BANSOS</div>
    </a>

    <!-- Divider -->
    <hr class="sidebar-divider my-0">

    <!-- Nav Item - Dashboard -->
    <li class="nav-item active">
        <a class="nav-link" href="index.php">
            <i class="bi bi-house-fill"></i>
            <span>Home</span></a>
    </li>

    <!-- Divider -->
    <hr class="sidebar-divider">

    <!-- Heading -->
    <div class="sidebar-heading">
        Data
    </div>

    <!-- Nav Item - Pages Collapse Menu -->
    <li class="nav-item">
        <a class="nav-link" href="kriteria.php">
            <span class="badge badge-danger badge-counter pt-2 pb-2 pr-3 pl-3 "><?= getJumlahKriteria(); ?></span>
            <i class="bi bi-clipboard2-check-fill"></i>
            <span>Kriteria</span>
        </a>

    </li>
    <li class="nav-item">
        <a class="nav-link" href="alternatif.php">
            <span class="badge badge-danger badge-counter pt-2 pb-2 pr-3 pl-3 "><?= getJumlahAlternatif(); ?></span>
            <i class="bi bi-person-fill"></i>
            <span>Alternatif</span>
        </a>
    </li>

    <!-- Divider -->
    <hr class="sidebar-divider">

    <!-- Heading -->
    <div class="sidebar-heading">
        Perbandingan
    </div>

    <!-- Nav Item - Charts -->
    <li class="nav-item">
        <a class="nav-link" href="bobot_kriteria.php">
            <i class="bi bi-front"></i>
            <span>Perbandingan Kriteria</span></a>
    </li>

    <!-- Nav Item - Tables -->
    <li class="nav-item">
        <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseTwo" aria-expanded="true" aria-controls="collapseTwo">
            <i class="bi bi-people-fill"></i>
            <span>Perbandingan Alternatif</span>

        </a>
        <div id="collapseTwo" class="collapse" aria-labelledby="headingTwo" data-parent="#accordionSidebar">
            <div class="bg-white py-2 collapse-inner rounded">
                <h6 class="collapse-header">Jenis Perbandingan</h6>
                <?php
                if (getJumlahKriteria() > 0) {
                    for ($i = 0; $i <= (getJumlahKriteria() - 1); $i++) {
                        echo "<a class='collapse-item' href='bobot.php?c=" . ($i + 1) . "'>" . getKriteriaNama($i) . "</a>";
                    }
                }

                ?>
            </div>
        </div>
    </li>
    <hr class="sidebar-divider">

    <div class="sidebar-heading">
        Hasil
    </div>

    <!-- Nav Item - Charts -->
    <li class="nav-item">
        <a class="nav-link" href="hasil.php">
            <i class="bi bi-star-fill"></i>
            <span>Hasil</span></a>
    </li>

    <div class="sidebar-heading">
        Tools
    </div>

    <!-- Nav Item - Charts -->
    <li class="nav-item">
        <a class="nav-link" href="logout.php">
            <i class="bi bi-box-arrow-right"></i>
            <span>Logout</span></a>
    </li>


    <!-- Divider -->
    <hr class="sidebar-divider d-none d-md-block">

    <!-- Sidebar Toggler (Sidebar) -->
    <div class="text-center d-none d-md-inline">
        <button class="rounded-circle border-0" id="sidebarToggle"></button>
    </div>
</ul>
<!-- End of Topbar -->

<!-- Page Wrapper -->
<div id="content-wrapper" class="d-flex flex-column">

    <div id="content">