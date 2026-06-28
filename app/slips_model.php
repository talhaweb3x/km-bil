<?php
include('../connect_to_mysql.php') ;
include('../session.php');

$locate = "slips.php";

// for checking the page if its authenticate for this page or not 
checkPage($locate);
 
 
if(isset($_GET['custom']))
{
    $custom = $_GET['custom'];
    $slips_list = "";
$sql = mysqli_query($con, "SELECT s.id Sid, s.slip SSlip,s.date_time Stime,s.slip_type SslipType,s.user_photo UP,s.slip_photo SP,s.reciever_name Srec_name,s.app_by Sapprove_by,s.piece_qty SPiece_qty,s.sendto_name SsendTo,s.slip_status Sslip_status, u.full_name UName,n.id nid, n.design_no Dno ,n.design_pic DPic FROM was_slips s, was_users u, was_package n where s.user_id= u.id and s.nag_id = n.id and s.slip_status = '$custom' and s.shop_id='$UShop'");
}else if(isset($_GET['filterday']))
{
    $FilterDay = $_GET['filterday'];
    $FilterYear = $_GET['filteryear'];
    $slips_list = "";
$sql = mysqli_query($con, "SELECT s.id Sid, s.slip SSlip,s.date_time Stime,s.slip_type SslipType,s.user_photo UP,s.slip_photo SP,s.reciever_name Srec_name,s.app_by Sapprove_by,s.piece_qty SPiece_qty,s.sendto_name SsendTo,s.slip_status Sslip_status, u.full_name UName,n.id nid, n.design_no Dno,n.design_pic DPic  FROM was_slips s, was_users u, was_package n where s.date_time > DATE_SUB(NOW(), INTERVAL $FilterDay $FilterYear) and s.user_id= u.id and s.nag_id = n.id and s.shop_id='$UShop' ORDER BY s.date_time DESC");
}
else if(isset($_GET['filter']))
{
    $custom = $_GET['filter'];
    $slips_list = "";
$sql = mysqli_query($con, "SELECT s.id Sid, s.slip SSlip,s.date_time Stime,s.slip_type SslipType,s.user_photo UP,s.slip_photo SP,s.reciever_name Srec_name,s.app_by Sapprove_by,s.piece_qty SPiece_qty,s.sendto_name SsendTo,s.slip_status Sslip_status, u.full_name UName,n.id nid, n.design_no Dno ,n.design_pic DPic FROM was_slips s, was_users u, was_package n where s.user_id= u.id and s.nag_id = n.id and s.slip = '$custom' and s.shop_id='$UShop'");
}
else if(isset($_GET['filterbyname']))
{
    $custom = $_GET['filterbyname'];
    $slips_list = "";
$sql = mysqli_query($con, "SELECT s.id Sid, s.slip SSlip,s.date_time Stime,s.slip_type SslipType,s.user_photo UP,s.slip_photo SP,s.reciever_name Srec_name,s.app_by Sapprove_by,s.piece_qty SPiece_qty,s.sendto_name SsendTo,s.slip_status Sslip_status, u.full_name UName,n.id nid, n.design_no Dno,n.design_pic DPic  FROM was_slips s, was_users u, was_package n where s.user_id= u.id and s.nag_id = n.id and s.sendto_name = '$custom' and s.shop_id='$UShop'");
}else if(isset($_GET['start']))
{
   $slips_list = "";
    $sql = mysqli_query($con, "SELECT s.id Sid, s.slip SSlip,s.date_time Stime,s.slip_type SslipType,s.user_photo UP,s.slip_photo SP,s.reciever_name Srec_name,s.app_by Sapprove_by,s.piece_qty SPiece_qty,s.sendto_name SsendTo,s.slip_status Sslip_status, u.full_name UName,n.id nid, n.design_no Dno ,n.design_pic DPic FROM was_slips s, was_users u, was_package n where s.user_id= u.id and s.nag_id = n.id and s.shop_id='$UShop' ORDER BY s.id DESC LIMIT 200");
}
else{

    $slips_list = "";
    $sql = mysqli_query($con, "SELECT s.id Sid, s.slip SSlip,s.date_time Stime,s.slip_type SslipType,s.user_photo UP,s.slip_photo SP,s.reciever_name Srec_name,s.app_by Sapprove_by,s.piece_qty SPiece_qty,s.sendto_name SsendTo,s.slip_status Sslip_status, u.full_name UName,n.id nid, n.design_no Dno ,n.design_pic DPic FROM was_slips s, was_users u, was_package n where s.user_id= u.id and s.nag_id = n.id and s.shop_id='$UShop' ");
  
}
$arr = array();
  $productCount = mysqli_num_rows($sql); // count the output amount
