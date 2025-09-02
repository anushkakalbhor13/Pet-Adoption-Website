<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Adoption Page</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f9f9f9;
            color: #333;
            margin: 0;
            padding: 0;
        }

        .container {
            max-width: 800px;
            margin: 20px auto;
            padding: 20px;
            background-color: #f0f0f0;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        .container1 {
            max-width: 800px;
            margin: 20px auto;
            padding: 20px;
            background-color:#bbafaf;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        h1{
            color:#744f32;
            text-align: center;
            margin-bottom: 20px;
        }

        .details h2 {
            text-align: center;
            color: #4CAF50;
            border: 2px solid #4CAF50;
            padding: 5px 10px;
            display: inline-block;
            border-radius: 5px;
        }

        h2{
            color: #4CAF50;
            text-align: center;
            margin-bottom: 20px;
        }
        img {
            display: block;
            margin: 0 auto;
            width:350px;
            height: 500px;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        #pet-details {
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 20px;
        }

        #pet-details .details {
            margin-left: 20px;
        }

        #pet-details-container {
            background-color: #fff;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            padding: 20px;
        }

        #adoption-form {
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
            border-radius: 8px;
            background-color: #fff;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        label {
            display: block;
            margin-bottom: 5px;
            color: #555;
        }

        input, textarea {
            width: 100%;
            padding: 10px;
            margin-bottom: 15px;
            border: 1px solid #ccc;
            border-radius: 5px;
            box-sizing: border-box;
            font-size: 16px;
        }

        button {
            width: 100%;
            padding: 12px;
            background-color: #4CAF50;
            color: #fff;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
            transition: background-color 0.3s ease-in-out;
        }

        button:hover {
            background-color: #45a049;
        }

        a {
            color: #black;
            text-decoration: none;
            transition: color 0.3s ease-in-out;
        }

        a:hover {
            color: #45a049;
        }
    </style>
</head>
<body>
<div class="container">
    <h1>Pet Adoption Details</h1>
    <div id="pet-details-container">
    <div id="pet-details">
        <img src="dog.jpg" alt="Pet Image">
        <div class="details">
            <!-- JavaScript will populate this section dynamically -->
        </div>
    </div>
</div>

<div class="container" style="background-color: #e0e0e0;">
    <h2>Adoption Form</h2>
    <form id="adoption-form">
        <label for="name">Your Name:</label>
        <input type="text" id="name" name="name" required placeholder="Enter your Full Name"><br>

        <label for="email">Your Email:</label>
        <input type="email" id="email" name="email" required placeholder="Enter your Email"><br>

        <label for="phone">Your Phone:</label>
        <input type="tel" id="phone" name="phone" required placeholder="Enter your Phone Number"><br>

        <label for="message">Message:</label><br>
        <textarea id="message" name="message" rows="4" cols="50" required placeholder="Write your message here..."></textarea><br>

        <button type="submit">Submit Adoption Request</button>
    </form>
</div>

<div class="container1" style="text-align: center;">
    <p><b>After submitting the form, you can visit:</b></p>
    <ul type="none">
        <li><a href="index.php">Home Page</a></li>
        <li><a href="contact us.php">Contact Us</a></li>
        <li><a href="shop.php">Shop Items</a></li>
        <li><a href="services.php">Our Services</a></li>
    </ul>
</div>


<script>
    // Function to retrieve URL parameters
    function getUrlParameter(name) {
        name = name.replace(/[\[\]]/g, "\\$&");
        var regex = new RegExp("[?&]" + name + "(=([^&#]*)|&|#|$)"),
            results = regex.exec(window.location.href);
        if (!results) return null;
        if (!results[2]) return '';
        return decodeURIComponent(results[2].replace(/\+/g, " "));
    }

    // Function to populate pet details on the page
    function populatePetDetails() {
        var petName = getUrlParameter('name');
        var petPrice = getUrlParameter('price');
        var petAge = "2 years"; // Example: replace with actual age
        var petLocation = "Pune"; // Example: replace with actual location
        var petDetails = "Likes to play fetch, allergic to cats."; // Example: replace with additional details
        var petGender = "Male"; // Example: replace with actual gender
        var extraInfo = `
            <p><b>Age:</b> ${petAge}</p>
            <p><b>Location:</b> ${petLocation}</p>
            <p><b>Gender:</b> ${petGender}</p>
            <p><b>Additional Details:</b> ${petDetails}</p>
        `;

        // Dynamically populate pet details on the page
        var petDetailsHtml = `
            <h2>${petName}</h2>
            <p><b>Price:</b> $${petPrice}</p>
            ${extraInfo}
        `;
        document.querySelector('#pet-details .details').innerHTML = petDetailsHtml;
    }

    // Event listener for form submission
    document.getElementById('adoption-form').addEventListener('submit', function(event) {
        event.preventDefault(); // Prevent default form submission
        // You can add your form submission logic here, like sending data to a server
        // For the sake of simplicity, let's just display a success message
        alert('Your adoption request has been submitted successfully! We will contact you soon.');
    });

    // Call populatePetDetails function when the page loads
    window.onload = populatePetDetails;
</script>
</body>
</html>
