<?php
include('connect_to_mysql.php') ;
include('session.php');

$locate = "add_package.php";

// for checking the page if its authenticate for this page or not 
checkPage($locate);
$countNags = 0;
if (isset($_GET['error'])) {
$error = $_GET['error'];

    echo "<script type='text/javascript'>alert('$error!')</script>";

}
$allok = 0;
$result = mysqli_query($con, "SELECT max(id) ii FROM was_nags");
if (mysqli_num_rows($result) > 0) {
    // output data of each row
    while($row = mysqli_fetch_assoc($result)) {
        $max_id= $row['ii'];
        $max_id++;
    }
} 

$showUpdate = false;
if (isset($_GET['updateid'])) {
    $showUpdate=true;
    $targetID = $_GET['updateid'];
    $sql = mysqli_query($con,"SELECT * FROM was_nags WHERE id='$targetID' LIMIT 1");
    $productCount = mysqli_num_rows($sql); // count the output amount
    if ($productCount > 0) {
        while($row = mysqli_fetch_array($sql)){ 
             
             $Uid = $row["id"];
             $Utitle = $row["title"];
             $UDesignNo = $row["design_no"];
             $UMeter = $row["meter"];
             $Utype = $row["type"];
             $UQty = $row["quantity"];
        }
    } else {
        echo "Sorry dude that crap dont exist.";
        exit();
    }
}