if ($productCount > 0) {
    while($row = mysqli_fetch_array($sql)){ 
              $id = $row["Sid"];
             $UFullName = $row["UName"];
             $NagId = $row["nid"];
             $Date = $row["Stime"];
             $DesignNo = $row["Dno"];
             $DesignPic = $row["DPic"];
             $ApprovedBy = $row["Sapprove_by"];
             $Slip = $row["SSlip"];
             $Type = $row["SslipType"];
             $Qty = $row["SPiece_qty"];
             $SlipPhoto = $row["SP"];
             $UserPhoto = $row["UP"];
             $Status = $row["Sslip_status"];
             $SendTo = $row["SsendTo"];

             $time = strtotime($Date);


             $Dt = date("d-m-y g:i A", $time);
            $slipStatus = ( $Slip=="send")?'Sending Slip ': 'Recieving Slip';
            $checkboxName = ( $Slip=="send")?'ship ': 'shipPack';
            $checkboxStyle = ( $Slip=="send")?' style=" outline: 5px solid #f25656;" ': 'style=" outline: 5px solid #22baa0;"';
             if($Status == 'approved')
             {
                $action = "Cancel";
                $delNag= "";
                $aid = 1;
                $buttonApproval=" ";
             }else if($Status=="napprove"){
                $delNag= "<li><a href='javascript:;' onclick='delete_nag($id);'><i class='fa fa-thumbs-down'></i> Delete</button></a><span class='hide' id='".$id."-user'>".$UserPhoto."</span> <span class='hide' id='".$id."-slip'>".$SlipPhoto."</span> <span class='hide' id='".$id."-nagid'>".$NagId."</span></li>";
                $action = "Approve";
                $aid = 2;
                $buttonApproval = "| <button class='btn btn-warning m-b-sm' onclick='approve_click($id,$aid)' id='appsubmit'><i class='fa fa-check-square'></i> $action</button>  <br/> <span><input type='checkbox' title='$slipStatus' $checkboxStyle class='form-control  pull-right checkbox ".$checkboxName."' name='".$checkboxName."[]' id='$id' value='$id' >   </span>";

             }else if($Status == 'papproved'){
                $action = "Cancell";
                $aid = 11;
                $delNag= "";
                $buttonApproval=" ";

             }else if($Status == 'pnapprove'){
                $delNag= "<li><a href='javascript:;' onclick='delete_nag($id);'><i class='fa fa-thumbs-down'></i> Delete</button></a></li>";
                $action = "Approve";
                $aid = 22;
                $buttonApproval = "| <button class='btn btn-warning m-b-sm' onclick='approve_click($id,$aid)' id='appsubmit'><i class='fa fa-check-square'></i> $action</button>  <br/> <span><input type='checkbox' title='$slipStatus' $checkboxStyle class='form-control  pull-right checkbox ".$checkboxName."' name='".$checkboxName."[]' id='$id' value='$id' >   </span> ";

             }

               $style= "";


 $sqlcheckExpiry = mysqli_query($con, "SELECT * FROM nag_qty_details n  where n.slip_id='$id' and slip_for='embroidery' and n.shop_id='$UShop' ");
  
  $productCount = mysqli_num_rows($sqlcheckExpiry); // count the output amount
if ($productCount > 0) {
    while($row = mysqli_fetch_array($sqlcheckExpiry)){ 
             $ExpStatus = $row["status"];

             if($time < strtotime('-7 day') && $ExpStatus == "active" && $Status == "papproved" && $Slip=="send") {
               $style= "style='background-color: rgb(239, 146, 146);'";
             }else
             {
              $style= "";
             }
           }
         }
$returnArr = array(
                        "1" =>  " <span $style > $id </span>", 
                        "2" => "$Dt  ", 
                        "3" => "<a href='uploads/nags/$DesignPic' class='btn btn-success' title='Click to See Picture' target='_blank'><i class='fa fa-picture-o'></i>S-$id </a> ", 
                        "4" => "$UFullName  ", 
                        "5" => "<a href='show.php?id=$NagId&showt=nags'  target='_blank' class='btn btn-default' title='Click to See Picture' target='_blank'>$DesignNo </a>", 
                        "6" => "$Slip - $Type", 
                        "7" => "$Qty", 
                        "8" => "<a href='comp_data.php?name=$SendTo' class='btn btn-default' target='_blank'>$SendTo</a> ", 
                        "9" => "<div class='btn-group m-b-sm'>
                                            
                                          <button type='button' class='btn btn-primary dropdown-toggle' data-toggle='dropdown' aria-expanded='false'>
                                              <i class='fa fa-gears'></i>  Action <span class='caret'></span>
                                            </button>
                                            <ul class='dropdown-menu' role='menu'>
                                                <li><a href='javascript:;' onclick='show_nag($id);'><i class='fa fa-search'></i>View</a></li>
                                                $delNag
                                                <li><a href='javascript:;' onclick='add_note($id);'><i class='fa fa-file-archive-o'></i> Add Note</button></a></li>
                                                <li class='divider'></li>
                                            </ul>
                                            </div> $buttonApproval  ", 
                    );  
            $arr[] = $returnArr;
    }
} else {
     $returnArr = array(
        "1" => " ", 
        "2" => " ", 
        "3" =>  "Sorry", 
        "4" => " No ", 
        "5" => "Data", 
        "6" => "Found", 
        "7" => $sql, 
        "8" => $con->error, 
    );
    $arr[] = $returnArr;
}


echo json_encode(array("data"=>$arr));
;