<?php
include('connect_to_mysql.php') ;
include('session.php');

$locate = "inv_nag_edit.php";

// for checking the page if its authenticate for this page or not 
checkPage($locate);


if (isset($_GET['error'])) {
$error = $_GET['error'];
    echo "<script type='text/javascript'>alert(' $error !')</script>";

}
 
if (isset($_GET['id'])) {
  $GetInvoiceId = $_GET['id'];
  $GetInvoiceType = $_GET['type'];
$allok =$countRow= 0;
$itemsListID = array();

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
              $Sarray = explode(" ",$Sitemrate);
              $sitemMeter = $Sarray[0];
              $Sitemrate = $Sarray[3];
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
             $sql_item = mysqli_query($con, "SELECT * FROM was_package p where p.id='$Sitemid' and p.shop_id='$UShop'");
             $productCount = mysqli_num_rows($sql_item); // count the output amont
             if ($productCount > 0) {
                 while($row = mysqli_fetch_array($sql_item)){ 
                          $Pid = $row["id"];
                          $Pdesign_no = $row["design_no"];
                          $Pprice = $row["price"];
                          $Ptype = $row["type"];
                          $Pquantity = $row["quantity"];
   
                          $itemsListID[$countRow] = "<div  id='divHolders". $countRow ."'>
                              <div class='form-group col-md-1' id='itemNo' style='margin-right:-28px;'> 
".$countRow ."</div>
  <div class='form-group col-md-2 select2-visible-accessible' tabindex='1' id='itemno". $countRow ."'>
 
  <select class='form-control select2' id='item_data". $countRow ."' onchange='check_item_data(". $countRow .")' name='itemno[]'>
  <option value='$Pid $Pdesign_no $Pprice $SitemQty'>$Pdesign_no - $Ptype ( $Pquantity Pieces )</option>
  </select>
</div><div class='form-group col-md-1' id='divQuantity'>

<input class='item_quantity form-control' id='item_quantity". $countRow ."' min='0' onchange='check_item_qty(". $countRow .")' type='number' value='$SitemQty' name='item_quantity[]'></div>
<div class='form-group col-md-2' id='divMeter'>

<input class='form-control' id='item_meter". $countRow ."' min='0' onchange='check_item_meter(". $countRow .")' type='number' value='$sitemMeter' name='item_meter[]'>
</div>

<div class='form-group col-md-2' id='divRate'>

<input class='form-control' id='item_rate". $countRow ."'  min='0' onchange='check_item_rate(". $countRow .")' type='number' value='$Sitemrate' name='item_rate[]'></div>
<div class='form-group col-md-1' id='divDiscount'>

<input class='form-control' id='item_discount". $countRow ."'  min='0' onchange='check_item_discount(". $countRow .")' type='number' value='$SitemDiscount' name='item_discount[]'></div>
<div class='form-group col-md-2' id='divItemPrice'>

<input class='item_total form-control' id='item_total". $countRow ."' min='0' onchange='check_item_total(". $countRow .")' type='number' value='$SitemTotal' name='item_total[]'>
</div>
<div class='form-group col-md-1' id='divItemDelete'><input class='btn btn-danger btn-addon m-b-sm' id='item_total1' onclick='removeFields(". $countRow .")'' type='button' value='-''></div></div>"; 

           
                              }
                            } else {
                          $itemsListID[$countRow] = "<option value='0'>Item Not Found </option>";
                             
                            }

             //////
             $countRow ++;

    }

}
}// id wala if kahtam

/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
function updateInvoiceSerial($oldMess,$newMess)
{
  $oldMessage = $oldMess;

$deletedFormat = $newMess;
//read the entire string
$str=file_get_contents('invserial.txt');

//replace something in the file string - this is a VERY simple example
$str=str_replace("$oldMessage", "$deletedFormat",$str);

//write the entire string
file_put_contents('invserial.txt', $str);
}

// for reading the file for invoice serial 
$myfile = fopen("invserial.txt", "r") or die("Unable to open file! please contact developer ");
$SerialID = (int)fgets($myfile);
$EInvoiceId = "Bill-".$SerialID;
fclose($myfile);

/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
// $result = mysqli_query($con, "SELECT max(id) ii FROM was_invoice");
// if (mysqli_num_rows($result) > 0) {
//     // output data of each row
//     while($row = mysqli_fetch_assoc($result)) {
//         $max_id= $row['ii'];
//         $max_id++;
//         $EInvoiceId = "Bill-".$max_id;
//     }
// } 
$productArr = array();

     $items_list = "<option value='0'> Please Select Item </option>";
