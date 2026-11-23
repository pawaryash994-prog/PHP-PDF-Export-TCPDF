
<!DOCTYPE html>
<html>
<head>
    <title>Add Employee</title>
</head>
<body>

    <form action="" method="post">

        <h2>Delete Employee</h2>

        id:
        <input type="text" name="id" required>
        <br><br>

        <button type="submit">Submit</button>

    </form>

</body>
</html>

<?php

include 'db.php';

if($_SERVER["REQUEST_METHOD"]==="POST"){

    $id =$_POST["id"];
    

    $sql = $conn -> prepare("DELETE FROM employees  WHERE id = ?");

    $sql ->bind_param("i",$id);

    if($sql -> execute()){
         echo "Data deleted successfully";
    } else {
        echo "Error deleting data: ";
    }
}

?>