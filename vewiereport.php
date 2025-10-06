<?php
include_once 'configer.php' ;
?>
<?php
	    
		$sql ="select* from report_to_technician;";
		$result = $conn->query($sql);
        $resultCheck = mysqli_num_rows($result);
		
		if($result -> num_rows>0){
			while($row= mysqli_fetch_assoc($result)){
				echo $row["id"].["Full_Name"].["Email"].["Contact_Number"].["Error_Type"].["Description"];
				
				
			}
		}else
		        {echo "Empty rows"; 

			}
				
			
	?>