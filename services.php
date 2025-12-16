<?php
include 'includes/config.php'; // Include your database configuration
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Our Services | Young Veterinary Clinic</title>
    <link rel="stylesheet" href="assets/services.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background: linear-gradient(135deg, #43766C , #638C6D);
            color: #638C6D;
        }

        header {
            background-color: #638C6D;
            padding: 1rem;
        }

        nav ul {
            list-style-type: none;
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
        }

        nav ul li {
            margin: 0 15px;
        }

        nav ul li a {
            text-decoration: none;
            color: #FCFAEE;
            font-weight: bold;
            transition: color 0.3s;
        }

        nav ul li a:hover, .active {
            color: #CEE6F3;
        }

        .service-intro {
            background-color: #CEE6F3;
            padding: 2rem;
            text-align: center;
        }

        .service-intro h1 {
            margin: 0;
            color: #FFB347;
        }

        .service-intro p {
            color: black;
            margin: 10px 0 0;
        }

        .services {
            padding: 2rem;
        }

        .services .container {
            display: flex;
            flex-wrap: wrap;
            gap: 2rem;
            justify-content: center;
        }

        .service {
            background-color: #AAB396;
            border-radius: 10px;
            padding: 1.5rem;
            width: 300px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            text-align: center;
            transition: transform 0.3s;
        }

        .service:hover {
            transform: scale(1.05);
        }

        .service h2 {
            color: #FFB347;
            background-color: #638C6D;
            padding: 0.5rem;
            border-radius: 5px;
        }

        .service p {
            color: black;
            margin: 10px 0;
        }

        .service p strong {
            color: #c14608d3;
        }

        footer {
            background-color: #638C6D;
            color: #FCFAEE;
            text-align: center;
            padding: 1rem 0;
            margin-top: 2rem;
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <header>
        <nav>
            <ul>
                <li><a href="index.php">Home</a></li>
                <li><a href="services.php" class="active">Services</a></li>
                <li><a href="contact.php">Contact</a></li>
            </ul>
        </nav>
    </header>

    <!-- Service Introduction Section -->
    <section class="service-intro">
        <div class="container">
            <h1>Our Veterinary Services</h1>
            <p>At Paw & Claw Veterinary Clinic, we provide top-notch medical care for your pets. Our services are designed to ensure the health and happiness of your furry friends.</p>
        </div>
    </section>

    <!-- Services Section -->
    <section class="services">
        <div class="container">
            <div class="service">
                <h2>General Check-ups</h2>
                <p>Regular check-ups are essential to ensure your pet's well-being. We perform complete health assessments to detect any underlying conditions early.</p>
                <p><strong>Price:</strong> RM 50</p>
            </div>

            <div class="service">
                <h2>Vaccinations</h2>
                <p>We offer a full range of vaccinations to protect your pet from common diseases. Our clinic ensures your pet stays safe and healthy with up-to-date shots.</p>
                <p><strong>Price:</strong> RM 100 - RM 150 (Depending on vaccine type)</p>
            </div>

            <div class="service">
                <h2>Spaying and Neutering</h2>
                <p>Our clinic provides professional spaying and neutering services for pets. This procedure helps prevent unwanted litters and can also reduce certain health risks.</p>
                <p><strong>Price:</strong> RM 300 - RM 500</p>
            </div>

            <div class="service">
                <h2>Dental Care</h2>
                <p>Good oral health is crucial for your pet. We offer professional dental cleanings, check-ups, and treatments for pets with oral health issues.</p>
                <p><strong>Price:</strong> RM 150</p>
            </div>

            <div class="service">
                <h2>Emergency Care</h2>
                <p>In case of an emergency, we provide immediate care to help stabilize and treat your pet. Our experienced team is always ready for any urgent medical needs.</p>
                <p><strong>Price:</strong> RM 200 - RM 500 (Depending on treatment)</p>
            </div>

            <div class="service">
                <h2>Pet Grooming</h2>
                <p>Our grooming services include bathing, haircuts, nail trimming, and ear cleaning, keeping your pet looking and feeling great.</p>
                <p><strong>Price:</strong> RM 80 - RM 150 (Depending on pet size)</p>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <div class="container">
            <p>&copy; 2024 Paw & Claw Clinic| All rights reserved.</p>
        </div>
    </footer>

</body>
</html>
