<?php
include('connect_to_mysql.php') ;
include('session.php');

$locate = "add_packing_slips.php";
// get the last id of Sql inserting 

// for checking the page if its authenticate for this page or not 
checkPage($locate);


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

$showUpdate = false;
if (isset($_GET['recieving'])) {
    $showUpdate=true;
    $targetID = $_GET['recieving'];$comp_list = "";
    $sql = mysqli_query($con,"SELECT * FROM nag_qty_details WHERE nag_id='$targetID' and slip_for='packing' and status='active'  ");
    $productCount = mysqli_num_rows($sql); // count the output amount
    if ($productCount > 0) {
        while($row = mysqli_fetch_array($sql)){ 
             
             $UNagId = $row["nag_id"];
             $Ucode = $row["code"];
             $Ucompany_id = $row["company_id"];
             $Ucompany_name = $row["company_name"];
             $UQty = $row["qty"];
             $UQty_Left = $row["qty_left"];
             $Uslip_type = $row["slip_type"];

                                  if($Uslip_type=="send")
                                  {
                                    $UQty = $UQty;
                                  }else
                                  {
                                    $UQty = $UQty_Left;

                                  }


    $sql_comp = mysqli_query($con, "SELECT * FROM was_accounts where id='$Ucompany_id' and (type='Company-Pack' or type='regular') AND shop_id='$UShop'  ORDER BY date_time desc");
 
  $productCount = mysqli_num_rows($sql_comp); // count the output amount
if ($productCount > 0) {
    while($row = mysqli_fetch_array($sql_comp)){ 
             $id = $row["id"];
             $Name = $row["name"];
             $comp_list .= "  <option value='$id $Name'> $Name  </option>
          
              ";
    }
} else {
   
$comp_list = "<option value='0'> No Company In DataBase </option>";
}
        }
    } else {
        header("location: nags.php?filter=ready&show=Sorry you cannot make Recieving slip Of This Nag Because We Cannot find any Sending Slip Regards That Nag! ");
        exit();
    }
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

/////////////////////


 if($showUpdate)
{
  $nag_list = "<option value='0'> Select Nag </option>";
    $sql_nag = mysqli_query($con, "SELECT * FROM was_read_package where shop_id='$UShop' and id='$UNagId'   ORDER BY date_time desc");

}else if($showSending)
{
  $nag_list = "<option value='0'> Select Nag </option>";
    $sql_nag = mysqli_query($con, "SELECT * FROM was_read_package where shop_id='$UShop' and id='$SendingId'  ORDER BY date_time desc");

}else
{
  $nag_list = "<option value='0'> Select Nag </option>";
    $sql_nag = mysqli_query($con, "SELECT * FROM was_read_package where shop_id='$UShop'  ORDER BY date_time desc");

}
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

             $nag_list .= "  <option value='$id $NagQuantity $ConsatantNagQuantity $DesignNo'> $id - $DesignNo ($NagQuantity Pieces) | $NagType<<<<< Not Availabe </option>";
             }else
             {

             $nag_list .= "  <option value='$id $NagQuantity $ConsatantNagQuantity $DesignNo'> $id - $DesignNo ($NagQuantity Pieces) | $NagType</option>";
             }

              

    }
} else {
    $nag_list = "You have no Nags in List";
}
  $SuperQtyAdjustList = "<option value='0'> Select Company </option>";
    $sql_comp = mysqli_query($con, "SELECT * FROM was_accounts where type='Company-Pack' or type='Company-Emb' or type='Company-mill' AND shop_id='$UShop'  ORDER BY date_time desc");
    $productCount = mysqli_num_rows($sql_comp); // count the output amount
if ($productCount > 0) {
    while($row = mysqli_fetch_array($sql_comp)){ 
             $id = $row["id"];
             $Name = $row["name"];
             $SuperQtyAdjustList .= "  <option value='$id $Name'> $Name  </option>
          
              ";
    }
} else {
   
$SuperQtyAdjustList = "<option value='0'> No Company In DataBase </option>";
}



if(!$showUpdate)
{
   
  $comp_list = "<option value='0'> Select Company </option>";
    $sql_comp = mysqli_query($con, "SELECT * FROM was_accounts where type='Company-Pack' AND shop_id='$UShop' Group by name ORDER BY date_time desc");
 
}

  $productCount = mysqli_num_rows($sql_comp); // count the output amount
if ($productCount > 0) {
    while($row = mysqli_fetch_array($sql_comp)){ 
             $id = $row["id"];
             $Name = $row["name"];
             $comp_list .= "  <option value='$id $Name'> $Name  </option>
          
              ";
    }
} else {
   
$comp_list = "<option value='0'> No Company In DataBase </option>";
}

/////////////////////

$newname_Foruser = "null.jpg";
$newname_ForSlip = "null.jpg";

