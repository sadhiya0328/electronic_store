
<?php 
ini_set("display_errors",1);
ini_set("error_log","error.log");
$dsn="mysql:host=localhost;dbname=electronics_catalog"; //data source name
$username="root";
$password= "";
try{
    $pdo=new pdo($dsn,$username,$password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);
}
catch(PDOException $e){
    error_log("connection failed".$e->getMessage(),3,"error.log");
    echo "connection failed";
}
?>