<?php
include('connect_to_mysql.php') ;
include('session.php');

$locate = "slips.php";

// for checking the page if its authenticate for this page or not 
checkPage($locate);

if (isset($_GET['show'])) {
$error = $_GET['show'];
    echo "<script type='text/javascript'>alert('$error!')</script>";

}

$filterArr = array();
if(isset($_GET['actionid']) && isset($_GET['type']))
{
    $actionid = $_GET['actionid'];
    $actionType = $_GET['type'];

    $sql = mysqli_query($con, "SELECT s.shortage_qty SShortageQty,s.id Sid, s.slip SSlip,s.date_time Stime,s.slip_type SslipType,s.user_photo UP,n.qty_details NQtyDetails,s.slip_photo SP,s.reciever_name Srec_name,s.app_by Sapprove_by,s.piece_qty SPiece_qty,s.send_to SsendtoId,s.sendto_name SsendTo,s.slip_status Sslip_status,s.oldcode SoldCode, u.full_name UName,n.id NagId, n.quantity NcurrentQty,n.total_qty NtotalQty,n.user_id NUserId,n.shop_id NShopId,n.old_nagtitle Dtitle,n.old_designno DoldDno,n.date_time Dtime,n.design_no Dno,n.mill_name Dmill,n.meter Dmeter,n.price Dprice,n.package_status package_status,n.type Dtype,n.quantity DQty,n.receipt_photo Drecipt,n.design_pic DdesignPic,n.brand_pic DbrandPic,n.notes Dnotes FROM was_slips s, was_users u, was_package n where s.user_id= u.id and s.nag_id = n.id and s.id = '$actionid' and s.shop_id='$UShop' LIMIT 1;");
                   $productCount = mysqli_num_rows($sql); // count the output amount
                 if ($productCount > 0) {
                     while($row = mysqli_fetch_array($sql)){ 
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

                            if($Status=="approved" || $Status=="papproved")
                              {
                                
                                header("Location: $locate?show=Slips is Already Approved");
                                exit();
                              }

//
              $sql = mysqli_query($con, "SELECT * From nag_qty_details where slip_id='$SlipId' and status='inactive' and slip_for='embroidery' and shop_id='$UShop';");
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


                              if($con->query($sql1)===true){
                                                       // echo "Update Done";
                              }else
                              {
                                                        echo "Error".$sql1.".....".$con->error;
                                                        echo "Theres Problem In Approving Major issue contact your Developer ";exit();
                              }

                              }
                          }else
                          {
                            echo "Error: " . $sql . "<br>" . $con->error;
                          }
                          //0----------------------------------
             if($Slip=="recieve")
             {
              // for shortage detials SEction 


              $sql = mysqli_query($con, "SELECT * From shortage_details where type='embroidery' and slip_id='$SlipId' and status='inactive' and shop_id='$UShop' LIMIT 1");
                   $productCount = mysqli_num_rows($sql); // count the output amount
                 if ($productCount > 0) {
                     while($row = mysqli_fetch_array($sql)){
                              $SRTid = $row["id"];
                              $SRTMIllThreePieceQTY = $row["mill_three_piece_qty"];
                              $SRTMillKurtaQty = $row["mill_kurta_qty"];

                              $SRTDamageKurtaQty = $row["damage_kurta_qty"];
                              $SRTDamageThreePieceQty = $row["damage_three_piece_qty"];
                               
                              $SRTMillShortKurta = $row["mill_short_kurta"];
                              $SRTMillShortThreePiece = $row["mill_short_three_piece"]; 

                              $SRTDamgeSendto = $row["damage_send_to"]; 

                              $SRTKurtaQty = $row["kurta_qty"]; 
                              $SRT_To_KurtaQty = $row["to_short_kurta"]; 

                              $SRTThreePieceQty = $row["three_piece_qty"]; 
                              $SRT_To_ThreePieceQty = $row["to_short_three_piece"]; 



                              // yyaha check kary ga ky kaha send karny hein damage picece 
                              if($SRTDamgeSendto=="mill")
                              {
                                $SRTSendto = $sMillName;
                                $SRTDamageType = "mill";
                              }else if ($SRTDamgeSendto=="company")
                              {
                                $SRTSendto = $SsendtoId;
                                $SRTDamageType = "company";

                              }else 
                              {
                                $SRTSendto = "null";
                              }

                              // bilal bhai ky kehny par add kia tha ye code 
                              if($SRT_To_ThreePieceQty!="null" && $SRTThreePieceQty != "0")
                              {
                                 $Adetails = "<p id='shortage' class='text-danger'>$SRTDamageThreePieceQty (3Piece) Damage Piece From Design # :<a href='show.php?id=$sid&showt=nags' target='_blank'> $sDesignNo </a>  Company  (Company Ky Naam ) - <a href='show.php?id=$SlipId&showt=slips' target='_blank'>Embroidery Slip # : $SlipId </a></p>";
                                $Adetails = mysqli_real_escape_string($con,$Adetails);
                                $sql_update = "INSERT INTO was_wapsi_nags (design_no,details,d_type,design_id,qty,send_to,slip_id,shop_id,user_id, type, status,wapsi_type, date_time,wapsi_from) VALUES('$sDesignNo','$Adetails','company','$sid','$SRTThreePieceQty','$SRT_To_ThreePieceQty','$SlipId','$UShop','$uid','company','inactive','3piece','$date','emb')";
                                if ($con->query($sql_update) === TRUE) {
                               
                               }else 
                               {
                                echo "$sql_update <hr/>".$con->error;
                                exit();
                               }
                             }

                               if($SRT_To_KurtaQty!="null" && $SRTKurtaQty != "0")
                              {
                                 $Adetails = "<p id='shortage' class='text-danger'>$SRTDamageKurtaQty (Kurta) Damage Piece From Design # :<a href='show.php?id=$sid&showt=nags' target='_blank'> $sDesignNo </a>  Company  (Company Ky Naam ) - <a href='show.php?id=$SlipId&showt=slips' target='_blank'>Embroidery Slip # : $SlipId </a></p>";
                                $Adetails = mysqli_real_escape_string($con,$Adetails);
                                $sql_update = "INSERT INTO was_wapsi_nags (design_no,details,d_type,design_id,qty,send_to,slip_id,shop_id,user_id, type, status,wapsi_type, date_time,wapsi_from) VALUES('$sDesignNo','$Adetails','company','$sid','$SRTKurtaQty','$SRT_To_KurtaQty','$SlipId','$UShop','$uid','company','inactive','kurta','$date','emb')";
                                if ($con->query($sql_update) === TRUE) {
                               
                               }else 
                               {
                                echo "$sql_update <hr/>".$con->error;
                                exit();
                               }
                             }
                               //end ho rha yaha bilal bhai wala code 

                              


                              // damage pieces ka areaaa
                              if($SRTDamageKurtaQty!="0")
                              {
                                 $Adetails = "<p id='shortage' class='text-danger'>$SRTDamageKurtaQty Kurta Damage Piece From Design # :<a href='show.php?id=$sid&showt=nags' target='_blank'> $sDesignNo </a>  Mill (mill Ky Naam ) - <a href='show.php?id=$SlipId&showt=slips' target='_blank'>Embroidery Slip # : $SlipId </a></p>";
                                $Adetails = mysqli_real_escape_string($con,$Adetails);
                                $sql_update = "INSERT INTO was_wapsi_nags (design_no,details,d_type,design_id,qty,send_to,slip_id,shop_id,user_id, type, status,wapsi_type, date_time,wapsi_from) VALUES('$sDesignNo','$Adetails','Damage','$sid','$SRTDamageKurtaQty','$SRTSendto','$SlipId','$UShop','$uid','$SRTDamageType','active','kurta','$date','emb')";
                               if ($con->query($sql_update) === TRUE) {
                              

                               }else 
                               {
                                echo "$sql_update <hr/>".$con->error;
                                exit();
                               }

                              }

                          

                             

                              if($SRTDamageThreePieceQty!="0")
                              {
                                 $Adetails = "<p id='shortage' class='text-danger'>$SRTDamageThreePieceQty (3Piece) Damage Piece From Design # :<a href='show.php?id=$sid&showt=nags' target='_blank'> $sDesignNo </a>  Company  (Company Ky Naam ) - <a href='show.php?id=$SlipId&showt=slips' target='_blank'>Embroidery Slip # : $SlipId </a></p>";
                                $Adetails = mysqli_real_escape_string($con,$Adetails);
                                $sql_update = "INSERT INTO was_wapsi_nags (design_no,details,d_type,design_id,qty,send_to,slip_id,shop_id,user_id, type, status,wapsi_type, date_time,wapsi_from) VALUES('$sDesignNo','$Adetails','Damage','$sid','$SRTDamageThreePieceQty','$SRTSendto','$SlipId','$UShop','$uid','$SRTDamageType','inactive','3piece','$date','emb')";
                                if ($con->query($sql_update) === TRUE) {
                               
                               }else 
                               {
                                echo "$sql_update <hr/>".$con->error;
                                exit();
                               }

                              

                              }
                              // damage pieces end 


                              if($SRTMillShortKurta=="ok")
                              {
                                $SRTMillShortKurta = $sMillName;

                                // for adding details of shortage in accounts 

                                $Adetails = "<p id='shortage' class='text-danger'>$SRTMillKurtaQty Kurta Pieces Shortage From Design # :<a href='show.php?id=$sid&showt=nags' target='_blank'> $sDesignNo </a>  Mill (mill Ky Naam ) - <a href='show.php?id=$SlipId&showt=slips' target='_blank'>Embroidery Slip # : $SlipId </a></p>";
                                $Adetails = mysqli_real_escape_string($con,$Adetails);
                                $sql_update = "INSERT INTO was_account_details (account_id,name,details,pageno,amount,type,balance, user_id, shop_id, date_time) VALUES('$SRTMillShortKurta','$SRTMillShortKurta','$Adetails','0','$SRTMillKurtaQty','cr','0','$uid','$UShop','$date')";
                               $con->query($sql_update);

                               // for adding in wapsi nag

                                $sql_update = "INSERT INTO was_wapsi_nags (design_no,details,d_type,design_id,qty,send_to,slip_id,shop_id,user_id, type, status,wapsi_type, date_time,wapsi_from) VALUES('$sDesignNo','$Adetails','Mill','$sid','$SRTMillKurtaQty','$SRTMillShortKurta','$SlipId','$UShop','$uid','mill','active','Kurta','$date','emb')";
                               $con->query($sql_update);
                               // for adding in wapsi nag
                              }

 

                              if($SRTMillShortThreePiece=="ok")
                              {
                                $SRTMillShortThreePiece = $sMillName;

                                 // for adding details of shortage in accounts 

                                $Adetails = "<p id='shortage' class='text-danger'>$SRTMIllThreePieceQTY (3  Pieces) Shortage From Design # :<a href='show.php?id=$sid&showt=nags' target='_blank'> $sDesignNo </a>  Mill (mill Ky Naam ) - <a href='show.php?id=$SlipId&showt=slips' target='_blank'>Embroidery Slip # : $SlipId </a> </p>";
                                $Adetails = mysqli_real_escape_string($con,$Adetails);
                               //  $sql_update = "INSERT INTO was_account_details (account_id,name,details,pageno,amount,type,balance, user_id, shop_id, date_time) VALUES('$SRTMillShortThreePiece','$SRTMillShortThreePiece','$Adetails','0','$SRTMIllThreePieceQTY','cr','0','$uid','$UShop','$date')";
                               // $con->query($sql_update);

                               // for adding in wapsi nag

                                $sql_update = "INSERT INTO was_wapsi_nags (design_no,details,d_type,design_id,qty,send_to,slip_id,shop_id,user_id, type, status,wapsi_type, date_time,wapsi_from) VALUES('$sDesignNo','$Adetails','Mill','$sid','$SRTMIllThreePieceQTY','$SRTMillShortThreePiece','$SlipId','$UShop','$uid','mill','inactive','3piece','$date','emb')";
                               $con->query($sql_update);
                               // for adding in wapsi nag

                              }
 

                               

                               $sql_ShortageDetails_Update = "UPDATE shortage_details set status='active',design_id='$sid',mill_name='$sMillName',mill_short_kurta='$SRTMillShortKurta',mill_short_three_piece='$SRTMillShortThreePiece' WHERE id='$SRTid'";
                               $con->query($sql_ShortageDetails_Update);





                            } // while walaaaaaaaaa
                          } else
                          {
                           
                          }

            

             // shortage details section ends 
              
              if($SShortageQty!=0)
              {

                 // if type kurta then this will be run 
                  if($sType=="Kurta")
                  {
                    $sql = mysqli_query($con, "SELECT * FROM was_package where id = '0' and shop_id='$UShop' LIMIT 1;");
                   $productCount = mysqli_num_rows($sql); // count the output amount
                   if ($productCount > 0) {
                     while($row = mysqli_fetch_array($sql)){ 
                              $PackNagId = $row["id"];
                              $PackNagQty = $row["quantity"];
                              $PackLeftQty = $PackNagQty + $SShortageQty;

                              }
                            }else
                            {
                                   

                              echo "Major Issue in Software Contact DEveloper 136;";
                              echo "Error".$sql.".....".$con->error;
                              exit();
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

                  }else{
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
         if($con->query($sql_copyData)===true){
          echo "ho gya '";
          $PackNagId = mysqli_insert_id($con);
         }else
         {

           // $sql = mysqli_query($con, "SELECT * FROM was_read_package where design_no='$sDesignNo' and id = '$sid' and shop_id='$UShop' LIMIT 1;");
           $sql = mysqli_query($con, "SELECT * FROM was_read_package where design_no='$sDesignNo'  and shop_id='$UShop' LIMIT 1;");
                   $productCount = mysqli_num_rows($sql); // count the output amount
                 if ($productCount > 0) {
                     while($row = mysqli_fetch_array($sql)){ 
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
                              exit();
                            }
     
     $sql_PacknagQtyUpdate = "UPDATE was_read_package set quantity='$PackLeftQty',date_time='$sqldate',total_qty='$PackNagTotalQTY' WHERE id='$PackNagId'";
     $con->query($sql_PacknagQtyUpdate);
         }
       // if type ka else part

             }// ye is ka slip recieve wala part khatam ho gya 

                              //
                              if($Status=="approved" || $Status=="papproved")
                              {
                                
                                header("Location: $locate?show=Slips is Already Approved");
                                exit();
                              }
                              else{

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
                          exit();
                        }

                                  $EleftQty = $NagCurrentQuantity + $SQty;
                                                   $EconstTotalQty = $NagTotalQuantity - $EleftQty;
                                     if($EconstTotalQty<=0)
                                      {
                                        if($NQtyDetails=="null")
                                        {
                                         
                                       $detailsForQty = $SQty." <strong> (+) Recieved  </strong> From ".$SSendTo." ( Code : $Eup_Code) ".$shortage;

                                         }else{

                                         $detailsForQty = $SQty." <strong> (+) Recieved </strong> From ".$SSendTo." ( Code : $Eup_Code) ".$shortage;

                                         }

                                       }else {
                                        // agr koi problem hui to is ko change kar dena hey to empty mein 
                                        $detailsForQty= $SQty."<strong> (+) Recieved </strong> From  ".$SSendTo." ( Code : $Eup_Code) ".$shortage;
                                       }
                                  }



                              }

                          }
                 }
    ///////////
                

                 
                          ////////////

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
     //




     $sql_nagQtyUpdate = "UPDATE nag_qty_details set status='active' WHERE slip_id='$id' and slip_for='embroidery'";
     $con->query($sql_nagQtyUpdate);


     if($actionType=="papproved" && $Slip == "recieve")
     {
        $sqlok = "UPDATE was_package set package_status='ready' WHERE id='$EnagId'";
        $con->query($sqlok);
       
     }

     
    if($con->query($sqldata)===true){
///////-------------------------
 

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

                        if($con->query($sql1)===true){

//-------------------------------------------------
                    //for notification 
                                            $notificationSubject = $Slip." Slip Approved By ".$uFullName." for ".$SQty." Pieces - Slip # :".$id;

//////////// for notification of slip
                                            $sql2 = "INSERT INTO was_notification (subject, activity_type, source_id, parent, date_time, status,shop_id) VALUES('$notificationSubject','slips','$id','$uid','$date','unread','$UShop')";
                                            if($con->query($sql2)===true){

                                            $sql_approve = mysqli_query($con,"UPDATE was_slips SET slip_status='$actionType',app_by='$uFullName' WHERE id='$actionid'");
                                               echo "<script type='text/javascript'>alert('Approved !')</script>";
                                               if($Slip=="recieve"){ 
                                               header("Location: add_packing_slips.php?sending=".$PackNagId."&show=Embroidery Slips is Approved Now Make Packing Sending slip");die();
                                               }


                                           }
                            }
                    }else
                    {
                      echo "Error: " . $sqldata . "<br>" . $con->error;
                      exit();
                    }
}



