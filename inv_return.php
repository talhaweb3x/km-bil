<?php
include('connect_to_mysql.php') ;
include('session.php');

$locate = "inv_return.php";

// for checking the page if its authenticate for this page or not 
checkPage($locate);


if (isset($_GET['error'])) {
$error = $_GET['error'];
    echo "<script type='text/javascript'>alert(' $error !')</script>";

}
 
if (isset($_GET['id'])) {
  $GetInvoiceId = $_GET['id'];



$allok = 0;
$countRow = 0;
$itemsListID = array();
$productArr = array();
$PreviousProductArr = array();

$result = mysqli_query($con, "SELECT * FROM was_invoice p where p.shop_id='$UShop' and p.invoice_id='$GetInvoiceId'");
if (mysqli_num_rows($result) > 0) {
    // output data of each row
    while($row = mysqli_fetch_assoc($result)) {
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
             $STotalDiscount = $row["total_discount"];
             $STotalPrice = $row["total_price"];
             $SdateTime = $row["date_time"];
             $SdueDate = $row["due_date"];
             $Snotes = $row["notes"];
             $Suserid = $row["user_id"];
             $SshopId = $row["shop_id"];
             $SuserName = $row["cust_name"];
             $SshopName = $row["shop_name"];
             $time = strtotime($SdateTime);
             $Dt = date("d-m-y g:i A", $time);

             $timedue = strtotime($SdueDate);
             $DtDue = date("d-m-y g:i A", $timedue);
             ///////////
             $sql_item = mysqli_query($con, "SELECT * FROM was_product p where p.id='$Sitemid' and p.shop_id='$UShop'");
             $productCount = mysqli_num_rows($sql_item); // count the output amont
             if ($productCount > 0) {
                 while($row = mysqli_fetch_array($sql_item)){ 
                          $Pid = $row["id"];
                          $Pdesign_no = $row["design_no"];
                          $Pprice = $row["price"];
                          $Ptype = $row["type"];
                          $Pquantity = $row["quantity"];
   
                          $productArr  += array($Pid=>$Pquantity);
                          $PreviousProductArr  += array($Pid=>$SitemQty);
                          $itemsListID[$countRow] = "<div class='well well-sm col-md-12' id='divHolders". $countRow ."'>
  <div class='form-group col-md-3 select2-visible-accessible' tabindex='1' id='itemno". $countRow ."'>
  <label class='control-label'><strong>Item <span class='text-danger'>*</span></strong></label>
  <select class='form-control select2' id='item_data". $countRow ."' onchange='check_item_data(". $countRow .")' name='itemno[]'>
  <option value='$Pid $Pdesign_no $Pprice $SitemQty'>$Pdesign_no - $Ptype ( $Pquantity Pieces )</option>
  </select>
</div><div class='form-group col-md-1' id='divQuantity'>
<label class='control-label'><strong>Qty <span class='text-danger'>*</span></strong></label>
<input class='form-control' id='item_quantity". $countRow ."' max='$SitemQty' min='0' onchange='check_item_qty(". $countRow .")' type='number' value='$SitemQty' name='item_quantity[]'></div>
<div class='form-group col-md-2' id='divRate'>
<label class='control-label'><strong>Rate (Rs)</strong></label>
<input class='form-control' id='item_rate". $countRow ."'  min='0' onchange='check_item_rate(". $countRow .")' type='number' value='$Sitemrate' name='item_rate[]'></div>
<div class='form-group col-md-2' id='divDiscount'>
<label class='control-label'><strong>Discount (Rs)</strong></label>
<input class='form-control' id='item_discount". $countRow ."'  min='0' onchange='check_item_discount(". $countRow .")' type='number' value='$SitemDiscount' name='item_discount[]'></div>
<div class='form-group col-md-3' id='divItemPrice'>
<label class='control-label'><strong>Amount (Rs) </strong></label>
<input class='item_total form-control' id='item_total". $countRow ."' min='0' onchange='check_item_total(". $countRow .")' type='number' value='$SitemTotal' name='item_total[]'>
</div>
<div class='form-group col-md-1' id='divItemDelete'><input class='btn btn-danger btn-addon m-b-sm' id='item_total1' onclick='removeFields(". $countRow .")'' type='button' value='-''></div>
</div>"; 

           
                              }
                            } else {
                          $itemsListID[$countRow] = "<option value='0'>Item Not Found </option>";
                             
                            }

             //////
             $countRow ++;

    }

} 
$allok = 0;

$result = mysqli_query($con, "SELECT max(id) ii FROM was_invoice");
if (mysqli_num_rows($result) > 0) {
    // output data of each row
    while($row = mysqli_fetch_assoc($result)) {
        $max_id= $row['ii'];
        $max_id++;
        $EInvoiceId = "Ret_".$GetInvoiceId;
    }
} 
     $items_list = "<option value='0'> Please Select Item </option>";
$sql_item = mysqli_query($con, "SELECT * FROM was_product p where p.quantity > 0 and p.shop_id='$UShop' ORDER BY p.date_time ASC");
$productCount = mysqli_num_rows($sql_item); // count the output amont
if ($productCount > 0) {
    while($row = mysqli_fetch_array($sql_item)){ 
             $Pid = $row["id"];
             $Pdesign_no = $row["design_no"];
             $Pprice = $row["price"];
             $Ptype = $row["type"];
             $Pquantity = $row["quantity"];





             $items_list .= "<option value='$Pid $Pdesign_no $Pprice $Pquantity'>$Pdesign_no - $Ptype ( $Pquantity Pieces )</option>";
           
    }
    } else {
    $items_list = "There is not Data Found ";
}

 // for retriveing data for select options 
$customer_list = "";
$sql_customer = mysqli_query($con, "SELECT * FROM was_accounts a where a.id = '$ScustId' and a.shop_id='$UShop' ORDER BY a.date_time DESC");
$productCount = mysqli_num_rows($sql_customer); // count the output amount
if ($productCount > 0) {
    while($row = mysqli_fetch_array($sql_customer)){ 
             $id = $row["id"];
             $name = $row["name"];
             $CTotal = $row["total"];
             $pandi = $row["pandi"];

             if($pandi==NULL)
             {
              $pandi = 'none';
             }
             $customer_list .= "<option value='$id $name $pandi'>$name</option>";
    }
} 

 if (isset($_POST['cust_details'])) {
    
    if($_POST['cust_details']=="" || $_POST['status']=="" || $_POST['pay_amount']=="")
    {
    header("location: $locate?id=$targetID&error=Please Fill All Required Fields "); 
    exit();

    }

   
    
    $EType = "return-product";
    $EpayAmount = mysqli_real_escape_string($con, $_POST['pay_amount']);

    $EManualInvoceId = mysqli_real_escape_string($con, $_POST['invid']);
    $EInvoiceId = $EManualInvoceId; // aut ye

    $EAmountToPay = mysqli_real_escape_string($con, $_POST['amount_to_pay']);
    $ECustDetails = mysqli_real_escape_string($con, $_POST['cust_details']);
    $ECustDetails1 = mysqli_real_escape_string($con, $_POST['cust_details1']);
    $Enew_mobile = mysqli_real_escape_string($con, $_POST['new_mobile']);
    $Ediscount = mysqli_real_escape_string($con, $_POST['discount']);
    $ETotalPrice = mysqli_real_escape_string($con, $_POST['total_amount']);
    //
    $EpreviousTotal = mysqli_real_escape_string($con, $_POST['previousTotal']);
    $EReturnAmount = mysqli_real_escape_string($con, $_POST['FinalTotal']);
    $EadjustmentTotal = mysqli_real_escape_string($con, $_POST['adjustmentTotal']);
    // $EadjustmentTotal = abs($EadjustmentTotal);



    //
    $Epandi_name = mysqli_real_escape_string($con, $_POST['pandi_name']);
       

    $EsubTotal = mysqli_real_escape_string($con, $_POST['sub_total']);
    $Estatus = mysqli_real_escape_string($con, $_POST['status']);
    $EdateTime = date('Y-m-d H:i:s');

    $Edue_date = mysqli_real_escape_string($con, $_POST['due_date']);
    $timestamp = strtotime($Edue_date);
    $EDueDate = date('Y-m-d H:i:s', $timestamp);

    $Enotes = mysqli_real_escape_string($con, $_POST['notes']);

    $EuserId = $uid;
    $EshopId = $UShop;
    $Eusername = $uFullName;
    $Eshopname = $Shop_Name;

    

    $timestamp = strtotime($EdateTime);
    $date = date('Y-m-d H:i:s', $timestamp);
   


// Item code statrs code ends here
if($ECustDetails == 0)
{
  if($Epandi_name == "none" || $Epandi_name == '')
{
   $EnewPandi = NULL; 
}else
{
   $EnewPandi = $Epandi_name;

}
   $sql = "INSERT INTO was_accounts (name,total,total_limit,user_id,shop_id,status,type,notes, date_time,mobile,pandi) VALUES('$ECustDetails1','0','0','$uid','$UShop','open','Invoice-Type','User Account Created While Adding Invoice # $EInvoiceId','$date','$Enew_mobile','$EnewPandi')";
   if ($con->query($sql) === TRUE) {
        $ECustId = mysqli_insert_id($con);
        $EcustName = $ECustDetails1;
     }
}else
{
   $EcustArray = explode(" ",$ECustDetails);

    $ECustId = $EcustArray[0];
    $EcustName = $EcustArray[1];
}
    

      ////////
      $cntTotalItems = count($_POST['itemno']);
      $cntItemTotal = count($_POST['item_total']);
      if ($cntTotalItems > 0 && $cntTotalItems == $cntItemTotal ) {
          $insertArr = array();
          $itemArr = array();
          $storyArr = array();
          $count = 0;
          $ETotalItems = $cntTotalItems;
          $checkid = 0;
          for ($i=0; $i<$cntTotalItems; $i++) {

            $Eitemno = mysqli_real_escape_string($con,$_POST['itemno'][$i]);

            $EitemArray = explode(" ",$Eitemno);

            $EitemId = $EitemArray[0];
            if(!isset($EitemArray[1]))
            {
              break;
            }
            $EitemDesignNo = $EitemArray[1];
            
            // $EitemPrice = $EitemArray[2];
            // $EitemQty = $EitemArray[3];
            $EitemPrice = mysqli_real_escape_string($con,$_POST['item_rate'][$i]);
            $EitemQty = mysqli_real_escape_string($con,$_POST['item_quantity'][$i]);
            $EitemTotal = mysqli_real_escape_string($con,$_POST['item_total'][$i]);
            $EitemDiscount = mysqli_real_escape_string($con,$_POST['item_discount'][$i]);

           

            if($EitemId != $checkid)
            {
              $itemArr[$i] = "$EitemId";
              $storyArr[$i] = "<span class='InvDetails'><br/>---- <a href='show.php?id=$EitemId&showt=product'> $EitemDesignNo ";
              $storyArr[$i] .= mysqli_real_escape_string($con," </a>- Qty : $EitemQty @ ( PKR $EitemPrice ) = $EitemTotal </span>");
              $count++;
            }else
            {
             $checkid = $EitemId; 
            }

            

              $insertArr[] = "('" . $EInvoiceId . "',
              '" . $EType . "',
              '" . $EitemDesignNo . "',
              '" . $ETotalItems . "',
              '" . $EitemId . "',
              '" . $EitemPrice . "',
              '" . mysqli_real_escape_string($con,$_POST['item_quantity'][$i]) . "',
              '" . mysqli_real_escape_string($con,$_POST['item_discount'][$i]) . "',
              '" . mysqli_real_escape_string($con,$_POST['item_total'][$i]) . "',
              '" . $Ediscount . "',
              '" . $ETotalPrice . "',
              '" . $EpayAmount . "',
              '" . $EAmountToPay . "',
              '" . $ECustId . "',
              '" . $EcustName . "',
              '" . $EsubTotal . "',
              '" . $Estatus . "',
              '" . $EdateTime . "',
              '" . $EDueDate . "',
              '" . $Enotes . "',
              '" . $EuserId. "',
              '" . $EshopId . "',
              '" . $Eusername . "',
              '" . $Eshopname . "',
              '" . $Epandi_name . "',
              '" . $EpreviousTotal . "',
              '" . $EadjustmentTotal . "',
              '" . $EReturnAmount . "')";
      }

      $sql = mysqli_query($con,"SELECT * FROM was_accounts WHERE id='$ECustId' LIMIT 1");
    $productCount = mysqli_num_rows($sql); // count the output amount
    if ($productCount > 0) {
        while($row = mysqli_fetch_array($sql)){ 
             
             $Aid = $row["id"];
             $AName = $row["name"];
             $ABalance = $row["total"];
             $Astatus = $row["status"];
             $AAccountLimit = $row["total_limit"];

             if($EAmountToPay > $AAccountLimit && $AAccountLimit!=0)
             {
              echo "Account Limit Was $AAccountLimit And You cannot add This invoice because This Invoice Amount $EAmountToPay Exceeds This Account Limit .Please Try Again With Short Amount <button onclick='window.history.back()'>Go Back</button> <hr/> If you Want to Change the Account Limit Click Here <a href='add_account.php?updateid=$Aid' class='button'> <button >Change Limit</button></a>";
              exit();
             }
        }
    } else {
        echo "Sorry dude that crap dont exist.";
        exit();
    }
      $query = "INSERT INTO was_invoice (invoice_id,type,item_name,total_items,item_id,item_rate,item_quantity,item_discount,item_total,total_discount,total_price,pay_amount, amount_to_pay, cust_id, cust_name,sub_total,status,date_time,due_date,notes,user_id,shop_id, user_name, shop_name,pandi_name,previous_amount,return_details,return_amount) VALUES " . implode(", ", $insertArr);
       if ($con->query($query) === TRUE  ) {
        $CurrentInvoiceId = mysqli_insert_id($con);
        $CurrentInvoiceName = $EInvoiceId;
        $allok = 1;
       }
       else {
          echo "Error: " . $query . "<br>" . $con->error; exit();
              // echo "<script type='text/javascript'>alert('Theres Problem !! Maybe your are trying to add Duplicate account that already exists. Try with another      name ')</script>";
              echo "<script type='text/javascript'>alert('Theres Problem !! Please check Your Items Again !!! Maybe you are leaving Item Empty Go Back And Try Againn  ')</script>";
          exit();
          }
      }



 for ($j=0; $j<$count; $j++) {
  $Eid = $itemArr[$j]; // is ko dekhna hye zarur
  $eqty = $_POST['item_quantity'][$j];
  $oqty = $productArr[$Eid];
  $Pqty = $PreviousProductArr[$Eid];
  // $ELeftQuantity = $Pqty - $eqty;
  $ELeftQuantity = $eqty + $oqty;

            echo "id :$Eid= $oqty - $eqty = total $ELeftQuantity<br/> ";
            echo " $count <hr/>";

            $sqlItemQty = "UPDATE was_product set quantity='$ELeftQuantity' where id='$Eid'";
          

              $storySubject = mysqli_real_escape_string($con,"Return ".$eqty." Pieces <a href='invoice_show.php?id=$EInvoiceId&type=producs&return=yes'> Invoice #: ".$EInvoiceId."</a>");
              $storyDetails = mysqli_real_escape_string($con,"Return ".$eqty." Pieces to <strong>".$EcustName."</strong> <a href='invoice_show.php?id=$EInvoiceId&type=producs&return=yes'> Invoice #: ".$EInvoiceId."</a> <br/> QTY Details : = (Previous )$Pqty - (Update)$eqty + (Oringal) $oqty = (Left)$ELeftQuantity  ");

            $sqlProductStory = "INSERT INTO product_story (nag_id,subject,details,quantity,type,left_qty, shop_id, user_id, date_time) VALUES('$Eid','$storySubject','$storyDetails','$eqty','invoice-return','$ELeftQuantity','$UShop','$uid','$EdateTime')";

              if($con->query($sqlItemQty) === TRUE && $con->query($sqlProductStory) === TRUE )
              {
                // do something if you want n
              }else
              {
                echo " theres problem in updating quantity and other please contact developer";
             echo "Error: " . $sqlItemQty . "<br>" . $con->error;
             echo ">>>>>>>> Error: " . $sqlProductStory . "<br>" . $con->error;

                exit();
              }
           

            }
      ///////
//       $sqlUpdate = "UPDATE was_accounts set total='$Ubalance' where id='$targetID'";
 if ($allok == 1 ) {

  

  //cash ledgers agr to kuch pay kia to wo cash ky ledger mein jaye ga 
if($EReturnAmount<0)
  {
    $AType = 'dr';
    $EaccountAmount = abs($EReturnAmount);
    $Ebalance = 0;
    $EAccountBalance = $Ebalance;
  $Adetails =  "To $EcustName  - For Return <a href='invoice_show.php?id=$EInvoiceId&type=producs'> Invoice #: ".$EInvoiceId." </a> ";

      for ($k=0; $k<$count; $k++) {
      $sdetail = $storyArr[$k]; // is ko dekhna hye zarur
      $Adetails .= $sdetail;
      }
      $Adetails .= "<br/> <span class='InvDetails'> Amount : $EpreviousTotal -  $ETotalPrice = (CASH) $EReturnAmount </span>";
//fetching cash account details 
      $sqlFetchCash = mysqli_query($con, "SELECT * from was_accounts where name ='cash' Limit 1");
      $productCount = mysqli_num_rows($sqlFetchCash); // count the output amount
      if ($productCount > 0) {
        while($row = mysqli_fetch_array($sqlFetchCash)){ 
             $CashAccountId = $row["id"];
             $CashAccountName = $row["name"];
           }
      $Adetails = mysqli_real_escape_string($con,$Adetails);
           $sql_cash = "INSERT INTO was_account_details (account_id,name,details,pageno,amount,type,balance, user_id, shop_id,data_type, date_time,invoice_id) VALUES('$CashAccountId','$CashAccountName','$Adetails','0','$EaccountAmount','$AType','$Ebalance','$uid','$UShop','cash','$EdateTime','$CurrentInvoiceName')";
                   if ($con->query($sql_cash) === TRUE  ) {
                    // if anything want to run within here 
                                                       }else
                                                       {
                                                        echo $sql_cash."-- ".$con->error;
                    echo "kharab ho gya  ";exit();

                                                       }
           echo "Cash Ledger Wala Mein ja rha - $CashAccountName or $CashAccountId"; 
         }else
         {
                    echo "ddddddddddddddddone ho gya "; 

         }

         //fetch end 


  } 

  // end cash ledgers 

  // for adding data to there acount 

  // if($EAmountToPay>1)
  // {
  //   $AType = 'dr';
  //   $EaccountAmount = $ETotalPrice;
  //   $Ebalance = $ABalance + $ETotalPrice;
  //   $EAccountBalance = $Ebalance;
  //     $Adetails = mysqli_real_escape_string($con,"For <a href='invoice_show.php?id=$EInvoiceId&type=producs'> Invoice #: ".$EInvoiceId." </a>");
  //     $Adetails .= "<span class='InvDetails'>   (Due Amount : $EAmountToPay)  </span>";
  //     for ($k=0; $k<$count; $k++) {
  //     $sdetail = $storyArr[$k]; // is ko dekhna hye zarur
  //     $Adetails .= $sdetail;
  //     }
  //     $Adetails .= "<br/> <span class='InvDetails'>  Amount : $ETotalPrice -  $ETotalPrice = (PKR) $EReturnAmount </span>";

  //          echo "EAmountToPay waly ky ander ayaa <hr/> $Adetails <hr/>"; 

  // }else
  // {

    
    
  // }
   if($EReturnAmount>=0)
       {
    $AType = 'cr';
  $Adetails = "Return <a href='invoice_show.php?id=$EInvoiceId&type=producs'> Invoice #: ".$EInvoiceId." </a>-----";
  for ($k=0; $k<$count; $k++) {
      $sdetail = $storyArr[$k]; // is ko dekhna hye zarur
      $Adetails .= $sdetail;
      }
      $Adetails .= "<br/> <span class='InvDetails'> Amount : $EpreviousTotal - $ETotalPrice = (PKR) $EReturnAmount </span>";
      


    $EaccountAmount = $ETotalPrice;
    $Ebalance = $ABalance - $ETotalPrice ;
    $EAccountBalance = $Ebalance;
           echo "EReturnAmount waly mein ayaa $Adetails <hr/>"; 
    }else
    {
            $AType = 'cr';
    $EaccountAmount = $EpreviousTotal;
    $Ebalance = $ABalance - abs($EpreviousTotal);
    $EAccountBalance = $Ebalance;
      $Adetails = "For <a href='invoice_show.php?id=$EInvoiceId&type=producs'> Invoice #: ".$EInvoiceId." </a>";
      for ($k=0; $k<$count; $k++) {
      $sdetail = $storyArr[$k]; // is ko dekhna hye zarur
      $Adetails .= $sdetail;
      }
      $Adetails .= "<br/> <span class='InvDetails'>  Amount : $ETotalPrice -  $ETotalPrice = (CASH) $EReturnAmount </span>";

           echo "EAmountToPay waly ky ander ayaa <hr/> $Adetails <hr/>"; 

       }
   $Adetails = mysqli_real_escape_string($con,$Adetails);

   $sql = "INSERT INTO was_account_details (account_id,name,details,pageno,amount,type,balance, user_id, shop_id,data_type, date_time,invoice_id) VALUES('$ECustId','$EcustName','$Adetails','0','$EaccountAmount','$AType','$Ebalance','$uid','$UShop','ledger','$EdateTime','$CurrentInvoiceName')";

      $sqlUpdate = "UPDATE was_accounts set total='$EAccountBalance' where id='$ECustId'";
if ($con->query($sql) === TRUE  ) {
   if($con->query($sqlUpdate) === TRUE  ){

    // //for notification 
    // $submitId = mysqli_insert_id($con);
    // $notificationSubject = "New Shop Name ".$name." Added";
    // $sql2 = "INSERT INTO was_notification (subject, activity_type, source_id, parent, date_time, status,shop_id) VALUES('$notificationSubject,'shops','$submitId','$uid','$date','unread','$UShop')";
    
    //      if ($con->query($sql2) === TRUE) {
             header("location: invoice_show.php?id=$EInvoiceId&type=producs&show=Added Successfully ! "); 
             exit();
         }else {
             echo "Error: " . $sqlUpdate . "<br>" . $con->error;
         }
  }
   else {
   
     echo "Error: " . $sql . "<br>" . $con->error;
     exit();

}

} else {
   
    echo "<script type='text/javascript'>alert('Theres Problem !! Maybe your are trying to add Duplicate Invoice that already exists. Try with another name ')</script>";

}

 }

}


