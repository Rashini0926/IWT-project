<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title></title>
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <link href='https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css' rel='stylesheet'>
    <link rel="StyleSheet" href="styles/GKStyle.css">
    <script src="js/GKScript.js"></script>
</head>
<body>
<?php include "header2.php";?>
<div class="view">
        <h2> family room </h2>
        <p>Sprawled over an inviting space that is great for larger groups, the 3 Family Rooms at Crown Inn offer a comfortably large atmosphere to enjoy your holiday in colombo. Fitted with a separate sitting area to enjoy your meals or simply lounge with family or friends, each room has enough space to easily accommodate an extra bed or cot should you require. As a pleasure of our hospitality, all Family Rooms naturally include a host of modern amenities including an attached bathroom with a luxury bathtub and rain shower, free Wi-Fi, a mini bar, and also a satellite television with access to a DVD library on request.</p><br>
        <h3>Family rooms makes The Crown Inn hotel of choice for your stay in Colombo.</h3>
    </div>
    <div class="view-details">
        <img width="600" height="500" name="slide2">
        <script>
            var i = 0;
            var images = [];
            var time = 3000;

            images[0] = "images/0006.jpg";
            images[1] = "images/0004.jpg";

            function changeImg(){
                document.slide2.src = images[i];

                if(i<images.length - 1){
                    i++;
                }
                else{
                    i = 0;
                }
                setTimeout("changeImg()" , time);
                }
            window.onload = changeImg;
        </script>
       
        <div class="view-details-more">
            <div>            
                <h4>Fabulous views</h4>
                <p>Perched on the highest floors, the family rooms enjoy beautiful views of Colombo's coastal cityscape.</p>
            </div>
            <div>
                <h4>Lavish living</h4>
                <p>The Family Rooms come with soft beds fitted with organic cotton, feather pillows and Frette linen.</p>
            </div>
            <div>
                <h4>Five-star amenities</h4>
                <p>Spa Ceylon amenities, extravagance and sheer bliss, coupled with exceptional service to complete your stay.</p>
            </div>
        </div>
    </div>
    <hr>
    <?php include "footer2.php";?>          

</body>
</html>