if (isset($_POST['slip'])) {
    
    if($_POST['slip']=="" || $_POST['slip_type']=="" || $_POST['reciever_name']=="" || $_POST['design_no']=="" || $_POST['piece_qty']=="" || $_POST['code']=="" )
    {
      header("location: $locate?error=You have to fill All Fields For Entry Please Try Again ");
    exit();

    }

    $Eslip = mysqli_real_escape_string($con, $_POST['slip']);

    
    $Eslip_type = mysqli_real_escape_string($con, $_POST['slip_type']);
    $Erec_name = mysqli_real_escape_string($con, $_POST['reciever_name']);
    $Edesignno = mysqli_real_escape_string($con, $_POST['design_no']);
    $Ecode = mysqli_real_escape_string($con, $_POST['code']);
    // for nag id and quanity for updating 
    $EnagArray = explode(" ",$Edesignno);
    $EnagId = $EnagArray[0];
    $EtotalQty = $EnagArray[1];
    $ConsatantNagQuantity = $EnagArray[2];
    $ENagName = $EnagArray[3];
    ////////////////////////////
    $EshopId = $UShop;
    $EuId = $uid;
    $Approved_By = 0;
    $Epiece_qty = mysqli_real_escape_string($con, $_POST['piece_qty']);


    $EsendTo = mysqli_real_escape_string($con, $_POST['send_to']);
    $EsendTo1 = mysqli_real_escape_string($con, $_POST['send_too']);

                $date = date('Y-m-d H:i:s');
                        $EsendtoArr = explode(" ",$EsendTo);
                 
                         $oldCode = 0;

 if($Eslip=="send")
{
                   if($EsendTo == 0)
                     {
  
                        $sql = "INSERT INTO was_accounts (name,total,total_limit,user_id,shop_id,status,type,notes, date_time,mobile) VALUES('$EsendTo1','0','0','$uid','$UShop','open','Company-Pack','User Account Created While Adding Slip Embroidery','$date','0')";
                        if ($con->query($sql) === TRUE) {
                         $EsendToId = mysqli_insert_id($con);
                         $EsendToNAme = $EsendTo1;
                          }else
                          {
                            echo "Error".$sql."<br/>".$con->error;
                            echo "error While inserting Account NAme ";exit();
                          }
                 }else
                 {
                  $EsendTo1 =0; 
                 
                         $EsendToId = $EsendtoArr[0];
                         $EsendToNAme = $EsendtoArr[1];
                     }
 }
                         
    $EShortageQty = 0; 
                 
                         $oldCode = 0;
                         
                                   $ESlipShortageDetails ="";
                    if($Eslip=="recieve")
                    {
                         $EsendToId = $EsendtoArr[0];
                         $EsendToNAme = $EsendtoArr[1];




                          // for shortage section ///

                    $EShortageDetails = " ";

                    $EShortageQty = mysqli_real_escape_string($con, $_POST['shortage_qty']);
                    if($EShortageQty!="0")
                    { 
                    $EShortageDetails .= $EShortageQty." Plain Pieces Shortage From Packing Company ";
                    }
                    if($EShortageQty=="")
                    {
                      $EShortageQty=0;
                    }
                    $EShortType = mysqli_real_escape_string($con, $_POST['shortage_type']);

                    if($EShortType!="0")
                    {
                      // if strat from here 
                        // --------------- for super qty ky lie 

                         if(isset($_POST['qty_adjust_kurta']) || isset($_POST['qty_adjust_three_piece']) )
                         {
                           if($_POST['qty_adjust_kurta']!='0' || $_POST['qty_adjust_three_piece']!='0' )
                            {
                              if($EShortType=="three-piece")
                              {
                                $EShortTypeName = "3piece";

                              }else
                              {
                                $EShortTypeName = "kurta";

                              }

             // super qty starts --------------------------------------------------
                              $ESuperQtyAdjust = mysqli_real_escape_string($con, $_POST['super_qty_adjust']);
                              $ESuperQtyAdjustSendTo = mysqli_real_escape_string($con, $_POST['super_qty_adjust_send_to']);
                              $ESuperQtyAdjustMill = mysqli_real_escape_string($con, $_POST['super_qty_adjust_mill']);
                              $ESuperQtyAdjustSendToMill = mysqli_real_escape_string($con, $_POST['super_qty_adjust_send_to_mill']);
                              $ESuperQtyAdjustMillStatus = mysqli_real_escape_string($con, $_POST['super_qty_adjust_mill_status']);
                              $ESuperQtyAdjustStatus = mysqli_real_escape_string($con, $_POST['super_qty_adjust_status']);
                              // echo $_POST['qty_adjust_kurta'];exit(); 
                               

                              if($ESuperQtyAdjust!='0')
                              {
                                if($ESuperQtyAdjustSendTo==0)
                                {
                                  echo "You have to Select Company for Super Qty Adjust Please go back and correct that ";exit();
                                }
                                $ESuperQtyAdjustArray = explode(" ",$ESuperQtyAdjustSendTo); 
                               $ESuperQtyAdjustSendToId = $ESuperQtyAdjustArray[0];
                               $ESuperQtyAdjustSendToName = $ESuperQtyAdjustArray[1];
                                // if part of super qty
                                 $Adetails = "<p id='shortage' class='text-danger'>$ESuperQtyAdjust ($EShortTypeName)  Piece From Design # :<a href='show.php?id=$EnagId&showt=nags' target='_blank'> $ENagName </a> <b> SuperQtyAdjust </b>   (<b> $ESuperQtyAdjustSendToName </b>Company Ky Naam ) - Direct - Packing Slip Code is $Ecode <br/> From Packing <br/> Status  : $ESuperQtyAdjustStatus</p>";
                                 // $Adetails = "<p id='shortage' class='text-danger'>$SRTDamageKurtaQty (Kurta) Damage Piece From Design # :<a href='show.php?id=$sid&showt=nags' target='_blank'> $sDesignNo </a> <b> Packing </b> Company  (<b> Packing </b>Company Ky Naam ) - <a href='show.php?id=$SlipId&showt=packing_slips' target='_blank'>Packing Slip # : $SlipId </a> <br/> From Packing</p>";
                                $Adetails = mysqli_real_escape_string($con,$Adetails);
                                $sql_update_superQty = "INSERT INTO was_wapsi_nags (design_no,details,d_type,design_id,qty,send_to,slip_id,shop_id,user_id, type, status,wapsi_type, date_time,wapsi_from) VALUES('$ENagName','$Adetails','direct','$EnagId','$ESuperQtyAdjust','$ESuperQtyAdjustSendToId','0','$UShop','$uid','company','active','$EShortTypeName','$date','pack')";
                                    if ($con->query($sql_update_superQty) === TRUE  )
                                    {

                                    }else
                                    {
                                      // echo $sql_update_superQty.$con->error;
                                      echo " Theres problem while updating Super Qty Adjust please contact Developer   Abhi kam chalany  ky lie super qty ky begair hi add kar lein or Qty adjust daal kar Direct shortage add kar  lo !";exit();
                                    }




                              }

                              if($ESuperQtyAdjustMill!='0')
                              { 
          // super qty ends --------------------------------------------------
        // super qty Mill starts --------------------------------------------------
                       

                              // echo $_POST['qty_adjust_kurta'];exit(); 
                               

                              
                                if($ESuperQtyAdjustSendToMill==0)
                                {
                                  echo "You have to Select Company for Super Qty Mill Adjust Please go back and correct that ";exit();
                                }
                                $ESuperQtyAdjustArrayMill = explode(" ",$ESuperQtyAdjustSendToMill); 
                               $ESuperQtyAdjustSendToIdMill = $ESuperQtyAdjustArrayMill[0];
                               $ESuperQtyAdjustSendToNameMill = $ESuperQtyAdjustArrayMill[1];
                                // if part of super qty
                                 $Adetails = "<p id='shortage' class='text-danger'>$ESuperQtyAdjustMill ($EShortTypeName) Damage Piece From Design # :<a href='show.php?id=$EnagId&showt=nags' target='_blank'> $ENagName </a> <b> SuperQtyAdjustMillDamage </b>   (<b> $ESuperQtyAdjustSendToNameMill </b>Company Ky Naam ) - Direct - Packing Slip Code is $Ecode <br/> From Packing <br/> Status  : $ESuperQtyAdjustMillStatus</p>";
                                 // $Adetails = "<p id='shortage' class='text-danger'>$SRTDamageKurtaQty (Kurta) Damage Piece From Design # :<a href='show.php?id=$sid&showt=nags' target='_blank'> $sDesignNo </a> <b> Packing </b> Company  (<b> Packing </b>Company Ky Naam ) - <a href='show.php?id=$SlipId&showt=packing_slips' target='_blank'>Packing Slip # : $SlipId </a> <br/> From Packing</p>";
                                $Adetails = mysqli_real_escape_string($con,$Adetails);
                                $sql_update_superQtyMill = "INSERT INTO was_wapsi_nags (design_no,details,d_type,design_id,qty,send_to,slip_id,shop_id,user_id, type, status,wapsi_type, date_time,wapsi_from) VALUES('$ENagName','$Adetails','direct','$EnagId','$ESuperQtyAdjustMill','$ESuperQtyAdjustSendToIdMill','0','$UShop','$uid','mill','active','$EShortTypeName','$date','pack')";
                                    if ($con->query($sql_update_superQtyMill) === TRUE  )
                                    {

                                    }else
                                    {
                                      // echo $sql_update_superQty.$con->error;
                                      echo " Theres problem while updating Super Qty Mill Adjust please contact Developer   Abhi kam chalany  ky lie super qty ky begair hi add kar lein or Qty adjust daal kar Direct shortage add kar  lo !";exit();
                                    }




                              }
                              else
                              {
                                // else part of super qty
                                // echo "Check Super Qty Adjust I think you forgot to fill those ";exit();
                              }
          // super qty Mill ends --------------------------------------------------

                            }else
                            {
                              // echo "else".$_POST['qty_adjust_kurta'];exit();
                            } 
                         }else
                         {
                          // echo "kuch nai hua ";exit();
                         }

                         //-------------------- end super qty 
                    
                     $EDamageSendTo = "null";
                      $EShortKurta = mysqli_real_escape_string($con, $_POST['short_kurta']);
                    if($EShortKurta!="0")
                    {
                    $Eto_short_kurta = $EsendToId;
                    $EShortageDetails .= $EShortKurta." Kurta Pieces Shortage From Packing Company";
                    }else
                    {
                    $Eto_short_kurta = "null";
                    }

                    $EDamageKurtaPiece = mysqli_real_escape_string($con, $_POST['damage_piece_kurta']);
                    if($EDamageKurtaPiece!="0")
                    {
                      // for damage kis ko jaye ga wo wala 
                    $EDamageSendTo = mysqli_real_escape_string($con, $_POST['damage_send_to_kurta']);




                    $EShortageDetails .= "<br/>".$EDamageKurtaPiece." Damage Kurta Pieces Added in Wapsi Kurta Nag - Damage From $EDamageSendTo";

                    }

                    $EShortThreePiece = mysqli_real_escape_string($con, $_POST['three_piece_shortage']);
                    if($EShortThreePiece!="0")
                    {
                    $Eto_short_three_piece = $EsendToId;
                    $EShortageDetails .= "<br/>".$EShortThreePiece." Kameez Pieces Shortage From Packing Company";

                    }else
                    {
                    $Eto_short_three_piece = "null";
                    }

                    $EDamageThreePiece = mysqli_real_escape_string($con, $_POST['damage_piece_threePiece']);
                    if($EDamageThreePiece!="0")
                    {

                    $EDamageSendTo = mysqli_real_escape_string($con, $_POST['damage_send_to_three_piece']);

                    $EShortageDetails .= "<br/>".$EDamageThreePiece." Damage (3 Piece) Pieces Added in Wapsi (3 Piece) Nag - Damage From $EDamageSendTo";

                    }

                    
// ye sai karna
                     $EMillShortKurta = mysqli_real_escape_string($con, $_POST['mill_short_kurta']);
                     if($EMillShortKurta!="0")
                    {
                    $Eto_Mill_short_kurta = "ok";
                    $EShortageDetails .= "<br/>".$EMillShortKurta." Kurta Pieces Shortage From Mill";
                    }else
                    {
                    $Eto_Mill_short_kurta = "null";
                    } 
 
                    $EMillShortThreePiece = mysqli_real_escape_string($con, $_POST['mill_three_piece_shortage']);
                    if($EMillShortThreePiece!="0")
                    {
                    $Eto_Mill_short_three_piece = "ok";
                    $EShortageDetails .= "<br/>".$EMillShortThreePiece." Kameez Pieces Shortage From Mill";
                    }else
                    {
                    $Eto_Mill_short_three_piece = "null";
                    } 
 

                     
                  }// if wala part end ho rha yaha for Eshorttype
                  else
                  {
                    $EShortKurta = 0;
                    $Eto_short_kurta = "null";
                    $EDamageKurtaPiece = 0;

                    $EShortThreePiece = 0;
                    $Eto_short_three_piece = "null"; 
                    $EDamageThreePiece = 0;
                    $EDamageSendTo = "null";
// ye sai karna
                     $EMillShortKurta = 0;
                    $Eto_Mill_short_kurta = "null";
                    $EMillShortThreePiece = 0;
                    $Eto_Mill_short_three_piece = "null";
                     
                  }
                  // end shortage section //
                         

                      // for recieving party calculation Slip
                          $result = mysqli_query($con, "SELECT * FROM nag_qty_details where code='$Ecode' and slip_for='packing' and status='active' and shop_id='$UShop' ORDER by date_time DESC LIMIT 1");
                          if (mysqli_num_rows($result) > 0) {
                              // output data of each row
                              while($row = mysqli_fetch_assoc($result)) {
                                  $UpE_id= $row['id'];
                                  $UpE_QtyLeft= $row['qty_left'];
                                  $UPE_QtyCurrent= $row['qty'];
                                  $UpE_Total= $row['qty_total'];
                                  $UpE_CompanyId= $row['company_id'];
                                  $UpE_CompanyName= $row['company_name'];
                                  $UpE_SlipType= $row['slip_type'];

                                  // agr shortage qty 0 nai hu ga to piece qty mein plus ho jaye ga 
                                  if($EShortageQty!=0)
                                  {

                                    $UpE_LeftTotal = $UpE_QtyLeft - $EShortageQty - $Epiece_qty;

                                      
                                    // echo  " $UpE_LeftTotal = $UpE_QtyLeft - $EShortageQty - $Epiece_qty; <hr/>";


                                  }else
                                  {
                                    $UpE_LeftTotal = $UpE_QtyLeft - $Epiece_qty;
                                     // if($_POST['qty_adjust_kurta'])
                                     //  {

                                     //  $EqtyAdjustKurta = mysqli_real_escape_string($con, $_POST['qty_adjust_kurta']);
                                     //  $UpE_LeftTotal = $UpE_LeftTotal - $EqtyAdjustKurta;
                               
                                     //  }

                                     //  if($_POST['qty_adjust_three_piece'])
                                     //  {

                                     //  $EqtyAdjustThreePiece = mysqli_real_escape_string($con, $_POST['qty_adjust_three_piece']);
                                     //  $UpE_LeftTotal = $UpE_LeftTotal - $EqtyAdjustThreePiece;
                               
                                     //  }

                                  }


                                  // agr mill shortage Qty kurta nai hu ga to piece qty mein plus ho jaye ga 
                                  if($EShortKurta!=0)
                                  {
                                     $UpE_LeftTotal = $UpE_LeftTotal - $EShortKurta;
                                    $ESlipShortageDetails .= $EShortKurta." Kurta Pieces Left From Packing Company (ky naam hui   ) <br/>";
                                    // echo $UpE_LeftTotal."EShortKurta <hr/>";


                                  }
                                  if($EShortThreePiece!=0)
                                  { 
                                     $UpE_LeftTotal = $UpE_LeftTotal - $EShortThreePiece;
                                    $ESlipShortageDetails .= $EShortThreePiece." (3 Pieces) Left From Packing Company (ky naam hui   )<br/>";

                                    // echo $UpE_LeftTotal."EShortDuppata <br/>";

                                  }

                                   if($EDamageKurtaPiece!=0)
                                  { 
                                     $UpE_LeftTotal = $UpE_LeftTotal - $EDamageKurtaPiece;
                                    $ESlipShortageDetails .= $EDamageKurtaPiece." Damage Kurta Pieces Added in Wapsi Kurta Nag <br/>";

                                    // echo $UpE_LeftTotal."EShortDuppata <br/>";

                                  }

                                   if($EDamageThreePiece!=0)
                                  { 
                                     $UpE_LeftTotal = $UpE_LeftTotal - $EDamageThreePiece;
                                    $ESlipShortageDetails .= $EDamageThreePiece." Damage Kurta Pieces Added in Wapsi 3 Piece Nag <br/>";

                                    // echo $UpE_LeftTotal."EShortDuppata <br/>";

                                  }
                                   

                                  // agr  shortage Qty kurta qty 0 nai hu ga to piece qty mein plus ho jaye ga 
                                  if($EMillShortKurta!=0)
                                  {
                                     $UpE_LeftTotal = $UpE_LeftTotal - $EMillShortKurta;
                                    $ESlipShortageDetails .= $EMillShortKurta." Kurta Pieces Shortage From Mill (ky naam hui   )<br/>";
                                   

                                  }
                                   if($EMillShortThreePiece!=0)
                                  {
                                     $UpE_LeftTotal = $UpE_LeftTotal - $EMillShortThreePiece;
                                    $ESlipShortageDetails .= $EMillShortThreePiece." (3 Pieces) Shortage From Mill (ky naam hui   )<br/>";
                                     

                                  }

                                  // $UpE_LeftTotal = $UpE_QtyLeft - $Epiece_qty;  ye galat kar rha tha jab mein ny add kia qty adjust 
/////////-------------------------------- for qty adjust section baad mein add karwaya Start 
                                  if(isset($_POST['qty_adjust_kurta']) && $_POST['qty_adjust_kurta']!=0)
                                    {
                                      $EqtyAdjustKurta = mysqli_real_escape_string($con, $_POST['qty_adjust_kurta']);
                                        if($UpE_LeftTotal>=$EqtyAdjustKurta)
                                        {
                                      $UpE_LeftTotal = $UpE_LeftTotal - $EqtyAdjustKurta;
                                      $ESlipShortageDetails .= "<br/> $EqtyAdjustKurta (Qty Adjust) Added  ";

                                        }else
                                        {
                                          echo " Please Enter Shortage details Turn by Turn and add Qty Adjust at the End <<< Click Back ";exit();
                                        }
                               
                                    }

                                    if(isset($_POST['qty_adjust_three_piece']) && $_POST['qty_adjust_three_piece']!=0)
                                    {
                                      $EqtyAdjustThreePiece = mysqli_real_escape_string($con, $_POST['qty_adjust_three_piece']);
                                        if($UpE_LeftTotal>=$EqtyAdjustThreePiece)
                                        {
                                   // echo "$UpE_LeftTotal = $UpE_LeftTotal - $EqtyAdjustKurta <hr/>";exit();
                                      $UpE_LeftTotal = $UpE_LeftTotal - $EqtyAdjustThreePiece;
                                      $ESlipShortageDetails .= "<br/> $EqtyAdjustThreePiece (Qty Adjust) Added  ";

                                        }else
                                        {
                                          echo "Super QTY Shortage agr hey to Add ho gyee hey Dobara Add Karny ki zarurat nai !! <br/>  Please Enter Shortage details Turn by Turn and add Qty Adjust at the End <<< Click Back ";exit();
                                        }
                               
                                    }
 
/////////-------------------------------- for qty adjust section baad mein add karwaya end 
                                   $EqtyField = "'$UpE_Total','$Epiece_qty','$UpE_LeftTotal'";
                                   $oldCode=$UpE_id;
                              }
                          }
                          else
                          {
                          echo "Super QTY Shortage agr hey to Add ho gyee hey Dobara Add Karny ki zarurat nai !! <br/> Error: " . $result . "<br>" . $con->error."<br/> You cannot MAke Recieving Slip Because We Dont Have Any Sending Slip Data Regarding About This Nag ! So please Make Sending Slip First !! ";
                          exit();
                          }

                                  if($UpE_SlipType=="send")
                                  {
                                    $UPELEFT = $UPE_QtyCurrent - $Epiece_qty; 
                                  }else
                                  {
                                     $UPELEFT = $UpE_QtyLeft - $Epiece_qty; 
                                  }

                          if($UPELEFT<0 )
                          {
                            echo "Super QTY Shortage agr hey to Add ho gyee hey Dobara Add Karny ki zarurat nai !! <br/> Please Check Your Quantity You enter <strong>$Epiece_qty</strong> Qty Pieces But In Our Record $UpE_QtyLeft Pieces Left From Packing to $UpE_CompanyName <button onclick='window.history.back()'>Go Back and Correct it</button> ";
                            exit();
                          }else if($EsendToId != $UpE_CompanyId)
                          {
                            echo "Super QTY Shortage agr hey to Add ho gyee hey Dobara Add Karny ki zarurat nai !! <br/> Please Check Your Your Packing Company Because You Are Recieving from <strong>$EsendToNAme </strong> But In Our Record $UPE_QtyCurrent Pieces Left From Packing to $UpE_CompanyName <button onclick='window.history.back()'>Go Back and Correct it</button> ";
                            exit();
                          }
                         
                          //------------------- for caluculation end 
                           
// $sql_nagQtyUpdate = "UPDATE nag_qty_details set status='inactive' WHERE id='$UpE_id'";
                         // $con->query($sql_nagQtyUpdate);
                    }

    if($Eslip=="send")
    {
        $EleftQty = $EtotalQty - $Epiece_qty;
        if($EleftQty<0)
        {
          header("Location: $locate?error=There is Not Enough Quantity of Pieces  !! ");
          exit();
        }
    }else if($Eslip=="recieve")
        {
          // agr koi problem aye to ye minus + kar dena hey 
            $EleftQty = $EtotalQty - $Epiece_qty;
            // for checking qunantity is not greater then total quanitiy of
            $q = abs($EtotalQty - $ConsatantNagQuantity);

                    if($Epiece_qty > $ConsatantNagQuantity && $EleftQty<$ConsatantNagQuantity)
                     {
                       header("Location: $locate?error=Please Check Your Quantity Again !! i think theres not enough Quantity to make a slip  ");
                       exit();
            

                     }else if($EleftQty>$ConsatantNagQuantity && $EtotalQty==$ConsatantNagQuantity)
                     {
                      echo "$EtotalQty + $Epiece_qty ..........$EleftQty>$ConsatantNagQuantity && $EtotalQty==$ConsatantNagQuantity";
                      exit();
                       header("Location: $locate?error=You Have to Send it For Sending Company First. Make Send Slip Not Recieve Slip for that");
                       exit();
                     }else if($EleftQty>$ConsatantNagQuantity)
                                 {
                       header("Location: $locate?error=You cannot Submit Recieve Slip Of this Nag Because Quanitity of Pieces You Required is Enough.Already This Nag have $q Pieces is waiting from Packing Comapny !! ");
                       exit();
                     }
         //////////////////////////////
       
    }

     


               
                if($Eslip == "send")
                {
                $EslipStatus = "napprove";
               // $UpE_LeftTotalsend = $UpE_Total + $Epiece_qty;
                 $EqtyField = "'$Epiece_qty','$Epiece_qty','$Epiece_qty'";
                }else{
                $EslipStatus = "pnapprove";
                }

                 if($EsendTo == 0)
                     {
  
                        $sql = "INSERT INTO was_accounts (name,total,total_limit,user_id,shop_id,status,type,notes, date_time) VALUES('$EsendTo1','0','0','$uid','$UShop','open','Company-Pack','User Account Created While Adding Slip Packing','$date')";
                        if ($con->query($sql) === TRUE) {
                         $EsendToId = mysqli_insert_id($con);
                         $EsendToNAme = $EsendTo1;
                          }
                 }else
                 {
                  $EsendTo1 =0; 
                 
                         $EsendToId = $EsendtoArr[0];
                         $EsendToNAme = $EsendtoArr[1];
                     }

   
            if($Eslip=="send")
            {
                $name = "S_";
            }else{
                $name = "R_";
            }

           
    // Place image in the folder 
   

if(!empty($_FILES["fileToUploadSlip"]["name"])) // yaha sy kam shuru karna hey 
{
     $newname_ForSlip = $name . $Eslip_type."_". $max_id ."_shop_".$EshopId.".jpg";
// Image Upload Code written here 
$target_dir = "uploads/packing_slips/";
$target_file = $target_dir . basename($_FILES["fileToUploadSlip"]["name"]);
$uploadOk = 1;
$imageFileType = pathinfo($target_file,PATHINFO_EXTENSION);
    if($check = getimagesize($_FILES["fileToUploadSlip"]["tmp_name"]))
    {
    if($check !== false) {
        $uploadOk = 1;
    } else {

    header("location: $locate?error=File is not an image "); 

        $uploadOk = 0;
    }
}else
{
    header("location: $locate?error=You must have to Upload a Recipt Photo"); 
    

}

// Allow certain file formats
if($imageFileType != "jpg" && $imageFileType != "png" && $imageFileType != "jpeg"
&& $imageFileType != "gif" ) {

    header("location: $locate?error=Sorry, only JPG, JPEG, PNG & GIF files are allowed. "); 

    $uploadOk = 0;
}

if ($uploadOk == 0) {
    header("location: $locate?error=Sorry, your file was not uploaded. slip!");
// if everything is ok, try to upload file
} else {
           
          //-------------- for resizing and convert image to jpg
            $path = "uploads/packing_slips/";
            $img = $_FILES["fileToUploadSlip"]["tmp_name"];

$dst = $path . $newname_ForSlip;

if (($img_info = getimagesize($img)) === FALSE)
{
  die("Image not found or not an image");
}

$width = $img_info[0];
$height = $img_info[1];
$newWidth = 800;
$newHeight = 800;
switch ($img_info[2]) {
  case IMAGETYPE_GIF  : $src = imagecreatefromgif($img);  break;
  case IMAGETYPE_JPEG : $src = imagecreatefromjpeg($img); break;
  case IMAGETYPE_PNG  : $src = imagecreatefrompng($img);  break;
  default : die("Unknown filetype");
}

$tmp = imagecreatetruecolor($newWidth, $newHeight);
imagecopyresampled($tmp, $src, 0, 0, 0, 0, $newWidth, $newHeight, $width, $height);
imagejpeg($tmp, $dst);
//-----------------------------------------
            $all_ok = 1;

                  
            
        }
}
// image code ends here
//---------------------------------------------------------------------------------------------------------------------------
// Image Upload Code written here 
if(!empty($_FILES["fileToUploadUser"]["name"]))
{
    $newname_Foruser = $name ."sl_". $max_id . "_". "u_" . $uid ."_shop_".$EshopId.".jpg";

$target_dir = "uploads/packing_slips/";
$target_file = $target_dir . basename($_FILES["fileToUploadUser"]["name"]);
$uploadOk = 1;
$imageFileType = pathinfo($target_file,PATHINFO_EXTENSION);
    if($check = getimagesize($_FILES["fileToUploadUser"]["tmp_name"]))
    {
    if($check !== false) {
        $uploadOk = 1;
    } else {

    header("location: $locate?error=File is not an image "); 

        $uploadOk = 0;
    }
}else
{
    header("location: $locate?error=You must have to Upload a User Photo"); 
    

}

// Allow certain file formats
if($imageFileType != "jpg" && $imageFileType != "png" && $imageFileType != "jpeg"
&& $imageFileType != "gif" ) {

    header("location: $locate?error=Sorry, only JPG, JPEG, PNG & GIF files are allowed. "); 

    $uploadOk = 0;
}

 if ($uploadOk == 0) {
    header("location: $locate?error=Sorry, your file was not uploaded. user!");
// if everything is ok, try to upload file
} else {
            //-------------- for resizing and convert image to jpg
            $path = "uploads/packing_slips/";
            $img = $_FILES["fileToUploadUser"]["tmp_name"];

$dst = $path . $newname_Foruser;

if (($img_info = getimagesize($img)) === FALSE)
{
  die("Image not found or not an image");
}

$width = $img_info[0];
$height = $img_info[1];
$newWidth = 800;
$newHeight = 800;
switch ($img_info[2]) {
  case IMAGETYPE_GIF  : $src = imagecreatefromgif($img);  break;
  case IMAGETYPE_JPEG : $src = imagecreatefromjpeg($img); break;
  case IMAGETYPE_PNG  : $src = imagecreatefrompng($img);  break;
  default : die("Unknown filetype");
}

$tmp = imagecreatetruecolor($newWidth, $newHeight);
imagecopyresampled($tmp, $src, 0, 0, 0, 0, $newWidth, $newHeight, $width, $height);
imagejpeg($tmp, $dst);
//-----------------------------------------
        }


}
// image code ends heree
// shortage section starts

if($Eslip == "recieve")
{
  if($EShortType == "0")
{
 $EShortageId = 0; 

}else
{  

   $sql_shortage = "INSERT INTO shortage_details (type,details, qty,kurta_qty, damage_kurta_qty, three_piece_qty, damage_three_piece_qty,mill_kurta_qty,mill_three_piece_qty , mill_name,design_id, design_no, slip_id, user_id,shop_id,date_time,status,damage_send_to,to_short_kurta,to_short_three_piece,mill_short_kurta,mill_short_three_piece) 
   VALUES('embroidery','$EShortageDetails','$EShortageQty','$EShortKurta','$EDamageKurtaPiece','$EShortThreePiece','$EDamageThreePiece','$EMillShortKurta','$EMillShortThreePiece','0','0','$EnagId','$max_id','$EuId','$EshopId','$date','inactive','$EDamageSendTo','$Eto_short_kurta','$Eto_short_three_piece','$Eto_Mill_short_kurta','$Eto_Mill_short_three_piece')";
if ($con->query($sql_shortage) === TRUE) {
  // if any thing i want to add in here while adding shortage details so i can add here 
                    $EShortageId = mysqli_insert_id($con);

}else
{
  echo "error $sql_shortage".$con->error;
  echo "<br/>Here Comes Major Error in Software ... If you getting this error Again and again please Contact your Developer As Soon As Possible  ";
  exit();
}
}
}
 $EShortageId = 0; 
// shortage section Ends 
                   
 $sql = "INSERT INTO was_packing_slips (slip, slip_type, reciever_name, user_id,shop_id, nag_id, app_by, piece_qty, send_to,sendto_name,user_photo,slip_photo,slip_status,notes,date_time,oldcode,shortage_qty,shortage_id) VALUES('$Eslip','$Eslip_type','$Erec_name','$EuId','$EshopId','$EnagId','$Approved_By','$Epiece_qty','$EsendToId','$EsendToNAme','$newname_Foruser','$newname_ForSlip','$EslipStatus','empty','$date','$oldCode','$EShortageQty','$EShortageId')";
                   if ($con->query($sql) === TRUE) {

                    $EslipId = mysqli_insert_id($con);
                    // if ka else part khatam ho rha recieve wala 
                      $sql_nagQty= "INSERT INTO nag_qty_details (qty_details,nag_id, code, slip_id, company_id, company_name, qty_total, qty,qty_left,slip_type,slip_for,status,user_id,shop_id,date_time) VALUES('$ESlipShortageDetails','$EnagId','$Ecode','$EslipId','$EsendToId','$EsendToNAme',$EqtyField,'$Eslip','$Eslip_type','inactive','$EuId','$EshopId','$date')";

                                      if ($con->query($sql_nagQty) === TRUE) {
                    //for notification echo 
                                                    $submitId = $EslipId;
                                                        $notificationSubject = "New Packing ".$Eslip." Slip Waiting For Approval - Slip # :".$submitId;
///////////// for making a story about nag 

                                                        $nameForNagSubject = $Eslip."Packing Slip Submit for ".$Eslip_type." of Nag #:".$EnagId." Waiting For Approval";
                                                        $nameForNagdetails = $Eslip."Packing Slip Submit for ".$Eslip_type." of Nag #:".$EnagId." Waiting For Approval <br /><strong> Reciever Name :</strong>".$Erec_name."<br /><strong> Quantity :</strong>".$Epiece_qty." <br /><strong>Company Name :</strong>".$EsendToNAme;

                                                        $sql1= "INSERT INTO nag_story (nag_id, subject, details, quantity, type, left_qty,shop_id,user_id,date_time) VALUES('$EnagId','$nameForNagSubject','$nameForNagdetails','$Epiece_qty','$Eslip','$EtotalQty','$EshopId','$uid','$date')";
                                                        $con->query($sql1);

//-------------------------------------------------
//////////// for notification of slip
                                                        $sql2 = "INSERT INTO was_notification (subject, activity_type, source_id, parent, date_time, status,shop_id) VALUES('$notificationSubject','packing_slips','$submitId','$uid','$date','unread','$EshopId')";
    
                                                                         if ($con->query($sql2) === TRUE) {

                                                                             
                                                                                echo "<script type='text/javascript'>alert('Added SuccessFully !')</script>";

                                                                         }else {
                                                                             echo "Error: " . $sql2 . "<br>" . $con->error;
                                                                      }
//----------------------------------------------
                                       } else {
                       echo "Error: " . $sql_nagQty . "<br>" . $con->error;
                            }
                } else {
                          echo "Error: " . $sql . "<br>" . $con->error;
                       }

}


