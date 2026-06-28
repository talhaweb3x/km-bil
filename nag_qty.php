<?php
include('connect_to_mysql.php') ;
include('session.php');

$locate = "notes.php";
$show_type = "";

if (isset($_GET['error'])) {
$error = $_GET['error'];
    echo "<script type='text/javascript'>alert('$error!')</script>";

}


if (isset($_GET['id'])) {
$Getid = $_GET['id'];
if(isset($_GET['showt']))
{
  $GetShowType = $_GET['showt'];

}else
{
  $GetShowType = "";
}

if($GetShowType=="nags")
{
$sql = mysqli_query($con, "SELECT * From was_package where id='$Getid' and shop_id='$UShop' ");
}else 
{
$sql = mysqli_query($con, "SELECT * From was_read_package where id='$Getid' and shop_id='$UShop' ");
} 

$productCount = mysqli_num_rows($sql); // count the output amount
if ($productCount > 0) {
    while($row = mysqli_fetch_array($sql)){ 
             $id = $row["id"];
             $DesignNo = $row["design_no"];
             $qty = $row["quantity"];
             $sType = $row["type"];
             $DesignPic = $row["design_pic"];
            
             $OrignialQty = $row["total_qty"];

             }
         }else
         {
          echo "Sorry We Cannot Find Nag You want to update please Contact Developer ";exit();
         }

  // Place image in the folder 
if(!empty($_FILES["fileToUpload"]["name"])) // yaha sy kam shuru karna hey 
{
    $newname = "nag_".$sType."_" . $DesignNo ."_".$id."_S_".$UShop.".jpg";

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

    $locate = $locate."?id=$Getid&showt=$GetShowType&error=File is not an image&id=".$sid;

    header("location: $locate"); 
    exit();

        $uploadOk = 0;
    }
}else
{
    $locate = $locate."?id=$Getid&showt=$GetShowType&error=You must have to Upload a Recipt Photo&id=".$sid;
    header("location: $locate"); 
    exit();
    

}

// Allow certain file formats
if($imageFileType != "jpg" && $imageFileType != "png" && $imageFileType != "jpeg"
&& $imageFileType != "gif" ) {

    $locate = $locate."?id=$Getid&showt=$GetShowType&error=Sorry, only JPG, JPEG, PNG & GIF files are allowed.&id=".$sid;
    header("location: $locate"); 


    $uploadOk = 0;
    exit();
}

if ($uploadOk == 0) {

    $locate = $locate."?id=$Getid&showt=$GetShowType&error=Sorry, your file was not uploaded.!&id=".$sid;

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
$text = $DesignNo;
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
$text = "Picture Was Updated";
        }
}else
{
    $text = "";
}

///////////////
if (isset($_POST['qty'])) {
    
$GetShowType = $_GET['showt'];
    if( $_POST['qty']=="" || $_POST['details']=="" )
    {
    $locate = "nag_qty.php?id=$Getid&showt=".$GetShowType."&error=".$text."- Please Fill All Required Fields";

    header("location: $locate"); 
    exit();
    }

    $EQty = mysqli_real_escape_string($con, $_POST['qty']);
    $EDetails = mysqli_real_escape_string($con, $_POST['details']);
    $date = date('Y-m-d H:i:s');

    $LeftQty = $qty + $EQty;
    if($OrignialQty<=$LeftQty)
    {
        $LeftOrignalQty = $LeftQty;
    }else
    {
        $LeftOrignalQty = $OrignialQty;

    }

    if($GetShowType=="nags")
{
    $sqlUpdate = "UPDATE was_package set quantity='$LeftQty',total_qty='$LeftOrignalQty' where id='$Getid';";
     $nameForNagSubject = $EQty." Pieces Added in Existing Embroidery Nag ";
}else 
{
    $sqlUpdate = "UPDATE was_read_package set quantity='$LeftQty',total_qty='$LeftOrignalQty' where id='$Getid';";
     $nameForNagSubject = $EQty." Pieces Added in Existing Packing Nag ";
}
             if($con->query($sqlUpdate)===true){



    $nameForNagdetails = $EQty." Pieces Added in Existing Nag <br/>  $EDetails  <br/> Added By : ".$uFullName."<br/>Date - ".$date;
    $sqlstory= "INSERT INTO nag_story (nag_id, subject, details, quantity, type, left_qty,shop_id,user_id,date_time) VALUES('$Getid','$nameForNagSubject','$nameForNagdetails','$EQty','Nag Qty Update','$LeftQty','$UShop','$uid','$date')";

                        if($con->query($sqlstory)===true){
                          //$GetSlipId
                           if($GetShowType=="nags")
                           {
                                header("location: nags.php?filter=notready&show=Qty  Added Succesfully !"); 
                                             exit();
                           }else 
                           {
                             header("location: nags.php?filter=ready&show=Qty Added Succesfully !"); 
                                             exit();
                           }
                                           
                         }else
                         {
                            echo "Error: " . $sqlstory . "<br>" . $con->error;
                          }
                
                  }


}//post wala if end
 
  
    
    //here second else


}// this is the first else ending
else {
    header("location: 404.php"); 

}


