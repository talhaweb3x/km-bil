<?php
include('connect_to_mysql.php') ;
include('session.php');

$locate = "add_account.php";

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
    $sql = mysqli_query($con,"SELECT * FROM was_accounts WHERE id='$targetID' LIMIT 1");
    $productCount = mysqli_num_rows($sql); // count the output amount
    if ($productCount > 0) {
        while($row = mysqli_fetch_array($sql)){ 
             
             $id = $row["id"];
             $UName = $row["name"];
             $UTotal = $row["total"];
             $Uuserid = $row["user_id"];
             $Ushopid = $row["shop_id"];
             $Ustatus = $row["status"];
             $UTotalLimit = $row["total_limit"];
             $Utype = $row["type"];
             $Unotes = $row["notes"];
             $Umobile_no = $row["mobile"];
        }
    } else {
        echo "Sorry dude that crap dont exist.";
        exit();
    }
}

// for checking the update form
if(isset($_GET['updateok']))
{
    if($_POST['name']=="" || $_POST['status']=="" || $_POST['type']=="" )
    {
    header("location: $locate?error=Please Fill All Required Fields "); 
    exit();

    }
    $name = mysqli_real_escape_string($con, $_POST['name']);
    $thisID = mysqli_real_escape_string($con, $_POST['thisID']);
    $status = mysqli_real_escape_string($con, $_POST['status']);
    $type = mysqli_real_escape_string($con, $_POST['type']);
    $total = mysqli_real_escape_string($con, $_POST['total']);
    $TotalLimit = mysqli_real_escape_string($con, $_POST['total_limit']);
    $notes = mysqli_real_escape_string($con, $_POST['notes']);
    $mobile_no = mysqli_real_escape_string($con, $_POST['mobile_no']);

    $date = date('Y-m-d H:i:s');

     $sql = "UPDATE was_accounts set name='$name',user_id='$uid',shop_id='$UShop',total='$total',total_limit='$TotalLimit',status='$status',type='$type',notes='$notes',date_time='$date',mobile='$mobile_no' where id='$thisID';";
if ($con->query($sql) === TRUE) {
    header("location: accounts.php?show=Updated Successfully ! "); 
    exit();

} else {
    echo "Error: " . $sql . "<br>" . $con->error;
}
}else if (isset($_POST['name'])) {
    
    if($_POST['name']=="" || $_POST['status']=="" || $_POST['type']=="")
    {
    header("location: $locate?error=Please Fill All Required Fields "); 
    exit();

    }
    $name = mysqli_real_escape_string($con, $_POST['name']);
    $status = mysqli_real_escape_string($con, $_POST['status']);
    $type = mysqli_real_escape_string($con, $_POST['type']);
    $total = mysqli_real_escape_string($con, $_POST['total']);
    $TotalLimit = mysqli_real_escape_string($con, $_POST['total_limit']);
    $notes = mysqli_real_escape_string($con, $_POST['notes']);
    $mobile_no = mysqli_real_escape_string($con, $_POST['mobile_no']);
    $date = date('Y-m-d H:i:s');
   


// image code ends here
      $sql = "INSERT INTO was_accounts (name,total,total_limit,user_id,shop_id,status,type,notes, date_time, mobile) VALUES('$name','$total','$TotalLimit','$uid','$UShop','$status','$type','$notes','$date','$mobile_no')";
if ($con->query($sql) === TRUE) {
    // //for notification 
    $submitId = mysqli_insert_id($con);
    echo "$total ---<hr/>";

    if($total!='0')
     {
        $Edetails = " Previous Balance ";
         if($total<'0')
         {
            $total = abs($total);
    echo "$total -<hr/>";
            $sql = "INSERT INTO was_account_details (account_id,name,details,pageno,amount,type,balance, user_id, shop_id,data_type, date_time) VALUES('$submitId','$name','$Edetails','0','$total','cr','$total','$uid','$UShop','other','$date')";
         }else
         {
            $sql = "INSERT INTO was_account_details (account_id,name,details,pageno,amount,type,balance, user_id, shop_id,data_type, date_time) VALUES('$submitId','$name','$Edetails','0','$total','dr','$total','$uid','$UShop','other','$date')";

         }
         if ($con->query($sql) === TRUE) {
            echo " Previous Balance Done";
         }

     }
    // $notificationSubject = "New Shop Name ".$name." Added";
    // $sql2 = "INSERT INTO was_notification (subject, activity_type, source_id, parent, date_time, status,shop_id) VALUES('$notificationSubject,'shops','$submitId','$uid','$date','unread','$UShop')";
    
    //      if ($con->query($sql2) === TRUE) {
             header("location: acc_data.php?id=$submitId&show=Added Successfully ! "); 
    exit();
         // }else {
         //     echo "Error: " . $sql2 . "<br>" . $con->error;
         // }

} else {
    echo $con->error;
    echo "<script type='text/javascript'>alert('Theres Problem !! Maybe your are trying to add Duplicate account that already exists. Try with another name ')</script>";

}

}
include('header.php');
?>
            
            <div class="page-inner">
                <div class="page-title">
                    <h3>Add New Account in <? echo $Shop_Name; ?></h3>
                    <div class="page-breadcrumb">
                       
                    </div>
                </div>
                <div id="main-wrapper">
                    <div class="row">
                    <div class="col-md-12">
                            <div class="panel panel-white">
                                <div class="panel-heading clearfix">
                                    <h4 class="panel-title">Account ( Khata ) Data </h4>
                                </div>

                                <div id="form1" class="panel-body visible">
                                <div class="well well-sm">
                                       
                                        <p>Please Fill All The fields </p>
                                    </div>
                                     <? if($showUpdate)
                                    {?>
                                    <form name="entry1_form" action="<? echo $locate."?updateok=yes"; ?>" method="post" enctype="multipart/form-data">
                                    <div class="form-group col-md-6">
                                            <label class="control-label"><strong>Account Name<span class="text-danger">*</span></strong></label>
                                           <input type="text" class="form-control m-b-sm" id="name" name="name" value="<? echo $UName; ?>">
                                    </div>

                                    <div class="form-group col-md-6" <?$hide = "style='visibility: hidden;display:none;'"; if($UType!=0){ echo $hide; } ?>>
                                            <label class="control-label"><strong>Mobile No#<span class="text-danger">*</span></strong></label>
                                           <input type="number" class="form-control m-b-sm" id="mobile_no" name="mobile_no" value="<? echo $Umobile_no; ?>">
                                    </div>

                                    <div class="form-group col-md-6">
                                            <label class="control-label"><strong>Account Status<span class="text-danger">*</span></strong></label>
                                           <select name="status" class="form-control">
                                               <option value="open">Open</option>
                                               <option value="close">Close</option>
                                           </select>
                                    </div>

                                    <div class="form-group col-md-6">
                                            <label class="control-label"><strong>Account Type<spen class="text-info">(Dasti , Regular ya Normal )</spen><span class="text-danger">*</span></strong></label>
                                           <input type="text" class="form-control m-b-sm" id="type" name="type" value="<? echo $Utype; ?>">
                                    </div>

                                    <div class="form-group col-md-6">
                                            <label class="control-label"><strong>Current Balance<spen class="text-info">(Dasti , Regular ya Normal )</spen><span class="text-danger">*</span></strong></label>
                                           <input type="number" class="form-control m-b-sm" id="total" name="total" value="<? echo $UTotal; ?>">
                                    </div>

                                    <div class="form-group col-md-6">
                                            <label class="control-label"><strong>Account Limit<span class="text-danger">*</span></strong></label>
                                           <input type="number" class="form-control m-b-sm" id="total_limit" name="total_limit" value="<? echo $UTotalLimit; ?>">
                                    </div>

                                     <div class="form-group col-md-12">
                                            <label for="exampleInputEmail1" class="control-label"><strong>Notes<span class="text-danger">*</span></strong></label>
                                            <textarea name="notes" class="form-control" id="notes" ><? echo $Unotes; ?></textarea>
                                        </div>
                                  </div>
                                  <input class="hidden" type="text" name="thisID" value="<? echo $_GET['updateid']; ?>">
                                  

                                             <div class="form-group">
                                    <input type="submit" value="Update This +" name="submit"  class="btn btn-success btn-addon m-b-sm">
                                            
                                             </div>
                                             </form>


                                       <?//else part
                                        }else{ ?>

                                    <form name="entry1_form" action="<? echo $locate; ?>" method="post" enctype="multipart/form-data" onsubmit="return btnsubmt();">
                                    <div class="form-group col-md-6">
                                            <label class="control-label"><strong>Account Name<span class="text-danger">*</span></strong></label>
                                           <input type="text" class="form-control m-b-sm req" id="name" name="name" placeholder="Account Name">
                                    </div>

                                    <div class="form-group col-md-6">
                                            <label class="control-label"><strong>Mobile No #<span class="text-danger">*</span></strong></label>
                                           <input type="number" class="form-control m-b-sm  req" id="mobile_no" name="mobile_no" placeholder="0333-3333333">
                                    </div>

                                    <div class="form-group col-md-6">
                                            <label class="control-label"><strong>Account Status<span class="text-danger">*</span></strong></label>
                                           <select name="status" class="form-control  req">
                                               <option value="open">Open</option>
                                               <option value="close">Close</option>
                                           </select>
                                    </div>

                                    <div class="form-group col-md-6">
                                            <label class="control-label"><strong>Account Type <spen class="text-info">(Dasti , Regular ya Normal )</spen><span class="text-danger">*</span></strong></label>
                                           <input type="text" class="form-control m-b-sm  req" id="type" name="type" placeholder="Khata kis Type ka hey ">
                                    </div>

                                    <div class="form-group col-md-6">
                                            <label class="control-label"><strong>Balance<span class="text-danger">*</span></strong></label>
                                           <input type="number" class="form-control m-b-sm req" id="total" name="total" placeholder="12000">
                                    </div>

                                    <div class="form-group col-md-6">
                                            <label class="control-label"><strong>Account Limit<span class="text-info">(Agr ye 0 Add Karo gy to Unlimited Limit hey )</span><span class="text-danger">*</span></strong></label>
                                           <input type="number" class="form-control m-b-sm req" id="total_limit" name="total_limit" placeholder="12000">
                                    </div>

                                     <div class="form-group col-md-12">
                                            <label for="exampleInputEmail1" class="control-label"><strong>Notes <span class="text-danger">*</span></strong></label>
                                            <textarea name="notes" class="form-control" id="notes" placeholder="Enter Any notes you want to Add  "></textarea>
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
                       <script type="text/javascript">
                                      function btnsubmt()
                                      {
                                        isOk = true;
                                        $(".req").each(function(){
                                          if($(this).val() == "" || $(this).val() == undefined)
                                          {
                                            isOk = false;
                                            $(this).focus();
                                          }
                                        });
                                         
                                         if(!isOk)
                                         {
                                           alert("Please Fill All Required fields");
                                         }else
                                         {
                                          var btnsbm = document.getElementById("btnsbm");
                                         btnsbm.className = "btn btn-success btn-addon m-b-sm disabled";
                                         }
                                        return isOk;
                                      }
                                    </script>   
                        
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