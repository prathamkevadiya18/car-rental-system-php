
<header class="navbar-fixed-top">
  <div class="default-header">
    <div class="container-fluid container">
      <div class="row">
        <div class="col-sm-3 col-md-2">
          <div class="logo"> <a href="index.php"><img src="assets/images/logo.png" width="80%" alt="image"/></a> </div>
        </div>
        <div class="col-sm-9 col-md-10">
          <div class="header_info">
            <div class="header_widgets">
              <div class="circle_icon"> <i class="fa fa-envelope" aria-hidden="true"></i> </div>
              <p class="uppercase_text red">For Support Mail us : </p>
              <a href="mailto:info@example.com">vehiclecenter@gmail.com</a>
            </div>
            <div class="header_widgets">
              <div class="circle_icon"> <i class="fa fa-phone" aria-hidden="true"></i> </div>
              <p class="uppercase_text red">Service Helpline Call Us: </p>
              <a href="tel:61-1234-5678-09">+91 9510855258</a> </div>
            <div class="social-follow">
              <ul>
                <li><a href="https://www.facebook.com/login/" target="blank"><i class="fa fa-facebook-square" aria-hidden="true"></i></a></li>
                <li><a href="https://twitter.com/i/flow/login?input_flow_data=%7B%22requested_variant%22%3A%22eyJsYW5nIjoiZW4ifQ%3D%3D%22%7D" target="blank"><i class="fa fa-twitter-square" aria-hidden="true"></i></a></li>
                <li><a href="https://www.linkedin.com/login" target="blank"><i class="fa fa-linkedin-square" aria-hidden="true"></i></a></li>
                <li><a href="https://myaccount.google.com/?utm_source=sign_in_no_continue&pli=1" target="blank"><i class="fa fa-google-plus-square" aria-hidden="true"></i></a></li>
                <li><a href="https://www.instagram.com/accounts/login/" target="blank"><i class="fa fa-instagram" aria-hidden="true"></i></a></li>
              </ul>
            </div>
   <?php   if(strlen($_SESSION['login'])==0)
	{
?>
 <div class="login_btn"> <a href="#loginform" class="btn btn-xs uppercase mr-1" data-toggle="modal" data-dismiss="modal">Login</a><a href="#signupform" class="btn btn-xs uppercase" data-toggle="modal" data-dismiss="modal">Register</a> </div>
<?php }
else{

echo "Welcome To Vehicle Center";
 } ?>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Navigation -->
  <div class="fix">
    <nav id="navigation_bar" class="navbar navbar-default ">
      <div class="container">
        <div class="navbar-header">
          <button id="menu_slide" data-target="#navigation" aria-expanded="false" data-toggle="collapse" class="navbar-toggle collapsed" type="button"> <span class="sr-only">Toggle navigation</span> <span class="icon-bar"></span> <span class="icon-bar"></span> <span class="icon-bar"></span> </button>
        </div>
        <div class="header_wrap">
          <div class="user_login">
            <ul>
              <li class="dropdown"> <a href="#" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><i class="fa fa-user-circle" aria-hidden="true"></i>
  <?php
  $email=$_SESSION['login'];
  $sql ="SELECT FullName FROM tblusers WHERE EmailId=:email ";
  $query= $dbh -> prepare($sql);
  $query-> bindParam(':email', $email, PDO::PARAM_STR);
  $query-> execute();
  $results=$query->fetchAll(PDO::FETCH_OBJ);
  if($query->rowCount() > 0)
  {
  foreach($results as $result)
    {

    echo htmlentities($result->FullName); }}?><i class="fa fa-angle-down" aria-hidden="true"></i></a>
                <ul class="dropdown-menu">
            <?php if($_SESSION['login']){?>
              <li><a href="profile.php">Profile Settings</a></li>
                <li><a href="update-password.php">Update Password</a></li>
              <li><a href="my-booking.php">My Booking</a></li>
              <li><a href="post-testimonial.php">Post a Testimonial</a></li>
            <li><a href="my-testimonials.php">My Testimonial</a></li>
              <li><a href="logout.php">Sign Out</a></li>
              <?php } else { ?>
              <li><a href="#loginform"  data-toggle="modal" data-dismiss="modal">Profile Settings</a></li>
                <li><a href="#loginform"  data-toggle="modal" data-dismiss="modal">Update Password</a></li>
              <li><a href="#loginform"  data-toggle="modal" data-dismiss="modal">My Booking</a></li>
              <li><a href="#loginform"  data-toggle="modal" data-dismiss="modal">Post a Testimonial</a></li>
            <li><a href="#loginform"  data-toggle="modal" data-dismiss="modal">My Testimonial</a></li>
              <li><a href="#loginform"  data-toggle="modal" data-dismiss="modal">Sign Out</a></li>
              <?php } ?>
            </ul>
              </li>
            </ul>
          </div>
          <div class="header_search">
            <div id="search_toggle"><i class="fa fa-search" aria-hidden="true"></i></div>
            <form action="#" method="get" id="header-search-form">
              <input type="text" placeholder="Search..." class="form-control">
              <button type="submit"><i class="fa fa-search" aria-hidden="true"></i></button>
            </form>
          </div>
        </div>
        <div class="collapse navbar-collapse" id="navigation">
          <ul class="nav navbar-nav">
            <li><a href="index.php">Home</a>    </li>

            <li><a href="page.php?type=aboutus">About Us</a></li>
            <li><a href="car-listing.php">Cars  Listing</a>
              <!-- <li><a href="page.php?type=faqs">FAQs</a></li> -->
            <li><a href="contact-us.php">Contact Us</a></li>

          </ul>
        </div>
      </div>
    </nav>
  </div>
  <!-- Navigation end -->

</header>
<div style="height: 167.44px;"></div>