if(isset($_GET['updateok']))
{
    if($_POST['title']=="" || $_POST['meter']=="" || $_POST['quantity']=="" || $_POST['design_no']=="" || $_POST['type']=="" )
    {
    header("location: $locate?error=Please Fill All Required Fields "); 
    exit();

    }
    $Etitle = mysqli_real_escape_string($con, $_POST['title']);
    $thisID = mysqli_real_escape_string($con, $_POST['thisID']);
    $EdesignNo = mysqli_real_escape_string($con, $_POST['design_no']);
    $EMeter = mysqli_real_escape_string($con, $_POST['meter']);
    $Etype = mysqli_real_escape_string($con, $_POST['type']);
    $Equantity = mysqli_real_escape_string($con, $_POST['quantity']);

    $date = date('Y-m-d H:i:s');

    $sql = "UPDATE was_nags set title='$Etitle',design_no='$EdesignNo',meter='$EMeter',type='$Etype',quantity='$Equantity',total_qty='$Equantity' where id='$thisID';";
    if ($con->query($sql) === TRUE) {
        header("location: packages.php?show=Updated Successfully ! "); 
        exit();

    } else {
        echo "Error: " . $sql . "<br>" . $con->error;
    }
}else if (isset($_POST['title'])) 
{
    if($_POST['title']=="" )
    {
      header("location: $locate?error=Please Fill All Required Fields "); 
      exit();
    }
    $Title = "";
    $date = date('Y-m-d H:i:s');
    $cntDesignNo = count($_POST['design_no']); 
    if($cntDesignNo==0)
    {
      header("location: $locate?error=Please Fill All Required Fields of Nags "); 
    exit();
    }else
    {
      for ($i=0; $i<$cntDesignNo; $i++) 
      {
        $check =  mysqli_real_escape_string($con,$_POST['design_no'][$i]);
        if($check=="")
        {
          header("location: $locate?error=Please Fill all Design No Fields Correctly "); 
          exit();
        }
      }
    }
    $cntTitle = count($_POST['title']);
    $cntQty = count($_POST['Quantity']);
    $cntMeter = count($_POST['meter']);
    $cntNagType = count($_POST['nag_type']);

    // for adding new account its listed 
    if($Title=="0")
    {
      $Title1 = mysqli_real_escape_string($con, $_POST['title1']);
      if($Title1=="")
      {
        echo " please add Mill Name You forgot to add that ";exit();
      }

      $sql_insertAccount = "INSERT INTO was_accounts (name,total,total_limit,user_id,shop_id,status,type,notes, date_time,mobile) VALUES('$Title1','0','0','$uid','$UShop','open','Company-mill','User Account Created While Adding Slip Package','$date','0')";
      if ($con->query($sql_insertAccount) === TRUE) 
      {
       $Title = mysqli_insert_id($con);
      }else
      {
        echo "Error".$sql."<br/>".$con->error;
        echo "error While inserting new Account NAme ";exit();
      }
    } 
    // for adding new account if its not listed
    $ShopID = $UShop;
  if(isset($Title))
  {
      $name = $Title;
  }else{
      $name = "Package_".$max_id;
  }
  $name = "Package_".$max_id;

  $newname = "null.jpg";
  if(!empty($_FILES["fileToUpload"]["name"])) // yaha sy kam shuru karna hey 
  {
    // Place image in the folder 
    $newname = $name ."_S_".$ShopID.".jpg";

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

      echo "<script type='text/javascript'>alert('File is not an image!')</script>";

          $uploadOk = 0;
      }
    }else
    {
        echo "<script type='text/javascript'>alert('You must have to Upload a Recipt Photo!')</script>";
    }

    // Allow certain file formats
    if($imageFileType != "jpg" && $imageFileType != "png" && $imageFileType != "jpeg"
    && $imageFileType != "gif" ) {

        echo "<script type='text/javascript'>alert('Sorry, only JPG, JPEG, PNG & GIF files are allowed!')</script>";

        $uploadOk = 0;
    }

    if ($uploadOk == 0) 
    {
        echo "<script type='text/javascript'>alert('Sorry, your file was not uploaded!')</script>";
    // if everything is ok, try to upload file
    } else 
    {
   //-------------- for resizing and convert image to jpg
      $path = "uploads/nags/";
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
    }
  }
  // image code ends here


  // for bulk addd
  if ($cntDesignNo > 0  && $cntDesignNo == $cntQty && $cntDesignNo == $cntMeter && $cntDesignNo == $cntNagType ) 
  {
    $insertArr = array();
    for ($i=0; $i<$cntDesignNo; $i++) 
    {
      $title = mysqli_real_escape_string($con,$_POST['title'][$i]);
      $name = mysqli_real_escape_string($con,$_POST['design_no'][$i]);
      $sType = mysqli_real_escape_string($con,$_POST['nag_type'][$i]);
      $sQuantity = mysqli_real_escape_string($con,$_POST['Quantity'][$i]);
      $sMeter = mysqli_real_escape_string($con,$_POST['meter'][$i]);

      $fieldsArr =[ 'name','id'];
      $searchArr =[ "shop_id"=>1 , "id" => $title];
      $objTitle = fetchData("was_accounts", $fieldsArr,$searchArr);
      if(empty($objTitle))
      {
        $millName = "empty";
      }else
      {
        $millName = $objTitle[0]['name'];
      }

      $newnameforDesign = "null.jpg";
      $file = "fileToUpload".$i;
      if(!empty($_FILES[$file]["name"])) // yaha sy kam shuru karna hey 
      {
          // Place image in the folder 
          $newnameforDesign = "nag_".$millName."_" . $name ."_".$sQuantity."_".$sType."_".$sMeter."_Shop".$UShop.".jpg";
          // $newnameforDesign = "nag_".$sType."_" . $name ."_".$max_id."_S_".$UShop.".jpg";

          // Image Upload Code written here 

          $target_dir = "uploads/nags/";
          $target_file = $target_dir . basename($_FILES[$file]["name"]);
          $uploadOk = 1;
          $imageFileType = pathinfo($target_file,PATHINFO_EXTENSION);
          if($check = getimagesize($_FILES[$file]["tmp_name"]))
          {
            if($check !== false) {
                $uploadOk = 1;
            } else {

            echo "<script type='text/javascript'>alert('File is not an image!')</script>";

                $uploadOk = 0;
            }
          }else
          {
              echo "<script type='text/javascript'>alert('You must have to Upload a Recipt Photo!')</script>";
          }

          // Allow certain file formats
          if($imageFileType != "jpg" && $imageFileType != "png" && $imageFileType != "jpeg"
          && $imageFileType != "gif" ) {

              echo "<script type='text/javascript'>alert('Sorry, only JPG, JPEG, PNG & GIF files are allowed!')</script>";

              $uploadOk = 0;
          }

          if ($uploadOk == 0) {
              echo "<script type='text/javascript'>alert('Sorry, your file was not uploaded!')</script>";
          // if everything is ok, try to upload file
          } else {
            $path = "uploads/nags/";
            $img = $_FILES[$file]["tmp_name"];

            $dst = $path . $newnameforDesign;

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

      }// image code ends here
    
      $bulkPrice = mysqli_real_escape_string($con,$_POST['meter'][$i]) * mysqli_real_escape_string($con,$_POST['Quantity'][$i]) ;
      $insertArr[] = "('" . $title . "',
      '" . $uid . "',
      '" . $ShopID . "',
      '" . mysqli_real_escape_string($con,$_POST['design_no'][$i]) . "',
      '0',
      '$title',
      '" . mysqli_real_escape_string($con,$_POST['meter'][$i]) . "',
      '" . mysqli_real_escape_string($con,$_POST['nag_type'][$i]) . "',
      '" . mysqli_real_escape_string($con,$_POST['Quantity'][$i]) . "',
      '" . mysqli_real_escape_string($con,$_POST['Quantity'][$i]) . "',
      '" . $bulkPrice . "',
      '" . $newname . "',
      '" . $newnameforDesign . "',
      '" . $date . "',
      ' ')";
      $countNags++;
    }

    $sql = "INSERT INTO was_nags (title,user_id,shop_id, design_no,new_designid, mill_name, meter, type, quantity,total_qty , price, receipt_photo,design_pic , date_time,qty_details) VALUES " . implode(", ", $insertArr);
    mysqli_query($con,$sql) or trigger_error("Insert failed: " . mysqli_error($con));

  }

  $submitId = mysqli_insert_id($con);
  $notificationSubject = "Add ".$countNags."Nags Via Package #".$Title." Added Waiting for Approval";
  $sql2 = "INSERT INTO was_notification (subject, activity_type, source_id, parent, date_time, status,shop_id) VALUES('$notificationSubject','oldnag_details','$Title','$uid','$date','unread','$ShopID')";
  
  if ($con->query($sql2) === TRUE) 
  {
   header("location: packages.php?show=Added Successfully ! "); 
  }else 
  {
   echo "Error: " . $sql2 . "<br>" . $con->error;
  }
}

  $comp_list = "<option value=''> Select Company </option>";
  $sql_comp = mysqli_query($con, "SELECT * FROM was_accounts where type='Company-mill' AND shop_id='$UShop'  ORDER BY date_time desc");
  $productCount = mysqli_num_rows($sql_comp); // count the output amount
  if ($productCount > 0) 
  {
      while($row = mysqli_fetch_array($sql_comp)){ 
               $id = $row["id"];
               $Name = $row["name"];
               $comp_list .= "  <option value='$id'> $Name  </option>
            
                ";
      }
  } else {
     
  $comp_list = "<option value=''> No Company In DataBase </option>";
  }

