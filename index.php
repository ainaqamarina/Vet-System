<?php
// Check if the session is already started before calling session_start()
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Your other PHP logic here
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Paws and Claws Veterinary Clinic</title>

    <!-- Font Awesome and Google Fonts -->
    <link rel="stylesheet" href="css/updated.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Dancing+Script&family=Montserrat:wght@400;700&family=Poppins:wght@400;600&display=swap" rel="stylesheet">

    <!-- Custom Styles -->
    <style>
        /* Global Styles */
        body {
            font-family: 'Poppins', sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f5f5f5;
            color: #333;
        }

        /* Header Section */
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 20px;
            background-color: #43766C;
            color: white;
        }

        .header img {
            width: 120px;
        }

        .navbar {
            flex: 1;
            text-align: center;
        }

        .navbar a {
            margin: 0 15px;
            color: white;
            text-decoration: none;
            font-weight: bold;
        }

        .navbar a:hover {
            color: #CBA35C;
        }

        .auth-buttons {
            display: flex;
            gap: 15px;
        }

        .auth-buttons a {
            background-color: #CBA35C;
            color: white;
            text-decoration: none;
            padding: 10px 20px;
            border-radius: 5px;
            font-weight: bold;
            transition: background-color 0.3s ease;
        }

        .auth-buttons a:hover {
            background-color: #A6654B;
        }

        /* Hero Section */
        .background-image {
            background: url('images/backgrounds.jpg') center/cover no-repeat;
            position: relative;
            color: white;
            text-align: center;
            padding: 150px 20px;
        }


        .background-image::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
            /* Dark overlay */
            z-index: 1;
        }

        .background-content {
            position: relative;
            z-index: 2;
        }

        .background-content h1 {
            font-size: 2.5rem;
            margin-bottom: 20px;
            font-family: 'Dancing Script', cursive;
        }

        .background-content p {
            font-size: 1.2rem;
            margin-bottom: 20px;
        }

        .btn-readmore {
            padding: 12px 25px;
            background-color: #CBA35C;
            color: white;
            border: none;
            text-decoration: none;
            font-weight: bold;
            border-radius: 5px;
        }

        .btn-readmore:hover {
            background-color: #A6654B;
        }

        /* About Section */
        .about {
            padding: 50px 20px;
            text-align: center;
        }

        .about img {
            width: 280px;
            margin-top: 20px;
            border-radius: 10px;
        }

        .about h1 {
            font-size: 2rem;
            margin-bottom: 20px;
            color: #43766C;
        }

        /* Services Section */
        .our-services {
            padding: 50px 20px;
            background-color: #f9f9f9;
        }

        .our-services h1 {
            margin-bottom: 30px;
            font-size: 2rem;
            color: #43766C;
        }

        .service-container {
            display: flex;
            justify-content: center;
            gap: 20px;
            flex-wrap: wrap;
        }

        .service-card {
            background: white;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            padding: 20px;
            border-radius: 10px;
            text-align: center;
            width: 300px;
            transition: transform 0.3s;
        }

        .service-card:hover {
            transform: scale(1.05);
        }

        .service-card i {
            font-size: 50px;
            color: #CBA35C;
        }

        .service-card h2 {
            margin: 15px 0;
            color: #43766C;
        }

        .service-card p {
            font-size: 0.9rem;
            color: #666;
        }

        /* Footer Section */
        .footer {
            padding: 40px 20px;
            background-color: #43766C;
            color: white;
            text-align: center;
        }

        .footer h2 {
            margin-bottom: 20px;
        }

        .footer ul {
            list-style: none;
            padding: 0;
        }

        .footer ul li {
            margin: 10px 0;
        }

        .footer ul li a {
            color: white;
            text-decoration: none;
        }

        .footer ul li a:hover {
            text-decoration: underline;
        }
    </style>
</head>