$sql_item = mysqli_query($con, "SELECT * FROM was_package p where p.quantity > 0 and p.shop_id='$UShop' ORDER BY p.date_time ASC");
$productCount = mysqli_num_rows($sql_item); // count the output amont
if ($productCount > 0) {
    while($row = mysqli_fetch_array($sql_item)){ 
             $Pid = $row["id"];
             $Pdesign_no = $row["design_no"];
             $Pprice = $row["meter"];
             $Ptype = $row["type"];
             $Pquantity = $row["quantity"];


             $productArr  += array($Pid=>$Pquantity);

             $items_list .= "<option value='$Pid $Pdesign_no $Pprice $Pquantity'>$Pdesign_no - $Ptype ( $Pquantity Pieces )</option>";
           
    }
} else {
    $items_list = "There is not Data Found ";
}

 if (isset($_POST['cust_details'])) {
    
    if($_POST['cust_details']=="" || $_POST['status']=="" || $_POST['pay_amount']=="")
    {
    header("location: $locate?id=$targetID&error=Please Fill All Required Fields "); 
    exit();

    }

   
    
    $EType = "Nags";
    $EpayAmount = mysqli_real_escape_string($con, $_POST['pay_amount']);

    $EManualInvoceId = mysqli_real_escape_string($con, $_POST['invid']);
    $EInvoiceId = $EManualInvoceId; // aut ye

    $EAmountToPay = mysqli_real_escape_string($con, $_POST['amount_to_pay']);
    $ECustDetails = mysqli_real_escape_string($con, $_POST['cust_details']);
    $Edate = mysqli_real_escape_string($con, $_POST['date']);
    $ECustDetails1 = mysqli_real_escape_string($con, $_POST['cust_details1']);
    $Enew_mobile = mysqli_real_escape_string($con, $_POST['new_mobile']);
    $Ediscount = mysqli_real_escape_string($con, $_POST['discount']);
    $ETotalPrice = mysqli_real_escape_string($con, $_POST['total_amount']);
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
    if($Edate!='0')
    {
    $timestamp = strtotime($Edate);
    $date = date('Y-m-d H:i:s', $timestamp);
    $EdateTime = $date;
    }else
    {
    $date = date('Y-m-d H:i:s', $timestamp);

    }
   


// Item code statrs code ends here
if($ECustDetails == 0)
{
  if($ECustDetails1 == 0)
{
  echo "please enter Customer Details Go Back and Correct ";exit();
}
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
            if(isset($EitemArray[1])){

            $EitemId = $EitemArray[0];
            $EitemDesignNo = $EitemArray[1];
            $EitemPrice = mysqli_real_escape_string($con,$_POST['item_rate'][$i]);
            $EitemMeter = mysqli_real_escape_string($con,$_POST['item_meter'][$i]);
            $EitemRateAndMeter = "$EitemMeter (Mtr) | $EitemPrice (rate)";
            $EitemQty = $EitemArray[3];
          }else
          {
            break;
          }
            $EitemTotal = mysqli_real_escape_string($con,$_POST['item_total'][$i]);
            $EitemDiscount = mysqli_real_escape_string($con,$_POST['item_discount'][$i]);

           

            if($EitemId != $checkid)
            {
              $EitemQtyOrder= mysqli_real_escape_string($con,$_POST['item_quantity'][$i]);
              $itemArr[$i] = "$EitemId";
              $storyArr[$i] = mysqli_real_escape_string($con,"<span class='InvDetails'>");
              $storyArr[$i] .= mysqli_real_escape_string($con,"<br/>---- <a href='show.php?id=$EitemId&showt=nags'> $EitemDesignNo </a>- Qty : $EitemQtyOrder @ ( PKR $EitemPrice ) = $EitemTotal </span>");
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
              '" . $EitemRateAndMeter . "',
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
              '" . $Epandi_name . "')";



                  // for making package details
  $detailsForQty = $EitemDesignNo." - Qty : ".$EitemQtyOrder." <strong> (-) Sent Plain Piece</strong> to ".$EcustName." | Bill #: ".$EInvoiceId;
  
 $sqldata = "INSERT into was_package_details (nag_id,details,slip_id,slip_type,slip_from,date_time) VALUES ('$EitemId','$detailsForQty','$EInvoiceId','Bill-Nags','Bill-Nags','$EdateTime')";


$sqlNagDAta = mysqli_query($con, "SELECT * FROM was_package a where a.id='$EitemId'");
      $productCount = mysqli_num_rows($sqlNagDAta); // count the output amount
if ($productCount > 0) {
    while($row = mysqli_fetch_array($sqlNagDAta)){ 
              $NagId = $row["id"];
              $NagQty = $row["quantity"];
              $ELeftQuantityNag = $NagQty - $EitemQtyOrder ;
              echo "$EitemDesignNo - $ELeftQuantityNag = $NagQty - $EitemQtyOrder ";

            }
          }else
          {
            echo "theres error while getting information about nag you select ";exit();
          } 
    if($con->query($sqldata)===true){
           ///////////// for making a story about nag 


    $nameForNagSubject = $EitemDesignNo." - Qty : ".$EitemQtyOrder." <strong> (-) Sent Plain Piece</strong> to ".$EcustName." | Bill #: ".$EInvoiceId;
    $nameForNagdetails = $EitemDesignNo." - Qty : ".$EitemQtyOrder." <strong> (-) Sent Plain Piece</strong> to ".$EcustName." | Bill #: ".$EInvoiceId."<br/> Approved By <strong>".$EuserId."</strong>  ";

    $sql1= "INSERT INTO nag_story (nag_id, subject, details, quantity, type, left_qty,shop_id,user_id,date_time) VALUES('$EitemId','$nameForNagSubject','$nameForNagdetails','$EitemQty','products','$ELeftQuantityNag','$EshopId','$EuserId','$EdateTime')";

                        if($con->query($sql1)===true){
 

                                               $notificationSubject ="Bill #: ".$EInvoiceId." | (".$EitemDesignNo.") - Qty : ".$EitemQtyOrder." <strong> (-) Sent </strong> to ".$EcustName;

//////////// for notification of slip
                                            $sql2 = mysqli_query($con,"INSERT INTO was_notification (subject, activity_type, source_id, parent, date_time, status,shop_id) VALUES('$notificationSubject','nags','$EitemId','$uid','$date','unread','$UShop')");
                                      

                                           }else
                                           {
                                           echo "Error".$sql1."<hr/>".$con->error;
                                           echo "MAjor issue in updateing Nag Details please contact your developer ";
                                           exit();
                                           }

    }else
    {
                                           echo "Error".$sqldata."<hr/>".$con->error;
      echo "MAjor issue in updateing Nag Details please contact your developer ";
      exit();
    }

//----------- package details 
      }
// for account limit 
      $sql = mysqli_query($con,"SELECT * FROM was_accounts WHERE id='$ECustId' LIMIT 1");
    $productCount = mysqli_num_rows($sql); // count the output amount
    if ($productCount > 0) {
        while($row = mysqli_fetch_array($sql)){ 
             
             $Aid = $row["id"];
             $AName = $row["name"];
             $ABalance = $row["total"];
             $Astatus = $row["status"];
             $AAccountLimit = $row["total_limit"];
//for account limit
             // if($EAmountToPay > $AAccountLimit && $AAccountLimit!=0)
             // {
             //  echo "Account Limit Was $AAccountLimit And You cannot add This invoice because This Invoice Amount $EAmountToPay Exceeds This Account Limit .Please Try Again With Short Amount <button onclick='window.history.back()'>Go Back</button> <hr/> If you Want to Change the Account Limit Click Here <a href='add_account.php?updateid=$Aid' class='button'> <button >Change Limit</button></a>";
             //  exit();
             // }
        }
    } else {
        echo "Sorry dude that crap dont exist.";
        exit();
    }
  
      $query = "INSERT INTO was_invoice (invoice_id,type,item_name,total_items,item_id,item_rate,item_quantity,item_discount,item_total,total_discount,total_price,pay_amount, amount_to_pay, cust_id, cust_name,sub_total,status,date_time,due_date,notes,user_id,shop_id, user_name, shop_name,pandi_name) VALUES " . implode(", ", $insertArr);
       if ($con->query($query) === TRUE  ) {
        $CurrentInvoiceId = mysqli_insert_id($con);
        $CurrentInvoiceName = $EInvoiceId;
        $allok = 1;
       }
       else {
          echo "Error: " . $query . "<br>" . $con->error;
          //     echo "<script type='text/javascript'>alert('Theres Problem !! Maybe your are trying to add Duplicate account that already exists. Try with another      name ')</script>";
          exit();
          }
      }



 for ($j=0; $j<$count; $j++) {
  $Eid = $itemArr[$j]; // is ko dekhna hye zarur
  $eqty = $_POST['item_quantity'][$j];
  $oqty = $productArr[$Eid];
  $ELeftQuantity = $oqty - $eqty;

            echo "id :$Eid= $oqty - $eqty = total $ELeftQuantity<br/> ";
            echo " $count <hr/>";

            $sqlItemQty = "UPDATE was_package set quantity='$ELeftQuantity' where id='$Eid'";
          

              $storySubject = mysqli_real_escape_string($con,"sent ".$eqty." Pieces <a href='invoice_show.php?id=$EInvoiceId&type=nags'> Invoice #: ".$EInvoiceId."</a>");
              $storyDetails = mysqli_real_escape_string($con,"sent ".$eqty." Pieces to <strong>".$EcustName."</strong> <a href='invoice_show.php?id=$EInvoiceId&type=nags'> Invoice #: ".$EInvoiceId."</a>");

           

              if($con->query($sqlItemQty) === TRUE )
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
if($EpayAmount>0)
  {
    $AType = 'cr';
    $EaccountAmount = $EpayAmount;
    $Ebalance = 0;
    $EAccountBalance = $Ebalance;
  $Adetails ="For <a href='invoice_show.php?id=$EInvoiceId&type=producs'> Bill #: ".$EInvoiceId." </a> | To $EcustName  - ($EaccountAmount Rs. Paid on the Spot)";

      for ($k=0; $k<$count; $k++) {
      $sdetail = $storyArr[$k]; // is ko dekhna hye zarur
      $Adetails .= $sdetail;
      }
      $Adetails .= "<br/> <span class='InvDetails'> Amount : $ETotalPrice -  $EpayAmount = (PKR) $EAmountToPay </span>";
      $Adetails = mysqli_real_escape_string($con,$Adetails);
//fetching cash account details 
      $sqlFetchCash = mysqli_query($con, "SELECT * from was_accounts where name ='cash' Limit 1");
      $productCount = mysqli_num_rows($sqlFetchCash); // count the output amount
      if ($productCount > 0) {
        while($row = mysqli_fetch_array($sqlFetchCash)){ 
             $CashAccountId = $row["id"];
             $CashAccountName = $row["name"];
           }
           $sql_cash = "INSERT INTO was_account_details (account_id,name,details,pageno,amount,type,balance, user_id, shop_id,data_type, date_time,invoice_id) VALUES('$CashAccountId','$CashAccountName','$Adetails','0','$EaccountAmount','$AType','$Ebalance','$uid','$UShop','cash','$EdateTime','$CurrentInvoiceName')";
                   if ($con->query($sql_cash) === TRUE){

                   }else
                   {
                    echo $sql_cash." <br/>".$con->error;
    echo "enssssster ho gya ";exit();

                   }
         }else
         {

         }
    

         //fetch end 


  } 
  // end cash ledgers 

  // for adding data to there acount 
  if($EAmountToPay>1)
  {
    $AType = 'dr';
    $EaccountAmount = $EAmountToPay;
    $Ebalance = $ABalance + $EAmountToPay;
    $EAccountBalance = $Ebalance;
      $Adetails = "For <a href='invoice_show.php?id=$EInvoiceId&type=nags'> Bill #: ".$EInvoiceId." </a> (Due Amount : $EAmountToPay) ";
      for ($k=0; $k<$count; $k++) {
      $sdetail = $storyArr[$k]; // is ko dekhna hye zarur
      $Adetails .= $sdetail;
      }
      $Adetails .= "<br/> <span class='InvDetails'> Amount : $ETotalPrice -  $EpayAmount = (PKR) $EAmountToPay </span>";
   $Adetails = mysqli_real_escape_string($con,$Adetails);


 $sql = "INSERT INTO was_account_details (account_id,name,details,pageno,amount,type,balance, user_id, shop_id,data_type, date_time,invoice_id) VALUES('$ECustId','$EcustName','$Adetails','0','$EaccountAmount','$AType','$Ebalance','$uid','$UShop','ledger','$EdateTime','$CurrentInvoiceName')";
  }else
  {
    $AType = 'cr';
  $Adetails = "For <a href='invoice_show.php?id=$EInvoiceId&type=nags'> Bill #: ".$EInvoiceId." </a> Paid on the Spot";
  for ($k=0; $k<$count; $k++) {
      $sdetail = $storyArr[$k]; // is ko dekhna hye zarur
      $Adetails .= $sdetail;
      }
      $Adetails .= "<br/> <span class='InvDetails'> Amount : $ETotalPrice - $EpayAmount = (PKR) $EAmountToPay </span>";
      
   $Adetails = mysqli_real_escape_string($con,$Adetails);


    $EaccountAmount = $EpayAmount;
    $Ebalance = 0 ;
    $EAccountBalance = $ABalance;
 $sql = "INSERT INTO was_account_details (account_id,name,details,pageno,amount,type,balance, user_id, shop_id,data_type, date_time,invoice_id) VALUES('$ECustId','$EcustName','$Adetails','0','$EaccountAmount','$AType','$Ebalance','$uid','$UShop','cashledger','$EdateTime','$CurrentInvoiceName')";
  }

  

      $sqlUpdate = "UPDATE was_accounts set total='$EAccountBalance' where id='$ECustId'";
if ($con->query($sql) === TRUE  ) {
   if($con->query($sqlUpdate) === TRUE  ){

    // //for notification 
    // $submitId = mysqli_insert_id($con);
    // $notificationSubject = "New Shop Name ".$name." Added";
    // $sql2 = "INSERT INTO was_notification (subject, activity_type, source_id, parent, date_time, status,shop_id) VALUES('$notificationSubject,'shops','$submitId','$uid','$date','unread','$UShop')";
    
    //      if ($con->query($sql2) === TRUE) {
              $new = $SerialID+1;
              updateInvoiceSerial($SerialID,$new); 
             header("location: invoice_show.php?id=$EInvoiceId&type=nags&show=Added Successfully ! "); 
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



 // for retriveing data for select options 
$customer_list = "<option value='0'>Select Account </option>";
$sql_customer = mysqli_query($con, "SELECT * FROM was_accounts a where a.status = 'open' and a.shop_id='$UShop' ORDER BY a.date_time DESC");
$productCount = mysqli_num_rows($sql_customer); // count the output amount
if ($productCount > 0) {
    while($row = mysqli_fetch_array($sql_customer)){ 
             $id = $row["id"];
             $name = $row["name"];
             $pandi = $row["pandi"];

             if($pandi==NULL)
             {
              $pandi = 'none';
             }
             $customer_list .= "<option value='$id $name $pandi'>$name</option>";
    }
} 
//////////////////

include('header.php');
?>
                                            <!-- Modal -->
<div id="myModal" class="modal fade" role="dialog" style="margin-top: 5%;">
  <div class="modal-dialog modal-lg">

    <!-- Modal content-->
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal">&times;</button>
        <h4 class="modal-title">Add Product in Invoice </h4>
      </div>
      <div class="modal-body">
<div class="well well-sm col-md-12" id="divHolders">
<div class="form-group col-md-12" id="itemno">
<label class="control-label"><strong>Item <span class="text-danger">*</span></strong></label>
<input class="form-control text-center" id="itemToFocus"  type="text" name="itemToFocus" value="Item" readonly>
<select class="form-control select2 " id="itemToAdd" onchange="check_item_data_to_Add()" name="itemToAdd" style="width: 100%;">
<? echo $items_list;?>

</select>
 </div>
 
<div class="form-group col-md-2" id="divQuantity">
<label class="control-label"><strong>Qty <span class="text-danger">*</span></strong></label>
<input class="form-control" id="itemToAddQty" onchange="check_item_qty_to_add()" type="number" name="itemToAddQty">
</div>
<div class="form-group col-md-2" id="divRate">
<label class="control-label"><strong>Meter </strong></label>
<input class="form-control" id="itemToAddMeter" onchange="check_item_meter_to_add()" type="number" name="itemToAddMeter">
</div>
<div class="form-group col-md-2" id="divRate">
<label class="control-label"><strong>Rate (Rs)</strong></label>
<input class="form-control" id="itemToAddRate" onchange="check_item_rate_to_add()" type="number" name="itemToAddRate">
</div>
<div class="form-group col-md-2" id="divDiscount">
<label class="control-label"><strong>Discount (Rs)</strong></label>
<input class="form-control" id="itemToAddDiscount" onchange="check_item_discount_to_add()" type="number" name="itemToAddDiscount">
</div>
<div class="form-group col-md-2" id="divItemPrice">
<label class="control-label"><strong>Amount (Rs) </strong></label>
<input class="item_total form-control" id="itemToAddAmount" onchange="check_item_total_to_add()" type="number" name="itemToAddAmount">
</div>

<div class="form-group col-md-2" ><br/>
 <input type="button" value="Add +" id="filldetails"  class="btn btn-success btn-addon m-b-sm" onclick="AddItemToAdd()">

</div> 
                                            <div class="form-group col-md-12" id="show_data"> </div>

</div>
      </div>
      <div class="">
        <button type="button" class="btn btn-default" data-dismiss="modal"> </button>
      </div>
    </div>

  </div>
</div>
                                    <!-- Modal -->
            <div class="page-inner">
                  <form name="entry1_form" action="<? echo $locate; ?>" method="post" enctype="multipart/form-data">
                <div class="row">

                           <div class="panel panel-white">
                                
                                  

                                <div id="form1" class="panel-body visible">
                                <div class="well well-sm row">
                                       
                                       <div class=" col-md-4 pull-left">
                                    <table class="table table-bordered form_table ">
                                            
                                              <tr>
                                                <th><strong>Bill #</strong></th>
                                                <th>
                                            <input type="text" id="invid" name="invid" value="<? echo $EInvoiceId; ?>" class="form-control">
                                                 </th>
                                              </tr>
                                           
                                            </table> 
                                </div>
                                <div class=" col-md-8 pull-right">
                                 <div class="form-group col-md-6">
                                            <label class="control-label"><strong>Pandi Name <span class="text-danger">*</span></strong></label>
                                           <input type="text" name="pandi_name" id="pandi_name" class="form-control" placeholder="Pandi Name  ">
                                    </div>

                                    <div class="form-group col-md-2" style='visibility: hidden;display:none;'>
                                            <label class="control-label"><strong>Due Date<span class="text-danger">*</span></strong></label>
                                            <input type="text" id="due_date" name="due_date" placeholder="MM/DD/YY" class="form-control date-picker">
                                          
                                    </div>
                                    <div class="form-group col-md-6" >
                                            <label class="control-label"><strong> Date<span class="text-danger">*</span></strong></label>
                                            <input type="text" id="date" name="date" placeholder="MM/DD/YY" class="form-control date-picker" value="0">
                                          
                                    </div>

                                    <div class="form-group col-md-2" style='visibility: hidden;display:none;'>
                                            <label class="control-label"><strong>Status<span class="text-danger">*</span></strong></label>
                                            <select name="status" class="form-control">
                                            <option value="paid">Paid</option>
                                            <option value="unpaid">Un Paid</option>
                                             </select>
                                    </div>
                                
                                  
                                </div>
                                    </div>
                                    <div class="form-group col-md-3">
                                            <label class="control-label"><strong>Customer Name <span class="text-info">(if its not  <a href="add_account.php" title="Add New Customer Account" >Add Customer </a>)</span><span class="text-danger">*</span></strong></label>
                                           <select name="cust_details" class="form-control" id="cust_details" onchange="check_customer1()">
                                               <? echo $customer_list; ?>
                                           </select>
                                    </div>

                                    <div class="form-group col-md-3">
                                            <label class="control-label"><strong>New Customer <span class="text-info">(if its not  <a href="add_account.php" title="Add New Customer Account" >Add Customer </a>)</span><span class="text-danger">*</span></strong></label>
                                           <input type="text" name="cust_details1" id="cust_details1" class="form-control" placeholder="Enter Name ">
                                    </div>

                                    <div class="form-group col-md-2">
                                            <label class="control-label"><strong>New Mobile No # <span class="text-danger">*</span></strong></label>
                                           <input type="text" name="new_mobile" id="new_mobile" class="form-control" placeholder="0300-3333333 ">
                                    </div>
                                    <div class="form-group col-md-2">
<br/>                                          <button type="button" class="btn btn-success btn-lg " data-toggle="modal" data-target="#myModal"><i class="glyphicon glyphicon-plus"></i>Add Product</button>

                                    </div>
                                      
                              <div id="section1">
                                    
                                    </div>       
</div>
                </div> <!-- for customer add -->
                <div class="row"><!-- Row for new design -->
                <div class="col-md-9 "> <!-- Div or Sidebar Col Md 4 --> 
                                    <div id="container" class="col-md-12 pre-scrollable">
                                      <div class="col-md-12" id="divHolders00" >
                                        <div class="form-group col-md-1" style="margin-right: -28px;">
                                           <label class="control-label"><strong>No <span class="text-danger">*</span></strong></label>
                                        </div>
                                        <div class="form-group col-md-2" ">
                                           <label class="control-label"><strong>Item <span class="text-danger">*</span></strong></label>
                                        </div>
                                        <div class="form-group col-md-1">
                                         <label class="control-label"><strong>Qty <span class="text-danger">*</span></strong></label>
                                      </div>
                                      <div class="form-group col-md-2">
                                         <label class="control-label"><strong>Meter <span class="text-danger">*</span></strong></label>
                                      </div>
                                      <div class="form-group col-md-2">
                                        <label class="control-label"><strong>Rate (Rs)</strong></label>
                                      </div>
                                      <div class="form-group col-md-1">
                                        <label class="control-label"><strong>Discount (Rs)</strong></label>
                                      </div>
                                      <div class="form-group col-md-2" id="divItemPrice">
                                        <label class="control-label"><strong>Amount (Rs) </strong></label>
                                       </div>
                                      <div class="form-group col-md-1" id="divItemDelete">
                                        <label class="control-label"><strong>Action</strong></label>
                                      </div>
                                    <div id="countRow" class="hidden"><? echo $countRow-1; ?> </div>

                                       </div>
                                         <?
for($i=0; $i<$countRow;$i++)
{
  echo $itemsListID[$i];

}
?>
                                    </div>
                                  
                                    <div id="total_no_of_items" class="col-md-6"> </div>
                                    <div id="total_no_of_qty" class="col-md-6"> </div>

                </div> <!-- div end sidebar -->
                <div class="col-md-3">  <!-- div side bar start  -->
<div id="main-wrapper">
                 
<div class="row">

<!-- For ItemToAdd Achi Tarah -->

                               <div class="form-group col-md-12 pull-right">
                                            <label for="exampleInputEmail1" class="control-label"><strong>Sub Total<span class="text-danger">*</span></strong></label>
                                           <div class="input-group m-b-sm">
                                                    <span class="input-group-addon">Rs</span>
                                                    <input type="number" class="form-control" name="sub_total"  id="subtotal"  readonly>
                                                    <span class="input-group-addon">.00</span>
                                                </div>
                                      </div>

                                      <div class="form-group col-md-9 pull-right">
                                            <label for="exampleInputEmail1" class="control-label"><strong>Discount <span class="text-info">(in Rs )</span> <span class="text-danger">*</span></strong></label>
                                           <div class="input-group m-b-sm">
                                                    <span class="input-group-addon">Rs</span>
                                                    <input type="number" class="form-control" name="discount" placeholder="500, 70, 2000" id="discount" onchange="check_discount()">
                                                    <span class="input-group-addon">.00</span>
                                                </div>
                                      </div>

                                       <div class="form-group col-md-10 pull-right">
                                            <label for="exampleInputEmail1" class="control-label"><strong>Total Amount<span class="text-danger">*</span></strong></label>
                                           <div class="input-group m-b-sm">
                                                    <span class="input-group-addon">Rs</span>
                                                    <input type="number" class="form-control" name="total_amount" id="total_amount" readonly="">
                                                    <span class="input-group-addon">.00</span>
                                                </div>
                                      </div>

                                      <div class="form-group col-md-12 pull-right">
                                            <label for="exampleInputEmail1" class="control-label"><strong>Pay Amount <span class="text-info">(Raqam Adayegi)</span> <span class="text-danger">*</span></strong></label>
                                           <div class="input-group m-b-sm">
                                                    <span class="input-group-addon">Rs</span>
                                                    <input type="number" class="form-control" name="pay_amount" placeholder="1200" id="pay_amount" onchange="check_payamount()">
                                                    <span class="input-group-addon">.00</span>
                                                </div>
                                      </div>

                                       <div class="form-group col-md-12 pull-right">
                                            <label for="exampleInputEmail1" class="control-label"><strong>Amount To Pay <span class="text-info">(Baqayaa)</span> <span class="text-danger">*</span></strong></label>
                                           <div class="input-group m-b-sm">
                                                    <span class="input-group-addon">Rs</span>
                                                    <input type="number" class="form-control" name="amount_to_pay" id="amount_to_pay"  readonly>
                                                    <span class="input-group-addon">.00</span>
                                                </div>
                                      </div>



                                 <!-- end itemtoAdd -->
  
                                  
</div>

                                   

                                
                            </div>

                            </div>
                    </div><!-- Row -->

                        <div class="row">
<div id="main-wrapper">


  <div class="form-group col-md-12">
                                     <label for="exampleInputEmail1" class="control-label"><strong>Notes <span class="text-danger">*</span></strong></label>
                                          
                                                    <textarea placeholder="Thank You For Purchasing" name="notes" class="form-control" rows="8"></textarea>
                                              

                                  </div>
                                             <div class="form-group">
                                    <input type="submit" value="Add This +" name="submit"  class="btn btn-success btn-addon m-b-sm " id="btnsbm" onclick="btnsubmt()">
                                    <script type="text/javascript">
                                      function btnsubmt()
                                      {

                                         var btnsbm = document.getElementById("btnsbm");
                                         btnsbm.className = "btn btn-success btn-addon m-b-sm disabled";

                                      }

                                    </script>
                                   <!-- for  disable the enter button  -->
 <script type="text/javascript">

window.addEventListener('keydown',function(e){if(e.keyIdentifier=='U+000A'||e.keyIdentifier=='Enter'||e.keyCode==13){if(e.target.nodeName=='INPUT'&&e.target.type=='text'){e.preventDefault();return false;}}},true);
</script>
                                   <!-- end disable the enter button  -->

                                             </div>
                                             </div>
                                             </form>
                            </div>

                       
                        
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

            iframe.src = 'quick_details.php?id='+item_id+'&showt=nags';
            container.appendChild(iframe);
  }

         function check_customer1()
           {

             var cust_details1 = document.getElementById("cust_details1");
             var new_mobile = document.getElementById("new_mobile");
             var cust_details = document.getElementById("cust_details");

             cust_details1.value = "0";
             new_mobile.value = "0";
             // new_mobile.readonly = true;
             // cust_details1.disabled = true;
             var check = cust_details.options[cust_details.selectedIndex].value;
            var pandi_name = document.getElementById("pandi_name");
            var itemArray = check.split(" ");
             var item_id = itemArray.slice(0,1);
             var item_name = itemArray.slice(1,2);
             var item_Pandi = itemArray.slice(2,3);
              pandi_name.value = item_Pandi;
             if(check == 0)
             {

             new_mobile.value = "";
             cust_details1.value = "";
             // new_mobile.disabled = false;
             // cust_details1.disabled = false;
             }
           }

           function check_discount()
           {

             var discount = document.getElementById("discount");
             var subtotal = document.getElementById("subtotal");
             var total_amount = document.getElementById("total_amount");
             var amount_to_pay = document.getElementById("amount_to_pay");

             var result = subtotal.value - discount.value;
             total_amount.value = amount_to_pay.value = result;
           }

           function check_payamount()
           {

            
             var pay_amount = document.getElementById("pay_amount");
             var amount_to_pay = document.getElementById("amount_to_pay");
             var total_amount = document.getElementById("total_amount");

             var result = total_amount.value - pay_amount.value;
             amount_to_pay.value = result; 
           }

// Start itemto add fields -----------------------------------------------------------------------------------------------------


           function AddItemToAdd()
           {
            var item_data = document.getElementById("itemToAdd");
             var item_quantity = document.getElementById("itemToAddQty").value;
             var item_rate = document.getElementById("itemToAddRate").value;
             var item_total = document.getElementById("itemToAddAmount").value;
             var item_discount = document.getElementById("itemToAddDiscount").value;
             var item_meter = document.getElementById("itemToAddMeter").value;
             var itemToFocus = document.getElementById("itemToFocus");


             var itemArray = item_data.value.split(" ");
             var item_id = itemArray.slice(0,1);
             var item_name = itemArray.slice(1,2);
             var item_price = itemArray.slice(2,3);
             var itemCurrentQTY = itemArray.slice(3,4);

             if(item_quantity =="" || item_rate == "" || item_total=="" || item_total==0)
             {
              alert("Please check Your Field Dont Let Them Empty !! ");

             } else
             {

             clearField();

             addFields(item_id,item_name,item_price,itemCurrentQTY,item_quantity,item_meter,item_rate,item_discount,item_total);

             CalculateTotal();
             itemToFocus.focus();
             var elmnt = document.getElementById("section1");
             elmnt.scrollIntoView();
             var elmnt1 = document.getElementById("divHolders"+count);
             elmnt1.scrollIntoView();
             }

            

           } 
           function CalculateTotal()
           {
            var subtotal = document.getElementById("subtotal");
             var total_amount = document.getElementById("total_amount");
             var total_discount = document.getElementById("discount");
             var item_meter = document.getElementById("itemToAddMeter");
             var amount_to_pay = document.getElementById("amount_to_pay");
             var pay_amount = document.getElementById("pay_amount");
             var elms = document.querySelectorAll("[class='item_total form-control']");

             var result=0;
             total_discount.value = 0;
             for(var i = 0; i < elms.length; i++) {
               result += +elms[i].value;
               }

             pay_amount.value = 0;
             subtotal.value = total_amount.value = amount_to_pay.value = result;
             CalculateTotalNoOfItemS();
           }
           function clearField() {
            var item_data = document.getElementById("itemToAdd");
             var item_quantity = document.getElementById("itemToAddQty");
             var item_rate = document.getElementById("itemToAddRate");
             var item_meter = document.getElementById("itemToAddMeter");
             var item_total = document.getElementById("itemToAddAmount");
             var item_discount = document.getElementById("itemToAddDiscount");
              item_quantity.value = "";
             item_rate.value = "";
             item_total.value = "";
             item_discount.value = "";
             item_meter.value = "";

            // body...
           }


           function check_item_data_to_Add()
           {

            
             var item_data = document.getElementById("itemToAdd");
             var item_quantity = document.getElementById("itemToAddQty");
             var item_rate = document.getElementById("itemToAddRate");
             var item_total = document.getElementById("itemToAddAmount");
             var item_meter = document.getElementById("itemToAddMeter");
             var item_discount = document.getElementById("itemToAddDiscount");

             item_quantity.value = 1;
             item_discount.value = 0;
             item_rate.value = 0;
             var itemArray = item_data.value.split(" ");
             var item_id = itemArray.slice(0,1);
             var item_name = itemArray.slice(1,2);
             var item_price = itemArray.slice(2,3);
             var itemCurrentQTY = itemArray.slice(3,4);
             item_quantity.setAttribute('max', itemCurrentQTY); 
             item_quantity.setAttribute('min', 1); 
             getComboA(item_id);
             item_meter.value = item_price;
             item_total.value =  0;


           }

           function check_item_qty_to_add()
           {

             var item_quantity = document.getElementById("itemToAddQty").value;
             var item_rate = document.getElementById("itemToAddRate").value;
             var item_meter = document.getElementById("itemToAddMeter").value;
             var item_total = document.getElementById("itemToAddAmount");

             item_total.value = item_meter * item_rate;
             item_total.onchange();
           }
           function check_item_discount_to_add()
           {

             var item_quantity = document.getElementById("itemToAddQty").value;
             var item_discount = document.getElementById("itemToAddDiscount").value;
             var item_meter = document.getElementById("itemToAddMeter").value;
             var item_rate = document.getElementById("itemToAddRate").value;
             var item_total = document.getElementById("itemToAddAmount");

             var totDiscount = item_quantity * item_discount; // ye line baad mein add ki 

             item_total.value = item_meter * item_rate;

             item_total.value = item_total.value - totDiscount;
             item_total.onchange();
           }

           function check_item_rate_to_add()
           {

             var item_rate = document.getElementById("itemToAddRate").value;
             var item_quantity = document.getElementById("itemToAddQty").value;
             var item_meter = document.getElementById("itemToAddMeter").value;
             var item_total = document.getElementById("itemToAddAmount");

             item_total.value = item_meter * item_rate;
             item_total.onchange();
           }

            function check_item_meter_to_add(check)
           {

             var item_rate = document.getElementById("itemToAddRate").value;
             var item_quantity = document.getElementById("itemToAddQty").value;
             var item_meter = document.getElementById("itemToAddMeter").value;
             var item_total = document.getElementById("itemToAddAmount");

             item_total.value = item_meter * item_rate;
             item_total.onchange();
           }

           function check_item_total_to_add()
           {

             var subtotal = document.getElementById("subtotal");
             var total_amount = document.getElementById("total_amount");
             var total_discount = document.getElementById("discount");
             var amount_to_pay = document.getElementById("amount_to_pay");
             var item_meter = document.getElementById("itemToAddMeter").value;
             var pay_amount = document.getElementById("pay_amount");
             
             var item_total = document.getElementById("item_total"+check);
             var elms = document.querySelectorAll("[class='item_total form-control']");

             var result=0;
             total_discount.value = 0;
             for(var i = 0; i < elms.length; i++) {
               result += +elms[i].value;
               }

             pay_amount.value = 0;
             subtotal.value = total_amount.value = amount_to_pay.value = result;
             // subtotal.onchange();  agr koi problem ho to is ko doabara add kar dena hey in sub total
           }
           function CalculateTotalNoOfItemS()
           {
            var elmsNo = document.querySelectorAll("[class='item_total form-control']");
            var elmsNoQty = document.querySelectorAll("[class='item_quantity form-control']");
             var total_no_of_items = document.getElementById("total_no_of_items");
             var total_no_of_qty = document.getElementById("total_no_of_qty");
             var totalQty=0;
            for(var i=0; i<elmsNoQty.length; i++)
            {
            totalQty += +elmsNoQty[i].value;
              
            }
            var total = (elmsNo.length) - 1;
            total_no_of_items.innerHTML = "<strong>Total No of Products </strong> = " + total ;
            total_no_of_qty.innerHTML = "<strong>Total No of Qty</strong> = " + totalQty ;

           }
           function onChangeItemQty()
           {
               CalculateTotalNoOfItemS();
               CalculateTotal();
           }

 // end itemto add fields -----------------------------------------------------------------------------------------------------

           function check_item_data(check)
           {

            
             var item_data = document.getElementById("item_data"+check);
             var item_quantity = document.getElementById("item_quantity"+check);
             var item_meter = document.getElementById("item_meter"+check);
             var item_rate = document.getElementById("item_rate"+check);
             var item_total = document.getElementById("item_total"+check);
             var item_discount = document.getElementById("item_discount"+check);

             item_quantity.value = 1;
             item_discount.value = 0;
             var itemArray = item_data.value.split(" ");
             var item_id = itemArray.slice(0,1);
             var item_name = itemArray.slice(1,2);
             var item_price = itemArray.slice(2,3);
             getComboA(item_id);
             item_meter.value = item_price;
             item_rate.value = 0;
             item_total.value =  item_rate.value;
             item_total.onchange();


           }

           function check_item_qty(check)
           {

             var item_quantity = document.getElementById("item_quantity"+check).value;
             var item_rate = document.getElementById("item_rate"+check).value;
             var item_total = document.getElementById("item_total"+check);
             CalculateTotalNoOfItemS();

             // item_total.value = item_quantity * item_rate;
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
             var item_meter = document.getElementById("item_meter"+check).value;
             var item_total = document.getElementById("item_total"+check);

             item_total.value = item_meter * item_rate;
             item_total.onchange();
           }

            function check_item_meter(check)
           {

             var item_rate = document.getElementById("item_rate"+check).value;
             var item_quantity = document.getElementById("item_quantity"+check).value;
             var item_meter = document.getElementById("item_meter"+check).value;
             var item_total = document.getElementById("item_total"+check);

             item_total.value = item_meter * item_rate;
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

             pay_amount.value = 0;
             subtotal.value = total_amount.value = amount_to_pay.value = result;
             subtotal.onchange();
           }

        function removeFields(countc)
        {
            var container = document.getElementById("divHolders"+countc);
            // Clear previous contents of the container
            
                container.remove();

                CalculateTotal();
                if(countc==count)
                {
                countDecrease();
                }else
                {

                }


        }
        function countDecrease()
        {

          count--;
        }
        var count=document.getElementById("countRow").innerHTML;

            function addFields(Dataid,Dataname,Dataprice,DataCurrentQty,DataItemQty,DataitemMeter,DataItemRate,DataItemDiscount,DataItemTotal){
            // Number of inputs to create well well-sm
            var number = 1;
            // Container <div> where dynamic content will be placed
            var container = document.getElementById("container");
            // Clear previous contents of the container
            
            for (i=0;i<number;i++){
              // create a div for divHolders
                   count++;
              var divHolders = document.createElement("div");
              // divHolders.setAttribute('class', ''); 
              divHolders.setAttribute('id', 'divHolders'+count); 
              divHolders.setAttribute('class', 'col-md-12'); 
              // divHolders.setAttribute('style', 'height: 1em;'); 

              // create a div for Design No
              var divDesignNo = document.createElement("div");
              divDesignNo.setAttribute('class', 'form-group col-md-1'); 
              divDesignNo.setAttribute('id', 'ItemNumber'+count);    
              divDesignNo.setAttribute('style', 'margin-right: -28px;');   

              // // Append a node with a random text
              //   var label = document.createElement("LABEL");
              //   label.setAttribute('class', 'control-label'); 
              //   label.innerHTML  = "<strong>Item <span class='text-danger'>*</span>";
              //   divDesignNo.appendChild(label);
                // Create an <input> element, set its type and name attributes 
                var input = document.createElement("div"); 
                input.innerHTML = count;
                divDesignNo.appendChild(input);

                

                divHolders.appendChild(divDesignNo);
 

              // create a div for Design No
              var divDesignNo = document.createElement("div");
              divDesignNo.setAttribute('class', 'form-group col-md-2 select2-visible-accessible'); 
              divDesignNo.setAttribute('tabindex', '1'); 
              divDesignNo.setAttribute('id', 'itemno'+count); 

              // Append a node with a random text
               
                // Create an <input> element, set its type and name attributes 
                var input = document.createElement("select");
                input.setAttribute('class', 'form-control'); 
                input.setAttribute('id', 'item_data'+count); 
                input.setAttribute('onchange', 'check_item_data('+count+')'); 
                input.type = "text";
                input.name = "itemno[]";
                input.innerHTML = "<option value='"+Dataid+" "+Dataname+" "+Dataprice+" "+DataCurrentQty+"'> "+Dataname+" - ("+DataCurrentQty+" Pieces ) </option>";
                
                divDesignNo.appendChild(input);

                

                divHolders.appendChild(divDesignNo);


              // create div for Item Quantity 
              var divQuantity = document.createElement("div");
              divQuantity.setAttribute('class', 'form-group col-md-1'); 
              divQuantity.setAttribute('id', 'divQuantity'); 

              // Append a node with a random text 
               
                // Create an <input> element, set its type and name attributes
                 var input = document.createElement("input");
                input.setAttribute('class', 'item_quantity form-control'); 
                input.setAttribute('id', 'item_quantity'+count); 
                input.setAttribute('onchange', 'check_item_qty('+count+')'); 
                input.type = "number";
                input.name = "item_quantity[]";
                input.value= DataItemQty;
                divQuantity.appendChild(input);

                divHolders.appendChild(divQuantity);

                // create div for ratee 
              var divRate = document.createElement("div");
              divRate.setAttribute('class', 'form-group col-md-2'); 
              divRate.setAttribute('id', 'divMeter'); 

              // Append a node with a random text 
               
                // Create an <input> element, set its type and name attributes
                 var input = document.createElement("input");
                input.setAttribute('class', 'form-control'); 
                input.setAttribute('id', 'item_meter'+count); 
                input.setAttribute('onchange', 'check_item_meter('+count+')'); 
                input.setAttribute('step', 'any'); 
                input.type = "number";
                input.name = "item_meter[]";
                input.value= DataitemMeter;
                divRate.appendChild(input);

                divHolders.appendChild(divRate);

                  var divRate = document.createElement("div");
              divRate.setAttribute('class', 'form-group col-md-2'); 
              divRate.setAttribute('id', 'divRate'); 

              // Append a node with a random text 
               
                // Create an <input> element, set its type and name attributes
                 var input = document.createElement("input");
                input.setAttribute('class', 'form-control'); 
                input.setAttribute('id', 'item_rate'+count); 
                input.setAttribute('onchange', 'check_item_rate('+count+')'); 
                input.setAttribute('step', 'any'); 
                input.type = "number";
                input.name = "item_rate[]";
                input.value= DataItemRate;
                divRate.appendChild(input);

                divHolders.appendChild(divRate);


                 // create div for Discount 
              var divDiscount = document.createElement("div");
              divDiscount.setAttribute('class', 'form-group col-md-1'); 
              divDiscount.setAttribute('id', 'divDiscount'); 

              // Append a node with a random text 
               
                // Create an <input> element, set its type and name attributes
                 var input = document.createElement("input");
                input.setAttribute('class', 'form-control'); 
                input.setAttribute('id', 'item_discount'+count); 
                input.setAttribute('onchange', 'check_item_discount('+count+')'); 
                input.setAttribute('step', 'any'); 
                input.type = "number";
                input.name = "item_discount[]";
                input.value= DataItemDiscount;
                divDiscount.appendChild(input);

                divHolders.appendChild(divDiscount);
                

                // create div for Item Item Price 
              var divItemPrice = document.createElement("div");
              divItemPrice.setAttribute('class', 'form-group col-md-2'); 
              divItemPrice.setAttribute('id', 'divItemPrice'); 

              // Append a node with a random text 
              
                // Create an <input> element, set its type and name attributes
                 var input = document.createElement("input");
                input.setAttribute('class', 'item_total form-control'); 
                input.setAttribute('id', 'item_total'+count); 
                input.setAttribute('step', 'any'); 
                input.setAttribute('onchange', 'check_item_total('+count+')'); 
                input.type = "number";
                input.name = "item_total[]";
                input.value= DataItemTotal;
                divItemPrice.appendChild(input);

                divHolders.appendChild(divItemPrice);


               // create div for Item Item Price 
              var divItemPrice = document.createElement("div");
              divItemPrice.setAttribute('class', 'form-group col-md-1'); 
              divItemPrice.setAttribute('id', 'divItemDelete'); 

              // Append a node with a random text 
              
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
 //  jQuery(function(){
 //   jQuery('#filldetails').click();
 // });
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