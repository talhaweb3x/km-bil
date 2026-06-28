<?php
include('connect_to_mysql.php') ;
include('session.php');

$locate = "comp_data.php";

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

    $result = mysqli_query($con, "SELECT * FROM was_account_details where id='$id_to_delete' and shop_id='$UShop'");
if (mysqli_num_rows($result) > 0) {
    // output data of each row
    while($row = mysqli_fetch_assoc($result)) {
        $Account_id = $row['account_id'];
        $accountname = $row['name'];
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
         if (mysqli_num_rows($result1) > 0) {
    // output data of each row
    while($row1= mysqli_fetch_assoc($result1)) {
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

               $sql = mysqli_query($con,"DELETE FROM was_account_details WHERE id='$id_to_delete' LIMIT 1") or die (mysqli_error($con));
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
       
    }
} 

    
    // unlink the image from server
    // Remove The Pic -------------------------------------------
    
    header("location: $locate?name=$accountname"); 
    exit();
}
//$sql = mysqli_query($con, "SELECT * FROM was_account_details a where a.date_time like '2017-08-19%' and a.account_id = '$targetId'  and a.shop_id='$UShop'");

$Name = "Nothing Found";
$show_list = "";
$link = $locate."?";
if(isset($_GET['name']))
{
    $targetId = $_GET['name'];
    $link .= "name=".$targetId."&showt=shop";


// for total amount due
   
    ////////////
$sql = mysqli_query($con, "SELECT b.type AccountType ,a.id ADid,a.name ADName,a.details ADDetails,a.account_id ADaccountid,a.pageno ADpagno,a.amount ADamount,a.type ADtype,a.balance ADBalance,a.date_time ADDatetime,b.name AName FROM was_account_details a , was_accounts b where a.account_id=b.id and a.name = '$targetId' and a.shop_id='$UShop' ORDER BY a.id ASC");

}else if(isset($_GET['id']))
{
    $targetId = $_GET['id'];
    $link .= "id=".$targetId."&showt=shop";


// for total amount due
   
    ////////////
$sql = mysqli_query($con, "SELECT b.type AccountType ,a.id ADid,a.name ADName,a.details ADDetails,a.account_id ADaccountid,a.pageno ADpagno,a.amount ADamount,a.type ADtype,a.balance ADBalance,a.date_time ADDatetime,b.name AName FROM was_account_details a , was_accounts b where a.account_id=b.id and a.account_id = '$targetId' and a.data_type = 'qty' and a.shop_id='$UShop' ORDER BY a.id ASC");

}else if(isset($_GET['filterday']))
{
    $FilterDay = $_GET['filterday'];
    $FilterYear = $_GET['filteryear'];
    $targetId = $_GET['filterid'];
    $link .= "filterid=".$targetId."&filterday=".$FilterDay."&filteryear=".$FilterYear."&showt=shop";
    $sql = mysqli_query($con, "SELECT b.type AccountType ,a.id ADid,a.name ADName,a.details ADDetails,a.account_id ADaccountid,a.pageno ADpagno,a.amount ADamount,a.type ADtype,a.balance ADBalance,a.date_time ADDatetime,b.name AName FROM was_account_details a , was_accounts b where a.date_time > DATE_SUB(NOW(), INTERVAL $FilterDay $FilterYear)  and a.account_id=b.id and a.name = '$targetId' and a.data_type = 'qty' and a.shop_id='$UShop' ORDER BY a.date_time ASC");
}else if(isset($_GET['filterdate']))
{
    $FilterDate = $_GET['filterdate'];
     $day = mysqli_real_escape_string($con, $_POST['day']);
    $month = mysqli_real_escape_string($con, $_POST['month']);
    $year = mysqli_real_escape_string($con, $_POST['year']);

    $FilterDate = $year."-".$month."-".$day ; 

    $targetId = $_GET['filterid'];
    $sql = mysqli_query($con, "SELECT b.type AccountType ,a.id ADid,a.name ADName,a.details ADDetails,a.account_id ADaccountid,a.pageno ADpagno,a.amount ADamount,a.type ADtype,a.balance ADBalance,a.date_time ADDatetime,b.name AName FROM was_account_details a , was_accounts b where a.date_time like '$FilterDate%' and a.account_id=b.id and a.name = '$targetId' and a.data_type = 'qty' and a.shop_id='$UShop' ORDER BY a.date_time ASC");

       
}else{
  echo "theres problem ;";
}
$lastId = $companyId = $totalSend = $totalRecieve = 0;
$productCount = mysqli_num_rows($sql); // count the output amount
if ($productCount > 0) {
    $rowBalance =$totalSend = $totalRecieve = 0 ;
    while($row = mysqli_fetch_array($sql)){ 
              $id = $row["ADid"];
             $Name = $row["AName"];
             $Details = $row["ADDetails"];
             $companyId = $row["ADaccountid"];
             $PageNo = $row["ADpagno"];
             $amount = $row["ADamount"];
             $type = $row["ADtype"];
             $Balance = $row["ADBalance"];
             $Date = $row["ADDatetime"];
             $AccountType = $row["AccountType"];
             $time = strtotime($Date);
             $Dt = date("d-m-y", $time);
             $isIncluded = true;

             if(substr($Details, 0,4)== "Slip" && isset($_GET['dataType']))
             {
              $getDataType = $_GET['dataType'];
              $dom = new DOMDocument;
              @$dom->loadHTML($Details);
              foreach ($dom->getElementsByTagName('a') as $node)
              {
                $tempSlipId = $node->nodeValue;
                break;
              }
              $arr = explode("-", $tempSlipId);
              $getSlipId = $arr[1];
              if($AccountType == "Company-Emb")
              {
                $query = "SELECT id,status FROM nag_qty_details WHERE shop_id='$UShop' and qty_left<>'0' AND slip_id='".$getSlipId."' AND slip_for ='embroidery' ORDER BY id DESC  LIMIT 1";
                $result = mysqli_query($con, $query);
                $obj = mysqli_fetch_assoc($result);
              }else if($AccountType == "Company-Pack")
              {
                $query = "SELECT id,status FROM nag_qty_details WHERE shop_id='$UShop' and qty_left<>'0' AND slip_id='".$getSlipId."' AND slip_for ='packing' ORDER BY id DESC  LIMIT 1";
                $result = mysqli_query($con, $query);
                $obj = mysqli_fetch_assoc($result);
              }
              if($obj['status'] == $getDataType ){
                $isIncluded = true;

              }else
              {
                $isIncluded = false;
              }
             }

             if($isIncluded)
             {
                $lastId = $id;
               if($type=='dr')
               {
                  $samount = "<th></th>         <th>$amount</th>";
                  $rowBalance += (int)$amount;
                  $totalRecieve += (int)$amount;
               }else if($type=='cr')
               {
                  $samount = "<th>$amount</th>         <th></th>";
                  $rowBalance -= (int)$amount;
                  $totalSend += (int)$amount;
               }

               $show_list .= "<tr>
                                                  <th>$Dt </th>
                                                  <th>$Details</th>
                                                  <th>$PageNo</th>
                                                  $samount
                                                  <th>$rowBalance </th>
                                                  
                                              </tr>";
             }
    }
} else {
    $show_list = "There is not Data Found ";
}

include('header.php');
?>

            
            <div class="page-inner">
                <div class="page-title hidden-print">
                    <h3>Company Details </h3>
                    <div class="text-right">
                       <button type="button" class="btn btn-success" data-toggle="modal" data-target=".bs-example-modal-sm">Advanced Search</button>
                       <a href="<?=$link?>&dataType=active" class="btn btn-danger" >Not Recieved Slips </a>

                                            <div class="modal fade bs-example-modal-sm" tabindex="-1" role="dialog" aria-labelledby="mySmallModalLabel" aria-hidden="true">
                                                <div class="modal-dialog modal-sm">
                                                    <div class="modal-content">
                                                        <div class="modal-header">
                                                            <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                                                            <h4 class="modal-title" id="mySmallModalLabel">Enter Date</h4>
                                                        </div>
                                                        <div class="modal-body">
                                                        <form action="<? echo $locate; ?>?name=<? echo $Name; ?>&filterdate=1" method="post" enctype="multipart/form-data">
                                                            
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
                                    <form action="<? echo $locate ?>?name=<? echo $Name;?>&advancedFilter=1">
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
                                    <input type="text" name="filterid" value="<? echo $targetId; ?>" class="hidden">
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
                <div id="main-wrapper visible-print-inline">
                    <div class="row">
                    <div class="col-md-12">
                     <h1 class="col-md-6">Account Name  : <u> <? echo $Name; ?> </u></h1>
                            <div class="panel panel-white">
                                <div class="panel-heading">
                                   
                                    
                                </div>
                                <div class="panel-body">
                               <!--     <button type="button" class="btn btn-success m-b-sm" data-toggle="modal" data-target="#myModal">Add New Nag</button> -->
                                    
                                       <table class="table table-bordered form_table">
                                    <colgroup>
                                        <col class="col-md-2">
                                        <col class="col-md-3">
                                        <col class="col-md-1">
                                        <col class="col-md-2">
                                        <col class="col-md-2">
                                        <col class="col-md-2">

                                    </colgroup>
                                        <thead>
                                            <tr>
                                                <th>Date</th>
                                                <th>Details</th>
                                                <th>Page#</th>
                                                <th>Send</th>
                                                <th>Recieve</th>
                                                <th>Left Total</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                         <? echo $show_list; 
                                         ?>
                                         <tr>
                                         <th></th>
                                         <th></th>
                                         <th></th>
                                         <th></th>
                                         <th>Pieces Left</th>
                                         <? $totalDue = $totalRecieve - $totalSend; ?>
                                         <th><? echo $totalDue; ?></th>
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