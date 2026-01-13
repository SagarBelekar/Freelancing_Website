<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" />
    <title>Home page</title>


    <style>

body{
    background-image:url("background_image.avif");
    background-size: cover; /* Ensures the image covers the entire container */
    background-position: center center; /* Keeps the image centered */
    background-repeat: no-repeat; /* Prevents the image from repeating */
    height: 100vh; /* Ensures the body takes the full height of the viewport */
    margin: 0; /* Removes default margin */
}
    </style>
  </head>
  <body >
 


    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">

    
        <div class="container-fluid">
          <button class="rounded-circle" data-bs-toggle="offcanvas" data-bs-target="#offcanvasWithBothOptions" style="background-color: rgb(169, 224, 250);"><i class="fa-solid fa-user" style="color: rgb(0, 55, 255);"></i></button>




          






   
          <div class="offcanvas offcanvas-start" data-bs-scroll="true" tabindex="-1" id="offcanvasWithBothOptions" aria-labelledby="offcanvasWithBothOptionsLabel">
  <div class="offcanvas-header">
    <h5 class="offcanvas-title" id="offcanvasWithBothOptionsLabel"><b><h3>Your profile</h3></b></h5>
    <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
  </div>
  <div class="offcanvas-body">
  <div class="container py-4">
        <!-- Profile Section -->
        <div class="d-flex align-items-center mb-4">
            <div class="me-3">
                <div class="rounded-circle" style="width: 60px; height: 60px; background-image:url('profile.avif'); background-size:cover;"></div>
            </div>
            <div>
              <?php
           session_start();
           $_SESSION["accounttype"]="higher";
           $useremail=$_SESSION['sessionforemail'];
           $username=$_SESSION['sessionforname'];
          
                echo' <h5 class="mb-0">'.$username .'</h5>';
                echo' <p class="text-muted mb-0">'.$useremail.'</p>';
                
              ?>

            </div>
        </div>

        <!-- Menu Section -->
        <div class="list-group">
            <a href="#" class="list-group-item list-group-item-action d-flex  justify-content-between align-items-center">
              <div>
              <i class="fa-solid fa-address-card me-3"></i>
               Membership
              </div>
            </a>
            <a href="#" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
                <div>
                <i class="fa-solid fa-gear me-3"></i>
               Settings
              </div>
            </a>

            <a href="#" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
                <div>
                <i class="fa-solid fa-gear me-3"></i>
             Change account type
              </div>
              <div>
             <form action=""method="post">
             <button style="border:0.1px solid lightgray;background-color:white;border-radius:11%;" name="mybutton">Change</button>
             </form>

             <?php
             if(isset($_POST["mybutton"])){
              header("location:\Freelancing_Website_Project\you_wont_to_work\home_page\work_homepahe.php");
              exit;
             }
             ?>
              </div>
            </a>

            <div class="list-group-item d-flex justify-content-between align-items-center">
                
                <div>
                <i class="fa-solid fa-sun me-3"></i>
               Theme
              </div>
                <span>Light</span>
            </div>
            <div class="list-group-item d-flex justify-content-between align-items-center">
            <div>
            <i class="fa-solid fa-money-check-dollar me-3"></i>
                Balance
              </div>
               
                <span>₹0.00 INR</span>
            </div>
            <a href="#" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
             
                <div>
                <i class="fa-solid fa-sack-dollar me-3"></i>
                Add funds
                </div>
            </a>
            <a href="#" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
                <div>
                <i class="fa-solid fa-money-bill-transfer me-3"></i>
                Withdraw funds
                </div>
            </a>
            <a href="#" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
              
                <div>
                <i class="fa-solid fa-building-columns me-3"></i>
                Transaction history
                </div>
            </a>
            <a href="#" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
                
               <div>
               <i class="fa-solid fa-share-from-square me-3"></i>
               Payment sharing
               </div>
            </a>
            <a href="#" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
               
               <div>
               <i class="fa-solid fa-circle-question me-3"></i>
               Support
               </div>
            </a>
            <div class="list-group-item d-flex justify-content-between align-items-center">
                

                <div>
                <i class="fa-solid fa-globe me-3"></i>
                Language
                </div>
                <select class="form-select form-select-sm w-auto">
                    <option>English</option>
                    <option>Hindi</option>
                </select>
            </div>
            <a href="#" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
                
                <div>
                <i class="fa-solid fa-file-fragment me-3"></i>
                Terms and conditions
                </div>
                <i class="bi bi-box-arrow-up-right"></i>
            </a>
           



            <button class="list-group-item list-group-item-action p-0 " style="background-color:white" data-bs-toggle="modal" data-bs-target="#staticBackdrop">
            <a class="list-group-item list-group-item-action" style="border:0px solid black;" >
                <div>
                <i class="fa-solid fa-right-from-bracket me-3"></i>
                Logout
                </div>
            </a>
            </button>

  <div class="modal fade" id="staticBackdrop" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="staticBackdropLabel">Logout</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
      Are you sure you want to log out? Any unsaved changes will be lost.
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        <button type="button" class="btn btn-primary"><a href="logout.php"style="text-decoration:none;color:white;">logout</a></button>

      </div>
    </div>
  </div>
