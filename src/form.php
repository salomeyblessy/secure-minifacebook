<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Login page - SecAD-miniFacebook</title>
</head>
<body>
      	<h1>A Simple login form, SecAD-miniFacebook</h1>
        <h2>By TEAM 6</h2>
        <h3>Salomey Blessy Singampalli, [singampallis1@udayton.edu]</h3>
        <h3>Asritha Sai Namineni, [naminenia1@udayton.edu]</h3>
        <h3>Harshith Kusumanchi, [kusumanchi1@udayton.edu]</h3>
        
<?php
  //some code here
  echo "Current time: " . date("M-d h:i:sa")
?>
          <form action="index.php" method="POST" class="form login">
                Username:<input type="text" class="text_field" name="username" /> <br>
                Password: <input type="password" class="text_field" name="password" /> <br>
                <button class="button" type="submit">
                  Login
                </button>
          </form>
</body>
</html>
