<?php
include('connect_to_mysql.php') ;
include('session.php');

$locate = "add_product.php";

// for checking the page if its authenticate for this page or not 
checkPage($locate);


if (isset($_GET['error'])) {
$error = $_GET['error'];
    echo "<script type='text/javascript'>alert('$error!')</script>";

}
// ?actionid=" +id+"&type=papproved

$result = mysqli_query($con, "SELECT max(id) ii FROM was_product");
if (mysqli_num_rows($result) > 0) {
    // output data of each row
    while($row = mysqli_fetch_assoc($result)) {
             $SerialNo= $row['ii'];
             $SerialNo++;
    }
}


if (isset($_POST['newSerialNo'])) {
    
    if($_POST['meter']=="" || $_POST['newSerialNo']=="" || $_POST['price']=="" || $_POST['quantity']=="" || $_POST['type']=="")
    {
    $locate = $locate."?error=Please Fill All Required Fields";

    header("location: $locate"); 
    exit();
    }

    $bulkCode = "BCD".RandomId();

    for($i=0;$i<count($_POST['newSerialNo']);$i++)
    {
        $EDesignNo = 0;
        $EnewSerialNo = mysqli_real_escape_string($con, $_POST['newSerialNo'][$i]);
        $EPrice = mysqli_real_escape_string($con, $_POST['price'][$i]);
        $EMeter = mysqli_real_escape_string($con, $_POST['meter'][$i]);
        $EQuantity = mysqli_real_escape_string($con, $_POST['quantity'][$i]);
        $EShop = mysqli_real_escape_string($con, $_POST['shop_id'][$i]);
        $Enotes = mysqli_real_escape_string($con, $_POST['notes'][$i]);
        $ENagType = mysqli_real_escape_string($con, $_POST['type'][$i]);
        $Ecost_price = mysqli_real_escape_string($con, $_POST['cost_price'][$i]);

        $EShopArray = explode(" ",$EShop);
        // $EShopId = $EShopArray[0];
        $EShopId = $EShop;
        // $EShopName = $EShopArray[1];
        $EShopName = "";
        $date = date('Y-m-d H:i:s');
       
          
        $EnewSerialNo = $EnewSerialNo;

        $newname = "null.jpg";
        if(!empty($_FILES["fileToUpload"][$i]["name"])) // yaha sy kam shuru karna hey 
        {
            // Place image in the folder 
            $newname = "product_".$ENagType."_" . $EnewSerialNo ."_pid-".$SerialNo."_S_".$UShop.".jpg";

            // Image Upload Code written here 
            $target_dir = "uploads/products/";
            $target_file = $target_dir . basename($_FILES["fileToUpload"][$i]["name"]);
            $uploadOk = 1;
            $imageFileType = pathinfo($target_file,PATHINFO_EXTENSION);
            if($check = getimagesize($_FILES["fileToUpload"][$i]["tmp_name"]))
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
          $path = "uploads/products/";
          $img = $_FILES["fileToUpload"][$i]["tmp_name"];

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
        $insertArr[] = "('" . $EnewSerialNo . "',
              '" . $EDesignNo . "',
              '" . $EPrice . "',
              '" . $Ecost_price . "',
              '" . $ENagType . "',
              '" . $EQuantity . "',
              '" . $EQuantity."',
              '0',
              '" . $newname . "',
              '" . $UShop . "',
              '" . $uid . "',
              '" . $Enotes . "',
              '" . $EMeter . "', 
              '" . $bulkCode . "',
              '" . $date . "')";
        
        
    }//forloop ends 
    $sql = "INSERT INTO was_product (design_no,old_designid, price,cost_price,type,quantity, orig_qty , shortage_qty, design_pic, shop_id, user_id, notes,meter,bulk_code , date_time) VALUES " . implode(", ", $insertArr);
    if ($con->query($sql) === TRUE) 
      {

        //for notification 
        $submitId = mysqli_insert_id($con);
        $notificationSubject = count($_POST['newSerialNo'])." Ready Made Products Added BulkCode".$bulkCode;
        if($EShopId == $UShop)
        {
          $sql2 = "INSERT INTO was_notification (subject, activity_type, source_id, parent, date_time, status,shop_id) VALUES('$notificationSubject','product','$submitId','$uid','$date','unread','1'),('$notificationSubject','product','$submitId','$uid','$date','unread','$UShop')";

        }else{
          $sql2 = "INSERT INTO was_notification (subject, activity_type, source_id, parent, date_time, status,shop_id) VALUES('$notificationSubject','product','$submitId','$uid','$date','unread','$UShop'),('$notificationSubject','product','$submitId','$uid','$date','unread','$UShop')";
        }
      
        if ($con->query($sql2) === TRUE) 
        {
           ///////////// for making a story about nag 

          $nameForNagSubject =count($_POST['newSerialNo'])." Ready Made Products Added BulkCode".$bulkCode;
          $nameForNagdetails = count($_POST['newSerialNo'])." Ready Made Products Added BulkCode".$bulkCode."<br/>   Added By : ".$uFullName."<br/>Date - ".$date;
          $sqlstory= "INSERT INTO product_story (nag_id, subject, details, quantity, type, left_qty,shop_id,user_id,date_time) VALUES('$submitId','$nameForNagSubject','$nameForNagdetails','$EQuantity','New Ready Made Product Add','$EQuantity','$UShop','$uid','$date')";

                if($con->query($sqlstory)===true){
                  //$GetSlipId
                   header("location: products.php?recievestatus=ok&actionid=&type=papproved"); 
                                    exit();
                 }else
                 {
                    echo "Error: " . $sqlstory . "<br>" . $con->error;
                  }
                   

               
        }else {
             echo "Error: " . $sql2 . "<br>" . $con->error;
        }
      } else 
      {
          echo "Error: " . $sql . "<br>" . $con->error;
      }
}


