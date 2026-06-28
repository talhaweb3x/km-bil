<?php
include('connect_to_mysql.php') ;
include('session.php');

$locate = "add_nag.php";

// for checking the page if its authenticate for this page or not 
checkPage($locate);


if (isset($_GET['error'])) {
$error = $_GET['error'];
    echo "<script type='text/javascript'>alert('$error!')</script>";

}
// ?actionid=" +id+"&type=papproved



$sql_show = mysqli_query($con, "SELECT * FROM was_shops where id='$UShop'");
if (mysqli_num_rows($sql_show) > 0) {
    // output data of each row
    while($row = mysqli_fetch_assoc($sql_show)) {
             $SerialStart = $row["serial"];
         }
     }



$result = mysqli_query($con, "SELECT max(id) ii FROM was_package");
if (mysqli_num_rows($result) > 0) {
    // output data of each row
    while($row = mysqli_fetch_assoc($result)) {
             $SerialNo= $row['ii'];
             $SerialNo++;
    }
}


if (isset($_POST['newSerialNo'])) {
    
    if($_POST['meter']=="" || $_POST['newSerialNo']=="" || $_POST['quantity']=="" || $_POST['type']=="")
    {
    $locate = $locate."?error=Please Fill All Required Fields";

    header("location: $locate"); 
    exit();
    }

    $EDesignNo = 0;
    $EnewSerialNo = mysqli_real_escape_string($con, $_POST['newSerialNo']);
    $EOldNagTitle = 0;
    $EMeter = mysqli_real_escape_string($con, $_POST['meter']);
    $EQuantity = mysqli_real_escape_string($con, $_POST['quantity']);
    $Enotes = mysqli_real_escape_string($con, $_POST['notes']);
    $ENagType = mysqli_real_escape_string($con, $_POST['type']);
    $NagStatus = mysqli_real_escape_string($con, $_POST['nag_status']);

    $EPrice = $EQuantity * $EMeter;
    $Title = mysqli_real_escape_string($con, $_POST['title']);
    $date = date('Y-m-d H:i:s');

     if($Title=="0")
    {
    $Title1 = mysqli_real_escape_string($con, $_POST['title1']);
      if($Title1=="")
      {
        echo " please add Mill Name You forgot to add that ";exit();
      }

                        $sql_insertAccount = "INSERT INTO was_accounts (name,total,total_limit,user_id,shop_id,status,type,notes, date_time,mobile) VALUES('$Title1','0','0','$uid','$UShop','open','Company-mill','User Account Created While Adding Slip Package','$date','0')";
                        if ($con->query($sql_insertAccount) === TRUE) {
                         $Title = mysqli_insert_id($con);
                         
                          }else
                          {
                            echo "error While inserting new Account NAme ";
                            echo "Error".$sql."<br/>".$con->error;exit();
                          }

     } 
   
      

 $newname = "null.jpg";
if(!empty($_FILES["fileToUpload"]["name"])) // yaha sy kam shuru karna hey 
{
    // Place image in the folder 
    $newname = "nag_".$ENagType."_" . $EnewSerialNo ."_".$SerialNo."_S_".$UShop.".jpg";

// Image Upload Code written here 
$target_dir = "uploads/nags/";
$target_file = $target_dir . basename($_FILES["fileToUpload"]["name"]);
$uploadOk = 1;
$imageFileType = pathinfo($target_file,PATHINFO_EXTENSION);
    if($check = getimagesize($_FILES["fileToUpload"]["tmp_name"]))
    {
    if($check !== false) {
        $uploadOk = 1;
    } else {

    $locate = $locate."?error=File is not an image&id=".$id."&qty=".$quantity;

    header("location: $locate"); 
    exit();

        $uploadOk = 0;
    }
}else
{
    $locate = $locate."?error=You must have to Upload a Recipt Photo&id=".$id."&qty=".$quantity;
    header("location: $locate"); 
    exit();
    

}

// Allow certain file formats
if($imageFileType != "jpg" && $imageFileType != "png" && $imageFileType != "jpeg"
&& $imageFileType != "gif" ) {

    $locate = $locate."?error=Sorry, only JPG, JPEG, PNG & GIF files are allowed.&id=".$id."&qty=".$quantity;
    header("location: $locate"); 


    $uploadOk = 0;
    exit();
}

if ($uploadOk == 0) {

    $locate = $locate."?error=Sorry, your file was not uploaded.!&id=".$id."&qty=".$quantity;

    header("location: $locate");
    exit();
// if everything is ok, try to upload file
} else {
                     //-------------- for resizing and convert image to jpg
            $path = "uploads/nags/";
            $img = $_FILES["fileToUpload"]["tmp_name"];

$dst = $path . $newname;

if (($img_info = getimagesize($img)) === FALSE)
  die("Image not found or not an image");

$width = $img_info[0];
$height = $img_info[1];
$newWidth = 1000;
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
//----------for writing text in image 
$image = $tmp;
$black = imagecolorallocate($image, 0, 0, 0);
$fsize = 60;
$rotation = 0;
$originX = 50;
$originY = 150;
$font = "uploads/tt.TTF";
$text = $EnewSerialNo;
// Add text background
 // Get the size of the text area
$offset_x = 60;
  $offset_y = 115;
  $dims = imagettfbbox($fsize, 0, $font, $text);
  $text_width = $dims[4] - $dims[6] + $offset_x;
  $text_height = $dims[3] - $dims[5] + $offset_y;
  ///
  $bg_color = imagecolorallocate($image, 255, 255, 255);
  imagefilledrectangle($image, 50, 60, $text_width, $text_height, $bg_color);
  //
$text1 = imagettftext($image, $fsize, $rotation, $originX, $originY, $black, $font, $text);
imagejpeg($image,$dst);
/////////-----------------------
        }

 }   


// image code ends here


      if($NagStatus=="embroidery")
      {
         $sql = "INSERT INTO was_package (user_id,shop_id, design_no,old_designno,old_nagtitle , mill_name, meter, type, quantity,total_qty , price, receipt_photo,design_pic ,brand_pic , date_time,qty_details,notes,package_status) VALUES('$uid','$UShop','$EnewSerialNo','0','$EOldNagTitle','$Title','$EMeter','$ENagType','$EQuantity','$EQuantity','$EPrice','null.jpg','$newname','null.jpg','$date','nulll','$Enotes','notready')";

      }else
      {
         $sqlfirst = "INSERT INTO was_package (user_id,shop_id, design_no,old_designno,old_nagtitle , mill_name, meter, type, quantity,total_qty , price, receipt_photo,design_pic ,brand_pic , date_time,qty_details,notes,package_status) VALUES('$uid','$UShop','$EnewSerialNo','0','$EOldNagTitle','$Title','$EMeter','$ENagType','0','$EQuantity','$EPrice','null.jpg','$newname','null.jpg','$date','nulll','Nag Add in Packing So For That This Nag Add in Embroidery ','notready')";
          if($con->query($sqlfirst)=== TRUE)
          {

           $submitId = mysqli_insert_id($con); 
            $sql = "INSERT INTO was_read_package (id,user_id,shop_id, design_no,old_designno,old_nagtitle , mill_name, meter, type, quantity,total_qty , price, receipt_photo,design_pic ,brand_pic , date_time,qty_details,notes,package_status) VALUES('$submitId','$uid','$UShop','$EnewSerialNo','0','$EOldNagTitle','$Title','$EMeter','$ENagType','$EQuantity','$EQuantity','$EPrice','null.jpg','$newname','null.jpg','$date','nulll','$Enotes','notready')";
          }else
          {
            echo "there something major problem please contact Developer ";exit();
          }
      }
if ($con->query($sql) === TRUE) {

      //for notification 
    $submitId = mysqli_insert_id($con);
    $notificationSubject = " Ready Made Nag $EnewSerialNo Added ".$EQuantity." Pieces ";
  
    $sql2 = "INSERT INTO was_notification (subject, activity_type, source_id, parent, date_time, status,shop_id) VALUES('$notificationSubject','nags','$submitId','$uid','$date','unread','$UShop')";

  
    
         if ($con->query($sql2) === TRUE) {

             ///////////// for making a story about nag 

    $nameForNagSubject = $EQuantity." Pieces Design #".$EnewSerialNo." Added Via Ready Made Nags";
    $nameForNagdetails = $EQuantity." Pieces Design #".$EnewSerialNo." Added Via Ready Made Nags <br/>Design No is <strong>".$EnewSerialNo." </strong><br/> Added By : ".$uFullName."<br/>Date - ".$date;
    $sqlstory= "INSERT INTO nag_story (nag_id, subject, details, quantity, type, left_qty,shop_id,user_id,date_time) VALUES('$submitId','$nameForNagSubject','$nameForNagdetails','$EQuantity','New Ready Made Nag Add','$EQuantity','$UShop','$uid','$date')";

                        if($con->query($sqlstory)===true){

                          $Adetails = "<a href='show.php?id=$submitId&showt=nags'>Design #: $EnewSerialNo </a> Added From Ready Made Nags  ";
                          $Adetails = mysqli_real_escape_string($con,$Adetails);

                          $sql_accountDetails = "INSERT INTO was_account_details (account_id,name,details,pageno,amount,type,balance, user_id, shop_id, date_time) VALUES('$Title','$Title','$Adetails','0','$EQuantity','dr','$EQuantity','$uid','$UShop','$date')";
                             if($con->query($sql_accountDetails)===true){

                               if($NagStatus=="embroidery")
                               {

                                header("location: nags.php?filter=notready&show=Ready Made Product Added Successfully"); 
                               }else
                               {
                                header("location: nags.php?filter=ready&show=Ready Made Product Added Successfully"); 

                               }
                                            exit();
                             }else
                             {

                            echo "Error: " . $sql_accountDetails . "<br>" . $con->error;
                             }
                     
                          //$GetSlipId
                 
                                           
                         }else
                         {
                            echo "Error: " . $sqlstory . "<br>" . $con->error;
                          }
                 

             
         }else {
             echo "Error: " . $sql2 . "<br>" . $con->error;
         }
                

} else {
    echo "Error: " . $sql . "<br>" . $con->error;
}


}
 $comp_list = "<option value='0'> Select Company </option>";
