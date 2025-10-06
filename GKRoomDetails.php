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
    <?php
        include "header2.php";
    ?>
    
    <img name="slide" width="1519" height="500">
    <script>
        //change images
        var k = 0;
        var images = [];
        var time = 3000;

        images[0] = "images/001.jpg";
        images[1] = "images/002.jpg";

        function changeImg(){
            document.slide.src = images[k];

            if(k<images.length - 1){
                k++;
            }
            else{
                k = 0;
            }
            setTimeout("changeImg()" , time);
            }
        window.onload = changeImg;
    </script>
    <main>
        <div class="accommodation">
            <h2 >ACCOMMODATION</h2>
            <p class="para">The Crown Inn Hotel offers comfortable and well-appointed accommodations, featuring modern amenities for a relaxing stay. Guests can choose from a variety of room types, including standard rooms and suites, all designed with elegant furnishings and equipped with free Wi-Fi, air conditioning, and flat-screen TVs. Ideal for both business and leisure travelers, the hotel ensures a pleasant experience with exceptional service and convenient access to local attractions.</p>
            <hr>
            <h3>rooms</h3>
            <p class="para">Let your cares slip away and enjoy a blissful night of sleep.</p>
        </div>
    </main>   
    <section class="type">
        <!----------------room types---------------->
        <div class="room">
            <div class="picture">
                <img src="images/single.jpg">
            </div>
            <div class="details">
                <h3>Single Room</h3>
                <div class="container">
                    <section class="features">
                        <lable class="container-lable">Features</lable>
                        <ul>
                            <li>2 Rooms</li>
                            <li>1 Bathroom</li>
                            <li>1 Balcony</li>
                        </ul>
                    </section>
                    <section class="facilities">
                        <lable class="container-lable">Facilities</lable>
                        <ul>
                            <li>Wifi</li>
                            <li>Television</li>
                            <li>AC</li>
                            <li>Room heater</li>
                        </ul>
                    </section>
                    <section class="guests">
                        <lable class="container-lable">Guests</lable>
                        <ul>
                            <li>1 person</li>
                        </ul>
                    </section>
                </div>
            </div>
            <div class="price">
                <p>RS.10,000/= per night</p>
                <div class="stars">
                    <span>&#9733;</span> <!-- Filled star -->
                    <span>&#9733;</span> 
                    <span>&#9733;</span>
                    <span>&#9734;</span><!-- Empty stars -->
                    <span>&#9734;</span>
                </div>
                <div class="view-more"><a href="single.php" target="_blank">view more</a></div>
            </div>
        </div><br>
        <div class="room">
            <div class="picture">
                <img src="images/deluxe.jpg">
            </div>
            <div class="details">
                <h3>Deluxe Room</h3>
                <div class="container">
                    <section class="features">
                        <lable class="container-lable">Features</lable>
                        <ul>
                            <li>2 Rooms</li>
                            <li>1 Bathroom</li>
                            <li>1 Balcony</li>
                        </ul>
                    </section>
                    <section class="facilities">
                        <lable class="container-lable">Facilities</lable>
                        <ul>
                            <li>Wifi</li>
                            <li>Television</li>
                            <li>AC</li>
                            <li>Room heater</li>
                        </ul>
                    </section>
                    <section class="guests">
                        <lable class="container-lable">Guests</lable>
                        <ul>
                            <li>2 person</li>
                        </ul>
                    </section>
                </div>
            </div>
            <div class="price">
                <p>RS.15,000/= per night</p>
                <div class="stars">
                    <span>&#9733;</span> <!-- Filled star -->
                    <span>&#9733;</span> 
                    <span>&#9733;</span>
                    <span>&#9733;</span>
                    <span>&#9734;</span><!-- Empty stars -->
                </div>
                <div class="view-more"><a href="deluxe.php" target="_blank">view more</a></div>
            </div>
        </div><br>
        <div class="room">
            <div class="picture">
                <img src="images/0004.jpg">
            </div>
            <div class="details">
                <h3>Family Room</h3>
                <div class="container">
                    <section class="features">
                        <lable class="container-lable">Features</lable>
                        <ul>
                            <li>2 Rooms</li>
                            <li>1 Bathroom</li>
                            <li>1 Balcony</li>
                            <li>3 Sofa</li>
                        </ul>
                    </section>
                    <section class="facilities">
                        <lable class="container-lable">Facilities</lable>
                        <ul>
                            <li>Wifi</li>
                            <li>Television</li>
                            <li>AC</li>
                            <li>Room heater</li>
                        </ul>
                    </section>
                    <section class="guests">
                        <lable class="container-lable">Guests</lable>
                        <ul>
                            <li>2 Adult</li>
                            <li>3 Children</li>
                        </ul>
                    </section>
                </div>
            </div>
            <div class="price">
                <p>RS.20,000/= per night</p>
                <div class="stars">
                    <span>&#9733;</span> <!-- Filled star -->
                    <span>&#9733;</span>
                    <span>&#9733;</span>
                    <span>&#9734;</span>
                    <span>&#9734;</span> <!-- Empty stars -->
                </div>
                <div class="view-more"><a href="family.php" target="_blank" >view more</a></div>
            </div>
        </div>
    </section>
    
    <h3 class="topic">packages</h3>
    <section class="packages">
        <div class="col">
            <div class="row-1">
                <img src="images/bed.avif">
            </div>
            <div class="row-2">
                <h3>room only</h3>
                <p>A "Room Only" booking includes just the accommodation with no meals provided. Guests receive a private room with basic amenities such as a bed, bathroom, Wi-Fi, and possibly other essentials like air conditioning and a television. Any additional services, such as breakfast, meals, or access to specific hotel facilities (gym, pool), are available at an extra charge, giving guests the flexibility to handle their own meals.</p>
            </div>
        </div>
        <div class="col">
            <div class="row-1">
                <img src="images/breakfast.jpg">
            </div>
            <div class="row-2">
                <h3>bed and breakfast</h3>
                <p>A "Bed & Breakfast" booking includes both the accommodation and breakfast. Guests enjoy a private room with similar basic amenities, but with the added convenience of a daily breakfast, typically served in the hotel's dining area. The breakfast may vary from a continental buffet to a more elaborate meal, depending on the hotel's offerings. This option provides the convenience of having at least one meal included, while guests manage their other meals on their own.</p>
            </div>
        </div>
    </section>

    <div class="btn">
    <button class="button" value="GKReservationDetails.php" onclick="goToLink(this)">book now</button><br><br>
    <button class="button"><a href="GKrooms.php" style="text-decoration: none;color: blanchedalmond;">view reservation</a></button>
    </div>
    
    <br>
    <hr>
    <?php
        include "footer2.php";
    ?>

</body>
</html>