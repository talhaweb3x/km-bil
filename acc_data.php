<?php
include('connect_to_mysql.php') ;
include('session.php');

$locate = "acc_data.php";

// for checking the page if its authenticate for this page or not 
checkPage($locate);


if (isset($_GET['show'])) {
$error = $_GET['show'];
    echo "<script type='text/javascript'>alert('$error!')</script>";

}

$AccountName = $AccountLimit = $totalDue = "";
$Order = "ORDER BY a.id"; 
if(isset($_GET['order']))
{
 $Order = "ORDER BY a.id"; 
}
// Delete Item Question to Admin, and Delete Product if they choose
if (isset($_GET['yesdelete'])) {
    // remove item from system and delete its picture
    // delete from database
    $id_to_delete = $_GET['yesdelete'];

    $result = mysqli_query($con, "SELECT * FROM was_account_details where id='$id_to_delete' and shop_id='$UShop'");
    if (mysqli_num_rows($result) > 0) {
        // output data of each row
        while($row = mysqli_fetch_assoc($result))
        {
            $Account_id = $row['account_id'];
            $amount = $row['amount'];
            $type = $row['type'];
            $balance= $row['balance'];

            if($type=='dr')
            {
                $leftQty =  $amount;
            }else
            {
                $leftQty = $amount;
            }

             $result1 = mysqli_query($con, "SELECT * FROM was_accounts where id='$Account_id' and shop_id='$UShop'");
             if (mysqli_num_rows($result1) > 0) 
             {
                // output data of each row
                while($row1= mysqli_fetch_assoc($result1)) 
                {
                    $Total = $row1['total'];

                    if($type=='dr')
                    {
                        $Lefttoal = $Total - $leftQty;
                    }else
                    {
                        $Lefttoal = $Total + $leftQty;
                    }

                    $sqlItemQty = "UPDATE was_accounts set total='$Lefttoal' where id='$Account_id'";

                     if($con->query($sqlItemQty) === TRUE)
                     {

                         $sql = mysqli_query($con,"UPDATE was_account_details set data_type='delete' WHERE id='$id_to_delete' LIMIT 1") or die (mysqli_error($con));
                     }else
                     {
                        echo "Erroraaaaaaaaaaaa".$sqlItemQty."<br>" . $con->error;
                        exit();
                    }
                }
            } else
            {
                echo "Error wwwwwwww ".$result1."<br>" . $con->error;
                exit();
            }
           
        }//while
    } // if row count

    
    // unlink the image from server
    // Remove The Pic -------------------------------------------
    
    header("location: $locate?id=$Account_id"); 
    exit();
}
//$sql = mysqli_query($con, "SELECT * FROM was_account_details a where a.date_time like '2017-08-19%' and a.account_id = '$targetId'  and a.shop_id='$UShop'");

$Name = "Nothing Found";
        $AccountMobileNo = 0;
