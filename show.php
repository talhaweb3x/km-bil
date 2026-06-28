<?php
include('connect_to_mysql.php') ;
include('session.php');

$locate = "show.php";
$show_type = "";

if (isset($_GET['id'])  && isset($_GET['showt']) ) {
$id = $_GET['id'];
    if($_GET['showt']=="oldnag_details")
    {
        $show_type = "$id - Nags";
        $check = "null";
        $check1 = "null";
        $show_list = "";
$sql = mysqli_query($con, "SELECT n.id Did,a.name NTtitle,n.title NTitleId, u.full_name UName,n.date_time Dtime,n.total_qty TotalQty,n.new_designid NewDesignid,n.design_pic NDesignPic,n.qty_details QtyDetails,n.design_no Dno,n.mill_name Dmill,n.type Dtype,n.quantity DQty,n.meter Dmeter,n.receipt_photo Drecipt FROM was_nags n, was_users u,was_accounts a where n.title = a.id and n.user_id= u.id and n.title = '$id' ");
$productCount = mysqli_num_rows($sql); // count the output amount
if ($productCount > 0) {
    while($row = mysqli_fetch_array($sql)){ 
             $id = $row["Did"];
             $NTitle = $row["NTtitle"];
             $NTitleId = $row["NTitleId"];
             $UFullName = $row["UName"];
             $Date = $row["Dtime"];
             $DesignNo = $row["Dno"];
             $MillName = $row["Dmill"];
             $Meter = $row["Dmeter"];
             $Type = $row["Dtype"];
             $Qty = $row["DQty"];
             $NewDesignid = $row["NewDesignid"];
             $TotalQty = $row["TotalQty"];
             $DesingPic = $row["NDesignPic"];
             $QtyDetails = $row["QtyDetails"];
             $Recipt_Photo = $row["Drecipt"];


           
             if($Qty!=$TotalQty)
             {
              $showQtyDetails = "(".$TotalQty." - ".$QtyDetails.")";

             }else
             {
              $showQtyDetails = "";
             }
               $Story = "<a href='nag_story.php?id=$id&showt=nags' class='text-right btn btn-success glyphicon glyphicon-globe'>History</a>";
             $time = strtotime($Date);
             $DateAndTime = date("d-m-y g:i A", $time);

             $show_list .= "
             <p class='text-right' style='font-size: 15px;'><strong>Date :</strong> $DateAndTime / <strong>Added By :</strong>  $UFullName </p>
                               
                                <div class='col-md-12'>
                                  <blockquote>
                                  <p style='font-size: 15px;'><strong>Nag Package Title # :</strong> <a href='comp_data.php?id=$NTitleId'>  $NTitle </a>   </p>
                                  <p class='text-right'>Already in Stock of This Shop </p>
                                   </blockquote>
                                   </div>
                                  <hr />

                                  <div class='col-md-12'>
                                  <blockquote>
                                  <p style='font-size: 15px;'><strong>Design # :</strong>  $DesignNo   </p>
                                  <p class='text-right'>Already in Stock of This Shop </p>
                                   </blockquote>
                                   </div>
                                  <hr />
                                 
                                  <div class='col-md-12'>
                                  <blockquote>
                                  <p style='font-size: 15px;'><strong>Mill Name :</strong>  $MillName </p>
                                  <p></p>
                                   </blockquote>
                                   </div>

                                   <hr />

                                   <div class='col-md-4'>
                                  <blockquote>
                                  <p style='font-size: 15px;'><strong>Meter :</strong> $Meter  </p>
                                  <p></p>
                                   </blockquote>
                                   </div>
                                   <div class='col-md-4'>
                                  <blockquote>
                                  <p style='font-size: 15px;'><strong>Quantity :</strong>  $Qty $showQtyDetails </p>
                                  <p></p>
                                   </blockquote>
                                   </div>
                                   <div class='col-md-4'>
                                  <blockquote>
                                  <p style='font-size: 15px;'><strong>Type :</strong>  $Type  </p>
                                  <p></p>
                                   </blockquote>
                                   </div>

                                   <hr />

                                    <div class='col-md-6'>
                                    <blockquote><a href='uploads/nags/$Recipt_Photo' target='_blank' title='Recipt Photo' >
                                  <img width='100%' src='uploads/nags/$Recipt_Photo'>
                                  </a>
                                   </blockquote>
                                   </div>
                                    <li class='divider'></li> <hr />";
    }
} else {
    $show_list = "You have no Nags in Store Yet Please Add One";
}
    } else if($_GET['showt']=="nags")
    {
      if($UType == 2)
      {
        header("Location: no_access.php?error=Dont have access to view this ");
      }
        $show_type = "nags";
        $show_list = "";
        $details_list = "";
$sql = mysqli_query($con, "SELECT n.id Did, u.full_name UName,n.date_time Dtime,n.total_qty TotalQty,n.design_pic NDesignPic,n.brand_pic NDesignBrandPic,n.old_designno OldDesignNo,n.qty_details QtyDetails,n.design_no Dno,a.name Dmill,a.id MillId,n.notes Dnote,n.type Dtype,n.quantity DQty,n.meter Dmeter,n.receipt_photo Drecipt FROM was_package n, was_users u, was_accounts a where n.mill_name=a.id and n.user_id= u.id and n.id = '$id' ");
$productCount = mysqli_num_rows($sql); // count the output amount
if ($productCount > 0) {
    while($row = mysqli_fetch_array($sql)){ 
             $id = $row["Did"];
             $UFullName = $row["UName"];
             $Date = $row["Dtime"];
             $DesignNo = $row["Dno"];
             $MillName = $row["Dmill"];
             $MillId = $row["MillId"];
             $Meter = $row["Dmeter"];
             $OldDesignNo = $row["OldDesignNo"];
             $Type = $row["Dtype"];
             $Qty = $row["DQty"];
             $TotalQty = $row["TotalQty"];
             $DesingPic = $row["NDesignPic"];
             $BrandPic = $row["NDesignBrandPic"];
             $QtyDetails = $row["QtyDetails"];
             $Recipt_Photo = $row["Drecipt"];
             $NagNotes = $row["Dnote"];

             if($Qty!=$TotalQty)
             {
              $showQtyDetails = "(".$TotalQty." - ".$QtyDetails.")";

             }else
             {
              $showQtyDetails = "";
             }

$sql = mysqli_query($con, "SELECT * from was_package_details p where  p.nag_id = '$id' ORDER BY p.id DESC");
$productCount = mysqli_num_rows($sql); // count the output amount
if ($productCount > 0) {
    while($row = mysqli_fetch_array($sql)){ 
             $details_id = $row["id"];
             $PDetails = $row["details"];
             $PslipId = $row["slip_id"];
             $PSlipType = $row["slip_type"];
             $PslipFrom = $row["slip_from"];

             
              $details_list .= " <p>   - $PDetails </p> <p> Slip# : <a href='show.php?id=$PslipId&showt=$PslipFrom' ><strong>S-$PslipId | $PSlipType </strong></a>--</p> <hr/>";

           }
         }

          $sql = mysqli_query($con, "SELECT * FROM was_read_package n where n.id = '$id' ");
$productCount = mysqli_num_rows($sql); // count the output amount
if ($productCount > 0) {
    while($row = mysqli_fetch_array($sql)){ 
             $PackingQty = $row["quantity"];

           }
         }else
         {
          $PackingQty=0;
         }

       



               $Story = "<a href='nag_story.php?id=$id&showt=nags' class='text-right btn btn-success glyphicon glyphicon-globe'>History</a>";
             $time = strtotime($Date);
$DateAndTime = date("d-m-y g:i A", $time);
             $show_list .= "
             <p class='text-right' style='font-size: 15px;'><strong>Date :</strong> $DateAndTime / <strong>Added By :</strong>  $UFullName </p>
                               <div class='row'>
                                <div class='col-md-12'>
                                  <blockquote>
                                  <p style='font-size: 15px;'><strong>Design # :</strong>  $DesignNo  </p>
                                  <p class='text-right hidden-print'>$Story</p>
                                   </blockquote>
                                   </div>
                                  <hr />
                                 
                                  <div class='col-md-12'>
                                  <blockquote>
                                  <p style='font-size: 15px;'><strong>Mill Name :</strong> <a href='comp_data.php?id=$MillId'> $MillName </a></p>
                                  <p></p>
                                   </blockquote>
                                   </div>

                                   <hr />

                                   <div class='col-md-4'>
                                  <blockquote>
                                  <p style='font-size: 15px;'><strong>Meter :</strong> $Meter  </p>
                                  <p></p>
                                   </blockquote>
                                   </div>
                                   <div class='col-md-4'>
                                  <blockquote>
                                  <p style='font-size: 15px;'><strong>Quantity :</strong>   $Qty  pieces is Available from $TotalQty | For Embroidery </p><hr/>
                                  <p style='font-size: 15px;'><strong>Quantity :</strong>   $PackingQty  pieces is Available from $TotalQty | For Packing </p>
                                  <p></p>
                                   </blockquote>
                                   </div>
                                   <div class='col-md-4'>
                                  <blockquote>
                                  <p style='font-size: 15px;'><strong>Type :</strong>  $Type  </p>
                                  <p></p>
                                   </blockquote>
                                   </div>

                                   <hr />
                                   </div>

                                   <div class='row'>

                                   <div class='col-md-12'>
                                   <div class='col-md-6'>
                                  <blockquote>
                                  <p style='font-size: 15px;'><strong>Transaction Of This Nag :</strong> $details_list </p>
                                  <p></p>
                                   </blockquote>
                                   </div>


                                    <hr />

                                   <div class='col-md-6'>
                                  <blockquote>
                                  <p style='font-size: 15px;'><strong>Notes :</strong> $NagNotes  </p>
                                  <p></p>
                                   </blockquote>
                                   </div>
                                  </div>

                                  </div>

                                   <br />

                                    <div class='col-md-4' id='pic' >
                                    <blockquote><a href='uploads/nags/$Recipt_Photo' target='_blank' title='Recipt Photo' >
                                  <img width='100%' src='uploads/nags/$Recipt_Photo'>
                                  </a>
                                   </blockquote>
                                   </div>
                                   <div class='col-md-4'>
                                    <blockquote><a href='uploads/nags/$DesingPic' target='_blank' title='Design Photo' >
                                  <img width='100%' src='uploads/nags/$DesingPic'>
                                  </a>
                                   </blockquote>
                                   </div>
                                   <div class='col-md-4'>
                                    <blockquote><a href='uploads/nags/$BrandPic' target='_blank' title='Brand Photo' >
                                  <img width='100%' src='uploads/nags/$BrandPic'>
                                  </a>
                                   </blockquote>
                                   </div>";
    }
} else {
  
    $show_list = "You have no Nags in Store Yet Please Add One";
}
    } else if($_GET['showt']=="packnags")
    {
      if($UType == 2)
      {
        header("Location: no_access.php?error=Dont have access to view this ");
      }
        $show_type = "packnags";
        $show_list = "";
        $details_list = "";
$sql = mysqli_query($con, "SELECT n.id Did, u.full_name UName,n.date_time Dtime,n.total_qty TotalQty,n.design_pic NDesignPic,n.brand_pic NDesignBrandPic,n.old_designno OldDesignNo,n.qty_details QtyDetails,n.design_no Dno,a.name Dmill,a.id MillId,n.notes Dnote,n.type Dtype,n.quantity DQty,n.meter Dmeter,n.receipt_photo Drecipt FROM was_read_package n, was_users u, was_accounts a where n.mill_name=a.id and n.user_id= u.id and n.id = '$id' ");
$productCount = mysqli_num_rows($sql); // count the output amount
if ($productCount > 0) {
    while($row = mysqli_fetch_array($sql)){ 
             $id = $row["Did"];
             $UFullName = $row["UName"];
             $Date = $row["Dtime"];
             $DesignNo = $row["Dno"];
             $MillName = $row["Dmill"];
             $MillId = $row["MillId"];
             $Meter = $row["Dmeter"];
             $OldDesignNo = $row["OldDesignNo"];
             $Type = $row["Dtype"];
             $Qty = $row["DQty"];
             $TotalQty = $row["TotalQty"];
             $DesingPic = $row["NDesignPic"];
             $BrandPic = $row["NDesignBrandPic"];
             $QtyDetails = $row["QtyDetails"];
             $Recipt_Photo = $row["Drecipt"];
             $NagNotes = $row["Dnote"];

             if($Qty!=$TotalQty)
             {
              $showQtyDetails = "(".$TotalQty." - ".$QtyDetails.")";

             }else
             {
              $showQtyDetails = "";
             }

$sql = mysqli_query($con, "SELECT * from was_package_details p where  p.nag_id = '$id' ORDER BY p.id DESC");
$productCount = mysqli_num_rows($sql); // count the output amount
if ($productCount > 0) {
    while($row = mysqli_fetch_array($sql)){ 
             $details_id = $row["id"];
             $PDetails = $row["details"];
             $PslipId = $row["slip_id"];
             $PSlipType = $row["slip_type"];
             $PslipFrom = $row["slip_from"];

             
              $details_list .= " <p>   - $PDetails </p> <p> Slip# : <a href='show.php?id=$PslipId&showt=$PslipFrom' ><strong>S-$PslipId | $PSlipType </strong></a>--</p> <hr/>";

           }
         }

          $sql = mysqli_query($con, "SELECT * FROM was_package n where n.id = '$id' ");
$productCount = mysqli_num_rows($sql); // count the output amount
if ($productCount > 0) {
    while($row = mysqli_fetch_array($sql)){ 
             $PackingQty = $row["quantity"];

           }
         }else
         {
          $PackingQty=0;
         }

       



               $Story = "<a href='nag_story.php?id=$id&showt=nags' class='text-right btn btn-success glyphicon glyphicon-globe'>History</a>";
             $time = strtotime($Date);
$DateAndTime = date("d-m-y g:i A", $time);
             $show_list .= "
             <p class='text-right' style='font-size: 15px;'><strong>Date :</strong> $DateAndTime / <strong>Added By :</strong>  $UFullName </p>
                               <div class='row'>
                                <div class='col-md-12'>
                                  <blockquote>
                                  <p style='font-size: 15px;'><strong>Design # :</strong>  $DesignNo  </p>
                                  <p class='text-right hidden-print'>$Story</p>
                                   </blockquote>
                                   </div>
                                  <hr />
                                 
                                  <div class='col-md-12'>
                                  <blockquote>
                                  <p style='font-size: 15px;'><strong>Mill Name :</strong> <a href='comp_data.php?id=$MillId'> $MillName </a></p>
                                  <p></p>
                                   </blockquote>
                                   </div>

                                   <hr />

                                   <div class='col-md-4'>
                                  <blockquote>
                                  <p style='font-size: 15px;'><strong>Meter :</strong> $Meter  </p>
                                  <p></p>
                                   </blockquote>
                                   </div>
                                   <div class='col-md-4'>
                                  <blockquote>
                                  <p style='font-size: 15px;'><strong>Quantity :</strong>   $Qty  pieces is Available from $TotalQty | For Packing  </p><hr/>
                                  <p style='font-size: 15px;'><strong>Quantity :</strong>   $PackingQty  pieces is Available from $TotalQty | For Embroidery </p>
                                  <p></p>
                                   </blockquote>
                                   </div>
                                   <div class='col-md-4'>
                                  <blockquote>
                                  <p style='font-size: 15px;'><strong>Type :</strong>  $Type  </p>
                                  <p></p>
                                   </blockquote>
                                   </div>

                                   <hr />
                                   </div>

                                   <div class='row'>

                                   <div class='col-md-12'>
                                   <div class='col-md-6'>
                                  <blockquote>
                                  <p style='font-size: 15px;'><strong>Transaction Of This Nag :</strong> $details_list </p>
                                  <p></p>
                                   </blockquote>
                                   </div>


                                    <hr />

                                   <div class='col-md-6'>
                                  <blockquote>
                                  <p style='font-size: 15px;'><strong>Notes :</strong> $NagNotes  </p>
                                  <p></p>
                                   </blockquote>
                                   </div>
                                  </div>

                                  </div>

                                   <br />

                                    <div class='col-md-4'>
                                    <blockquote><a href='uploads/nags/$Recipt_Photo' target='_blank' title='Recipt Photo' >
                                  <img width='100%' src='uploads/nags/$Recipt_Photo'>
                                  </a>
                                   </blockquote>
                                   </div>
                                   <div class='col-md-4'>
                                    <blockquote><a href='uploads/nags/$DesingPic' target='_blank' title='Design Photo' >
                                  <img width='100%' src='uploads/nags/$DesingPic'>
                                  </a>
                                   </blockquote>
                                   </div>
                                   <div class='col-md-4'>
                                    <blockquote><a href='uploads/nags/$BrandPic' target='_blank' title='Brand Photo' >
                                  <img width='100%' src='uploads/nags/$BrandPic'>
                                  </a>
                                   </blockquote>
                                   </div>";
    }
} else {
  
    $show_list = "You have no Nags in Store Yet Please Add One";
}
    }else if($_GET['showt']=="oldNags")
    {
        $show_type = "oldNags";
        $show_list = "";
$sql = mysqli_query($con, "SELECT n.id Did,n.title NTtitle, u.full_name UName,n.date_time Dtime,n.total_qty TotalQty,n.new_designid NewDesignid,n.design_pic NDesignPic,n.qty_details QtyDetails,n.design_no Dno,n.mill_name Dmill,n.type Dtype,n.quantity DQty,n.meter Dmeter,n.receipt_photo Drecipt FROM was_nags n, was_users u where n.user_id= u.id and n.id = '$id' ");
$productCount = mysqli_num_rows($sql); // count the output amount
if ($productCount > 0) {
    while($row = mysqli_fetch_array($sql)){ 
             $id = $row["Did"];
             $NTitle = $row["NTtitle"];
             $UFullName = $row["UName"];
             $Date = $row["Dtime"];
             $DesignNo = $row["Dno"];
             $MillName = $row["Dmill"];
             $Meter = $row["Dmeter"];
             $Type = $row["Dtype"];
             $Qty = $row["DQty"];
             $NewDesignid = $row["NewDesignid"];
             $TotalQty = $row["TotalQty"];
             $DesingPic = $row["NDesignPic"];
             $QtyDetails = $row["QtyDetails"];
             $Recipt_Photo = $row["Drecipt"];


           
             if($Qty!=$TotalQty)
             {
              $showQtyDetails = "(".$TotalQty." - ".$QtyDetails.")";

             }else
             {
              $showQtyDetails = "";
             }
               $Story = "<a href='nag_story.php?id=$id&showt=nags' class='text-right btn btn-success glyphicon glyphicon-globe'>History</a>";
             $time = strtotime($Date);
$DateAndTime = date("d-m-y g:i A", $time);
             $show_list .= "
             <p class='text-right' style='font-size: 15px;'><strong>Date :</strong> $DateAndTime / <strong>Added By :</strong>  $UFullName </p>
                               
                                <div class='col-md-12'>
                                  <blockquote>
                                  <p style='font-size: 15px;'><strong>Nag Package Title # :</strong>  $NTitle   </p>
                                  <p class='text-right'>Already in Stock of This Shop </p>
                                   </blockquote>
                                   </div>
                                  <hr />

                                  <div class='col-md-12'>
                                  <blockquote>
                                  <p style='font-size: 15px;'><strong>Design # :</strong>  $DesignNo   </p>
                                  <p class='text-right'>Already in Stock of This Shop </p>
                                   </blockquote>
                                   </div>
                                  <hr />
                                 
                                  <div class='col-md-12'>
                                  <blockquote>
                                  <p style='font-size: 15px;'><strong>Mill Name :</strong>  $MillName </p>
                                  <p></p>
                                   </blockquote>
                                   </div>

                                   <hr />

                                   <div class='col-md-4'>
                                  <blockquote>
                                  <p style='font-size: 15px;'><strong>Meter :</strong> $Meter  </p>
                                  <p></p>
                                   </blockquote>
                                   </div>
                                   <div class='col-md-4'>
                                  <blockquote>
                                  <p style='font-size: 15px;'><strong>Quantity :</strong>  $Qty $showQtyDetails </p>
                                  <p></p>
                                   </blockquote>
                                   </div>
                                   <div class='col-md-4'>
                                  <blockquote>
                                  <p style='font-size: 15px;'><strong>Type :</strong>  $Type  </p>
                                  <p></p>
                                   </blockquote>
                                   </div>

                                   <hr />

                                    <div class='col-md-6'>
                                    <blockquote><a href='uploads/nags/$Recipt_Photo' target='_blank' title='Recipt Photo' >
                                  <img width='100%' src='uploads/nags/$Recipt_Photo'>
                                  </a>
                                   </blockquote>
                                   </div>
                                   <div class='col-md-6'>
                                    <blockquote><a href='uploads/nags/$DesingPic' target='_blank' title='Design Photo' >
                                  <img width='100%' src='uploads/nags/$DesingPic'>
                                  </a>
                                   </blockquote>
                                   </div>";
    }
} else {
    $show_list = "You have no Nags in Store Yet Please Add One";
}
    }
     else if($_GET['showt']=="slips")
    {
        $show_type = "slips";
        $show_list = "";
    $sql = mysqli_query($con, "SELECT s.id Sid,s.shortage_qty SshortageQty, s.slip SSlip,s.date_time Stime,s.slip_type SslipType,s.reciever_name Srec_name,s.app_by Sapprove_by,s.piece_qty SPiece_qty,s.send_to SsendTo,s.sendto_name SsendToName,s.slip_status Sslip_status,s.slip_photo SslipPhoto,s.user_photo SUserPhoto, u.full_name UName,n.id Nid, n.design_no Dno  FROM was_slips s, was_users u, was_package n where s.user_id= u.id and s.nag_id = n.id and s.id = '$id' ");

$productCount = mysqli_num_rows($sql); // count the output amount
if ($productCount > 0) {
    while($row = mysqli_fetch_array($sql)){ 
             $id = $row["Sid"];
             $ENagid = $row["Nid"];
             $UFullName = $row["UName"];
             $Date = $row["Stime"];
             $DesignNo = $row["Dno"];
             $Slip = $row["SSlip"];
             $Type = $row["SslipType"];
             $Approved_By = $row["Sapprove_by"];
             $RecieverName = $row["Srec_name"];
             $Qty = $row["SPiece_qty"];
             $Status = $row["Sslip_status"];
             $SlipPhoto = $row["SslipPhoto"];
             $UserPhoto = $row["SUserPhoto"];
             $SendToId= $row["SsendTo"];
             $SendToName = $row["SsendToName"];
             $SshortageQty = $row["SshortageQty"];


             // for slip code of 
             $sql_code = mysqli_query($con, "SELECT * FROM nag_qty_details s where s.slip_id = '$id' and s.slip_for='embroidery' and s.shop_id='$UShop' ");
             $NQDqtyDetails = "0";
             $productCount = mysqli_num_rows($sql_code); // count the output amount
             if ($productCount > 0) {
                 while($row = mysqli_fetch_array($sql_code)){ 
                          $Code = $row["code"];
                          $NQDqtyTotal = $row["qty_total"];
                          $NQDqty = $row["qty"];
                          $NQDqtyLeft = $row["qty_left"];
                          $NQDqtyDetails = $row["qty_details"];
                        }
                      }else
                      {
                        echo "Major problem while getting Slip code please Contact Developer";
                        exit();
                      }
             //

             if($Status == "napprove")
              { 
                $Approved_By = " ";
               $Status = "<a href='slips.php?actionid=$id&type=papproved&start=true' class='text-right btn btn-warning glyphicon glyphicon-ok' >Approve</a> - <a href='slips.php?yesdelete=$id&picidslip=$SlipPhoto&piciduser=$UserPhoto&nagid=$ENagid' class='text-right btn btn-danger glyphicon glyphicon-ok'>Delete</a>";

              }else if($Status=="pnapprove"){
               $Approved_By = " ";
               $Status = "<a href='slips.php?actionid=$id&type=papproved&start=true' class='text-right btn btn-warning glyphicon glyphicon-ok'>Approve</a>";
             }else
             {
                $Approved_By = $Approved_By;
                $Status = "Approved BY";
             }

             if($SshortageQty!=0)
             {
              $shortQTY = $Qty + $SshortageQty;
              $shortage = "<br/> shortage of $SshortageQty Plain Pieces ( Send Back to Godam Total $shortQTY Recieved ) ";
              $shortage .= "<br/> <p class='text-info'> $NQDqtyDetails</p> ";
             }else
             {
               
              if($NQDqtyDetails!="0")
              {
              $shortage = "<br/> ( Total $Qty Recieved (But Send $NQDqtyTotal Piece)) ";
                $shortage .= "<br/> <p class='text-info'> $NQDqtyDetails</p> ";
              }else
              {
                $shortage .= " ";
              }

             }

             $time = strtotime($Date);
$DateAndTime = date("d-m-y g:i A", $time);
             $show_list .= "<p class='text-right' style='font-size: 15px;'><strong>Date :</strong> $DateAndTime / <strong>Added By :</strong>  $UFullName </p>
                                <div class='col-md-3'>
                                  <blockquote>
                                  <p style='font-size: 15px;'><strong>Slip # :</strong> S-$id  </p>
                                  <p></p>
                                   </blockquote>
                                   </div>

                                 <div class='col-md-3'>
                                  <blockquote>
                                  <p style='font-size: 15px;'><strong>Design # :</strong><a href='show.php?id=$ENagid&showt=nags' >$DesignNo/$Code </a> </p>
                                  <p></p>
                                   </blockquote>
                                   </div>
                                   <div class='col-md-3'>
                                  <blockquote>
                                  <p style='font-size: 15px;'><strong>Reciever Name :</strong> $RecieverName</p>
                                  <p></p>
                                   </blockquote>
                                   </div>
                                   <div class='col-md-3'>
                                  <blockquote>
                                  <p style='font-size: 15px;'><strong>Slip Status :</strong>  $Status   $Approved_By </p>
                                  <p></p>
                                   </blockquote>
                                   </div>

                                   <hr />

                                  <div class='col-md-4'>
                                  <blockquote>
                                  <p style='font-size: 15px;'><strong>Slip Type :</strong> $Slip - $Type </p>
                                  <p></p>
                                   </blockquote>
                                   </div>

                                   <div class='col-md-4'>
                                  <blockquote>
                                  <p style='font-size: 15px;'><strong>Company Name :</strong> <a href='comp_data.php?id=$SendToId'>$SendToName </a></p>
                                  <p></p>
                                   </blockquote>
                                   </div>

                              <div class='row'>
                                    <div class='col-md-4'>
                                  <blockquote>
                                  <p style='font-size: 15px;'><strong>Piece Quantity :</strong> $Qty $shortage</p>
                                  <p></p>
                                   </blockquote>
                                   </div>


                                    <div class='col-md-6 hidden-print'>
                                    <blockquote>
                                    <p><strong> Slip Photo : </strong> </p>
                                 <p><a href='uploads/slips/$SlipPhoto' target='_blank' title='Slip Photo' ><img width='100%' src='uploads/slips/$SlipPhoto'></a></p>
                                  
                                   </blockquote>
                                   </div>
                                   <div class='col-md-6 hidden-print'>
                                    <blockquote>
                                    <p> <strong>User Photo :</strong> </p>
                                <p><a href='uploads/slips/$UserPhoto' target='_blank' title='User Photo' >
                                  <img width='100%' src='uploads/slips/$UserPhoto'>
                                 </a> </p>
                                  
                                   </blockquote>


                                   </div>
                              </div>";
    }
} else {
    $show_list = "You have no Slips in Store Yet Please Add One";
}
    }else if($_GET['showt']=="packing_slips")
    {
        $show_type = "packing_slips";
        $show_list = "";
    $sql = mysqli_query($con, "SELECT s.id Sid,s.shortage_qty SshortageQty, s.slip SSlip,s.date_time Stime,s.slip_type SslipType,s.reciever_name Srec_name,s.app_by Sapprove_by,s.piece_qty SPiece_qty,s.send_to SsendTo,s.sendto_name SsendToName,s.slip_status Sslip_status,s.slip_photo SslipPhoto,s.user_photo SUserPhoto, u.full_name UName,n.id nid, n.design_no Dno  FROM was_packing_slips s, was_users u, was_read_package n where s.user_id= u.id and s.nag_id = n.id and s.id = '$id' ");

$productCount = mysqli_num_rows($sql); // count the output amount
if ($productCount > 0) {
    while($row = mysqli_fetch_array($sql)){ 
             $id = $row["Sid"];
             $ENagid = $row["nid"];
             $UFullName = $row["UName"];
             $Date = $row["Stime"];
             $DesignNo = $row["Dno"];
             $Slip = $row["SSlip"];
             $Type = $row["SslipType"];
             $Approved_By = $row["Sapprove_by"];
             $RecieverName = $row["Srec_name"];
             $Qty = $row["SPiece_qty"];
             $Status = $row["Sslip_status"];
             $SlipPhoto = $row["SslipPhoto"];
             $UserPhoto = $row["SUserPhoto"];
             $SendTo = $row["SsendTo"];

             $SendToName = $row["SsendToName"];
             $SshortageQty = $row["SshortageQty"];
 // for slip code of 
             $sql_code = mysqli_query($con, "SELECT * FROM nag_qty_details s where s.slip_id = '$id' and s.slip_for='packing' and s.shop_id='$UShop' ");
             $NQDqtyDetails = "0";
             $productCount = mysqli_num_rows($sql_code); // count the output amount
             if ($productCount > 0) {
                 while($row = mysqli_fetch_array($sql_code)){ 
                          $Code = $row["code"];
                          $NQDqtyTotal = $row["qty_total"];
                          $NQDqty = $row["qty"];
                          $NQDqtyLeft = $row["qty_left"];
                          $NQDqtyDetails = $row["qty_details"];
                        }
                      }else
                      {
                        echo "Major problem while getting Slip code please Contact Developer";
                        exit();
                      }
             //
             if($Status == "napprove")
              { 
                $Approved_By = " ";
               $Status = "<a href='packing_slips.php?actionid=$id&type=papproved&start=true' class='text-right btn btn-warning glyphicon glyphicon-ok'>Approve</a>";
              }else if($Status=="pnapprove"){
               $Approved_By = " ";
               $Status = "<a href='packing_slips.php?actionid=$id&type=papproved&recievestatus=notok&start=true' class='text-right btn btn-warning glyphicon glyphicon-ok'>Approve</a>";
             }else
             {
                $Approved_By = $Approved_By;
                $Status = "Approved BY";
             }

             if($SshortageQty!=0)
             {
              $shortQTY = $Qty + $SshortageQty;
              $shortage = "<br/> shortage of $SshortageQty Plain Pieces ( Send Back to Godam Total $shortQTY Recieved ) ";
              $shortage .= "<br/> <p class='text-info'> $NQDqtyDetails</p> ";
             }else
             {
               
              if($NQDqtyDetails!="0")
              {
              $shortage = "<br/> ( Total $Qty Recieved (But Send $NQDqtyTotal Piece)) ";
                $shortage .= "<br/> <p class='text-info'> $NQDqtyDetails</p> ";
              }else
              {
                $shortage .= " ";
              }

             }

             $time = strtotime($Date);
$DateAndTime = date("d-m-y g:i A", $time);
             $show_list .= "<p class='text-right' style='font-size: 15px;'><strong>Date :</strong> $DateAndTime / <strong>Added By :</strong>  $UFullName </p>
                                <div class='col-md-3'>
                                  <blockquote>
                                  <p style='font-size: 15px;'><strong>Slip # :</strong> S-$id  </p>
                                  <p></p>
                                   </blockquote>
                                   </div>

                                 <div class='col-md-3'>
                                  <blockquote>
                                  <p style='font-size: 15px;'><strong>Design # :</strong><a href='show.php?id=$ENagid&showt=packnags' > $DesignNo/$Code </a> </p>
                                  <p></p>
                                   </blockquote>
                                   </div>
                                   <div class='col-md-3'>
                                  <blockquote>
                                  <p style='font-size: 15px;'><strong>Piece Quantity :</strong> $Qty $shortage</p>
                                  <p></p>
                                   </blockquote>
                                   </div>
                                   <div class='col-md-3'>
                                  <blockquote>
                                  <p style='font-size: 15px;'><strong>Slip Status :</strong>  $Status   $Approved_By </p>
                                  <p></p>
                                   </blockquote>
                                   </div>

                                   <hr />

                                  <div class='col-md-4'>
                                  <blockquote>
                                  <p style='font-size: 15px;'><strong>Slip Type :</strong> $Slip - $Type </p>
                                  <p></p>
                                   </blockquote>
                                   </div>

                                   <div class='col-md-4'>
                                  <blockquote>
                                  <p style='font-size: 15px;'><strong>Company Name :</strong> $SendTo </p>
                                  <p></p>
                                   </blockquote>
                                   </div>

                                    <div class='col-md-4'>
                                  <blockquote>
                                  <p style='font-size: 15px;'><strong>Reciever Name :</strong> $RecieverName</p>
                                  <p></p>
                                   </blockquote>
                                   </div>

                                   <hr />

                                   
                                    <div class='col-md-6 hidden-print'>
                                    <blockquote>
                                    <p><strong> Slip Photo : </strong> </p>
                                 <p><a href='uploads/packing_slips/$SlipPhoto' target='_blank' title='Slip Photo' ><img width='100%' src='uploads/packing_slips/$SlipPhoto'></a></p>
                                  
                                   </blockquote>
                                   </div>
                                   <div class='col-md-6 hidden-print'>
                                    <blockquote>
                                    <p> <strong>User Photo :</strong> </p>
                                <p><a href='uploads/packing_slips/$UserPhoto' target='_blank' title='User Photo' >
                                  <img width='100%' src='uploads/packing_slips/$UserPhoto'>
                                 </a> </p>
                                  
                                   </blockquote>
                                   </div>";
    }
} else {
    $show_list = "You have no Slips in Store Yet Please Add One";
}
    }else if($_GET['showt']=="shop")
    {
        $show_type = "slips";
         $show_list = "";
    $sql = mysqli_query($con, "SELECT * from was_shops where id='$id'");

$productCount = mysqli_num_rows($sql); // count the output amount
if ($productCount > 0) {
    while($row = mysqli_fetch_array($sql)){ 
             $Sid = $row["id"];
             $ShopName = $row["name"];
             $ShopDetails = $row["details"];
             $Date = $row["date_time"];
             $time = strtotime($Date);
             $DateAndTime = date("d-m-y g:i A", $time);


 //
                      $users_list = "";
    $sqlusers = mysqli_query($con, "SELECT * from was_users where shop='$Sid'");

$productCount1 = mysqli_num_rows($sqlusers); // count the output amount
if ($productCount1 > 0) {
    while($row1 = mysqli_fetch_array($sqlusers)){ 
                     $UFullName= $row1['full_name'];
                     $Uid= $row1['id'];
                     $UPicture = $row1['profile_pic'];
                     $users_list .= " <p><strong>$UFullName </strong> -- <button class='btn btn-danger' onclick='delete_access($Uid)'>Delete </button></p>
                     ";
                 }
             }else{
              $users_list = "Your dont Have Any User in this Shop ";
             } //


             $show_list .= "<p class='text-right' style='font-size: 15px;'><strong>Date :</strong> $DateAndTime  </p>
                                <div class='col-md-12'>
                                  <blockquote>
                                  <p style='font-size: 15px;'><strong>Shop # :</strong>  $Sid  </p>
                                   </blockquote>
                                   </div>
                                  <hr />

                                 <div class='col-md-12'>
                                  <blockquote>
                                  <p style='font-size: 15px;'><strong>Shop Name:</strong> $ShopName  </p>
                                  <p></p>
                                   </blockquote>
                                   </div>

                                   <hr />

                                   <div class='col-md-12'>
                                  <blockquote>
                                  <p style='font-size: 15px;'><strong>Shop Details :</strong> $ShopDetails </p>
                                  <p></p>
                                   </blockquote>
                                   </div>

                                   <hr />

                                   
                                    <div class='col-md-12'>
                                    <blockquote>
                                    <p style='font-size: 15px;'><strong> Users in This Shop : </strong> </p>
                                    $users_list
                                    </blockquote>
                                   </div>
                                  ";
    }

} else {
    $show_list = "You have no Slips in Store Yet Please Add One";
}

    }else if($_GET['showt']=="product")
    {
        $show_type = "product";
         $show_list = "";
    $sql = mysqli_query($con, "SELECT p.id Pid,p.cost_price PCostprice,p.design_no PDno,p.old_designid PoldDid,p.price Pprice,p.meter Pmeter,p.quantity PQty,p.shortage_qty PSQty,p.type Ptype, p.design_pic PDpic,p.notes Pnotes,p.date_time PDateTime, u.full_name UName FROM was_product p, was_users u where p.user_id= u.id and p.id='$id' and p.shop_id='$UShop'");

$productCount = mysqli_num_rows($sql); // count the output amount
if ($productCount > 0) {
    while($row = mysqli_fetch_array($sql)){ 
             $id = $row["Pid"];
             $UFullName = $row["UName"];
             $PDateTime = $row["PDateTime"];
             $PDesignNo = $row["PDno"];
             $PoldDesignid = $row["PoldDid"];
             $Pprice = $row["Pprice"];
             $PCostprice = $row["PCostprice"];
             $Pmeter = $row["Pmeter"];
             $Pquantity = $row["PQty"];
             $PshortageQty = $row["PSQty"];
             $PDesignPic = $row["PDpic"];
             $Pnotes = $row["Pnotes"];
             $PType = $row["Ptype"];
             $time = strtotime($PDateTime);
             $DateAndTime = date("d-m-y g:i A", $time);

             if($PoldDesignid==0)
             {

              $oldDesignidShow = " <div class='col-md-6'>
                                  <blockquote>
                                  <p style='font-size: 15px;'><strong>Ready Made Product</strong> </p>
                                   </blockquote>
                                   </div>";
             }else
             {
              $oldDesignidShow = " <div class='col-md-6'>
                                  <blockquote>
                                  <p style='font-size: 15px;'><strong>Old Design id # :</strong>  <a href='show.php?id=$PoldDesignid&showt=nags' title='_blank'>$PoldDesignid </a>  </p>
                                   </blockquote>
                                   </div>";
             }

             if($PshortageQty>0)
             {
              $ShortQtyShow = "( Shorage Of $PshortageQty Pieces )";
             }else
             {
              $ShortQtyShow = " ";

             }
                     

             $show_list .= "<p class='text-right' style='font-size: 15px;'><strong>Date :</strong> $DateAndTime  </p>
                                   <p class='text-right hidden-print'><a href='nag_story.php?id=$id&showt=product' class='text-right btn btn-success glyphicon glyphicon-globe'>History</a></p>
                                <div class='col-md-6'>
                                  <blockquote>
                                  <p style='font-size: 15px;'><strong>Product # :</strong>  $PDesignNo  </p>
                                   </blockquote>
                                   </div>

                                  $oldDesignidShow 
                                  <hr />

                                 <div class='col-md-4'>
                                  <blockquote>
                                  <p style='font-size: 15px;'><strong>Price:</strong> $Pprice  (PKR)</p>
                                  <p></p>
                                   </blockquote>
                                   </div>
                                   <div class='col-md-4'>
                                  <blockquote>
                                  <p style='font-size: 15px;'><strong>Cost Price :</strong> $PCostprice  (PKR)</p>
                                  <p></p>
                                   </blockquote>
                                   </div>

                                   <div class='col-md-4'>
                                  <blockquote>
                                  <p style='font-size: 15px;'><strong>Meter:</strong> $Pmeter  </p>
                                  <p></p>
                                   </blockquote>
                                   </div>

                                   <div class='col-md-4'>
                                  <blockquote>
                                  <p style='font-size: 15px;'><strong>Quantity :</strong> $Pquantity  $ShortQtyShow</p>
                                  <p></p>
                                   </blockquote>
                                   </div>

                                   <hr />

                                   <div class='col-md-12'>
                                  <blockquote>
                                  <p style='font-size: 15px;'><strong>Note About this Product :</strong> $Pnotes </p>
                                  <p></p>
                                   </blockquote>
                                   </div>

                                   <hr />

                                   
                                    <div class='col-md-6'>
                                    <blockquote>
                                    <p style='font-size: 15px;'><a href='uploads/products/$PDesignPic' Title='Click to View Image' target='_blank' ><img src='uploads/products/$PDesignPic' width='100%' /></a>
                                    </blockquote>
                                   </div>
                                  ";
    }

} else {
    $show_list = "<h1>You Cannot View This Or This Product is not in This Shop </h1>";
}

    }//here second else


}// this is the first else ending
else {
    header("location: 404.php"); 

}