include('header.php');
?>
<style type="text/css">
  .form-control1{
    height: 34px;
    width: 100%;
    background: #fff;
    border-radius: 0;
    border: 1px solid #dce1e4;
    box-shadow: none!important;
    font-size: 13px;
    padding: 6px 10px!important;
    transition: all .2s ease-in-out;
  }.form-group{
    padding: 0px !important;
  }
  #divHolders{
    height: 33px;
  }
</style>
<!-- MODAL CUSTOMER START -->
<div id="myModalCustomer" class="modal fade" role="dialog" style="margin-top: 5%;">
  <div class="modal-dialog modal-lg">

    <!-- Modal content-->
    <div class="modal-content" style="height: 354px;">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal">&times;</button>
        <h4 class="modal-title">Add Supplier </h4>
      </div>
      <div class="modal-body">
        <div class="well well-sm col-md-12" id="divHolders">
          <div class="form-group col-md-12">
            <label for="exampleInputEmail1" class="control-label"><strong>Existing Supplier<span class="text-danger">*</span></strong></label>
            <select class="js-states form-control" tabindex="-1" style=" width: 100%" id="esupplier" name="esupplier" onchange="check_customer()">
              <optgroup label="All Companies">
                <?php echo $comp_list; ?>
              </optgroup>
            </select>
          </div>

          <div class="form-group col-md-12">
            <label for="exampleInputEmail1" class="control-label"><strong>or <br/><br/>New Supplier <span class="text-danger">If Company is New *</span></strong></label>
            <input type="text"  class="form-control" name="sup_name" id="sup_name" placeholder="Enter New Supplier Name">
            
            <button onclick="submitSupplierinfo();" class="btn btn-danger ">Register</button>         


          </div>


        </div>
      </div>
      
    </div>

  </div>
