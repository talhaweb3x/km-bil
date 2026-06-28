<?php
include('connect_to_mysql.php') ;
include('session.php');

$locate = "delete.php";

if (isset($_GET['id']) && isset($_GET['type'])) {

        $id_to_delete = $_GET['id'];
        $type = $_GET['type'];
        $AllExecute = 0;
         $ok = false;
         // echo $type;exit();

function deleteAndReturn($fid,$ftype)
{
  global $con,$uid,$UShop,$AllExecute,$ok;


   $sql = mysqli_query($con, "SELECT * FROM was_invoice p where p.invoice_id='$fid' ");
   $productCount = mysqli_num_rows($sql); // count the output amount
   if ($productCount > 0) {
       while($row = mysqli_fetch_array($sql)){ 
          $id = $row["id"];
             $SInvoiceId = $row["invoice_id"];
             $SitemName = $row["item_name"];
             $StotalItems = $row["total_items"];
             $Sitemid = $row["item_id"];
             $Sitemrate = $row["item_rate"];
             $SitemQty = $row["item_quantity"];
             $SitemTotal = $row["item_total"];
             $SitemDiscount = $row["item_discount"];
             $SpayAmount = $row["pay_amount"];
             $SamountToPay = $row["amount_to_pay"];
             $ScustId = $row["cust_id"];
             $ScustName = $row["cust_name"];
             $SsubTotal = $row["sub_total"];
             $Sstatus = $row["status"];
             $SdateTime = $row["date_time"];
             $SdueDate = $row["due_date"];
             $Snotes = $row["notes"];
             $Suserid = $row["user_id"];
             $SshopId = $row["shop_id"];
             $SuserName = $row["cust_name"];
             $SshopName = $row["shop_name"];

             $EdateTime = date('Y-m-d H:i:s');
 
                // yaha par nag wala b add kia 
             if($ftype=="Bill")
             {

              $sqlProduct = mysqli_query($con, "SELECT * FROM was_package p where p.id='$Sitemid' ");
                $productCount = mysqli_num_rows($sqlProduct); // count the output amount
                if ($productCount > 0) {
                  while($row = mysqli_fetch_array($sqlProduct)){  
                      $PQty = $row["quantity"];
                    }
                  }

                $ELeftQuantity = $SitemQty + $PQty;
                $sqlItemQty = "UPDATE was_package set quantity='$ELeftQuantity' where id='$Sitemid'";
             

                $storySubject = mysqli_real_escape_string($con,"Invoice Deleted <a href='invoice_show.php?id=$SInvoiceId&type=producs'> Invoice #: ".$SInvoiceId."</a>");
                $storyDetails = mysqli_real_escape_string($con,"Invoice Deleted <a href='invoice_show.php?id=$SInvoiceId&type=producs'> Invoice #: ".$SInvoiceId."</a> <br/> Return ".$SitemQty." Pieces  <br/> QTY Details : = ( Invoice_QTY ) $SitemQty + (Current)$PQty = (Left)$ELeftQuantity  ");

                $sqlProductStory = "INSERT INTO nag_story (nag_id,subject,details,quantity,type,left_qty, shop_id, user_id, date_time) VALUES('$Sitemid','$storySubject','$storyDetails','$SitemQty','invoice-delete','$ELeftQuantity','$UShop','$uid','$EdateTime')";

                if($con->query($sqlItemQty) === TRUE && $con->query($sqlProductStory) === TRUE )
                {
                  // do something if you want n
                  $ok = true;
                }else
                {
                  echo " theres problem in updating quantity and other please contact developer"; 


                  break;
                }

             }else
             {
              $sqlProduct = mysqli_query($con, "SELECT * FROM was_product p where p.id='$Sitemid' ");
                $productCount = mysqli_num_rows($sqlProduct); // count the output amount
                if ($productCount > 0) {
                  while($row = mysqli_fetch_array($sqlProduct)){  
                      $PQty = $row["quantity"];
                    }
                  }

                $ELeftQuantity = $SitemQty + $PQty;
                $sqlItemQty = "UPDATE was_product set quantity='$ELeftQuantity' where id='$Sitemid'";
             

                $storySubject = mysqli_real_escape_string($con,"Invoice Deleted <a href='invoice_show.php?id=$SInvoiceId&type=producs'> Invoice #: ".$SInvoiceId."</a>");
                $storyDetails = mysqli_real_escape_string($con,"Invoice Deleted <a href='invoice_show.php?id=$SInvoiceId&type=producs'> Invoice #: ".$SInvoiceId."</a> <br/> Return ".$SitemQty." Pieces  <br/> QTY Details : = ( Invoice_QTY ) $SitemQty + (Current)$PQty = (Left)$ELeftQuantity  ");

                $sqlProductStory = "INSERT INTO product_story (nag_id,subject,details,quantity,type,left_qty, shop_id, user_id, date_time) VALUES('$Sitemid','$storySubject','$storyDetails','$SitemQty','invoice-delete','$ELeftQuantity','$UShop','$uid','$EdateTime')";

                if($con->query($sqlItemQty) === TRUE && $con->query($sqlProductStory) === TRUE )
                {
                  // do something if you want n
                  $ok = true;
                }else
                {
                  echo " theres problem in updating quantity and other please contact developer"; 


                  break;
                }
             }

             // end nag wala 
          

            
      } // while loop end
       if($ok)
             {
              $sql_customer = mysqli_query($con, "SELECT * FROM was_accounts a where a.id = '$ScustId' and a.shop_id='$UShop' ORDER BY a.date_time DESC");
              $productCount = mysqli_num_rows($sql_customer); // count the output amount
              if ($productCount > 0) {
                  while($row = mysqli_fetch_array($sql_customer)){ 
                           $Cid = $row["id"];
                           $Cname = $row["name"];
                           $CTotal = $row["total"];
                  }
                 } 

//                  if($SpayAmount!='0')
//                  {
//                    $sqlFetchCash = mysqli_query($con, "SELECT * from was_accounts where name ='cash' Limit 1");
//                    $productCount = mysqli_num_rows($sqlFetchCash); // count the output amount
//                    if ($productCount > 0) {
//                            while($row = mysqli_fetch_array($sqlFetchCash)){ 
//                                 $CashAccountId = $row["id"];
//                                 $CashAccountName = $row["name"];
//                               }
//                             }

// // ye yaha sy dekhna hey agy 


//                    // $Adetails = "Invoice Delete and Return Cash <a href='invoice_show.php?id=$SInvoiceId&type=producs'> Invoice #: ".$SInvoiceId."</a> <br/> <span class='InvDetails'> <br/> Amount that return : $SpayAmount </span>";
//                    // $Adetails = mysqli_real_escape_string($con,$Adetails);
//                    // $sql_cash = "INSERT INTO was_account_details (account_id,name,details,pageno,amount,type,balance, user_id, shop_id,data_type, date_time) VALUES('$CashAccountId','$CashAccountName','$Adetails','0','$SpayAmount','dr','0','$uid','$UShop','cancell','$EdateTime')";
//                    // if ($con->query($sql_cash) === TRUE  ) {
//                    //   $AllExecute = 1;

//                    // }else
//                    // {
//                    //   echo " theres problem in updating Account Balance and other please contact developer"; 
  
//                    //   break;
//                    // }

//                  }// spayamount wala if

                //  if($SamountToPay>'0')
                //  {

                //   $sqlFetchCash = mysqli_query($con, "SELECT * from was_accounts where id ='$ScustId' Limit 1");
                //    $productCount = mysqli_num_rows($sqlFetchCash); // count the output amount
                //    if ($productCount > 0) {
                //            while($row = mysqli_fetch_array($sqlFetchCash)){ 
                //                 $CashAccountId = $row["id"];
                //                 $CashAccountName = $row["name"];
                //                 $AccountBalance = $row["total"];
                //               }
                //             }


                //    $LefBalance = $AccountBalance - $SamountToPay;

                // $sqlItemQty = "UPDATE was_accounts set total='$LefBalance' where id='$ScustId'";

                //    $Adetails = "For <a href='invoice_show.php?id=$SInvoiceId&type=producs'> Invoice #: ".$SInvoiceId."</a  Delete and Return Entry  <br/> <span class='InvDetails'> <br/> Amount that return : $SamountToPay </span>";
                //    $Adetails = mysqli_real_escape_string($con,$Adetails);
                //    $sql_cash = "INSERT INTO was_account_details (account_id,name,details,pageno,amount,type,balance, user_id, shop_id,data_type, date_time) VALUES('$ScustId','$ScustName','$Adetails','0','$SamountToPay','cr','$LefBalance','$uid','$UShop','cancell','$EdateTime')";
                //    if ($con->query($sql_cash) === TRUE && $con->query($sqlItemQty) === TRUE  ) {

                //     //////////////doo here 
                //      $AllExecute = 1;

                //    }else
                //    {
                //      echo " theres problem in updating Account Balance and other please contact developer"; 
  
                //      break;
                //    }


                //  } // samounttopay wala if 

                 /////-------------------------------------------------------------starts-------------------------------------------------------------------------------
                  $sqlFetchAccountData = mysqli_query($con, "SELECT * from was_account_details where invoice_id= '$SInvoiceId' ");
                   $productCount = mysqli_num_rows($sqlFetchAccountData); // count the output amount
                   if ($productCount > 0) {
                           while($row = mysqli_fetch_array($sqlFetchAccountData)){ 
                                $ADid = $row["id"];
                                $AdAccountid = $row["account_id"];
                                $AdAccountName = $row["name"];
                                $AdAmount = $row["amount"];
                                $Adtype = $row["type"];
                                $AdInvoiceId = $row["invoice_id"];
                                $AdDataType = $row["data_type"];

                                if($AdDataType=="cash" || $AdDataType == "cashledger")
                                {
 

                                    $sqlDeleteAccountData = "UPDATE was_account_details set data_type='delete' where id='$ADid'";
                                    if ($con->query($sqlDeleteAccountData) === TRUE  )
                                    {
                                      $AllExecute = 1;

                                    }else
                                    {
                                      echo "$sqlDeleteAccountData".$con->error;
                                    echo "Theres problem while Deleting Account data please Contact developer Thank You ! ";exit();
                                    }

 
                                   

                                }else
                                {
                                  $sql_customer = mysqli_query($con, "SELECT * FROM was_accounts a where a.id = '$AdAccountid' and a.shop_id='$UShop' ");
                                $productCount = mysqli_num_rows($sql_customer); // count the output amount
                                if ($productCount > 0) {
                                    while($row = mysqli_fetch_array($sql_customer)){ 
                                             $ADAbalance = $row["total"];
                                             
                                    }
                                   }//sql_customer wala if
                                if($Adtype=='dr')
                                {
                                  $NewBalance = $ADAbalance - $AdAmount;

                                }else if($Adtype=='cr')
                                {
                                  $NewBalance = $ADAbalance + $AdAmount;

                                }

                                 $sqlUpdateAccountBalance = "UPDATE was_accounts set total='$NewBalance' where id='$AdAccountid'";
                                  if ($con->query($sqlUpdateAccountBalance) === TRUE  )
                                  {

                                    $sqlDeleteAccountData = "UPDATE was_account_details set data_type='delete' where id='$ADid'";
                                    if ($con->query($sqlDeleteAccountData) === TRUE  )
                                    {
                                      $AllExecute = 1;

                                    }else
                                    {
                                      echo "$sqlDeleteAccountData".$con->error;
                                    echo "Theres problem while Deleting Account data please Contact developer Thank You ! ";exit();
                                    }

 
                                  }else
                                  {
                                    echo "$sqlUpdateAccountBalance".$con->error;
                                    echo "Theres problem while updating Account balance please Contact developer Thank You ! ";exit();

                                  }

                                }

                                




                              }
                            }//sqlFetchAccountData wala if
/////--------------------------------------------------------ends-------------------------------------------------------------------
             }else // ok true hey to wo wala else 
             {

             }
  } // if ends 

            if($AllExecute=="1")
            {

            $sqlCancell = "UPDATE was_invoice set status='cancell' where invoice_id='$SInvoiceId'";
             if ($con->query($sqlCancell)){

                 return true;
             }else
             {
              echo "There problem doing cancell of invoice no $SInvoiceId";exit();
             }
            }else
            {
              return false;

            }
} // function ends

        $CheckFunction = deleteAndReturn($id_to_delete,$type);
        if($CheckFunction)
        {
           header("location: invoices.php?show=Invoice Cancell And Return SuccessFuly  ! "); 
           exit();
        }else
        {
          echo "Sorry Theres problem while Cancelling Please Contact developer";
          exit();
        }
}// isset wala if end 
else
{
  echo "Sorry Major Problem we cannot Delete this or cancel this Invoice ";exit();
}

 

?>
