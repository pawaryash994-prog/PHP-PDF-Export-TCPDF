
<!DOCTYPE html>
<html>
<head>
    <title>Add Employee</title>
</head>
<body>

    <form action="" method="post">

        <h2>Update Employee</h2>

        id:
        <input type="text" name="id" required>
        <br><br>

        Salary:
        <input type="number" name="salary"  required>
        <br><br>

        <button type="submit">Submit</button>

    </form>

</body>
</html>

<?php

include 'db.php';

if($_SERVER["REQUEST_METHOD"]==="POST"){

    $id =$_POST["id"];
    $salary =$_POST["salary"];

    $sql = $conn -> prepare("UPDATE employees SET salary = ? WHERE id = ?");

    $sql ->bind_param("di",$salary ,$id);

    if($sql -> execute()){
         echo "Data updated successfully";
    } else {
        echo "Error updating data: ";
    }
}

?>