include('header.php');
?>

            
            <div class="page-inner">
                <div class="page-title">
                    <h3>Add Notes</h3>
                    <div class="page-breadcrumb">
                       
                    </div>
                </div>
                <div id="main-wrapper">
                    <div class="row">
                    <div class="col-md-12">
                            <div class="panel panel-white">
                                <div class="panel-heading">
                                    <h4 class="panel-title">Update Nags  <a href="show.php?id=<? echo $Getid;?>">  Id :<? echo $Getid;?></a></h4>
                                </div>
                                <div class="panel-body">
                                <!-- Show Code Start -->
<div class="col-md-12">
                                   </div>
                                   
                                  <form name="entry1_form" action="nag_qty.php?id=<? echo $Getid; ?>&showt=<? echo $GetShowType; ?>&update=yes" method="post" enctype="multipart/form-data">
                                   <!-- this is from where all fields come from JS -->
                                     <div class="form-group col-md-6">
                                            <label class="control-label"><strong>Nag Design # <span class="text-danger">*</span></strong></label>
                                           
                                             <div class="input-group  col-md-12">
                                                    <input type="text" class="form-control" value="<? echo $DesignNo; ?>" readonly>
                                                  
                                                </div>  

                                                
                                            
                                    </div>

                                    <div class="form-group col-md-6">
                                            <label class="control-label"><strong>Total Quantity <span class="text-danger">*</span></strong></label>
                                           
                                            <div class="input-group col-md-12">
                                                    <input type="number" class="form-control "  min='0' value="<? echo $qty; ?>" readonly="">
                                                    
                                                  
                                                </div>  

                                                
                                            
                                    </div>

                                    <div class="form-group col-md-6">
                                            <label class="control-label"><strong>Quantity <span class="text-danger">*</span></strong></label>
                                           
                                            <div class="input-group col-md-12">
                                                    <input type="number" class="form-control " name="qty" id="qty"  value="0">
                                                    
                                                  
                                                </div>  

                                                
                                            
                                    </div>

                                    <div class="form-group col-md-6">
                                            <label class="control-label"><strong>Details <span class="text-danger">*</span></strong></label>
                                           
                                            <div class="input-group col-md-12">
                                                  <textarea class="form-control" id="details" name="details"></textarea>
                                                    
                                                  
                                                </div>  

                                                
                                            
                                    </div>

                                     <div class=" form-group col-md-6">
                                             <img src="uploads/nags/<? echo $DesignPic; ?>" width="100%" />

               
            </div>
             <div class=" form-group col-md-6">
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
                                     
                                   
          

                                             <div class="form-group row col-md-12">
                                    <input type="submit" value="Add This +" name="submit"  class="btn btn-success btn-addon m-b-sm">
                                            
                                             </div>
                                             </form>
                                <!-- Show Code Ends -->

      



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
                                                function delete_access(del)
                                                {
                                                    var r = confirm("Are you Sure You want To Delete This user Access From This Shop !");
                                                     if (r == true) {
                                                     window.location.href = "user_add.php?updateid="+del;
                                                    } else {
                                                         txt = "You pressed Cancel!";
                                                    }
                                                }
                                                function show_nag(show)
                                                {
                                                    
                                                     window.location.href = "view_nag.php?id="+show;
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

        <script src="assets/plugins/summernote-master/summernote.min.js"></script>
        <script src="assets/js/pages/table-data.js"></script>
        
    </body>
</html>