<?php
include('connect_to_mysql.php') ;
include('session.php');

$locate = "slips_print_list.php";

// for checking the page if its authenticate for this page or not 
// checkPage($locate);


if (isset($_GET['show'])) {
    $error = $_GET['show'];
    echo "<script type='text/javascript'>alert('$error!')</script>";

} 
$show_list = "";
 $GoDate=false;
$whereCondition = $hiddenInput  = "";
if (isset($_GET['s_date']) && isset($_GET['e_date']))  
{
    $targetStartDate = $_GET['s_date'];
     $timestamp = strtotime($targetStartDate);
    $targetStartDate = date('Y-m-d', $timestamp);

    $targetEndDate = $_GET['e_date']; 
    $timestamp = strtotime($targetEndDate);
    $targetEndDate = date('Y-m-d', $timestamp);
    $GoDate = true;
    $whereCondition  .= " AND date_created BETWEEN '$targetStartDate' AND '$targetEndDate' ";

}
if(isset($_GET['type']))
{
  $whereCondition .= " AND slip_type = '".$_GET['type']."' ";
  $hiddenInput .= "<input type='hidden' name='type' value='".$_GET['type']."' />";
}
if(isset($_GET['id']) && isset($_GET['type']))
{
     

}else
{
    $sql = "SELECT * FROM was_slips_print WHERE 1 $whereCondition ORDER BY date_created ASC"; 
}
$sql = mysqli_query($con, $sql);
$productCount = mysqli_num_rows($sql); // count the output amount
if ($productCount > 0) {
  $iiii = 0;
    while($row = mysqli_fetch_array($sql)){ 
      $iiii++;
             $getId = $row["id"]; 
             $getBulkCode = $row["bulk_code"]; 
             $getDetails = $row["details"]; 
             $getSlip = $row["slip"]; 
             $getTotalPiece = $row["total_piece"]; 
             $getCompanyName = $row["companyName"]; 
             $getSlipType = $row["slip_type"]; 
             $getTotalSlips = $row["total_slips"]; 
             $getDate = $row["date_created"]; 
             $time = strtotime($getDate);
             $getDate = date("d-m-y g:i A", $time);

             $show_list .= "<tr>
                                                <td>".$iiii."</td>
                                                <td>$getDate</td>
                                                <td>$getBulkCode </td>
                                                <td>$getTotalPiece</td>
                                                <td>$getCompanyName</td>
                                                <td>$getTotalSlips</td>
                                                <td>$getSlip</td>
                                                <td>$getSlipType</td>
                                                <td> 
                                                  <a class='btn btn-info m-b-sm' target='_blank' href='slips_print.php?id=".$getBulkCode."'>  Re-Print </a> 
                                                </td>
                                            </tr>";
    }
} else {
    $show_list = "You have no Shop! Yet Please Add One";
}

include('header.php');
?>

            
            <div class="page-inner">
                <div class="page-title">
                    <h3>All Print Slips Details </h3>
                    <div class="page-breadcrumb">
                       
                    </div>
                </div>
                <div id="main-wrapper">
                    <div class="row">
                    <div class="col-md-12">
                     <form name="entry1_form" action="<? echo $locate;?>" method="get" enctype="multipart/form-data">
                        <div class="row text-center well well-sm">
                          <?=$hiddenInput?>;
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
                            <div class="panel panel-white">
                                <div class="panel-heading">
                                    <h4 class="panel-title">View All Print Slips </h4>
                                </div>
                                <div class="panel-body"> 
                                    <!-- <button type="button" class="btn btn-info m-b-sm" onclick="window.location.href = '<? echo $locate; ?>?type=products&filterday=1&filteryear=month'">Products Print Slips</button> -->
                                   
                                      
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
                                                <th id="clickit">#</th>
                                                <th>Date</th>
                                                <th>BulkCode</th>
                                                <th>Total Piece</th>
                                                <th>Company</th>
                                                <th>Total</th>
                                                <th>For</th>
                                                <th>Type</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tfoot>
                                            <tr>
                                                <th>#</th>
                                                <th>Date</th>
                                                <th>BulkCode</th> 
                                                <th>Total Piece</th>
                                                <th>Company</th>
                                                <th>Total</th>
                                                <th>For</th>
                                                <th>Type</th>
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
                                                 function show_product(show)
                                                {
                                                    
                                                     window.location.href = "Print Slips_show.php?id="+show+"&type=products&filterday=9&filteryear=year";
                                                }
                                                function show_nag(show)
                                                {
                                                    
                                                     window.location.href = "Print Slips_show.php?id="+show+"&type=nags&filterday=9&filteryear=year";
                                                }
                                                 function story_nag(show,ok)
                                                {
                                                     if(ok=='1')
                                                     {
                                                        window.location.href = "nag_story.php?id="+show+"&showt=product";

                                                     }else
                                                     {
                                                        window.location.href = "nag_story.php?id="+show+"&showt=nags";
                                                     }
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