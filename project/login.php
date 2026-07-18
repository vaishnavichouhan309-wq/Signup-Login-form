<?php
session_start();
include 'dbcon.php';

if(isset($_POST['submit'])){
    $email = $_POST['email'];
    $password = $_POST['psw'];

      $stmt = $conn->prepare("SELECT * FROM signup WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $query = $stmt->get_result();

    if($query->num_rows > 0){
        $email_pass = $query->fetch_assoc();
        $db_pass = $email_pass['password'];

        if(password_verify($password, $db_pass)){
            $_SESSION['username'] = $email_pass['name'];
            // Redirect BEFORE any output
            header("Location: home.php");
            exit();
        } else {
            echo "Password incorrect";
        }
    } else {
        echo "Invalid email";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>login page</title>
  
  </head>
<body>
<div class="heading">
  <i>Welcome </i>
</div>
<form action="<?php echo htmlentities($_SERVER['PHP_SELF']);?>" method="post">
  <div class="imgcontainer">
    <img src="avtar.png" alt="Avatar" class="avatar">
  </div>

  <div class="container">
    <label for="email"><b>Email</b></label>
    <input type="email" placeholder="Enter email" name="email" required>

    <label for="psw"><b>Password</b></label>
    <input type="password" placeholder="Enter Password" name="psw" required>
    
    <button type="submit" name="submit" >Login</button></br>
    
    <label>
      <input type="checkbox" checked="checked" name="remember" style="margin-bottom:15px"> Remember me</input> 
</br> if you d'nt any have account ? <a href="signup.php" >signup</a>
    </label>

  </div>

  <div class="container" style="background-color:#f1f1f1">
    
    <button type="button" class="cancelbtn">Cancel</button>
    <span class="psw">Forgot <a href="#">password?</a></span>
  </div>

</form>
</div>
</body>
<style>
*{box-sizing: border-box;}
.heading{
  height: 70px;
  max-width: 100%;
  background-color: grey;
  display: flex;
  justify-content: center;
  align-items: center;
  border: 3px solid #f1f1f1;

}
.heading i{
  font-size: 2.5rem;
}
  form {
  border: 4px solid #f1f1f1;
 max-width: 50%;
 margin-top: 3%;
 margin-left: 20%;
 
}

/* Full-width inputs */
input[type=email], input[type=password] {
  width: 70%;
  padding: 12px 20px;
  margin: 8px 0;
  display: block;
  border: 1px solid #ccc;
  box-sizing: border-box;
}

/* Set a style for all buttons */
button {
  background-color: #04AA6D;
  color: white;
  padding: 14px 20px;
  margin: 8px 0;
  border: none;
  cursor: pointer;
  width: auto;
}

/* Add a hover effect for buttons */
button:hover {
  opacity: 0.8;
}

/* Extra style for the cancel button (red) */
.cancelbtn {
  width: auto;
  padding: 10px 18px;
  background-color: #f44336;
}

/* Center the avatar image inside this container */
.imgcontainer {
  text-align: center;
  margin: 24px 0 12px 0;
}

/* Avatar image */
img.avatar {
  
  width: 40%;
  border-radius: 50%;
}

/* Add padding to containers */
.container {
  padding: 16px;
}

/* The "Forgot password" text */
span.psw {
  float: right;
  padding-top: 16px;
}

/* Change styles for span and cancel button on extra small screens */
@media screen and (max-width: 300px) {
  span.psw {
    display: block;
    float: none;
  }
  .cancelbtn {
    width: 100%;
  }
}
</style>
</html>