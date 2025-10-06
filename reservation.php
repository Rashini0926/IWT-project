<?php
  include_once 'configer.php';
 ?>

 <!DOCTYPE html>
 <html lang="en">
 <head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Document</title>
	<link rel="stylesheet" href="styles/nethmi.css">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <link rel="stylesheet" href="styles/styles.css">

 </head>
 <body>
	



<h2> Add Item </h2>
	
	
	
	<form action="SubmitAdmin.php" method="POST">
	<div class="container">
    <h2>WELCOME TO CROWN INN!</h2>

        <div class="form-group">   <label for="full-name">Full Name</label>
            <input type="text" id="full-name" placeholder="Enter your name">
        </div>
	
		<div class="form-group">
            <label for="email">Email</label>
            <input type="email" id="email" placeholder="mail@example.com">
        </div>

		<div class="form-group">
            <label for="contact">Contact Number</label>
            <input type="tel" id="contact" placeholder="Enter your contact number">
        </div>
	
		<div class="form-group">
            <label for="HallNo" >Hall No</label>
            <input type ="text"name = "field1">
        </div>

		<div class="time-group form-group">
            <label for="time">Date</label>
            <input type="date" id="time" name="field2" >
        </div>
	
		<div class="counter-group form-group">
            <label for="adults">No of Adults</label>
            <input type="number" id="adults" name="field3" value="1">
        </div>
	
		<div class="counter-group form-group">
            <label for="children">Children</label>
            <input type="number" id="children" name="field4" value="0">
        </div>
	
		<div class="payment-method form-group">
            <label>Payment Method:</label>
            <label><input type="radio" name="payment" value="option1"> Cash</label>
            <label><input type="radio" name="payment" value="option2"> Bank Transfer</label>
            <label><input type="radio" name="payment" value="option1"> Card Payment</label>
        </div>
        <div class="form-group">
        Package Number:
	<input type="text" name="field5"> <br> <br>
	</div>
    
    
	
	<div class="more-options">
            <a href="packge.php">View by packages <i class='bx bx-arrow-back bx-rotate-180' ></i> </a>
        </div>
	<br>
	
	<input type = "submit" value = "submit" class="subtn">
	
<script>
    document.querySelector('input[type="submit"]').addEventListener('click', function() {
        alert("Reservation Submitted");
    });
</script>

  </form>


  </body>
  </html>