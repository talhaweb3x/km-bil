<?php
include('connect_to_mysql.php') ;
include('session.php');

$locate = "accounts.php";

// for checking the page if its authenticate for this page or not 
checkPage($locate);
$LastTransactionCr = $LastTransactionDr = "";
$locate = "mill_vouchers.php";

if (isset($_GET['show'])) {
$error = $_GET['show'];
    echo "<script type='text/javascript'>alert('$error!')</script>";

}


// Delete Item Question to Admin, and Delete Product if they choose
if (isset($_GET['yesdelete'])) {
    // remove item from system and delete its picture
    // delete from database
    $id_to_delete = $_GET['yesdelete'];
    $sql = mysqli_query($con,"UPDATE was_mill_voucher set status='delete' WHERE id='$id_to_delete' LIMIT 1") or die (mysqli_error($con));
    // unlink the image from server
    // Remove The Pic -------------------------------------------
    
    header("location: $locate?show=Nag in Voucher Deleted!");
    exit();
}else if (isset($_GET['deleteVoucher'])) {
    // remove item from system and delete its picture
    // delete from database
    $id_to_delete = $_GET['deleteVoucher'];
    $sql = mysqli_query($con,"UPDATE was_mill_voucher set status='deactivate' WHERE voucherno='$id_to_delete' LIMIT 1") or die (mysqli_error($con));
    // unlink the image from server
    // Remove The Pic -------------------------------------------
    
    header("location: $locate?show=Voucher Deleted!"); 
    exit();
}
$showVoucher = false;
$show_list = "";
    $title = "  Mill Vouchers";
