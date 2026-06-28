<?php
include('connect_to_mysql.php') ;
include('session.php');

$locate = "add_cashbook_multi.php";

// for checking the page if its authenticate for this page or not 
checkPage($locate);
$countNags = 0;

if (isset($_GET['error'])) {
$error = $_GET['error'];

    echo "<script type='text/javascript'>alert('$error!')</script>";

}
$allok = 0;
// $result = mysqli_query($con, "SELECT max(id) ii FROM was_roznama");
// if (mysqli_num_rows($result) > 0) {
//     // output data of each row
//     while($row = mysqli_fetch_assoc($result)) {
//         $max_id= $row['ii'];
//         $max_id++;
//     }
// } 
$roznama_title = " CashBook";
 $CurrentDate = date('Y-m-d');
$PreviousDate = date( 'Y-m-d', strtotime( $CurrentDate . ' -1 day' ) );

$result = mysqli_query($con, "SELECT * FROM was_cashinhand where date_time like '$PreviousDate%'");
if (mysqli_num_rows($result) > 0) {
    // output data of each row
    while($row = mysqli_fetch_assoc($result)) {
        $CashInHand= $row['c_cih'];  
    }
}else
{
  $CashInHand=0;
} 

 if (isset($_POST['account_id'])) {
    
    if($_POST['account_id']=="" || $_POST['date']=="" || $_POST['start_date']=="" || $_POST['cash_in_hand']=="" )
    {
    header("location: $locate?error=Please Fill All Required Fields "); 
    exit();

    }
     
    $EName = $roznama_title;
    $Edate = mysqli_real_escape_string($con, $_POST['date']);
    $EStartdate1 = mysqli_real_escape_string($con, $_POST['start_date']);
    $EDebitTotal = mysqli_real_escape_string($con, $_POST['debit_total']);
    $ECreditTotal = mysqli_real_escape_string($con, $_POST['credit_total']);
    $ECurrentCashinHand = mysqli_real_escape_string($con, $_POST['current_cash_in_hand']);
    $EPreviousCashinHand = mysqli_real_escape_string($con, $_POST['cash_in_hand']);
    $timestamp = strtotime($Edate);
    $date = date('Y-m-d H:i:s', $timestamp);

    $timestampStart = strtotime($EStartdate1);
    $EStartdate = date('Y-m-d H:i:s', $timestampStart);

    $ShopID = $UShop;
    

    if(isset($_POST['accounts']))
    {
    $cntAccountNo = count($_POST['accounts']);
    $cntDesignNo = count($_POST['details']);
    $cntMillName = count($_POST['pageno']);
    $cntQty = count($_POST['amount']);
    $cntMeter = count($_POST['type']);

    }else
    {
      $cntAccountNo = 0;
    $cntDesignNo = 0;
    $cntMillName = 0;
    $cntQty = 0;
    $cntMeter = 0;
    }


   



// image code ends here


// for bulk addd
if ($cntAccountNo > 0 && $cntAccountNo == $cntDesignNo && $cntAccountNo == $cntMillName && $cntAccountNo == $cntQty && $cntAccountNo == $cntMeter  ) {
    $insertArr = array();
    for ($i=0; $i<$cntAccountNo; $i++) {

        $EaccountId = mysqli_real_escape_string($con,$_POST['accounts'][$i]);

        if($EaccountId!='0')
        {
        $EAccountArr = explode(" ",$EaccountId);
        $EaccountId = $EAccountArr[0];
        $EName = $EAccountArr[2];
        // for avoiding the confusion of total balance from run time 
        $sql_fetchBalance = mysqli_query($con, "SELECT * FROM was_accounts p where p.id='$EaccountId' and p.shop_id='$UShop' LIMIT 1");
        $productCount = mysqli_num_rows($sql_fetchBalance); // count the output amont
                if ($productCount > 0) {
                    while($row = mysqli_fetch_array($sql_fetchBalance)){  
                     $EaccountTotal = $row["total"];  
                   }
                 }
        }else
        {
        echo "$EaccountId You Forgot to Fill All Details ";
          break;
        }
        $chk = mysqli_real_escape_string($con,$_POST['pageno'][$i]);
        if($chk == "")
        {
            $pageno = 0;
        }else
        {
            $pageno = mysqli_real_escape_string($con,$_POST['pageno'][$i]);

        }

        $Etype = mysqli_real_escape_string($con,$_POST['type'][$i]);


        $checkAmount = mysqli_real_escape_string($con,$_POST['amount'][$i]);
        $checkDetails = mysqli_real_escape_string($con,$_POST['details'][$i]);

    if($Etype=='dr')
    {
    $Ubalance = $EaccountTotal + $checkAmount;
    }else if($Etype=='cr')
    {
    $Ubalance = $EaccountTotal - $checkAmount;
    }
        if($checkAmount != "" && $checkDetails != "")
        {

        
        $insertArr[] = "('" . $EaccountId . "',
        '" . $EName . "',
        '" . mysqli_real_escape_string($con,$_POST['details'][$i]) . "',
        '" . $pageno . "',
        '" . mysqli_real_escape_string($con,$_POST['amount'][$i]) . "',
        '" . $Etype . "',
        '" . $Ubalance . "',
        '" . $uid . "',
        '" . $ShopID . "',
        'ledger',
        '" . $EStartdate . "',
        '" . $date . "')";
        $countNags++;

         $sqlUpdate = "UPDATE was_accounts set total='$Ubalance' where id='$EaccountId'";
         if ($con->query($sqlUpdate) === TRUE)
         {

         }
      }

}
 $sql = "INSERT INTO was_account_details (account_id,name,details,pageno,amount,type,balance, user_id, shop_id, data_type, s_date_time, date_time) VALUES " . implode(", ", $insertArr);
      if ($con->query($sql) === TRUE  ) {
        $allok = 1;
       }
       else {
          echo "Error: " . $sql . "<br>" . $con->error;
          exit();
          }


}


    //


     if($allok=1){
             $submitId = mysqli_insert_id($con);

$fetchCashInHand = mysqli_query($con, "SELECT * FROM was_cashinhand where date_time like '$date%'");
if (mysqli_num_rows($fetchCashInHand) > 0) {
    // output data of each row
    while($row = mysqli_fetch_assoc($fetchCashInHand)) {
      $CIHid = $row['id']; 
      $CIHDate = $row['date_time']; 
             
    } 
     $sqlAddCashInHand = "UPDATE was_cashinhand set p_cih='$EPreviousCashinHand',p_date_time='$PreviousDate',c_cih='$ECurrentCashinHand',debit_total='$EDebitTotal',credit_total='$ECreditTotal',user_id='$uid' where id='$CIHid' and date_time='$CIHDate'";

}else
{
     $sqlAddCashInHand = "INSERT INTO was_cashinhand (p_cih,p_date_time,c_cih,debit_total,credit_total,shop_id,user_id, date_time) VALUES ('$EPreviousCashinHand','$PreviousDate','$ECurrentCashinHand','$EDebitTotal','$ECreditTotal','$UShop','$uid','$date')";
} 
            
                  if ($con->query($sqlAddCashInHand) === TRUE  ) {
                   header("location: roznama.php?id=0&date=$date&show=Added Successfully ! ");
                    exit(); 
                  }else
                  {
                    echo "$sqlAddCashInHand".$con->error;exit();
                    header("location: roznama.php?id=0&date=$date&show=Roznama Added But Theres Problem in Cash In Hand While adding  ! ");
                    exit(); 
                  }
  
         }else
         {
            echo "there something wrong";
         }
        



}


 $items_list = "<option value='0'> Please Select Item </option>";
