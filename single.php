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
        <h2> single room </h2>
        <p>A single room is a compact, private living space designed for one person. It typically includes essential furnishings such as a single bed, a small desk or table, a chair, and storage options like a wardrobe or dresser. The room may have a window for natural light and is often used in settings such as dormitories, hotels, or apartments. The layout prioritizes functionality and simplicity, providing a comfortable, quiet space for rest and personal activities. Some single rooms may include a private bathroom, while others may have shared facilities.</p><br>
        <h3>Comfortable, restful spaces with majestic views of Colombo</h3>
    </div>
    <div class="view-details">
    <img width="600" name="slide2">
        <script>
            var i = 0;
            var images = [];
            var time = 3000;

            images[0] = "images/0005.jpg";
            images[1] = "images/single.jpg";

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
            <h4>Remarkable views</h4>
            <p>Incomparable views of the Ocean and the Colombo Harbour from the room of The Crown Inn hotel.</p>
            </div>
            <div>
            <h4>Privacy and Personal Space</h4>
            <p>A single room offers complete privacy, giving you a quiet space to relax, focus on your work, or enjoy your hobbies without any distractions.</p>
            </div>
            <div>
            <h4>Independence and Peace</h4>
            <p> Living in a single room allows for more independence, as you don't have to coordinate with a roommate. It also provides a peaceful space where you can unwind and recharge without the distractions of sharing the space with others.</p>
            </div>
        </div>
    </div>
    <?php include "footer2.php";?>
</body>
</html>