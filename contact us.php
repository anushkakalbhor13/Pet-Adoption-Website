<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us</title>
    <link rel="stylesheet" href="common.css">
    <style>
                * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Arial', sans-serif;
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            background-color: #f5f3f3;
            color: #333333;
        }

        header {
            background-color: #744f32;
            color: rgb(253, 247, 252);
            text-align: center;
            padding: 1em;
        }

        .contain {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
            background-color: #fff;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        h2 {
            color: #744f32;
            border-bottom: 2px solid  #744f32;
            padding-bottom: 10px;
            margin-bottom: 20px;
        }

        p {
            margin-bottom: 10px;
        }

        iframe {
            width: 100%;
            height: 300px;
            border: none;
            border-radius: 10px;
            margin-bottom: 20px;
        }

        a {
            text-decoration: none;
            color: #744f32;
            margin-right: 10px;
        }

        form {
            display: flex;
            flex-direction: column;
            max-width: 1200px;
            margin: 10 auto;
            padding: 20px;
            box-sizing: border-box;
            background-color:#ddd;

        }

        label {
            margin-top: 15px;
            color: #333;
        }

        input,
        textarea {
            width: 100%;
            padding: 10px;
            margin-bottom: 15px;
            box-sizing: border-box;
            border: 1px solid #ddd;
            border-radius: 5px;
        }

        button {
            background-color: #744f32;
            color: #fff;
            padding: 10px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        button:hover {
            background-color: #744f32;
        }
        .header, .top-section {
            color: #ddd;
            text-align: center;
            margin-bottom: 20px;
            padding: 40px 20px;
            border-radius: 10px;
            background-color: #744f32;
        }

        footer {
            background-color: #382e27;
            color: #fff;
            text-align: center;
            padding: 20px 0;
            margin-top: 20px;
            border-radius: 8px;
        }

        footer p {
            margin: 0;
        }

        nav {
            background-color: #382e27;
            padding: 10px 50px;
            text-align: center;
            color: #fff;
            display: flex;
            margin-bottom: 20px;
            justify-content: space-between;
        }

        .container {
            max-width: 2000px;
            margin: 10 auto;
            padding: 5px;
            border-radius:8px;
            box-sizing: border-box;
        }
        h1{
            color:#fff;
        }

        nav .left-links,
        nav .right-links {
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        nav a {
            color: #fff;
            text-decoration: none;
            margin: 0 15px;
            font-size: 1.2em;
        }

        .social-media-icons {
    margin-top: 20px;
}

.social-media-icons a {
    display: inline-block;
    margin-right: 10px;
}

.social-media-icons img {
    width: 40px; /* Adjust the size of the icons as needed */
    height: 40px;
    border-radius: 50%; /* Make the icons circular */
    transition: transform 0.3s ease-in-out;
}

.social-media-icons img:hover {
    transform: scale(1.1); /* Add a slight scale effect on hover */
}

    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Contact Us</h1>
        </div>

<nav>
            <div class="left-links">
                <a href="index.php">Home</a>
                <a href="contact us.php">Contact Us</a>
                <a href="shop.php">Shop Items</a>
                <a href="search.php">Search for Pets</a>
                <a href="services.php">Our Services</a>
            </div>
            <div class="right-links">
                <a href="login.php">Logout</a>
                <a href="register.php">Register</a>
            </div>
</nav>
    

    <div class="contain">
        <h2>Contact Information</h2>
        <p>Email: adoptafurrybuddy@gmail.com</p>
        <p>Phone: +91 1234567890</p>
        <p>Address: Loni Kalbhor, Pune-412201</p>
<br>
        <h2>Our Location</h2>
            <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d15135.1441429871!2d74.00507494671845!3d18.493348553441134!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3bc2e8015a3da997%3A0x6ea28cf1924e2860!2sMIT%20ADT%20UNIVERSITY%2C%20Loni%20Kalbhor%2C%20Maharashtra%20412201!5e0!3m2!1sen!2sin!4v1711631056784!5m2!1sen!2sin" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>

        <br><br>
        <h2>Contact Form</h2>
            <form action="process_contact_form.php" method="post">
            <label for="name">Name:</label>
            <input type="text" id="name" name="name" required>

            <label for="email">Email:</label>
            <input type="email" id="email" name="email" required>

            <label for="subject">Subject:</label>
            <input type="text" id="subject" name="subject" required>

            <label for="message">Message:</label>
            <textarea id="message" name="message" required></textarea>

            <button type="submit">Submit</button>
        </form>
        <br><br>
        <h2>Connect with Us</h2>
        <p>Follow us on social media:</p>
        <div class="social-media-icons">
        <a href="https://www.facebook.com/adoptafurrybuddy" target="_blank"><img src="fb.png" alt="Facebook"></a>
        <a href="https://www.twitter.com/adoptafurrybuddy" target="_blank"><img src="twit.png" alt="Twitter"></a>
        <a href="https://www.instagram.com/adoptafurrybuddy" target="_blank"><img src="ins.png" alt="Instagram"></a>
        <a href="https://www.whatsapp.com/adoptafurrybuddy" target="_blank"><img src="wha.png" alt="Whatsapp"></a>
    </div>

    </div>

    <footer>
        <p>Contact Us: contact@adoptafurrybuddy.com</p>
    </footer>

</body>
</html>
