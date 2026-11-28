<?php
    //Prepared Statement
    //Connect to Database
    // $dns = "mysql:host=localhost;dbname=[db_name]";
    $dns = "mysql:host=localhost;dbname=db_itcs1";
    //$dns = "mysql:host=localhost;dbname=if0_43541649_XXX";
    try{
        //$pdo = new PDO($dns, "username", "password");
        $pdo = new PDO($dns, "root", "");
        //$pdo = new PDO($dns, "if0_43541649", "j6Zag5bVhJa");
        echo "Connection Success!";
    }catch(PDOException $e){
        echo "Connection Failed: " . $e->getMessage();
    }
?>