$sql_item = mysqli_query($con, "SELECT * FROM was_accounts p where p.shop_id='$UShop' and (p.type<>'Company-mill' and p.type<>'Company-Emb' and p.type<>'Company-Pack') ORDER BY p.date_time ASC");
$productCount = mysqli_num_rows($sql_item); // count the output amont
if ($productCount > 0) {
    while($row = mysqli_fetch_array($sql_item)){ 
             $Pid = $row["id"];
             $Pname = $row["name"];
             $PTotal = $row["total"];  
 

             $items_list .= "<option value='$Pid $PTotal $Pname'>$Pname ( Balance : $PTotal Rs)</option>";
           
    }
    } else {
    $items_list = "<option value='0'>Theres No Data Found </option> ";
}

include('header.php');
?>
            
            <div class="page-inner">
                <div class="page-title">
                    <h3>CashBook Details</h3>
                    <div class="page-breadcrumb">
                       
                    </div>
                </div>
                <div id="main-wrapper">
                    <div class="row">
                    <div class="col-md-12">
                            <div class="panel panel-white">
                                <div class="panel-heading clearfix">
                                    <h4 class="panel-title">Add New CashBook Data </h4>
                                </div>

                                <div id="form1" class="panel-body visible ">

                               
                                    <form name="entry1_form" action="<? echo $locate; ?>" method="post" enctype="multipart/form-data">
                                   <!-- this is from where all fields come from JS -->
                                    <div class="row">
                                     <div class="form-group col-md-3">
                                            <label class="control-label"><strong>Account CashBook <span class="text-danger">*</span></strong></label>
                                           
                                             <div class="input-group  col-md-12">
                                                    <input type="text" class="form-control" value="<? echo $roznama_title; ?>" readonly>
                                                    <input type="text" class="form-control hidden" name="account_id" id="account_id" value="0" >
                                                  
                                                </div>  

                                                
                                            
                                    </div>

                                    <div class="form-group col-md-3">
                                            <label class="control-label"><strong>Cash In Hand  <span class="text-danger">*</span></strong></label>
                                           
                                            <div class="input-group col-md-12">
                                                    <input type="number" class="form-control" name="cash_in_hand" id="cash_in_hand" value="<? echo $CashInHand; ?>">
                                                    
                                                  
                                                </div>  

                                                
                                            
                                    </div>

                                    <div class="form-group col-md-2">
                                            <label class="control-label"><strong>Start Date <span class="text-danger">*</span></strong></label>
                                           
                                            <div class="input-group col-md-12">
                                                    <input type="text" class="form-control date-picker" name="start_date" id="start_date" placeholder="Month/Day/Year">
                                                    
                                                  
                                                </div>  

                                                
                                            
                                    </div>
                                    <div class="form-group col-md-2">
                                            <label class="control-label"><strong>End Date <span class="text-danger">*</span></strong></label>
                                           
                                            <div class="input-group col-md-12">
                                                    <input type="text" class="form-control date-picker" name="date" id="date" placeholder="Month/Day/Year">
                                                    
                                                  
                                                </div>  

                                                
                                            
                                    </div>
                                    <div class="form-group col-md-2">
                                    <br/>
                                     <button type="button" class="btn btn-success btn-lg " data-toggle="modal" data-target="#myModal"><i class="glyphicon glyphicon-plus"></i>Add Product</button>
                                    <!-- Modal -->
