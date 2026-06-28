<?php
include('connect_to_mysql.php') ;
include('session.php');

$locate = "roznama.php";

// for checking the page if its authenticate for this page or not 
checkPage($locate);


if (isset($_GET['show'])) {
$error = $_GET['show'];
    echo "<script type='text/javascript'>alert('$error!')</script>";

}


// Delete Item Question to Admin, and Delete Product if they choose
if (isset($_GET['yesdelete'])) {
    // remove item from system and delete its picture
    // delete from database
    $id_to_delete = $_GET['yesdelete'];
    $id = $_GET['id'];
    $date = $_GET['date'];
    $amountToDelete = $_GET['amount'];
    $Type = $_GET['type'];


    //fetch data 
    $sql_fetchBalance = mysqli_query($con, "SELECT * FROM was_accounts p where p.id='$id' and p.shop_id='$UShop' LIMIT 1");
        $productCount = mysqli_num_rows($sql_fetchBalance); // count the output amont
                if ($productCount > 0) {
                    while($row = mysqli_fetch_array($sql_fetchBalance)){  
                     $EaccountTotal = $row["total"];  

                   }
        if($Type=="dr")
        {
            $ElefTotal = $EaccountTotal - $amountToDelete;

        }else
        {
            $ElefTotal = $EaccountTotal + $amountToDelete;

        }
        $sqlUpdate = "UPDATE was_accounts set total='$ElefTotal' where id='$id'";
         if ($con->query($sqlUpdate) === TRUE)
         {
                  $sql = mysqli_query($con,"DELETE FROM was_account_details WHERE id='$id_to_delete' LIMIT 1") or die (mysqli_error($con));
                  // unlink the image from server
                  // Remove The Pic -------------------------------------------
    
                  header("location: $locate?id=$id&date=$date&show=Deleted :) "); 
                  exit();

         }
                 }else
                 {
                    header("location: $locate?id=$id&date=$date&show=You Cannot Delete This Please Contact Your Developer of this Software  :) "); 
                  exit();
                 }

    //
    
}
//$sql = mysqli_query($con, "SELECT * FROM was_roznama a where a.date_time like '2017-08-19%' and a.account_id = '$targetId'  and a.shop_id='$UShop'");
$HiddenData="null";
    if(isset($_GET['hidden']))
    {
    $HiddenData = $_GET['hidden'];
        if($HiddenData=='no')
        {
            $HiddenData="show";
        }else
        {
            $HiddenData='hide';
        }
    }