if(isset($_GET['id']))
{
    $id = $_GET['id'];
    $sql = mysqli_query($con, "SELECT  a.*,Sum(a.total_nag) as TNags FROM was_mill_voucher a where  a.id='$id' and a.shop_id='$UShop'");
}else if(isset($_GET['voucherno']) && isset($_GET['approved']))
{
    $GetVoucherNo = $_GET['voucherno'];
    $GetApproved = $_GET['approved'];

    if($GetApproved=='yes')
    {
        $sqlupdate = mysqli_query($con,"UPDATE was_mill_voucher SET status='Approved' WHERE voucherno='$GetVoucherNo' and status='notApproved'");
    echo "<script type='text/javascript'>alert('$GetVoucherNo Approved! ')</script>";

    }else
    {
    echo "<script type='text/javascript'>alert('Sorry At This Moment We Cannot Approved This Voucher Please Try again ')</script>";

    }
    $sql = mysqli_query($con, "SELECT  a.*,Sum(a.total_nag) as TNags FROM was_mill_voucher a where (a.status<>'deactivate' ) and a.shop_id='$UShop' Group by a.voucherno ORDER BY a.id DESC");
$showVoucher = true;

}else if(isset($_GET['voucherno']))
{
    $GetVoucherNo = $_GET['voucherno'];
    $sql = mysqli_query($con, "SELECT  a.*,Sum(a.total_nag) as TNags FROM was_mill_voucher a where (a.status<>'deactivate' or a.status<>'delete') and a.shop_id='$UShop' and a.voucherno='$GetVoucherNo' ORDER BY a.id DESC");
}else if(isset($_GET['showDeleted']))
{
$sql = mysqli_query($con, "SELECT  a.*,Sum(a.total_nag) as TNags FROM was_mill_voucher a where a.status='deactivate' and a.shop_id='$UShop' GROUP BY a.voucherno ORDER BY a.id DESC LIMIT 200");
$showVoucher = true;
}else if(isset($_GET['start']))
{
$sql = mysqli_query($con, "SELECT  a.*,Sum(a.total_nag) as TNags FROM was_mill_voucher a where (a.status<>'deactivate') and a.shop_id='$UShop' GROUP BY a.voucherno ORDER BY a.id DESC LIMIT 200");
    $title = " All Mill Vouchers - 200";
$showVoucher = true;
}else if(isset($_GET['type']))
{
    $getType = $_GET['type'];
$sql = mysqli_query($con, "SELECT  a.*,Sum(a.total_nag) as TNags FROM was_mill_voucher a where (a.status<>'deactivate') and a.shop_id='$UShop' and a.status='$getType' GROUP BY a.voucherno ORDER BY a.id DESC LIMIT 200");
    $title = " All  Mill Vouchers - 200";
$showVoucher = true;
}else{
$sql = mysqli_query($con, "SELECT a.*,Sum(a.total_nag) as TNags FROM was_mill_voucher a where (a.status<>'deactivate') and a.shop_id='$UShop' GROUP BY a.voucherno");
    $title = " All Mill Vouchers";
$showVoucher = true;
}
$totalDebitAmount = $totalCreditAmount = 0;
$productCount = mysqli_num_rows($sql); // count the output amount
if ($productCount > 0) {
    while($row = mysqli_fetch_array($sql)){ 
             $Getid = $row["id"]; 
             $Getpack_id = $row["pack_id"];
             $Getvoucherno = $row["voucherno"];
             $Getdetails = $row["details"];
             $Gettotal_meter = $row["total_meter"];
             $Gettotal_piece = $row["total_piece"];
             $Gettotal_qty = $row["total_qty"];
             $Gettotal_kurti = $row["total_kurti"];
             $Gettotal_three = $row["total_three"];
             $Getdesign_no = $row["design_no"];
             $Getmeter = $row["meter"];
             $Gettype = $row["type"];
             $Getqty = $row["qty"];
             $Getstatus = $row["status"];
             $Getuser_id = $row["user_id"];
             $Getshop_id = $row["shop_id"];
             $GetMillName = $row["mill_name"];
             $GetItemTotalNags = $row["total_nag"];
             $Getdate_time = $row["date_time"];
             $GetPhoto = $row["photo"];

             $GetTotalNoOfNags = $row["total_no_nags"];
             $GetTotalKurtiMeter = $row["total_kurti_meter"];
             $GetTotalThreePieceMeter = $row["total_three_meter"];

             $time = strtotime($Getdate_time);
             $Getdate_time = date("d-m-y g:i A", $time);

             if($Gettype=="k")
             {
                $Gettype="Kurti";
             }else
             {
                $Gettype="3Piece";
             }

             if($Getstatus=="notApproved")
             {
                $BtnApproved = "| <a  href='mill_vouchers.php?approved=yes&voucherno=$Getvoucherno' target='_blank' class='btn btn-warning'><i class='icon-note'></i> Approved</button></a>   ";
             }else
             {
                $BtnApproved = "";

             }

             if($showVoucher)
             {
              $show_list .= "<tr >
                                                  <td>$Getdate_time</td>
                                                  <td><a href='mill_show.php?voucherno=".$Getvoucherno."&showt=shop' target='_blank'  class='btn btn-default'>$Getvoucherno </a></td>
                                                  <td><a href='uploads/gatepass/$GetPhoto' target='_blank'  class='btn btn-warning'>$GetMillName </a></td>
                                                  <td>$GetTotalNoOfNags</td>
                                                  <td>$Gettotal_piece</td>
                                                  <td>$Gettotal_qty</td>
                                                  <td>$GetTotalKurtiMeter</td>
                                                  <td>$GetTotalThreePieceMeter</td>
                                                  <td>$Gettotal_meter</td>
                                                  <td>
                                                       <div class='btn-group m-b-sm hidden-print'>
                                            
                                                      <button type='button' class='btn btn-primary dropdown-toggle' data-toggle='dropdown' aria-expanded='false'>
                                                          <i class='fa fa-gears'></i>  Action <span class='caret'></span>
                                                        </button>
                                                        <ul class='dropdown-menu' role='menu'>
                                                            <li><a href='mill_show.php?voucherno=".$Getvoucherno."&showt=shop' target='_blank'><i class='fa fa-search'></i>View</a></li>
                                                            <li><a href='mill_vouchers.php?deleteVoucher=".$Getvoucherno."&showt=shop' target='_blank'><i class='fa fa-file-archive-o'></i> Delete</button></a></li>
                                                            <li class='divider'></li>
                                                        </ul>
                                                        </div>

                                                  $BtnApproved 
                                                 </td>
                                                   
                                              </tr>";

             }else
             {
              $show_list .= "<tr >
                                                  <td>$Getid</td>
                                                  <td> $Getvoucherno  </td>
                                                  <td><a href='uploads/gatepass/$GetPhoto' target='_blank'  class='btn btn-warning'>$GetMillName </a></td>
                                                  <td>$Getdesign_no</td>
                                                  <td>$GetItemTotalNags</td>
                                                  <td>$Getmeter</td>
                                                  <td>$Gettype</td>
                                                  <td>$Getqty</td> 
                                                  <td>$Gettotal_piece</td> 
                                                  <td>$Gettotal_qty</td> 
                                                  <td> </td> 
                                                   
                                              </tr>";

             }
 
 

             
            
               
    }
} else {
    $show_list = "You have no Shop! Yet Please Add One";
}