<div id="myModal" class="modal fade" role="dialog" style="margin-top: 5%;">
  <div class="modal-dialog modal-lg">

    <!-- Modal content-->
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal">&times;</button>
        <h4 class="modal-title">Add CashBook Data </h4>
      </div>
      <div class="modal-body">
        <div class="well well-sm col-md-12" id="divHolders">
<div class="form-group col-md-12" id="itemno">
<input class="form-control text-center" id="itemToFocus"  type="text" name="itemToFocus" value="Accounts Data" readonly>
 
 </div>
 <div class="form-group col-md-3" id="itemno">
<label class="control-label"><strong>Account <span class="text-danger">*</span></strong></label>
<select class="form-control select2 " id="itemToAdd" onchange="check_item_data_to_Add()" name="itemToAdd" style="width: 100%;">
<? echo $items_list;?>

</select>
 </div>
<div class="form-group col-md-3" id="divQuantity">
<label class="control-label"><strong>Amount <span class="text-danger">*</span></strong></label>
<input class="form-control" id="itemToAddAmount" onchange="check_item_amount_to_add()" type="number" name="itemToAddAmount">
</div>
<div class="form-group col-md-3" id="divRate">
<label class="control-label"><strong>Type </strong></label>
<select class="form-control select2 " id="itemToAddType" onchange="check_item_type_to_Add()" name="itemToAddType" style="width: 100%;">
<option value="dr">Debit (Naam)</option>
<option value="cr">Credit (Jama)</option>

</select>
</div>
<div class="form-group col-md-3" id="divDiscount">
<label class="control-label"><strong>Page#</strong></label>
<input class="form-control" id="itemToAddPageNo" type="number" name="itemToAddPageNo" value="0">
</div>

<div class="form-group col-md-12" id="divDiscount">
<label class="control-label"><strong>Details</strong></label>
<textarea class="form-control" id="itemToAddDetails" type="number" name="itemToAddDetails"></textarea> 
</div>


<div class="form-group col-md-2" ><br/>
 <input type="button" value="Add +" id="filldetails"  class="btn btn-success btn-addon m-b-sm" onclick="AddItemToAdd()">

</div>

<div class="row">

<!-- For ItemToAdd Achi Tarah -->

                               <div class="col-md-4">
                                            <label for="exampleInputEmail1" class="control-label"><strong>Account Balance<span class="text-danger">*</span></strong></label>
                                           <div class="input-group m-b-sm">
                                                    <span class="input-group-addon">Rs</span>
                                                    <input type="number" class="form-control" name="account_balance" id="account_balance" value="0" readonly>
                                                    <span class="input-group-addon">.00</span>
                                                </div>
                                      </div>

                                      <div class="col-md-5">
                                            <label for="exampleInputEmail1" class="control-label"><strong>New Balance  <span class="text-danger">*</span></strong></label>
                                           <div class="input-group m-b-sm">
                                                    <span class="input-group-addon">Rs</span>
                                                    <input type="number" class="form-control" name="new_balance" id="new_balance" value="0" readonly>
                                                    <span class="input-group-addon">.00</span>
                                                </div>
                                      </div>