if(isset($_GET['custom']))
{
    $custom = $_GET['custom'];
    $filterArr['custom'] = $_GET['custom'];

    $slips_list = "";
}else if(isset($_GET['filterday']))
{
    $FilterDay = $_GET['filterday'];
    $FilterYear = $_GET['filteryear'];
    $filterArr['filterday'] = $_GET['filterday'];
    $filterArr['filteryear'] = $_GET['filteryear'];
    $slips_list = "";
}
else if(isset($_GET['filter']))
{
    $custom = $_GET['filter'];
    $filterArr['filter'] = $_GET['filter'];
    $slips_list = "";
}
else if(isset($_GET['filterbyname']))
{
    $custom = $_GET['filterbyname'];
    $filterArr['filterbyname'] = $_GET['filterbyname'];
    $slips_list = "";
}else if(isset($_GET['start']))
{
    $filterArr['start'] = $_GET['start'];
   $slips_list = "";
}
else{

    $slips_list = "";
  
}
 
// Delete Item Question to Admin, and Delete Product if they choose
if (isset($_GET['yesdelete'])) {
    // remove item from system and delete its picture
    // delete from database
    $id_to_delete = $_GET['yesdelete'];
    $Nagid = $_GET['nagid'];
    $date = date('Y-m-d H:i:s');
    

     $nameForNagSubject = "<strong> Slip No :</strong>".$id_to_delete." is Deleted By ".$uFullName."</strong> ";
    $nameForNagdetails = "<strong> Slip No :</strong>".$id_to_delete." is Deleted By ".$uFullName."</strong> ";

    $sql1= "INSERT INTO nag_story (nag_id, subject, details, quantity, type, left_qty,shop_id,user_id,date_time) VALUES('$Nagid','$nameForNagSubject','$nameForNagdetails','0','0','0','$UShop','$uid','$date')";

    if($con->query($sql1)===true){

     $sql = mysqli_query($con,"DELETE FROM was_slips WHERE id='$id_to_delete' LIMIT 1") or die (mysqli_error($con));
     $sql_nagQtyDelete = "DELETE FROM nag_qty_details WHERE slip_id='$id_to_delete' and slip_for='embroidery' LIMIT 1";
     if ($con->query($sql_nagQtyDelete) === TRUE) {

     }else
     {
       echo "Slip was DEleted but Slip Code was Still there we cant delete that ";exit();
     }
    // unlink the image from server
    // Remove The Pic -------------------------------------------
    $id_to_deleteuser = $_GET['piciduser'];
    $id_to_deleteslip = $_GET['picidslip'];
    if($id_to_deleteslip!="null.jpg")
    {
        $pictodelete = ("uploads/slips/$id_to_deleteslip");
    if (file_exists($pictodelete)) {
                unlink($pictodelete);
    }
}
    if($id_to_deleteuser!="null.jpg")
    {
        $pictodelete = ("uploads/slips/$id_to_deleteuser");
    if (file_exists($pictodelete)) {
                unlink($pictodelete);
    }
    }
    
    header("location: $locate"); 
    exit();
  }
  else
  {
    echo "Error: " . $sql1 . "<br>" . $con->error;
    exit();
    header("location: $locate?show=there problem in deleting "); 

  }
}