//////////////////

include('header.php');
?>
            
            <div class="page-inner">
                <div class="page-title">
                    <h3>Add New Invoice For Products </h3>
                    <div class="page-breadcrumb">
                       
                    </div>
                </div>
                <div id="main-wrapper">
                    <div class="row">
                    <div class="col-md-12">
                            <div class="panel panel-white">
                                
                                    <form name="entry1_form" action="<? echo $locate; ?>?id=<? echo $GetInvoiceId; ?>" method="post" enctype="multipart/form-data">

                                <div id="form1" class="panel-body visible">
                                <div class="well well-sm col-md-12">
                                       
                                       <div class=" col-md-4 pull-left">
                                    <table class="table table-bordered form_table ">
                                            
                                              <tr>
                                                <th><strong>Invoice # <br/><span class="text-danger"><? echo $SInvoiceId; ?> </span>Change to </strong></th>
                                                <th>
                                            <input type="text" id="invid" name="invid" value="<? echo $EInvoiceId; ?>" class="form-control" readonly>
                                                </th>
                                              </tr>
                                           
                                            </table> 
                                </div>
                                    </div>
<div class="row">
                                    <div class="form-group col-md-3">
                                            <label class="control-label"><strong>Customer Name <span class="text-info">(if its not  <a href="add_account.php" title="Add New Customer Account" >Add Customer </a>)</span><span class="text-danger">*</span></strong></label>
                                           <select name="cust_details" class="form-control" id="cust_details" onchange="check_customer1()">
                                               <? echo $customer_list; ?>
                                           </select>
                                    </div>

                                    <div class="form-group col-md-3">
                                            <label class="control-label"><strong>New Customer <span class="text-info">(if its not  <a href="add_account.php" title="Add New Customer Account" >Add Customer </a>)</span><span class="text-danger">*</span></strong></label>
                                           <input type="text" name="cust_details1" id="cust_details1" class="form-control" placeholder="Enter Name " readonly>
                                    </div>

                                    <div class="form-group col-md-3">
                                            <label class="control-label"><strong>New Mobile No # <span class="text-info">(if its not  <a href="add_account.php" title="Add New Customer Account" >Add Customer </a>)</span><span class="text-danger">*</span></strong></label>
                                           <input type="text" name="new_mobile" id="new_mobile" class="form-control" placeholder="0300-3333333 " readonly>
                                    </div>

                                    <div class="form-group col-md-3">
                                            <label class="control-label"><strong>Pandi Name <span class="text-danger">*</span></strong></label>
                                           <input type="text" name="pandi_name" id="pandi_name" class="form-control" placeholder="Pandi Name  " readonly>
                                    </div>

                                    <div class="form-group col-md-2" style='visibility: hidden;display:none;'>
                                            <label class="control-label"><strong>Due Date<span class="text-danger">*</span></strong></label>
                                            <input type="text" id="due_date" name="due_date" placeholder="MM/DD/YY" class="form-control date-picker">
                                          
                                    </div>

                                    <div class="form-group col-md-2" style='visibility: hidden;display:none;'>
                                            <label class="control-label"><strong>Status<span class="text-danger">*</span></strong></label>
                                            <select name="status" class="form-control">
                                            <option value="paid">Paid</option>
                                            <option value="unpaid">Un Paid</option>
                                             </select>
                                    </div>

                                    <div class="col-md-12"><!-- 
                                     <input type="button" value="+" id="filldetails"  class="btn btn-success btn-addon m-b-sm" onclick="addFields()">
                                     <input type="button" value="-" id="filldetails1"  class="btn btn-danger btn-addon m-b-sm" onclick="removeFields()"> -->
                                    </div>

                                     <div id="container" class="col-md-12">
