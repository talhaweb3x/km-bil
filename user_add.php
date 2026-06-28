<?php
include('connect_to_mysql.php') ;
include('session.php');

$locate = "user_add.php";

// for checking the page if its authenticate for this page or not 
checkPage($locate);


if (isset($_GET['error'])) {
$error = $_GET['error'];
    echo "<script type='text/javascript'>alert('$error!')</script>";

}
$allok = 0;
$result = mysqli_query($con, "SELECT max(id) ii FROM was_users");
if (mysqli_num_rows($result) > 0) {
    // output data of each row
    while($row = mysqli_fetch_assoc($result)) {
        $max_id= $row['ii'];
        $max_id++;
    }
} 
//for retrieving the data of update
$showUpdate = false;
if (isset($_GET['updateid'])) {
    $showUpdate=true;
    $targetID = $_GET['updateid'];
    $sql = mysqli_query($con,"SELECT * FROM was_users WHERE id='$targetID' LIMIT 1");
    $productCount = mysqli_num_rows($sql); // count the output amount
    if ($productCount > 0) {
        while($row = mysqli_fetch_array($sql)){ 
             
             $id = $row["id"];
             $username = $row["username"];
             $password = $row["password"];
              $password = decryptIt($password);
             $full_name = $row["full_name"];
             $shop = $row["shop"];
             $email = $row["email"];
             $status = $row["status"];
             $type = $row["type"];
        }
    } else {
        echo "Sorry dude that crap dont exist.";
        exit();
    }
}

// for checking the update form
if(isset($_GET['updateok']))
{
    if($_POST['username']=="" || $_POST['full_name']=="" || $_POST['email']=="" || $_POST['password']=="" || $_POST['shop']=="")
    {
    header("location: $locate?error=Please Fill All Required Fields "); 

    }
    $username = mysqli_real_escape_string($con, $_POST['username']);
    $thisID = mysqli_real_escape_string($con, $_POST['thisID']);
    $password = mysqli_real_escape_string($con, $_POST['password']);
    $password = encryptIt($password);
   
    $email = mysqli_real_escape_string($con, $_POST['email']);
    $full_name = mysqli_real_escape_string($con, $_POST['full_name']);
    $type = mysqli_real_escape_string($con, $_POST['type']);
    $ShopID = mysqli_real_escape_string($con, $_POST['shopid']);
    $status = mysqli_real_escape_string($con, $_POST['status']);
    $date = date('Y-m-d H:i:s');
     $sql = "UPDATE was_users set username='$username',password='$password',email='$email',full_name='$full_name',type='$type',shop='$ShopID',status='$status' where id='$thisID';";
if ($con->query($sql) === TRUE) {
    header("location: users.php?show=Updated Successfully ! "); 

} else {
    echo "Error: " . $sql . "<br>" . $con->error;
}
}// for checking the orignal add form 
else if (isset($_POST['username'])) {
    
    if($_POST['username']=="" || $_POST['full_name']=="" || $_POST['email']=="" || $_POST['password']=="" || $_POST['shopid']=="")
    {
    header("location: $locate?error=Please Fill All Required Fields "); 

    }
    $username = mysqli_real_escape_string($con, $_POST['username']);
    $password = mysqli_real_escape_string($con, $_POST['password']);
    $password = encryptIt($password);
    $email = mysqli_real_escape_string($con, $_POST['email']);
    $full_name = mysqli_real_escape_string($con, $_POST['full_name']);
    $type = mysqli_real_escape_string($con, $_POST['type']);
    $ShopID = mysqli_real_escape_string($con, $_POST['shopid']);
    $status = mysqli_real_escape_string($con, $_POST['status']);
    $date = date('Y-m-d H:i:s');
   
 $newname = "null.jpg";
if(!empty($_FILES["fileToUpload"]["name"])) // yaha sy kam shuru karna hey 
{
    // Place image in the folder 
    $newname =  $max_id.".jpg";

// Image Upload Code written here 
$target_dir = "uploads/users/";
$target_file = $target_dir . basename($_FILES["fileToUpload"]["name"]);
$uploadOk = 1;
$imageFileType = pathinfo($target_file,PATHINFO_EXTENSION);
    if($check = getimagesize($_FILES["fileToUpload"]["tmp_name"]))
    {
    if($check !== false) {
        $uploadOk = 1;
    } else {

    header("location: $locate?error=File is not an image "); 

        $uploadOk = 0;
    }
}else
{
    header("location: $locate?error=You must have to Upload a Recipt Photo"); 
    

}

// Allow certain file formats
if($imageFileType != "jpg" && $imageFileType != "png" && $imageFileType != "jpeg"
&& $imageFileType != "gif" ) {

    header("location: $locate?error=Sorry, only JPG, JPEG, PNG & GIF files are allowed. "); 

    $uploadOk = 0;
}

if ($uploadOk == 0) {
    header("location: $locate?error=Sorry, your file was not uploaded.!");
// if everything is ok, try to upload file
} else {
                     //-------------- for resizing and convert image to jpg
            $path = "uploads/users/";
            $img = $_FILES["fileToUpload"]["tmp_name"];

$dst = $path . $newname;

if (($img_info = getimagesize($img)) === FALSE)
  die("Image not found or not an image");

$width = $img_info[0];
$height = $img_info[1];
$newWidth = 800;
$newHeight = 800;
switch ($img_info[2]) {
  case IMAGETYPE_GIF  : $src = imagecreatefromgif($img);  break;
  case IMAGETYPE_JPEG : $src = imagecreatefromjpeg($img); break;
  case IMAGETYPE_PNG  : $src = imagecreatefrompng($img);  break;
  default : die("Unknown filetype");
}

$tmp = imagecreatetruecolor($newWidth, $newHeight);
imagecopyresampled($tmp, $src, 0, 0, 0, 0, $newWidth, $newHeight, $width, $height);
imagejpeg($tmp, $dst);
//-----------------------------------------
        }

    }



// image code ends here
      $sql = "INSERT INTO was_users (username,password, full_name, shop, email, profile_pic,status,type,date_time) VALUES('$username','$password','$full_name','$ShopID','$email','$newname','$status','$type','$date')";
if ($con->query($sql) === TRUE) {
  //for notification 
    $submitId = mysqli_insert_id($con);
    $sql2 = "INSERT INTO was_notification (subject, activity_type, source_id, parent, date_time, status,shop_id) VALUES('New User Added','users','$submitId','$uid','$date','unread','$ShopID')";
    
         if ($con->query($sql2) === TRUE) {
             header("location: users.php?show=Added Successfully ! "); 
         }else {
             echo "Error: " . $sql2 . "<br>" . $con->error;
         }

} else {
    echo "Error: " . $sql . "<br>" . $con->error;
}

}

