<?php
require 'connect.php';
?>
<!DOCTYPE html>
<html>
<head>
<title>Snacks</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
	<h1>Snacks</h1>
<form action="/add.php" method="post">
  <label >snack name:</label><br>
  <input type="text" id="sncak"><br>
  <label >Price:</label><br>
  <input type="decimal" id="price">
  <button>submit</button>
</form>
	<div class="card">name= noodles </br> price = 20</div> </br>
	<div class="card">name= pasteries </br> price = 80</div> </br>
	<div class="card">name= cookies </br> price = 50</div> </br>

</body>
</html>
