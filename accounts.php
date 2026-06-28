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
$sql = mysqli_query($con, "SELECT * FROM was_accounts a where a.status = 'open' and a.total>0  and (a.type<>'Company-mill' and a.type<>'Company-Emb' and a.type<>'Company-Pack') and a.shop_id='$UShop' ORDER BY a.id DESC LIMIT 200");
    $title = " All Accounts - 200";
}else{
$sql = mysqli_query($con, "SELECT * FROM was_accounts a where a.status = 'open' and a.total>0   and (a.type<>'Company-mill' and a.type<>'Company-Emb' and a.type<>'Company-Pack') and a.shop_id='$UShop'");
    $title = " All Accounts";

}
$totalDebitAmount = $totalCreditAmount = 0;
$productCount = mysqli_num_rows($sql); // count the output amount
if ($productCount > 0) {
    while($row = mysqli_fetch_array($sql)){ 
              $id = $row["id"];
              $Accountid = $id;
             $UName = $row["name"];
             $UTotal = $row["total"];
             $Uuserid = $row["user_id"];
             $Ushopid = $row["shop_id"];
             $Ustatus = $row["status"];
             $Utype = $row["type"];
             $Unotes = $row["notes"];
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
$sql_showlastTransDr = mysqli_query($con,"SELECT * FROM was_account_details WHERE account_id='$Accountid' and (data_type='ledger' or data_type='cash' or data_type='other') and type = 'dr' ORDER BY date_time DESC Limit 1");
$productCount = mysqli_num_rows($sql_showlastTransDr); // count the output amount
if ($productCount > 0) {
    while($row = mysqli_fetch_array($sql_showlastTransDr)){ 
              $Sid = $row["id"];
              $Sdetails = $row["details"];
              $Samount = $row["amount"];
              $Stype = $row["type"];
              $Sdate = $row["date_time"];
              $Sdate =  date('Y-m-d ',strtotime($Sdate));

              $LastTransactionDr = "<div class='btn-group m-b-sm '>
                                            
                                          <button type='button' class='btn btn-danger dropdown-toggle ' data-toggle='dropdown' aria-expanded='false'>
                                              <i class='fa fa-gears hidden-print'></i> $Samount - $Stype <hr/>$Sdate<span class='caret'></span>
                                            </button>
                                            <ul class='dropdown-menu' role='menu'>
                                                <li>$id is ka $Sid -----------</li>
                                                <li>$Sdate</li>
                                            </ul>
                                            </div>";
              $totalDebitAmount += $Samount;
            }
          }else
          {
            $LastTransactionDr = "";
          }

          $sql_showlastTransCr = mysqli_query($con,"SELECT * FROM was_account_details WHERE account_id='$Accountid' and (data_type='ledger' or data_type='cash' or data_type='other') and type = 'cr' ORDER BY date_time DESC Limit 1");
$productCount = mysqli_num_rows($sql_showlastTransCr); // count the output amount
if ($productCount > 0) {
    while($row = mysqli_fetch_array($sql_showlastTransCr)){ 
              $Sid = $row["id"];
              $Sdetails = $row["details"];
              $Samount = $row["amount"];
              $Stype = $row["type"];
              $Sdate = $row["date_time"];
              $Expdate = $row["date_time"];
               $Exptime = strtotime($Expdate);
 $Sdate =  date('Y-m-d ',strtotime($Sdate));

              $LastTransactionCr = "<div class='btn-group m-b-sm '>
                                            
                                          <button type='button' class='btn btn-warning dropdown-toggle ' data-toggle='dropdown' aria-expanded='false'>
                                              <i class='fa fa-gears hidden-print'></i> $Samount - $Stype <hr/>$Sdate<span class='caret'></span>
                                            </button>
                                            <ul class='dropdown-menu' role='menu'>
                                                <li>$id is ka $Sid -----------</li>
                                                <li>$Sdate</li>
                                            </ul>
                                            </div>";
              $totalCreditAmount += $Samount;
              if($Exptime < strtotime('-28 day') ) {
               $style= "style='background-color: rgb(239, 146, 146);'";
             }else if( $Exptime < strtotime('-14 day') ) {
               $style= "style='background-color: rgb(118, 223, 245);'";
             }else if($Exptime < strtotime('-7 day') ) {
               $style= "style='background-color: rgb(245, 233, 118);'";
             }else 
             {
              $style= "";
             }


            }
          }else
          {
            $LastTransactionCr = "";
            $style= "style='background-color: rgba(183, 118, 245, 0.7);'";
          }

          if($Ustatus=="inactive")
             {
               $style= "style='background-color: rgb(185, 34, 34);'";

             }

 

             
            
             $show_list .= "<tr $style>
                                                <td>$Dt</td>
                                                <td><a href='acc_data.php?id=".$id."&showt=shop' target='_blank'  class='btn btn-default'>$UName </a></td>
                                                <td>$Ustatus</td>
                                                <td>$Utype</td>
                                                <td>$UTotal</td>
                                                <td>$LastTransactionDr | $LastTransactionCr
                                                <div class='btn-group m-b-sm hidden-print'>
                                            
                                          <button type='button' class='btn btn-primary dropdown-toggle' data-toggle='dropdown' aria-expanded='false'>
                                              <i class='fa fa-gears'></i>  Action <span class='caret'></span>
                                            </button>
                                            <ul class='dropdown-menu' role='menu'>
                                                <li><a href='javascript:;' onclick='show_nag($id);'><i class='fa fa-search'></i>View</a></li>
                                                $editButton
                                                <li><a href='javascript:;' onclick='add_note($id);'><i class='fa fa-file-archive-o'></i> Add Note</button></a></li>
                                                <li><a href='javascript:;' onclick='delete_nag($id);'><i class='fa fa-thumbs-down'></i> Delete</button></a></li>
                                                <li class='divider'></li>
                                            </ul>
                                            </div> | <button class='btn btn-info m-b-sm hidden-print' onclick='add_data($id)'><i class='fa fa-money'></i> Add Data</button>  </td>
                                            </tr>";
    }
} else {
    $show_list = "You have no Shop! Yet Please Add One";
}

