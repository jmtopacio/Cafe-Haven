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

// Design Settings Report
$html = '
<style>
h1 {
    font-family: verdana;
    text-transform: uppercase;
    font-size: 30px;
    text-align: center;
}
        th{
        background-color:black;
        color:white;
    text-align: center;
    }
        td{
    text-align: center;
    }

</style>';

$html .= '
<h1>Design Settings Report</h1>
<hr>
<table border="1" cellpadding="6" cellspacing="0">
    <thead>
        <tr>
            <th>ID</th>
            <th>Background Color</th>
            <th>Font Color</th>
            <th>Shop Name</th>
            <th>Logo</th>
        </tr>
    </thead>
    <tbody>';

$dbConnection = mysqli_connect("localhost:3306", "root", "", "finalProject");

if (!$dbConnection) {
    die("Connection failed: " . mysqli_connect_error());
}

$selectDesignQuery = "SELECT * FROM design_settings";
$designResult = mysqli_query($dbConnection, $selectDesignQuery);

if (!$designResult) {
    die("Error in SQL query: " . mysqli_error($dbConnection));
}

while ($design = mysqli_fetch_assoc($designResult)) {
    $html .= '
        <tr>
            <td>' . $design['id'] . '</td>
            <td>' . $design['background_color'] . '</td>
            <td>' . $design['font_color'] . '</td>
            <td>' . $design['shop_name'] . '</td>
            <td>' . $design['logo_path'] . '</td>
        </tr>';
}

$html .= '
    </tbody>
</table>';


$html .= '
<h1> Image Slider Report</h1>
<hr>
<table border="1" cellpadding="6" cellspacing="0">
    <thead>
        <tr>
            <th>ID</th>
            <th>Image Path</th>
        </tr>
    </thead>
    <tbody>';

$selectSliderQuery = "SELECT * FROM slider";  
$sliderResult = mysqli_query($dbConnection, $selectSliderQuery);

if (!$sliderResult) {
    die("Error in SQL query: " . mysqli_error($dbConnection));
}

while ($slider = mysqli_fetch_assoc($sliderResult)) {
    $html .= '
        <tr>
            <td>' . $slider['id'] . '</td>
            <td>' . $slider['image'] . '</td>

        </tr>';
}

$html .= '
    </tbody>
</table>';

$pdf->writeHTML($html);

$pdf->Output('product_inventory_report.pdf', 'I');
?>
