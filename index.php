<!doctype html>
<html lang="en">
  <head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <title>index file</title>

    <style>

body {
    background-image: url('\login_signin_background_image.avif');
    background-size: cover;
    background-position: center center; 
    background-repeat: no-repeat;
    height: 100vh; 
    margin: 0;
}
    </style>
  </head>
  <body>

  <?php
   session_start();
   if(isset($_SESSION["sessionforemail"])){
     if(isset($_SESSION["accounttype"])){
      if($_SESSION["accounttype"]=="work"){
        header("location:\Freelancing_Website_Project\you_wont_to_work\home_page\work_homepahe.php");
        exit;
      }else{
        header("location:\Freelancing_Website_Project\you_wont_to_hire\home_page\hire_homepage.php");
        exit;
      }
     }
   }
  ?>
<div class=" d-flex  flex-column-reverse align-items-center "  style="height: 20vh;width: 100vw;"><h1>Log in</h1></div>
<div class="d-flex justify-content-center align-items-center" style="height: 60vh;width: 100vw;">
    <form method="post" action="" class="m-5 mt-1 pt-3" style="height: 50vh;width: 58vw;">
        <div class="mb-3">
          <label for="exampleInputEmail1" class="form-label">Email address</label>
          <input type="email" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp" name="email">
          <div id="emailHelp" class="form-text">We'll never share your email with anyone else.</div>
        </div> 
        <div class="mb-3">
          <label for="exampleInputPassword1" class="form-label">Password</label>
          <input type="password" class="form-control" id="exampleInputPassword1" name="password">
        </div>

        <div class="d-flex mb-3" style="justify-content: space-between;">
             <div ><button type="submit" class="btn btn-primary">Login</button></div>
             <div><a href="#" style="text-decoration: none;">forgot password?</a></div>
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

         $username=$_POST['email'];
       $userpassword=$_POST['password'];
        $q="SELECT * FROM `signup` WHERE email='$username' and password='$userpassword';";
        $row=mysqli_query($conn,$q);
        $numrow=mysqli_num_rows($row);
        if($numrow==1){
          $featch=mysqli_fetch_assoc( $row);
          $usernamefl=$featch["first_name"]." ".$featch["last_name"];
         $_SESSION['sessionforemail']=$username;
          $_SESSION['sessionforname']=$usernamefl;

         header("location:\Freelancing_Website_Project\your_type_of_account\account_type.php");
       exit;
        }else{
          echo "<p class='ms-1 me-1' style='color:red; text-align:center'>! Your email or password do not match. Please try again.</p>";
        }
    }
  ?> 
        <hr>
  <center><p>Don't have an account?</p></center>
  <center><a href="\Freelancing_Website_Project\sign_in_page\signin.php" style="text-decoration: none;">Sign up</a></center>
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