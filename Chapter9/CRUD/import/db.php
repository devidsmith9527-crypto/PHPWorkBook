<?php
    //Prepared Statement
    //1. Select DB Name: db_itcs1
    $dns = 'mysql:host=localhost;dbname=db_itcs1';
    try{
        //2. DB User and Password
        $pdo = new PDO($dns,"root","");
        //echo "Connected successfully";
    }catch(PDOException $e){
        echo "Error: " . $e->getMessage();
    }
?>