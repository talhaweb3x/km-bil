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
$GetShowType = $_GET['showt'];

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
             $SAccountId = $row["mill_name"];
            
             $OrignialQty = $row["total_qty"];

             if($sType=="Kurta")
             {
              $sType='kurta';
             }else
             {
              $sType='3piece';
             }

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
    $locate = "nag_shortage.php?id=$Getid&showt=".$GetShowType."&error=".$text."- Please Fill All Required Fields";

    header("location: $locate"); 
    exit();
    }

//


    ///
    $EshortageQTY = mysqli_real_escape_string($con, $_POST['qty']);
    $SAccountId = mysqli_real_escape_string($con, $_POST['mill_id']);
    $ENagtype = mysqli_real_escape_string($con, $_POST['nag_type']);
    $EDetails = mysqli_real_escape_string($con, $_POST['details']);
    $sDesignNo = $DesignNo;
    $date = date('Y-m-d H:i:s');

    $LeftQty = $qty - $EshortageQTY;
    if($LeftQty<=$OrignialQty)
    {
        $LeftOrignalQty = $LeftQty;
    }else
    {
        $LeftOrignalQty = $qty;

    }

if($GetShowType=="nags")
{
$sqlUpdateQty = "UPDATE was_package set quantity='$LeftQty' where id='$id' and shop_id='$UShop'";
}else 
{
$sqlUpdateQty = "UPDATE was_read_package set quantity='$LeftQty' where id='$id' and shop_id='$UShop'";
} 
if($con->query($sqlUpdateQty)===true){
  /////////////////////////////////////////////////////
    if($GetShowType=="nags")
{
  // for adding details of shortage in accounts 

                                $Adetails = "<p id='shortage' class='text-danger'>$EshortageQTY $ENagtype Pieces Shortage From Design # :<a href='show.php?id=$Getid&showt=nags' target='_blank'> $sDesignNo </a>  Mill (mill Ky Naam ) - Ready Shortage Add  From Nag</p>";
                                $Adetails = mysqli_real_escape_string($con,$Adetails);
                                $sql_update = "INSERT INTO was_account_details (account_id,name,details,pageno,amount,type,balance, user_id, shop_id, date_time) VALUES('$SAccountId','$SAccountId','$Adetails','0','$EshortageQTY','cr','0','$uid','$UShop','$date')";
                               // for adding in wapsi nag
                                if($con->query($sql_update)===true){
                                  
                                   $sql_wapsinag = "INSERT INTO was_wapsi_nags (design_no,details,d_type,design_id,qty,send_to,slip_id,shop_id,user_id, type, status,wapsi_type, date_time) VALUES('$sDesignNo','$Adetails','Mill','$Getid','$EshortageQTY','$SAccountId','0','$UShop','$uid','mill','active','$ENagtype','$date')";
                                }else{
                                  echo "Theres something error in Adding shortage please contact Developer";exit();

                                }
                               // for adding in wapsi nag


     $nameForNagSubject = $EshortageQTY." Pieces Shortage Emb Nag";
}else 
{
    $Adetails = "<p id='shortage' class='text-danger'>$EshortageQTY $ENagtype Pieces Shortage From Design # :<a href='show.php?id=$Getid&showt=nags' target='_blank'> $sDesignNo </a>  Mill (mill Ky Naam ) - Ready Shortage Add  From Packing Nag</p>";
                                $Adetails = mysqli_real_escape_string($con,$Adetails);
                                $sql_update = "INSERT INTO was_account_details (account_id,name,details,pageno,amount,type,balance, user_id, shop_id, date_time) VALUES('$SAccountId','$SAccountId','$Adetails','0','$EshortageQTY','cr','0','$uid','$UShop','$date')";
                         

                               // for adding in wapsi nag
                                if($con->query($sql_update)===true){

                                   $sql_wapsinag = "INSERT INTO was_wapsi_nags (design_no,details,d_type,design_id,qty,send_to,slip_id,shop_id,user_id, type, status,wapsi_type, date_time) VALUES('$sDesignNo','$Adetails','Mill','$Getid','$EshortageQTY','$SAccountId','0','$UShop','$uid','mill','active','$ENagtype','$date')";
                                }else{

                                  echo "Theres something error in Adding shortage please contact Developer";exit();
                                }

                               
                               // for adding in wapsi nag

     $nameForNagSubject = $EshortageQTY." Pieces Shortage  Packing Nag"; 
}
}// qty update wala

 if($con->query($sql_wapsinag)===true){



    $nameForNagdetails = $EshortageQTY." Pieces Shortage  Nag  <br/> Added By : ".$uFullName."<br/>Date - ".$date;
    $sqlstory= "INSERT INTO nag_story (nag_id, subject, details, quantity, type, left_qty,shop_id,user_id,date_time) VALUES('$Getid','$nameForNagSubject','$nameForNagdetails','$EshortageQTY','Shortage','$LeftOrignalQty','$UShop','$uid','$date')";

                        if($con->query($sqlstory)===true){
                          //$GetSlipId
                           if($GetShowType=="nags")
                           {
                                header("location: nags.php?filter=notready&show=Shortage  Added Succesfully !"); 
                                             exit();
                           }else 
                           {
                             header("location: nags.php?filter=ready&show=Shortage Added Succesfully !"); 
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
    echo "what ?";
    exit();

}


include('header.php');
?>

            
            <div class="page-inner">
                <div class="page-title">
                    <h3>Shortage</h3>
                    <div class="page-breadcrumb">
                       
                    </div>
                </div>
                <div id="main-wrapper">
                    <div class="row">
                    <div class="col-md-12">
                            <div class="panel panel-white">
                                <div class="panel-heading">
                                    <h4 class="panel-title">Shortage of Nag  <a href="show.php?id=<? echo $Getid;?>">  Id :<? echo $Getid;?></a></h4>
                                </div>
                                <div class="panel-body">
                                <!-- Show Code Start -->
<div class="col-md-12">
                                   </div>
                                   
                                  <form name="entry1_form" action="nag_shortage.php?id=<? echo $Getid; ?>&showt=<? echo $GetShowType; ?>&update=yes" method="post" enctype="multipart/form-data">
                                   <!-- this is from where all fields come from JS -->
                                     <div class="form-group col-md-6">
                                            <label class="control-label"><strong>Nag Design # <span class="text-danger">*</span></strong></label>
                                           
                                             <div class="input-group  col-md-12">
                                                    <input type="text" class="form-control" value="<? echo $DesignNo; ?>" readonly>
                                                  
                                                </div>  

                                                
                                            
                                    </div>

                                    <div class="form-group col-md-6">
                                            <label class="control-label"><strong>Current Quantity <span class="text-danger">*</span></strong></label>
                                           
                                            <div class="input-group col-md-12">
                                                    <input type="number" class="form-control "  min='0' value="<? echo $qty; ?>" readonly="">
                                                    
                                                  
                                                </div>  

                                                
                                            
                                    </div>

                                    <div class="form-group col-md-6">
                                            <label class="control-label"><strong>Shotage Qty <span class="text-danger">Shortage will Goes To Mill*</span></strong></label>
                                           
                                            <div class="input-group col-md-12">
                                                    <input type="number" class="form-control " name="qty" id="qty" min='0' value="0">
                                                    
                                                  
                                                </div>  

                                                
                                            
                                    </div>
                                     <div class="form-group col-md-6">
                                            <label class="control-label"><strong>Nag Type <span class="text-danger">*</span></strong></label>
                                           
                                            <div class="input-group col-md-12">
                                                    <input type="text" class="form-control " name="nag_type" id="nag_type" value="<? echo $sType; ?>" readonly>
                                                    
                                                  
                                                </div>  

                                                
                                            
                                    </div>

                                    <div class="form-group col-md-6 hidden">
                                            <label class="control-label"><strong>Nag Type <span class="text-danger">*</span></strong></label>
                                           
                                            <div class="input-group col-md-12">
                                                    <input type="text" class="form-control " name="mill_id" id="mill_id" value="<? echo $SAccountId; ?>" readonly>
                                                    
                                                  
                                                </div>  

                                                
                                            
                                    </div>

                                    <div class="form-group col-md-6">
                                            <label class="control-label"><strong>Details <span class="text-danger">*</span></strong></label>
                                           
                                            <div class="input-group col-md-12">
                                                  <textarea class="form-control" id="details" name="details">Shortage From Mill</textarea>
                                                    
                                                  
                                                </div>  

                                                
                                            
                                    </div>


                                     <div class=" form-group col-md-6">
                                             <img src="uploads/nags/<? echo $DesignPic; ?>" width="50%" />

               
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