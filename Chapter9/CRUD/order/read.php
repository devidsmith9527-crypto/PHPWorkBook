<?php
    //Import External File: Import db.php
    require_once('../import/db.php');
    //require_once('../import/sql_injection.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order - Read</title>
</head>
<body>
    <table>
        <tr>
            <th>Order ID:</th>
            <th>Customer Name:</th>
            <th>Ordered Date:</th>            
            <th>Action:</th>
        </tr>
        <?php
            $stmt = $pdo->prepare("SELECT * FROM orders");            
            $stmt->execute();
            $order = $stmt->fetchAll(PDO::FETCH_ASSOC);
            //print_r($author);
            foreach($order as $row){          
        ?>
            <tr>
                <td><?php echo $row['order_id']; ?></td>
                <td><?php 
                    $customer_id =  $row['customer_id']; 
                    //$stmt = $pdo->prepare("SELECT * FROM customer WHERE customer_id = ?");            
                    //$stmt->execute([$customer_id]);
                    $stmt = $pdo->prepare("SELECT * FROM customer WHERE customer_id = [$customer_id]");
                    $customer = $stmt->fetch(PDO::FETCH_ASSOC);
                    echo $customer['customer_name'];
                ?></td>
                <td><?php echo $row['ordered_date']; ?></td>
                <td>
                    <a href="update.php?id=1">Update</a>
                    <a href="delete.php?id=1">Delete</a>
                </td>
            </tr>
        <?php
            }
        ?>
    </table>
    <a href="create.php">Add New Order</a>
</body>
</html>