$shop_list = "";
    $sql_shop = mysqli_query($con, "SELECT * FROM was_shops where id='$UShop' ORDER BY date_time desc");
 
  $productCount = mysqli_num_rows($sql_shop); // count the output amount
if ($productCount > 0) {
    while($row = mysqli_fetch_array($sql_shop)){ 
             $id = $row["id"];
             $ShopName = $row["name"];
             $shop_list .= "  <option value='$id $ShopName'>$ShopName </option> ";
    }
} else {
    $shop_list = "You have no Shop in List";
}
include("header.php");


?>

<div class="page-inner">
  <div class="page-title">
    <h3>Nag To Product Details</h3>
    <div class="page-breadcrumb">

    </div>
  </div>
  <div id="main-wrapper">
    <div class="row">
      <div class="col-md-12">
        <div class="panel panel-white">
          <div class="panel-heading clearfix">
            <h4 class="panel-title">Enter Details for Product  </h4>
          </div>
          <form name="productForm" id="productForm" action="<? echo $locate; ?>" method="post" enctype="multipart/form-data">
          <!-- For BULK PRODCUT ADD -->
          <div class="panel-body visible">
            <div class="form-group col-md-2">
                <label class="control-label"><strong>New Serial #<span class="text-danger">*</span></strong> <span class="text-info"></span></label>
                <input type="text" id="newSerialNo" name="newSerialNo" placeholder="Example ( Krisma-1 , Khaadi-2) " class="form-control" required>
            </div>
            <div class="form-group col-md-2">
                <label class="control-label"><strong>Price<span class="text-danger">*</span></strong></label>
                <input type="number" id="price" name="price" placeholder="example ( 12.00 )" class="form-control" required>
            </div>
            <div class="form-group col-md-2">
               <label class="control-label"><strong>Meter<span class="text-danger">*</span></strong></label>
                <input type="number" id="meter" name="meter" placeholder="Enter Meter" placeholder="Enter Meter" class="form-control" required>
            </div>
            <div class="form-group col-md-2">
                <label class="control-label"><strong>Quantity<span class="text-danger">*</span></strong></label>
                <input type="number" id="quantity" name="quantity" placeholder="Enter Quantity" class="form-control" required>
            </div>
            <div class="form-group col-md-2">
                <label class="control-label"><strong>Type <span class="text-danger">*</span></strong> <span class="text-info">(Type of This Product)</span> </strong></label>
                <input type="text" id="type" name="type" placeholder="Example( Kurti, Kurti Classic , Three Piece)" class="form-control" required>
            </div>
            <div class="form-group col-md-2">
               <label class="control-label"><strong>Cost Price <span class="text-danger">*</span></strong> </strong></label>

                <input type="number" id="cost_price" name="cost_price" value="0" class="form-control" required>
            </div>
            <div class="form-group col-md-3">
                <label class="control-label"><strong>Note</strong></label>

                <textarea class="form-control" name="notes" id="notes" required></textarea>
            </div>
            <div class="form-group col-md-3">
                <label for="slipPhoto" class="control-label"><strong>Design Photo</strong></label>
                <br/>
                <input type="file" name="fileToUpload" id="fileToUpload"    class="col-md-12" />
            </div>
            <div class="form-group col-md-3">
                <label class="control-label"><strong>Shop <span class="text-danger">*</span></strong> <span class="text-info">(Which Shop you want to Add this product)</span> </strong></label>
                <select name="shop_id" class="form-control" required>
                  <? echo $shop_list; ?>
                </select>
            </div>
            <div class="form-group col-md-3">
              <br/>
              <br/>
                <button class="btn btn-md btn-info col-md-12" type="button" onclick="AddThis();">ADD THIS</button>
            </div>
             <div class="col-md-12">
             <input type="submit" value="Approve" name="submit"  class="btn btn-success col-md-12 btn-addon m-b-sm " id="btnsbm" onclick="btnsubmt()">
          </div>
          </div>
         
 
          <!-- For BULK PRODCUT ADD -->
          <div id="form1" class="panel-body visible">
            <div class="col-md-12" id="productArea"> 
              <div class="col-md-12 well well-sm">
                <div class="col-md-1"><b>Action</b></div> 
                <div class="col-md-2"><b>Serial#</b></div> 
                <div class="col-md-1"><b>Price </b></div> 
                <div class="col-md-1"><b>Meter </b></div> 
                <div class="col-md-2"><b>Qty</b></div> 
                <div class="col-md-2"><b>Type </b></div> 
                <div class="col-md-1"><b>Cost Price</b></div> 
                <div class="col-md-2"><b>Image</b></div> 
              </div>
            </div>

               
           </form>
         </div>


       </div>
     </div>

   </div>

