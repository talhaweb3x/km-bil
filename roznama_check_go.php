<?php
include('connect_to_mysql.php') ;
include('session.php');

$locate = "add_invoice.php";

// for checking the page if its authenticate for this page or not 
checkPage($locate);


if (isset($_GET['error'])) {
$error = $_GET['error'];
    echo "<script type='text/javascript'>alert(' $error !')</script>";

}

if (isset($_GET['ok'])) {

 if (isset($_POST['returnTo']))
 {
$ReturnTo = $_POST['returnTo'];
    if($ReturnTo=="products")
    {
      $Go = "return_inv.php";
      header("location: $Go");

    }else if($ReturnTo=="nags")
    {

      $Go = "return_inv_nag.php";
      header("location: $Go");

    }
 }
}else
{
 
 if (isset($_POST['start_date']) && isset($_POST['end_date']) && isset($_POST['account'])) {
$StartDate = $_POST['start_date'];
$AccountToCheck = $_POST['account'];
$timestamp = strtotime($StartDate);
    $StartDate = date('Y-m-d', $timestamp);
$EndDate = $_POST['end_date'];
$timestamp = strtotime($EndDate);
    $EndDate = date('Y-m-d', $timestamp);

    if($AccountToCheck==0)
    {
        echo "please go back and select account";exit();
    }
    
    
      $Go = "roznama_check.php?id=0&s_date=$StartDate&e_date=$EndDate&account=$AccountToCheck";
      header("location: $Go");
     
}
 }
$customer_list = "<option value='0'>Select Account </option>";
$sql_customer = mysqli_query($con, "SELECT * FROM was_accounts a where a.status = 'open'   and a.shop_id='$UShop' ORDER BY a.date_time DESC");
$productCount = mysqli_num_rows($sql_customer); // count the output amount
if ($productCount > 0) {
    while($row = mysqli_fetch_array($sql_customer)){ 
             $id = $row["id"];
             $name = $row["name"];
             $mobile = $row["mobile"];
             $pandi = $row["pandi"];

             
             $customer_list .= "<option value='$id'>$name   </option>";
    }
} 
include('header.php');
?>
            
            <div class="page-inner">
                <div class="page-title">
                    <h3>Enter Date to Show Trial Balance </h3>
                    <div class="page-breadcrumb">
                       
                    </div>
                </div>
                <div id="main-wrapper">
                    <div class="row">
                    <div class="col-md-12">
                            <div class="panel panel-white">
                                    <br/>
                                    <br/>
                                    <br/>
                                    <br/>
                                    <br/>
                                
                                    <form name="entry1_form" action="roznama_check_go.php" method="post" enctype="multipart/form-data">
                                      <div class="row text-center well well-sm">
                                        <div class="form-group col-md-4">
                                            <label class="control-label"><strong>Start Date <span class="text-danger">*</span></strong></label>
                                            <input type="text" id="start_date" name="start_date" placeholder="MM/DD/YY" class="form-control date-picker" >
                                           
                                        </div>

                                        <div class="form-group col-md-4">
                                            <label class="control-label"><strong>End Date <span class="text-danger">*</span></strong></label>
                                            <input type="text" id="end_date" name="end_date" placeholder="MM/DD/YY" class="form-control date-picker" >
                                        </div>
                                         <div class="form-group col-md-4">
                                            <label class="control-label"><strong>Account <span class="text-danger">*</span></strong></label>
                                             <select name="account" class="form-control" id="account" onchange="check_customer1()">
                                               <? echo $customer_list; ?>
                                           </select>
                                        </div>

                                      </div>
                                       <div class="form-group text-center">
                                    <input type="submit" value="Show +" name="submit"  class="btn btn-success btn-addon m-b-sm " id="btnsbm" onclick="btnsubmt()">
                                    <script type="text/javascript">
                                      function btnsubmt()
                                      {

                                         var btnsbm = document.getElementById("btnsbm");
                                         btnsbm.className = "btn btn-success btn-addon m-b-sm disabled";

                                      }
                                    </script>
                                             </div>
                                    </form>

                                    
                                    <br/>
                                    <br/>
                                    <br/>
                                    <br/>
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