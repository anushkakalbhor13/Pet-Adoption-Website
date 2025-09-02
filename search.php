<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AdoptaFurryBuddy! - Home</title>
    <link rel="stylesheet" href="common.css">
    <style>

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background-color: #f9f0f0;
            color: #333;
        }

        header {
            background-color: #744f32;
            padding: 20px;
            text-align: center;
            color: #fff;
        }

        nav {
            background-color: #382e27;
            padding: 10px 50px;
            text-align: center;
            color: #fff;
            display: flex;
            justify-content: space-between;
        }

        nav .left-links,
        nav .right-links {
            display: flex;
            justify-content: space-between;
        }

        nav a {
            color: #fff;
            text-decoration: none;
            margin: 0 15px;
            font-size: 1.2em;
        }

        main {
            padding: 20px;
            text-align: center;
        }

        .contain {
            max-width: 1200px;
            margin: 0 auto;
            display: flex;
            flex-wrap: wrap;
            color: #000;
        }

        .container {
            max-width: 2000px;
            margin: 10 auto;
            padding: 5px;
            border-radius:8px;
            box-sizing: border-box;
        }

        .middle-content {
            width: 100%;
            padding: 10px;
            border-radius: 8px;
            background-color: #fff;
            margin-bottom: 20px;
        }
        .pet-list {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            margin-top: 20px;
            list-style-type: none;
            padding: 0;
        }

        .pet {
            width: calc(33.33% - 20px); /* Adjust width to fit 3 pets per row */
            margin-bottom: 40px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease-in-out;
            border-radius: 10px;
            overflow: hidden;
        }

        .pet:hover {
            transform: translateY(-5px);
        }

        .pet img {
            width: 300px;
            height: 300px;
            border-radius: 10px 10px 0 0;
        }

        .pet-content {
            padding: 20px;
            background-color: #fff;
            border-radius: 0 0 10px 10px;
        }

        .pet h3 {
            margin-bottom: 10px;
            font-size: 1.2em;
            color: #333;
        }

        .pet p {
            color: #666;
            margin-bottom: 20px;
        }

        .pet button {
            display: block;
            width: 100%;
            padding: 10px 0;
            border: none;
            border-radius: 5px;
            background-color: #744f32;
            color: #fff;
            font-size: 1em;
            cursor: pointer;
            transition: background-color 0.3s ease-in-out;
        }

        .pet button:hover {
            background-color: #5e3c23;
        }

        .pet-container {
            margin-bottom: 40px;
        }

        .pet-category {
            font-size: 1.5em;
            margin-bottom: 20px;
        }
        
        footer {
            background-color: #382e27;
            color: #fff;
            text-align: center;
            padding: 20px 0;
            margin-top: 20px;
            border-radius: 8px;
            width: 100%;
        }

        footer p {
            margin: 0;
        }

        p {
            font-size: 1.1em;
            margin-bottom: 20px;
        }

        hr{
            border-weight:10px;
        }

        h1{
            color:#fff;
        }

        .btn {
            display: inline-block;
            background-color: #4CAF50;
            color: #fff;
            padding: 10px 20px;
            border-radius: 5px;
            text-decoration: none;
            transition: background-color 0.3s ease-in-out;
        }

        .btn:hover {
            background-color: #45a049;
        }

        .header, .top-section {
            text-align: center;
            margin-bottom: 20px;
            padding: 40px 40px;
            border-radius: 10px;
            background-color: #744f32;
        }

        .page-options {
            text-align: center;
            margin-bottom: 20px;
            padding: 20px;
            background-color: #121111;
            border-radius: 10px;
        }

        .page-options a {
            color: #fbf9f9;
            text-decoration:double;
            margin: 0 10px;
            transition: color 0.3s ease;
            font-weight:bolder;
        }

        .page-options a:hover {
            color: #a07145;
        }
        .hidden {
            display: none;
        }

        .show-more {
            display: flex;
            justify-content: center;
            text-align:center;
            width:100%;
        }

        .show-more btn {
            background-color: #bbafaf;
            border:3px;
            border-radius: 10px;
            padding: 15px;
            cursor: pointer;
            transition: background-color 0.3s ease-in-out;     
    text-align:center; /* Align button to the right */
    margin-top: 20px; /* Adjust margin as needed */
    width: 20px; /* Make the button take full width */
}


        .show-more button:hover {
            background-color:#bbafaf;
        }
    </style>