$Name = "Nothing Found";
$show_credit_list = "";
$show_debit_list = "";
$DebitTotalAmount =0;
$CreditTotalAmount=0;
if(isset($_GET['id']) && isset($_GET['date']))
{
    $targetId = $_GET['id'];
    if(isset($_GET['date'])){
    $targetDate = $_GET['date'];
     

             $ExplodeDate = explode(" ",$targetDate);

            $date = $ExplodeDate[0];
            
         }




$sqlDr = mysqli_query($con, "SELECT * FROM was_account_details a where (a.data_type='ledger' or a.data_type='cash' or a.data_type='cancell') and a.shop_id='$UShop' and a.type='dr' and a.date_time like '$date%' ORDER BY a.date_time ASC");
$sqlCr = mysqli_query($con, "SELECT * FROM was_account_details a where (a.data_type='ledger' or a.data_type='cancell') and a.shop_id='$UShop' and a.type='cr' and a.date_time like '$date%' ORDER BY a.date_time ASC");


}else if(isset($_GET['filterdate']))
{
    $FilterDate = $_GET['filterdate'];
    $date = mysqli_real_escape_string($con, $_POST['date']);
    $timestamp = strtotime($date);
    $date = date('Y-m-d', $timestamp);
 
    $targetDate = date('Y-m-d', $timestamp);

    $targetId = $_GET['filterid'];

   

   $sqlDr = mysqli_query($con, "SELECT * FROM was_account_details a where (a.data_type='ledger' or a.data_type='cash'  or a.data_type='cancell') and a.shop_id='$UShop' and a.type='dr' and a.date_time like '$date%' ORDER BY a.date_time ASC");
$sqlCr = mysqli_query($con, "SELECT * FROM was_account_details a where (a.data_type='ledger' or a.data_type='cancell') and a.shop_id='$UShop' and a.type='cr' and a.date_time like '$date%' ORDER BY a.date_time ASC");
}else{
    header("location: index.php?show=Account is not selected please select account");
    exit();
}
$DueTotalAmountDebit =0;
$DueTotalAmountCredit =0;
$CashDueTotalAmountCredit =0;
$CashDueTotalAmountDebit =0;
$HiddenCashDueTotalAmountCredit =0;
$HiddenDueTotalAmountDebit =0;
$ForReturnTotalAmountCredit =0;
$ForReturnTotalAmountDebit =0;
$CancellAmountCredit =0;
$CancellAmountDebit =0;
$LedgerTotalAmountDebit =0;
$TotalSalesAc =0;
$productCount = mysqli_num_rows($sqlCr); // count the output amount
if ($productCount > 0) {
    while($row = mysqli_fetch_array($sqlCr)){ 
              $id = $row["id"];
             $Name = $row["name"];
             $AccountID = $row["account_id"];
             $Details = $row["details"];
             $PageNo = $row["pageno"];
             $amount = $row["amount"];
             $type = $row["type"];
             $Balance = $row["balance"];
             $Date = $row["date_time"];
             $time = strtotime($Date);
             $Dt = date("d-m-y", $time);

             $StartDate = $row["s_date_time"];
             if($StartDate!=null)
             {
                header("location: roznama_mul.php?id=0&sdate=$StartDate&date=$Date");
                exit();
             }

            
             $DataType = $row["data_type"];


              if($HiddenData=='show')
                {
                    if($DataType!='cancell')
                    {
                      $CreditTotalAmount += $amount;
                    }else
                    {
                      $DebitTotalAmount -= $amount;

                    }
                }else
                {
                    if($DataType!='cancell')
                    {
                      $CreditTotalAmount += $amount;
                    }
                }
                

             if($DataType=="cash")
             {
                if($HiddenData=='show')
             {
             $show_credit_list .= "<tr>
             <th><a href='acc_data.php?id=$AccountID' target='_blank'>$Name</a></th>
                                           <th>$Dt </th>
                                                <th>$Details</th>
                                                <th>$amount <a href='$locate?yesdelete=$id&id=$AccountID&amount=$amount&type=cr&date=$targetDate' title='Delete This Date' ><i class='icon-close''></i></a></th>
                                                
                                            </tr>";
             }else
             {
               $CashDueTotalAmountCredit += $amount; 

             }

             }else if($DataType=="ledger"){

             

             $EDetialArr = explode(" ",$Details);
              if(isset($EDetialArr[0]))
             {
             $D1 = $EDetialArr[0];

             }else
             {
            $D1 = 0;
             }
              if(isset($EDetialArr[1]))
             {
             $D2 = $EDetialArr[1];

             }else
             {
            $D2 = 0;
                
             }

             if($HiddenData=='show')
             {
             $show_credit_list .= "<tr>
             <th><a href='acc_data.php?id=$AccountID' target='_blank'>$Name</a></th>
                                           <th>$Dt </th>
                                                <th>$Details</th>
                                                <th>$amount <a href='$locate?yesdelete=$id&id=$AccountID&amount=$amount&type=cr&date=$targetDate' title='Delete This Date' ><i class='icon-close''></i></a></th>
                                                
                                            </tr>";
             }else
            {
              if($D1=='For' && $D2=='<a')
             {
               $DueTotalAmountCredit += $amount; 

             }else if($D1=='Return' && $D2=='<a')
             {
               $ForReturnTotalAmountCredit += $amount; 

             }else
             { 
                $show_credit_list .= "<tr>
             <th><a href='acc_data.php?id=$AccountID' target='_blank'>$Name</a></th>
                                           <th>$Dt </th>
                                                <th>$Details</th>
                                                <th>$amount <a href='$locate?yesdelete=$id&id=$AccountID&amount=$amount&type=cr&date=$targetDate' title='Delete This Date' ><i class='icon-close''></i></a></th>
                                                
                                            </tr>";
             
             }

            }
        }else if($DataType=="cancell")//ledger wala if
        {

            $EDetialArr = explode(" ",$Details);
              if(isset($EDetialArr[0]))
             {
             $D1 = $EDetialArr[0];

             }else
             {
            $D1 = 0;
             }
              if(isset($EDetialArr[1]))
             {
             $D2 = $EDetialArr[1];

             }else
             {
            $D2 = 0;
                
             }

             if($HiddenData=='show')
             {
             $show_debit_list .= "<tr class='text-warning'>
             <th>$type <a href='acc_data.php?id=$AccountID' target='_blank'>$Name</a></th>
                                           <th>$Dt </th>
                                                <th>$Details</th>
                                                <th>$amount <a href='$locate?yesdelete=$id&id=$AccountID&amount=$amount&type=cr&date=$targetDate' title='Delete This Date' ><i class='icon-close''></i></a></th>
                                                
                                            </tr>";
                                            $CancellAmountCredit += $amount;
             }else
            {
               
               // $CashDueTotalAmountDebit -= $amount; 
               
                
                                            $CancellAmountCredit += $amount;
             
              

            }

        }// cancell wala if 

            
    }
} else {
    $CreditTotalAmount =0;
         
    $show_credit_list = "There is not Data Found ";
}
////////////////cash in hand///////////////////
$result = mysqli_query($con, "SELECT * FROM was_cashinhand where date_time like '$date%'");
if (mysqli_num_rows($result) > 0) {
    // output data of each row
    while($row = mysqli_fetch_assoc($result)) {
        $CashInHand = $row['p_cih'];  
        $FetchCurrentCashInHand = $row['c_cih'];  
        $PreviousDate = $row['p_date_time'];  
    }
}else
{
   $CashInHand=0;
   $FetchCurrentCashInHand = 0;  
   $PreviousDate = date( 'Y-m-d', strtotime( $date . ' -1 day' ) );
   
} 
//////////////////cash in hand//////////////
$sqlCrCash = mysqli_query($con, "SELECT * FROM was_account_details a where (a.data_type='cash') and a.shop_id='$UShop' and a.type='cr' and a.date_time like '$date%' ORDER BY a.date_time ASC");
$productCount = mysqli_num_rows($sqlDr); // count the output amount
if ($productCount > 0) {
    while($row = mysqli_fetch_array($sqlDr)){ 
              $id = $row["id"];
             $Name = $row["name"];
             $AccountID = $row["account_id"];
             $Details = $row["details"];
             $PageNo = $row["pageno"];
             $amount = $row["amount"];
             $type = $row["type"];
             $Balance = $row["balance"];
             $Date = $row["date_time"];
             $time = strtotime($Date);
             $Dt = date("d-m-y", $time);

             $StartDate = $row["s_date_time"];
             if($StartDate!=null)
             {
                header("location: roznama_mul.php?id=0&sdate=$StartDate&date=$Date");
                exit();
             }

             $DataType = $row["data_type"];
             if($HiddenData=='show')
                {
                    if($DataType!='cancell')
                    {
                     $DebitTotalAmount += $amount;
                    }else
                    {
                     $DebitTotalAmount -= $amount;

                    }
                }else
                {
                    if($DataType!='cancell')
                    {
                     $DebitTotalAmount += $amount;
                    }
                }

               
             
              ////// for cash of invoicesss 

             $productCount1 = mysqli_num_rows($sqlCrCash); // count the output amount
             if ($productCount1 > 0) {
             while($row = mysqli_fetch_array($sqlCrCash)){ 
              $id1 = $row["id"];
             $Name1 = $row["name"];
             $AccountID1 = $row["account_id"];
             $Details1 = $row["details"];
             $PageNo1 = $row["pageno"];
             $amount1 = $row["amount"];
             $type1 = $row["type"];
             $Balance1 = $row["balance"];
             $Date = $row["date_time"];
             $time = strtotime($Date);
             $Dt = date("d-m-y", $time);

              
                if($HiddenData=='show')
                {
                    $DebitTotalAmount += $amount1;  // for total debit ky lie 
                    $HiddenCashDueTotalAmountCredit += $amount1;  // for Invoice ki waja sy cash aya 
                 $show_debit_list .= "<tr>
             <th><a href='acc_data.php?id=$AccountID1' target='_blank'>$Name1</a></th>
                                           <th>$Dt <span class='text-danger'>Cash</span></th>
                                                <th>$Details1 </th>
                                                 <th><span class='text-success'>$amount1</span> </th>
                                                
                                            </tr>";
             

                }else{
                     $CashDueTotalAmountCredit += $amount1; 

                } 
            }
           }
  


             //////////////////////////////////

             if($DataType=="cash")
             {
                if($HiddenData=='show')
                {
                 $show_debit_list .= "<tr>
             <th><a href='acc_data.php?id=$AccountID' target='_blank'>$Name</a></th>
                                           <th>$Dt</th>
                                                <th>$Details</th>
                                                 <th><span class='text-danger'>$amount </span></th>
                                                
                                            </tr>";
             

                }else{
                     $CashDueTotalAmountDebit += $amount; 

                }
             }else if($DataType=="ledger"){


             $EDetialArr = explode(" ",$Details);
             if(isset($EDetialArr[0]))
             {
             $D1 = $EDetialArr[0];

             }else
             {
            $D1 = 0;
             }
              if(isset($EDetialArr[1]))
             {
             $D2 = $EDetialArr[1];

             }else
             {
            $D2 = 0;
                
             }


             if($HiddenData=='show')
             {
             	 if($D1=='For' && $D2=='<a')
             	 {
             	 $show_debit_list .= "<tr>
             	 <th><a href='acc_data.php?id=$AccountID' target='_blank'>$Name</a></th>
                                           <th>$Dt</th>
                                                <th>$Details</th>
                                                 <th><span class='text-danger'> $amount</span></th>
                                                
                                            </tr>"; 
                    $HiddenDueTotalAmountDebit += $amount;  // for Invoice ki waja sy jo duee hua 
             	 }else if($D1=='Return' && $D2=='<a')
                 { 

                 }else // else part jahaa normal entries aye gy s
             	 {

                 $show_debit_list .= "<tr>
             <th><a href='acc_data.php?id=$AccountID' target='_blank'>$Name</a></th>
                                           <th>$Dt</th>
                                                <th>$Details</th>
                                                 <th>$amount</th>
                                                
                                            </tr>";
                                            // ye is lie lagaya because show mein amount total nai arahi thi debit mein sy minus kary gy to equal aye gi total sales 
                     $LedgerTotalAmountDebit += $amount;
             	 }
             

            }else
             {
             if($D1=='For' && $D2=='<a')
             {
               $DueTotalAmountDebit += $amount;
                  

             }else if($D1=='Return' && $D2=='<a')
             {
               $ForReturnTotalAmountDebit += $amount; 

             }else
             { 
                 $show_debit_list .= "<tr>
             <th><a href='acc_data.php?id=$AccountID' target='_blank'>$Name</a></th>
                                           <th>$Dt</th>
                                                <th>$Details</th>
                                                 <th>$amount <a href='$locate?yesdelete=$id&id=$AccountID&amount=$amount&type=dr&date=$targetDate' title='Delete This Date' ><i class='icon-close''></i></a></th>
                                                
                                            </tr>";
             
            }
        }


             
      }else if($DataType=="cancell")//ledger wala if
        {

            $EDetialArr = explode(" ",$Details);
              if(isset($EDetialArr[0]))
             {
             $D1 = $EDetialArr[0];

             }else
             {
            $D1 = 0;
             }
              if(isset($EDetialArr[1]))
             {
             $D2 = $EDetialArr[1];

             }else
             {
            $D2 = 0;
                
             }

             if($HiddenData=='show')
             {
             $show_debit_list .= "<tr class='text-warning'>
             <th><a href='acc_data.php?id=$AccountID' target='_blank'>$Name</a></th>
                                           <th>$Dt </th>
                                                <th>$Details</th>
                                                <th>$amount <a href='$locate?yesdelete=$id&id=$AccountID&amount=$amount&type=cr&date=$targetDate' title='Delete This Date' ><i class='icon-close''></i></a></th>
                                                
                                            </tr>";
                                            $CancellAmountDebit += $amount;
             }else
            {
              
               $CancellAmountDebit += $amount; 

              

            }

        }// cancell wala if 
            
    }
} else {
    $DebitTotalAmount =0;
     ////// for cash of invoicesss agr debit mein koi b na ho tb ye aye ga

             $productCount1 = mysqli_num_rows($sqlCrCash); // count the output amount
             if ($productCount1 > 0) {
             while($row = mysqli_fetch_array($sqlCrCash)){ 
              $id1 = $row["id"];
             $Name1 = $row["name"];
             $AccountID1 = $row["account_id"];
             $Details1 = $row["details"];
             $PageNo1 = $row["pageno"];
             $amount1 = $row["amount"];
             $type1 = $row["type"];
             $Balance1 = $row["balance"];
             $Date = $row["date_time"];
             $time = strtotime($Date);
             $Dt = date("d-m-y", $time);

              
                if($HiddenData=='show')
                {
                    $DebitTotalAmount += $amount1;  // for total debit ky lie 
                    $HiddenCashDueTotalAmountCredit += $amount1;  // for Invoice ki waja sy cash aya echo 
                 $show_debit_list .= "<tr>
             <th><a href='acc_data.php?id=$AccountID1' target='_blank'>$Name1</a></th>
                                           <th>$Dt  <span class='text-danger'>Cash</span></th>
                                                <th>$Details1</th>
                                                 <th><span class='text-danger'>$amount1</span> </th>
                                                
                                            </tr>";
             

                }else{
                     $CashDueTotalAmountCredit += $amount1; 

                } 
            }
           }else{
           	
    $show_debit_list = "There is not Data Found ";
           }
  


             //////////////////////////////////
         
         
}
include('header.php');
?>

            
            <div class="page-inner">
                <div class="page-title hidden-print">
                    <h3>Account Details </h3>
                    <div class="text-right">
                       <button type="button" class="btn btn-info" onclick="window.location.href = 'add_roznama.php'">Add Data </button>
                       <button type="button" class="btn btn-success" data-toggle="modal" data-target=".bs-example-modal-sm">Advanced Search</button>
                       <button type="button" class="btn btn-success" onclick="window.location.href='roznama.php?id=0&date=<? echo $targetDate ; ?>&hidden=no'">Show Hide</button>

                                            <div class="modal fade bs-example-modal-sm" tabindex="-1" role="dialog" aria-labelledby="mySmallModalLabel" aria-hidden="true">
                                                <div class="modal-dialog modal-sm">
                                                    <div class="modal-content">
                                                        <div class="modal-header">
                                                            <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                                                            <h4 class="modal-title" id="mySmallModalLabel">Enter Date</h4>
                                                        </div>
                                                        <div class="modal-body">
                                                        <form action="<? echo $locate; ?>?filterid=<? echo $targetId; ?>&filterdate=1" method="post" enctype="multipart/form-data">
                                                            <br/>
                                                           <hr/>
                                                            <input type="text" name="date" class="form-control date-picker" placeholder="day/month/year"> 
                                                        <hr/>
                                                        </div>
                                                        <div class="modal-footer">
                                                            <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                                                            <button type="submit" class="btn btn-success">Search</button>
                                                            </form>
                                                        </div>

                                                    </div>
                                                </div>
                                            </div>
                    </div>
                    
                </div>
                <div id="main-wrapper visible-print-inline">
                    <div class="row">
                    <div class="col-md-12">
                     <h1 class=" well well-sm text-right">Date  : <u> <? echo $date; ?> </u> </h1>
                     <h1 class=" well well-sm"> Name  : <u> Roznamchaa </u> </h1>
                     
                            <div class="panel panel-white">
                                    <h1 class=" well well-sm text-left">Previous Cash In Hand  : <u> <? echo $CashInHand; ?> </u> </h1>
                                <div class="panel-heading">
                                   
                                    
                                </div>
                                <div class="panel-body">
                               <!--     <button type="button" class="btn btn-success m-b-sm" data-toggle="modal" data-target="#myModal">Add New Nag</button> -->
                                    <div class="row">
                                   <div class="panel panel-danger col-md-6">
                                <div class="panel-heading">
                                    <h3 class="panel-title ">DEBIT ( Naam ) </h3>
                                </div>
                                <div class="panel-body">
                                     <table class="table table-bordered form_table">
                                    <colgroup>
                                        <col class="col-md-2">
                                        <col class="col-md-2">
                                        <col class="col-md-3">
                                        <col class="col-md-2">

                                    </colgroup>
                                        <thead>
                                            <tr>
                                                <th>Account</th>
                                                <th>Date</th>
                                                <th>Debit(Jama) Details</th>
                                                <th>Amount</th>
                                                
                                            </tr>
                                        </thead>
                                        <tbody>
                                        <tr>
                                        <?$NewTotalSalesAc=0; 
                                        if($HiddenData!='show'){
                                         if($DueTotalAmountDebit!=0)
                                        { 
                                        	$NewTotalSalesAc += $DueTotalAmountDebit;
                                        	$TotalSalesAc = $NewTotalSalesAc;
                                        	?>
                                        <tr>
                                        <th>Due </th>
                                           <th><? echo $date; ?></th>
                                                <th>Total of Due to All Invoices </th>
                                                 <th><? echo $DueTotalAmountDebit; ?></th>
                                                
                                        </tr>
                                        <? } //end due debit ?>
                                        <? if($ForReturnTotalAmountDebit!=0)
                                        { ?>
                                        <tr>
                                        <th>Return </th>
                                           <th><? echo $date; ?></th>
                                                <th>Total of Return to All Invoices </th>
                                                 <th><? echo $ForReturnTotalAmountDebit; ?></th>
                                                
                                        </tr>
                                        <? }  
                                         if($CashDueTotalAmountDebit!=0)
                                        { 
                                        	$NewTotalSalesAc += $CashDueTotalAmountDebit;
                                        	$TotalSalesAc = $NewTotalSalesAc;
                                        	?>
                                        <tr>
                                        <th>Cash Due </th>
                                           <th><? echo $date; ?></th>
                                                <th>Total Recieved From All Invoices </th>
                                                 <th><? echo $CashDueTotalAmountDebit; ?></th>
                                                
                                        </tr>
                                        <? } $TotalCancellAmount=0;
                                         if($CashDueTotalAmountCredit!=0 )
                                        { 
                                        	$NewTotalSalesAc += $CashDueTotalAmountCredit;
                                        	$TotalSalesAc = $NewTotalSalesAc;
                                        	$DebitTotalAmount += $CashDueTotalAmountCredit;
                                              if($CancellAmountDebit!=0)
                                              {
                                                $TotalSalesAc -= $CancellAmountCredit;
                                                $DebitTotalAmount -= $CancellAmountCredit;

                                                $TotalCancellAmount += $CancellAmountCredit;
                                              }
                                              if($CancellAmountCredit!=0)
                                              {

                                                $TotalCancellAmount += $CancellAmountDebit;
                                                $TotalSalesAc -= $CancellAmountDebit;
                                                $DebitTotalAmount -= $CancellAmountDebit;
                                              }
                                           ?>
                                        <tr>
                                        <th>Cash Due </th>
                                           <th><? echo $date; ?></th>
                                                <th>Total Cash Recieved From All Invoices </th>
                                                 <th><? 
                                                  echo $CashDueTotalAmountCredit."<hr/>";
                                                  echo $CashDueTotalAmountCredit+$DueTotalAmountDebit;
if($TotalCancellAmount!=0){ echo "<br/> <span class='text-warning'> Cancell Invoieces $TotalCancellAmount</span> <br/>";}

                                                  echo "<hr/> <span class='text-success'>$TotalSalesAc </span>"; 
                                                 ?></th>
                                                
                                        </tr>
                                        <? }
                                        }// hidden wala part ka iff 
                                        else
                                        {
                                        	if($HiddenCashDueTotalAmountCredit!=0 || $HiddenDueTotalAmountDebit!=0)
                                        	{ 
                                                if($HiddenData=='show')
                                                {
                                                $TotalSalesAc = $DebitTotalAmount-$LedgerTotalAmountDebit ;
                                                // echo "$LedgerTotalAmountDebit $HiddenDueTotalAmountDebit ... $HiddenDueTotalAmountDebit";

                                                }else
                                                {

                                                $TotalSalesAc = $HiddenCashDueTotalAmountCredit + $HiddenDueTotalAmountDebit ;
                                                }
                                        	}else
                                        	{
                                        		$TotalSalesAc = 0;
                                        	}// hidden cash due total amount credit 

                                        }
                                        //end return debit ?>
                                         <? echo $show_debit_list; ?>
                                        
                                         <tr>
                                         <th> </th>
                                         <th> </th>
                                         <th>Debit(Naam) Total </th>
                                         <th><? echo $DebitTotalAmount; ?></th>
                                         
                                         </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                                    <div class="panel panel-info col-md-6">
                                <div class="panel-heading">
                                    <h3 class="panel-title">CREDIT ( Jama )</h3>
                                </div>
                                <div class="panel-body">
                                     <table class="table table-bordered form_table">
                                    <colgroup>
                                        <col class="col-md-2">
                                        <col class="col-md-2">
                                        <col class="col-md-3">
                                        <col class="col-md-2">

                                    </colgroup>
                                        <thead>
                                            <tr>
                                                <th>Account</th>
                                                <th>Date</th>
                                                <th>Credit (Naam) Details</th>
                                                <th>Amount</th>
                                                
                                            </tr>
                                        </thead>
                                        <tbody>
                                      
                                         <? if($HiddenData!='show'){
                                            if($DueTotalAmountCredit!=0)
                                        { ?>
                                        <tr>
                                        <th>Due </th>
                                           <th><? echo $date; ?></th>
                                                <th>Total of Due to All Invoices </th>
                                                 <th><? echo $DueTotalAmountCredit; ?></th>
                                                
                                        </tr>
                                        <? } //end due debit ?>
                                        <? if($ForReturnTotalAmountCredit!=0)
                                        { ?>
                                        <tr>
                                        <th>Return </th>
                                           <th><? echo $date; ?></th>
                                                <th>Total of Return to All Invoices </th>
                                                 <th><? echo $ForReturnTotalAmountCredit; ?></th>
                                                
                                        </tr>
                                        <? } //end return debit ?>
                                        <?  
                                         if($CashDueTotalAmountCredit!=0 || $TotalSalesAc!=0)
                                        { 
                                        	$CreditTotalAmount += $TotalSalesAc;
                                        	?>
                                        <tr>
                                        <th>Sales A/C </th>
                                           <th><? echo $date; ?></th>
                                                <th>Sales A/C </th>
                                                 <th><? echo $TotalSalesAc; ?></th>
                                                
                                        </tr>
                                        <? } //end due debit 
                                        }//hidden wala Iff end 
                                        else
                                        {
                                        	if($TotalSalesAc!=0)
                                        	{
                                        		$CreditTotalAmount += $TotalSalesAc;
                                        		?>
                                        	<tr>
                                        	<th>Sales A/C </th>
                                        	<th><? echo $date; ?></th>
                                        	<th>Sales A/C </th>
                                        	<th><? echo $TotalSalesAc; ?></th>
                                        	
                                        	</tr>
                                        <? 
                                        	}
                                        }
                                        ?>
                                       
                                         <? echo $show_credit_list; ?>
                                        
                                         <tr>
                                         <th> </th>
                                         <th> </th>
                                         <th>Credit(Jama) Total </th>
                                         <th><? echo $CreditTotalAmount; ?></th>
                                         
                                         </tr>
                                        </tbody>
                                    </table>
                                </div>
                                <div class="row">

                                <div class="col-md-10 pull-right">
                                       <table class="table table-striped">
                                    <colgroup>
                                        <col class="col-md-6">
                                        <col class="col-md-6">
                                       

                                    </colgroup>
                                        
                                        <tbody>
                                         <tr >
                                             <th > <div class="text-right">
                                                <h4 class="no-m m-t-sm">Credit (Jama ) Total | </h4>
                                                <hr />
                                                <h4 class="no-m m-t-sm">Left Amount ( Cash in Hand ) |</h4>
                                                <hr />
                                                <h4 class="no-m m-t-sm">Debit (Naam) Total | </h4>
                                                </div> </th>
                                             <th>
                                             <div class="text-right">
                                                <h4 class="no-m m-t-sm"><? echo $CreditTotalAmount; ?></h4>
                                                <hr />
                                                <h4 class="no-m m-t-sm"><? $leftAmount = $CashInHand + $CreditTotalAmount-$DebitTotalAmount; echo $leftAmount; ?></h4>
                                                <hr />
                                                <h4 class="no-m m-t-sm"><? echo $DebitTotalAmount; ?> </h4>
                                                </div>
                                             </th>
                                             
                                         </tr>
                                          <tr >
                                             <th > <div class="text-right">
                                                <h4 class="no-m m-t-sm">Trail Balance </h4> </div> 
                                              </th>
                                             <th>
                                             <div class="text-right"> 
                                                <h4 class="no-m m-t-sm"><? $leftTrailBalance =$CreditTotalAmount-$DebitTotalAmount; echo $leftTrailBalance; ?></h4>
                                                
                                                </div>
                                             </th>
                                             
                                         </tr>  
                                               
                                                                         </tbody>
                                    </table>
                                        <?