include('header.php');
?>

            
            <div class="page-inner">
                <div class="page-title hidden-print">
                    <h3><? echo $title; ?>    Details </h3>
                    <div class="page-breadcrumb">
                       
                    </div>
                </div>
                <div id="main-wrapper">
                    <div class="row">
                    <div class="col-md-12">
                            <div class="panel panel-white ">
                            
                                <div class="panel-heading hidden-print">
                                    <h4 class="panel-title hidden-print">View All Vouchers  </h4>
                                     <div class="text-right ">
                                    
                                    </div>
                                </div>
                              
                                <div class="panel-body ">
                               <!--     <button type="button" class="btn btn-success m-b-sm" data-toggle="modal" data-target="#myModal">Add New Nag</button> -->
                                    <!-- Modal -->
                                    <button type="button" class="btn btn-primary m-b-sm hidden-print" onclick="window.location.href = '<? echo $locate; ?>'">See All Vouchers</button>
                                    <button type="button" class="btn btn-primary m-b-sm hidden-print" onclick="window.location.href = '<? echo $locate; ?>?type=Approved'"> Approved Vouchers</button>
                                    <button type="button" class="btn btn-primary m-b-sm hidden-print" onclick="window.location.href = '<? echo $locate; ?>?type=notApproved'"> Un-Approved Vouchers</button>
                                    
                                    <button type="button" class="btn btn-danger m-b-sm hidden-print" onclick="window.location.href = '<? echo $locate; ?>?showDeleted=3'">Delete Vouchers</button>
                                      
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
                                                <?
                                                if($showVoucher)
                                                {
                                                  echo "<th id='clickit'>Date</th>
                                                <th>Voucher Name</th>
                                                <th>Mill Name</th>
                                                <th>T Nags</th>
                                                <th>T Piece</th>
                                                <th>T Qty</th>
                                                <th>T Kurti Meter</th>
                                                <th>T 3-Piece Meter</th>
                                                <th>T Meter</th>
                                                <th>Action</th>"; 
                                                }else
                                                {
                                                  echo "<th id='clickit'>Id</th>
                                                  <th>Voucher Name</th>
                                                <th>Mill Name</th>
                                                <th>DesignNo</th>
                                                <th>TotalNags</th>
                                                <th>Meter</th>
                                                <th>Type</th>
                                                <th>Qty</th>
                                                <th>Total Piece</th>
                                                <th>Total Qty</th>
                                                <th>Action</th>"; 
                                                }
                                                ?>
                                            </tr>
                                        </thead>
                                        <tfoot>
                                            <tr>
                                            <?
                                                if($showVoucher)
                                                {
                                                  echo " <th >Date</th>
                                                <th>Voucher Name</th>
                                                <th>Mill Name</th>
                                                <th>T Nags</th>
                                                <th>T Piece</th>
                                                <th>T Qty</th>
                                                <th>T Kurti Meter</th>
                                                <th>T 3-Piece Meter</th>
                                                <th>T Meter</th>
                                                <th>Action</th>"; 
                                                }else
                                                {
                                                  echo "<th>Id</th>
                                                  <th>Voucher Name</th>
                                                <th>Mill Name</th>
                                                <th>DesignNo</th>
                                                <th>TotalNags</th>
                                                <th>Meter</th>
                                                <th>Type</th>
                                                <th>Qty</th>
                                                <th>Total Piece</th>
                                                <th>Total Qty</th>
                                                <th>Action</th>"; 
                                                }
                                                ?>
                                               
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