<?
for($i=0; $i<$countRow;$i++)
{
  echo $itemsListID[$i];

}
?>
                                    </div>


                                    <div class="form-group col-md-8" id="show_data">
                                         
                                      </div>

                                    <div class="col-md-4">

                                     <div class="form-group col-md-9 pull-right">
                                            <label for="exampleInputEmail1" class="control-label"><strong>Sub Total<span class="text-danger">*</span></strong></label>
                                           <div class="input-group m-b-sm">
                                                    <span class="input-group-addon">Rs</span>
                                                    <input type="number" class="form-control" name="sub_total"  id="subtotal" value="<? echo $SsubTotal; ?>"  readonly>
                                                    <span class="input-group-addon">.00</span>
                                                </div>
                                      </div>

                                      <div class="form-group col-md-9 pull-right">
                                            <label for="exampleInputEmail1" class="control-label"><strong>Discount <span class="text-info">(in Rs )</span> <span class="text-danger">*</span></strong></label>
                                           <div class="input-group m-b-sm">
                                                    <span class="input-group-addon">Rs</span>
                                                    <input type="number" class="form-control" name="discount" placeholder="500, 70, 2000" id="discount" onchange="check_discount()" value="<? echo $STotalDiscount; ?>" readonly>
                                                    <span class="input-group-addon">.00</span>
                                                </div>
                                      </div>

                                       <div class="form-group col-md-10 pull-right">
                                            <label for="exampleInputEmail1" class="control-label"><strong>Total Amount<span class="text-danger">* Return Amount </span></strong></label>
                                           <div class="input-group m-b-sm">
                                                    <span class="input-group-addon">Rs</span>
                                                    <input type="number" class="form-control" name="total_amount" id="total_amount" value="<? echo $STotalPrice; ?>" readonly="">
                                                    <span class="input-group-addon">.00</span>
                                                </div>
                                      </div>

                                      <div class="form-group col-md-12 pull-right">
                                            <label for="exampleInputEmail1" class="control-label"><strong>Pay Amount <span class="text-info">(Raqam Adayegi)</span> <span class="text-danger">*</span></strong></label>
                                           <div class="input-group m-b-sm">
                                                    <span class="input-group-addon">Rs</span>
                                                    <input type="number" class="form-control" name="pay_amount" placeholder="1200" id="pay_amount" value="<? echo $SpayAmount; ?>" onchange="check_payamount()" >
                                                    <span class="input-group-addon">.00</span>
                                                </div>
                                      </div>

                                       <div class="form-group col-md-12 pull-right">
                                            <label for="exampleInputEmail1" class="control-label"><strong>Amount To Pay <span class="text-info">(Baqayaa)</span> <span class="text-danger">*</span></strong></label>
                                           <div class="input-group m-b-sm">
                                                    <span class="input-group-addon">Rs</span>
                                                    <input type="number" class="form-control" name="amount_to_pay" id="amount_to_pay" value="<? echo $SamountToPay; ?>" onchange="check_AmountToPay()" readonly>
                                                    <span class="input-group-addon">.00</span>
                                                </div>
                                      </div>
                                      <div class="form-group col-md-12 pull-right">
                                      <div class="divider text-center">---------------<button type="button" class="btn btn-success m-b-sm" onclick="check_AdjustmentTotal();">Check Total </button>---------------</div>
                                            <label for="exampleInputEmail1" class="control-label"><strong>Previous Total  <span class="text-info">(Baqayaa)</span> <span class="text-danger">*</span></strong></label>
                                           <div class="input-group m-b-sm">
                                                    <span class="input-group-addon">Rs</span>
                                                    <input type="number" class="form-control" name="previousTotal" id="previousTotal" value="<? echo $SamountToPay; ?>" onchange="check_PreviousTotal()" readonly>
                                                    <span class="input-group-addon">.00</span>
                                                </div>
                                      </div>
                                      <div class="form-group col-md-12 pull-right">
                                            <label for="exampleInputEmail1" class="control-label"><strong>Adjustments  <span class="text-info">(New Total)</span> <span class="text-danger">*</span></strong></label>
                                           <div class="input-group m-b-sm">
                                                    <span class="input-group-addon">Rs</span>
                                                    <input type="text" class="form-control" name="adjustmentTotal" id="adjustmentTotal" value="<? echo $SamountToPay; ?>" onchange="check_AdjustmentTotal()" readonly>
                                                    <span class="input-group-addon">.00</span>
                                                </div>
                                      </div>
                                       <div class="form-group col-md-12 pull-right">
                                            <label for="exampleInputEmail1" class="control-label"><strong>Return Amount  <span class="text-info">(This Amount Will be Return)</span> <span class="text-danger">*</span></strong></label>
                                           <div class="input-group m-b-sm">
                                                    <span class="input-group-addon">Rs</span>
                                                    <input type="text" class="form-control" name="FinalTotal" id="FinalTotal" value="<? echo $SamountToPay; ?>" onchange="check_AdjustmentTotal()" readonly>
                                                    <span class="input-group-addon">.00</span>
                                                </div>
                                      </div>




                                    </div>
                                    <div class="form-group col-md-12">
                                     <label for="exampleInputEmail1" class="control-label"><strong>Notes <span class="text-danger">*</span></strong></label>
                                          
                                                    <textarea placeholder="Thank You For Purchasing" name="notes" class="form-control" rows="8"></textarea>
                                              

                                  </div>
