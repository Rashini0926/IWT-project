<!DOCTYPE html>
<head>
    
<?php
   include_once 'configer.php';
?>
    <title>The Crown Inn Hotel</title>
    <link rel="stylesheet" href="styles/package.css">
    <link rel="stylesheet" href="styles/footerStyle.css">
    <link rel="stylesheet" href="styles/headerStyle.css">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>

</head>
<body>
<?php
   include_once 'header2.php';
?>


    <div class="packages">
        <div class="package-details">
       
            <h2>Select Your Package</h2>
            <h3>Description of Package 1</h3>
            <img src="images/classic.jpeg" alt="Classic Wedding Package" class="package-image">
            <p>
                <strong>Classic Wedding Package</strong><br>
                <strong>Guest Capacity:</strong> Up to 100 guests<br>
                <strong>Services:</strong>
            </p>
            <ul>
                <li>Standard venue decoration (basic floral arrangements, table centerpieces)</li>
                <li>Standard lighting and sound system</li>
                <li>3-course meal with a selection of 2 entrees</li>
                <li>Wedding cake (2-tier)</li>
                <li>Complimentary overnight stay for the couple</li>
            </ul>
            <p><strong>Additional Features:</strong></p>
            <ul>
                <li>Basic photography service (4 hours)</li>
                <li>1-hour cocktail reception (with soft drinks and selected appetizers)</li>
            </ul>
            <button class="select-button" onclick="selectPackage('Classic Wedding Package')">Select Package</button>

            <h3>Description of Package 2</h3>
            <img src="images/deulxe.jpeg" alt="Deluxe Wedding Package" class="package-image">
            <p>
                <strong>Deluxe Wedding Package</strong><br>
                <strong>Guest Capacity:</strong> Up to 200 guests<br>
                <strong>Services:</strong>
            </p>
            <ul>
                <li>Premium venue decoration (upgraded floral arrangements, thematic decor)</li>
                <li>Enhanced lighting and sound system with a DJ</li>
                <li>4-course meal with a selection of 3 entrees</li>
                <li>Wedding cake (3-tier)</li>
                <li>Complimentary overnight stay in the honeymoon suite for the couple</li>
            </ul>
            <p><strong>Additional Features:</strong></p>
            <ul>
                <li>Professional photography and videography (6 hours)</li>
                <li>1-hour cocktail reception with premium drinks and appetizers</li>
                <li>Wedding planning consultation with hotel coordinator</li>
            </ul>
            <button class="select-button" onclick="selectPackage('Deluxe Wedding Package')">Select Package</button>

            <h3>Description of Package 3</h3>
            <img src="images/exclusive.jpg" alt="Luxury Wedding Package" class="package-image">
            <p>
                <strong>Luxury Wedding Package</strong><br>
                <strong>Guest Capacity:</strong> Up to 300 guests<br>
                <strong>Services:</strong>
            </p>
            <ul>
                <li>Custom venue decoration (luxury floral designs, custom seating arrangement)</li>
                <li>Full lighting and sound system with live music options</li>
                <li>5-course gourmet meal with premium entree options</li>
                <li>Wedding cake (4-tier, customizable design)</li>
                <li>2-night stay in the honeymoon suite for the couple with special amenities</li>
            </ul>
            <p><strong>Additional Features:</strong></p>
            <ul>
                <li>Full-day professional photography and videography (8 hours)</li>
                <li>2-hour cocktail reception with signature cocktails and gourmet appetizers</li>
                <li>Wedding planning consultation and day-of coordinator</li>
                <li>Complimentary spa treatment for the couple</li>
            </ul>
            <button class="select-button" onclick="selectPackage('Luxury Wedding Package')">Select Package</button>

            <h3>Description of Package 4</h3>
            <img src="images/luxury.jpeg" alt="Exclusive Destination Wedding Package" class="package-image">
            <p>
                <strong>Exclusive Destination Wedding Package</strong><br>
                <strong>Guest Capacity:</strong> Up to 500 guests<br>
                <strong>Services:</strong>
            </p>
            <ul>
                <li>Fully customized venue decoration (personalized themes, lighting, floral setup)</li>
                <li>Full entertainment package (live band, DJ, dancers)</li>
                <li>7-course gourmet meal with an international menu</li>
                <li>Wedding cake (5-tier, custom design with multiple flavors)</li>
                <li>3-night stay in the honeymoon suite for the couple, including breakfast and spa services</li>
            </ul>
            <p><strong>Additional Features:</strong></p>
            <ul>
                <li>Full-day professional photography and videography with drone footage</li>
                <li>3-hour cocktail reception with premium drinks and gourmet hors d'oeuvres</li>
                <li>Wedding planning services with a dedicated team for the entire event</li>
                <li>VIP lounge for close family and friends</li>
            </ul>
            <button class="select-button" onclick="selectPackage('Exclusive Destination Wedding Package')">Select Package</button>
        </div>

        <button class="clbtn"><a href="reservation.php"> <i class='bx bx-arrow-back' ></i>Go back </a></button>
    </div>
    <?php
   include_once 'footer2.php';
?>
     
    <script>
        function selectPackage(packageName) {
            console.log("You have selected: " + packageName);
            alert("You have selected the " + packageName);
        }
    </script>
</body>
</html>