$shop_list = "";
    $sql_shop = mysqli_query($con, "SELECT * FROM was_shops ORDER BY date_time desc");
 
  $productCount = mysqli_num_rows($sql_shop); // count the output amount
if ($productCount > 0) {
    while($row = mysqli_fetch_array($sql_shop)){ 
             $id = $row["id"];
             $ShopName = $row["name"];
             $shop_list .= "  <option value='$id'>$ShopName </option> ";
    }
} else {
    $shop_list = "You have no Shop in List";
}

include('header.php');
?>
            
            <div class="page-inner">
                <div class="page-title">
                    <h3>Users Details</h3>
                    <div class="page-breadcrumb">
                       
                    </div>
                </div>
                <div id="main-wrapper">
                    <div class="row">
                    <div class="col-md-12">
                            <div class="panel panel-white">
                                <div class="panel-heading clearfix">
                                    <h4 class="panel-title">Add New User </h4>
                                </div>

                                <div id="form1" class="panel-body visible">
                                <div class="well well-sm">
                                       
                                        <p>Please Fill All The fields </p>
                                    </div>
                                    <? if($showUpdate)
                                    {?>
                                    <form name="entry1_form" action="<? echo $locate."?updateok=yes"; ?>" method="post" enctype="multipart/form-data">
                                    <div class="form-group col-md-12">
                                            <label class="control-label"><strong>Username<span class="text-danger">*</span></strong></label>
                                           <input type="text" id="username" name="username" class="form-control" value="<? echo $username; ?>" readonly>
                                    </div>
                                     <div class="form-group col-md-12">
                                            <label for="exampleInputEmail1" class="control-label"><strong>Password<span class="text-danger">*</span></strong></label>
                                            <input type="password" name="password" class="form-control" id="password" value="<? echo $password; ?>"> 
                                        </div>

                                         <div class="form-group col-md-12">
                                            <label for="exampleInputEmail1" class="control-label"><strong>Full Name<span class="text-danger">*</span></strong></label>
                                            <input type="text" name="full_name" class="form-control" id="full_name" value="<? echo $full_name; ?>">
                                        </div>

                                        <div class="form-group col-md-12">
                                            <label for="exampleInputEmail1" class="control-label"><strong>Email<span class="text-danger">*</span></strong></label>
                                            <input type="email" name="email" class="form-control" id="email" value="<? echo $email; ?>">
                                        </div>

                                        <div class="form-group col-md-12">
                                            <label for="exampleInputEmail1" class="control-label"><strong>Shop <span class="text-danger">*</span></strong></label>
                                            <select class="form-control m-b-sm" id="shopid" name="shopid">
                                                <? echo $shop_list; ?>
                                            </select>
                                        </div>

                                        <div class="form-group col-md-12">
                                            <label for="exampleInputEmail1" class="control-label"><strong>Status<span class="text-danger">*</span></strong></label>
                                            <select class="form-control m-b-sm" id="status" name="status">
                                                <option value="<? echo $status; ?>"><? echo $status; ?> </option>
                                                <option value="active">Active </option>
                                                <option value="inactive"> Not Active </option>

                                            </select>
                                        </div>

                                         <div class="form-group col-md-12">
                                            <label for="exampleInputEmail1" class="control-label"><strong>Type<span class="text-danger">*</span></strong></label>
                                            <select class="form-control m-b-sm" id="type" name="type">
                                                <option value="<? echo $type; ?>"> <? if($type==0){echo "Super Admin";}else if($type==1){echo "Normal Admin";}else{echo "User";} ?> </option>
                                                <option value="0"> Super Admin </option>
                                                <option value="1"> Normal Admin </option>
                                                <option value="2"> User </option>

                                            </select>
                                        </div>



          <input name="thisID" type="hidden" value="<?php echo $targetID; ?>" />

                                             <div class="form-group">
                                    <input type="submit" value="Update This" name="submit"  class="btn btn-success btn-addon m-b-sm">
                                            
                                             </div>
                                             </form>

                                       <?//else part
                                        }else{ ?>
                                            <form name="entry1_form" action="<? echo $locate; ?>" method="post" enctype="multipart/form-data">
                                    <div class="form-group col-md-12">
                                            <label class="control-label"><strong>Username<span class="text-danger">*</span></strong></label>
                                           <input type="text" id="username" name="username" class="form-control" placeholder="Enter Username" >
                                    </div>
                                     <div class="form-group col-md-12">
                                            <label for="exampleInputEmail1" class="control-label"><strong>Password<span class="text-danger">*</span></strong></label>
                                            <input type="password" name="password" class="form-control" id="password" placeholder="Enter Password" > 
                                        </div>

                                         <div class="form-group col-md-12">
                                            <label for="exampleInputEmail1" class="control-label"><strong>Full Name<span class="text-danger">*</span></strong></label>
                                            <input type="text" name="full_name" class="form-control" id="full_name" placeholder="Enter Full Name" >
                                        </div>

                                        <div class="form-group col-md-12">
                                            <label for="exampleInputEmail1" class="control-label"><strong>Email<span class="text-danger">*</span></strong></label>
                                            <input type="email" name="email" class="form-control" id="email" placeholder="Enter Email" >
                                        </div>

                                        <div class="form-group col-md-12">
                                            <label for="exampleInputEmail1" class="control-label"><strong>Shop <span class="text-danger">*</span></strong></label>
                                            <select class="form-control m-b-sm" id="shopid" name="shopid">
                                                <? echo $shop_list; ?>
                                            </select>
                                        </div>

                                        <div class="form-group col-md-12">
                                            <label for="exampleInputEmail1" class="control-label"><strong>Status<span class="text-danger">*</span></strong></label>
                                            <select class="form-control m-b-sm" id="status" name="status">
                                                <option value="active">Active </option>
                                                <option value="inactive"> Not Active </option>

                                            </select>
                                        </div>

                                         <div class="form-group col-md-12">
                                            <label for="exampleInputEmail1" class="control-label"><strong>Type<span class="text-danger">*</span></strong></label>
                                            <select class="form-control m-b-sm" id="type" name="type">
                                                <option value="0"> Super Admin </option>
                                                <option value="1"> Normal Admin </option>
                                                <option value="2"> User </option>

                                            </select>
                                        </div>

            <div class="input-group form-group col-md-5">
                                              <label for="slipPhoto" class="control-label"><strong>User Photo</strong></label>
                                              <div style="position:relative;">
                                              <a class='btn btn-primary' href='javascript:;'>
                                              Choose File...
                                              <input type="file" name="fileToUpload" id="fileToUpload" style='position:absolute;z-index:2;top:0;left:0;filter: alpha(opacity=0);-ms-filter:"progid:DXImageTransform.Microsoft.Alpha(Opacity=0)";opacity:0;background-color:transparent;color:transparent;' name="file_source" size="40"  onchange='$("#upload-file-info").html($(this).val());'>
                                              </a>
                                              &nbsp;
                                              <span class='label label-info' id="upload-file-info"></span>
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
            <ul class="cd-nav list-unstyled">
                <li class="cd-selected" data-menu="index">
                    <a href="javsacript:void(0);">
                        <span>
                            <i class="glyphicon glyphicon-home"></i>
                        </span>
                        <p>Dashboard</p>
                    </a>
                </li>
                <li data-menu="profile">
                    <a href="javsacript:void(0);">
                        <span>
                            <i class="glyphicon glyphicon-user"></i>
                        </span>
                        <p>Profile</p>
                    </a>
                </li>
                <li data-menu="inbox">
                    <a href="javsacript:void(0);">
                        <span>
                            <i class="glyphicon glyphicon-envelope"></i>
                        </span>
                        <p>Mailbox</p>
                    </a>
                </li>
                <li data-menu="#">
                    <a href="javsacript:void(0);">
                        <span>
                            <i class="glyphicon glyphicon-tasks"></i>
                        </span>
                        <p>Tasks</p>
                    </a>
                </li>
                <li data-menu="#">
                    <a href="javsacript:void(0);">
                        <span>
                            <i class="glyphicon glyphicon-cog"></i>
                        </span>
                        <p>Settings</p>
                    </a>
                </li>
                <li data-menu="calendar">
                    <a href="javsacript:void(0);">
                        <span>
                            <i class="glyphicon glyphicon-calendar"></i>
                        </span>
                        <p>Calendar</p>
                    </a>
                </li>
            </ul>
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