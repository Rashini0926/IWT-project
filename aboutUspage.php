<!DOCTYPE html>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
<!DOCTYPE html>

<head>
   
    <title>Crown Inn</title>
    <link rel="stylesheet" href="styles/styles.css">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <link rel="stylesheet" href="styles/headerStyle.css"> 
    <link rel="stylesheet" href="styles/footerStyle.css">   
</head>
<?php
  include "header2.php";
?>
<body style="background: linear-gradient(to right,#e2e2e2,#c9d6ff);">




    
        
    
        
    <div class="" style="margin-top:1%;"><img name="slide" width="100%" height="500px" ></div>
    <script>
        var i = 0;
        var images = [];
        var time = 6000;

        images[0] = "img/table.jpg";
        images[1] = "img/pool.jpg";
        images[2] = "img/chair.jpg";
        images[3] = "images/background.jpeg";



        function changeImg(){
            document.slide.src = images[i];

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


    <br>

    <br>
    <hr>

    <h1 class="abt"> About Us </h1>
    
    <div class="row5">
    <p class="about">A personal tropical sanctuary that is perfect for escaping the city, Shangri-La Colombo overlooks<br> the Indian Ocean in the heart of the business district with direct access to the most extensive international shopping mall<br> in Sri Lanka, Shangri-La’s own One Galle Face Mall. The hotel offers the finest accommodation in Colombo, an exciting <br>new dining and social scene and the largest and extensive hotel conference and event facilities.</p>
    <span><img src="img/sunset-pool.jpg"style="height: 150%; width: 35%; position: relative; left:950px"></span> 

    </div>

    <br>
    <hr>

    <h2 class="events">Recommended Room Types </h2>
    <p style="text-align: center;">Offering striking views of the Indian Ocean, Beira Lake and the city beyond<br>, our 500 guest rooms and suites, and 41 serviced apartmentsare<br> tastefully furnished to complement the urban-oceanside<br> location and are among the largest in Colombo.</p>
   

    
    <br>
     
           
        <center>
            <p id="para1"> Single Room</p>
            <button  class="slide12" onclick="loadData('btn1')"><i class='bx bxs-chevron-left' ></i></button>
            <button class="slide11" onclick="loadData('btn2')" onclick="loadData('btn3')"><i class='bx bxs-chevron-right'></i></button>
           
         </center>  
            <img  id="img1" src="img/single.jpg" style=" height: 45%;width: 50%; position: relative; left: 25%;">
           <center><p id ="link1"><a href="GKRoomDetails.php" style="text-decoration: none;">Learn More</a></p></center> 


<div class="row123">     
     <div class="box3">     
          <h2 class="wed">Wedding Evnts</h2>
             <p class="wed1">The city's sought-after location for weddings, Shangri-La Colombo offers unique and luxuriously styled venues with a dedicated team who will help make your special day a memorable one. Let us make <a href="weddinghall.php">learn more</a></p>
             <img src="img/down.jpg" style="height: 200px; width: 400px; margin-left: 35px;" >
            </div>    

    <div class="box2">
           <h2 class="wed">Meetings & Events</h2>
            <p class="wed1">Shangri-La Colombo has the most extensive and versatile events space in Sri Lanka. Offers a range of flexible venues including the signature Shangri-La Ballroom, the largest pillar-less ballroom in the<a href="meetingAndreviews.html">learn more</a></p>
             <img src="img/meetinghall.jpg" style="height: 200px; width: 370px; margin-left: 50px;" >
        </div>
</div>


  <script src="js/script.js"></script>
  

</body>
<?php
 include "footer2.php"

 ?>
</html>

