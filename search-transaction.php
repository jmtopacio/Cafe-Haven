<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
ob_clean();

require_once('TCPDF/tcpdf.php');
$pdf = new TCPDF('l', PDF_UNIT, 'A4', true, 'UTF-8', false);

$pdf->SetCreator(PDF_CREATOR);
$pdf->SetAuthor('John Michael Topacio');
$pdf->SetTitle('Sample Generated report');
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

$pdf->Image('Images/logo2.jpg', 5, 2.5, 25); 

// Get start and end date from GET parameters, with defaults to today's date
$startDate = isset($_GET['start-date']) ? $_GET['start-date'] : date('Y-m-d');
$endDate = isset($_GET['end-date']) ? $_GET['end-date'] : date('Y-m-d');

// Get transaction ID from GET parameters (if present)
$transactionId = isset($_GET['transaction-id']) ? $_GET['transaction-id'] : null;

// Start building the HTML content for the PDF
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

td {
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
</style>

<h1>Payment History Report</h1>
<p>Date Range: ' . $startDate . ' to ' . $endDate . '</p>';

if ($transactionId) {
    $html .= '<p>Transaction ID: ' . $transactionId . '</p>';
} else {
    $html .= '<p>No specific transaction ID searched.</p>';
}

$html .= '<hr>
<table border="1" cellpadding="6" cellspacing="0">
    <tr>
        <th>Transaction ID</th>
        <th>Full Name</th>
        <th>Product Name</th>
        <th>Address</th>
        <th>Quantity</th>
        <th>Total Price</th>
        <th>Status</th>
        <th>Payment Method</th>
        <th>Order Date</th>
    </tr>
<tbody>';


$dbConnection = mysqli_connect("localhost:3306", "root", "", "finalProject");

if (!$dbConnection) {
    die("Connection failed: " . mysqli_connect_error());
}

if ($transactionId) {
    $query = "SELECT * FROM orders WHERE transaction_id = '$transactionId'";
} else {
    $query = "SELECT * FROM orders WHERE order_date BETWEEN '$startDate 00:00:00' AND '$endDate 23:59:59'";
}

$result = mysqli_query($dbConnection, $query);

if (mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_array($result)) {
        $html .= '
            <tr>
                <td>' . $row['transaction_id'] . '</td>
                <td>' . $row['full_name'] . '</td>
                <td>' . $row['product_name'] . '</td>
                <td>' . $row['address'] . '</td>
                <td>' . $row['quantity'] . '</td>
                <td>' . $row['total_amount'] . '</td>
                <td>' . $row['status'] . '</td>
                <td>' . $row['payment_method'] . '</td>
                <td>' . $row['order_date'] . '</td>
            </tr>';
    }
} else {
    $html .= '<tr><td colspan="9" style="text-align: center;">No records found for the provided Transaction ID.</td></tr>';
}

$html .= '
    </tbody>
</table>';

$pdf->writeHTML($html);

// Output the PDF
$pdf->Output('usersreport.pdf', 'I');
?>