$show_list = "";
if(isset($_GET['id']))
{
    $targetId = $_GET['id'];
    // for total amount due
            $AccountName =$totalDue= 0;
                $AccountLimit = 0;
            $result = mysqli_query($con, "SELECT * FROM was_accounts where id='$targetId' and shop_id='$UShop' ");
        if (mysqli_num_rows($result) > 0) {
            // output data of each row
            while($row = mysqli_fetch_assoc($result)) {
                $totalDue= $row['total'];
                $AccountName = $row['name'];
                $AccountLimit = $row['total_limit'];
                $AccountMobileNo = $row['mobile'];
                if($AccountLimit==0)
                {
                    $AccountLimit = "Unlimited";
                }
            }
        } 

    if (isset($_POST['s_date']) && isset($_POST['e_date']))  
    {
        $targetStartDate = $_POST['s_date'];
         $timestamp = strtotime($targetStartDate);
        $targetStartDate = date('Y-m-d', $timestamp);

        $targetEndDate = $_POST['e_date']; 
        $timestamp = strtotime($targetEndDate);
        $targetEndDate = date('Y-m-d', $timestamp);
        $GoDate = true;

        $sql = mysqli_query($con, "SELECT * FROM was_account_details a where a.account_id = '$targetId' and (a.data_type = 'ledger' or a.data_type = 'cashledger' or a.data_type = 'cash' or a.data_type = 'other' or a.data_type = 'delete') and a.date_time BETWEEN '$targetStartDate' AND '$targetEndDate' and a.shop_id='$UShop' $Order ASC");

    }else
    {

            ////////////
        $sql = mysqli_query($con, "SELECT * FROM was_account_details a where a.account_id = '$targetId' and (a.data_type = 'ledger' or a.data_type = 'cashledger' or a.data_type = 'cash' or a.data_type = 'other' or a.data_type = 'delete') and a.shop_id='$UShop' $Order ASC");

    }




}else if(isset($_GET['filterday']))
{
    $FilterDay = $_GET['filterday'];
    $FilterYear = $_GET['filteryear'];
    $targetId = $_GET['filterid'];
    $sql = mysqli_query($con, "SELECT * FROM was_account_details a where a.date_time > DATE_SUB(NOW(), INTERVAL $FilterDay $FilterYear) and (a.data_type = 'ledger' or a.data_type = 'cash' or a.data_type = 'cashledger' or a.data_type = 'delete') and a.account_id = '$targetId' and a.shop_id='$UShop' $Order ASC");
}else if(isset($_GET['filterdate']))
{
    $FilterDate = $_GET['filterdate'];
     $day = mysqli_real_escape_string($con, $_POST['day']);
    $month = mysqli_real_escape_string($con, $_POST['month']);
    $year = mysqli_real_escape_string($con, $_POST['year']);

    $FilterDate = $year."-".$month."-".$day ; 

    $targetId = $_GET['filterid'];
    $sql = mysqli_query($con, "SELECT * FROM was_account_details a where a.date_time like '$FilterDate%' and a.account_id = '$targetId'  and (a.data_type = 'ledger' or a.data_type = 'cashledger' or a.data_type = 'cash' or a.data_type = 'delete') and a.shop_id='$UShop' $Order ASC");

//         $result = mysqli_query($con, "SELECT sum(amount) as total FROM was_account_details where date_time like '$FilterDate%' and id='$targetId' and (data_type = 'ledger' or data_type = 'cashledger' or data_type = 'cash') and shop_id='$UShop'");
// if (mysqli_num_rows($result) > 0) {
//     // output data of each row
//     while($row = mysqli_fetch_assoc($result)) {
//         $totalDue= $row['total'];
       
//     }
// }
    $result = mysqli_query($con, "SELECT * FROM was_accounts where date_time like '$FilterDate%' and id='$targetId' and shop_id='$UShop' ORDER by date_time ASC");
    if (mysqli_num_rows($result) > 0) 
    {
        // output data of each row
        while($row = mysqli_fetch_assoc($result)) {
            $totalDue= $row['total'];
            $AccountName = $row['name'];
            $AccountLimit = $row['total_limit'];
            $AccountMobileNo = $row['mobile'];
            if($AccountLimit==0)
            {
                $AccountLimit = "Unlimited";
            }
        }
    } 
    }else{
        exit();
    }
    $lastId = $DebitTotalAmount = $CreditTotalAmount = $globalBalance = 0;
    $productCount = mysqli_num_rows($sql); // count the output amount
    if ($productCount > 0) 
    {
                 $rowBalance = 0 ;
        while($row = mysqli_fetch_array($sql)){ 
                  $id = $row["id"];
                 $Name = $row["name"];
                 $Details = $row["details"];
                 $PageNo = $row["pageno"];
                 $amount = $row["amount"];
                 $type = $row["type"];
                 $Balance = $row["balance"];
                 $DataType = $row["data_type"];
                 $Date = $row["date_time"];
                 $DateCreated = $row["date_created"];
                 $time = strtotime($Date);
                 $Dt = date("d-M,Y D", $time);
                 $DtCreated = date("d-M,Y D", strtotime($DateCreated));


                 $lastId = $id;
                 if($type=='cr' && $DataType != "delete")
                 {
                    $samount = "<th></th> <th>$amount</th>";

                    $CreditTotalAmount += $amount;

                 }else if($type=='dr' && $DataType != "delete")
                 {
                    $samount = "<th>$amount</th> <th></th>";
                    $DebitTotalAmount += $amount;
                 }

                 if($DataType == "cashledger")
                 {
                    $styleColor = "style='background-color: #a6e4a6;'";
                    $samount = "<th>$amount</th> <th>$amount</th>";
                    $CreditTotalAmount -= $amount;
                 }else if($DataType == "delete")
                 {

                    $styleColor = "style='background-color: #ff8c8c;text-decoration: line-through;' class='hidden-print'";
                 }
                 else
                 {
                    $styleColor = "";
                    if($type=='cr')
                    {
                        $rowBalance -= (int)$amount;
                    }else if($type=='dr')
                    {
                        $rowBalance += (int)$amount;
                    }
                 }

                 $show_list .= "<tr $styleColor>
                                                    <th>$DtCreated  </th>
                                                    <th>$Dt </th>
                                                    <th>$Details</th>
                                                    <th>$PageNo</th>
                                                    $samount
                                                    <th>$rowBalance  
                                                    <a href='$locate?yesdelete=$id&showt=shop&show=Deleted Successfull' title='Delete This Transaction' ><i class=' hidden-print glyphicon glyphicon-remove-sign'></i></a></th>
                                                    
                                                </tr>";
        }
    } else 
    {
        $show_list = "There is not Data Found ";
    }

include('header.php');
?>
<style type="text/css">
    .accTable {
        font-size: 14px;
    }