include('header.php');
?>

            
            <div class="page-inner">
                <div class="page-title">
                    <h3>Nag/Package Details</h3>
                    <div class="page-breadcrumb">
                       
                    </div>
                </div>
                <div id="main-wrapper">
                    <div class="row">
                    <div class="col-md-12">
                            <div class="panel panel-white">
                                <div class="panel-heading">
                                    <h4 class="panel-title">View All Slips</h4>
                                    <div class="text-right">
                                    <form action="slips.php?advancedFilter=1">
                                    <select  id="filterday" name="filterday">
                                        <option value="1">
                                            1
                                        </option> <option value="2">
                                            2
                                        </option> <option value="3">
                                            3
                                        </option> <option value="4">
                                            4
                                        </option> <option value="5">
                                            5
                                        </option> <option value="6">
                                            6
                                        </option>  <option value="7">
                                            7
                                        </option>  <option value="8">
                                            8
                                        </option> <option value="9">
                                            9
                                             </option>
                                    </select>
                                    -
                                    <select id="filteryear" name="filteryear">
                                        <option value="day">
                                            Day
                                        </option>
                                        <option value="week">
                                            Week
                                        </option>
                                        <option value="month">
                                            Month
                                        </option>
                                        <option value="year">
                                            Year
                                        </option>
                                    </select>
                                    <button class="btn btn-info" type="submit">Search</button>

                                    </form>
                                    </div>
                                </div>
                                   <button type="button" class="btn btn-primary m-b-sm" onclick="window.location.href = 'slips.php'">All Slips</button> 
                                   <button type="button" class="btn btn-success m-b-sm" onclick="window.location.href = 'add_slips.php'">Add New Slip</button> 
                                    <button type="button" class="btn btn-info m-b-sm" onclick="send_slips()">Send Slips</button> 
                                    <button type="button" class="btn btn-warning m-b-sm" onclick="approve()">Send Approved Slips</button> 
                                    <button type="button" class="btn btn-warning m-b-sm" onclick="cancel()">Send Un-Approved Slips</button>
                                    <button type="button" class="btn btn-info m-b-sm" onclick="recieved_slip()">Recieved Slips</button>
                                    <button type="button" class="btn btn-warning m-b-sm" onclick="window.location.href = 'slips.php?custom=papproved';">Recieved Approved Slips</button> 
                                    <button type="button" class="btn btn-warning m-b-sm" onclick="window.location.href = 'slips.php?custom=pnapprove';">Recieved Un-Approved Slips</button> 
                                    <button type="button" class="btn btn-danger m-b-sm" onclick="bulkApprove('send');" id="btnAreaSend">Bulk Approved Send Slips</button> 
                                    <button type="button" class="btn btn-success m-b-sm" onclick="bulkApprove('recieve');" id="btnAreaRecieve">Bulk Approved Recieve Slips</button> 
                                   
                                <div class="panel-body">
                                 
                                    <!-- Modal -->
                                               <form id="add-row-form" name="entry1_form" action="add_package.php" method="post" enctype="multipart/form-data">
                                    <div class="modal fade" id="myModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
                                        <div class="modal-dialog">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                                                    <h4 class="modal-title" id="myModalLabel">Modal title</h4>
                                                </div>
                                                <div class="modal-body">
                                                       <div class="form-group">
                                            <label class="control-label">Design No</label>
                                           
                                            <input type="text" id="design_no" name="design_no" placeholder="Example:- D-22" class="form-control">
                                                
                                            
                                    </div>
                                    <div class="form-group">
                                            <label class="control-label">Mill Name</label>
                                            <input type="text" id="mill_name" name="mill_name" placeholder="Mill Name" class="form-control"> 
                                    </div>

                                        <div class="form-group col-md-4">
                                            <label for="exampleInputEmail1" class="control-label">Quantity</label>
                                            <input type="number" name="Quantity" class="form-control" id="Quantity" placeholder="Enter Quantity "> 
                                        </div>

                                         <div class="form-group col-md-4">
                                            <label for="exampleInputEmail1" class="control-label">Meter</label>
                                            <input type="number" name="meter" class="form-control" id="meter" placeholder="Enter Meter ">
                                        </div>

                                        <div class="form-group col-md-4">
                                            <label for="exampleInputEmail1" class="control-label">Type</label>
                                            <select class="form-control m-b-sm" id="nag_type" name="nag_type">
                                                <option value="Kurta">
                                                    Kurta
                                                </option>
                                                <option value="three_piece">
                                                    3 Piece
                                                </option>
                                            </select>
                                        </div>
                                       
    <div class="input-group form-group col-md-5">
    <input class="btn-file" type="file" name="fileToUpload" id="fileToUpload">
   

               
            </div>
          

                                             <div class="form-group">
                                  
                                            
                                             </div>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
                                                      <input type="submit" value="Add This +" name="submit"  class="btn btn-success btn-addon m-b-sm">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                                    </form>
                                    <div class="table-responsive">
