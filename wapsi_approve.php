<?
include('connect_to_mysql.php') ;
include('session.php');

$locate = 'wapsi_approve.php';

if (isset($_GET['design_id']) && isset($_GET['slip_id'])) {
$AppId = $_GET['design_id']; 
$SlipId = $_GET['slip_id']; 




                   $sql_nagDetails = mysqli_query($con, "SELECT n.wapsi_from WapsiFrom,u.full_name UName,n.date_time Ntime, a.name AccountName,n.design_no NDNo,n.qty NQty,n.slip_id NSlipId,n.type NType,n.status NStatus,n.wapsi_type NWapsiType,n.id Nid,n.send_to NSendTo,n.d_type NDType,n.details Ndetails,n.design_id NDid,nn.design_pic NDesignPic FROM was_wapsi_nags n, was_users u, was_accounts a, was_read_package nn where n.design_id=nn.id and n.send_to=a.id and n.user_id = u.id and (n.design_id='$AppId' or n.slip_id = '$SlipId') and n.status='inactive' and  n.shop_id='$UShop'");
                    $productCount = mysqli_num_rows($sql_nagDetails); // count the output amount
                    if ($productCount > 0) {
                        while($row = mysqli_fetch_array($sql_nagDetails)){ 
                                  $Nid = $row["Nid"];
                                 $id = $Nid;
                                 $NDesignNo = $row["NDNo"];
                                 $NDesignId = $row["NDid"];
                                 $NDType = $row["NDType"];
                                 $NDetails = mysqli_real_escape_string($con,$row["Ndetails"]);
                                 $NDesignPic = $row["NDesignPic"];
                                 $NQty = $row["NQty"];
                                 $NSlipId = $row["NSlipId"];
                                 $NType = $row["NType"];
                                 $NStatus = $row["NStatus"];
                                 $NWapsiType = $row["NWapsiType"]; 
                                 $NSendTo = $row["NSendTo"]; 
                                 $UFullName = $row["AccountName"];
                                 $Date = $row["Ntime"];

                                 $NWapsiFrom = $row["WapsiFrom"];
                                     if($NWapsiFrom=='emb')
                                     {

                                      $NWapsiFrom = "<span style='color:yellow;'>Embroidery</span>";
                                     }else
                                     {
                                      $NWapsiFrom = "<span style='color:red;'>Packing</span>";
                                     }

                                     $sql_addAccountData = "INSERT INTO was_account_details (account_id,name,details,pageno,amount,type,balance, user_id, shop_id, date_time) VALUES('$NSendTo','$UFullName','$NDetails','0','$NQty','cr','0','$uid','$UShop','$Date')";
                               if($con->query($sql_addAccountData)===true)
                               { 
                                echo "$NDetails | $NWapsiFrom <br/> <strong>$UFullName Ky Naam Ho gyee </strong> <hr/>";
                               }else
                               {
                               echo "  Query mein error hey Cannot Approve please contact Developer ".$con->error; exit();
                               }
                              
 
                               }

                               ///
                                
                               $sqlUpdate = "UPDATE was_wapsi_nags set status='active' where slip_id='$SlipId' or design_id='$AppId';";
                               if($con->query($sqlUpdate)===true)
                               {
                                echo "<p style='color: #24c324;font-size: 22px;'><strong> Approved </strong> </p> ";
                               }else
                               {
                                                              echo "Query mein error hey Cannot Approve please contact Developer "; exit();
                               }

                               ///
                             }else
                             {
                              echo "This Wapsi Things are Already Approved please Check Again ";
                             } 

                                            exit();
                 
 



}

if (isset($_GET['id'])) {
$id = $_GET['id'];
////

 
  $nagDetails_list = "";
    $sql_nagDetails = mysqli_query($con, "SELECT n.wapsi_from WapsiFrom,u.full_name UName,n.date_time Ntime, a.name AccountName,n.design_no NDNo,n.qty NQty,n.slip_id NSlipId,n.type NType,n.status NStatus,n.wapsi_type NWapsiType,n.id Nid,n.send_to NSendTo,n.d_type NDType,n.details Ndetails,n.design_id NDid,nn.design_pic NDesignPic FROM was_wapsi_nags n, was_users u, was_accounts a, was_read_package nn where n.design_id=nn.id and n.send_to=a.id and n.user_id = u.id and n.design_id='$id' and n.status='inactive' and n.d_type!='Damage' and n.shop_id='$UShop'");
 
  $productCount = mysqli_num_rows($sql_nagDetails); // count the output amount
if ($productCount > 0) {
    while($row = mysqli_fetch_array($sql_nagDetails)){ 
              $Nid = $row["Nid"];
             $id = $Nid;
             $NDesignNo = $row["NDNo"];
             $NDesignId = $row["NDid"];
             $NDType = $row["NDType"];
             $NDetails = $row["Ndetails"];
             $NDesignPic = $row["NDesignPic"];
             $NQty = $row["NQty"];
             $NSlipId = $row["NSlipId"];
             $NType = $row["NType"];
             $NStatus = $row["NStatus"];
             $NWapsiType = $row["NWapsiType"]; 
             $NSendTo = $row["NSendTo"]; 
             $UFullName = $row["AccountName"];
             $Date = $row["Ntime"];
              
             $time = strtotime($Date);
             $Dt = date("d-m-y g:i A", $time);

             $NWapsiFrom = $row["WapsiFrom"];
             if($NWapsiFrom=='emb')
             {

              $NWapsiFrom = "<span style='color:yellow;'>Embroidery</span>";
             }else
             {
              $NWapsiFrom = "<span style='color:red;>Packing</span>";
             }

             
              $nagDetails_list .= " 
              <div class='row'>
                <div class='col-md-4'>
                 <a href='show.php?id=$NDesignId&showt=nags' target='_blank' title='Click See Nag Details ' class='btn btn-info'> $NDesignNo </a><br/>
                 <a href='uploads/nags/$NDesignPic' target='_blank' title='Click To See The Image ' ><img src='uploads/nags/$NDesignPic' width='30%' /></a>
                </div>
                <div class='col-md-8'>
                 <div class='cold-md-2'> <strong>$NDetails </strong>  <br/> $NWapsiFrom</div>
                 <div class='cold-md-6'> <a href='$locate?design_id=$NDesignId&slip_id=$NSlipId'  title='Click to Approve This' class='btn btn-warning'><i class='fa fa-check-square'></i> Approve </a> </div>
                </div>


              </div>
              <hr/>";
              

    }
} else {
    $nagDetails_list = "You have no Details of Any Wapsi Product Till Now ";
}

}
  // ye if ander wala hey 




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
    <div class="col-md-12">
    <? echo $nagDetails_list; ?>
    </div>
  </div>
</body>
</html>

