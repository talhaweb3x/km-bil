<?php
include('connect_to_mysql.php') ;
include('session.php');

$locate = "app_nag.php";

// for checking the page if its authenticate for this page or not 
checkPage($locate);


if (isset($_GET['error'])) {
$error = $_GET['error'];
    echo "<script type='text/javascript'>alert('$error!')</script>";

}

if(isset($_GET['id']))
{

    $id = $_GET['id'];
    $sql_show = mysqli_query($con, "SELECT a.name as Mill,n.* 
                                FROM was_nags n 
                                LEFT JOIN was_accounts a ON a.id = n.mill_name 
                                where n.id='".$id."' ");
    if (mysqli_num_rows($sql_show) > 0) {
        // output data of each row
        while($row = mysqli_fetch_assoc($sql_show)) {
                 $sid = $row["id"];
                 $SNagMillName = $row["Mill"];
                 $SNagtitle = $row["title"];
                 $sUserId = $row["user_id"];
                 $sShopId = $row["shop_id"];
                 $sDesignNo = $row["design_no"];
                 $sMillName = $row["mill_name"];
                 $sMeter = $row["meter"];
                 $sType = $row["type"];
                 $sQuantity = $row["quantity"];
                 $sTotalQTY = $row["total_qty"];
                 $sPrice = $row["price"];
                 $sReciptPhoto = $row["receipt_photo"];
                 $sDesignPic = $row["design_pic"];
                 $sDateTime = $row["date_time"];
                 $sQtyDetails = $row["qty_details"];
                 $sPackageStatus = $row["package_status"];
        }
    }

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
                 $TypeFirstCharacter = mb_substr($sType, 0, 1);
                 $newSerialNo = $TypeFirstCharacter."-".$SerialNo;
        }
    }
    $check = 0;
    $result = mysqli_query($con, "SELECT * FROM was_package");
    if (mysqli_num_rows($result) > 0) {
        // output data of each row
        while($row = mysqli_fetch_assoc($result)) {
                 $checkDesignno= $row['old_designno'];
                 $checkType= $row['type'];
                // check if nag is already approved or not 
                if($checkDesignno==$sDesignNo && $checkType==$sType)
                {
                    $check = 1;
                }
                    

        }
    }

    if($check==1)
    {
        header("Location: packages.php?show=That nag Is Already Approved");
    }

    if (isset($_POST['design_no'])) {
    
        if($_POST['design_no']=="" || $_POST['newSerialNo']=="")
        {
        $locate = $locate."?error=Please Fill All Required Fields&id=".$sid;

        header("location: $locate"); 
        exit();
        }

        $EDesignNo = mysqli_real_escape_string($con, $_POST['design_no']);
        $EnewSerialNo = mysqli_real_escape_string($con, $_POST['newSerialNo']);
        $date = date('Y-m-d H:i:s');
   


    $newname = "null.jpg";
    $newnameForBrand = "null.jpg";
        // Place image in the folder 
    if(!empty($_FILES["fileToUpload"]["name"])) // yaha sy kam shuru karna hey 
    {
        $newname = "nag_".$sType."_" . $EnewSerialNo ."_".$SerialNo."_S_".$UShop.".jpg";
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

        $locate = $locate."?error=File is not an image&id=".$sid;

        header("location: $locate"); 
        exit();

            $uploadOk = 0;
        }
    }else
    {
        $locate = $locate."?error=You must have to Upload a Recipt Photo&id=".$sid;
        header("location: $locate"); 
        exit();
        

    }

    // Allow certain file formats
    if($imageFileType != "jpg" && $imageFileType != "png" && $imageFileType != "jpeg"
    && $imageFileType != "gif" ) {

        $locate = $locate."?error=Sorry, only JPG, JPEG, PNG & GIF files are allowed.&id=".$sid;
        header("location: $locate"); 


        $uploadOk = 0;
        exit();
    }

    if ($uploadOk == 0) {

        $locate = $locate."?error=Sorry, your file was not uploaded.!&id=".$sid;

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
    $text = $newSerialNo;
    $text2 = "Mill - ".$SNagMillName ." / Meter - ".  $sMeter  . " / Qty - ".$sQuantity . " / Old Design : ".$sDesignNo  ;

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
    $textArr = explode("/", $text2);
    $size = 50;
    foreach ($textArr as $key => $value) {
      $text1 = imagettftext($image, 25, $rotation, $originX, $originY+$size, $black, $font, $value);
      $size+=50;
    }
    imagejpeg($image,$dst);
    $newPath = "D:/SoftwareImages/".$sDesignPic;
      $copied = copy($path , $newPath);
      

    /////////-----------------------
            }
    }else
    {

        if($sDesignPic!="null.jpg")
        {
          $newname = $sDesignPic;
          $path = "uploads/nags/".$sDesignPic;
          //----------for writing text in image 
          $jpg_image = imagecreatefromjpeg($path);
          $image = $jpg_image;
          $black = imagecolorallocate($image, 0, 0, 0);
          $fsize = 60;
          $rotation = 0;
          $originX = 50;
          $originY = 150;
          $font = "uploads/tt.TTF";
          $text = $newSerialNo ;
          $text2 = "Mill - ".$SNagMillName ." / Meter - ".  $sMeter  . " / Qty - ".$sQuantity . " / Old Design : ".$sDesignNo  ;
          // $text = $newSerialNo;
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
          $textArr = explode("/", $text2);
          $size = 50;
          foreach ($textArr as $key => $value) {
            $text1 = imagettftext($image, 25, $rotation, $originX, $originY+$size, $black, $font, $value);
            $size+=50;
          }
          imagejpeg($image,$path);

          // For Storing Image in 
          $newPath = "D:/SoftwareImages/".$sDesignPic;
          $copied = copy($path , $newPath);
         


        }
    } 
            // second image
    if(!empty($_FILES["fileToUploadBrand"]["name"])) // yaha sy kam shuru karna hey 
    {
        $newnameForBrand = "nagBrand_".$sType."_" . $EnewSerialNo ."_".$SerialNo."_S_".$UShop.".jpg";
            // Image Upload Code written here 
        $target_dir = "uploads/nags/";
        $target_file = $target_dir . basename($_FILES["fileToUploadBrand"]["name"]);
        $uploadOk = 1;
        $imageFileType = pathinfo($target_file,PATHINFO_EXTENSION);
        if($check = getimagesize($_FILES["fileToUploadBrand"]["tmp_name"]))
        {
          if($check !== false) {
              $uploadOk = 1;
          } else {

          $locate = $locate."?error=File is not an image&id=".$sid;

          header("location: $locate"); 
          exit();

              $uploadOk = 0;
          }
        }else
        {
            $locate = $locate."?error=You must have to Upload a Recipt Photo&id=".$sid;
            header("location: $locate"); 
            exit();
            

        }

        // Allow certain file formats
        if($imageFileType != "jpg" && $imageFileType != "png" && $imageFileType != "jpeg"
        && $imageFileType != "gif" ) {

            $locate = $locate."?error=Sorry, only JPG, JPEG, PNG & GIF files are allowed.&id=".$sid;
            header("location: $locate"); 


            $uploadOk = 0;
            exit();
        }

        if ($uploadOk == 0) {

            $locate = $locate."?error=Sorry, your file was not uploaded.!&id=".$sid;

            header("location: $locate");
            exit();
        // if everything is ok, try to upload file
        } else {
                             //-------------- for resizing and convert image to jpg
                    $path = "uploads/nags/";
                    $img = $_FILES["fileToUploadBrand"]["tmp_name"];

        $dst = $path . $newnameForBrand;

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
        $originX = 0;
        $originY = 75;
        $font = "uploads/tt.TTF";
        $text = $newSerialNo;
        // Add text background
         // Get the size of the text area
        $offset_x = 0;
          $offset_y = 20;
          $dims = imagettfbbox($fsize, 0, $font, $text);
          $text_width = $dims[4] - $dims[6] + $offset_x;
          $text_height = $dims[3] - $dims[5] + $offset_y;
          ///
          $bg_color = imagecolorallocate($image, 255, 255, 255);
          imagefilledrectangle($image, 0, 0, $text_width, $text_height, $bg_color);
          //
        $text1 = imagettftext($image, $fsize, $rotation, $originX, $originY, $black, $font, $text);
        imagejpeg($image,$dst);

        }
    }
    // image code ends here

    $sqlUpdate = "UPDATE was_nags set package_status='ready',new_designid='$SerialNo' where id='$sid';";
    if($con->query($sqlUpdate)===true)
    {
      $sql = "INSERT INTO was_package (user_id,shop_id, design_no,old_designno,old_nagtitle , mill_name, meter, type, quantity,total_qty , price, receipt_photo,design_pic ,brand_pic , date_time,qty_details,notes,package_status) VALUES('$sUserId','$sShopId','$newSerialNo','$sDesignNo','$SNagtitle','$sMillName','$sMeter','$sType','$sQuantity','$sTotalQTY','$sPrice','$sReciptPhoto','$newname','$newnameForBrand','$date','nulll','Empty','notready')";
      if ($con->query($sql) === TRUE) 
      {
          //for notification 
        $submitId = mysqli_insert_id($con);
        $notificationSubject = "Nag #".$newSerialNo." Added in Your Shop";
        $sql2 = "INSERT INTO was_notification (subject, activity_type, source_id, parent, date_time, status,shop_id) VALUES('$notificationSubject','nags','$submitId','$uid','$date','unread','$UShop')";
        if ($con->query($sql2) === TRUE) 
        {
             ///////////// for making a story about nag 

            $nameForNagSubject = " <strong>Design #: ".$sDesignNo." </strong>Changed to <strong>Design #:".$newSerialNo;
            $nameForNagdetails = " <strong>Design #: ".$sDesignNo." </strong>Changed to <strong>Design #:".$newSerialNo."<br/> Approved By : ".$uFullName."<br/>Date - ".$date;
            $sqlstory= "INSERT INTO nag_story (nag_id, subject, details, quantity, type, left_qty,shop_id,user_id,date_time) VALUES('$SerialNo','$nameForNagSubject','$nameForNagdetails','$sQuantity','Nag Serial Change','$sQuantity','$UShop','$uid','$date')";

                // for adding data into account 
            $Adetails = "<a href='show.php?id=$sid&showt=oldNags'>Design #: $sDesignNo </a> Added in Shop <br/> Changed to new Serial <strong>(Design #: $newSerialNo)</strong> ";
            $Adetails = mysqli_real_escape_string($con,$Adetails);

            $sql_accountDetails = "INSERT INTO was_account_details (account_id,name,details,pageno,amount,type,balance, user_id, shop_id, date_time) VALUES('$sMillName','$sMillName','$Adetails','0','$sQuantity','dr','$sTotalQTY','$uid','$UShop','$date')";
                     
             mysqli_query($con,$sql_accountDetails) or trigger_error("Insert failed: " . mysqli_error($con));

 // ends account data
             if($con->query($sqlstory)===true)
             {
                if(isset($_SESSION["packageBulkSlips"]))
                {
                    $slipCurrentIndex = $_SESSION["packageBulkSlipsIndex"];
                    $slipsArr = $_SESSION["packageBulkSlips"];
                    if(isset($slipsArr[$slipCurrentIndex]))
                    {
                      unset($slipsArr[$slipCurrentIndex]);
                      $slipCurrentIndex++;
                      $_SESSION["packageBulkSlips"] = $slipsArr;
                      $_SESSION["packageBulkSlipsIndex"] = $slipCurrentIndex;
                      if(empty($slipsArr[$slipCurrentIndex]['slip']))
                      {
                        header("location: nags.php?show=Approved All Slips And Available ! "); 
                          die();
                      }else
                      {
                        $link = "app_nag.php?id=".$slipsArr[$slipCurrentIndex]['slip']."&showt=nags";
                        header("location: $link");
                          die();
                      }
                      
                    }else
                    {
                      //agr khatam o gye hy toh 
                      unset($_SESSION["packageBulkSlips"]);
                      unset($_SESSION["packageBulkSlipsIndex"]);
                      unset($_SESSION["packageBulkSlipsTotalCount"]);
                      header("location: nags.php?show=Approved and Available in Your Shop ! "); 
                    }  
                }else
                {
                  unset($_SESSION["packageBulkSlips"]);
                  unset($_SESSION["packageBulkSlipsIndex"]);
                  unset($_SESSION["packageBulkSlipsTotalCount"]);
                  header("location: nags.php?show=Approved and Available in Your Shop ! "); 
                }
                exit();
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
}
}

include("header.php");

?>
            
            <div class="page-inner">
                <div class="page-title">
                    <h3>Nag/Package Details</h3>
                    <div class="page-breadcrumb">
                       
                    </div>
                </div>
                <div id="main-wrapper">
                    <div class="row">
                    <div class="col-md-12">
                            <div class="panel panel-white">
                                <div class="panel-heading clearfix">
                                    <h4 class="panel-title">Approve NAG # : <? echo $sDesignNo; ?> </h4>
                                </div>

                                <div id="form1" class="panel-body visible">
                                <div class="well well-sm">
                                       
                                        <p>Please Upload Design Photo for Approve this Nag</p>
                                    </div>
                                    <form name="entry1_form" action="<? echo $locate."?id=$sid"; ?>" method="post" enctype="multipart/form-data">
                                    <div class="form-group col-md-6">
                                            <label class="control-label"><strong>Design No<span class="text-danger">*</span></strong></label>
                                           
                                            <input type="text" id="design_no" name="design_no" value="<? echo $sDesignNo; ?>" class="form-control" readonly>
                                                
                                            
                                    </div>
                                    <div class="form-group col-md-6">
                                            <label class="control-label"><strong><? echo $Shop_Name; ?> Deisng #<span class="text-danger">*</span></strong> <span class="text-info">(This Will Be New Design Serial For This Nag)</span></label>
                                            <input type="text" id="newSerialNo" name="newSerialNo" value="<? echo $newSerialNo; ?>" class="form-control" readonly> 
                                    </div>
                                    

                                       
                                       
    <div class=" form-group col-md-12">
                                              <label for="slipPhoto" class="control-label"><strong>Design Photo</strong><span class="text-danger"> (Add If DesignPhoto is not Uploaded Previously )</span></label>
                                              <div style="position:relative;">
                                              <a class='btn btn-primary' href='javascript:;'>
                                              Choose File...
                                              <input type="file" name="fileToUpload" id="fileToUpload" style='position:absolute;z-index:2;top:0;left:0;filter: alpha(opacity=0);-ms-filter:"progid:DXImageTransform.Microsoft.Alpha(Opacity=0)";opacity:0;background-color:transparent;color:transparent;' name="file_source" size="40"  onchange='$("#upload-file-info").html($(this).val());'>
                                              </a>
                                              &nbsp;
                                              <span class='label label-info' id="upload-file-info"></span>
                                              </div>

               
            </div>

             <div class=" form-group col-md-12">
                                              <label for="slipPhoto" class="control-label"><strong>Brand Photo</strong></label>
                                              <div style="position:relative;">
                                              <a class='btn btn-primary' href='javascript:;'>
                                              Choose File...
                                              <input type="file" name="fileToUploadBrand" id="fileToUploadBrand" style='position:absolute;z-index:2;top:0;left:0;filter: alpha(opacity=0);-ms-filter:"progid:DXImageTransform.Microsoft.Alpha(Opacity=0)";opacity:0;background-color:transparent;color:transparent;' name="file_source" size="40"  onchange='$("#upload-fileBrand-info").html($(this).val());'>
                                              </a>
                                              &nbsp;
                                              <span class='label label-info' id="upload-fileBrand-info"></span>
                                              </div>

               
            </div>

            <? if($sDesignPic!="null.jpg")
            {?>
              <div class="col-md-6">
                <img src="uploads/nags/<? echo $sDesignPic; ?>" width="50%" />

              </div>
            <?}?>
          

                                   <div class="form-group col-md-12">
                                     <?
                                        if(isset($_SESSION["packageBulkSlips"]))
                                        {
                                            $slipCurrentIndex = $_SESSION["packageBulkSlipsIndex"];
                                            $slipsArr = $_SESSION["packageBulkSlips"];
                                            $slipsCount = $_SESSION["packageBulkSlipsTotalCount"];

                                            $btnText = "Approve  Package - ".($slipCurrentIndex+1) . " (" .($slipCurrentIndex+1)."/".$slipsCount.")";
                                        }else
                                        {
                                            $btnText = "Approve";
                                        }
                                      ?>
                                    <input type="submit" value="<?=$btnText;?>" name="submit"  class="btn btn-success btn-addon m-b-sm " id="btnsbm" onclick="btnsubmt()">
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
        
    </body>
</html>