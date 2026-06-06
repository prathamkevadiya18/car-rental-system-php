<?php
if(isset($_POST['emailsubscibe']))
{
$subscriberemail=$_POST['subscriberemail'];
$sql ="SELECT SubscriberEmail FROM tblsubscribers WHERE SubscriberEmail=:subscriberemail";
$query= $dbh -> prepare($sql);
$query-> bindParam(':subscriberemail', $subscriberemail, PDO::PARAM_STR);
$query-> execute();
$results = $query -> fetchAll(PDO::FETCH_OBJ);
$cnt=1;
if($query -> rowCount() > 0)
{
echo "<script>alert('Already Subscribed.');</script>";
}
else{
$sql="INSERT INTO  tblsubscribers(SubscriberEmail) VALUES(:subscriberemail)";
$query = $dbh->prepare($sql);
$query->bindParam(':subscriberemail',$subscriberemail,PDO::PARAM_STR);
$query->execute();
$lastInsertId = $dbh->lastInsertId();
if($lastInsertId)
{
echo "<script>alert('Subscribed successfully.');</script>";
}
else
{
echo "<script>alert('Something went wrong. Please try again');</script>";
}
}
}
?>

<footer>
  <div class="footer-top">
    <div class="container-fluid container >
      <div class="row">

      <div class="col-md-4 row">
          <h6>About Us</h6>
          <ul>
          <li class="col-md-6">About Us</li>
          <li class="col-md-6">Our Cars </li>
            <!-- <li class="col-md-6"><a href="page.php?type=faqs">FAQs</a></li> -->
            <li class="col-md-6">Privacy & Policy</li>
          <li class="col-md-6">Terms And Conditions</li>
              
          </ul>
        </div>

      <div class="col-md-4 col-sm-6">
          <h6>Subscribe Newsletter</h6>
          <div class="newsletter-form">
            <form method="post">
              <div class="form-group">
                <input type="email" name="subscriberemail" class="form-control newsletter-input" required placeholder="Enter Email Address" />
              </div>
              <button type="submit" name="emailsubscibe" class="btn btn-block">Subscribe <span class="angle_arrow"><i class="fa fa-angle-right" aria-hidden="true"></i></span></button>
            </form>
            <p class="subscribed-text">*We send great deals and latest auto news to our subscribed users very week.</p>
          </div>
        </div>

        <div class="col-md-4 col-sm-6">
          <h6>Address</h6>
          <div class="newsletter-form ">
            <a href="https://www.google.com/maps/dir/21.2634109,72.8869927/marvel+trade+center/@21.2382249,72.8692085,14z/data=!3m1!4b1!4m9!4m8!1m1!4e1!1m5!1m1!1s0x3be04f20d7ef9dfd:0xf0ca9d74f5d9a8c1!2m2!1d72.887708!2d21.2147558" target="blank"><p class="wht">Address: G-xyz, Apple Square, Yogi Chowk Rd, Yogichowk, Surat, Gujarat-30000.</p></a>            <p class="color">Mo. +91 95108 55258</p>
            <p class="color">Mo. +91 96018 75024</p>
            <p class="color">Mo. +91 79900 96382</p>
            <a href="mailto:info@example.com"><p class="wht">E-mail: vehiclecenter@gmail.com</p></a>
          </div>
        </div>

        

     

        
      </div>
    </div>
  </div>
  <div class="footer-bottom">
    <div class="container">
      <div class="row">
        <div class="col-md-6 col-md-push-6 text-right">
          <div class="footer_widget">
            <p>Connect With Us:</p>
            <ul>
              <li><a href="https://www.facebook.com/login/" target="blank"><i class="fa fa-facebook-square" aria-hidden="true"></i></a></li>
              <li><a href="https://twitter.com/i/flow/login?input_flow_data=%7B%22requested_variant%22%3A%22eyJsYW5nIjoiZW4ifQ%3D%3D%22%7D" target="blank"><i class="fa fa-twitter-square" aria-hidden="true"></i></a></li>
              <li><a href="https://www.linkedin.com/login" target="blank"><i class="fa fa-linkedin-square" aria-hidden="true"></i></a></li>
              <li><a href="https://myaccount.google.com/?utm_source=sign_in_no_continue&pli=1" target="blank"><i class="fa fa-google-plus-square" aria-hidden="true"></i></a></li>
              <li><a href="https://www.instagram.com/accounts/login/" target="blank"><i class="fa fa-instagram" aria-hidden="true"></i></a></li>
            </ul>
          </div>
        </div>
        <div class="col-md-6 col-md-pull-6">
          <p class="copy-right">Copyright &copy; 2025  Vehicle Center System.
        </div>
      </div>
    </div>
  </div>
</footer>