<body>
    <!-- Header -->
    <header class="header">
        <img src="images/logovet.png" alt="Paws and Claws Logo">
        <nav class="navbar">
            <a href="#">Home</a>
            <a href="#aboutus">About</a>
            <a href="services.php">Services</a>
            <a href="contact.php">Contact</a>

        </nav>
        <div class="auth-buttons">
            <a href="register.php">Register</a>
            <a href="login.php">Login</a>
        </div>
    </header>

    <!-- Hero Section -->
    <div class="background-image">
        <div class="background-content">
            <h1>Nurturing Every Paw and Claw</h1>
            <p>Providing exceptional care with love and expertise.</p>
            <a href="#aboutus" class="btn-readmore">Learn More</a>
        </div>
    </div>

    <!-- About Section -->
    <div class="about" id="aboutus">
        <h1>About Us</h1>
        <p>Providing compassionate, high-quality care for all animals, from household pets to exotic creatures.</p>
        <img src="images/animals.png" alt="About Us">
    </div>

    <!-- Services Section -->
    <div class="our-services" id="services">
        <h1>Our Special Services</h1>
        <div class="service-container">
            <div class="service-card">
                <i class="fas fa-notes-medical"></i>
                <h2>General Veterinary Care</h2>
                <p>Routine check-ups and preventive care for your pets’ health.</p>
            </div>
            <div class="service-card">
                <i class="fas fa-hospital-user"></i>
                <h2>Exotic Animal Care</h2>
                <p>Specialized care for reptiles, birds, and small mammals.</p>
            </div>
            <div class="service-card">
                <i class="fas fa-user-md"></i>
                <h2>Emergency Services</h2>
                <p>Immediate attention and surgical care for critical cases.</p>
            </div>
        </div>
    </div>

    <!-- Footer Section -->
    <footer class="footer" id="contact">
        <h2>Contact Us</h2>
        <p><i class="fas fa-map-marker-alt"></i> 123 Paw Lane, Pet City</p>
        <p><i class="fas fa-phone"></i> 03-51234567</p>
        <p><i class="fas fa-phone"></i> 013-2666012</p>
        <p><i class="fas fa-envelope"></i> paws&clawsVet@gmail.com</p>
    </footer>
    <button class="chatbot-toggler">
        <span>
            <img src="https://img.icons8.com/?size=256&id=54385&format=png" alt="Open Chatbot" />
        </span>
        <span>
            <img src="https://img.icons8.com/?size=256&id=71200&format=png" alt="Close Chatbot" />
        </span>
    </button>


    <div class="chatbot">
        <header>
            <h2>Vet Assistant AI</h2>
            <small style="font-size: 1rem">
                <img src="https://img.icons8.com/?size=256&id=JIlJqN3SJL07&format=png" alt="Online Icon" />
                Online
            </small>
            <span class="close-btn"></span>
        </header>

        <ul class="chatbox">
            <li class="chat incoming">
                <span><img src="images/aiCat.jpg" alt="Bot Icon" style="width: 35px; height: 35px;" /></span>
                <p>
                    Hi there! Welcome to VetAssistant AI. How can I assist you today?
                </p>
            </li>

            <div class="chat-options">
                <button class="option-btn" data-query="Pet Health Tips">
                    Pet Health Tips
                </button>
                <button class="option-btn" data-query="Vaccination Schedules">
                    Vaccination Schedules
                </button>
                <button class="option-btn" data-query="Common Pet Illnesses">
                    Common Pet Illnesses
                </button>
                <button class="option-btn" data-query="Emergency Procedures">
                    Emergency Procedures
                </button>
                <button class="option-btn" data-query="Grooming Tips">
                    Grooming Tips
                </button>
                <button class="option-btn" data-query="Treatment Schedule">
                    Treatment Schedule
                </button>

                <?php
                if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true) {
                    // If the user is an admin, show a link instead of the button
                    echo '<a href="liveChat.php" class="option-btn" id="live-agent-btn">Talk to a Live Agent</a>';
                } else {
                    // If the user is not an admin, show the regular button
                    echo '<button id="live-agent-btn" class="option-btn">Talk to a Live Agent</button>';
                }
                ?>
            </div>
        </ul>



        <div class="chat-input">
            <textarea
                placeholder="Enter a message..."
                spellcheck="false"
                required></textarea>
            <span id="send-btn">
                <img src="images/sendMessage.png" alt="Send" />
            </span>

        </div>
    </div>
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
    <script src="js/aichatbot/script.js"></script>
    <script src="js/switchToLiveAgent/script.js"></script>
</body>

</html>