include('header.php');
?>

<style type="text/css">
  .page-horizontal-bar.page-sidebar-fixed.page-header-fixed .page-inner{
padding: 25px 0 50px;
  }
</style>
            <div class="tc page-inner" ">
                <div class="page-title hidden-print">
                    <h3>Details About <? echo $show_type; ?></h3>
                    <div class="page-breadcrumb">
                       
                    </div>
                </div>
                <div id="main-wrapper">
                    <div class="row">
                    <div class="col-md-12">
                            <div class="panel panel-white">
                                <div class="panel-heading">
                                    <h4 class="panel-title hidden-print">Details <? echo $show_type; ?></h4>
                                </div>
                                <div class="panel-body">
                                <!-- Show Code Start -->
<div class="col-md-12">
                                   <button onclick="window.print();" class="btn btn-warning m-b-sm hidden-print"><i class="fa fa-print hidden-print"></i> Print </button>
                                   </div>
                                
                                <? if(isset($show_list))
                                {
                                  echo $show_list;
                                  }  ?>
                                <!-- Show Code Ends -->

      



                                </div>
                            </div>

                            </div>

                            </div>
                       
                        
                    </div><!-- Row -->
                </div><!-- Main Wrapper -->
                <div class="page-footer">
                  <? include("footer.php"); ?>
                </div>
            </div><!-- Page Inner -->
        </main><!-- Page Content -->
        <nav class="cd-nav-container" id="cd-nav">
            <header>
                <h3>Navigation</h3>
                <a href="#0" class="cd-close-nav">Close</a>
            </header>
            <? include("footer_nav.php"); ?>
        </nav>
        <div class="cd-overlay"></div>


         <script type="text/javascript">
                                                function delete_access(del)
                                                {
                                                    var r = confirm("Are you Sure You want To Delete This user Access From This Shop !");
                                                     if (r == true) {
                                                     window.location.href = "user_add.php?updateid="+del;
                                                    } else {
                                                         txt = "You pressed Cancel!";
                                                    }
                                                }
                                                function show_nag(show)
                                                {
                                                    
                                                     window.location.href = "view_nag.php?id="+show;
                                                }
         </script>


        <script src="http://ajax.googleapis.com/ajax/libs/jquery/1.7.1/jquery.min.js"></script>
        

        <!-- Javascripts -->
        <script src="assets/plugins/jquery/jquery-2.1.3.min.js"></script>
        <script src="assets/plugins/jquery-ui/jquery-ui.min.js"></script>
        <script src="assets/plugins/pace-master/pace.min.js"></script>
        <script src="assets/plugins/jquery-blockui/jquery.blockui.js"></script>
        <script src="assets/plugins/bootstrap/js/bootstrap.min.js"></script>
        <script src="assets/plugins/jquery-slimscroll/jquery.slimscroll.min.js"></script>
        <script src="assets/plugins/switchery/switchery.min.js"></script>
        <script src="assets/plugins/uniform/jquery.uniform.min.js"></script>
        <script src="assets/plugins/offcanvasmenueffects/js/classie.js"></script>
        <script src="assets/plugins/offcanvasmenueffects/js/main.js"></script>
        <script src="assets/plugins/waves/waves.min.js"></script>
        <script src="assets/plugins/3d-bold-navigation/js/main.js"></script>

        <script src="assets/plugins/jquery-mockjax-master/jquery.mockjax.js"></script>
        <script src="assets/plugins/moment/moment.js"></script>
        <script src="assets/plugins/datatables/js/jquery.datatables.min.js"></script>
        <script src="assets/plugins/x-editable/bootstrap3-editable/js/bootstrap-editable.js"></script>
        <script src="assets/plugins/bootstrap-datepicker/js/bootstrap-datepicker.js"></script>
        <script src="assets/js/modern.min.js"></script>

        <script src="assets/js/pages/table-data.js"></script>
        
    </body>
</html>