<?php
include('connect_to_mysql.php') ;
include('session.php');

$locate = "add_shop.php";

// for checking the page if its authenticate for this page or not 
checkPage($locate);


if (isset($_GET['error'])) {
$error = $_GET['error'];
    echo "<script type='text/javascript'>alert(' $error !')</script>";

}
 

 //for retrieving the data of update
$showUpdate = false;
if (isset($_GET['updateid'])) {
    $showUpdate=true;
    $targetID = $_GET['updateid'];
    $sql = mysqli_query($con,"SELECT * FROM was_shops WHERE id='$targetID' LIMIT 1");
    $productCount = mysqli_num_rows($sql); // count the output amount
    if ($productCount > 0) {
        while($row = mysqli_fetch_array($sql)){ 
             
             $id = $row["id"];
             $name = $row["name"];
             $shopSerial = $row["serial"];
             $details = $row["details"];
        }
    } else {
        echo "Sorry dude that crap dont exist.";
        exit();
    }
}

// for checking the update form
if(isset($_GET['updateok']))
{
    if($_POST['name']=="" || $_POST['details']=="" )
    {
    header("location: $locate?error=Please Fill All Required Fields "); 

    }
    $name = mysqli_real_escape_string($con, $_POST['name']);
    $thisID = mysqli_real_escape_string($con, $_POST['thisID']);
    $shopserial = mysqli_real_escape_string($con, $_POST['shopserial']);
    $details = mysqli_real_escape_string($con, $_POST['details']);

    $date = date('Y-m-d H:i:s');
     $sql = "UPDATE was_shops set name='$name',details='$details',serial='$shopserial',date_time='$date' where id='$thisID';";
if ($con->query($sql) === TRUE) {
    header("location: shops.php?show=Updated Successfully ! "); 

} else {
    echo "Error: " . $sql . "<br>" . $con->error;
}
}else if (isset($_POST['name'])) {
    
    if($_POST['name']=="" || $_POST['details']=="")
    {
    header("location: $locate?error=Please Fill All Required Fields "); 

    }
    $name = mysqli_real_escape_string($con, $_POST['name']);
    $shopserial = mysqli_real_escape_string($con, $_POST['shopserial']);
    $details = mysqli_real_escape_string($con, $_POST['details']);
    $date = date('Y-m-d H:i:s');
   


// image code ends here
      $sql = "INSERT INTO was_shops (name,details,serial, date_time) VALUES('$name','$details','$shopserial','$date')";
if ($con->query($sql) === TRUE) {
    //for notification 
    $submitId = mysqli_insert_id($con);
    $notificationSubject = "New Shop Name ".$name." Added";
    $sql2 = "INSERT INTO was_notification (subject, activity_type, source_id, parent, date_time, status,shop_id) VALUES('$notificationSubject','shops','$submitId','$uid','$date','unread','$UShop')";
    
         if ($con->query($sql2) === TRUE) {
             header("location: shops.php?show=Added Successfully ! "); 
         }else {
             echo "Error: " . $sql2 . "<br>" . $con->error;
         }

} else {
    echo $con->error;
    echo "<script type='text/javascript'>alert('Theres Problem !! Maybe your are trying to add Duplicate shop that already exists. Try with another name ')</script>";

}

}
include('header.php');
?>
            
            <div class="page-inner">
                <div class="page-title">
                    <h3>Add New Shop in System</h3>
                    <div class="page-breadcrumb">
                       
                    </div>
                </div>
                <div id="main-wrapper">
                    <div class="row">
                    <div class="col-md-12">
                            <div class="panel panel-white">
                                <div class="panel-heading clearfix">
                                    <h4 class="panel-title">Shop Data </h4>
                                </div>

                                <div id="form1" class="panel-body visible">
                                <div class="well well-sm">
                                       
                                        <p>Please Fill All The fields </p>
                                    </div>
                                     <? if($showUpdate)
                                    {?>
                                    <form name="entry1_form" action="<? echo $locate."?updateok=yes"; ?>" method="post" enctype="multipart/form-data">
                                    <div class="form-group col-md-6">
                                            <label class="control-label"><strong>Shop Name<span class="text-danger">*</span></strong></label>
                                           <input type="text" class="form-control m-b-sm" id="name" name="name" value="<? echo $name; ?>">
                                    </div>
                                    <div class="form-group col-md-6">
                                            <label class="control-label"><strong>Shop Serial<span class="text-danger">*</span></strong></label>
                                           <input type="text" class="form-control m-b-sm" id="shopserial" name="shopserial" value="<? echo $shopSerial; ?>">
                                    </div>
                                     <div class="form-group col-md-12">
                                            <label for="exampleInputEmail1" class="control-label"><strong>Shop Details<span class="text-danger">*</span></strong></label>
                                            <textarea name="details" class="form-control" id="details" ><? echo $details; ?></textarea>
                                        </div>
                                  </div>
                                  <input class="hidden" type="text" name="thisID" value="<? echo $_GET['updateid']; ?>">

                                             <div class="form-group">
                                    <input type="submit" value="Update This +" name="submit"  class="btn btn-success btn-addon m-b-sm">
                                            
                                             </div>
                                             </form>


                                       <?//else part
                                        }else{ ?>

                                    <form name="entry1_form" action="<? echo $locate; ?>" method="post" enctype="multipart/form-data">
                                    <div class="form-group col-md-6">
                                            <label class="control-label"><strong>Shop Name<span class="text-danger">*</span></strong></label>
                                           <input type="text" class="form-control m-b-sm" id="name" name="name" placeholder="Shop Name">
                                    </div>
                                    <div class="form-group col-md-6">
                                            <label class="control-label"><strong>Shop Serial<span class="text-danger">*</span></strong></label>
                                           <input type="text" class="form-control m-b-sm" id="shopserial" name="shopserial" placeholder="Km, K. or RP">
                                    </div>
                                     <div class="form-group col-md-12">
                                            <label for="exampleInputEmail1" class="control-label"><strong>Shop Details<span class="text-danger">*</span></strong></label>
                                            <textarea name="details" class="form-control" id="details" placeholder="Enter Shop Details  "></textarea>
                                        </div>
                                  </div>
          

                                             <div class="form-group">
                                    <input type="submit" value="Add This +" name="submit"  class="btn btn-success btn-addon m-b-sm">
                                            
                                             </div>
                                             </form>
                                             <? } ?>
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