<script type="text/javascript">
 $(document).ready( function () {
    loadData();
       } );

  $(window).load(function(){
   function show_popup(){
      $("#clickit").click();
   };
   window.setTimeout( show_popup, 100 ); // 5 seconds
});
  function loadData(req=0)
  {
    if(req==0)
    {
        var reqFilter = <?=json_encode($filterArr);?>;
    }else{
        var reqFilter = req;

    }
       $('#example').dataTable( {
         "processing": true,
         "retrieve": true,
        "ajax": {
            "url": "app/slips_model.php",
            "type": "GET", 
            data: reqFilter,
        },
        "language": {
              "emptyTable": "Please Wait ... Data Load Ho Rha hey "
            },
        "columns": [
            { "title": "No",             "data": "1" },
           { "title": "Date",           "data": "2" },
           { "title": "Slip#",        "data": "3" },
           { "title": "Added BY",       "data": "4" },
           { "title": "Design#",      "data": "5" },
           { "title": "Slip Type",            "data": "6" },
           { "title": "Quantity",     "data": "7" },    
           { "title": "Recipt",         "data": "8" },
           { "title": "Action",         "data": "9" }
        ]
       } );
  }
</script>
                                      <table id="example" class="display table table-condensed" style="width: 100%; cellspacing: 0;">
                                        <thead>
                                            <tr>
                                                <th id="clickit">No</th>
                                                <th>Date</th>
                                                <th>Slip#</th>
                                                <th>Added By</th>
                                                <th>Design #</th>
                                                <th>Slip Type</th>
                                                <th>Quantity</th>
                                                <th>Recipt</th>
                                                <th></th>
                                            </tr>
                                        </thead>
                                        <tfoot>
                                            <tr>
                                                 <th>No</th>
                                                 <th>Date</th>
                                                <th>Slip#</th>
                                                <th>Added By</th>
                                                <th>Design #</th>
                                                <th>Slip Type</th>
                                                <th>Quantity</th>
                                                <th>Recipt</th>
                                                <th></th>
                                            </tr>
                                        </tfoot>
                                        <tbody>
                                           
                                        </tbody>
                                       </table>  
                                    </div>
                                </div>
                            </div>

                            </div>

                            </div>
                       
                        
                    </div><!-- Row -->
                </div><!-- Main Wrapper -->
                <div class="page-footer">
                    <p class="no-s">2017 &copy; Developed by WeareSpecialists.</p>
                </div>
            </div><!-- Page Inner -->
        </main><!-- Page Content -->
        <nav class="cd-nav-container" id="cd-nav">
            <header>
                <h3>Navigation</h3>
                <a href="#0" class="cd-close-nav">Close</a>
            </header>
            <ul class="cd-nav list-unstyled">
                <li class="cd-selected" data-menu="index">
                    <a href="javsacript:void(0);">
                        <span>
                            <i class="glyphicon glyphicon-home"></i>
                        </span>
                        <p>Dashboard</p>
                    </a>
                </li>
                <li data-menu="profile">
                    <a href="javsacript:void(0);">
                        <span>
                            <i class="glyphicon glyphicon-user"></i>
                        </span>
                        <p>Profile</p>
                    </a>
                </li>
                <li data-menu="inbox">
                    <a href="javsacript:void(0);">
                        <span>
                            <i class="glyphicon glyphicon-envelope"></i>
                        </span>
                        <p>Mailbox</p>
                    </a>
                </li>
                <li data-menu="#">
                    <a href="javsacript:void(0);">
                        <span>
                            <i class="glyphicon glyphicon-tasks"></i>
                        </span>
                        <p>Tasks</p>
                    </a>
                </li>
                <li data-menu="#">
                    <a href="javsacript:void(0);">
                        <span>
                            <i class="glyphicon glyphicon-cog"></i>
                        </span>
                        <p>Settings</p>
                    </a>
                </li>
                <li data-menu="calendar">
                    <a href="javsacript:void(0);">
                        <span>
                            <i class="glyphicon glyphicon-calendar"></i>
                        </span>
                        <p>Calendar</p>
                    </a>
                </li>
            </ul>
        </nav>
        <div class="cd-overlay"></div>

