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

table {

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
td {;
    text-align: center;
    border: 1px solid black;
    padding: 12px;
}
tr:nth-child(even) {
    background-color: orange;
}
tr:nth-child(odd) {
    background-color: orange;
}
tr:hover {
    background-color: #ddd;
}
</style>';


$html .= '
<h1>Product Inventory Report</h1>
<hr>
<table border="1" cellpadding="6" cellspacing="0">
    <thead>
        <tr>
            <th>Product ID</th>
            <th>Product Name</th>
            <th>Category</th>
            <th>Total Quantity</th>
            <th>Price</th>
            <th>Flavor</th>
        </tr>
    </thead>
    <tbody>';

$dbConnection = mysqli_connect("localhost:3306", "root", "", "finalProject");

if (!$dbConnection) {
    die("Connection failed: " . mysqli_connect_error());
}

$selectProductsQuery = "SELECT * FROM product";
$productsResult = mysqli_query($dbConnection, $selectProductsQuery);

if (!$productsResult) {
    die("Error in SQL query: " . mysqli_error($dbConnection));
}

while ($product = mysqli_fetch_assoc($productsResult)) {
    $html .= '
        <tr>
            <td>' . $product['id'] . '</td>
            <td>' . $product['name'] . '</td>
            <td>' . $product['category'] . '</td>
            <td>' . $product['qty'] . '</td>
            <td>' . $product['price'] . '</td>
            <td>' . $product['flavor'] . '</td>
        </tr>';
}

$html .= '
    </tbody>
</table>';

$pdf->writeHTML($html);

$pdf->Output('product_inventory_report.pdf', 'I');
?>