</div>



        </div>
    </div>
  </div>
</div>








          <button class="navbar-toggler" type="button" data-bs-toggle="collapse" 
          data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
          </button>
          <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
              <li class="nav-item">
                <a class="nav-link active" aria-current="page" href="#">Home</a>
              </li>
             

<!-- Nav Item for About -->
<li class="nav-item">
  <a class="nav-link active" aria-current="page" href="#" data-bs-toggle="modal" data-bs-target="#staticBackdropp">About Us</a>
</li>

<!-- Modal -->
<div class="modal fade" id="staticBackdropp" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content rounded-3 shadow-lg">
      
      <!-- Modal Header -->
      <div class="modal-header bg-primary text-white">
        <h5 class="modal-title" id="staticBackdropLabel"><i class="fa fa-briefcase"></i> About FreelanceHub</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      
      <!-- Modal Body -->
      <div class="modal-body">
        <div class="text-center mb-4">
          <i class="fa fa-briefcase fa-3x text-primary"></i>
        </div>
        
        <p class="fs-5 text-dark">Welcome to <strong class="text-primary">FreelanceHub</strong>! Our platform connects talented freelancers with clients looking for expertise across various fields. Whether you're a designer, developer, writer, or marketing professional, we offer a wide range of opportunities to work with top clients around the world.</p>
        
        <h6 class="text-primary mt-4">Our Services:</h6>
        <ul class="list-unstyled ms-3">
          <li><i class="fa fa-check-circle text-success"></i> Freelance Web Development</li>
          <li><i class="fa fa-check-circle text-success"></i> Graphic and UI/UX Design</li>
          <li><i class="fa fa-check-circle text-success"></i> Content Creation and Copywriting</li>
          <li><i class="fa fa-check-circle text-success"></i> Marketing and SEO Services</li>
          <li><i class="fa fa-check-circle text-success"></i> Consulting and Business Strategy</li>
        </ul>
        
        <p class="fs-5 text-dark">Our mission is to empower freelancers and help businesses achieve their goals by providing high-quality, reliable, and cost-effective solutions. Join us today and start working on exciting projects!</p>
      </div>
      
      <!-- Modal Footer -->
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        <a href="#" class="btn btn-primary">Learn More</a>
      </div>
    </div>
  </div>
</div>












<li class="nav-item">
  <a class="nav-link active" aria-current="page" href="#" data-bs-toggle="modal" data-bs-target="#contactModal">Contact</a>
</li>

