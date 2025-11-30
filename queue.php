<?php include ('admin-page.php')?>
<?php
$conn = mysqli_connect("localhost:3306", "root", "", "finalProject");

$success_message = '';

$processing_queues = $conn->query("SELECT DISTINCT queue_number FROM pos_orders WHERE status = 'processing'");

$ready_to_serve_queues = $conn->query("SELECT DISTINCT queue_number FROM pos_orders WHERE status = 'ready_to_serve'");

if (isset($_POST['ready_to_serve'])) {
    if (!empty($_POST['queue_numbers'])) {
        $queue_numbers = $_POST['queue_numbers'];
        $placeholders = implode(',', array_fill(0, count($queue_numbers), '?'));
        $stmt = $conn->prepare("UPDATE pos_orders SET status = 'ready_to_serve' WHERE queue_number IN ($placeholders)");
        $stmt->bind_param(str_repeat('s', count($queue_numbers)), ...$queue_numbers);
        if ($stmt->execute()) {
            $success_message = 'Order status updated to "Ready to Serve" successfully.';
        } else {
            $success_message = 'Error updating order status.';
        }
        $stmt->close();
    }
}

if (isset($_POST['mark_as_collected'])) {
    if (!empty($_POST['queue_numbers'])) {
        $queue_numbers = $_POST['queue_numbers'];
        $placeholders = implode(',', array_fill(0, count($queue_numbers), '?'));
        $stmt = $conn->prepare("UPDATE pos_orders SET status = 'collected' WHERE queue_number IN ($placeholders)");
        $stmt->bind_param(str_repeat('s', count($queue_numbers)), ...$queue_numbers);
        if ($stmt->execute()) {
            $success_message = 'Order(s) marked as collected successfully.';
        } else {
            $success_message = 'Error marking order as collected.';
        }
        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Queue Management</title>
    <style>
        body {
            margin: 0;
            padding: 20px;
            font-family: 'Arial', sans-serif;
            background-color: #f5f5f5;
            overflow-y: hidden;
        }

        h1 {
            margin-left:470px;
            color: black;
            font-size: 40px;
            font-family:verdana;
            letter-spacing:3px;
        }
        
        .container {
            position: relative;
            left: 240px;
            display: flex;
            justify-content: space-between;
            margin-top: 20px;
            width: 80%;
        }

        .queue-section {
            flex: 1;
            margin: 0 10px;
            padding: 20px;
            background-color: white;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            max-height: 450px;
            overflow-y: auto;
        }


        .queue-section h2 {
            margin-top: 0;
            font-size: 1.5em;
            color: #;
            text-align: center;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
        }

        table th, table td {
            padding: 10px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }

        table th {
            background-color: #f9f9f9;
        }

        table tr:hover {
            background-color: #f1f1f1;
        }

        button {
            display: block;
            width: 100%;
            padding: 10px;
            background-color: orange;
            color: black;
            text-align: center;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size:20px;
        }
         .button1:hover {
            background-color: #ffca00;
            color:black;
         }
         .button2:hover {
            background-color: #ffca00;
            color:black;
         }

        .success-message {
            text-align: center;
            color: green;
            margin-top: 20px;
        }
    </style>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        $(document).ready(function () {
            
            $("form#ready-to-serve").submit(function (event) {
                event.preventDefault();
                var queue_numbers = $("input[name='queue_numbers[]']:checked").map(function () {
                    return $(this).val();
                }).get();

                if (queue_numbers.length > 0) {
                    $.ajax({
                        url: "queue.php",
                        type: "POST",
                        data: {
                            ready_to_serve: true,
                            queue_numbers: queue_numbers
                        },
                        success: function (response) {
                            alert("Order status updated to 'Ready to Serve' successfully.");
                            queue_numbers.forEach(function (queue_number) {
                                var row = $("input[name='queue_numbers[]'][value='" + queue_number + "']").closest('tr');
                                row.find("input[name='queue_numbers[]']").prop('checked', false);
                                row.appendTo("#ready-to-collect-orders tbody");
                            });
                        },
                        error: function () {
                            alert("Error updating order status.");
                        }
                    });
                }
            });
            $("form#mark-as-collected").submit(function (event) {
                event.preventDefault();
                var queue_numbers = $("input[name='queue_numbers[]']:checked").map(function () {
                    return $(this).val();
                }).get();

                if (queue_numbers.length > 0) {
                    $.ajax({
                        url: "queue.php",
                        type: "POST",
                        data: {
                            mark_as_collected: true,
                            queue_numbers: queue_numbers
                        },
                        success: function (response) {
                            alert("Order(s) marked as collected successfully.");
                            $("input[name='queue_numbers[]']:checked").closest('tr').remove();
                        },
                        error: function () {
                            alert("Error marking order as collected.");
                        }
                    });
                }
            });
        });
    </script>
</head>
<body>
    <h1>QUEUE MANAGEMENT</h1>
    <div class="container">
        <div class="queue-section">
            <h2 class = "title1" style="color:#ff9a00;">PROCESSING ORDERS</h2>
            <form method="post" action="queue.php" id="ready-to-serve">
                <table class = "table1">
                    <tbody>
                        <?php while ($queue = $processing_queues->fetch_assoc()) { ?>
                            <tr>
                                <td class="check"><input type="checkbox" name="queue_numbers[]" value="<?php echo $queue['queue_number']; ?>"></td>
                                <td class="no"><?php echo $queue['queue_number']; ?></td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
                <button type="submit" class = "button1">Ready to Serve</button>
            </form>
        </div>

        <div class="queue-section">
            <h2 style="color:#ff9a00;">COLLECT ORDERS</h2>
            <form method="post" action="queue.php" id="mark-as-collected">
                <table id="ready-to-collect-orders">
                    <tbody>
                        <?php while ($queue = $ready_to_serve_queues->fetch_assoc()) { ?>
                            <tr>
                                <td class="check"><input type="checkbox" name="queue_numbers[]" value="<?php echo $queue['queue_number']; ?>"></td>
                                <td class="no"><?php echo $queue['queue_number']; ?></td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
                <button type="submit" class = "button2">Collect Now</button>
            </form>
        </div>
    </div>
</body>
</html>
