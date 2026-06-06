<?php
include('includes/config.php');
session_start();

if (isset($_POST['submit'])) {
  $fullname = $_POST['fullname'];
  $address = $_POST['address'];
  $fromdate = $_POST['fromdate'];
  $todate = $_POST['todate'];
  $message = $_POST['message'];
  // $paymentid = $_POST['paymentid'];
  $useremail = $_SESSION['login'];
  // Payment ID is not used in DB (no payment columns in tblbooking schema)
  $diff = (strtotime($todate) - strtotime($fromdate)) / (60 * 60 * 24);
  $amt = $_POST['amount'] ? $_POST['amount']*$diff  : 0;
  $vhid = $_POST['vhid'];

  $status = 0;
  // Insert booking fields including name and address
  $sql = "INSERT INTO tblbooking(userEmail,FullName,Address,VehicleId,FromDate,ToDate,message,Status) VALUES(:useremail,:fullname,:address,:vhid,:fromdate,:todate,:message,:status)";
  $query = $dbh->prepare($sql);
  $query->bindParam(':useremail', $useremail, PDO::PARAM_STR);
  $query->bindParam(':fullname', $fullname, PDO::PARAM_STR);
  $query->bindParam(':address', $address, PDO::PARAM_STR);
  $query->bindParam(':vhid', $vhid, PDO::PARAM_STR);
  $query->bindParam(':fromdate', $fromdate, PDO::PARAM_STR);
  $query->bindParam(':todate', $todate, PDO::PARAM_STR);
  $query->bindParam(':message', $message, PDO::PARAM_STR);
  $query->bindParam(':status', $status, PDO::PARAM_STR);
  $query->execute();
  $lastInsertId = $dbh->lastInsertId();
  if ($lastInsertId) {
    echo "<script>alert('Booking successful.'); window.location.href='index.php';</script>";
  } else {
    echo "<script>alert('Something went wrong. Please try again');</script>";
  }

}
?>