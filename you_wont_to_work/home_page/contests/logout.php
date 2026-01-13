
<?php
    session_start();
     session_unset();
     session_destroy();
     header("location:\Freelancing_Website_Project\index.php");
        exit;
?>