<script type="text/javascript">
function btnsubmt()
{

 var btnsbm = document.getElementById("btnsbm");
 btnsbm.className = "btn btn-success btn-addon m-b-sm disabled";

}
 var row = 0;
           
            function AddThis()
            {
              row++;
              htmlOutput = "";
                  IsOk = true;
              htmlOutput +='<div class="col-md-12 product_row_'+row+'">';
              htmlOutput +='<div class="col-md-1"><button type="button" class="  btn-danger" onclick="removeThis('+row+')">X '+row+'</button></div> ';
              var fieldsArr = ['price','qty','meter','cost_price'];
              $("#productForm input[required]").each(function(){
                if($(this).val() == "" || $(this).val() == "0")
                {
                  IsOk = false;
                }
                if(fieldsArr.includes($(this).attr("id")))
                {
                  var classType = "col-md-1";
                }else{
                  var classType = "col-md-2";

                }
                rowHTML = "";
                customStyle = "";
                if($(this).attr("id") == "newSerialNo")
                {
                  rowHTML = row;
                }

                  htmlOutput +=' <input class="'+classType+'" style="'+customStyle+'" type="'+$(this).attr("type")+'" name="'+$(this).attr("name")+'[]" title="'+$(this).attr("name")+'" value='+$(this).val()+'>';

              });
               var file = $("#fileToUpload").clone();
                file.attr("name","fileToUpload[]");
               htmlOutput += ' <div class="col-md-2"> <span class="" id="file_'+row+'"></span></div>';
              htmlOutput +='</div>';
              if(IsOk)
              {
                $("#productArea").append(htmlOutput);
                $("#file_"+row).append(file);
              }else
              {
                alert("please Fill all Required Fields");return(false);
              }
              
            }
             function removeThis(rowNo)
            {
              $(".product_row_"+rowNo).remove();
            }
</script>   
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

</body>
</html>