</div>
<div class="row">
                                             <div class="form-group">
                                    <input type="submit" value="Add This +" name="submit"  class="btn btn-success btn-addon m-b-sm " id="btnsbm" onclick="btnsubmt()">
                                    <script type="text/javascript">
                                      function btnsubmt()
                                      {

                                         var btnsbm = document.getElementById("btnsbm");
                                         btnsbm.className = "btn btn-success btn-addon m-b-sm disabled";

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
    var value = selectObject;  
   
             var item_id = value;
      var container = document.getElementById("show_data");

      while (container.hasChildNodes()) {
                container.removeChild(container.lastChild);
            }

      var iframe = document.createElement('iframe');
              iframe.setAttribute('width', '100%'); 
              iframe.setAttribute('height', '250'); 

            iframe.src = 'quick_details.php?id='+item_id+'&showt=product';
            container.appendChild(iframe);
  }

         function check_customer1()
           {

             var cust_details1 = document.getElementById("cust_details1");
             var cust_details = document.getElementById("cust_details");
             var new_mobile = document.getElementById("new_mobile");

             
             cust_details1.value = "0";
             new_mobile.value = "0";
             var check = cust_details.options[cust_details.selectedIndex].value;
            var pandi_name = document.getElementById("pandi_name");
            var itemArray = check.split(" ");
             var item_id = itemArray.slice(0,1);
             var item_name = itemArray.slice(1,2);
             var item_Pandi = itemArray.slice(2,3);
              pandi_name.value = item_Pandi;
             if(check == 0)
             {

             cust_details1.value = "";
             new_mobile.value = "";
             }
           }

           function check_discount()
           {

             var discount = document.getElementById("discount");
             var subtotal = document.getElementById("subtotal");
             var total_amount = document.getElementById("total_amount");
             var amount_to_pay = document.getElementById("amount_to_pay");
             var pay_amount = document.getElementById("pay_amount");

             var result = subtotal.value - discount.value;
             total_amount.value =  result;
             amount_to_pay.value = pay_amount.value - total_amount.value;
           }

           function check_payamount()
           {

            
             var pay_amount = document.getElementById("pay_amount");
             var amount_to_pay = document.getElementById("amount_to_pay");
             var total_amount = document.getElementById("total_amount");

             var previousTotal = document.getElementById("previousTotal");
             var adjustmentTotal = document.getElementById("adjustmentTotal");


             var result = total_amount.value - pay_amount.value;
             var NewTotal = previousTotal - result;
             amount_to_pay.value = result; 
             adjustmentTotal.value = previousTotal + "-"+result + " = "+NewTotal;
           }

           function check_AdjustmentTotal()
           {

            
             var pay_amount = document.getElementById("pay_amount");
             var amount_to_pay = document.getElementById("amount_to_pay");
             var total_amount = document.getElementById("total_amount");

             var previousTotal = document.getElementById("previousTotal");
             var adjustmentTotal = document.getElementById("adjustmentTotal");
             var tFinalTotal = document.getElementById("FinalTotal");


             
             // ye yaha sy check karna hey 
             if(total_amount.value<=0)
             {
              NewTotal = previousTotal.value - total_amount.value ;
              // NewTotal = parseInt(NewTotal) + parseInt(pay_amount.value);
             adjustmentTotal.value = previousTotal.value + "-"+previousTotal.value+ "-" + pay_amount.value + " = "+NewTotal;
             tFinalTotal.value = NewTotal;
             }else
             {
             var result = total_amount.value - pay_amount.value;
             var NewTotal = previousTotal.value - result;
              NewTotal = previousTotal.value - total_amount.value ;
             adjustmentTotal.value = previousTotal.value + "-"+total_amount.value+ " = "+NewTotal;
             tFinalTotal.value = NewTotal;
             }
           }

           function check_item_data(check)
           {

            
             var item_data = document.getElementById("item_data"+check);
             var item_quantity = document.getElementById("item_quantity"+check);
             var item_rate = document.getElementById("item_rate"+check);
             var item_total = document.getElementById("item_total"+check);
             var item_discount = document.getElementById("item_discount"+check);

             if(item_data.value ==0)
             { 

             item_quantity.value = 0;
             item_discount.value = 0;
             item_rate.value = 0;
             item_total.value =  0;
             item_total.onchange();

             }else
             {

             item_quantity.value = 1;
             item_discount.value = 0;
             var itemArray = item_data.value.split(" ");
             var item_id = itemArray.slice(0,1);
             var item_name = itemArray.slice(1,2);
             var item_price = itemArray.slice(2,3);
             getComboA(item_id);
             item_rate.value = item_price;
             item_total.value =  item_rate.value;
             item_total.onchange();
             }
           }

           function check_item_qty(check)
           {

             var item_quantity = document.getElementById("item_quantity"+check).value;
             var item_discount = document.getElementById("item_discount"+check).value;
             var item_rate = document.getElementById("item_rate"+check).value;
             var item_total = document.getElementById("item_total"+check);

             var totDiscount = item_quantity * item_discount; // ye line baad mein add ki 

             item_total.value = item_quantity * item_rate;

             item_total.value = item_total.value - totDiscount;

             item_total.onchange();
           }
           function check_item_discount(check)
           {

             var item_quantity = document.getElementById("item_quantity"+check).value;
             var item_discount = document.getElementById("item_discount"+check).value;
             var item_rate = document.getElementById("item_rate"+check).value;
             var item_total = document.getElementById("item_total"+check);

             var totDiscount = item_quantity * item_discount; // ye line baad mein add ki 

             item_total.value = item_quantity * item_rate;

             item_total.value = item_total.value - totDiscount;
             item_total.onchange();
           }

           function check_item_rate(check)
           {

             var item_rate = document.getElementById("item_rate"+check).value;
             var item_quantity = document.getElementById("item_quantity"+check).value;
             var item_total = document.getElementById("item_total"+check);

             item_total.value = item_quantity * item_rate;
             item_total.onchange();
           }

           function check_item_total(check)
           {

             var subtotal = document.getElementById("subtotal");
             var total_amount = document.getElementById("total_amount");
             var total_discount = document.getElementById("discount");
             var amount_to_pay = document.getElementById("amount_to_pay");
             var pay_amount = document.getElementById("pay_amount");
             
             var item_total = document.getElementById("item_total"+check);
             var elms = document.querySelectorAll("[class='item_total form-control']");

             var result=0;
             total_discount.value = 0;
             for(var i = 0; i < elms.length; i++) {
               result += +elms[i].value;
               }

             // pay_amount.value = 0;
             subtotal.value = total_amount.value =  result;
             amount_to_pay.value = total_amount.value - pay_amount.value;
             // subtotal.onchange();  agr koi problem ho to is ko doabara add kar dena hey in sub total
           }
 function removeFields(countc)
        {
            var container = document.getElementById("divHolders"+countc);
            // Clear previous contents of the container
            
                container.remove();

                // // CalculateTotal();
                // if(countc==count)
                // {
                // countDecrease();
                // }else
                // {

                // }


        } 
        var count=0;

            function addFields(){
            // Number of inputs to create well well-sm
            var number = 1;
            // Container <div> where dynamic content will be placed
            var container = document.getElementById("container");
            // Clear previous contents of the container
            
            for (i=0;i<number;i++){
                count++;
              // create a div for divHolders
              var divHolders = document.createElement("div");
              divHolders.setAttribute('class', 'well well-sm col-md-12'); 
              divHolders.setAttribute('id', 'divHolders'+count); 

              // create a div for Design No
              var divDesignNo = document.createElement("div");
              divDesignNo.setAttribute('class', 'form-group col-md-4 select2-visible-accessible'); 
              divDesignNo.setAttribute('tabindex', '1'); 
              divDesignNo.setAttribute('id', 'itemno'+count); 

              // Append a node with a random text
                var label = document.createElement("LABEL");
                label.setAttribute('class', 'control-label'); 
                label.innerHTML  = "<strong>Item <span class='text-danger'>*</span>";
                divDesignNo.appendChild(label);
                // Create an <input> element, set its type and name attributes 
                var input = document.createElement("select");
                input.setAttribute('class', 'form-control select2'); 
                input.setAttribute('id', 'item_data'+count); 
                input.setAttribute('onchange', 'check_item_data('+count+')'); 
                input.type = "text";
                input.name = "itemno[]";
                
                input.innerHTML = "<? echo $items_list; ?>";
                divDesignNo.appendChild(input);

                

                divHolders.appendChild(divDesignNo);


              // create div for Item Quantity 
              var divQuantity = document.createElement("div");
              divQuantity.setAttribute('class', 'form-group col-md-1'); 
              divQuantity.setAttribute('id', 'divQuantity'); 

              // Append a node with a random text 
                var label = document.createElement("LABEL");
                label.setAttribute('class', 'control-label'); 
                label.innerHTML  = "<strong>Qty <span class='text-danger'>*</span>";
                divQuantity.appendChild(label);
                // Create an <input> element, set its type and name attributes
                 var input = document.createElement("input");
                input.setAttribute('class', 'form-control'); 
                input.setAttribute('id', 'item_quantity'+count); 
                input.setAttribute('onchange', 'check_item_qty('+count+')'); 
                input.type = "number";
                input.name = "item_quantity[]";
                divQuantity.appendChild(input);

                divHolders.appendChild(divQuantity);

                // create div for ratee 
              var divRate = document.createElement("div");
              divRate.setAttribute('class', 'form-group col-md-2'); 
              divRate.setAttribute('id', 'divRate'); 

              // Append a node with a random text 
                var label = document.createElement("LABEL");
                label.setAttribute('class', 'control-label'); 
                label.innerHTML  = "<strong>Rate (Rs)";
                divRate.appendChild(label);
                // Create an <input> element, set its type and name attributes
                 var input = document.createElement("input");
                input.setAttribute('class', 'form-control'); 
                input.setAttribute('id', 'item_rate'+count); 
                input.setAttribute('onchange', 'check_item_rate('+count+')'); 
                input.type = "number";
                input.name = "item_rate[]";
                divRate.appendChild(input);

                divHolders.appendChild(divRate);


                 // create div for Discount 
              var divDiscount = document.createElement("div");
              divDiscount.setAttribute('class', 'form-group col-md-2'); 
              divDiscount.setAttribute('id', 'divDiscount'); 

              // Append a node with a random text 
                var label = document.createElement("LABEL");
                label.setAttribute('class', 'control-label'); 
                label.innerHTML  = "<strong>Discount (Rs)";
                divDiscount.appendChild(label);
                // Create an <input> element, set its type and name attributes
                 var input = document.createElement("input");
                input.setAttribute('class', 'form-control'); 
                input.setAttribute('id', 'item_discount'+count); 
                input.setAttribute('onchange', 'check_item_discount('+count+')'); 
                input.type = "number";
                input.name = "item_discount[]";
                divDiscount.appendChild(input);

                divHolders.appendChild(divDiscount);
                

                // create div for Item Item Price 
              var divItemPrice = document.createElement("div");
              divItemPrice.setAttribute('class', 'form-group col-md-2'); 
              divItemPrice.setAttribute('id', 'divItemPrice'); 

              // Append a node with a random text 
                var label = document.createElement("LABEL");
                label.setAttribute('class', 'control-label'); 
                label.innerHTML  = "<strong>Amount (Rs) ";
                divItemPrice.appendChild(label);
                // Create an <input> element, set its type and name attributes
                 var input = document.createElement("input");
                input.setAttribute('class', 'item_total form-control'); 
                input.setAttribute('id', 'item_total'+count); 
                input.setAttribute('onchange', 'check_item_total('+count+')'); 
                input.type = "number";
                input.name = "item_total[]";
                divItemPrice.appendChild(input);

                divHolders.appendChild(divItemPrice);

                 // create div for Item Item Price 
              var divItemPrice = document.createElement("div");
              divItemPrice.setAttribute('class', 'form-group col-md-1'); 
              divItemPrice.setAttribute('id', 'divItemDelete'); 

              // // Append a node with a random text 
              //   var label = document.createElement("LABEL");
              //   label.setAttribute('class', 'control-label'); 
              //   label.innerHTML  = "<strong>Amount";
              //   divItemPrice.appendChild(label);
                // Create an <input> element, set its type and name attributes
                 var input = document.createElement("input");
                input.setAttribute('class', 'btn btn-danger btn-addon m-b-sm'); 
                input.setAttribute('id', 'item_total'+count); 
                input.setAttribute('onclick', 'removeFields('+count+')'); 
                input.type = "button"; 
                input.value= "-";


                divItemPrice.appendChild(input);

                divHolders.appendChild(divItemPrice);


              
                


              container.appendChild(divHolders);
                

                //////////////

              
                //adding all div 
                // Append a line break 
                container.appendChild(document.createElement("hr"));
            }
        }



        </script>
<script type="text/javascript">
  jQuery(function(){
   // jQuery('#filldetails').click();
   // jQuery('#filldetails').click();
   // jQuery('#filldetails').click();
   // jQuery('#filldetails').click();
   // jQuery('#filldetails').click();
   // jQuery('#filldetails').click();
   // jQuery('#filldetails').click();
   // jQuery('#filldetails').click();
   // jQuery('#filldetails').click();
   // jQuery('#filldetails').click();
   // jQuery('#filldetails').click();
   // jQuery('#filldetails').click();
});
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
        <script src="assets/js/pages/form-elements.js"></script>
        <script src="assets/plugins/select2/js/select2.min.js"></script>
        <script src="assets/js/pages/form-select2.js"></script>
        
    </body>
</html>