<!doctype html>
<html lang="en">
  <head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <title>sign up file</title>
    <style>
    body{
    background-image: url('login_signin_background_image.avif');
    background-size: cover;
    background-position: center center; 
    background-repeat: no-repeat;
    height: 100vh; 
    margin: 0;
}
    </style>


  </head>
  <body>


<div class="d-flex  flex-column-reverse align-items-center "  style="height: 20vh;width: 100vw;"><h1>Sign up</h1></div>
<div class="d-flex justify-content-center align-items-center" style="height: 60vh;width: 100vw;">
    <form class="m-5 mt-1 pt-5" style="height: 50vh;width: 58vw;" method="post" action="">


      <div class="row g-3 mb-3" >
        <div class="col">
          <label for="exampleInputEmail1" class="form-label">First Name</label>
          <input type="text" class="form-control"  aria-label="First name" name="firstname">
    
        </div>
        <div class="col">
          <label for="exampleInputEmail1" class="form-label">Last Name</label>
          <input type="text" class="form-control"aria-label="Last name" name="lastname">
        </div>
      </div>
   
        <div class="mb-3">
          <label for="exampleInputEmail1" class="form-label">Email</label>
          <input type="email" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp" name="email">
        </div>

        <div class="mb-3">
          <label for="exampleInputPassword1" class="form-label">Password</label>
          <input type="password" class="form-control" id="exampleInputPassword1" name="password">
        </div>

        <div class="d-flex mb-3" style="justify-content: space-between;">
             <div ><button type="submit" class="btn btn-primary">Sign up</button></div>
        
        </div>


        
        <?php 
    if($_SERVER['REQUEST_METHOD']=='POST'){
       $server="localhost";
       $username="root";
       $password="";
       $database="freelancing_website";

       $conn=mysqli_connect($server,$username,$password,$database);
        if(!$conn){
         die("connection failed" .mysqli_connect_error());
        }

       $tf1=false;
       $tf2=false;
       $etf=true;
       $firstn=$_POST['firstname'];
       $lastn=$_POST['lastname'];
       $username=$_POST['email'];
       $userpassword=$_POST['password'];
      

       if (preg_match("/^[a-zA-Z\s'-]+$/", $firstn)) {
       $tf1=true;
       }
       if (preg_match("/^[a-zA-Z\s'-]+$/", $lastn)) {
        $tf2=true;
      }
      $q1="SELECT * FROM `signup` WHERE email='$username';";
      $row=mysqli_query($conn,$q1);
      $numrow=mysqli_num_rows($row);
      if($numrow==1){
        $etf=false;

      }

        if($tf1 && $tf2 && $etf){
        $q2="INSERT INTO `signup` (`first_name`, `last_name`, `email`, `password`) VALUES ('$firstn','$lastn','$username','$userpassword');";
       $row=mysqli_query($conn,$q2);



       session_start();
       $_SESSION['sessionforemail']=$username;
        $_SESSION['sessionforname']= $firstn.' '. $lastn;
        header("location:\Freelancing_Website_Project\your_type_of_account\account_type.php");
        exit;
       }
       elseif(!$tf1 && !$tf2 && !$etf){
        echo "<p class='me-1 ms-1' style='color:red; text-align:center'>! Your first,last and email is not valid. Please try again.</p>";
      }
       elseif(!$tf1 && !$tf2){
        echo "<p class='me-1 ms-1' style='color:red; text-align:center'>! Your first and last name is not valid. Please try again.</p>";
      }
       elseif($tf1 && $tf2==false){
        echo "<p class='me-1 ms-1' style='color:red; text-align:center'>! Your last name is not valid. Please try again.</p>";
       }
       elseif($tf2 && $tf1==false){
        echo "<p class='me-1 ms-1' style='color:red; text-align:center'>! Your first name is not valid. Please try again.</p>";
       }
       else{
        echo "<p class='me-1 ms-1' style='color:red; text-align:center'>The email already exists.Please enter another email.</p>";
       }
      }
  ?> 
        <hr>

  <center><p>Already have an account?</p></center>
  <center><a href="\Freelancing_Website_Project\index.php" style="text-decoration: none;">Log in</a></center>

      </form>
</div>
    




    <!-- Optional JavaScript; choose one of the two! -->

    <!-- Option 1: Bootstrap Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>

    <!-- Option 2: Separate Popper and Bootstrap JS -->
    <!--
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js" integrity="sha384-IQsoLXl5PILFhosVNubq5LC7Qb9DXgDA9i+tQ8Zj3iwWAwPtgFTxbJ8NT4GN1R8p" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.min.js" integrity="sha384-cVKIPhGWiC2Al4u+LWgxfKTRIcfu0JTxR+EQDz/bgldoEyl4H0zUF0QKbrJ0EcQF" crossorigin="anonymous"></script>
    -->
  </body>
</html>