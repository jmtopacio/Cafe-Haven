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
    font-family: verdana;
    text-transform: uppercase;
    font-size: 30px;
    text-align: center;
    color: black;
    margin-bottom: 10px;
}
hr {
    border: 1px solid #333333;
    margin-bottom: 20px;
}
table {
    font-family: Arial, sans-serif;
    font-size: 12px;
    border-collapse: collapse;
    width: 100%;
}
th {
    text-align: center;
    background-color: black;
    color: white;
    font-weight: bold;
    padding: 12px;
    border: 1px solid black; 
}
td {
    text-align: center;
    border: 1px solid black; 
    padding: 12px;
}
tr:nth-child(even) {
    background-color: #f2f2f2; 
}
tr:nth-child(odd) {
    background-color: white; 
}
tr:hover {
    background-color: #ddd; 
}
</style>';

$html .= '
<h1>Cup Size Report</h1>
<hr>
<table border="1" cellpadding="6" cellspacing="0">
    <thead>
        <tr>
            <th>ID</th>
            <th>Size</th>
            <th>Quantity</th>
            <th>Price</th>
            <th>Sold</th>
        </tr>
    </thead>
    <tbody>';

$dbConnection = mysqli_connect("localhost:3306", "root", "", "finalProject");

if (!$dbConnection) {
    die("Connection failed: " . mysqli_connect_error());
}

$selectcupquery = "SELECT * FROM cup_size";
$cupresult = mysqli_query($dbConnection, $selectcupquery);

if (!$cupresult) {
    die("Error in SQL query: " . mysqli_error($dbConnection));
}

while ($cup_size = mysqli_fetch_assoc($cupresult)) {
    $html .= '
        <tr>
            <td>' . $cup_size['id'] . '</td>
            <td>' . $cup_size['size'] . '</td>
            <td>' . $cup_size['qty'] . '</td>
            <td>' . $cup_size['price'] . '</td>
            <td>' . $cup_size['sold'] . '</td>
        </tr>';
}

$html .= '
    </tbody>
</table>';



$html .= '
<h1>Add Ons Report</h1>
<hr>
<table border="1" cellpadding="6" cellspacing="0">
    <thead>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Quantity</th>
            <th>Price</th>
            <th>Sold</th>
        </tr>
    </thead>
    <tbody>';

$dbConnection = mysqli_connect("localhost:3306", "root", "", "finalProject");

if (!$dbConnection) {
    die("Connection failed: " . mysqli_connect_error());
}

$selectaddquery = "SELECT * FROM add_ons";
$addresult = mysqli_query($dbConnection, $selectaddquery);

if (!$addresult) {
    die("Error in SQL query: " . mysqli_error($dbConnection));
}

while ($add_ons = mysqli_fetch_assoc($addresult)) {
    $html .= '
        <tr>
            <td>' . $add_ons['id'] . '</td>
            <td>' . $add_ons['des'] . '</td>
            <td>' . $add_ons['qty'] . '</td>
            <td>' . $add_ons['price'] . '</td>
            <td>' . $add_ons['sold'] . '</td>
        </tr>';
}

$html .= '
    </tbody>
</table>';






























$html .= '
<h1> Syrup Report</h1>
<hr>
<table border="1" cellpadding="6" cellspacing="0">
    <thead>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Quantity</th>
            <th>Price </th>
            <th>Sold</th>
        </tr>
    </thead>
    <tbody>';

$selectProductsQuery = "SELECT * FROM flavor";
$productsResult = mysqli_query($dbConnection, $selectProductsQuery);

if (!$productsResult) {
    die("Error in SQL query: " . mysqli_error($dbConnection));
}

while ($product = mysqli_fetch_assoc($productsResult)) {
    $html .= '
        <tr>
            <td>' . $product['id'] . '</td>
            <td>' . $product['flavor'] . '</td>
            <td>' . $product['qty'] . '</td>
            <td>' . $product['price'] . '</td>
            <td>' . $product['sold'] . '</td>
        </tr>';
}

$html .= '
    </tbody>
</table>';

$pdf->writeHTML($html);

$pdf->Output('product_inventory_report.pdf', 'I');
?>
