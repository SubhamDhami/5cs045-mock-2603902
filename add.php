<?php
require 'connect.php';

$sql = "INSERT INTO exam_snacks(snackName,price) values(:snackName,:price)";
$stmt = $pdo->prepare($sql);
$stmt -> execute([
'snackName' == $snackName,
'price' == $price,
]);
$newitem = lastinsertid();
?>

<!DOCTYPE html>
<html>
<head>
<title>Snacks</title>
</head>
<body>
<form action="/index.php" method="post">
  <button>submit</button>
</form>
</body>
</html>