</div>
<!-- MODAL CUSTOMER ENDS -->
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
            <h4 class="panel-title">Add New Nag/Package </h4>
          </div>


          <? if($showUpdate)
          {?>
           <div id="form1" class="panel-body visible ">
            <form id="form" name="entry1_form" action="<? echo $locate."?updateok=yes"; ?>" method="post" enctype="multipart/form-data">

              <div class="form-group col-md-6">
                <label class="control-label"><strong>Title<span class="text-danger">*</span></strong></label>
                <input type="text" class="form-control m-b-sm" id="title" name="title" value="<? echo $Utitle; ?>" readonly>
              </div>

              <div class="form-group col-md-3">
                <label for="exampleInputEmail1" class="control-label"><strong>Title<span class="text-danger">*</span></strong></label>
                <select class="js-states form-control" tabindex="-1" style="width: 100%" id="title" name="title"  >
                  <optgroup label="All Companies">
                    <option value="$Utitle"><? echo $Utitle; ?></option>
                    <?php echo $comp_list; ?>
                  </optgroup>


                </select>
              </div>



              <div class="form-group col-md-6">
                <label class="control-label"><strong>Design No #<span class="text-danger">*</span></strong></label>
                <input type="text" class="form-control m-b-sm" id="design_no" name="design_no" value="<? echo $UDesignNo; ?>">
              </div>

              <div class="form-group col-md-4">
                <label class="control-label"><strong>Type<span class="text-danger">*</span></strong></label>
                <select name="type" class="form-control">
                 <option value="<? echo $Utype; ?>"><? echo $Utype; ?></option>
                 <option value="Kurta">-Kurta</option>
                 <option value="Three-Peiece">-Three-Peiece</option>
               </select>
             </div>

             <div class="form-group col-md-4">
              <label class="control-label"><strong>Meter <span class="text-danger">*</span></strong></label>
              <input type="text" class="form-control m-b-sm" id="meter" name="meter" value="<? echo $UMeter; ?>">
            </div>

            <div class="form-group col-md-4">
              <label class="control-label"><strong> Quantity <span class="text-danger">*</span></strong></label>
              <input type="number" class="form-control m-b-sm" id="quantity" name="quantity" value="<? echo $UQty; ?>">
            </div>


            <input class="hidden" type="text" name="thisID" value="<? echo $_GET['updateid']; ?>">


            <div class="form-group">
              <input type="submit" value="Update This +" name="submit"  class="btn btn-success btn-addon m-b-sm " id="btnsbm" onclick="btnsubmt()">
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
       <?//else part
       }else
       { ?>
       <div id="form1" class="panel-body visible ">
        <form  id="formPost" onSubmit="return btnsubmt();" name="entry1_form" action="<? echo $locate; ?>" method="post" enctype="multipart/form-data">
         <!-- this is from where all fields come from JS -->
         <div id="supplier_area" class="col-md-12 text-center" style="margin-bottom: 22px;">
          <div class="text-danger"> 
              <input type="text" name="title" id="SupplierInput" value="0" hidden />  
              <input type="text" name="titleName" id="SupplierInputName" value="0" hidden />  
          </div>
             <button type="button" class="btn btn-danger btn-lg " data-toggle="modal" data-target="#myModalCustomer" id="SupplierShow"> Select Supplier </button>   

         </div>


         
        <div class="form-group col-md-6 hide">
          <label for="exampleInputEmail1" class="control-label"><strong>New Title <span class="text-danger">If Company is New *</span></strong></label>
          <input type="text" name="title1" class="form-control" id="title1" placeholder="Enter New Mill Name">

        </div>
        <div class="well well-sm col-md-5">
          <div class="form-group col-md-6 hide">
            <label for="exampleInputEmail1" class="control-label"><strong>Title<span class="text-danger">*</span></strong></label>
            <select class="js-states form-control" tabindex="-1" style=" width: 100%" id="title" name="title"  >
              <optgroup label="All Companies">
                <?php echo $comp_list; ?>
              </optgroup>


            </select>
          </div>
          <div class="col-md-12">
                <label class="control-label ">Number of Nags: (max. 10)</label>
               <input type="number" class="form-control" id="member" name="member" value="0">
          </div>

     
         <div class="col-md-12">
           <input type="button" value="Show Fields" id="filldetails"  class="btn btn-success btn-addon m-b-sm" onclick="addFields()">
           <input type="button" value="-" id="filldetails1"  class="btn btn-danger btn-addon m-b-sm" onclick="removeFields()">
         </div>
       </div>

       <div id="container" class="col-md-12 well well-sm">
         <div class="col-md-2"><strong>Mill Name</strong></div>
         <div class="col-md-2"><strong>Design No</strong></div>
         <div class="col-md-2"><strong>Quantity</strong></div>
         <div class="col-md-2"><strong>Meter</strong></div>
         <div class="col-md-2"><strong>Type</strong></div>
         <div class="col-md-2"><strong>Photo</strong></div>
       </div>
       <div class="row"></div>

       <div class="input-group form-group col-md-5">
        <label for="slipPhoto" class="control-label"><strong>Slip Photo</strong></label>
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
        <input type="submit" value="Add This +" name="submit"  class="btn btn-success btn-addon m-b-sm " id="btnsbm" >
        <script type="text/javascript">
          function btnsubmt()
          {
            isOk = true;
            $('.req').each(function(){
              if($(this).val() == "" || $(this).val() == undefined)
              {
                isOk = false;
                $(this).focus();
              }
            });
            if(!isOk)
            {
              alert("Please Fill All Required Fields");return(false);
            }
             var btnsbm = document.getElementById("btnsbm");
             btnsbm.className = "btn btn-success btn-addon m-b-sm disabled";
              return(true);
           }
       </script>
     </div>
   </form>
 </div>
<? }?>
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


