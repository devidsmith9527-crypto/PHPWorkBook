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
    <title>Book - Read</title>
</head>
<body>
    <table>
        <tr>
            <th>Book ID:</th>
            <th>Book Title:</th>
            <th>Published Date:</th>
            <th>Author Name:</th>            
        </tr>
        <?php
            $stmt = $pdo->prepare("SELECT * FROM books");            
            $stmt->execute();
            //$books: Multi-dimensional array - 2D Array
            $books = $stmt->fetchAll(PDO::FETCH_ASSOC);
            //print_r($author);
            //$row: Associated Array
            foreach($books as $row){          
        ?>
            <tr>
                <td><?php echo $row['book_id']; ?></td>
                <td><?php echo $row['book_title']; ?></td>
                <td><?php echo date_format(date_create($row['published_date']), 'd-M-Y'); ?></td>
                <td>
                    <?php 
                        $author_id = $row['author_id'];
                        $stmt2 = $pdo->prepare("SELECT * FROM author WHERE author_id = :author_id");
                        $stmt2->bindParam(':author_id', $author_id);
                        $stmt2->execute();
                        $author = $stmt2->fetch(PDO::FETCH_ASSOC);
                        if($author){
                            echo $author['author_name'];
                        }else{
                            echo "Author not found";
                        }   
                    ?>
                </td>                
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