<!-- Modal -->
<div class="modal fade" id="contactModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="contactModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content rounded-3 shadow-lg" style="background-color: #f8f9fa;">
      <div class="modal-header bg-info text-white">
        <h5 class="modal-title" id="contactModalLabel">Contact FreelanceHub</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div class="text-center mb-4">
          <i class="fas fa-envelope-open-text fs-1" style="color: #007bff;"></i>
        </div>
        <h5 class="text-center mb-4">We'd love to hear from you! Please fill out the form below:</h5>
        
        <form id="contactForm">
          <!-- Contact Method Choice (Email, Mobile, WhatsApp) -->
          <div class="mb-3">
            <label class="form-label"><i class="fas fa-phone-alt"></i> Preferred Contact Method</label>
            <div class="row g-3">
              <div class="col">
                <div class="form-check">
                  <input class="form-check-input" type="radio" name="contactMethod" id="emailChoice" checked>
                  <label class="form-check-label" for="emailChoice">
                    <i class="fas fa-envelope" style="color: #007bff;"></i> Email
                  </label>
                </div>
              </div>
              <div class="col">
                <div class="form-check">
                  <input class="form-check-input" type="radio" name="contactMethod" id="phoneChoice">
                  <label class="form-check-label" for="phoneChoice">
                    <i class="fas fa-phone" style="color: #28a745;"></i> Mobile Number
                  </label>
                </div>
              </div>
              <div class="col">
                <div class="form-check">
                  <input class="form-check-input" type="radio" name="contactMethod" id="whatsappChoice">
                  <label class="form-check-label" for="whatsappChoice">
                    <i class="fab fa-whatsapp" style="color: #25d366;"></i> WhatsApp
                  </label>
                </div>
              </div>
            </div>
          </div>

          <!-- Name Field -->
          <div class="mb-3">
            <label for="name" class="form-label"><i class="fas fa-user-circle" style="color: #007bff;"></i> Full Name</label>
            <input type="text" class="form-control" id="name" placeholder="Enter your full name">
          </div>

          <!-- Email Field -->
          <div class="mb-3" id="emailField">
            <label for="email" class="form-label"><i class="fas fa-envelope" style="color: #007bff;"></i> Email address</label>
            <input type="email" class="form-control" id="email" placeholder="Enter your email">
          </div>

          <!-- Mobile Number Field -->
          <div class="mb-3" id="phoneField" style="display: none;">
            <label for="phone" class="form-label"><i class="fas fa-phone-alt" style="color: #28a745;"></i> Mobile Number</label>
            <input type="tel" class="form-control" id="phone" placeholder="Enter your mobile number">
          </div>

          <!-- WhatsApp Field -->
          <div class="mb-3" id="whatsappField" style="display: none;">
            <label for="whatsapp" class="form-label"><i class="fab fa-whatsapp" style="color: #25d366;"></i> WhatsApp Number</label>
            <input type="tel" class="form-control" id="whatsapp" placeholder="Enter your WhatsApp number">
          </div>

          <!-- Message Field -->
          <div class="mb-3">
            <label for="message" class="form-label"><i class="fas fa-comment-alt" style="color: #007bff;"></i> Message</label>
            <textarea class="form-control" id="message" rows="4" placeholder="Write your message here"></textarea>
          </div>

          <!-- Subject Field -->
          <div class="mb-3">
            <label for="subject" class="form-label"><i class="fas fa-clipboard-list" style="color: #007bff;"></i> Subject</label>
            <select class="form-select" id="subject">
              <option selected>Select a subject</option>
              <option value="1">General Inquiry</option>
              <option value="2">Freelance Services</option>
              <option value="3">Support</option>
            </select>
          </div>
          
          <!-- Submit Button -->
          <button type="submit" class="btn btn-success w-100">Send Message</button>
        </form>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>

<!-- Font Awesome CDN (add this in your <head> tag) -->
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">

<script>
  // JavaScript to toggle between Email, Mobile number, and WhatsApp fields
  document.querySelectorAll('input[name="contactMethod"]').forEach((radio) => {
    radio.addEventListener('change', function () {
      if (document.getElementById('emailChoice').checked) {
        // Show Email Field, Hide Mobile and WhatsApp Fields
        document.getElementById('emailField').style.display = 'block';
        document.getElementById('phoneField').style.display = 'none';
        document.getElementById('whatsappField').style.display = 'none';
      } else if (document.getElementById('phoneChoice').checked) {
        // Show Mobile Number Field, Hide Email and WhatsApp Fields
        document.getElementById('emailField').style.display = 'none';
        document.getElementById('phoneField').style.display = 'block';
        document.getElementById('whatsappField').style.display = 'none';
      } else if (document.getElementById('whatsappChoice').checked) {
        // Show WhatsApp Field, Hide Email and Mobile Fields
        document.getElementById('emailField').style.display = 'none';
        document.getElementById('phoneField').style.display = 'none';
        document.getElementById('whatsappField').style.display = 'block';
      }
    });
  });