</head>
<body>

    <div class="container">
        <div class="header">
            <h1>Search for your new furry friends</h1>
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
                <a href="cart.php">Cart <span id="cart-count">0</span></a>
            </div>
        </nav>

        <main>
        <div id="cart-items"></div>
        <div class="contain">
        <div class="middle-content">
        <div class="pet-container">
            <br>
            <h2 class="pet-category">Dogs</h2>
                        <ul class="pet-list">
                            <!-- Dog items -->
                            <li class="pet">
                                <img src="dog1.jpg" alt="Dog">
                                <div class="pet-content">
                                    <h3>Max</h3>
                                    <p>Energetic dog ready to bring joy to your family.</p>
                                    <p> Male, 2 year and 3 months old</p>
                                    <button class="btn add-to-cart" data-name="Max" data-id="100" data-price="550">Adopt me!!</button>
                                </div>
                            </li>
                            <li class="pet">
                                <img src="dog.jpg" alt="Dog">
                                <div class="pet-content">
                                <h3>Chotu</h3>
                                <p>Adorable dog looking for a loving home.</p>
                                <br>
                                <p> Male, 1 year old</p>
                                    <button class="btn add-to-cart" data-name="Chotu" data-id="99" data-price="500">Adopt me!!</button>
                                </div>
                            </li>
                            <li class="pet">
                                <img src="dog8.jpg" alt="Dog">
                                <div class="pet-content">
                                <h3>Elsa</h3>
                    <p>Energetic dog ready to bring joy to your family.</p>
                    <p>Female, 4 months old.</p>
                                    <button class="btn add-to-cart" data-id="98" data-name="Elsa" data-price="450">Adopt me!!</button>
                                </div>
                            </li>
                            <li class="pet hidden">
                                <img src="dog7.jpg" alt="Dog">
                                <div class="pet-content">
                                <h3>Miku</h3>
                    <p>Loyal companion awaits adoption.</p>
                    <p> Female, 12 months old.</p>
                                    <button class="btn add-to-cart" data-id="97" data-name="Miku" data-price="500">Adopt me!!</button>
                                </div>
                            </li>
                            <li class="pet hidden">
                                <img src="dog3.jpg" alt="Dog">
                                <div class="pet-content">
                                <h3>Hope</h3>
                    <p>Gentle-hearted pup seeks family.</p>
                    <p> Male, 9 months old.</p>
                                    <button class="btn add-to-cart" data-id="96" data-name="Hope" data-price="300">Adopt me!!</button>
                                </div>
                            </li>
                            <li class="pet hidden">
                                <img src="dog4.jpg" alt="Dog">
                                <div class="pet-content">
                                <h3>Mitthu</h3>
                    <p>Friendly dog seeking a forever home.</p>
                    <p>Male, 5 month old</p>
                                    <button class="btn add-to-cart" data-id="95" data-name="Mitthu" data-price="500">Adopt me!!</button>
                                </div>
                            </li>


    </li>
                            <li class="pet hidden">
                                <img src="dog7.jpg" alt="Dog">
                                <div class="pet-content">
                                <h3>Miku</h3>
                    <p>Loyal companion awaits adoption.</p>
                    <p> Female, 12 months old.</p>
                                    <button class="btn add-to-cart" data-id="97" data-name="Miku" data-price="500">Adopt me!!</button>
                                </div>
                            </li>
                            <li class="pet hidden">
                                <img src="dog3.jpg" alt="Dog">
                                <div class="pet-content">
                                <h3>Hope</h3>
                    <p>Gentle-hearted pup seeks family.</p>
                    <p> Male, 9 months old.</p>
                                    <button class="btn add-to-cart" data-id="96" data-name="Hope" data-price="300">Adopt me!!</button>
                                </div>
                            </li>
                            <li class="pet hidden">
                                <img src="dog4.jpg" alt="Dog">
                                <div class="pet-content">
                                <h3>Mitthu</h3>
                    <p>Friendly dog seeking a forever home.</p>
                    <p>Male, 5 month old</p>
                                    <button class="btn add-to-cart" data-id="95" data-name="Mitthu" data-price="500">Adopt me!!</button>
                                </div>
    </li>

            <div class="show-more">
                <button id="showMores">Show More</button>
            </div>

                </ul>
                    </div>
  <hr>
  <br>                  
                <div class="pet-container">
                <h2 class="pet-category">Cats</h2>
                <ul class="pet-list">
                            <!-- Cat items -->
                    <li class="pet">
                    <img src="cat.jpg" alt="Cat">
                    <div class="pet-content">
                    <h3>Verna</h3>
                    <p>Adorable cat looking for a loving home.</p>
                    <p> Female, 1 year old</p>
                    <button class="btn add-to-cart" data-id="94" data-name="Verna" data-price="399">Adopt me!!</button>
                    </div>
                    </li>
                    <li class="pet">
                    <img src="cat6.jpg" alt="Cat">
                    <div class="pet-content">
                    <h3>Kita</h3>
                    <p>Cute cat with a charming personality</p>
                    <p>Female, 7 months old.</p>
                    <button class="btn add-to-cart" data-id="93" data-name="Kita" data-price="250">Adopt me!!</button>
                    </div>
                    </li>
                    <li class="pet">
                    <img src="cat3.jpg" alt="Cat">
                    <div class="pet-content">
                    <h3>Eliza</h3>
                    <p>Sweet kitty seeks affection.</p>
                    <p>Female, 4 years and 9 months old.</p>
                    <button class="btn add-to-cart" data-id="92" data-name="Eliza" data-price="300">Adopt me!!</button>
                    </div>
                    </li>
                    <li class="pet hidden">
                    <img src="cat4.jpg" alt="Cat">
                    <div class="pet-content">
                    <h3>Caramel & Ginger</h3>
                    <p>Affectionate kitties seeks owner..</p>
                    <p> Male, 2 years and 5 months old.</p>
                    <button class="btn add-to-cart" data-id="91" data-name="Caramel & Ginger" data-price="700">Adopt me!!</button>
                    </div>
                    </li>
                    <li class="pet hidden">
                    <img src="cat5.jpg" alt="Cat">
                    <div class="pet-content">
                    <div class="pet-info">
                    <h3>Simba</h3>
                    <p>Curious kitten seeks adventure.</p>
                    <p>Male, 9 months old</p>
                    </div>
                    <button class="btn add-to-cart" data-id="90" data-name="Simba" data-price="200">Adopt me!!</button>
                    </div>
                    </li>
                    <li class="pet hidden">
                    <img src="cat2.jpg" alt="Cat">
                    <div class="pet-content">
                    <div class="pet-info">
                    <h3>Manu</h3>
                    <p>Friendly kitten seeking a forever home</p>
                    <p>Female, 2 years old</p>
                    </div>
                    <button class="btn add-to-cart" data-id="79" data-name="Manu" data-price="200">Adopt me!!</button>
                    </div>
                    </li>

                    <div class="show-more">
                <button id="showMoreCats">Show More</button>
            </div>
            
                </ul>
                </div>

