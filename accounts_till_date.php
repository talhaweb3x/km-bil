<?php
include('connect_to_mysql.php') ;
include('session.php');

$locate = "accounts.php";

// for checking the page if its authenticate for this page or not 
checkPage($locate);
$LastTransactionCr = $LastTransactionDr = "";

if (isset($_GET['show'])) {
$error = $_GET['show'];
    echo "<script type='text/javascript'>alert('$error!')</script>";

}


// Delete Item Question to Admin, and Delete Product if they choose
if (isset($_GET['yesdelete'])) {
    // remove item from system and delete its picture
    // delete from database
    $id_to_delete = $_GET['yesdelete'];
    $sql = mysqli_query($con,"UPDATE was_accounts set status='inactive' WHERE id='$id_to_delete' LIMIT 1") or die (mysqli_error($con));
    // unlink the image from server
    // Remove The Pic -------------------------------------------
    
    header("location: $locate"); 
    exit();
}

$show_list = "";
    $title = " Debit Accounts";
if(isset($_GET['id']))
{
    $id = $_GET['id'];
    $sql = mysqli_query($con, "SELECT * FROM was_accounts a where  a.id='$id' and a.shop_id='$UShop'");
}else if(isset($_GET['filterday']))
{
    $FilterDay = $_GET['filterday'];
    $FilterYear = $_GET['filteryear'];
    $sql = mysqli_query($con, "SELECT * FROM was_accounts a where a.date_time > DATE_SUB(NOW(), INTERVAL $FilterDay $FilterYear) and (a.type<>'Company-mill' and a.type<>'Company-Emb' and a.type<>'Company-Pack') and a.shop_id='$UShop'");
}else if(isset($_GET['filter']))
{
    $custom = $_GET['filter'];
    if($custom=="1")
    {

    $sql = mysqli_query($con, "SELECT * FROM was_accounts a where a.status = 'close' or a.total ='0' and (a.type<>'Company-mill' and a.type<>'Company-Emb' and a.type<>'Company-Pack') and a.shop_id='$UShop'");
    $title = " Closed Accounts";
    }else if($custom=="2")
    {
    $title = " Credit Accounts";

    $sql = mysqli_query($con, "SELECT * FROM was_accounts a where a.total < 0 and (a.type<>'Company-mill' and a.type<>'Company-Emb' and a.type<>'Company-Pack') and a.shop_id='$UShop'");
    }else if($custom=="0")
    {
    $title = " Debit Accounts";

    $sql = mysqli_query($con, "SELECT * FROM was_accounts a where a.total > 0 and (a.type<>'Company-mill' and a.type<>'Company-Emb' and a.type<>'Company-Pack') and a.shop_id='$UShop'");
    }else if($custom=="3")
    {
    $title = " Deleted Accounts";

    $sql = mysqli_query($con, "SELECT * FROM was_accounts a where a.status = 'inactive' and (a.type<>'Company-mill' and a.type<>'Company-Emb' and a.type<>'Company-Pack') and a.shop_id='$UShop'");
    }
}else if(isset($_GET['start']))
{
$sql = mysqli_query($con, "SELECT * FROM was_accounts a where a.status = 'open'  and (a.type<>'Company-mill' and a.type<>'Company-Emb' and a.type<>'Company-Pack') and a.shop_id='$UShop' ORDER BY a.id DESC LIMIT 200");
    $title = " All Accounts - 200";
}else{
$sql = mysqli_query($con, "SELECT * FROM was_accounts a where a.status = 'open'  and (a.type<>'Company-mill' and a.type<>'Company-Emb' and a.type<>'Company-Pack') and a.shop_id='$UShop'");
    $title = " All Accounts";

    if ( isset($_POST['e_date']))  
    {
        // $targetStartDate = $_POST['s_date'];
        //  $timestamp = strtotime($targetStartDate);
        // $targetStartDate = date('Y-m-d', $timestamp);

        $targetEndDate = $_POST['e_date']; 
        $timestamp = strtotime($targetEndDate);
        $targetEndDate = date('Y-m-d', $timestamp);
        $GoDate = true;

        $sql = mysqli_query($con, "SELECT * FROM was_account_details a where (a.data_type = 'ledger' or a.data_type = 'cashledger' or a.data_type = 'cash' or a.data_type = 'other' or a.data_type = 'delete') and a.name<>'cash' and a.date_time Like '$targetEndDate%' and a.shop_id='$UShop' Order by a.id DESC");

    }else
    {

        echo "Please SElect Date for this Type of View ";exit();

    }

}
$totalDebitAmount = $totalCreditAmount = 0;
$productCount = mysqli_num_rows($sql); // count the output amount
if ($productCount > 0) {
    while($row = mysqli_fetch_array($sql)){ 
              $id = $row["id"];
              $AccountId = $row["account_id"];
             $Name = $row["name"];
             $Details = $row["details"];
             $PageNo = $row["pageno"];
             $amount = $row["amount"];
             $type = $row["type"];
             $Balance = $row["balance"];
             $DataType = $row["data_type"];
             $Date = $row["date_time"];
             $time = strtotime($Date);
             $Dt = date("d-m-y g:i A", $time);

             if($UType==0)
             {
                $editButton = "<li><a href='javascript:;' onclick='edit_shop($id);'><i class='icon-note'></i> Edit</button></a></li>";
             }else
             {
                $editButton = "";

             }
 
            
             $show_list .= " 
                           <tr  >
                                              <td class='hidden-print'>$id</td>
                                              <td>$Dt</td>
                                                <td><a href='acc_data.php?id=".$AccountId."&showt=shop#$id' target='_blank'  class='btn btn-default'>$Name </a></td>
                                                <td>$Details</td>
                                                <td>$amount - $type</td>
                                                <td>$Balance</td>
                                                <td><a href='acc_data.php?id=$AccountId#$id' target='_blank' class='btn btn-primary hidden-print'>  View </a> </td>
                                            </tr>";
    }
} else {
    $show_list = "You have no Data! Yet Please Add One";
}

