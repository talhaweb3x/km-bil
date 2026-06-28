<?
include('connect_to_mysql.php') ;
include('session.php');

if (isset($_GET['id'])) {
$id = $_GET['id'];
////
if (isset($_GET['showt'])) {
$show = $_GET['showt'];
  $id = $_GET['id'];
$nagimage = "null.jpg";
if($show=="nags")
{
  $nagDetails_list = "";
    $sql_nagDetails = mysqli_query($con, "SELECT * FROM was_package p where p.id='$id' and p.shop_id='$UShop' LIMIT 1");
 
  $productCount = mysqli_num_rows($sql_nagDetails); // count the output amount
if ($productCount > 0) {
    while($row = mysqli_fetch_array($sql_nagDetails)){ 
              $id = $row["id"];
             $PDesignNo = $row["design_no"];
             $Pquantity = $row["quantity"];
             $origQty = $row["total_qty"];
             $PDesignPic = $row["design_pic"];

             
              $nagDetails_list .= " <a href='uploads/nags/$PDesignPic' target='_blank'><img src='uploads/nags/$PDesignPic' width='25%' /></a>";
              $NagTotalQty = $origQty;
              $NagLeftQty = $Pquantity;

    }
} else {
             echo "Error: " . json_encode( $sql_nagDetails) . "<br>" . $con->error."<hr/>You have no Details of This products in List";die();
    $nagDetails_list = "You have no Details of This products in List Becuase This is Packing";
}


}else if($show=="product"){
$nagDetails_list = "";
    $sql_nagDetails = mysqli_query($con, "SELECT * FROM was_product p where p.id='$id' and p.quantity > 0 and p.shop_id='$UShop'");
 
  $productCount = mysqli_num_rows($sql_nagDetails); // count the output amount
if ($productCount > 0) {
    while($row = mysqli_fetch_array($sql_nagDetails)){ 
              $id = $row["id"];
             $PDesignNo = $row["design_no"];
             $Pquantity = $row["quantity"];
             $origQty = $row["orig_qty"];
             $PDesignPic = $row["design_pic"];

             
              $nagDetails_list .= " <a href='uploads/products/$PDesignPic' target='_blank'><img src='uploads/products/$PDesignPic' width='35%' /></a>";
              $NagTotalQty = $origQty;
              $NagLeftQty = $Pquantity;

    }
} else {
             // echo "Error: " . $sql_nagDetails . "<br>" . $con->error;
    $nagDetails_list = "You have no Details of This products in List";
}

}else if($show=="wapsi_bill"){
$nagDetails_list = "";
    $sql_nagDetails = mysqli_query($con, "SELECT id,details FROM was_wapsi_nags p where p.id='$id' and p.shop_id='$UShop'");
 
  $productCount = mysqli_num_rows($sql_nagDetails); // count the output amount
if ($productCount > 0) {
    while($row = mysqli_fetch_array($sql_nagDetails)){ 
              $id = $row["id"];
             $PDetails = $row["details"]; 

             
              $nagDetails_list .= " $PDetails";
              echo $nagDetails_list;exit();
              $NagTotalQty = $origQty;
              $NagLeftQty = $Pquantity;

    }
} else {
             echo "Error: " . $sql_nagDetails . "<br>" . $con->error;
    $nagDetails_list = "You have no Details of This products in List";exit();
}

}

}else{
  $show = "null";
//////////////////
$nagimage = "null.jpg";
             $Total_emb = $Total_Packing = $TotalReadForPacking =0;
$nagDetails_list = "";
    $sql_nagDetails = mysqli_query($con, "SELECT * from was_package_details p , was_package n where p.nag_id = n.id and  p.nag_id = '$id' ORDER BY p.id DESC");
 
  $productCount = mysqli_num_rows($sql_nagDetails); // count the output amount
if ($productCount > 0) {
    while($row = mysqli_fetch_array($sql_nagDetails)){ 
              $details_id = $row["id"];
             $PDetails = $row["details"];
             $PslipId = $row["slip_id"];
             $PSlipType = $row["slip_type"];
             $PslipFrom = $row["slip_from"];
             $nagimage = $row["design_pic"];
             $NagTotalQty = $row["total_qty"];
             $NagLeftQty = $row["quantity"];
             if($NagLeftQty<0)
                      {
                        $NagLeftQty=0;
                      }
             
              $nagDetails_list .= " -- $PDetails - Slip# : <a href='show.php?id=$PslipId&showt=$PslipFrom' target='_blank'><strong>S-$PslipId | $PSlipType </strong></a>  <hr/>";

              $result_emb = mysqli_query($con, "SELECT SUM(qty_left) ii FROM nag_qty_details where nag_id='$id' and slip_for='embroidery' and status='active' and shop_id='$UShop'");
              if (mysqli_num_rows($result_emb) > 0) {
                  // output data of each row
                  while($row = mysqli_fetch_assoc($result_emb)) {
                      $Total_emb = $row['ii'];
                      if($Total_emb<0)
                      {
                        $Total_emb=0;
                      }
      
                    }
                  }else
                  {
                      $Total_emb = 0;
                  }

              $result_packing = mysqli_query($con, "SELECT SUM(qty_left) ii FROM nag_qty_details where nag_id='$id' and slip_for='packing' and status='active' and shop_id='$UShop'");
              if (mysqli_num_rows($result_packing) > 0) {
                  // output data of each row
                  while($row = mysqli_fetch_assoc($result_packing)) {
                      $Total_Packing = $row['ii'];
                      if($Total_Packing<0)
                      {
                        $Total_Packing=0;
                      }
                    }
                  }else
                  {
                     $Total_Packing = 0;
                  }

                  $result_ForPacking = mysqli_query($con, "SELECT quantity ii FROM was_read_package where id='$id' and shop_id='$UShop'");
              if (mysqli_num_rows($result_ForPacking) > 0) {
                  // output data of each row
                  while($row = mysqli_fetch_assoc($result_ForPacking)) {
                      $TotalReadForPacking = $row['ii'];
                     
      
                      if($TotalReadForPacking<0)
                      {
                        $TotalReadForPacking=0;
                      }
                    }
                  }else
                  {
                     $TotalReadForPacking = 0;
                  }

    }
} else {
    $nagDetails_list = "You have no Details of This Nag in List";
}

if($nagimage=="null.jpg")
{
    $sql_nagDetails = mysqli_query($con, "SELECT * from was_package n where n.id = '$id' LIMIT 1");
 
  $productCount = mysqli_num_rows($sql_nagDetails); // count the output amount
if ($productCount > 0) {
    while($row = mysqli_fetch_array($sql_nagDetails)){ 
          
             $nagimage = $row["design_pic"];

             $NagTotalQty = $row["total_qty"];
             $NagLeftQty = $row["quantity"];

              
             
             

     }
   } 
}

}// ye if ander wala hey 
}