</div>
                                            <!-- <div class="form-group col-md-12" id="show_data"> </div> -->

</div>
      </div>
      <div class="">
        <button type="button" class="btn btn-default" data-dismiss="modal"> </button>
      </div>
    </div>

  </div>
</div>
                                    <!-- Modal -->
                                    </div> 
                                    </div>   <!-- Row hy ye  -->
                                    <div id="container1" class="col-md-12">
                                       <div class=" " id="divHolders0" >
                                        <div class="form-group col-md-1" style="margin-right: -28px;">
                                           <label class="control-label"><strong>No <span class="text-danger">*</span></strong></label>
                                        </div>
                                        <div class="form-group col-md-2" ">
                                           <label class="control-label"><strong>Account <span class="text-danger">*</span></strong></label>
                                        </div>
                                          <div class="form-group col-md-3" id="divItemPrice">
                                        <label class="control-label"><strong>Details </strong></label>
                                       </div>
                                      <div class="form-group col-md-2">
                                         <label class="control-label"><strong>Amount <span class="text-danger">*</span></strong></label>
                                      </div>
                                      
                                      <div class="form-group col-md-2">
                                        <label class="control-label"><strong>Type</strong></label>
                                      </div>
                                      <div class="form-group col-md-1">
                                        <label class="control-label"><strong>Page#</strong></label>
                                      </div>
                                    
                                      <div class="form-group col-md-1" id="divItemDelete">
                                        <label class="control-label"><strong>Action</strong></label>
                                      </div>
                                       </div>
                                    </div>
                                    <!-- <div id="container2" class="col-md-6"></div> -->


                                    <div class="row"> <!-- div row walaa start --> 
                                    <div class="col-md-4" id="scrollDownToThis">
                                    </div>
                                    <div class="col-md-2">
                                    <label   class="control-label"><strong>Debit Total  <span class="text-danger">*</span></strong></label>
                                           <div class="input-group m-b-sm">
                                                    <span class="input-group-addon">Rs</span>
                                                    <input type="number" class="form-control" name="debit_total" id="debit_total" value="0" readonly>
                                                    <span class="input-group-addon">.00</span>
                                                </div>
                                    </div>
                                    <div class="col-md-2">
                                    <label   class="control-label"><strong>Credit Total  <span class="text-danger">*</span></strong></label>
                                           <div class="input-group m-b-sm">
                                                    <span class="input-group-addon">Rs</span>
                                                    <input type="number" class="form-control" name="credit_total" id="credit_total" value="0" readonly>
                                                    <span class="input-group-addon">.00</span>
                                                </div>
                                    </div>
                                    <div class="col-md-4">
                                    <label   class="control-label"><strong>CashInHand  <span class="text-danger">*</span></strong></label>
                                           <div class="input-group m-b-sm">
                                                    <span class="input-group-addon">Rs</span>
                                                    <input type="number" class="form-control" name="current_cash_in_hand" id="current_cash_in_hand" value="0" readonly>
                                                    <span class="input-group-addon">.00</span>
                                                </div>
                                    </div>


                                    </div>  <!-- div row walaa end --> 
  
          

                                             <div class="form-group row">
                                     <input type="submit" value="Add This +" name="submit"  class="btn btn-success btn-addon m-b-sm " id="btnsbm" onclick="btnsubmt()">
                                    <script type="text/javascript">
                                      function btnsubmt()
                                      {

                                         var btnsbm = document.getElementById("btnsbm");
                                         btnsbm.className = "btn btn-success btn-addon m-b-sm disabled";

                                      }
                                    </script>
                                             </div>
                                             </form>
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

  // Start itemto add fields -----------------------------------------------------------------------------------------------------


           function AddItemToAdd()
           {
            var itemToAdd = document.getElementById("itemToAdd");
             var itemToAddAmount = document.getElementById("itemToAddAmount").value;
             var itemToAddType = document.getElementById("itemToAddType").value;
             var itemToAddPageNo = document.getElementById("itemToAddPageNo").value;
             var itemToAddDetails = document.getElementById("itemToAddDetails").value;
             var itemToFocus = document.getElementById("itemToFocus");


             var itemArray = itemToAdd.value.split(" ");
             var item_id = itemArray.slice(0,1);
             var item_balance = itemArray.slice(1,2);
             var item_name = itemArray.slice(2,3); 

             itemToFocus.focus();

             if(itemToAddAmount =="" || itemToAddType == "" || itemToAddPageNo==""|| itemToAddDetails =="" )
             {
              alert("Please check Your Field Dont Let Them Empty !! ");

             }  // else if(item_quantity  > itemCurrentQTY)   // {   //   alert("You cannot Enter More Then "+itemCurrentQTY+" Qty for "+item_name+" !! ");  // }
             else
             {


             addFields(item_id,item_balance,item_name,itemToAddAmount,itemToAddType,itemToAddPageNo,itemToAddDetails);

             CalculateTotalDebit();
             CalculateTotalCredit();
             var elmnt = document.getElementById("scrollDownToThis");
             elmnt.scrollIntoView();
             var elmnt1 = document.getElementById("divHolders"+count);
             elmnt1.scrollIntoView();
             clearField();
             }

            

           } 
           function CalculateTotalDebit()
           {
             var debit_total = document.getElementById("debit_total"); 
             var elms = document.querySelectorAll("[class='item_dr form-control']");

             var result=0; 
             for(var i = 0; i < elms.length; i++) {
               result += +elms[i].value;
               }
               debit_total.value = result;
               CalculateCashInHand();
           }

           function CalculateCashInHand()
           {
             var cash_in_hand = document.getElementById("cash_in_hand").value; 
             var debit_total = document.getElementById("debit_total").value; 
             var credit_total = document.getElementById("credit_total").value;  
             var current_cash_in_hand = document.getElementById("current_cash_in_hand");  

             var result = parseFloat(cash_in_hand)+parseFloat(credit_total);
             current_cash_in_hand.value = parseFloat(result) - parseFloat(debit_total);

              
           }
           function CalculateTotalCredit()
           {
             var credit_total = document.getElementById("credit_total"); 
             var elms = document.querySelectorAll("[class='item_cr form-control']");

             var result=0; 
             for(var i = 0; i < elms.length; i++) {
               result += +elms[i].value;
               }
               credit_total.value = result;
               CalculateCashInHand();

           }
           function clearField() {
            var item_data = document.getElementById("itemToAdd");
             var itemToAddAmount = document.getElementById("itemToAddAmount");
             var itemToAddDetails = document.getElementById("itemToAddDetails");
             var itemToAddPageNo = document.getElementById("itemToAddPageNo"); 

             var account_balance = document.getElementById("account_balance");
             var new_balance = document.getElementById("new_balance");
              itemToAddAmount.value = "";
             itemToAddDetails.value = "";
             itemToAddPageNo.value = "0"; 
             account_balance.value = "0"; 
             new_balance.value = "0"; 

            // body...
           }


           function check_item_data_to_Add()
           {

            
             var item_data = document.getElementById("itemToAdd");
             var itemToAddAmount = document.getElementById("itemToAddAmount");
             var itemToAddDetails = document.getElementById("itemToAddDetails");
             var itemToAddPageNo = document.getElementById("itemToAddPageNo");
             var account_balance = document.getElementById("account_balance");
             var new_balance = document.getElementById("new_balance");
 
             var itemArray = item_data.value.split(" ");
             var item_id = itemArray.slice(0,1);
             var item_balance = itemArray.slice(1,2);
             var item_name = itemArray.slice(2,3); 

             // itemToAddAmount.setAttribute('min', 1); 
             // getComboA(item_id); // for embed view ky lie 
             account_balance.value = item_balance;
             new_balance.value =  item_balance;
             // item_total.onchange();  //because ye is sy select wala option apny ap band nai hota tha 


           }

           function check_item_amount_to_add()
           {

              var item_data = document.getElementById("itemToAdd");
             var itemToAddAmount = document.getElementById("itemToAddAmount");
             var itemToAddDetails = document.getElementById("itemToAddDetails");
             var itemToAddPageNo = document.getElementById("itemToAddPageNo");
             var itemToAddType = document.getElementById("itemToAddType");
             var account_balance = document.getElementById("account_balance");
             var new_balance = document.getElementById("new_balance");

             if(itemToAddType.value=="dr")
             { 
              var result = parseFloat(account_balance.value) + parseFloat(itemToAddAmount.value);
             new_balance.value = result; 

             }else
             {
             var result = parseFloat(account_balance.value) - parseFloat(itemToAddAmount.value);
             new_balance.value = result; 

             } 
           }
           function check_item_type_to_Add()
           {

              var item_data = document.getElementById("itemToAdd");
             var itemToAddAmount = document.getElementById("itemToAddAmount");
             var itemToAddDetails = document.getElementById("itemToAddDetails");
             var itemToAddPageNo = document.getElementById("itemToAddPageNo");
             var itemToAddType = document.getElementById("itemToAddType");
             var account_balance = document.getElementById("account_balance");
             var new_balance = document.getElementById("new_balance");

             if(itemToAddType.value=="dr")
             { 
              var result = parseFloat(account_balance.value) + parseFloat(itemToAddAmount.value);
             new_balance.value = result; 

             }else
             {
             var result = parseFloat(account_balance.value) - parseFloat(itemToAddAmount.value);
             new_balance.value = result; 

             } 
           }

           // function checkiyem()
           // {

           //   var item_rate = document.getElementById("itemToAddRate").value;
           //   var item_quantity = document.getElementById("itemToAddQty").value;
           //   var item_total = document.getElementById("itemToAddAmount");

           //   item_total.value = item_quantity * item_rate;
           //   item_total.onchange();
           // }

           // function check_item_total_to_add()
           // {

           //   var subtotal = document.getElementById("subtotal");
           //   var total_amount = document.getElementById("total_amount");
           //   var total_discount = document.getElementById("discount");
           //   var amount_to_pay = document.getElementById("amount_to_pay");
           //   var pay_amount = document.getElementById("pay_amount");
             
           //   var item_total = document.getElementById("item_total"+check);
           //   var elms = document.querySelectorAll("[class='item_total form-control']");

           //   var result=0;
           //   total_discount.value = 0;
           //   for(var i = 0; i < elms.length; i++) {
           //     result += +elms[i].value;
           //     }

           //   pay_amount.value = 0;
           //   subtotal.value = total_amount.value = amount_to_pay.value = result;
           //   // subtotal.onchange();  agr koi problem ho to is ko doabara add kar dena hey in sub total
           // }

 // end itemto add fields -----------------------------------------------------------------------------------------------------
            function check_item_amount(check)
           {

             var ItemAmount = document.getElementById("amount"+check).value;
             var type = document.getElementById("type"+check).value;

             var account_balance = document.getElementById("account_balance");
             var new_balance = document.getElementById("new_balance");


             CalculateTotalDebit();
             CalculateTotalCredit();

           }
            function removeFields(countc)
           {
            var container = document.getElementById("divHolders"+countc);
            // Clear previous contents of the container
            
                container.remove();
 
             CalculateTotalDebit();
             CalculateTotalCredit();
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
        var count=0;
            var number = 1;

       function addFields(Dataid,DataBalance,Dataname,DataitemAmount,DataitemType,DataitemPageNo,DataItemDetails){
            // Number of inputs to create well well-sm
            // Container <div> where dynamic content will be placed
            var container = document.getElementById("container1");
            // Clear previous contents of the container
            
            for (i=0;i<number;i++){
              // create a div for divHolders
                count++;
              var divHolders = document.createElement("div");
              // divHolders.setAttribute('class', ''); 
              divHolders.setAttribute('id', 'divHolders'+count); 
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

              // // Append a node with a random text
              //   var label = document.createElement("LABEL");
              //   label.setAttribute('class', 'control-label'); 
              //   label.innerHTML  = "<strong>Item <span class='text-danger'>*</span>";
              //   divDesignNo.appendChild(label);
                // Create an <input> element, set its type and name attributes 
                var input = document.createElement("select");
                input.setAttribute('class', 'form-control select2'); 
                input.setAttribute('id', 'accounts'+count); 
                input.name = "accounts[]"; 
                input.innerHTML = "<option value='"+Dataid+" "+DataBalance+" "+Dataname+"'> "+Dataname+" </option>";
                divDesignNo.appendChild(input);

                

                divHolders.appendChild(divDesignNo);


              // create div for Item Quantity 
              var divQuantity = document.createElement("div");
              divQuantity.setAttribute('class', 'form-group col-md-3'); 
              divQuantity.setAttribute('id', 'divQuantity'); 

              // // Append a node with a random text 
              //   var label = document.createElement("LABEL");
              //   label.setAttribute('class', 'control-label'); 
              //   label.innerHTML  = "<strong>Qty <span class='text-danger'>*</span>";
              //   divQuantity.appendChild(label);
                // Create an <input> element, set its type and name attributes
                 var input = document.createElement("input");
                input.setAttribute('class', 'form-control'); 
                input.setAttribute('id', 'details'+count); 
                input.type = "text";
                input.name = "details[]";
                input.value= DataItemDetails;
                divQuantity.appendChild(input);

                divHolders.appendChild(divQuantity);

                // create div for ratee 
              var divRate = document.createElement("div");
              divRate.setAttribute('class', 'form-group col-md-2'); 
              divRate.setAttribute('id', 'divRate'); 

              // // Append a node with a random text 
              //   var label = document.createElement("LABEL");
              //   label.setAttribute('class', 'control-label'); 
              //   label.innerHTML  = "<strong>Rate (Rs)";
              //   divRate.appendChild(label);
                // Create an <input> element, set its type and name attributes
               
                if(DataitemType=='dr')
                {
                    var input = document.createElement("input");
                input.setAttribute('class', 'item_dr form-control'); 
                input.setAttribute('onchange', 'check_item_amount('+count+')'); 
                input.setAttribute('id', 'amount'+count); 
                input.type = "number";
                input.name = "amount[]";
                input.value= DataitemAmount;
                divRate.appendChild(input);

                divHolders.appendChild(divRate);


                 // create div for Discount 
              var divDiscount = document.createElement("div");
              divDiscount.setAttribute('class', 'form-group col-md-2'); 
              divDiscount.setAttribute('id', 'divDiscount'); 

              // // Append a node with a random text 
              //   var label = document.createElement("LABEL");
              //   label.setAttribute('class', 'control-label'); 
              //   label.innerHTML  = "<strong>Discount (Rs)";
              //   divDiscount.appendChild(label);
                // Create an <input> element, set its type and name attributes
                   var input = document.createElement("input");
                input.setAttribute('class', 'form-control'); 
                input.setAttribute('id', 'type'+count); 
                input.setAttribute('style', 'background-color: #c0ffaa;'); 
                input.setAttribute('readonly', 'true'); 
                input.type = "text";
                input.name = "type[]";
                input.value= DataitemType;
                divDiscount.appendChild(input);
                }else
                {
                    var input = document.createElement("input");
                input.setAttribute('class', 'item_cr form-control'); 
                input.setAttribute('onchange', 'check_item_amount('+count+')'); 
                input.setAttribute('id', 'amount'+count); 
                input.type = "number";
                input.name = "amount[]";
                input.value= DataitemAmount;
                divRate.appendChild(input);

                divHolders.appendChild(divRate);


                 // create div for Discount 
              var divDiscount = document.createElement("div");
              divDiscount.setAttribute('class', 'form-group col-md-2'); 
              divDiscount.setAttribute('id', 'divDiscount'); 

              // // Append a node with a random text 
              //   var label = document.createElement("LABEL");
              //   label.setAttribute('class', 'control-label'); 
              //   label.innerHTML  = "<strong>Discount (Rs)";
              //   divDiscount.appendChild(label);
                // Create an <input> element, set its type and name attributes
                   var input = document.createElement("input");
                input.setAttribute('class', 'form-control'); 
                input.setAttribute('style', 'background-color: #ffaaaa;'); 
                input.setAttribute('id', 'type'+count); 
                input.type = "text";
                input.name = "type[]";
                input.value= DataitemType;
                divDiscount.appendChild(input);
                }

                divHolders.appendChild(divDiscount);
                

                // create div for Item Item Price 
              var divItemPrice = document.createElement("div");
              divItemPrice.setAttribute('class', 'form-group col-md-1'); 
              divItemPrice.setAttribute('id', 'divItemPrice'); 

              // // Append a node with a random text 
              //   var label = document.createElement("LABEL");
              //   label.setAttribute('class', 'control-label'); 
              //   label.innerHTML  = "<strong>Amount (Rs) ";
              //   divItemPrice.appendChild(label);
                // Create an <input> element, set its type and name attributes
                 var input = document.createElement("input");
                input.setAttribute('class', 'pageno form-control'); 
                input.setAttribute('id', 'pageno'+count); 
                input.type = "number";
                input.name = "pageno[]";
                input.value= DataitemPageNo;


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

 

        //  function add_Credit_fields(){
        //     // Number of inputs to create well well-sm
        //     var number = document.getElementById("member").value;
        //     // Container <div> where dynamic content will be placed
        //     var container = document.getElementById("container2");
        //     // Clear previous contents of the container
            
        //     for (i=0;i<number;i++){
        //      // create a credit side //---------------------------------------------
        //          // create a div for Design No
        //       var divHolders2 = document.createElement("div");
        //       divHolders2.setAttribute('class', 'well well-sm'); 
        //       divHolders2.setAttribute('id', 'divHolders2'); 
        //       divHolders2.setAttribute('style', 'background-color: #adf9d6;height:350px;'); 

        //       // create a div for Design No
        //       var divDesignNo = document.createElement("div");
        //       divDesignNo.setAttribute('class', 'form-group'); 
        //       divDesignNo.setAttribute('id', 'divDesignNo'); 

        //       // Append a node with a random text
        //         var label = document.createElement("LABEL");
        //         label.setAttribute('class', 'control-label'); 
        //         label.innerHTML  = "<strong>Account <span class='text-danger'>*</span>";
        //         divDesignNo.appendChild(label);
        //         // Create an <input> element, set its type and name attributes 
        //          var input = document.createElement("select");
        //         input.setAttribute('class', 'form-control'); 
        //         input.setAttribute('id', 'accounts'); 
        //         input.setAttribute('onchange', 'check_item_data()'); 
        //         input.name = "accounts[]";
                
        //         input.innerHTML = "<? echo $items_list; ?>";
        //         divDesignNo.appendChild(input);

        //         divHolders2.appendChild(divDesignNo);

        //       // create a div for Design No
        //       var divDesignNo = document.createElement("div");
        //       divDesignNo.setAttribute('class', 'form-group'); 
        //       divDesignNo.setAttribute('id', 'divDesignNo'); 

        //       // Append a node with a random text
        //         var label = document.createElement("LABEL");
        //         label.setAttribute('class', 'control-label'); 
        //         label.innerHTML  = "<strong>Details <span class='text-danger'>*</span>";
        //         divDesignNo.appendChild(label);
        //         // Create an <input> element, set its type and name attributes 
        //         var input = document.createElement("textarea");
        //         input.setAttribute('class', 'form-control'); 
        //         input.name = "details[]";
        //         input.placeholder = "Ex : From Mezan Bank or From Mill ";
        //         divDesignNo.appendChild(input);

        //         divHolders2.appendChild(divDesignNo);


        //       // create div for Mill name 
        //       var divMillName = document.createElement("div");
        //       divMillName.setAttribute('class', 'form-group col-md-6'); 
        //       divMillName.setAttribute('id', 'divMillName'); 

        //       // Append a node with a random text 
        //         var label = document.createElement("LABEL");
        //         label.setAttribute('class', 'control-label'); 
        //         label.innerHTML  = "<strong>Amount <span class='text-danger'>*</span>";
        //         divMillName.appendChild(label);
        //         // Create an <input> element, set its type and name attributes
        //         var input = document.createElement("input");
        //         input.setAttribute('class', 'form-control'); 
        //         input.type = "number";
        //         input.name = "amount[]";
        //         input.placeholder = "2000";
        //         divMillName.appendChild(input);

        //         divHolders2.appendChild(divMillName);
                

              
                

        //       // create div for Type 
        //       var divType = document.createElement("div");
        //       divType.setAttribute('class', 'form-group col-md-6'); 
        //       divType.setAttribute('id', 'divType'); 
        //       // Append a node with a random text
        //         var label = document.createElement("LABEL");
        //         label.setAttribute('class', 'control-label'); 
        //         label.innerHTML  = "<strong>Type<span class='text-danger'>*</span>";
        //         divType.appendChild(label);
        //         // Create an <input> element, set its type and name attributes 
        //         var input = document.createElement("select");
        //         input.setAttribute('class', 'form-control'); 
        //         input.type = "text";
        //         input.name = "type[]";
        //         var opt = document.createElement('option');
        //         opt.value = "cr";
        //         opt.innerHTML = "Credit ( Naam )";
        //         input.appendChild(opt);
        //         divType.appendChild(input);

             
                
        //         divHolders2.appendChild(divType);

        //         // create div for Mill name 
        //       var divPageno = document.createElement("div");
        //       divPageno.setAttribute('class', 'form-group col-md-12'); 
        //       divPageno.setAttribute('id', 'divPageno'); 

        //       // Append a node with a random text 
        //         var label = document.createElement("LABEL");
        //         label.setAttribute('class', 'control-label'); 
        //         label.innerHTML  = "<strong>Page NO # <span class='text-danger'>*</span>";
        //         divPageno.appendChild(label);
        //         // Create an <input> element, set its type and name attributes
        //         var input = document.createElement("input");
        //         input.setAttribute('class', 'form-control'); 
        //         input.type = "number";
        //         input.name = "pageno[]";
        //         input.placeholder = "Ex 103,105";
        //         divPageno.appendChild(input);

        //         divHolders2.appendChild(divPageno);
                

        //       container.appendChild(divHolders2);

                

        //         //////////////

              
        //         //adding all div 
        //         // Append a line break 
        //         container.appendChild(document.createElement("hr"));
        //     }
        // }

  </script>

  <script type="text/javascript">
//   jQuery(function(){
//    jQuery('#filldetails').click();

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