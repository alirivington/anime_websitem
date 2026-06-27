<?php
try {
    $db= new PDO("mysql:host=localhost;dbname=animeler;charset=utf8","root","");

}
catch(PDOException $e)
{
echo $e->getMessage();
echo"basarisiz";
}
?>