</script>























            </ul>
            <form class="d-flex">
              <input class="form-control me-2" type="search" placeholder="Search" aria-label="Search">
              <button class="btn btn-outline-success" type="submit">Search</button>
            </form>
          </div>
        </div>
      </nav>





















      















      



<div style="height:25vh;">
<center class="mt-5 "><h1><b>Join the World's Leading Work Marketplace</b></h1></center>
<center  class="mt-2 "><h4><b>Find Exceptional Talent. Hire the Best.</b></h4></center>
<center  class="mt-1 "><h4><b>Elevate Your Business to New Heights.</b></h4></center>
</div>




 







      <div class="container my-5">
    <div class="row">
    
    <a href="\Freelancing_Website_Project\you_wont_to_hire\home_page\project_post\project_post.php" class="col-12 col-md-6 col-lg-6 mb-4 " style="text-decoration:none;color:black;">
       <div >
            <div class="card shadow-lg p-3 mb-5 bg-body rounded">
                <div class="card-body d-flex justify-content-between ">

                <div>  
                <h5 class="card-title">Post Your Project Today</h5>
                    <p class="card-text">Find skilled professionals who can help your business grow.</p>
                </div>
                <div>
                <i class="fa-solid fa-arrow-right-long ms-5 mt-3" style="color:rgb(81, 145, 255);"></i>
                </div>
                
                </div>
                
            </div>
        </div>
       </a>
      



       <a href="\Freelancing_Website_Project\you_wont_to_hire\home_page\contest\contestform.php" class="col-12 col-md-6 col-lg-6 mb-4 " style="text-decoration:none;color:black;">
       <div >
            <div class="card shadow-lg p-3 mb-5 bg-body rounded">
                <div class="card-body d-flex justify-content-between">

                <div>  
                <h5 class="card-title">Host a Contest and Find Top Talent</h5>
                    <p class="card-text">Discover unique solutions from creative freelancers.</p>
                </div>
                <div>
                <i class="fa-solid fa-arrow-right-long ms-5 mt-3" style="color:rgb(81, 145, 255);"></i>
                </div>
                
                </div>
                
            </div>
        </div>
       </a>




       <a href="\Freelancing_Website_Project\you_wont_to_hire\home_page\freemarket\freemarket_post_project.php" class="col-12 col-md-6 col-lg-6 mb-4 " style="text-decoration:none;color:black;">
       <div >
            <div class="card shadow-lg p-3 mb-5 bg-body rounded">
                <div class="card-body d-flex justify-content-between">

                <div>  
                <h5 class="card-title">Freemarket</h5>
                    <p class="card-text">Browse a diverse pool of experts and bring your ideas to life..</p>
                </div>
                <div>
                <i class="fa-solid fa-arrow-right-long ms-5 mt-3" style="color:rgb(81, 145, 255);"></i>
                </div>
                
                </div>
                
            </div>
        </div>
       </a>


       <a href="\Freelancing_Website_Project\you_wont_to_hire\home_page\freelancers\senior_freelancer.php" class="col-12 col-md-6 col-lg-6 mb-4 " style="text-decoration:none;color:black;">
       <div >
            <div class="card shadow-lg p-3 mb-5 bg-body rounded">
                <div class="card-body d-flex justify-content-between">

                <div>  
                <h5 class="card-title">Freelancers</h5>
                    <p class="card-text">Find top-rated freelancers for your project.</p>
                </div>
                <div>
                <i class="fa-solid fa-arrow-right-long ms-5 mt-3" style="color:rgb(81, 145, 255);"></i>
                </div>
                
                </div>
                
            </div>
        </div>
       </a>

    </div>
</div>





    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
  </body>
</html>