<script type="text/javascript">
  function submitSupplierinfo()
  {
    var SupplierName = document.getElementById("sup_name").value;
    var UpdateDesignNo = SupplierName.replace(/ /g, '-');
     SupplierName = UpdateDesignNo;
     
    var accountType = 'Company-mill';

    if(SupplierName == "")
    {
      alert('Please Re Check Your Supplier Fields Dont Let Them Empty :) ');
    }else
    {
      $.ajax({
                data: 'name='+SupplierName+'&type='+accountType,
                url: 'add_supplier_ajax.php',
                method: 'GET', // or 
                success: function(msg) {
                    if(msg!='error')
                    { 
                      check_customer1(msg,SupplierName); 

                    }else
                    {
                      alert(msg+"Sorry Theres something Happened We Can Let You add Supplier . Contact The Developer Please !");
                    }
                }
            }); 
    }

  }
  function check_customer()
  {
    var Supplier = document.getElementById("esupplier");
    var InputSupplier = document.getElementById("SupplierInput");
    var InputSupplierName = document.getElementById("SupplierInputName");
    var ShowSupplier = document.getElementById("SupplierShow");
    var SupplierId = Supplier.options[Supplier.selectedIndex].value; 
    var SupplierName = Supplier.options[Supplier.selectedIndex].text; 
     InputSupplier.value = SupplierId;
     InputSupplierName.value = SupplierName;
     $("#title").val(SupplierId).change();
    InputSupplier.name = "title";
     ShowSupplier.innerHTML= "Existing Supplier : "+SupplierName;
     $('#myModalCustomer').modal('hide');
     ShowSupplier.className = "btn btn-success btn-lg   ";


  }
  function check_customer1(id,name)
  {
    var ShowSupplier = document.getElementById("SupplierShow");
    var InputSupplierName = document.getElementById("SupplierInputName");
    var InputSupplier = document.getElementById("SupplierInput");
    InputSupplier.value = id;
    InputSupplierName.value = name;
    InputSupplier.name = "title1";
     ShowSupplier.innerHTML= "New Supplier : "+name;
     extraOption = "<option value='"+id+"'>"+name+" New Added</option>"+$("#title").html();
     $("#title").html(extraOption);
     $("#title").val(id).change();
     $('#myModalCustomer').modal('hide');

  }
 function removeFields()
 {
  var container = document.getElementById("container");
            // Clear previous contents of the container

            container.removeChild(container.lastChild);

          }
          var count=0;

          function addFields(){
            // Number of inputs to create well well-sm
            var number = document.getElementById("member").value;
            // Container <div> where dynamic content will be placed
            var container = document.getElementById("container");
            // Clear previous contents of the container
            // while (container.hasChildNodes()) {
            //     container.removeChild(container.lastChild);
            // }
            for (i=0;i<number;i++){
              // create a div for Design No
              var divHolders = document.createElement("div");
              divHolders.setAttribute('class', '  col-md-12'); 
              divHolders.setAttribute('id', 'divHolders'); 

              // create a div for Company
              var divDesignNo = document.createElement("div");
              divDesignNo.setAttribute('class', 'form-group col-md-2'); 
              divDesignNo.setAttribute('id', 'divCompany'); 

              // Append a node with a random text
               
                var input = document.createElement("select");
                input.setAttribute('class', 'form-control1 req'); 
                input.setAttribute('title', 'Company'); 
               
                input.name = "title[]"; 
                if($("#title option:selected").val() == "")
                {
                  alert("Please Select Company");return(false);
                }
                titleHTML = "<option value='"+$("#title option:selected").val()+"' > "+$("#title option:selected").text()+" </option>";
                allCompanies = $("#title").html();
                titleHTML += allCompanies;
                input.innerHTML = titleHTML;

                divDesignNo.appendChild(input);

                divHolders.appendChild(divDesignNo);

              // create a div for Design No
              var divDesignNo = document.createElement("div");
              divDesignNo.setAttribute('class', 'form-group col-md-2'); 
              divDesignNo.setAttribute('id', 'divDesignNo'); 

        
                // Create an <input> element, set its type and name attributes 
                var input = document.createElement("input");
                input.setAttribute('class', 'form-control1 req'); 
                input.setAttribute('title', 'Design No'); 
                input.type = "text";
                input.name = "design_no[]";
                input.placeholder = "Ex : D-232";
                divDesignNo.appendChild(input);

                divHolders.appendChild(divDesignNo);



              // create div for Quanitity 
              var divQty = document.createElement("div");
              divQty.setAttribute('class', 'form-group col-md-2'); 
              divQty.setAttribute('id', 'divQty'); 

              // Append a node with a random text 
        
                // Create an <input> element, set its type and name attributes
                var input = document.createElement("input");
                input.setAttribute('class', 'form-control1 req'); 
                input.setAttribute('title', 'Quanitity'); 
                input.type = "number";
                input.name = "Quantity[]";
                input.placeholder = "Quantity";
                divQty.appendChild(input);
                
                divHolders.appendChild(divQty);
                

              // create div for Meter 
              var divMeter = document.createElement("div");
              divMeter.setAttribute('class', 'form-group col-md-2'); 
              divMeter.setAttribute('id', 'divMeter'); 
              // Append a node with a random text
              
                // Create an <input> element, set its type and name attributes 
                var input = document.createElement("input");
                input.setAttribute('class', 'form-control1 req'); 
                input.setAttribute('title', 'Meter'); 
                input.setAttribute('step', 'any'); 
                input.type = "number";
                input.name = "meter[]";
                input.placeholder = "meter";
                divMeter.appendChild(input);
                
                divHolders.appendChild(divMeter);
                

              // create div for Type 
              var divType = document.createElement("div");
              divType.setAttribute('class', 'form-group col-md-2'); 
              divType.setAttribute('id', 'divType'); 
              // Append a node with a random text
            
                // Create an <input> element, set its type and name attributes 
                var input = document.createElement("select");
                input.setAttribute('class', 'form-control1 req'); 
                input.setAttribute('title', 'Type'); 
                input.type = "text";
                input.name = "nag_type[]";
                var opt = document.createElement('option');
                opt.value = "Kurta";
                opt.innerHTML = "Kurta";
                input.appendChild(opt);
                divType.appendChild(input);

                var opt = document.createElement('option');
                opt.value = "Three-Peiece";
                opt.innerHTML = "3 Piece";
                input.appendChild(opt);
                divType.appendChild(input);
                
                divHolders.appendChild(divType);

                // create div for Meter 
                var divMeter = document.createElement("div");
                divMeter.setAttribute('class', 'form-group col-md-2'); 
                divMeter.setAttribute('id', 'divPhoto'); 
              // Append a node with a random text
              
                // Create an <input> element, set its type and name attributes 
                var input = document.createElement("input");
                input.setAttribute('class', 'form-control1'); 
                input.type = "file";
                input.name = "fileToUpload"+count;
                input.id = "fileToUpload"+count;
                divMeter.appendChild(input);
                
                divHolders.appendChild(divMeter);
                


                container.appendChild(divHolders);
                count++;
                

                //////////////


                //adding all div 
                // Append a line break 
                container.appendChild(document.createElement("hr"));
              }
            }

          </script>
        </body>

        </html>