<?php
session_start();

// Redirect to login if the user is not logged in
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Dashboard</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- FontAwesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <!-- Custom CSS -->
    <style>
        /* General Reset */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', Arial, sans-serif;
            background-color: #f8f9fa;
            color: #333;
            line-height: 1.6;
        }

        /* Sidebar Styling */
        .sidebar {
            height: 100vh;
            background-color: #638C6D;
            padding: 20px;
            position: fixed;
            top: 0;
            left: 0;
            width: 250px;
            transition: transform 0.3s ease-in-out;
            z-index: 1000;
        }

        .sidebar a {
            display: block;
            color: #fff;
            text-decoration: none;
            margin-bottom: 15px;
            font-size: 1rem;
            font-weight: 500;
        }

        .sidebar a:hover {
            text-decoration: underline;
            color: #e0e0e0;
        }

        /* Main Content */
        .main-content {
            margin-left: 250px;
            /* Match sidebar width */
            width: calc(100% - 250px);
            /* Subtract sidebar width from total width */
            min-height: 100vh;
        }

        /* Header Styling */
        header.bg-primary {
            background: linear-gradient(135deg, #43766C, #638C6D);
        }

        header {
            width: 100%;
            background-color: #638C6D;
            padding: 20px;
        }

        header h1 {
            font-weight: 600;
        }

        header nav ul.nav li a {
            color: #ffffff;
            text-decoration: none;
            font-size: 1rem;
            font-weight: 500;
        }

        header nav ul.nav li a:hover {
            text-decoration: underline;
        }

        /* Main Content */
        main.container {
            padding: 20px;
            width: 100%;
        }

        main h2 {
            color: #A4947;
            margin-bottom: 20px;
            font-weight: 600;
        }

        .row {
            margin: 0;
            /* Reset Bootstrap row margins */
        }

        /* Feature Cards */
        .card {
            height: 100%;
            margin-bottom: 20px;
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 6px 12px rgba(0, 0, 0, 0.2);
        }

        .btn-primary {
            background-color: #638C6D;
            border: none;
        }

        .btn-primary:hover {
            background-color: #638C6D;
        }

        .card-title {
            color: black;
        }

        /* Footer */
        footer.bg-dark {
            background-color: #333 !important;
        }

        footer p {
            margin: 0;
            font-size: 0.9rem;
            color: #e0e0e0;
        }

        footer {
            position: fixed;
            bottom: 0;
            width: 100%;
            background-color: #333;
            color: white;
            padding: 20px 0;
            text-align: center;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
            }

            .main-content {
                margin-left: 0;
            }

            .sidebar.active {
                transform: translateX(0);
            }
        }

        @media (max-width: 576px) {
            .sidebar {
                width: 100%;
                height: auto;
                position: static;
            }

            .card {
                margin-bottom: 20px;
            }

            .main-content {
                margin-left: 0;
            }

            .sidebar.active+header .nav {
                display: none;
            }
        }

        /* Toggle Button for Sidebar */
        .toggle-btn {
            position: fixed;
            left: 20px;
            top: 20px;
            background-color: #638C6D;
            color: white;
            border: none;
            padding: 10px;
            cursor: pointer;
            z-index: 1100;
            display: none;
        }

        @media (max-width: 768px) {
            .toggle
        }
    </style>
</head>

<body>

    <button class="toggle-btn" onclick="toggleSidebar()">
        <i class="fas fa-bars"></i>
    </button>

    <!-- Sidebar -->
    <div class="wrapper">
        <div class="sidebar">
            <h2 class="text-white">Dashboard</h2>
            <a href="dashboard_user.php"><i class="fas fa-home"></i> Home</a>
            <a href="bookAppointment.php"><i class="fas fa-calendar-plus"></i> Appointments</a>
            <a href="updateProfile.php"><i class="fas fa-user-edit"></i> Profile</a>
            <a href="viewRecords.php"><i class="fas fa-folder-open"></i> Records</a>
            <a href="makePayment.php"><i class="fas fa-credit-card"></i> Payment</a>
            <a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </div>

        <!-- Dashboard Header -->
        <div class="main-content">
            <header class="bg-primary text-white text-center py-4">
                <h1>Welcome, <?= htmlspecialchars($_SESSION['username']); ?>!</h1>
                <h5>Track your pet's health and manage appointments easily.</h5>
                <nav>
                    <ul class="nav justify-content-center mt-3">
                        <li class="nav-item">
                            <a class="nav-link text-white fw-bold" href="dashboard_user.php"><i class="fas fa-home"></i> Home</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link text-white fw-bold" href="bookAppointment.php"><i class="fas fa-calendar-plus"></i> Appointments</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link text-white fw-bold" href="updateProfile.php"><i class="fas fa-user-edit"></i> Profile</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link text-white fw-bold" href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
                        </li>
                    </ul>
                </nav>
            </header>

            <!-- Dashboard Content -->
            <main class="container mt-5">

                <!-- Feature Section -->
                <div class="row justify-content-center">
                    <!-- Book Appointment -->
                    <div class="col-md-3 mb-3">
                        <div class="card text-center shadow-sm">
                            <div class="card-body">
                                <h3 class="card-title">Book Appointment</h3>
                                <p class="card-text">Schedule an appointment for your pet.</p>
                                <a href="bookAppointment.php" class="btn btn-primary">
                                    <i class="fas fa-calendar-plus"></i> Book Now
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Update Profile -->
                    <div class="col-md-3 mb-3">
                        <div class="card text-center shadow-sm">
                            <div class="card-body">
                                <h3 class="card-title">Update Profile</h3>
                                <p class="card-text">Update your personal and pet information.</p>
                                <a href="updateProfile.php" class="btn btn-primary">
                                    <i class="fas fa-user-edit"></i> Update
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- View Records -->
                    <div class="col-md-3 mb-3">
                        <div class="card text-center shadow-sm">
                            <div class="card-body">
                                <h3 class="card-title">View Records</h3>
                                <p class="card-text">View past appointments and payment records.</p>
                                <a href="viewRecords.php" class="btn btn-primary">
                                    <i class="fas fa-folder-open"></i> View Records
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Make Payment -->
                    <div class="col-md-3 mb-3">
                        <div class="card text-center shadow-sm">
                            <div class="card-body">
                                <h3 class="card-title">Make Payment</h3>
                                <p class="card-text">Pay outstanding bills for appointments or services.</p>
                                <a href="makePayment.php" class="btn btn-primary">
                                    <i class="fas fa-credit-card"></i> Pay Now
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <!-- Footer -->
    <footer class="bg-dark text-white text-center py-3">
        <p class="mb-0">&copy; 2024 Paw & Claw Clinic| All rights reserved.</p>
    </footer>
    <!--Start of Tawk.to Script-->
    <script type="text/javascript">
        var Tawk_API = Tawk_API || {},
            Tawk_LoadStart = new Date();
        (function() {
            var s1 = document.createElement("script"),
                s0 = document.getElementsByTagName("script")[0];
            s1.async = true;
            s1.src = 'https://embed.tawk.to/678a13403a8427326070875c/1ihplmdap';
            s1.charset = 'UTF-8';
            s1.setAttribute('crossorigin', '*');
            s0.parentNode.insertBefore(s1, s0);
        })();
    </script>
    <!--End of Tawk.to Script-->

    <script>
        function toggleSidebar() {
            document.querySelector('.sidebar').classList.toggle('active');
        }
    </script>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>