<script type="text/javascript">
  function bulkApprove(type)
  {
    var searchIDs = $('.ship:checked').map(function(){
          return $(this).val();
      });
 
    var ids = searchIDs.get();
    $("#btnArea").html("<button type='button' class='btn btn-md btn-danger'>Loading......</button>");
      //------------
     var searchIDsPacking = $('.shipPack:checked').map(function(){
          return $(this).val();
      });
 
    var idsPacking = searchIDsPacking.get();

    if(type=='send')
    {
      var tempButton = $("#btnAreaSend").html();
      $("#btnAreaSend").html("<button type='button' class='btn btn-md btn-danger'>Loading......</button>");
      if(ids == ""){
        alert("Please Select Sending Slips to approve");
        $("#btnAreaSend").html(tempButton);
        return(false);
      }
      $.post('app/EmbSlipsController.php?type=sending&status=approved',{slips:ids})
        .done(function(e){ 
          var arr = e.split("@");
          window.location.href = 'slips_print.php?id='+arr[1]+'&show=Approved Successfully';    
        })
        .fail(function(xhr, status, error) {
            // error handling
          $("#btnArea").html(tempButton);
            alert("Builty Failed ..Please Check Your Builty Qty or Maybe Its Internet Issue Please Try Again & REFRESH "); 
            console.log(xhr);
            console.log(status);
            console.log(error);
      });
    }else
    {
      var tempButton = $("#btnAreaRecieve").html();
      $("#btnAreaRecieve").html("<button type='button' class='btn btn-md btn-danger'>Loading......</button>");
      if(idsPacking == ""){
        alert("Please Select Recieving Slips to approve");
            $("#btnAreaRecieve").html(tempButton);
        return(false);
      }
      $.post('app/EmbSlipsController.php?type=sending&status=papproved',{slips:idsPacking})
        .done(function(e){ 
          var arr = e.split("@");
          window.location.href = 'slips_print.php?id='+arr[1]+'&show=Approved Successfully';   
        })
        .fail(function(xhr, status, error) {
            // error handling
          $("#btnArea").html(tempButton);
            alert("Builty Failed ..Please Check Your Builty Qty or Maybe Its Internet Issue Please Try Again & REFRESH "); 
            console.log(xhr);
            console.log(status);
            console.log(error);
      });
    }
  }
