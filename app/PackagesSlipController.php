<?php
include('../connect_to_mysql.php') ;
include('../session.php');

$locate = "add_slips.php";

// for checking the page if its authenticate for this page or not 
checkPage($locate);

 
$filterArr = array();
if(isset($_GET['task']) && $_GET['task'] == "AssignTaskAndBulkApprove")
{
  $i=0;
  $SlipsArr = $_POST['slips'];
  while ($i<count($SlipsArr)) {
    $arr = array();
    $arr['slip'] = $SlipsArr[$i];
    $SessArr[] = $arr;
    $i++;
  }
  $_SESSION["packageBulkSlips"] = $SessArr;
  $_SESSION["packageBulkSlipsIndex"] = 0;
  $_SESSION[ "packageBulkSlipsTotalCount"] = count($SessArr);
  echo  "app_nag.php?id=".$SessArr[0]['slip']."&showt=nags";die();
}