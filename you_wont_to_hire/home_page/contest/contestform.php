<!doctype html>
<html lang="en">
  <head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" />
  </head>
  <body style="background-color: #f4f7fc;">
  
    <!-- Navbar Section -->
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
   $_SESSION["accounttype"]="work";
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
<button type="button" class="btn btn-primary"><a href="logout.php"style="text-decoration:none;color:white;">Logout</a></button>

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
        <a class="nav-link active" aria-current="page" href="\Freelancing_Website_Project\you_wont_to_hire\home_page\hire_homepage.php">Home</a>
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





    <!-- Project Posting Form -->
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8" style="background-color: white; border-radius: 10px; box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1); padding: 30px 40px; margin-top: 50px;">
                <h2 style="text-align: center; font-size: 2rem; font-weight: 600; margin-bottom: 20px; color: #444;">Host a Contest</h2>

                <form id="contestForm" action="" method="post">
                    <div class="form-group mb-3">
                        <label for="dropdown" style="font-weight: bold;">Select Field</label>
                        <select class="form-select" id="dropdown" required style="border: 2px solid #ccc; border-radius: 10px; box-shadow: none; transition: border-color 0.3s ease;" name="field">
                            <option value="" disabled selected>Select an option</option>
                            <option value="Websites,IT & Software">Websites,IT & Software</option>
                            <option value="Business, Consulting">Business, Consulting</option>
                            <option value="Writing & Content">Writing & Content</option>
                            <option value="Video Editing & Animation">Video Editing & Animation</option>
                            <option value="Design, Media & Architecture">Design, Media & Architecture</option>
                            <option value="Graphic Design & UX/UI Design">Graphic Design & UX/UI Design</option>
                            <option value="Data Entry & Admin">Data Entry & Admin</option>
                            <option value="Engineering & Science">Engineering & Science</option>
                            <option value="Information Technology">Information Technology</option>
                            <option value="Sales & Marketing">Sales & Marketing</option>
                            <option value="Business, Accounting">Business, Accounting</option>
                            <option value="Media & The Internet">Media & The Internet</option>
                        </select>
                    </div>

                    <div class="form-group mb-3">
                        <label for="contestDescription" style="font-weight: bold;">Contest Description</label>
                        <textarea class="form-control" id="contestDescription" placeholder="Enter a short description of the contest" required style="border: 2px solid #ccc; border-radius: 10px; box-shadow: none; transition: border-color 0.3s ease;" name="Description"></textarea>
                    </div>

                    <!-- Start Date and Due Date in separate columns -->
                    <div class="row">
                        <div class="col-md-6 form-group mb-3">
                            <label for="startDate" style="font-weight: bold;">Start Date</label>
                            <input type="date" class="form-control" id="startDate" required style="border: 2px solid #ccc; border-radius: 10px; box-shadow: none; transition: border-color 0.3s ease;" name="startdate">
                        </div>

                        <div class="col-md-6 form-group mb-3">
                            <label for="dueDate" style="font-weight: bold;">Due Date</label>
                            <input type="date" class="form-control" id="dueDate" required style="border: 2px solid #ccc; border-radius: 10px; box-shadow: none; transition: border-color 0.3s ease;" name="duedate">
                        </div>
                    </div>

                    <div class="form-group mb-3">
                        <label for="prize" style="font-weight: bold;">Prize</label>
                        <input type="number" class="form-control" id="prize" placeholder="Enter Prize Amount" required style="border: 2px solid #ccc; border-radius: 10px; box-shadow: none; transition: border-color 0.3s ease;" name="prize">
                    </div>

                    <div class="form-group mb-3">
                        <label for="entryFee" style="font-weight: bold;">Entry Fee (if any)</label>
                        <input type="number" class="form-control" id="entryFee" placeholder="Enter Entry Fee (0 if no fee)" required style="border: 2px solid #ccc; border-radius: 10px; box-shadow: none; transition: border-color 0.3s ease;" name="entryfee">
                    </div>

                    <div class="form-group mb-3">
                        <label for="contestType" style="font-weight: bold;">Contest Type</label>
                        <select class="form-select" id="contestType" required style="border: 2px solid #ccc; border-radius: 10px; box-shadow: none; transition: border-color 0.3s ease;" name="contesttype">
                            <option value="" disabled selected>Select Contest Type</option>
                            <option value="Open">Open</option>
                            <option value="Invite-Only">Invite-Only</option>
                        </select>
                    </div>

                    <div class="text-center" style="margin-top: 20px;">
                        <button type="submit" class="btn btn-custom" style="background-color: #5c6bc0; color: white; border-radius: 25px; padding: 10px 25px; transition: background-color 0.3s;" name="btn">Submit</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal for Success -->
    <div class="modal fade" id="successModal" tabindex="-1" aria-labelledby="successModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content" style="border-radius: 20px; background: linear-gradient(135deg, #a0c4ff, #f0f7ff); border: none; box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1); color: #333;">
                <div class="modal-header" style="border-bottom: 2px solid #fff;">
                    <h5 class="modal-title" id="successModalLabel" style="font-size: 1.5rem; font-weight: bold; color: #333;">Contest Hosted Successfully</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body" style="font-size: 1.1rem; text-align: center; padding: 30px;">
                    Your contest has been successfully posted! Participants will start entering soon.
                </div>
                <div class="modal-footer" style="border-top: 2px solid #fff; text-align: center;">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" style="background-color: #fff; color: #5c6bc0; border-radius: 30px; border: none; padding: 10px 20px;">Close</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>

    <script>
    // Function to show success modal after form submission
    document.getElementById("contestForm").addEventListener("submit", function(event) {
        event.preventDefault();  // Prevent actual form submission (for demo purposes)
        
        // Your form submission logic goes here (e.g., send form data to the server)

        // Show the success modal
        var myModal = new bootstrap.Modal(document.getElementById('successModal'));
        myModal.show();
    });
</script>

  </body>
</html>
