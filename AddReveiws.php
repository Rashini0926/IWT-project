<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Crown Inn</title>
    <link rel="stylesheet" href="styles/styles.css">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
</head>
<body class="body">
	

<center>
<form action="submitReviws.php" method="post">
	
		<div class="box">
			<h4> Add  Review </h4>
	
			
			
			<form action="reviws.php">
				<div class="rating">
					<input type="number" name="rating" hidden>
					<i class='bx bx-star star'></i>
					<i class='bx bx-star star'></i>
					<i class='bx bx-star star'></i>
					<i class='bx bx-star star'></i>
					<i class='bx bx-star star'></i>                                                                                                                                                                                                               
	
				</div>
				<input type="text" name = field1 placeholder="enter your name"> <br> <br>
				<textarea cols="30" rows="4" name="field2" placeholder="write a Review"></textarea>
				<div class="main-btn">
					<button type="submit" value="submit" class="subtn">Submit</button>
					<button class="clbtn">Cancel</button>
	
					
				</div>
			</form>
			
		</div>

		
	</div>
</form>

</center>
<script src="js/script.js"></script>

</body>
</html>

<?php

include 'footer.php';
?>