<hr>
<br>

                <div class="pet-container">
                <h2 class="pet-category">Others..</h2>
                <ul class="pet-list">
                            <!-- Cat items -->
                    <li class="pet">
                    <img src="ss.jpg" alt="ss">
                    <div class="pet-content">
                    <h3>Sleepy</h3>
                    <p>Relaxed and calm sloth looking for a cozy tree.</p>
                    <p> Male, 3 year old</p>
                    <button class="btn add-to-cart" data-id="89" data-name="Sleepy" data-price="700">Adopt me!!</button>
                    </div>
                    </li>
                    <li class="pet">
                    <img src="bb.jpg" alt="bb">
                    <div class="pet-content">
                    <h3>Bouncy</h3>
                    <p>Energetic bunny ready to hop into your heart.</p>
                    <p>Male, 4 months old.</p>
                    <button class="btn add-to-cart" data-id="88" data-name="Bouncy" data-price="450">Adopt me!!</button>
                    </div>
                    </li>
                    <li class="pet">
                    <img src="ar.jpg" alt="Rabbit">
                    <div class="pet-content">
                    <h3>Rabii</h3>
                    <p>Cute bunny hopping into your heart.</p>
                    <p>Female, 2 years and 9 months old.</p>
                    <button class="btn add-to-cart"  data-id="87" data-name="Rabii" data-price="450">Adopt me!!</button>
                    </div>
                    </li>
                    <li class="pet hidden">
                    <img src="pp.jpg" alt="Cat">
                    <div class="pet-content">
                    <h3>Mitu</h3>
                    <p>Colorful parrot seeking a companion.</p>
                    <p> Male, 9 months old.</p>
                    <button class="btn add-to-cart" data-id="86" data-name="Mitu" data-price="150">Adopt me!!</button>
                    </div>
                    </li>
                    <li class="pet hidden">
                    <img src="hh.jpg" alt="Cat">
                    <div class="pet-content">
                    <h3>Happy</h3>
                    <p>Small and adorable hamster ready to explore.</p>
                    <p>Male, 3 months old</p>
                    </div>
                    <button class="btn add-to-cart" data-id="90" data-name="Simba" data-price="200">Adopt me!!</button>
                    </div>
                    </li>
                    <div class="show-more">
                <button id="showMoreOthers">Show More</button>
            </div>
            
                </ul>
                </div>           
                </div>
            </div>
        </main>
        <footer>
            <p>Contact Us: contact@adoptafurrybuddy.com</p>
        </footer>
    </div>

    <script>
    function adopt(petName) {
            // Redirect to the adoption page with the pet's name as a query parameter
            window.location.href = adoption.php?pet=${encodeURIComponent(petName)};
        }


    // Function to handle adding items to the cart
    document.querySelectorAll('.add-to-cart').forEach(button => {
        button.addEventListener('click', function() {
            const name = this.getAttribute('data-name');
            const price = parseFloat(this.getAttribute('data-price'));
            addToCart(name, price);
            updateCartCount();
        });
    });

    // Function to add items to the cart
    function addToCart(name, price, imageUrl) {
        // Initialize or retrieve cart from localStorage
        let cart = localStorage.getItem('cart');
        cart = cart ? JSON.parse(cart) : [];

        // Add item to cart
        cart.push({ name, price, imageUrl });
        localStorage.setItem('cart', JSON.stringify(cart));
        alert("${name}" has been added to your cart!);
    }


    function updateCartCount() {

        let cart = localStorage.getItem('cart');
        cart = cart ? JSON.parse(cart) : [];


        const cartCount = cart.length;
        document.getElementById('cart-count').innerText = cartCount;
    }


    updateCartCount();
