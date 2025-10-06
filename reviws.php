<?php

include 'header2.php';
?>

<!DOCTYPE html>
<html>
<head>
    <title>Crown Inn</title>
    <link rel="stylesheet" href="styles/styles.css">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    
<?php
     include_once 'configer.php' ;
?>
</head>

<body class="body">
   <!-- <ul class ="menu">
        <li class = "menu"> <td><a href="aboutUspage.php">Home</a> </li>
        <li class ="menu"> <td><a href="reviws.php">Reviws</a> </li>
    </ul>-->
    <br>
    
    <img name="slide" width="1600px" height="500px">
    <script>
        var i = 0;
        var images = [];
        var time = 6000;

        images[0] = "img/mainPH.png";
        images[1] = "img/pool.jpg";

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

    <!--input type="text" class ="text" placeholder="Write a Review" required>
    <input type="submit" value="submit" class="sdbtn" -->

     <button class="addsub1"> <a href="AddReveiws.php">Add Review </a> </button>
    
    <?php
	   
		$sql ="select*from reviews";
		//$result = mysqli_query($conn,$sql);
       // $resultCheck = mysqli_num_rows(result: $result);
    

		
		//if($resultCheck> 0){
			//while($row= mysqli_fetch_assoc($result))
            //$sql ="select*from weddinghall";
		$result = $conn->query($sql);
		
		if($result -> num_rows>0){
			while($row=$result->fetch_assoc()){
                echo "<div class='box'>
                <br><tr>
				<td><h2>".$row["user_name"]."</h2>
                <hr>
				<td><h5 class=box1>".$row["user_review"]."</h5>
                </div> <br>";

                echo"<td><a href='editReveiw.php?
                 &RID =$row[review_id]
			     &name=$row[user_name]
	             &rew = $row[user_review]'><button class='act1'>edit</button><a/></td>";
                 
                 echo "<td> <a href = 'dr.php? 
                 RID=$row[review_id]' ><button class='dec1'>delete </button></a> </td> </tr>"; 
            }    
          
  }
        
            
        
   else{
    echo "no results";
}


?>


            
            
          
    
  <script src="script.js"></script>
</body>


    


</html>
<?php

include 'footer2.php';
?>