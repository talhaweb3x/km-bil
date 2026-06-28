<?php
include('../connect_to_mysql.php') ;
include('../session.php');

$locate = "add_slips.php";

// for checking the page if its authenticate for this page or not 
checkPage($locate);

 
$filterArr = array();
$bulkCode = RandomId();
if(isset($_GET['task']) && $_GET['task'] == "AssignTaskAndBulkApprove")
{
  $i=0;
  $SlipsArr = $_POST['slips'];
  while ($i<count($SlipsArr)) {
    $arr = array();
     $sql = mysqli_query($con, "SELECT s.id AS Sid,n.id NagId , s.piece_qty SPiece_qty FROM was_packing_slips s, was_users u, was_read_package n where s.user_id= u.id and s.nag_id = n.id and s.id = '".$SlipsArr[$i]."' and s.shop_id='$UShop' LIMIT 1");
       $productCount = mysqli_num_rows($sql); // count the output amount
       if ($productCount > 0) {
         while($row = mysqli_fetch_array($sql)){ 
          $id = $row["Sid"];
          $SlipId = $id;
          $EnagId = $row["NagId"];
          $SQty = $row["SPiece_qty"];
        }
      }
    $arr['slip'] = $SlipsArr[$i];
    $arr['status'] = "0";
    $arr['qty'] = $SQty;
    $arr['nagid'] = $EnagId;
    $arr['bulkCode'] = $bulkCode;
    $SessArr[] = $arr;
    $i++;
  } 
  $_SESSION["packingBulkSlips"] = $SessArr;
  $_SESSION["packingBulkSlipsIndex"] = 0;
  $_SESSION["packingBulkSlipsTotalCount"] = count($SessArr);
  echo  "nag_to_product.php?slip=".$SessArr[0]['slip']."&nagid=".$SessArr[0]['nagid']."&qty=".$SessArr[0]['qty']."";die();
}

