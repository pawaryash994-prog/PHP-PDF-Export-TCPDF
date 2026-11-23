<?php

include 'db.php';

$result = $conn -> query("SELECT * FROM employees");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    
<table border="5" cellpadding="10px" style="background: linear-gradient(red ,yellow , orange);">

<tr>
    <td>Name</td>
    <td>Job Title</td>
    <td>Salary</td>
</tr>

<?php 
while($row = $result -> fetch_assoc()){ ?>
<tr>
    <td><?php echo $row["employee_name"]?></td>
    <td><?php echo $row["job_title"]?></td>
   <td><?php echo $row["salary"]?></td>
   
</tr>
<?php }?>


</table>

</body>
</html>