<?php
session_start();


if(isset($_POST["submit"])){
  $name = $_POST["Username"];
  $email = $_POST["email"];
  $mobile = $_POST["mobilenumber"];
  $password = $_POST["psw"];
  $passwordrepeat = $_POST["psw-repeat"];
  $passwordhash = password_hash($password, PASSWORD_DEFAULT);

  $errors = array();

  if(empty($name) || empty($email) || empty($mobile) || empty($password) || empty($passwordrepeat)){
    $errors[] = "All fields are required";
  }
  if(!filter_var($email, FILTER_VALIDATE_EMAIL)){
    $errors[] = "Email is not valid";   
  }
  if(strlen($mobile) != 10){
    $errors[] = "Number must be 10 digits";
  }
  if(!ctype_digit($mobile)){   // ✅ Add this to ensure only numbers
  $errors[] = "Mobile number must contain digits only";
  }
  if(strlen($password) < 8){
    $errors[] = "Password must be at least 8 characters long";
  }
  if ($password !== $passwordrepeat) {
    $errors[] = "Passwords do not match";
  }

  if(count($errors) > 0){
    foreach($errors as $err){
      echo "<div class='alert'>$err</div>";
    }
  } else {
    require_once "dbcon.php"; // make sure this defines $conn



    $sql = "INSERT INTO signup (name, email, mobile, password) VALUES (?, ?, ?, ?)";
    $stmt = mysqli_stmt_init($conn);

    if(mysqli_stmt_prepare($stmt, $sql)){
      mysqli_stmt_bind_param($stmt, "ssss", $name, $email, $mobile, $passwordhash);
      mysqli_stmt_execute($stmt);
      echo "<div class='alert alert-success'>You are registered successfully.</div>";
    
       header("location:home.php");
       exit();

       
                
            
    } else {
      die("Something went wrong: " . mysqli_error($conn));
    }
  }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>signup page</title>
   
</head>
<div class="head">
  <i>Welcome  </i>
</div>
<body>
 
  <form action="<?php echo htmlentities($_SERVER['PHP_SELF']);?>" style="border:1px solid #ccc" method="POST">
  <div class="container">
    <h1>Sign Up</h1>
    <p>Please fill in this form to create an account.</p>
    <hr>
     <label for="text"><b>Full Name</b></label>
    <input type="text" placeholder="UserName" name="Username" required>

    <label for="email"><b>Email</b></label>
    <input type="text" placeholder="Enter Email" name="email" required>

     <label for="mobileNumber"><b>Mobile Number</b></label>
    <input type="text" placeholder="Mobile Number" name="mobilenumber" required>

    <label for="psw"><b>Password</b></label>
    <input type="password" placeholder="Enter Password" name="psw" required>

    <label for="psw-repeat"><b>Repeat Password</b></label>
    <input type="password" placeholder="Repeat Password" name="psw-repeat" required>

    <label>
      <input type="checkbox" checked="checked" name="remember" style="margin-bottom:15px"> Remember me
    </label>

    <p>By creating an account you agree to our <a href="#" style="color:dodgerblue">Terms & Privacy</a>.</p>

    <div class="clearfix">
      
      <button type="button" class="cancelbtn"  onclick="window.location.href='login.php'">Cancel</button>
      &nbsp;
      
      &nbsp;<button type="submit" name="submit" class="signupbtn">Sign Up</button>
    </div>
  </div>
</form> 
    
    
</body>
</html>
<style>
    * {box-sizing: border-box}

.head{
  width: 100%;
  height: 70px;
  background-color: grey;
  display: flex;
  justify-content: center;
  align-items: center;
}
.head i{
  
  font-size: 2.5rem;
  
}
/* Full-width input fields */
  input[type=text], input[type=password] {
  width: 50%;
  padding: 12px 20px;
  margin: 5px 0 22px 0;
  display: block;
  border: 1px solid #ccc;
  background: #f1f1f1;
  box-sizing: border-box;
}

/*input[type=text]:focus, input[type=password]:focus {
  background-color: #ddd;
  outline: none;
}
*/
hr {
  border: 1px solid #f1f1f1;
  margin-bottom: 25px;
}

/* Set a style for all buttons */
button {
  background-color: #04AA6D;
  color: white;
  padding: 14px 20px ;
  margin: 8px 0;
  border: none;
  cursor: pointer;
  width: 50%;
  opacity: 0.9;

}

button:hover {
  opacity:1;
}

/* Extra styles for the cancel button */
.cancelbtn {
  padding: 14px 20px;
  background-color: #f44336;
  
}

/* Float cancel and signup buttons and add an equal width */
.cancelbtn, .signupbtn {
  float: left;
  width: 20%;
}

/* Add padding to container elements */
.container {
  padding-left: 100px;
  
  
}

/* Clear floats */
.clearfix::after {
  content: "";
  clear: both;
  display: table;
}

/* Change styles for cancel button and signup button on extra small screens */
@media screen and (max-width: 300px) {
  .cancelbtn, .signupbtn {
    width: 100%;
  }
}
</style>
