
<?php
		require "configer.php"
		?> 

<!DOCTYPE html>
<html>
<head>

    <title>Crown Inn</title>
    <link rel="stylesheet" href="styles/styles.css">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
   <?php
    
    ?>
</head>

<body class="body">
   
			
   
    <ul class ="menu">
        <li class = "menu"> <td><a href="about us page.html">Home</a> </li>
        <li class ="menu"> <td><a href="reviws.php">Reviws</a> </li>
    </ul>
    <br>
    <!--input type="text" class ="text" placeholder="Write a Review" required>
    <input type="submit" value="submit" class="sdbtn"--> 

     
    
   
	<form action="submitEditReview.php" method="POST">
	
  User_Id:
  <input type="text" name="review_id" value"<?php echo "&review_id"?>" <br>

	user_name :
	<input type="text" name="user_name" value"<?php echo "&name"?>" <br>

  user_review:
  <input type="text" name="user_review" value"<?php echo "&rew"?>" <br><br>
  
    <div class="main-btn">
					<input type="submit" value="submit" class="subtn">
					<button class="clbtn">Cancel</button>
	
					
	</div>
</form>

	
    
  <script src="script.js"></script>
</body>

<?php

include 'footer.php';
?>

    


</html>
