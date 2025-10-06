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
        <h2> Deluxe room </h2>
        <p>The Deluxe Rooms are perched on the fifth to seventh floors and combine the beauty and elegance of the charming city with meticulous design touches and sprawling spaces. Facing the Colombo cityscape, these Deluxe Rooms at The Crown Inn, one of the most luxurious hotels in Colombo, celebrate remarkable views and iconic landmarks from your king-sized bed thanks to perfectly placed floor-to-ceiling windows. The rooms are bathed in natural light and neutral palettes of soothing shades, providing a haven of tranquility, be it a business or leisure trip to Colombo.</p><br>
        <h3>Comfortable, restful spaces with majestic views of Colombo</h3>
    </div>
    <div class="view-details">
        <img width="600" name="slide1">
        <!---images change ----->
        <script>
            var i = 0;
            var images = [];
            var time = 3000;

            images[0] = "images/deluxe.jpg";
            images[1] = "images/0003.jpg";

            function changeImg(){
                document.slide1.src = images[i];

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
            <h4>Remarkable views</h4>
            <p>Incomparable views of the Colombo cityscape from the room of The Crown Inn hotel.</p>
            </div>
            <div>
            <h4>Natural light</h4>
            <p>Large rooms with floor-to-ceiling windows are bathed in natural light and neutral colours that sooth your soul.</p>
            </div>
            <div>
            <h4>Ideal for Business travelers</h4>
            <p>Spacious rooms feature your own work desk and chair with fast Wi-Fi, ideal for any business traveler.</p>
            </div>
        </div>
    </div>
    <hr>
    <?php include "footer2.php";?>
</body>
</html>