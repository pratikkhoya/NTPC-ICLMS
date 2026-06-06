<?php
// optional but recommended if you later add BASE_URL
// define("BASE_URL", "/NTPC-ICLMS/");
?>

<div class="d-flex flex-column flex-shrink-0 p-3 text-white bg-dark"
     style="width: 250px; height: 100vh; position: fixed;">

   <div class="d-flex align-items-center justify-content-center mb-3">
    <img src="/NTPC-ICLMS/assets/ntpc_logo (1).png"
         alt="NTPC Logo"
         width="80"
         height="80"
         class="me-2">

    <h4 class="text-white m-0">ICLMS</h4>
</div>
    <hr>

    <ul class="nav nav-pills flex-column mb-auto">

        <li class="nav-item">
            <a href="/NTPC-ICLMS/dashboard.php" class="nav-link text-white">
                Dashboard
            </a>
        </li>

        <li>
            <a href="/NTPC-ICLMS/modules/mines/view_mines.php" class="nav-link text-white">
                Mines
            </a>
        </li>

        <li>
            <a href="/NTPC-ICLMS/modules/land/view_land.php" class="nav-link text-white">
                Land Acquisition
            </a>
        </li>

        <li>
            <a href="/NTPC-ICLMS/modules/environment/view_environment.php" class="nav-link text-white">
                Environment
            </a>
        </li>

        <li>
            <a href="/NTPC-ICLMS/modules/production/view_production.php" class="nav-link text-white">
                Production
            </a>
        </li>

        <li>
            <a href="/NTPC-ICLMS/modules/contractors/view_contractors.php" class="nav-link text-white">
                Contractors
            </a>
        </li>

    </ul>

    <hr>

    <a href="/NTPC-ICLMS/logout.php" class="text-warning text-decoration-none">
        Logout
    </a>

</div>