$sql_comp = mysqli_query($con, "SELECT * FROM was_accounts where shop_id='$UShop'  ORDER BY date_time desc");
  $productCount = mysqli_num_rows($sql_comp); // count the output amount
if ($productCount > 0) {
    while($row = mysqli_fetch_array($sql_comp)){ 
             $id = $row["id"];
             $Name = $row["name"];
             $comp_list .= "  <option value='$id'> $Name  </option>
          
              ";
    }
} else {
   
$comp_list = "<option value='0'> No Company In DataBase </option>";
}
include("header.php");


?>
            
            <div class="page-inner">
                <div class="page-title">
                    <h3>Add Ready Made Nags</h3>
                    <div class="page-breadcrumb">
                       
                    </div>
                </div>
                <div id="main-wrapper">
                    <div class="row">
                    <div class="col-md-12">
                            <div class="panel panel-white">
                                <div class="panel-heading clearfix">
                                    <h4 class="panel-title">Enter Details for Nags  </h4>
                                </div>

                                <div id="form1" class="panel-body visible">
                                <div class="well well-sm">
                                       
                                        <p>Please Fill All Details of This Nag</p>
                                    </div>
                                    <form name="entry1_form" action="<? echo $locate; ?>" method="post" enctype="multipart/form-data">
                                   
                                    <div class="form-group col-md-6">
                                            <label class="control-label"><strong>New Design Serial #<span class="text-danger">*</span></strong> <span class="text-info">(This Will Be New Design Serial For This Nags)</span></label>

                                            <input type="text" id="newSerialNo" name="newSerialNo" placeholder="Example ( Km-K-121 or Km-T-232) " class="form-control" >
                                    </div>

                                    <div class="form-group col-md-3">
                                            <label for="exampleInputEmail1" class="control-label"><strong>Title<span class="text-danger">*</span></strong></label>
                                             <select class="js-states form-control" tabindex="-1" style=" width: 100%" id="title" name="title" onchange="check_customer1()">
                                            <optgroup label="All Companies">
                                            <?php echo $comp_list; ?>
                                           </optgroup>

                                      
                                            </select>
                                        </div>

                                        <div class="form-group col-md-3">
                                            <label for="exampleInputEmail1" class="control-label"><strong>New Title <span class="text-danger">If Company is New *</span></strong></label>
                                            <input type="text" name="title1" class="form-control" id="title1" value="0" placeholder="Enter New Mill Name">
                                            
                                        </div>

                                    <div class="form-group col-md-6">
                                            <label class="control-label"><strong>Meter<span class="text-danger">*</span></strong></label>
                                           
                                            <input type="number" id="meter" name="meter" placeholder="Enter Meter" placeholder="Enter Meter" class="form-control" value="1" >
                                                
                                            
                                    </div>

                                    <div class="form-group col-md-6">
                                            <label class="control-label"><strong>Quantity<span class="text-danger">*</span></strong></label>
                                           
                                            <input type="number" id="quantity" name="quantity" placeholder="Enter Quantity" class="form-control" >
                                                
                                            
                                    </div>

                                    <div class="form-group col-md-6">
                                            <label class="control-label"><strong>Type <span class="text-danger">*</span></strong> <span class="text-info">(Type of This Product)</span> </strong></label>
                                          <select class="form-control" name="type" id="type">
                                          <option value="Three-Peiece">3 Piece</option>
                                          <option value="Kurta">Kurta</option>
                                          </select>
                                           
                                                
                                            
                                    </div>

                                     <div class="form-group col-md-6">
                                            <label class="control-label"><strong>Nag Status <span class="text-danger">*</span></strong> <span class="text-info">(Type of This Product)</span> </strong></label>
                                          <select class="form-control" name="nag_status" id="nag_status">
                                          <option value="embroidery">Embroidery</option>
                                          <option value="packing">Packing</option>
                                          </select>
                                           
                                                
                                            
                                    </div>
 

                                    

                                    

                                    <div class="form-group col-md-12">
                                            <label class="control-label"><strong>Notes</strong></label>
                                           
                                           <textarea class="form-control" name="notes" id="notes">Added From Ready Made Nags</textarea>
                                            
                                    </div>

                                       
                                       
    <div class=" form-group col-md-12">
                                              <label for="slipPhoto" class="control-label"><strong>Design Photo</strong></label>
                                              <div style="position:relative;">
                                              <a class='btn btn-primary' href='javascript:;'>
                                              Choose File...
                                              <input type="file" name="fileToUpload" id="fileToUpload" style='position:absolute;z-index:2;top:0;left:0;filter: alpha(opacity=0);-ms-filter:"progid:DXImageTransform.Microsoft.Alpha(Opacity=0)";opacity:0;background-color:transparent;color:transparent;' name="file_source" size="40"  onchange='$("#upload-file-info").html($(this).val());'>
                                              </a>
                                              &nbsp;
                                              <span class='label label-info' id="upload-file-info"></span>
                                              </div>

               
            </div>
          

                                             <div class="form-group col-md-12">
                                    <input type="submit" value="Add +" name="submit"  class="btn btn-success btn-addon m-b-sm " id="btnsbm" onclick="btnsubmt()">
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
                   <? include('footer.php'); ?>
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