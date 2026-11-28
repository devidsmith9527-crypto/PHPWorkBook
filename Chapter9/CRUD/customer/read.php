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
    <title>Customer - Read</title>
</head>
<body>
    <table>
        <tr>
            <th>Customer ID:</th>
            <th>Customer Name:</th>            
            <th>Action:</th>
        </tr>
        <?php
            $stmt = $pdo->prepare("SELECT * FROM customer");            
            $stmt->execute();
            $customer = $stmt->fetchAll(PDO::FETCH_ASSOC);
            //print_r($customer);
            foreach($customer as $row){          
        ?>
            <tr>
                <td><?php echo $row['customer_id']; ?></td>
                <td><?php echo $row['customer_name']; ?></td>  
                <td>
                    <a href="update.php?id=1">Update</a>
                    <a href="delete.php?id=1">Delete</a>
                </td>
            </tr>
        <?php
            }
        ?>
    </table>
    <a href="create.php">Add New Customer</a>
</body>
</html>