include('header.php');
?>

            
            <div class="page-inner">
                <div class="page-title hidden-print">
                    <h3><? echo $title; ?>  ( Khata )  Details </h3>
                    <div class="page-breadcrumb">
                       
                    </div>
                </div>
                <div id="main-wrapper">
                    <div class="row">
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
                    <div class="col-md-12">
                            <div class="panel panel-white ">
                                <div class="panel-heading hidden-print">
                                    <h4 class="panel-title hidden-print">View All Accounts ( Khata ) </h4>
                                     <div class="text-right ">
                                    <form action="<? echo $locate ?>?advancedFilter=1">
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
                                    <button class="btn btn-info hidden-print" type="submit">Search</button>

                                    </form>
                                    </div>
                                </div>
                                 <div class="col-md-12">
                                           <div class="col-md-6">
                                            <p style="font-size: 18px;" class="text-danger"> <b> Total Debit Amount : </b> <u><? echo $totalDebitAmount; ?>.00 Rs</u> </p>

                                           </div>
                                           <div class="col-md-6">
                                            <p style="font-size: 18px;" class="text-success">  <b> Total Credit Amount : </b><u> <? echo $totalCreditAmount; ?> .00 Rs</u>  </p>

                                           </div>
                    </div>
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
                                                 <th id="clickit">Date</th>
                                                <th>Account Name</th>
                                                <th>Status</th>
                                                <th>Type</th>
                                                <th>Total</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tfoot>
                                            <tr>
                                                <th>Date</th>
                                                <th>Account Name</th>
                                                <th>Status</th>
                                                <th>Type</th>
                                                <th>Total</th>
                                                <th>Action</th>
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
                                                     var link = "accounts.php?yesdelete="+del;
                                                     window.open(link);
                                                    } else {
                                                         txt = "You pressed Cancel!";
                                                    }
                                                }
                                                function show_nag(show)
                                                {
                                                    
                                                     var link = "acc_data.php?id="+show+"&showt=shop";
                                                     window.open(link);
                                                }
                                                function edit_shop(show)
                                                {
                                                    
                                                     var link = "add_account.php?updateid="+show;
                                                     window.open(link);
                                                }
                                                  function add_note(show)
                                                {
                                                    
                                                     var link = "notes.php?id="+show+"&showt=accounts";
                                                     window.open(link);
                                                }
                                                 function add_data(show)
                                                {
                                                    
                                                     var link = "add_acc_data.php?id="+show+"&showt=accounts";
                                                     window.open(link);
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