<?php
include('../connect_to_mysql.php') ;
include('../session.php');

$locate = "add_slips.php";

// for checking the page if its authenticate for this page or not 
checkPage($locate);

 
$filterArr = array();
if(isset($_GET['type']) && isset($_GET['status']))
{
    $SlipsArr = $_POST['slips'];
    $actionType = $_GET['status'];
    $i = 0;
    $slipApprovedArray = array();$totalSlipsQty=0;$LastSlipCompany = "";
    while ($i<count($SlipsArr)) {
      $actionid = $SlipsArr[$i];
      $i++;
    
    $sql = mysqli_query($con, "SELECT s.shortage_qty SShortageQty,s.id Sid, s.slip SSlip,s.date_time Stime,s.slip_type SslipType,s.user_photo UP,n.qty_details NQtyDetails,s.slip_photo SP,s.reciever_name Srec_name,s.app_by Sapprove_by,s.piece_qty SPiece_qty,s.send_to SsendtoId,s.sendto_name SsendTo,s.slip_status Sslip_status,s.oldcode SoldCode, u.full_name UName,n.id NagId, n.quantity NcurrentQty,n.total_qty NtotalQty,n.user_id NUserId,n.shop_id NShopId,n.old_nagtitle Dtitle,n.old_designno DoldDno,n.date_time Dtime,n.design_no Dno,n.mill_name Dmill,n.meter Dmeter,n.price Dprice,n.package_status package_status,n.type Dtype,n.quantity DQty,n.receipt_photo Drecipt,n.design_pic DdesignPic,n.brand_pic DbrandPic,n.notes Dnotes FROM was_slips s, was_users u, was_package n where s.user_id= u.id and s.nag_id = n.id and s.id = '$actionid' and s.shop_id='$UShop' LIMIT 1;");
   $productCount = mysqli_num_rows($sql); // count the output amount
 if ($productCount > 0)
  {
     while($row = mysqli_fetch_array($sql))
     { 
              $id = $row["Sid"];
              $SlipId = $id;
              $EnagId = $row["NagId"];
              $UFullName = $row["UName"];
              $Date = $row["Stime"];
              $Slip = $row["SSlip"];
              $SsendtoId = $row["SsendtoId"];
              $Type = $row["SslipType"];
              $SQty = $row["SPiece_qty"];
              $NagTotalQuantity = $row["NtotalQty"];
              $NQtyDetails = $row["NQtyDetails"];
              $NagCurrentQuantity = $row["NcurrentQty"];
              $Status = $row["Sslip_status"];
              $SSendTo = $row["SsendTo"];
              $oldCode = $row["SoldCode"];
              $SShortageQty = $row["SShortageQty"];
              $date = date('Y-m-d H:i:s');
              /// nag details 
              $Srec_name = $row["Srec_name"];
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
                
                echo("Slips is Already Approved");
                 echo "<br/>";
              }

//
              $sql = mysqli_query($con, "SELECT * From nag_qty_details where slip_id='$SlipId' and status='inactive' and slip_for='embroidery' and shop_id='$UShop';");
                   $productCount = mysqli_num_rows($sql); // count the output amount
                 if ($productCount > 0) 
                 {
                     while($row = mysqli_fetch_array($sql))
                     { 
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
                          $Eup_QTYDetails = $row["qty_details"];

                          $Edetails = "Slip # <a href='show.php?id=$EupSlipId&showt=slips'>S-$EupSlipId</a> <strong>$Eup_SlipType</strong> Slip to $Eup_CompanyName <br/> <strong> $Eup_Qty </strong> Pieces - $Eup_SlipType - $Eup_SlipFor <strong>(Design : <a href='show.php?id=$sid&showt=nags' target='_blank'> $sDesignNo </a>) </strong> ";
                          $Edetails = mysqli_real_escape_string($con,$Edetails);

                          if($Eup_SlipType=="send")
                          {
                            $Etype = "cr";
                          }else
                          {
                            $Etype = "dr";
                          }

                          $sql1 = "INSERT INTO was_account_details (account_id,name,details,pageno,amount,type,balance, user_id, shop_id, date_time) VALUES('$Eup_CompanyId','$Eup_CompanyName','$Edetails','0','$Eup_Qty','$Etype','$Eup_QtyLeft','$uid','$UShop','$date')";


                          if($con->query($sql1)===true)
                          {
                                                   // echo "Update Done";
                          }else
                          {
                                                    echo "Error".$sql1.".....".$con->error;
                                                    echo "Theres Problem In Approving Major issue contact your Developer "; echo "<br/>";
                          }

                      }
                  }else
                  {
                    echo "Error: " . $sql . "<br>" . $con->error; echo "<br/>";
                  }
                  if($Slip=="recieve")
                  {
                        if($SShortageQty!=0)
                        {

                           // if type kurta then this will be run 
                            if($sType=="Kurta")
                            {
                              $sql = mysqli_query($con, "SELECT * FROM was_package where id = '0' and shop_id='$UShop' LIMIT 1;");
                              $productCount = mysqli_num_rows($sql); // count the output amount
                              if ($productCount > 0) 
                              {
                               while($row = mysqli_fetch_array($sql))
                                { 
                                  $PackNagId = $row["id"];
                                  $PackNagQty = $row["quantity"];
                                  $PackLeftQty = $PackNagQty + $SShortageQty;
                                }
                              }else
                              {
                                     

                                echo "Major Issue in Software Contact DEveloper 136;";
                                echo "Error".$sql.".....".$con->error;
                                echo "<br/>";
                              }
                               $sql_PacknagQtyUpdate = "UPDATE was_package set quantity='$PackLeftQty',total_qty='$PackLeftQty' WHERE id='0'";
                               $con->query($sql_PacknagQtyUpdate);

                               // for adding details of transaction is mix kurti nag
                               $detailsForQty = "Slip # <a href='show.php?id=$SlipId&showt=slips' target='_blank'>S-$SlipId</a> | Shortage Of $SShortageQty of Pieces Added in Mix Kurti From Nag # <a href='show.php?id=$sid&showt=nags' target='_blank'>$sDesignNo</a>";
                               $detailsForQty = mysqli_real_escape_string($con, $detailsForQty);

                               $sqldata = "INSERT into was_package_details (nag_id,details,slip_id,slip_type,slip_from,date_time) VALUES ('0','$detailsForQty','$actionid','$Type','slips','$date')";
                               $con->query($sqldata);

                                           ///////////////////////////

                               $nameForNagSubject = "Shortage Of $SShortageQty of Pieces Added in Mix Kurti From Nag # <a href='show.php?id=$sid&showt=nags' target='_blank'>$sDesignNo</a>";
                               $nameForNagSubject = mysqli_real_escape_string($con, $nameForNagSubject);

                               $nameForNagdetails = "Slip # <a href='show.php?id=$SlipId&showt=slips' target='_blank'>S-$SlipId</a> <br/> Shortage Of $SShortageQty of Pieces Added in Mix Kurti From Nag # <a href='show.php?id=$sid&showt=nags' target='_blank'>$sDesignNo</a>";
                               $nameForNagdetails = mysqli_real_escape_string($con, $nameForNagdetails);


                                   $sqlMixNagStory = "INSERT INTO nag_story (nag_id, subject, details, quantity, type, left_qty,shop_id,user_id,date_time) VALUES('0','$nameForNagSubject','$nameForNagdetails','$SShortageQty','$Slip','$PackLeftQty','$UShop','$uid','$date')";
                               $con->query($sqlMixNagStory);
                               ////////////////////////////////////

                            }else
                            {
                              $PackLeftQty = $sQuantity + $SShortageQty;
                              $sql_PshortageUpdate = "UPDATE was_package set quantity='$PackLeftQty' WHERE id='$sid'";
                              $con->query($sql_PshortageUpdate);

                              $detailsForQty = "++ Slip # <a href='show.php?id=$SlipId&showt=slips' target='_blank'>S-$SlipId</a> | Shortage Of $SShortageQty of Pieces Added Back To Nag";
                              $detailsForQty = mysqli_real_escape_string($con, $detailsForQty);

                              $sqldata = "INSERT into was_package_details (nag_id,details,slip_id,slip_type,slip_from,date_time) VALUES ('$EnagId','$detailsForQty','$actionid','$Type','slips','$date')";
                              $con->query($sqldata);

                            }

                         } // if part kurta ka 

                        $sqldate = date('Y-m-d H:i:s');
                        $sql_copyData = "INSERT INTO was_read_package (id,user_id,shop_id, design_no,old_designno,old_nagtitle , mill_name, meter, type, quantity,total_qty , price, receipt_photo,design_pic ,brand_pic , date_time,qty_details,notes,package_status) VALUES('$sid','$sUserId','$sShopId','$sDesignNo','$sOldDesignNo','$SNagtitle','$sMillName','$sMeter','$sType','$SQty','$sTotalQTY','$sPrice','$sReciptPhoto','$sDesignPic','$sBrandPic','$sqldate','sQtyDetails','$sNotes','ready')";
                       if($con->query($sql_copyData)===true)
                       {
                          echo "ho gya '";
                          $PackNagId = mysqli_insert_id($con);
                       }else
                       {
                           // $sql = mysqli_query($con, "SELECT * FROM was_read_package where design_no='$sDesignNo' and id = '$sid' and shop_id='$UShop' LIMIT 1;");
                           $sql = mysqli_query($con, "SELECT * FROM was_read_package where design_no='$sDesignNo'  and shop_id='$UShop' LIMIT 1;");
                           $productCount = mysqli_num_rows($sql); // count the output amount
                           if ($productCount > 0) 
                           {
                             while($row = mysqli_fetch_array($sql))
                             { 
                                $PackNagId = $row["id"];
                                $PackNagQty = $row["quantity"];
                                $PackNagTotalQTY = $row["total_qty"];
                                $PackLeftQty = $PackNagQty + $SQty;
                                if($PackLeftQty>$PackNagTotalQTY)
                                {
                                  $PackNagTotalQTY = $PackLeftQty;
                                }
                              }
                            }else
                            {
                              echo "design_no='$sDesignNo' and id = '$sid' and shop_id='$UShop' Major Issue in Software Contact DEveloper 184;";
                              echo "Error".$sql.".....".$con->error;
                              echo "<br/>";
                            }
                 
                           $sql_PacknagQtyUpdate = "UPDATE was_read_package set quantity='$PackLeftQty',date_time='$sqldate',total_qty='$PackNagTotalQTY' WHERE id='$PackNagId'";
                           $con->query($sql_PacknagQtyUpdate);
                       }
                       // if type ka else part

                  }// ye is ka slip recieve wala part khatam ho gya 
                  if($Status=="approved" || $Status=="papproved")
                  {
                    
                    echo("Location: $locate?show=Slips is Already Approved");
                     echo "<br/>";
                  }
                  else
                  {

                     if($Slip=="send")
                      {
                      $EleftQty = $NagCurrentQuantity - $SQty;

                      if($NQtyDetails=="null")
                      {
                      $detailsForQty = $SQty." <strong> (-) Send </strong> For  ".$Type." to ".$SSendTo." ( Code : $Eup_Code)";

                        }else{

                         $detailsForQty = $SQty." <strong> (-) Send </strong> For ".$Type." to ".$SSendTo." ( Code : $Eup_Code)";

                        }


                      }else
                      { 
                        if($SShortageQty!=0)
                        {
                          $shortage = "<strong>Shortage of ".$SShortageQty." Pieces </strong>";
                        }else
                        {
                          $shortage = "";
                        }
                        $sql_nagoldQtyUpdate = "UPDATE nag_qty_details set status='inactive' WHERE id='$oldCode' and slip_for='embroidery'";
                    

                        if($con->query($sql_nagoldQtyUpdate)===true){
                        }else
                        {
                          echo " ssss";
                           echo "<br/>";
                        }
                        $EleftQty = $NagCurrentQuantity + $SQty;
                        $EconstTotalQty = $NagTotalQuantity - $EleftQty;
                         if($EconstTotalQty<=0)
                          {
                            if($NQtyDetails=="null")
                            {
                             
                           $detailsForQty = $SQty." <strong> (+) Recieved  </strong> From ".$SSendTo." ( Code : $Eup_Code) ".$shortage;

                             }else
                             {

                             $detailsForQty = $SQty." <strong> (+) Recieved </strong> From ".$SSendTo." ( Code : $Eup_Code) ".$shortage;

                             }
                          }else 
                          {
                            // agr koi problem hui to is ko change kar dena hey to empty mein 
                            $detailsForQty= $SQty."<strong> (+) Recieved </strong> From  ".$SSendTo." ( Code : $Eup_Code) ".$shortage;
                          }
                      }
                  }
      }
   } 

  // for shortage qunatity details 
   if($Eup_QTYDetails!="")
   {
     $detailsForQty.= "<p class='text-info'> $Eup_QTYDetails </p>";
     $detailsForQty = mysqli_real_escape_string($con,$detailsForQty);
   }
    // for shortage qunatity details 

   $sqldata = "INSERT into was_package_details (nag_id,details,slip_id,slip_type,slip_from,date_time) VALUES ('$EnagId','$detailsForQty','$actionid','$Type','slips','$date')";
    if($Slip=="send")
    {
         $sqlUpdate = "UPDATE was_package set quantity='$EleftQty',qty_details='$detailsForQty' where id='$EnagId';";
         $con->query($sqlUpdate);
    } 
    $sql_nagQtyUpdate = "UPDATE nag_qty_details set status='active' WHERE slip_id='$id' and slip_for='embroidery'";
    $con->query($sql_nagQtyUpdate);


    if($actionType=="papproved" && $Slip == "recieve")
    {
      $sqlok = "UPDATE was_package set package_status='ready' WHERE id='$EnagId'";
      $con->query($sqlok);

    }

     
    if($con->query($sqldata)===true)
    { 
      ///////////// for making a story about nag 

      if($Slip=="send")
      {
        $nameForNagSubject = $Slip." <strong>Slip </strong> Approved By <strong>".$uFullName."</strong> For ".$Type;
      $nameForNagdetails = $Slip."<strong>Slip </strong> Approved By <strong>".$uFullName."</strong>  For ".$Type."<br/> ".$SQty."Is Send to ".$Type ."<br/><strong>".$detailsForQty;
      }else
      {
      $nameForNagSubject = $Slip." <strong>Slip </strong> Approved By <strong>".$uFullName."</strong> For ".$Type;
      $nameForNagdetails = $Slip."<strong>Slip </strong> Approved By <strong>".$uFullName."</strong>  For ".$Type."<br/> ".$SQty."Is Send to ".$Type ."<br/>Shorate Of Qty : ".$SShortageQty."<br/><strong>".$detailsForQty;
      }
      $sql1= "INSERT INTO nag_story (nag_id, subject, details, quantity, type, left_qty,shop_id,user_id,date_time) VALUES('$EnagId','$nameForNagSubject','$nameForNagdetails','$SQty','$Slip','$EleftQty','$UShop','$uid','$date')";
      if($con->query($sql1)===true)
      {
         //for notification 
        $notificationSubject = $Slip." Slip Approved By ".$uFullName." for ".$SQty." Pieces - Slip # :".$id;
        //// for notification of slip
        $sql2 = "INSERT INTO was_notification (subject, activity_type, source_id, parent, date_time, status,shop_id) VALUES('$notificationSubject','slips','$id','$uid','$date','unread','$UShop')";
        if($con->query($sql2)===true)
        {

          $sql_approve = mysqli_query($con,"UPDATE was_slips SET slip_status='$actionType',app_by='$uFullName' WHERE id='$actionid'"); 
             if($Slip=="recieve"){ 
              echo("Location: add_packing_slips.php?sending=".$PackNagId."&show=Embroidery Slips is Approved Now Make Packing Sending slip"); 
              echo "<br/>";
             }
        }
      }
    }else
    {
      echo "Error: " . $sqldata . "<br>" . $con->error;
              echo "<br/>";
      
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
