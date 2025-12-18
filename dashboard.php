<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Unity Care Clinic Dashboard</title>

    <!-- Tailwind -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- script of dynamique -->
     <script src="./assets/js/main.js"></script>
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>

<?php
include "./config/db.php";

$patient_qeury = "SELECT COUNT(*) as total FROM `patients`;";
$patient_result = mysqli_query($conn, $patient_qeury);
$total_patient = mysqli_fetch_assoc($patient_result);

$doctor_query = "SELECT COUNT(*) as total FROM `doctors`";
$doctor_result = mysqli_query($conn, $doctor_query);
$total_doctors = mysqli_fetch_assoc($doctor_result);

$departement_query =  "SELECT COUNT(*) as total FROM `departments`";
$departement_result = mysqli_query($conn, $departement_query);
$total_departement = mysqli_fetch_assoc($departement_result);

?>

<body class="bg-slate-100 min-h-screen p-6">

    <div class="conatainer flex-colum">
        <!-- top bar -->
        <?php include "./header.php";
        ?>
        <!-- Main -->
        <main class="flex-1 p-6 space-y-6">
            <!-- Cards -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="bg-emerald-600 text-white p-5 rounded-xl">
                    <p>Total Patients</p>
                    <h2 class="text-3xl font-bold"><?php echo $total_patient['total']; ?></h2>
                </div>

                <div class="bg-white p-5 rounded-xl">
                    <p class="text-slate-500">Total Doctors</p>
                    <h2 class="text-3xl font-bold"><?php echo $total_doctors['total']; ?></h2>
                </div>

                <div class="bg-white p-5 rounded-xl">
                    <p class="text-slate-500">Departments</p>
                    <h2 class="text-3xl font-bold"><?php echo $total_departement['total']; ?></h2>
                </div>
            </div>

            <!-- Middle -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

                <!-- display doctors-->
                <div class="bg-white p-6 rounded-xl lg:col-span-2">
                    <h3 class="font-semibold mb-4">Doctors</h3>
                    <table class="w-full text-center ">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Dr. Name</th>
                                <th>Email</th>
                                <th>Phone</th>
                                <th>speciality</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $doctors_query = "select id,first_name,last_name,email,phone,specialty from doctors limit 10";
                            $doctors_result = mysqli_query($conn, $doctors_query);
                            while ($row = mysqli_fetch_assoc($doctors_result)) {
                                echo "
                       
                        <tr>
                            <td>$row[id]</td>
                            <td>$row[first_name] " . " $row[last_name] </td>
                            <td>$row[email]</td>
                            <td>$row[phone]</td>
                            <td>$row[specialty]</td>

                        </tr>
                            ";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>

                <!-- display patient-->
                <div class="bg-white p-6 rounded-xl">
                    <h3 class="font-semibold mb-3">Next Patient</h3>
                    <table class="w-full text-center ">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Name</th>
                                <th>Phone</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $patients_query = "select id,first_name,last_name,phone,email from patients limit 10";
                            $patients_result = mysqli_query($conn, $patients_query);
                            while ($row = mysqli_fetch_assoc($patients_result)) {
                                echo "
                       
                        <tr>
                            <td>$row[id]</td>
                            <td>$row[first_name] " . " $row[last_name] </td>
                            <td>$row[phone]</td>

                        </tr>
                            ";
                            } ?>
                        </tbody>
                    </table>
                    </table>
                </div>
            </div>

            <!-- Bottom -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

                <!-- display departements-->
                <div class="bg-white p-6 rounded-xl">
                    <h3 class="font-semibold mb-4">Departments</h3>
                    <table class="w-full text-center ">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Name</th>
                                <th>Description</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $departments_query = "select id,name,description from departments ";
                            $departments_result = mysqli_query($conn, $departments_query);
                            while ($row = mysqli_fetch_assoc($departments_result)) {
                                echo "
                       
                        <tr>
                            <td>$row[id]</td>
                            <td>$row[name]</td>
                            <td>$row[description]</td>

                        </tr>
                            ";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>

                <!-- Progress -->
                <div class="bg-white p-6 rounded-xl">
                    <h3 class="font-semibold mb-4">Treatment Progress</h3>
                </div>

            </div>
        </main>
        <?php include "./footer.php" ?>

        <!-- Popup Overlay -->

       </div>
    </div>
</body>

</html>