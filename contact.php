<?php
// Include the database configuration file
include('includes/config.php');

// Check if the form is submitted via POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Sanitize input data to prevent XSS attacks
    $name = htmlspecialchars($_POST['name']);
    $email = htmlspecialchars($_POST['email']);
    $message = htmlspecialchars($_POST['message']);

    // Prepare SQL query to insert the data into the contact_form table
    $stmt = $conn->prepare("INSERT INTO contact_form (full_name, email, problem) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $name, $email, $message);

    // Execute the statement and check for success
    if ($stmt->execute()) {
        $response = "Your message has been received. Thank you for contacting us!";
    } else {
        $response = "Error: " . $stmt->error;
    }

    // Close the statement and connection
    $stmt->close();
    $conn->close();

    // Redirect back with response message
    echo "<script>
        alert('$response');
        window.location.href = 'contact.php';
    </script>";
    exit;
} else {
    // echo "Invalid request method.";
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <title>Contact Us</title>
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f5f5f5;
            color: #333;
        }

        .heading {
            text-align: center;
            font-size: 2.5rem;
            color: #43766C;
            margin: 20px 0;
        }

        .contact {
            padding: 40px 20px;
            background-color: #43766C;
            color: white;
        }

        .contact .box-container {
            display: flex;
            justify-content: center;
            gap: 20px;
            flex-wrap: wrap;
        }

        .contact .box {
            background: white;
            color: #43766C;
            border-radius: 10px;
            padding: 20px;
            text-align: center;
            flex: 1;
            min-width: 250px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        .contact .box i {
            font-size: 2rem;
            margin-bottom: 10px;
            color: #CBA35C;
        }

        .contact .box a {
            display: inline-block;
            margin-top: 10px;
            padding: 10px 20px;
            background-color: #CBA35C;
            color: white;
            text-decoration: none;
            border-radius: 5px;
        }

        .contact .box a:hover {
            background-color: #A6654B;
        }

        .form {
            padding: 40px 20px;
            background-color: #f9f9f9;
            text-align: center;
        }

        .form .container {
            max-width: 600px;
            margin: 0 auto;
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        .form h3 {
            color: #43766C;
            margin-bottom: 20px;
        }

        .form .box {
            width: 100%;
            padding: 10px;
            margin: 10px 0;
            border: 1px solid #ccc;
            border-radius: 5px;
        }

        .form .btn {
            padding: 10px 20px;
            background-color: #CBA35C;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-weight: bold;
            transition: background-color 0.3s;
        }

        .form .btn:hover {
            background-color: #A6654B;
        }
    </style>
</head>

<body>
    <!-- Contact Section -->
    <section class="contact">
        <h1 class="heading">Contact Us</h1>
        <div class="box-container">
            <div class="box">
                <i class="fa-solid fa-headphones"></i>
                <p class="center">People can Live Chat with our support</p>
            </div>
            <div class="box">
                <i class="fa-regular fa-envelope"></i>
                <p class="center">Use this Email to send us about the problem faced at paws&clawsVet@gmail.com</p>
            </div>
            <div class="box">
                <i class="fa-solid fa-phone"></i>
                <p class="center">Toll Free Number: +03-51234567</p>
            </div>
        </div>
    </section>

    <!-- Contact Form Section -->
    <section class="form">
        <h1 class="heading">Contact Us By Filling Form</h1>
        <div class="container">
            <form action="contact.php" method="POST">
                <h3>Fill Up This Form</h3>
                <input type="text" name="name" placeholder="Enter Your Full Name" class="box" required>
                <input type="email" name="email" placeholder="Enter Your Email" class="box" required>
                <textarea name="message" placeholder="Write About Your Problem" class="box" required></textarea>
                <input type="submit" value="Send Us" class="btn">
            </form>
        </div>
    </section>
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
</body>

</html>