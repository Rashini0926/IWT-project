
<?php

  require 'configer.php' ;
  
 
?>

<link rel="stylesheet" href="styles/nethmi.css">




<form action="SubmitUpdateReservation.php" method="POST">
	
<div class="container">
	<!--User ID:
	<input type ="text" name="User_Id" id="User_Id" </br>-->
	
	<div class="form-group">   <label for="full-name">User ID:</label>
	<input type ="text" name="User_Id" id="User_Id"> </br>
        </div>

	<!--Hall_no :
	<input type ="text" name="Hall_no" value"<?php echo "&Hno"?>" </br>-->
      
	<div class="form-group">
            <label for="HallNo">Hall No</label>
			<input type ="text" name="Hall_no" value"<?php echo "&Hno"?>" </br>
        </div>


	<!--Date :
	<input type="text" name="Date" value"<?php echo "&dat"?>"  <br><br>-->

	<div class="form-group">
            <label for="date">Date</label>
            <input type="text" name="Date" value"<?php echo "&dat"?>"  <br>
	
	<!--No_adults:
	<input type="text" name="No_adults" value"<?php echo "&No_a"?>"  <br> <br>-->
	
	<div class="counter-group form-group">
            <label for="adults">No of Adults</label>
            <input type="text" name="No_adults" value"<?php echo "&No_a"?>"  <br>
        </div>


	<!--No_child :
	<input type="test" name="No_child"  value"<?php echo "&No_c"?>"  <br><br>-->
	
    <div class="counter-group form-group">
            <label for="children">No of Children</label>
            <input type="test" name="No_child"  value"<?php echo "&No_c"?>"  <br>
        </div>

	 Price :
	<input type="text" name="Price" value"<?php echo "&price"?>"  <br> <br>
	
	
	<input type = "submit" value = "submit" id= "submit">

	<script>
    document.querySelector('input[type="submit"]').addEventListener('click', function() {
        alert("Reservation Submitted");
    });
</script>
</div>
    <?php

    include 'footer.php';
    ?>


