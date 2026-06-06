<?php
    session_start();

    $_SESSION['paymentID']=$_POST['paymentID'];
    $_SESSION['vhid']=$_POST['vhid'];
    $_SESSION['amount']=$_POST['amount'];

    echo "success";
?>