include('header.php');
?>
            
            <div class="page-inner">
                <div class="page-title">
                    <h3>Packing Slips</h3>
                    <div class="page-breadcrumb">
                       
                    </div>
                </div>
                <div id="main-wrapper">
                    <div class="row">
                    <div class="col-md-12">
                            <div class="panel panel-white">
                                <div class="panel-heading clearfix">
                                    <h4 class="panel-title">Add New Packing Slips </h4>
                                </div>

                                <div id="form1" class="panel-body visible">
                                <div class="well well-sm">
                                       
                                        <p>Please Fill All The fields For Packing Slip.</p>
                                    </div>
                                    <form name="entry1_form" action="<? echo $locate; ?>" method="post" enctype="multipart/form-data" onsubmit="return btnsubmt();">
                                    <div class="form-group col-md-4">
                                            <label class="control-label"><strong>Slip Type <span class="text-danger">*</span></strong></label>
                                            <? if($showUpdate)
                                        { ?>
                                            <select class="form-control m-b-sm req" id="slip" name="slip" required>
                                                <option value="recieve">
                                                    Recieved Slip
                                                </option>
                                                <option value="send">
                                                    Sending Slip
                                                </option>
                                                
                                            </select>
                                       <? }else
                                        {?>
                                        <select class="form-control m-b-sm req" id="slip" name="slip" onchange="slipType(this)" required>
                                                <option value="0">
                                                    Select Slip Type
                                                </option>
                                                <option value="send">
                                                    Sending Slip
                                                </option>
                                                <option value="recieve">
                                                    Recieved Slip
                                                </option>
                                            </select>


                                        <? } ?>
                                            
                                    </div>
                                     <div class="form-group col-md-4">
                                            <label class="control-label"><strong>Slip For<span class="text-danger">*</span></strong></label>
                                           
                                            <select class="form-control m-b-sm req" id="slip_type" name="slip_type" required>
                                                <option value="packing">
                                                   Packing
                                                </option>
                                            </select>
                                                
                                            
                                    </div>
                                    <div class="form-group col-md-4">
                                            <label class="control-label"><strong>Reciever Name<span class="text-danger">*</span></strong></label>
                                            <input type="text" id="reciever_name" name="reciever_name" placeholder="Reciever Name" class="form-control req"> 
                                    </div>

                                    <div class="form-group col-md-4">
                                      <label for="exampleInputEmail1" class="control-label"><strong>Nag<span class="text-danger">*</span></strong></label>
                                      <select class="js-states form-control req" tabindex="-1" style="display: none; width: 100%" id="design_no" name="design_no" onchange="getComboA(this)">
                                        <optgroup label="All Nags">
                                          <?php echo $nag_list; ?>
                                        </optgroup>
                                      </select>

                                    </div>

                                         <? if($showUpdate)
                                        { ?>
                                         <div class="form-group col-md-1">
                                            <label for="exampleInputEmail1" class="control-label"><strong>Slip Code<span class="text-danger">*</span></strong></label>
                                            <input type="text" name="code" class="form-control req" id="code" value="<? echo $Ucode; ?>"  style="text-transform:uppercase" >
                                            <input type="text" name="codevalue" class="form-control " id="codevalue" value="<? echo $Ucode; ?>" style="display: none; width: 100%">
                                        </div>

                                         <div class="form-group col-md-2">
                                            <label for="exampleInputEmail1" class="control-label"><strong>Piece Quantity<span class="text-danger">*</span></strong></label>
                                            <input type="number" name="piece_qty" class="form-control req" id="piece_qty" value="<? echo $UQty; ?>">
                                        </div>

                                        <? }else
                                        {?>
                                         <div class="form-group col-md-1">
                                            <label for="exampleInputEmail1" class="control-label"><strong>Slip Code<span class="text-danger">*</span></strong></label>
                                            <input type="text" name="code" class="form-control req" id="code"  style="text-transform:uppercase" >
                                            <input type="text" name="codevalue" class="form-control" id="codevalue" value="c<? echo $max_id; ?>" style="display: none; width: 100%">
                                        </div>
                                         <div class="form-group col-md-2">
                                            <label for="exampleInputEmail1" class="control-label"><strong>Piece Quantity<span class="text-danger">*</span></strong></label>
                                            <input type="number" name="piece_qty" class="form-control req" id="piece_qty" placeholder="Enter Quantity ">
                                        </div>

                                        <?}?>


                                        <div class="form-group col-md-2">
                                            <label for="exampleInputEmail1" class="control-label"><strong>Company Name<span class="text-danger">*</span></strong></label>
                                             <select class="js-states form-control" tabindex="-1" style="display: none; width: 100%" id="send_to" name="send_to" onchange="check_customer1()">
                                            <optgroup label="All Nags">
                                            <?php echo $comp_list; ?>
                                           </optgroup>

                                      
                                            </select>
                                        </div>
                                        <? if(!$showUpdate){ ?>
                                        <div class="form-group col-md-3">
                                            <label for="exampleInputEmail1" class="control-label"><strong>New Company <span class="text-danger">If Company is New *</span></strong></label>
                                            <input type="text" name="send_too" class="form-control" id="send_too" placeholder="Enter New Company Name">
                                            
                                        </div>
                                          <!-- shoratage quantity of nags if tthe want to enter -->
                                        <div class="form-group col-md-6">
                                            <label for="exampleInputEmail1" class="control-label"><strong>Shortage Qty </strong><span class="text-info">Plain Piece Shortage  Pack</span></label>
                                            <input type="number" name="shortage_qty" class="form-control" id="shortage_qty" placeholder="Quanitity That Shortage"  onchange="shortage()">
                                            
                                        </div>

                                      
                                       
                                        <? }else
                                        {?>
                                         <div class="form-group col-md-3">
                                            <label for="exampleInputEmail1" class="control-label"><strong>New Company <span class="text-danger">If Company is New *</span></strong></label>
                                            <input type="text" name="send_too" class="form-control" id="send_too" value="0" readonly>
                                            
                                        </div>

                                          <!-- shoratage quantity of nags if tthe want to enter -->
                                        <div class="form-group col-md-6">
                                            <label for="exampleInputEmail1" class="control-label"><strong>Shortage Qty </strong><span class="text-info">Plain Piece Shortage  Pack</span></label>
                                            <input type="number" name="shortage_qty" class="form-control" id="shortage_qty" value="0"  onchange="shortage()">
                                            
                                        </div>
                                      
                                        <?

                                          } ?>

                                          <div class="form-group col-md-6">
                                            <label for="exampleInputEmail1" class="control-label"><strong>Shortage Type </strong></label>
                                           <select id="shortage_type" name="shortage_type" onchange="check_shortage()" class="js-states form-control">
                                             <option value="0">
                                               Select Type
                                             </option>
                                             <option value="kurta">
                                               Kurta
                                             </option>
                                             <option value="three-piece">
                                               Three Piece
                                             </option>
                                           </select>
                                            
                                        </div>
                                        <div id="shortage_div" class="hidden col-md-12 ">
                                         <div class="form-group col-md-6">
                                            <label for="exampleInputEmail1" class="control-label"><strong>Kurta Shortage </strong><span class="text-info">Packing Company ky Naam jo ho gi</span></label>
                                            <input type="number" name="short_kurta" class="form-control" id="short_kurta" value="0" onchange="shortage_kurta()">
                                            
                                        </div>


                                      <div class="row">
                                          <div class="form-group col-md-6">
                                            <label for="exampleInputEmail1" class="control-label"><strong>Mill Kurta Shortage </strong><span class="text-info">Mill ky Naam jo ho gi</span></label>
                                            <input type="number" name="mill_short_kurta" class="form-control" id="mill_short_kurta" value="0" onchange="shortage_mill_kurta()">
                                            
                                          </div>
                                           
                                       </div>
                                     <div class="row">
                                       <div class="form-group col-md-6">
                                            <label for="exampleInputEmail1" class="control-label"><strong>Damage Piece </strong><span class="text-info">Wapsi Nag Mein Jo Jaye gi</span></label>
                                            <input type="number" name="damage_piece_kurta" class="form-control" id="damage_piece_kurta" value="0" onchange="shortage_damage_kurta()">
                                            
                                          </div>
                                          <div class="form-group col-md-3">
                                            <label for="exampleInputEmail1" class="control-label"><strong>Damage From </strong><span class="text-info">Damage From Company   </span></label><br/>
                                           <select id="damage_send_to_kurta" name="damage_send_to_kurta" class="js-states form-control">
                                             <!-- <option value="mill">Mill</option> -->
                                             <option value="company">Packing Company</option>
                                           </select>
                                          </div>
                                            <div class="form-group col-md-3">
                                            <label for="exampleInputEmail1" class="control-label"><strong>Qty Adjust </strong><span class="text-info">Qty Adjust with Code   </span></label><br/>
                                            <input type="number" name="qty_adjust_kurta" class="form-control" id="qty_adjust_kurta" value="0" onchange="qty_adjust_kurtafunctoin()">
                                          
                                          </div>  
                                      </div>
                                        </div>
                                    <div id='shortage_three_div' class="col-md-12 hidden">
                               <div class="row">
                                          <div class="form-group col-md-3">
                                            <label for="exampleInputEmail1" class="control-label"><strong>3 Piece Shortage </strong><span class="text-info">Packing Company ky Naam jo ho gi</span></label>
                                            <input type="number" name="three_piece_shortage" class="form-control" id="three_piece_shortage" value="0" onchange="shortage_tpiece()">
                                            
                                        </div>
                                         


                                
                                          <div class="form-group col-md-3 ">
                                            <label for="exampleInputEmail1" class="control-label"><strong>Mill 3 Piece Shortage </strong><span class="text-info">Mill ky Naam jo ho gi</span></label>
                                            <input type="number" name="mill_three_piece_shortage" class="form-control" id="mill_three_piece_shortage" value="0" onchange="shortage_mill_tpiece()">
                                            
                                        </div>
                                       
                                              <div class="form-group col-md-3">
                                            <label for="exampleInputEmail1" class="control-label"><strong>Damage 3 piece </strong><span class="text-info">Wapsi Nag Mein Jo Jaye gi</span></label>
                                            <input type="number" name="damage_piece_threePiece" class="form-control" id="damage_piece_threePiece" value="0" onchange="shortage_damage_tpeiece()">
                                            
                                          </div>  
                                          <div class="form-group col-md-3">
                                            <label for="exampleInputEmail1" class="control-label"><strong>Damage From </strong><span class="text-info">Damage From Company   </span></label><br/>
                                           <select id="damage_send_to_three_piece" name="damage_send_to_three_piece" class="js-states form-control">
                                             <!-- <option value="mill">Mill</option> -->
                                             <option value="company">Packing Company</option>
                                           </select>
                                          </div> 
                                          <div class="form-group col-md-3">
                                            <label for="exampleInputEmail1" class="control-label"><strong>Qty Adjust </strong><span class="text-info">Qty Adjust with Code   </span></label><br/>
                                            <input type="number" name="qty_adjust_three_piece" class="form-control" id="qty_adjust_three_piece" value="0" onchange="qty_adjust_tpeiece()" >
                                          
                                          </div>   

                                </div>
                                    </div>
                                    <div class="row hidden" id="superqty">
                                       <div class="form-group col-md-6">
                                            <label for="exampleInputEmail1" class="control-label"><strong>Super Qty Adjust</strong><span class="text-info">is ko use karny ky lie pehly qty adjust dalna pary ga   </span></label><br/>
                                            <input type="number" name="super_qty_adjust" class="form-control" id="super_qty_adjust" value="0"   >
                                          
                                          </div> 
                                          <div class="form-group col-md-2">
                                            <label for="exampleInputEmail1" class="control-label"><strong>Status</strong><span class="text-info">Status About Shortage  </span></label><br/>
                                            <input type="text" name="super_qty_adjust_status" class="form-control" id="super_qty_adjust_status" value="0"   >
                                          
                                          </div>
                                          <div class="form-group col-md-4">
                                            <label for="exampleInputEmail1" class="control-label"><strong>Super Qty Send to </strong><span class="text-info">is ko use karny ky lie pehly qty adjust dalna pary ga </span></label><br/>
                                             <select id="super_qty_adjust_send_to" name="super_qty_adjust_send_to" class="js-states form-control">
                                              <? echo $SuperQtyAdjustList; ?>
                                           </select>
                                          </div>  

                                           <div class="form-group col-md-6">
                                            <label for="exampleInputEmail1" class="control-label"><strong>Super Qty  Mill Adjust</strong><span class="text-info">is ko use karny ky lie pehly qty adjust dalna pary ga   </span></label><br/>
                                            <input type="number" name="super_qty_adjust_mill" class="form-control" id="super_qty_adjust_mill" value="0"   >
                                          
                                          </div> 
                                          <div class="form-group col-md-2">
                                            <label for="exampleInputEmail1" class="control-label"><strong>Status</strong><span class="text-info">Status About Shortage  </span></label><br/>
                                            <input type="text" name="super_qty_adjust_mill_status" class="form-control" id="super_qty_adjust_mill_status" value="0"   >
                                          
                                          </div> 
                                          <div class="form-group col-md-4">
                                            <label for="exampleInputEmail1" class="control-label"><strong>Super Qty  Mill Send to </strong><span class="text-info">is ko use karny ky lie pehly qty adjust dalna pary ga </span></label><br/>
                                             <select id="super_qty_adjust_send_to_mill" name="super_qty_adjust_send_to_mill" class="js-states form-control">
                                              <? echo $SuperQtyAdjustList; ?>
                                           </select>
                                          </div>  

                                    </div>
                                      



                                    <div id="container" class="col-md-12"></div>

                                       <div class="col-md-12">
                                            <div class="input-group form-group col-md-6">
                                              <label for="slipPhoto" class="control-label"><strong>Slip Photo</strong></label>
                                              <div style="position:relative;">
                                              <a class='btn btn-primary' href='javascript:;'>
                                              Choose File...
                                              <input type="file" name="fileToUploadSlip" id="fileToUploadSlip" style='position:absolute;z-index:2;top:0;left:0;filter: alpha(opacity=0);-ms-filter:"progid:DXImageTransform.Microsoft.Alpha(Opacity=0)";opacity:0;background-color:transparent;color:transparent;' name="file_source" size="40"  onchange='$("#upload-file-info-slip").html($(this).val());'>
                                              </a>
                                              &nbsp;
                                              <span class='label label-info' id="upload-file-info-slip"></span>
                                              </div>
                                            </div>

                                            <div class="input-group form-group col-md-4">
                                              <label for="userPhoto" class="control-label"><strong>User Photo</strong></label>
                                             <div style="position:relative;">
                                              <a class='btn btn-primary' href='javascript:;'>
                                              Choose File...
                                              <input type="file" name="fileToUploadUser" id="fileToUploadUser" style='position:absolute;z-index:2;top:0;left:0;filter: alpha(opacity=0);-ms-filter:"progid:DXImageTransform.Microsoft.Alpha(Opacity=0)";opacity:0;background-color:transparent;color:transparent;' name="file_source" size="40"  onchange='$("#upload-file-info-user").html($(this).val());'>
                                              </a>
                                              &nbsp;
                                              <span class='label label-info' id="upload-file-info-user"></span>
                                              </div>
                                            </div>
                                            <div class="form-group">
                                    <input type="submit" value="Add This +" name="submit"  class="btn btn-success btn-addon m-b-sm " id="btnsbm">
                                    <script type="text/javascript">
                                      function btnsubmt()
                                      {
                                        isOk = true;
                                        $(".req").each(function(){
                                          if($(this).val() == "" || $(this).val() == undefined)
                                          {
                                            isOk = false;
                                            $(this).focus();
                                          }
                                        });

                                        if($("#send_to").val() == "0" && $("#send_too").val() == "")
                                          {
                                            isOk = false;
                                            $(this).focus();
                                          }
                                         
                                         if(!isOk)
                                         {
                                           alert("Please Fill All Required fields");
                                         }else
                                         {
                                          var btnsbm = document.getElementById("btnsbm");
                                         btnsbm.className = "btn btn-success btn-addon m-b-sm disabled";
                                         }
                                        return isOk;
                                      }
                                    </script>   
                                             </div>
                                  </div>

                                             
                                             </form>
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
            <? include("footer_nav.php"); ?>
            
        </nav>
        <div class="cd-overlay"></div>
        <script type="text/javascript">
        

           function getComboA(selectObject) {
    var value = selectObject.value;  
   
     var itemArray = value.split(" ");
             var item_id = itemArray.slice(0,1);
      var container = document.getElementById("container");

      while (container.hasChildNodes()) {
                container.removeChild(container.lastChild);
            }

      var iframe = document.createElement('iframe');
              iframe.setAttribute('width', '100%'); 
              iframe.setAttribute('height', '250'); 

            iframe.src = 'quick_details.php?id='+item_id;
            container.appendChild(iframe);
  }
 function update_shortage()
  {
     
     var shortage_qty = document.getElementById("shortage_qty");
     var short_kurta = document.getElementById("short_kurta");
     var short_kameez = document.getElementById("short_kameez");
     var short_shalwar = document.getElementById("short_shalwar");
     var short_duppata = document.getElementById("short_duppata");

             var piece_qty = document.getElementById("piece_qty");
     shortage_qty.value = "";

     shortage_qty.value = parseInt(short_shalwar.value) + parseInt(short_kurta.value) + parseInt(short_kameez.value) + parseInt(short_duppata.value);


  }

  function shortage()
           {

             var piece_qty = document.getElementById("piece_qty");
             var shortage_qty = document.getElementById("shortage_qty");

              piece_qty.value = piece_qty.value - shortage_qty.value;
           }
           function shortage_kurta()
           {

             var piece_qty = document.getElementById("piece_qty");
             var short_kurta = document.getElementById("short_kurta");

              piece_qty.value = piece_qty.value - short_kurta.value;
           }

           function shortage_mill_kurta()
           {

             var piece_qty = document.getElementById("piece_qty");
             var short_shalwar = document.getElementById("mill_short_kurta");

              piece_qty.value = piece_qty.value - short_shalwar.value;
           }

           function shortage_tpiece()
           {

             var piece_qty = document.getElementById("piece_qty");
             var short_kameez = document.getElementById("three_piece_shortage");

              piece_qty.value = piece_qty.value - short_kameez.value;
           }

           function shortage_mill_tpiece()
           {

             var piece_qty = document.getElementById("piece_qty");
             var short_duppata = document.getElementById("mill_three_piece_shortage");

              piece_qty.value = piece_qty.value - short_duppata.value;
           }

           function shortage_damage_kurta()
           {

             var piece_qty = document.getElementById("piece_qty");
             var short_duppata = document.getElementById("damage_piece_kurta");

              piece_qty.value = piece_qty.value - short_duppata.value;
           }
           function qty_adjust_kurtafunctoin()
           {

             var piece_qty = document.getElementById("piece_qty");
             var qty_adjust_kurta = document.getElementById("qty_adjust_kurta");

              piece_qty.value = piece_qty.value - qty_adjust_kurta.value;
           }

           function shortage_damage_tpeiece()
           {

             var piece_qty = document.getElementById("piece_qty");
             var short_duppata = document.getElementById("damage_piece_threePiece");

              piece_qty.value = piece_qty.value - short_duppata.value;
           }
           function qty_adjust_tpeiece()
           {

             var piece_qty = document.getElementById("piece_qty");
             var qty_adjust_three_piece = document.getElementById("qty_adjust_three_piece");

              piece_qty.value = piece_qty.value - qty_adjust_three_piece.value;
           }
  function check_customer1()
           {

             var send_to = document.getElementById("send_to");
             var send_to1 = document.getElementById("send_too");

             send_to1.value = "0";

             var check = send_to.options[send_to.selectedIndex].value;
            
             if(check == 0)
             {

             send_to1.disabled = false;
             send_to1.value = "";
             }
           }

           function check_shortage()
           {

             var shortage_type = document.getElementById("shortage_type");
             var shortage_three_div = document.getElementById("shortage_three_div");
             var shortage_div = document.getElementById("shortage_div");
             var superqty_div = document.getElementById("superqty");

             

             var check = shortage_type.options[shortage_type.selectedIndex].value;
            
             if(check == 0)
             {

              shortage_three_div.className  = "hidden col-md-12 ";
              shortage_div.className  = "hidden col-md-12 ";
              superqty_div.className = "row hidden";

             }else if(check == "kurta")
             {
              shortage_three_div.className  = "hidden col-md-12 ";
              shortage_div.className  = "visible col-md-12 ";
              superqty_div.className = "row visible";
              
             }else{

              shortage_three_div.className  = "visible col-md-12 ";
              shortage_div.className  = "hidden col-md-12 ";
              superqty_div.className = "row visible";
              

             }
           }

           function slipType(selectObject) {


            var value = selectObject.value; 

             var itemArray = value.split(" ");
             var item_id = itemArray.slice(0,1);
             var code = document.getElementById("code");
             var codevalue = document.getElementById("codevalue");
            
             var slip = document.getElementById("slip");
             
             var check = slip.options[slip.selectedIndex].value;
            if(check == "recieve")
             {
             code.value="";
             code.disabled = false;
             
             }else if(check == "send")
             {

            
             code.value = codevalue.value;
             }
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
        <script src="assets/plugins/summernote-master/summernote.min.js"></script>
        <script src="assets/plugins/bootstrap-datepicker/js/bootstrap-datepicker.js"></script>
        <script src="assets/plugins/bootstrap-colorpicker/js/bootstrap-colorpicker.js"></script>
        <script src="assets/js/modern.min.js"></script>
        <script src="assets/plugins/select2/js/select2.min.js"></script>
        <script src="assets/js/pages/form-elements.js"></script>
        <script src="assets/js/pages/form-select2.js"></script>


        
    </body>
</html>