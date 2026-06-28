<?php
include('connect_to_mysql.php') ;
include('session.php');

$locate = "add_packing_slips.php";

// for checking the page if its authenticate for this page or not 
checkPage($locate);
$countNags = 0;
 
$allok = 0;
 

if (isset($_GET['error'])) {
$error = $_GET['error'];
    echo "<script type='text/javascript'>alert('$error!')</script>";

}
if (isset($_GET['show'])) {
$error = $_GET['show'];
    echo "<script type='text/javascript'>alert('$error!')</script>";

}

$showSending = false;
if (isset($_GET['sending'])) {
    $SendingId = $_GET['sending'];
    $showSending=true;
  }
 

$max_id=0;
$all_ok = 0;
$sql = 
$result = mysqli_query($con, "SELECT max(id) ii FROM was_packing_slips");
if (mysqli_num_rows($result) > 0) {
    // output data of each row
    while($row = mysqli_fetch_assoc($result)) {
        $max_id= $row['ii'];
        $max_id++;
    }
} 
if(isset($_GET['getSlipCode']))
{
  echo $max_id;die();
}
/////////////////////

 
$nag_list = "<option value='0'> Select Nag </option>";
$sql_nag = mysqli_query($con, "SELECT * FROM was_read_package where shop_id='$UShop'  ORDER BY date_time desc");
  $productCount = mysqli_num_rows($sql_nag); // count the output amount
if ($productCount > 0) {
    while($row = mysqli_fetch_array($sql_nag)){ 
             $id = $row["id"];
             $DesignNo = $row["design_no"];
             $NagQuantity = $row["quantity"];
             $NagType = $row["type"];
             $ConsatantNagQuantity = $row["total_qty"];

             if($NagQuantity<1)
             {

             $nag_list .= "  <option value='$id@$NagQuantity@$ConsatantNagQuantity@$DesignNo'> $id - $DesignNo ($NagQuantity Pieces) | $NagType<<<<< Not Availabe </option>";
             }else
             {

             $nag_list .= "  <option value='$id@$NagQuantity@$ConsatantNagQuantity@$DesignNo'> $id - $DesignNo ($NagQuantity Pieces) | $NagType</option>";
             }

              

    }
} else {
    $nag_list = "You have no Nags in List";
}
 

 
$comp_list = "<option value='0'> Select Company </option>";
$sql_comp = mysqli_query($con, "SELECT * FROM was_accounts where type='Company-Pack' AND shop_id='$UShop' AND status <> 'inactive' Group by name ORDER BY date_time desc");
$productCount = mysqli_num_rows($sql_comp); // count the output amount
if ($productCount > 0) {
    while($row = mysqli_fetch_array($sql_comp)){ 
             $id = $row["id"];
             $Name = $row["name"];
             $comp_list .= "  <option value='$id@$Name'> $Name  </option>
          
              ";
    }
} else {
   
$comp_list = "<option value='0'> No Company In DataBase </option>";
}
if(isset($_GET['type'])){
  if($_GET['type'] == "send")
  {
    $isTypeSend = true;
  }else
  {
    $isTypeSend = false;
  }
}else {
  echo "no Type ";
  die;
}
include('header.php');
?>
<style type="text/css">
  .form-control1{
    height: 31px;
    width: 100%;
    background: #fff;
    border-radius: 0;
    border: 1px solid #dce1e4;
    box-shadow: none!important;
    font-size: 13px;
    padding: 6px 10px!important;
    transition: all .2s ease-in-out;
  }.form-group{
    padding: 0px !important;
  }
  #divHolders{
    height: 31px;
  }
</style>


<?
 if($isTypeSend)
 {
  include("templates/partial_bulk_send_slips_packing.php");
 }else
 {
  include("templates/partial_bulk_recieve_slips_packing.php");
 }
?>
  </body>
</html>