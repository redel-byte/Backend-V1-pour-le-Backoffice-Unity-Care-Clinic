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
            <a href="http://localhost/Unity_Care_Clinic/dashboard.php" class="nav-link group relative px-5 py-2.5 text-sm font-medium text-gray-700 transition-all duration-200 hover:text-blue-600">
                <i class="fas fa-chart-bar mr-2 text-gray-400 group-hover:text-blue-500 transition-colors"></i>
                Dashboard
            </a>

            <a href="http://localhost/Unity_Care_Clinic/doctors/index.php" class="nav-link group relative px-5 py-2.5 text-sm font-medium text-gray-700 transition-all duration-200 hover:text-blue-600" data-index="0">
                <i class="fas fa-user-md mr-2 text-gray-400 group-hover:text-blue-500 transition-colors"></i>
                Doctors
            </a>

            <a href="http://localhost/Unity_Care_Clinic/patients/index.php" class="nav-link group relative px-5 py-2.5 text-sm font-medium text-gray-700 transition-all duration-200 hover:text-blue-600" data-index="1">
                <i class="fas fa-procedures mr-2 text-gray-400 group-hover:text-blue-500 transition-colors"></i>
                Patients
            </a>

        </div>
    </nav>

    <!-- User Profile -->
    <div class="group relative">
        <div class="flex cursor-pointer items-center space-x-3 rounded-lg p-2 transition-colors hover:bg-gray-50">
            <div class="flex h-9 w-9 items-center justify-center rounded-full bg-gradient-to-br from-blue-500 to-blue-600 font-bold text-white shadow-sm">
                A
            </div>
            <div>
                <p class="text-sm font-semibold text-gray-800">Admin User</p>
                <p class="text-xs text-gray-500">Administrator</p>
            </div>
        </div>
    </div>
</header>
<!-- Include Font Awesome -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
<script src="./assets/js/header.js"></script>