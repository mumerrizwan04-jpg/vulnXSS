<?php
$c = $_POST['comment'];
$c = htmlspecialchars($c, ENT_QUOTES, 'UTF-8');
file_put_contents("comments.txt", $c."\n", FILE_APPEND);
header("Location: index.php");
?>