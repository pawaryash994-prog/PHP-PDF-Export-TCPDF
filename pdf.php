<?php

include 'db.php';
require('vendor/autoload.php');

$result =$conn->query("SELECT * FROM employees");

$pdf = new TCPDF;
$pdf ->AddPage();
$pdf ->setFont('times','I','15');

$html ='<table border="3" cellpadding="10px">

<tr>
    <td>Name</td>
    <td>Job Title</td>
    <td>Salary</td>

</tr>';


while($row = $result->fetch_assoc()){

    $html .='<tr>

    <td> '.$row["employee_name"].' </td>
    <td> '.$row["job_title"].' </td>
    <td> '.$row["salary"].' </td>
    </tr>';
}

$html .='</table>';

$pdf->writeHTML($html,true,false,true,false,'');

$pdf->Output('emp.pdf','D');


?>