//-----------------------------------------
$filterArr = array();
if(isset($_GET['type']) && isset($_GET['status']))
{
    $ok=1;
    $SlipsArr = $_POST['slips'];
    $actionType = $_GET['status'];
    $i = 0;
    $slipApprovedArray = array();$totalSlipsQty = 0;$LastSlipCompany = "";
    while ($i<count($SlipsArr)) {
      $actionid = $SlipsArr[$i];
      $i++;
    
    if(isset($_GET['recievestatus']))
    {
    $RecieveStatus = $_GET['recievestatus'];
    }else
    {
    $RecieveStatus = 2;
    }
    $sql = mysqli_query($con, "SELECT s.shortage_qty SShortageQty,s.id Sid, s.slip SSlip,s.date_time Stime,s.slip_type SslipType,s.user_photo UP,n.qty_details NQtyDetails,s.slip_photo SP,s.reciever_name Srec_name,s.app_by Sapprove_by,s.piece_qty SPiece_qty,s.send_to SsendtoId,s.sendto_name SsendTo,s.slip_status Sslip_status,s.oldcode SoldCode, u.full_name UName,n.id NagId, n.quantity NcurrentQty,n.total_qty NtotalQty,n.user_id NUserId,n.shop_id NShopId,n.old_nagtitle Dtitle,n.old_designno DoldDno,n.date_time Dtime,n.design_no Dno,n.mill_name Dmill,n.meter Dmeter,n.price Dprice,n.package_status package_status,n.type Dtype,n.quantity DQty,n.receipt_photo Drecipt,n.design_pic DdesignPic,n.brand_pic DbrandPic,n.notes Dnotes FROM was_packing_slips s, was_users u, was_read_package n where s.user_id= u.id and s.nag_id = n.id and s.id = '$actionid' and s.shop_id='$UShop';");
                   $productCount = mysqli_num_rows($sql); // count the output amount
                 if ($productCount > 0) {
                     while($row = mysqli_fetch_array($sql)){
                              $id = $row["Sid"];
                              $SlipId = $id;
                              $EnagId = $row["NagId"];
                              $ENagDesignNo = $row["Dno"];
                              $UFullName = $row["UName"];
                              $Date = $row["Stime"];
                              $Slip = $row["SSlip"];
                              $Srec_name = $row["Srec_name"];
                              $SsendtoId = $row["SsendtoId"];
                              $Type = $row["SslipType"];
                              $SQty = $row["SPiece_qty"];
                              $NagTotalQuantity = $row["NtotalQty"];
                              $NQtyDetails = $row["NQtyDetails"];
                              $NagCurrentQuantity = $row["NcurrentQty"];
                              $Status = $row["Sslip_status"];
                              $oldCode = $row["SoldCode"];
                              $SSendTo = $row["SsendTo"];
                              $SShortageQty = $row["SShortageQty"];
                              $date = date('Y-m-d H:i:s');
                              $sid = $row["NagId"];
                              $SNagtitle = $row["Dtitle"];
                              $sUserId = $row["NUserId"];
                              $sShopId = $row["NShopId"];
                              $sDesignNo = $row["Dno"];
                              $sOldDesignNo = $row["DoldDno"];
                              $sMillName = $row["Dmill"];
                              $sMeter = $row["Dmeter"];
                              $sType = $row["Dtype"];
                              $sQuantity = $row["DQty"];
                              $sTotalQTY = $row["NtotalQty"];
                              $sPrice = $row["Dprice"];
                              $sReciptPhoto = $row["Drecipt"];
                              $sDesignPic = $row["DdesignPic"];
                              $sBrandPic = $row["DbrandPic"];
                              $sDateTime = $row["Dtime"];
                              $sQtyDetails = $row["NQtyDetails"];
                              $sPackageStatus = $row["package_status"];
                              $sNotes = $row["Dnotes"];

                              $slipApprovedArray[] = array(
                                "slip_no"=>$SlipId,
                                "nag_photo"=>$sDesignPic,
                                "slip"=>$Slip,
                                "slip_type"=>$Type,
                                "nag_id"=>$EnagId,
                                "nag_name"=>$sDesignNo,
                                "rec_name"=>$Srec_name,
                                "piece_qty"=>$SQty,
                                "mill_id"=>$SsendtoId,
                                "mill_name"=>$SSendTo,
                              );
                              $totalSlipsQty += $SQty;
                              $LastSlipCompany = $SSendTo;

                              if($Status=="approved" || $Status=="papproved")
                              {
                                
                                header("Location: $locate?show=Slips is Already Approved");
                                exit();
                              }

                               if($RecieveStatus=="notok" && $Slip == "recieve")
                               {  
                               }
                               else if($RecieveStatus == "ok" && $Slip == "recieve") 
                               {
                                $ok = 1;
                               } 

                              if($Status=="approved" || $Status=="papproved")
                              { 
                                header("Location: $locate?show=Slips is Already Approved");
                              }
                              else
                              {
                                //  for adding company details in there account 
                                $sql = mysqli_query($con, "SELECT * From nag_qty_details where slip_id='$SlipId' and status='inactive' and slip_for='packing' and shop_id='$UShop';");
                                 $productCount = mysqli_num_rows($sql); // count the output amount
                                 if ($productCount > 0) {
                                  while($row = mysqli_fetch_array($sql)){ 
                                    $EUP_id = $row["id"];
                                    $Eup_CompanyId = $row["company_id"];
                                    $Eup_Code = $row["code"];
                                    $Eup_CompanyName = $row["company_name"];
                                    $Eup_QtyTotal = $row["qty_total"];
                                    $EupSlipId = $row["slip_id"];
                                    $Eup_Qty = $row["qty"];
                                    $Eup_QtyLeft = $row["qty_left"];
                                    $Eup_SlipType = $row["slip_type"];
                                    $Eup_SlipFor = $row["slip_for"];

                                    $Edetails = "Slip # <a href='show.php?id=$EupSlipId&showt=packing_slips'>S-$EupSlipId</a> <strong>$Eup_SlipType</strong> Slip to $Eup_CompanyName <br/> <strong> $Eup_Qty </strong> Pieces - $Eup_SlipType - $Eup_SlipFor | <strong>(Design : <a href='show.php?id=$EnagId&showt=nags' target='_blank'> $ENagDesignNo </a>) </strong>";
                                    $Edetails = mysqli_real_escape_string($con,$Edetails);

                                    if($Eup_SlipType=="send")
                                    {
                                      $Etype = "cr";
                                    }else
                                    {
                                      $Etype = "dr";
                                    }

                                    $sql1 = "INSERT INTO was_account_details (account_id,name,details,pageno,amount,type,balance, user_id, shop_id, date_time) VALUES('$Eup_CompanyId','$Eup_CompanyName','$Edetails','0','$Eup_Qty','$Etype','$Eup_QtyLeft','$uid','$UShop','$date')";

                                    if($con->query($sql1)===true){
                                      // echo "Update Done";
                                    }else
                                    {
                                      echo "Error".$sql1.".....".$con->error;;
                                      echo "Theres Problem In Approving Major issue contact your Developer ";exit();
                                    }
                                  }//while
                                }else
                                {
                                  echo "Error: " . $sql . "<br>" . $con->error;
                                }
                                if($Slip=="send")
                                {
                                  $EleftQty = $NagCurrentQuantity - $SQty;

                                  if($NQtyDetails=="null")
                                  {
                                    $detailsForQty = $SQty." (-) Send For ".$Type." to ".$SSendTo."( Code : $Eup_Code)";

                                  }else{

                                   $detailsForQty = $SQty." (-) Send For ".$Type." to ".$SSendTo."( Code : $Eup_Code)";

                                 }


                                }else
                                {// or agr wo recieve hey to 
                                  // agr receive huaa tu us ka purani slip in active kar do 

                                 $sql_nagoldQtyUpdate = "UPDATE nag_qty_details set status='inactive' WHERE id='$oldCode' and slip_for='packing'";
                                  if($con->query($sql_nagoldQtyUpdate)===true){
                                  }else
                                  {
                                    echo " ssss";
                                    exit();
                                  }
                                  if($RecieveStatus == "ok")
                                  {
                                    if($NagCurrentQuantity==0)
                                      {
                                      $EleftQty = $NagCurrentQuantity ;


                                      }else
                                      {
                                      // $EleftQty = $NagCurrentQuantity - $SQty;
                                      $EleftQty = $NagCurrentQuantity;
                                      }
                                      $EconstTotalQty = $NagTotalQuantity - $EleftQty;
                                      if($EconstTotalQty>0)
                                      {
                                        if($NQtyDetails=="null")
                                        {
                                          $detailsForQty = $SQty." <strong> (+) Recieved </strong> left From ".$SSendTo."( Code : $Eup_Code)";
                                        }else{

                                         $detailsForQty = $SQty." <strong> (-)  Send To Shop </strong> for sale After Recieving (+) from (".$SSendTo.")  ";

                                        }

                                       }else {
                                        $detailsForQty= " ";
                                       }
                                       
                                    }else
                                    {
                                      $EleftQty = $NagCurrentQuantity + $SQty;
                                      $EconstTotalQty = $NagTotalQuantity - $EleftQty;
                                      if($EconstTotalQty>0)
                                      {
                                        if($NQtyDetails=="null")
                                        {
                                          $detailsForQty = $SQty." <strong> (+) Recieved </strong> From ".$SSendTo."( Code : $Eup_Code)";

                                        }else{

                                         $detailsForQty = $SQty." <strong> (+) Recieved </strong> From ".$SSendTo."( Code : $Eup_Code)";

                                         }

                                      }else {
                                        $detailsForQty= " ";
                                       }
                                    }
                                }

                              }  // yaha par wo recieve status wala if khatam ho rha 
                          }//while
                 }//iff
              if($ok==1)
              {
                if($EleftQty<1 && $Slip == 'recieve')
                {
                  echo "<script type='text/javascript'>alert('quantity='$EleftQty'<br/>,qty_details='$detailsForQty'!')</script>";

                   $sqlUpdate = "UPDATE was_read_package set quantity='$EleftQty',qty_details='$detailsForQty',package_status='done' where id='$EnagId';";

                }else
                {
                  echo "<script type='text/javascript'>alert('dosry wala quantity='$EleftQty'<br/>,qty_details='$detailsForQty'!')</script>";
                   $sqlUpdate = "UPDATE was_read_package set quantity='$EleftQty',qty_details='$detailsForQty' where id='$EnagId';";

                }
                    $sqldata = "INSERT into was_package_details (nag_id,details,slip_id,slip_type,slip_from,date_time) VALUES ('$EnagId','$detailsForQty','$actionid','$Type','packing_slips','$date')";

                    $sql_nagQtyUpdate = "UPDATE nag_qty_details set status='active' WHERE slip_id='$id' and slip_for='packing'";
                   $con->query($sql_nagQtyUpdate);

                  if($con->query($sqldata)===true && $con->query($sqlUpdate)===true){
                    ///////////// for making a story about nag 
                    $nameForNagSubject = $Slip." <strong>Packing Slip </strong> Approved By <strong>".$uFullName."</strong> For ".$Type;
                    $nameForNagdetails = $Slip."<strong>Packing Slip </strong> Approved By <strong>".$uFullName."</strong>  For ".$Type."<br/> ".$SQty."Is Send to ".$Type."<br/><strong>".$detailsForQty ;

                    $sql1= "INSERT INTO nag_story (nag_id, subject, details, quantity, type, left_qty,shop_id,user_id,date_time) VALUES('$EnagId','$nameForNagSubject','$nameForNagdetails','$SQty','$Slip','$EleftQty','$UShop','$uid','$date')";

                        if($con->query($sql1)===true){


                                            $sql_approve = mysqli_query($con,"UPDATE was_packing_slips SET slip_status='$actionType',app_by='$uFullName' WHERE id='$actionid'");

                                               $notificationSubject = "Packing ".$Slip." Slip Approved By ".$uFullName." for ".$SQty." Pieces - Slip # :".$id;

//////////// for notification of slip
                                            $sql2 = mysqli_query($con,"INSERT INTO was_notification (subject, activity_type, source_id, parent, date_time, status,shop_id) VALUES('$notificationSubject','packing_slips','$id','$uid','$date','unread','$UShop')");
                                               echo "<script type='text/javascript'>alert('Approved !')</script>";

                                           }
                            
                    }else
                    {
                      echo "Error: " . $sqldata . "<br>" . $con->error;
                      exit();
                    }
              }
             else
             {
              echo "<script type='text/javascript'>alert('Theres something problem while Approving  !')</script>";

             }
}//While loop ends
if(!empty($slipApprovedArray))
  {

    $bulkCode = RandomId();
    $sqlInsert  = "INSERT INTO was_slips_print (total_piece,companyName,bulk_code,details,total_slips,slip_type,slip) VALUES ('".$totalSlipsQty."','".$LastSlipCompany."','".$bulkCode."','".json_encode($slipApprovedArray)."','".count($slipApprovedArray)."','".$Type."','".$Slip."')";
    mysqli_query($con,$sqlInsert);
    echo "@".$bulkCode;
  }
die();
}