</style>
            
            <div class="page-inner">
                <div class="page-title hidden-print">
                    <h3>Account Details </h3>
                    <div class="text-right">
                      <p><a href='<? echo $locate."?id=".$targetId; ?>&order=true' class='btn btn-md btn-warning pull-left' >View By Ledger </a></p>
                       <button type="button" class="btn btn-info" onclick="window.location.href = 'add_acc_data.php?id=<? echo $targetId; ?>'">Add Data </button>
                       <button type="button" class="btn btn-success" data-toggle="modal" data-target=".bs-example-modal-sm">Advanced Search</button>

                                            <div class="modal fade bs-example-modal-sm" tabindex="-1" role="dialog" aria-labelledby="mySmallModalLabel" aria-hidden="true">
                                                <div class="modal-dialog modal-sm">
                                                    <div class="modal-content">
                                                        <div class="modal-header">
                                                            <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                                                            <h4 class="modal-title" id="mySmallModalLabel">Enter Date</h4>
                                                        </div>
                                                        <div class="modal-body">
                                                        <form action="<? echo $locate; ?>?filterid=<? echo $targetId; ?>&filterdate=1" method="post" enctype="multipart/form-data">
                                                            
                                                            <input type="number" name="day" class="form-control" placeholder="Day ( 01, --- , 30) ">-
                                                            <input type="number" name="month" class="form-control" placeholder="Month ( 01 ----- 12"> - 
                                                            <input type="number" name="year" class="form-control" placeholder="Year ( 2017)"> 
                                                        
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
                     <div class="text-right">
                                    <form action="<? echo $locate ?>?filterid=<? echo $targetId;?>&advancedFilter=1">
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
                                    <input type="text" name="id" value="<? echo $targetId; ?>" class="hidden">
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
                     <div class="text-right">
                                    <button class="btn btn-danger" onclick="onShortDetails()">Hide Details</button>

                     </div>
                </div>

                 <form class="hidden-print" name="entry1_form" action="<? echo $locate;?>?id=<? echo $targetId; ?>" method="post" enctype="multipart/form-data">
                                      <div class="row text-center well well-sm">
                                        <div class="form-group col-md-4">
                                            <label class="control-label"><strong>Start Date <span class="text-danger">*</span></strong></label>
                                            <input type="text" id="s_date" name="s_date" placeholder="MM/DD/YY" class="form-control date-picker" >
                                           
                                        </div>

                                        <div class="form-group col-md-4">
                                            <label class="control-label"><strong>End Date <span class="text-danger">*</span></strong></label>
                                            <input type="text" id="e_date" name="e_date" placeholder="MM/DD/YY" class="form-control date-picker" >
                                        </div> 
                                       <div class="form-group col-md-4">
                                            <label class="control-label"><strong>Action <span class="text-danger">*</span></strong></label>

                                    <input type="submit" value="Show +" name="submit"  class="btn btn-success btn-addon m-b-sm col-md-12" id="btnsbm" onclick="btnsubmt()">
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

                <div id="main-wrapper visible-print-inline">
                    <div class="row">
                    <div class="col-md-12">
                     <h1 class="col-md-6">Account Name  : <u> <? echo $AccountName; ?> </u></h1>
                      <h1 class="col-md-6 text-right">Account Limit  : <u> <? echo $AccountLimit; ?> </u> / <? if($UType==0){ ?>  <u> <? echo $AccountMobileNo; ?> </u> <? } ?></h1>
                            <div class="panel panel-white">
                                <div class="panel-heading">
                                   
                                    
                                </div>
                                <div class="panel-body">
                               <!--     <button type="button" class="btn btn-success m-b-sm" data-toggle="modal" data-target="#myModal">Add New Nag</button> -->
                                    
                                       <table class="table table-bordered form_table accTable">
                                    <colgroup>
                                        <col class="col-md-2">
                                        <col class="col-md-2">
                                        <col class="col-md-2">
                                        <col class="col-md-1">
                                        <col class="col-md-2">
                                        <col class="col-md-2">
                                        <col class="col-md-2">

                                    </colgroup>
                                        <thead>
                                            <tr>
                                                <th>Added Date</th>
                                                <th>Reference Date</th>
                                                <th>Details</th>
                                                <th>Page#</th>
                                                <th>Debit Amount</th>
                                                <th>Credit Amount</th>
                                                <th>Balance Left</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                         <? echo $show_list;  ?>
                                         <tr>
                                         <th></th>
                                         <th></th>
                                         <th></th>
                                         <th></th>
                                         <th><? $LedgerTotal = $DebitTotalAmount - $CreditTotalAmount; echo "Debit Total = $DebitTotalAmount  "; ?></th>
                                         <th>Credit Total = <? echo $CreditTotalAmount; ?></th>
                                         <th></th>
                                         </tr>
                                         <tr>
                                         <th></th>
                                         <th></th>
                                         <th></th>
                                         <th></th>
                                         <th> </th>
                                         <th>Balance Due (PKR)  </th>
                                         <th><? echo $LedgerTotal; ?>.00</th>
                                         </tr>
                                        </tbody>
                                    </table>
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
         function onShortDetails()
         {
            $(".InvDetails").each(function(){
                $(this).addClass("hide");
            });
             

         }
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