</script>

         <script type="text/javascript">
                                                function delete_nag(del)
                                                {
                                                    var r = confirm("Are you Sure You want To Delete This !");
                                                     if (r == true) {
                                                        iduser = del+"-user";
                                                        idslip = del+"-slip";
                                                        idnag = del+"-nagid";
                                                     var picuser = document.getElementById(iduser).innerHTML;
                                                     var picslip = document.getElementById(idslip).innerHTML;
                                                     var nagid = document.getElementById(idnag).innerHTML;

                                                     var link = "slips.php?yesdelete="+del+"&picidslip="+picslip+"&piciduser="+picuser+"&nagid="+nagid;
                                                     window.open(link);
                                                    } else {
                                                         txt = "You pressed Cancel!";
                                                    }
                                                }
                                                function show_nag(show)
                                                {
                                                    
                                                     var link = "show.php?id="+show+"&showt=slips";
                                                     window.open(link);
                                                }
                                                function cancel()
                                                {
                                                    var link = "slips.php?custom=napprove";
                                                     window.open(link);
                                                }
                                                function approve()
                                                {
                                                    var link = "slips.php?custom=approved";
                                                     window.open(link);
                                                     var btnsbm = document.getElementById("appsubmit"); 
                                         btnsbm.className = "btn btn-success btn-addon m-b-sm disabled";
                                                }
                                                function send_slips()
                                                {
                                                    var link = "slips.php?filter=send";
                                                     window.open(link);
                                                }
                                                function recieved_slip()
                                                {
                                                    var link = "slips.php?filter=recieve";
                                                     window.open(link);
                                                }
                                                function approve_click(id, action)
                                                {

                                                    if(action == 1)
                                                    {
                                                    var link = "slips.php?actionid=" +id+"&type=napprove&start=true";
                                                     window.open(link);
                                                    }else if(action == 2)
                                                    {
                                                    var link = "slips.php?actionid=" +id+"&type=approved&start=true";
                                                     window.open(link);
                                                    }else if(action == 11)
                                                    {
                                                    var link = "slips.php?actionid=" +id+"&type=pnapprove&start=true";
                                                     window.open(link);
                                                    }else if(action == 22)
                                                    {
                                                    var link = "slips.php?actionid=" +id+"&type=papproved&start=true";
                                                     window.open(link);
                                                    }
                                                     var btnsbm = document.getElementById("appsubmit"); 
                                         btnsbm.className = "btn btn-success btn-addon m-b-sm disabled";

                                                    
                                                }
                                                  function add_note(show)
                                                {
                                                    
                                                     var link = "notes.php?id="+show+"&showt=slips";
                                                     window.open(link);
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