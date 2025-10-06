<?
 include "header2.php";
 ?>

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
<body>
    <header class="main-row">
        <div class="row1">
            <div class ="row11">
                <img src="images/Logo.png"> 
                <span> CROWN INN HOTEL</span>   
            </div>
            <div class="row12">
                <button class="signup"><a href="signForm.php">Sign Up</a> </button>
                <button class="login"><a href="login.php">Sign In</a></button>
                <a href="#"></a><i class='bx bxs-user-circle'></i></a>
            </div>
        </div>
        <div class="row2">
            <ol>
                <li><a href="aboutUspage.php">Home</a> </li>
                <li><a href="RoomDetails.php">Accommodation</a> </li>
                <li><a href="page1.php">Support</a> </li>
                <li><a href="weddinghall.php">Wedding</a> </li>
                <li><a href="reviws.php">Reviews</a> </li>
                <li><a href="termsCondition.php">Terms & Condition</a> </li>
                
                <div class="row21">
                    <input type ="search" class="search" placeholder="search more....">
                </div>
                <i class='bx bx-search'></i>
            </ol>
        </div>    
    </header>
    
        
<body class="body">
    
<br>
<br>


<img name="slide" width="1500px" height="600px">
<script>
    var i = 0;
    var images = [];
    var time = 6000;

    images[0] = "img/wedding1.jpg";
    images[1] = "img/wedding2.jpg";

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
<h2 class="wed2">Celebrate life's special moments with elegance and style</h2>


<center><h3>Celebrate life's special moments with elegance and style
    The city's sought-after location for weddings, <br>Shangri-La Colombo offers unique and luxuriously styled venues with a dedicated team who will help make your special day a memorable one.
    
    Let us make your dream wedding come to life. Browse through our curation of bespoke experiences, packages, and venues </h3></center><br>

    <h3 style="text-decoration: underline; margin-left: 40px;">Wedding Planning</h3>
    <div class="row234">
        <p style="margin-right: 180px; font-size: 18px;">
        The tearful smiles of the walk down the aisle. The first kiss as a couple. The celebrations that follow.<br> Your wedding is a chance to craft moments<br> that will last you a lifetime. At Crown Inn, we want those moments to be truly memorable.<br><br><br> <a href="packge.php" class="clbtn1">See the packges</a>
        </p>
        <img src="img/wedding4.jpg" style="height: 300px; width: 400px; border-radius: 20px;" >

    </div>
     <br>
     <hr>
     <br>

     <h3 style="text-decoration: underline; margin-left: 40px;">Weddings By Crown Inn</h3>


    <div class="row234">
        <p style="margin-right: 300px; font-size: 18px;">Begin your Shangri-La wedding journey here. Check out our<br> well-curated collection of venues, bespoke wedding offers, and tasteful inspirations<br> made especially to help you turn your wedding <br>vision into a beautiful reality.

         Find Your Wedding Destination  <br> <br>  <a href="reservation.php" class="clbtn1"> Book Now</a></p> 
        <img src="img/wedding5.jpg" style="height: 300px; width: 400px; border-radius: 20px;" >

            
    </div>
    



    <footer class="footer">
        <div class="row3">
           <div class="logo-section">
               <a href="#"><img src="images/logo.png"class="logo"></a>
               <h3>CROWN INN HOTEL</h3>
               <p>The Crown Inn</p>
               <p>48,Galle road,</p>
               <p>Colombo 01,Sri Lanka</p>
           </div>
           <div class="list-section">
               <ul>
                   <li><a href="aboutUspage.php">Home</a></li>
                   <li><a href="RoomDetails.php">Accommodation</a></li>
                   <li><a href="page1.php">Support</a></li>
                   <li><a href="weddinghall.php">Wedding</a></li>
                   <li><a href="reviws.php">Reviews</a> </li>
               </ul>
           </div>
           <div class="list-section">
               <ul>
                   <li><a href="single.php">Single Rooom</a></li>
                   <li><a href="deluxe.php">Deluxe Room</a></li>
                   <li><a href="family.php">Family Room</a></li>
                   <li><a href="termsCondition.php">Terms & Conditions</a></li>
               </ul>
           </div>
           <div class="contact-section">
               <h3>Contact us</h3>
               <p><span>&#9742;</span>011-2407043</p>
               <p><span>&#9993;</span>CrownInn@gmail.com</p>
           </div>
           <div class="rating-section">
               <h3>Rating</h3>
               <div class="stars">
                   <span>&#9733;</span> <!-- Filled star -->
                   <span>&#9733;</span> 
                   <span>&#9733;</span>
                   <span>&#9734;</span><!-- Empty stars -->
                   <span>&#9734;</span>
               </div>
               <h3>Follow us</h3>
               <div class="social-media-section">
                   <a href="https:/www.facebook.com"><i class="fab fa-facebook"></i></a>
                   <a href="https:/www.instagram.com"><i class="fab fa-instagram"></i></a>
                   <a href="https:/www.twitter.com"><i class="fab fa-twitter"></i></a>
                   <a href="https:/www.youtube.com"><i class="fab fa-youtube"></i></a>
                   <a href="https:/www.linkedin.com"><i class="fab fa-linkedin-in"></i></a>
               </div>
           </div>
        </div>
        <div class="row4">
           <p>Copyright @2024 The Crown Inn Hotel All rigth reserved</p>
        </div>
       </footer>
    
    </body>
    </html>

    <?
     include "footer2.php"
     ?>