</script>

<script>
        document.addEventListener('DOMContentLoaded', function() {
            const showMoresButton = document.getElementById('showMores');
            const dogItems = document.querySelectorAll('.pet');
            let counter = 0;

            showMoresButton.addEventListener('click', function() {
                const maxToShow = counter + 3;
                for (let i = counter; i < maxToShow && i < dogItems.length; i++) {
                    dogItems[i].classList.remove('hidden');
                }
                counter += 3;

                // Hide the "Show More" button if there are no more hidden items
                if (counter >= dogItems.length) {
                    showMoresButton.style.display = 'none';
                }
            });
        });
        document.addEventListener('DOMContentLoaded', function() {
    const showMoreCatsButton = document.getElementById('showMoreCats');
    const catItems = document.querySelectorAll('.pet');

    let Counter = 0;

    showMoreCatsButton.addEventListener('click', function() {
        const maxToShow = Counter + 3;
        for (let i = Counter; i < maxToShow && i < catItems.length; i++) {
            catItems[i].classList.remove('hidden');
        }
        Counter += 3;

        // Hide the "Show More" button if there are no more hidden items
        if (Counter >= catItems.length) {
            showMoreCatsButton.style.display = 'none';
        }
    });
});


document.addEventListener('DOMContentLoaded', function() {
    const showMoreOthersButton = document.getElementById('showMoreOthers');
    const otherItems = document.querySelectorAll('.pet');

    let Counter = 0;

    showMoreOthersButton.addEventListener('click', function() {
        const maxToShow = Counter + 3;
        for (let i = Counter; i < maxToShow && i < otherItems.length; i++) {
            otherItems[i].classList.remove('hidden');
        }
        Counter += 3;

        // Hide the "Show More" button if there are no more hidden items
        if (Counter >= otherItems.length) {
            showMoreOthersButton.style.display = 'none';
        }
    });
});




    </script>
    <script>
    // Function to handle adding items to the cart
    document.querySelectorAll('.add-to-cart').forEach(button => {
        button.addEventListener('click', function() {
            const name = this.getAttribute('data-name');
            const price = parseFloat(this.getAttribute('data-price'));
            addToCart(name, price);
            updateCartCount();
        });
    });

    // Function to add items to the cart
    function addToCart(name, price) {
        // Initialize or retrieve cart from localStorage
        let cart = localStorage.getItem('cart');
        cart = cart ? JSON.parse(cart) : [];

        // Add item to cart
        cart.push({ name, price });
        localStorage.setItem('cart', JSON.stringify(cart));
        alert(`"${name}" has been added to your cart!`);
    }


    function updateCartCount() {

        let cart = localStorage.getItem('cart');
        cart = cart ? JSON.parse(cart) : [];


        const cartCount = cart.length;
        document.getElementById('cart-count').innerText = `(${cartCount})`; // Add parentheses
    }


    updateCartCount();
</script>

</body>
</html>