////////////////cash in hand///////////////////
if($DebitTotalAmount!=0 || $CreditTotalAmount!=0)
{

$EPreviousCashinHand = $CashInHand;
$ECurrentCashinHand = $leftAmount;
$EDebitTotal = $DebitTotalAmount;
$ECreditTotal = $CreditTotalAmount;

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

 if($FetchCurrentCashInHand != $ECurrentCashinHand)
 {
    if ($con->query($sqlAddCashInHand) === TRUE  ) {
                   
                  }else
                  {
                     
                  }
 }else
{
     
}
}// for debit total if 

//////////////////cash in hand//////////////

                                        ?>

                                        </div>
                                </div>
                            </div>
                                      
                                    </div>
                                    <button onclick="window.print();" class="btn btn-default hidden-print"><i class="fa fa-print"></i> Print </button>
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
                                                function delete_nag(del)
                                                {
                                                    var r = confirm("Are you Sure You want To Delete This !");
                                                     if (r == true) {
                                                     window.location.href = "accounts.php?yesdelete="+del;
                                                    } else {
                                                         txt = "You pressed Cancel!";
                                                    }
                                                }
                                                function show_nag(show)
                                                {
                                                    
                                                     window.location.href = "show_account.php?id="+show+"&showt=shop";
                                                }
                                                function edit_shop(show)
                                                {
                                                    
                                                     window.location.href = "add_account.php?updateid="+show;
                                                }
                                                  function add_note(show)
                                                {
                                                    
                                                     window.location.href = "notes.php?id="+show+"&showt=accounts";
                                                }
                                                 function add_data(show)
                                                {
                                                    
                                                     window.location.href = "add_acc_data.php?id="+show+"&showt=accounts";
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