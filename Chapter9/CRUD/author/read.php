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
    <title>Author - Read</title>
</head>
<body>
    <table>
        <tr>
            <th>Author ID:</th>
            <th>Author Name:</th>
            <th>Gender:</th>
            <th>E-mail address:</th>
            <th>Address:</th>
            <th>Telegram:</th>
            <th>Action:</th>
        </tr>
        <?php
            $stmt = $pdo->prepare("SELECT * FROM author");            
            $stmt->execute();
            $author = $stmt->fetchAll(PDO::FETCH_ASSOC);
            //print_r($author);
            foreach($author as $row){          
        ?>
            <tr>
                <td><?php echo $row['author_id']; ?></td>
                <td><?php echo $row['author_name']; ?></td>
                <td><?php echo $row['gender']; ?></td>
                <td><?php echo $row['email']; ?></td>
                <td><?php echo $row['address']; ?></td>
                <td><?php echo $row['telegram']; ?></td>
                <td>
                    <a href="update.php?id=1">Update</a>
                    <a href="delete.php?id=1">Delete</a>
                </td>
            </tr>
        <?php
            }
        ?>
    </table>
    <a href="create.php">Add New Author</a>
</body>
</html>