include('header.php');
?>

            
            <div class="page-inner">
                <div class="page-title hidden-print">
                    <h3>Account  Details Of <? echo $targetEndDate ; ?> </h3>
                    <div class="page-breadcrumb">
                       
                    </div>
                </div>
                <div id="main-wrapper">
                    <div class="row">
                    <div class="col-md-12">
                            <div class="panel panel-white ">
                            <form name="entry1_form" action="accounts_till_date.php" method="post" enctype="multipart/form-data"  class="hidden-print">
                                      <div class="row text-center well well-sm">
                                        

                                        <div class="form-group col-md-8">
                                            <label class="control-label"><strong>  Date <span class="text-danger">*</span></strong></label>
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
                               
                                <div class="panel-body ">
                               <!--     <button type="button" class="btn btn-success m-b-sm" data-toggle="modal" data-target="#myModal">Add New Nag</button> -->
                                    <!-- Modal -->
                                    <button type="button" class="btn btn-primary m-b-sm hidden-print" onclick="window.location.href = '<? echo $locate; ?>'">See All Accounts</button>
                                    <button type="button" class="btn btn-info m-b-sm hidden-print" onclick="window.location.href = '<? echo $locate; ?>?filter=0'">Debit Account</button>
                                    <button type="button" class="btn btn-warning m-b-sm hidden-print" onclick="window.location.href = '<? echo $locate; ?>?filter=1'">Closed Accounts</button>
                                    <button type="button" class="btn btn-danger m-b-sm hidden-print" onclick="window.location.href = '<? echo $locate; ?>?filter=2'">Credit Accounts</button>
                                    <button type="button" class="btn btn-danger m-b-sm hidden-print" onclick="window.location.href = '<? echo $locate; ?>?filter=3'">Delete Account</button>
                                      
                                    <div class="table-responsive">
<script type="text/javascript">
 

  $(window).load(function(){
   function show_popup(){
      $("#clickit").click();
   };
   window.setTimeout( show_popup, 500 ); // 5 seconds
})
</script>
                                      

                                         <table id="example" class="display table table-condensed" style="width: 100%; cellspacing: 0;">
                                        <thead>
                                            <tr>
                                                 <th id="clickit" class="hidden-print">Id</th>
                                                <th>Date</th>
                                                <th>Account Name</th>
                                                <th>Details</th>
                                                <th>Amount</th>
                                                <th>Balance</th>
                                                <th class="hidden-print">Action</th>
                                            </tr>
                                        </thead>
                                        <tfoot>
                                            <tr>
                                                 <th class="hidden-print">Id</th>
                                                 <th>Date</th>
                                                <th>Account Name</th>
                                                <th>Details</th>
                                                <th>Amount</th>
                                                <th>Balance</th>
                                                <th class="hidden-print">Action</th>
                                            </tr>
                                        </tfoot>
                                        <tbody>
                                            <?php echo $show_list; ?>
                                           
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
                                                    
                                                     window.location.href = "acc_data.php?id="+show+"&showt=shop";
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

<!-- <script type="text/javascript">
  jQuery(function(){
   jQuery('#filldetails').click();
});

  function chng()
  {
elms=document.getElementById("mm");
at =elms.getAttribute("aria-sort");

if(at="ascending"){
      elms.setAttribute("aria-sort")="descending"; alert(at); 
}

             if ( document.getElementById("mm").classList.contains('sorting_asc') )
             {
                document.getElementById("mm").classList.remove('sorting_asc');
                document.getElementById("mm").classList.add('sorting_desc');

             }


  }
</script> -->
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