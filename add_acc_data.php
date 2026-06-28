<?php
include('connect_to_mysql.php') ;
include('session.php');

$locate = "add_acc_data.php";

// for checking the page if its authenticate for this page or not 
checkPage($locate);


if (isset($_GET['error'])) {
$error = $_GET['error'];
    echo "<script type='text/javascript'>alert(' $error !')</script>";

}
 

 //for retrieving the data of update
$showUpdate = false;
if (isset($_GET['id'])) {
    $showUpdate=true;
    $targetID = $_GET['id'];
    $sql = mysqli_query($con,"SELECT * FROM was_accounts WHERE id='$targetID' LIMIT 1");
    $productCount = mysqli_num_rows($sql); // count the output amount
    if ($productCount > 0) {
        while($row = mysqli_fetch_array($sql)){ 
             
             $id = $row["id"];
             $UName = $row["name"];
             $Ubalance = $row["total"];
             $UAccountLimit = $row["total_limit"];
             $Ustatus = $row["status"];
        }
    } else {
        echo "Sorry dude that crap dont exist.";
        exit();
    }


 if (isset($_POST['name'])) {
    
    if($_POST['name']=="" || $_POST['details']=="" || $_POST['amount']=="")
    {
    header("location: $locate?id=$targetID&error=Please Fill All Required Fields "); 
    exit();

    }
    $Ename = mysqli_real_escape_string($con, $_POST['name']);
    $Edate = mysqli_real_escape_string($con, $_POST['date']);
    $thisID = mysqli_real_escape_string($con, $_POST['thisID']);
    $Edetails = mysqli_real_escape_string($con, $_POST['details']);
    $Epageno = mysqli_real_escape_string($con, $_POST['pageno']);
    if($Epageno == "")
    {
        $Epageno = 0;
    }
    $Eamount = mysqli_real_escape_string($con, $_POST['amount']);
    
    if($Eamount>$UAccountLimit && $UAccountLimit!=0)
    {
        header("location: $locate?id=$targetID&error=Account Limit Was $UAccountLimit And You cannot add Greater Amount From that Limit :) Please Try Again with Short Amount ");
        exit();
    }
    $Etype = mysqli_real_escape_string($con, $_POST['type']);

    if($Etype=='dr')
    {
    $Ubalance = $Ubalance + $Eamount;
    }else if($Etype=='cr')
    {
    $Ubalance = $Ubalance - $Eamount;
    }

    $timestamp = strtotime($Edate);
    $date = date('Y-m-d H:i:s', $timestamp);
   


// image code ends here
     if($UName=="cash")
     {
      $sql = "INSERT INTO was_account_details (account_id,name,details,pageno,amount,type,balance, user_id, shop_id,data_type, date_time) VALUES('$targetID','$UName','$Edetails','$Epageno','$Eamount','$Etype','$Ubalance','$uid','$UShop','cash','$date')";
     }else
     {
         $sql = "INSERT INTO was_account_details (account_id,name,details,pageno,amount,type,balance, user_id, shop_id,data_type, date_time) VALUES('$targetID','$UName','$Edetails','$Epageno','$Eamount','$Etype','$Ubalance','$uid','$UShop','ledger','$date')";
     }

      $sqlUpdate = "UPDATE was_accounts set total='$Ubalance' where id='$targetID'";
if ($con->query($sql) === TRUE && $con->query($sqlUpdate) === TRUE  ) {
    // //for notification 
    // $submitId = mysqli_insert_id($con);
    // $notificationSubject = "New Shop Name ".$name." Added";
    // $sql2 = "INSERT INTO was_notification (subject, activity_type, source_id, parent, date_time, status,shop_id) VALUES('$notificationSubject,'shops','$submitId','$uid','$date','unread','$UShop')";
    
    //      if ($con->query($sql2) === TRUE) {
             header("location: acc_data.php?id=$targetID&show=Added Successfully ! "); 
    exit();
         // }else {
         //     echo "Error: " . $sql2 . "<br>" . $con->error;
         // }

} else {
    echo $con->error;
    echo "<script type='text/javascript'>alert('Theres Problem !! Maybe your are trying to add Duplicate account that already exists. Try with another name ')</script>";

}

}
}
include('header.php');
?>
            
            <div class="page-inner">
                <div class="page-title">
                    <h3>Add New Entry in Account : <? echo $UName; ?></h3>
                    <div class="page-breadcrumb">
                       
                    </div>
                </div>
                <div id="main-wrapper">
                    <div class="row">
                    <div class="col-md-12">
                            <div class="panel panel-white">
                                <div class="panel-heading clearfix">
                                    <h4 class="panel-title">Account ( Khata ) Entry </h4>
                                </div>

                                <div id="form1" class="panel-body visible">
                                <div class="well well-sm">
                                       
                                        <p>Please Fill All The fields </p>
                                    </div>

                                    <form name="entry1_form" action="<? echo $locate; ?>?id=<? echo $targetID; ?>" method="post" enctype="multipart/form-data">
                                    <div class="form-group col-md-6">
                                            <label class="control-label"><strong>Account Name <span class="text-info">(Khata Banaam)</span><span class="text-danger">*</span></strong></label>
                                           <input type="text" class="form-control m-b-sm" id="name" name="name" value="<? echo $UName; ?>" readonly>
                                    </div>

                                    <div class="form-group col-md-6">
                                            <label class="control-label"><strong>Date<span class="text-danger">*</span></strong></label>
                                            <input type="text" id="date" name="date" placeholder="MM/DD/YY" class="form-control date-picker">
                                          
                                    </div>

                                    <div class="form-group col-md-12">
                                            <label class="control-label"><strong>Details<span class="text-info">(Tafseel)</span><span class="text-danger">*</span></strong></label>
                                            <textarea name="details" class="form-control" id="details" placeholder="Enter Details"></textarea>

                                    </div>

                                     <div class="form-group col-md-6">
                                            <label for="exampleInputEmail1" class="control-label"><strong>Amount <span class="text-info">(Raqam)</span> <span class="text-danger">*</span></strong></label>
                                           <div class="input-group m-b-sm">
                                                    <span class="input-group-addon">Rs</span>
                                                    <input type="number" class="form-control" name="amount" placeholder="1200" aria-label="Amount (to the nearest dollar)">
                                                    <span class="input-group-addon">.00</span>
                                                </div>
                                      </div>

                                      <div class="form-group col-md-6">
                                            <label class="control-label"><strong>Type<span class="text-danger">*</span></strong></label>
                                            <select name="type" class="form-control">
                                            <option value="dr">Debit (Jama)</option>
                                            <option value="cr">Credit (Naam)</option>
                                             </select>
                                    </div>

                                    <div class="form-group col-md-12">
                                            <label class="control-label"><strong>Page No<span class="text-danger">*</span></strong></label>
                                           <input type="number" class="form-control" name="pageno" placeholder="Example ( 123)">
                                    </div>
                                  </div>

                                  <input type="text" value="<? echo $targetID; ?>" class="hidden" name="thisID">

                                             <div class="form-group">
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