?>
<html>
<head>
  <link href='http://fonts.googleapis.com/css?family=Open+Sans:400,300,600' rel='stylesheet' type='text/css'>
        <link href="assets/plugins/pace-master/themes/blue/pace-theme-flash.css" rel="stylesheet"/>
        <link href="assets/plugins/uniform/css/uniform.default.min.css" rel="stylesheet"/>
        <link href="assets/plugins/bootstrap/css/bootstrap.min.css" **media="screen"** rel="stylesheet" type="text/css"/>
        <link href="assets/plugins/fontawesome/css/font-awesome.css" rel="stylesheet" type="text/css"/>
        <link href="assets/plugins/line-icons/simple-line-icons.css" rel="stylesheet" type="text/css"/> 
</head>
<body>
  <div class="row">
<div class="col-md-7">
 <? echo $nagDetails_list; ?>
  </div>
<? if($show=="product"||$show=="nags")
{ ?>
   <button type="button" class="btn btn-sm btn-success" >Orignal Quantity of This Nag :  <? echo $NagTotalQty; ?> Pieces</button> | 
 <button type="button" class="btn btn-sm btn-danger" >Left Pieces :  <? echo $NagLeftQty; ?> </button>

<? }else
{ ?>
<div class="col-md-4 text-right">
 
 <button type="button" class="btn btn-sm btn-danger" >From Embroidery :  <? echo $Total_emb; ?> </button>  | 
 <button type="button" class="btn btn-sm btn-danger" >From Packing :  <? echo $Total_Packing; ?> </button> <hr/> 
 <button type="button" class="btn btn-sm btn-success" >Ready For Embroidery :  <? echo $NagLeftQty; ?> Pieces</button> |
 <button type="button" class="btn btn-sm btn-info" >Ready For Packing :  <? echo $TotalReadForPacking; ?> </button> 
 <a  href="uploads/nags/<? echo $nagimage; ?>" target="_blank"><img src="uploads/nags/<? echo $nagimage; ?>" width="50%"></a>
</div>
<? }?>




</div>
</body>
</html>

