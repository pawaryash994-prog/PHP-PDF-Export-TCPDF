
<!DOCTYPE html>
<html>
<head>
    <title>Add Employee</title>
</head>
<body>

    <form action="" method="post">

        <h2>Add Employee</h2>

        Name:
        <input type="text" name="name" required>
        <br><br>

        Job Title:
        <input type="text" name="job" required>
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

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $name = $_POST["name"];
    $job = $_POST["job"];
    $salary = $_POST["salary"];

    // Prepare SQL query
    $sql = $conn->prepare(
        "INSERT INTO employees (employee_name, job_title, salary)
         VALUES (?, ?, ?)"
    );

    // Bind parameters
    $sql->bind_param("ssd", $name, $job, $salary);

    // Execute query
    if ($sql->execute()) {
        echo "Data inserted successfully!";
    } else {
        echo "Error inserting data: ";
    }

    // $sql->close();
}

?>