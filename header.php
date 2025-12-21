<?php
if (session_status() !== PHP_SESSION_ACTIVE) {
    @session_start();
}

$__ucc_username = isset($_SESSION['username']) && $_SESSION['username'] !== '' ? htmlspecialchars($_SESSION['username']) : 'Admin User';
$__ucc_role = isset($_SESSION['role']) && $_SESSION['role'] !== '' ? htmlspecialchars($_SESSION['role']) : 'Administrator';
?>
<header class="sticky top-0 z-50 flex items-center justify-between bg-white/95 px-6 py-4 shadow-md backdrop-blur-md">
    <!-- Logo and Clinic Name -->
    <div class="flex items-center space-x-4">
        <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-gradient-to-br from-blue-600 to-blue-700">
            <span class="text-lg font-bold text-white">UCC</span>
        </div>
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Unity Care Clinic</h1>
            <p class="text-sm font-medium text-gray-500">Comprehensive Healthcare Management</p>
        </div>
    </div>

    <!-- Navigation with Moving Hover Effect -->
    <nav class="relative" id="nav-container">
        <!-- Moving Hover Line -->
        <div id="nav-hover-tracker" class="absolute bottom-0 left-0 h-0.5 rounded-full bg-gradient-to-r from-blue-500 to-blue-600 transition-all duration-300 ease-out  "></div>

        <div class="flex space-x-1 rounded-xl bg-gray-50/80 p-1.5 backdrop-blur-sm" id="main-nav">
            <a href="https://unitycareclinic.gt.tc/dashboard.php" class="nav-link group relative px-5 py-2.5 text-sm font-medium text-gray-700 transition-all duration-200 hover:text-blue-600">
                <i class="fas fa-chart-bar mr-2 text-gray-400 group-hover:text-blue-500 transition-colors"></i>
                Dashboard
            </a>

            <a href="https://unitycareclinic.gt.tc/doctors/index.php" class="nav-link group relative px-5 py-2.5 text-sm font-medium text-gray-700 transition-all duration-200 hover:text-blue-600" data-index="0">
                <i class="fas fa-user-md mr-2 text-gray-400 group-hover:text-blue-500 transition-colors"></i>
                Doctors
            </a>

            <a href="https://unitycareclinic.gt.tc/patients/index.php" class="nav-link group relative px-5 py-2.5 text-sm font-medium text-gray-700 transition-all duration-200 hover:text-blue-600" data-index="1">
                <i class="fas fa-procedures mr-2 text-gray-400 group-hover:text-blue-500 transition-colors"></i>
                Patients
            </a>

        </div>
    </nav>

    <!-- User Profile -->
    <div class="group relative">
        <div class="flex items-center space-x-3 rounded-lg p-2">
            <div class="flex h-9 w-9 items-center justify-center rounded-full bg-gradient-to-br from-blue-500 to-blue-600 font-bold text-white shadow-sm">
                <?php echo strtoupper(substr($__ucc_username, 0, 1)); ?>
            </div>
            <div class="mr-4">
                <p class="text-sm font-semibold text-gray-800"><?php echo $__ucc_username; ?></p>
                <p class="text-xs text-gray-500"><?php echo $__ucc_role; ?></p>
            </div>

            <!-- Logout -->
            <div>
                <a href="https://unitycareclinic.gt.tc/php-login-form/logout.php" class="text-sm font-medium text-red-600 hover:text-red-500 px-3 py-2 rounded-md bg-red-50/40">Logout</a>
            </div>
        </div>
    </div>
</header>
<!-- Include Font Awesome -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
<script src="/Unity_Care_Clinic/assets/js/header.js"></script>