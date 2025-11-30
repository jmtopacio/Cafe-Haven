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
    padding: 12px; /* Added spacing for th */
    border: 1px solid black; /* Changed border to solid black */
}
td {
    text-align: center;
    border: 1px solid black; /* Changed border to solid black */
    padding: 12px; /* Added spacing for td */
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
<h1> All Category Report</h1>
<hr>
<table border="1" cellpadding="2" cellspacing="0">
    <thead>
        <tr>
            <th>Category ID</th>
            <th>Category Name</th>
        </tr>
    </thead>
    <tbody>';

$dbConnection = mysqli_connect("localhost:3306", "root", "", "finalProject");

if (!$dbConnection) {
    die("Connection failed: " . mysqli_connect_error());
}

$selectProductsQuery = "SELECT * FROM category";
$productsResult = mysqli_query($dbConnection, $selectProductsQuery);

if (!$productsResult) {
    die("Error in SQL query: " . mysqli_error($dbConnection));
}

while ($product = mysqli_fetch_assoc($productsResult)) {
    $html .= '
        <tr>
            <td>' . $product['id'] . '</td>
            <td>' . $product['category'] . '</td>
        </tr>';
}

$html .= '
    </tbody>
</table>';

$pdf->writeHTML($html);

$pdf->Output('product_inventory_report.pdf', 'I');
?>
