<?php
require 'configer.php';
$sql="SELECT id,fullname,email,contactnumber,errortype,description FROM report_to_technician";

$result=$con->query($sql);
if($result->num_rows>0)
{
    echo"<table border='1'>";
    while($row=$result->fetch_assoc())
    {
        echo"<tr>";
        echo "<td>".$row["id"]."</td>"."<td>".$row["fullname"]."</td>"."<td>".$row["email"]."</td>"."<td>".$row["contactnumber"]."</td>"."<td>".$row["errortype"]."</td>"."<td>".$row["description"]."</td>";
        echo"</tr>";
    }
    echo"</table>";
}
else{
    echo"No Result";
}



?> 