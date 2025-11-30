<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
require_once('TCPDF/tcpdf.php');

$pdf = new TCPDF('l', PDF_UNIT, 'A4', true, 'UTF-8', false);

$pdf->SetCreator(PDF_CREATOR);
$pdf->SetAuthor('JOHN MICHAEL TOPACIO');
$pdf->SetTitle('Sample Generated Report');

$pdf->SetHeaderData('', '', PDF_HEADER_TITLE, PDF_HEADER_STRING);
$pdf->setHeaderFont(Array(PDF_FONT_NAME_MAIN, '', PDF_FONT_SIZE_MAIN));
$pdf->setFooterFont(Array(PDF_FONT_NAME_DATA, '', PDF_FONT_SIZE_DATA));

$pdf->SetDefaultMonospacedFont('helvetica');
$pdf->SetFooterMargin(PDF_MARGIN_FOOTER);
$pdf->SetMargins(PDF_MARGIN_LEFT, '10', PDF_MARGIN_RIGHT);
$pdf->setPrintHeader(false);
$pdf->setPrintFooter(false);
$pdf->SetAutoPageBreak(TRUE, 10);
$pdf->SetFont('helvetica', 'BI', 9);
$pdf->AddPage();

$pdf->Image('Images/logo2.jpg', 270, 2, 25); 


$html = '
<style>
h1 {
    font-family:verdana;
    text-transform:uppercase;
    font-size:30px;
}
    th{
    text-align: center;
    background-color:black;
    color:white;
    }
        td{
        height:30px;
    text-align: center;
    }

</style>

<h1 style="text-align: center;">Users Report</h1>
<hr>
<table border="1" cellpadding="5" cellspacing="0">
    <thead>
        <tr>
            <th>ID</th>
            <th>Username</th>
            <th>Full Name</th>
            <th>Email</th>
            <th>Address</th>
            <th>Contact Number</th>
        </tr>
    </thead>
    <tbody>';

$dbConnection = mysqli_connect("localhost:3306", "root", "", "finalProject");

if (!$dbConnection) {
    die("Connection failed: " . mysqli_connect_error());
}

$result = mysqli_query($dbConnection, "SELECT id, name, CONCAT(first_name, ' ', middle_name, ' ', last_name) AS full_name, email, address, address2, contact_number FROM users");
while ($row = mysqli_fetch_array($result)) {
    $html .= '
        <tr>
            <td>' . $row['id'] . '</td>
            <td>' . $row['name'] . '</td>
            <td>' . $row['full_name'] . '</td>
            <td>' . $row['email'] . '</td>
            <td>' . $row['address'] . '</td>
            <td>' . $row['contact_number'] . '</td>
        </tr>';
}

$html .= '
    </tbody>
</table>';

$pdf->writeHTML($html);

$pdf->Output('usersreport.pdf', 'I');
?>
