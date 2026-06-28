<?php
include('connect_to_mysql.php') ;
include('session.php');

$locate = "add_package.php";

// for checking the page if its authenticate for this page or not 
checkPage($locate);
$locate = "add_mill_voucher.php";
 
$countNags = 0;
$UpdateNew = false;

if (isset($_GET['error'])) {
$error = $_GET['error'];

    echo "<script type='text/javascript'>alert('$error!')</script>";

}
             $ProductList = "";
 $sql = mysqli_query($con,"SELECT * FROM was_nags WHERE package_status='ready'"); 
    $productCount = mysqli_num_rows($sql); // count the output amount
    if ($productCount > 0) {
        while($row = mysqli_fetch_array($sql)){ 
             
             $Cid = $row["id"];
             $cName = $row["id"]; 
             $CCode = $row["id"]; 
             $CDetails = $row["id"]; 
             $CRetailPrice = $row["price"]; 
             $CCostPrice = $row["price"]; 
             $CQty = $row["quantity"]; 
 
             $ProductList .= "<option value='$CQty $CCode $CCostPrice $CRetailPrice $cName $CDetails'>$cName</option>";
 
        }
    } else {
             $ProductList .= "<option value='0'>No Category Found </option>";
        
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
    $categories_list = "<option value='0'> Select Type </option>";

    $brands_list = "<option value='0'> Select Type </option>";

 
$showUpdate = false;
if (isset($_GET['oldid'])) {
  $GetOldId = $_GET['oldid']; 

$allok =$targetID= 0;
$countRow = 1; 
$UpdateNew = true;
$itemsListID = array();

$result = mysqli_query($con, "SELECT n.id Did,n.title Dtitle,n.date_time Dtime,n.design_no Dno,n.package_status package_status,n.quantity DQty,n.receipt_photo Drecipt ,c1.name DBrand,c2.name DCategory,n.code DCode,n.description Ddescription,n.cost_price DCostPrice,n.retail_price DRetailPrice, a.id Millid,a.name Dmill, u.full_name UName,n.design_no NDno,c1.id BrandId,c2.id CategoryId,c3.id SubCatId,c3.name SubCatName FROM was_nags n, was_users u, was_accounts a,was_categories c1,was_categories c2,was_categories c3 where n.mill_name=a.id and n.user_id= u.id and n.brand_name = c1.id and n.category = c2.id and n.sub_category=c3.id and n.shop_id='$UShop' and n.title='$GetOldId'");
if (mysqli_num_rows($result) > 0) {
    // output data of each row
    while($row = mysqli_fetch_assoc($result)) {
                  $UFullName = $row["UName"];
             $Date = $row["Dtime"];
             $DesignNo = $row["NDno"];
             $BrandName = $row["DBrand"];
             $BrandId = $row["BrandId"];
             $CategoryId = $row["CategoryId"];
             $Code = $row["DCode"];
             $Category = $row["DCategory"];
             $SubCategoryId = $row["SubCatId"];
             $SubCategoryName = $row["SubCatName"];
             $MillName = $row["Dmill"];
             $Millid = $row["Millid"];
             $CostPrice = $row["DCostPrice"];
             $RetailPrice = $row["DRetailPrice"];
             $Description = $row["Ddescription"];
             $Qty = $row["DQty"];
             $Recipt_Photo = $row["Drecipt"];
             $nagStatus = $row["package_status"];
             $NagTitle = $row["Dtitle"];
             $time = strtotime($Date);
            $Dt = date("d-m-y g:i A", $time);
              $itemsListID[$countRow] = "<div id='divHolders". $countRow ."'>
                                            <div class='form-group col-md-1' id='ItemNumber". $countRow ."' style='margin-right: -28px;'>
                                                <div>". $countRow ."</div>
                                            </div>
                                            <div class='form-group col-md-1' id='divDesignNo'>
                                                <input class='form-control' id='item_designno". $countRow ."' type='text' name='item_designno[]' value='". $DesignNo ."'>
                                            </div>
                                            <div class='form-group col-md-1' id='divbrand'>
                                                <select class='form-control select2' id='item_brand". $countRow ."' name='item_brand[]' >
                                                    <option value='". $BrandId ."'> ". $BrandName ." </option>
                                                </select>
                                            </div>
                                            <div class='form-group col-md-1' id='divcode'>
                                                <input class='form-control' id='item_code". $countRow ."' onchange='check_item_code(". $countRow .")' type='text' name='item_code[]' value='". $Code ."'>
                                            </div>
                                            <div class='form-group col-md-1' id='divQuantity'>
                                                <input class='item_quantity form-control' id='item_quantity". $countRow ."' onchange='CalculateTotalNoOfItemS()' type='number' name='Quantity[]' value='". $Qty ."'>
                                            </div>
                                            <div class='form-group col-md-1' id='divItemtype'>
                                                <select class='form-control select2' id='item_type". $countRow ."' name='item_type[]'>
                                                    <option value='". $CategoryId ."'> ". $Category ." </option>
                                                </select>
                                            </div>
                                            <div class='form-group col-md-1' id='divItemSubtype'>
                                                <select class='form-control select2' id='item_sub_type". $countRow ."' name='item_sub_type[]'>
                                                    <option value='". $SubCategoryId ."'> ". $SubCategoryName ." </option>
                                                </select>
                                            </div>
                                            <div class='form-group col-md-1' id='divCostPrice'>
                                                <input class='item_CostPrice form-control' id='item_CostPrice". $countRow ."' onchange='CalculateTotalNoOfItemS()' type='number' name='item_CostPrice[]' value='". $CostPrice ."'>
                                            </div>
                                            <div class='form-group col-md-1' id='divRetailPrice'>
                                                <input class='item_RetailPrice form-control' id='item_RetailPrice". $countRow ."' onchange='CalculateTotalNoOfItemS()' type='number' name='item_RetailPrice[]' value='". $RetailPrice ."'>
                                            </div>
                                            <div class='form-group col-md-2' id='divItemdescription'>
                                                <input class='item_description form-control' id='item_description". $countRow ."' type='text' name='item_description[]' value='". $Description ."'>
                                            </div>
                                            <div class='form-group col-md-1' id='divItemDelete'>
                                                <input class='btn btn-danger btn-addon m-b-sm' id='item_total". $countRow ."' onclick='removeFields(". $countRow .")' type='button' value='-'>
                                            </div>
                                        </div>"; 



                                     
             //////
             $countRow ++;

        }

    } // first wala if khatam 
}// id wala if kahtam
else if (isset($_GET['updateid'])) {
    $showUpdate=true;
    $targetID = $_GET['updateid'];
    $sql = mysqli_query($con,"SELECT * FROM was_nags WHERE id='$targetID' LIMIT 1");
    $productCount = mysqli_num_rows($sql); // count the output amount
    if ($productCount > 0) {
        while($row = mysqli_fetch_array($sql)){ 
             
             $Uid = $row["id"];
             $Utitle = $row["title"];
             $UDesignNo = $row["design_no"];
             $UCode = $row["code"];
             $UCostPrice = $row["cost_price"];
             $URetailPrice = $row["retail_price"];
             $UBrandName = $row["brand_name"];
             $UPGroup = $row["group_id"];
             $UBarcode = $row["barcode"];
             $UCategory = $row["category"];
             $UQty = $row["quantity"];
        }
    } else {
        echo "Sorry dude that crap dont exist.";
        exit();
    }

    // for getting data of Categories 
    $brands_list = $categories_list = "";
 
   
}else
{
      // for getting data of Categories 
 
    
}

if(isset($_GET['updateok']))
{
    if($_POST['retail_price']=="" || $_POST['cost_price']=="" ||$_POST['code']=="" || $_POST['quantity']=="" || $_POST['design_no']=="" || $_POST['retail_price']=="" )
    {
    header("location: $locate?error=Please Fill All Required Fields "); 
    exit();

    }
    $thisID = mysqli_real_escape_string($con, $_POST['thisID']);
    $EdesignNo = mysqli_real_escape_string($con, $_POST['design_no']);
    $ECode = mysqli_real_escape_string($con, $_POST['code']);
    $ECostPrice = mysqli_real_escape_string($con, $_POST['cost_price']);
    $ERetailPrice = mysqli_real_escape_string($con, $_POST['retail_price']);
    $EBrandName = mysqli_real_escape_string($con, $_POST['brand_name']);
    $ECategory = mysqli_real_escape_string($con, $_POST['category']);
    $Equantity = mysqli_real_escape_string($con, $_POST['quantity']);
    $ESubCategory = mysqli_real_escape_string($con, $_POST['sub_category']);

    $date = date('Y-m-d H:i:s');

     $sql = "UPDATE was_nags set code='$ECode',design_no='$EdesignNo',cost_price='$ECostPrice',retail_price='$ERetailPrice',brand_name='$EBrandName',category='$ECategory',quantity='$Equantity',sub_category='$ESubCategory' where id='$thisID';";
    if ($con->query($sql) === TRUE) {
        header("location: packages.php?show=Updated Successfully ! "); 
        exit();

    } else {
        echo "Error: " . $sql . "<br>" . $con->error;
    }
}else if (isset($_POST['voucherno'])) {

   
    
    
    $date = date('Y-m-d H:i:s');
    $ETotalItems = mysqli_real_escape_string($con, $_POST['totalNags']);
    $EtotalMeter = mysqli_real_escape_string($con, $_POST['totalMeter']);
    $Etotal3piece = mysqli_real_escape_string($con, $_POST['total3piece']);
    $Etotalkurti = mysqli_real_escape_string($con, $_POST['totalkurti']);

    $EtotalkurtiMeter = mysqli_real_escape_string($con, $_POST['totalKurtiMeter']);
    $Etotal3pieceMeter = mysqli_real_escape_string($con, $_POST['total3pieceMeter']);
    $EtotalNoOfNags = mysqli_real_escape_string($con, $_POST['totalNoOfNags']);

    $Etotalqty = mysqli_real_escape_string($con, $_POST['totalqty']);
    $EVoucherNo = mysqli_real_escape_string($con, $_POST['voucherno']);
    $EVoucherDetails = mysqli_real_escape_string($con, $_POST['details']);
    $EMillName = mysqli_real_escape_string($con, $_POST['emillName']);
    $Edate = mysqli_real_escape_string($con, $_POST['edate']);
    $timestamp = strtotime($Edate);
    $date = date('Y-m-d H:i:s', $timestamp);
    $EUniqueId = RandomId();





       $cntDesignNo = count($_POST['item_designno']); 
    if($cntDesignNo==0)
    {
      header("location: $locate?error=Please Fill All Required Fields of Nags "); 
    exit();
    } 
    $cntQty = count($_POST['item_quantity']);
    $cntMeter = count($_POST['item_meter']);
    $cntNagType = count($_POST['item_type']);

     
   
    $ShopID = $UShop;


   
if(isset($Title))
{
    $name = $Title;
}else{
    $name = "Empty_";
}


 $newname = "null.jpg";
if(!empty($_FILES["fileToUpload"]["name"])) // yaha sy kam shuru karna hey 
{
    // Place image in the folder 
    $newname = "mil_voucher_".$EMillName ."_".$max_id."_S_".$ShopID.".jpg";

// Image Upload Code written here 

$target_dir = "uploads/gatepass/";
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

if ($uploadOk == 0) {
    echo "<script type='text/javascript'>alert('Sorry, your file was not uploaded!')</script>";
// if everything is ok, try to upload file
} else {
                     //-------------- for resizing and convert image to jpg
            $path = "uploads/gatepass/";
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


// for bulk addd
if ($cntDesignNo > 0  && $cntDesignNo == $cntQty && $cntDesignNo == $cntMeter && $cntDesignNo == $cntNagType ) {
    $insertArr = array();
    for ($i=0; $i<$cntDesignNo; $i++) {

        $SItemDesignNo = mysqli_real_escape_string($con,$_POST['item_designno'][$i]);
        $SItemTotalNags = mysqli_real_escape_string($con,$_POST['item_TotalNags'][$i]);
        $SItemQty = mysqli_real_escape_string($con,$_POST['item_quantity'][$i]);
        $SItemMeter = mysqli_real_escape_string($con,$_POST['item_meter'][$i]);
        $SItemType = mysqli_real_escape_string($con,$_POST['item_type'][$i]);

         $newnameforDesign = "null.jpg";
 
     
        $insertArr[] = "('" . $EUniqueId . "',
        '" . $EVoucherNo . "', 
        '" . $EMillName . "', 
        '" . $EVoucherDetails . "', 
        '" . $EtotalNoOfNags . "', 
        '" . $EtotalMeter . "', 
        '" . $ETotalItems . "', 
        '" . $Etotalqty . "', 
        '" . $SItemDesignNo . "', 
        '" . $SItemTotalNags . "', 
        '" . $SItemMeter . "', 
        '" . $SItemType . "', 
        '" . $SItemQty . "', 
        'notApproved', 
        '" . $uid . "', 
        '" . $ShopID . "', 
        '" . $date . "', 
        '" . $Etotal3piece . "', 
        '" . $Etotalkurti . "', 
        '" . $EtotalkurtiMeter . "', 
        '" . $Etotal3pieceMeter . "', 
        '" . $newname . "')";

        
        $countNags++;
}
 

}

    //
 
 $sql = "INSERT INTO was_mill_voucher (pack_id,voucherno,mill_name,details,total_no_nags,total_meter,total_piece,total_qty,design_no,total_nag,meter,type,qty,status,user_id,shop_id,date_time,total_three,total_kurti,total_kurti_meter,total_three_meter,photo) VALUES " . implode(", ", $insertArr);
                         if($con->query($sql)===true){
                                 header("location: mill_vouchers.php?show=Added Successfully ! "); 
                         }
                         else
                         {

                            // echo "<script type='text/javascript'>alert('Theres Problem !! Maybe your are trying to add Duplicate   that already exists. Try with another name ')</script>";
                            echo $sql.$con->error;exit();
                          
                         }

           
               
        
 

     



}


$comp_list = "<option value='0'> Select Company </option>";
$sql_comp = mysqli_query($con, "SELECT * FROM was_accounts where (type='Company-mill' or type='supplier')  AND shop_id='$UShop'  ORDER BY date_time desc");
  $productCount = mysqli_num_rows($sql_comp); // count the output amount
if ($productCount > 0) {
    while($row = mysqli_fetch_array($sql_comp)){ 
             $id = $row["id"];
             $Name = $row["name"];
             $comp_list .= "  <option value='$id $Name'> $Name  </option>
          
              ";
    }
} else {
   
$comp_list = "<option value='0'> No Company In DataBase </option>";
}

$showExcel = false;
if(isset($_GET['okadd']))
{
$showExcel = true;
  // for file uploading 
  $target_dir = "uploads/";
$target_file = $target_dir . basename($_FILES["fileToUploadExcel"]["name"]);
$uploadOk = 1;
if (move_uploaded_file($_FILES["fileToUploadExcel"]["tmp_name"], $target_file)) {
    } else {
        echo "Sorry, there was an error uploading your file.";
        exit();
    }
  // for file uploading 

    // get data from file 
    $excel = PHPExcel_IOFactory::load($target_file);

    $i=3;

    $itemsListID = array();
    $countRow = 1;
    while($excel->getActiveSheet()->getCell('A'.$i)->getValue())
    {
      $GetName = $excel->getActiveSheet()->getCell('A'.$i)->getValue();
      $GetName = str_replace(" ","-",$GetName);

      $GetCode = $excel->getActiveSheet()->getCell('B'.$i)->getValue();
      $GetBarcode = $excel->getActiveSheet()->getCell('C'.$i)->getValue();
      $GetQty = $excel->getActiveSheet()->getCell('D'.$i)->getValue();
      $GetCostPrice = $excel->getActiveSheet()->getCell('E'.$i)->getValue();
      $GetRetailPrice = $excel->getActiveSheet()->getCell('F'.$i)->getValue();
      $GetGroup = $excel->getActiveSheet()->getCell('G'.$i)->getValue();
      $GetBrand = $excel->getActiveSheet()->getCell('H'.$i)->getValue();
      $GetCategory= $excel->getActiveSheet()->getCell('I'.$i)->getValue();
      $GetSubCategory= $excel->getActiveSheet()->getCell('J'.$i)->getValue();
      $GetDetails = $excel->getActiveSheet()->getCell('K'.$i)->getValue();

      $GetGetGroupId = getCatid($GetGroup,"product_group");
      $GetBrandId = getCatid($GetBrand,"Brands");
      $GetCategoryId = getCatid($GetCategory,"Products");
      $GetSubCategoryId = getCatid($GetSubCategory,"Sub_category");

       $itemsListID[$countRow] = "<div id='divHolders".$countRow."' class='row'>
                                    <div class='form-group col-md-1' id='ItemNumber".$countRow."' style='margin-right: -40px;'>
                                     <div>".$countRow."</div>
                                    </div>
                                    <div class='form-group col-md-1' id='divDesignNo'>
                                      <input class='form-control' id='item_designno".$countRow."' type='text' name='item_designno[]' value='".$GetName."' onclick='countall();'>
                                    </div>
                                    <div class='form-group col-md-1' id='divGroup'>
                                      <select class='form-control select2' id='item_group".$countRow."' name='item_group[]'>
                                        <option value='".$GetGetGroupId."'> ".$GetGroup." </option>
                                      </select>
                                    </div>
                                    <div class='form-group col-md-1' id='divbrand'>
                                      <select class='form-control select2' id='item_brand".$countRow."' name='item_brand[]'>
                                        <option value='".$GetBrandId."'> ".$GetBrand." </option>
                                      </select>
                                    </div>
                                    <div class='form-group col-md-1' id='divcode'>
                                      <input class='form-control' id='item_code".$countRow."' onchange='check_item_code(".$countRow.")'  value='".$GetCode."' type='text' name='item_code[]' >
                                      <input class='form-control' id='item_barcode".$countRow."' title='BarCode' type='text' name='item_barcode[]' value='".$GetBarcode."' >
                                    </div>
                                    <div class='form-group col-md-1' id='divQuantity'>
                                     <input class='item_quantity form-control' id='item_quantity".$countRow."' onchange='CalculateTotalNoOfItemS()' value='".$GetQty."' type='number' name='Quantity[]'>
                                    </div>
                                    <div class='form-group col-md-1' id='divItemtype'>
                                     <select class='form-control select2' id='item_type".$countRow."' name='item_type[]'>
                                      <option value='".$GetCategoryId."'> ".$GetCategory." </option>
                                     </select>
                                    </div>
                                    <div class='form-group col-md-1' id='divItemSubtype'>
                                     <select class='form-control select2' id='item_sub_type".$countRow."' name='item_sub_type[]'>
                                      <option value='".$GetSubCategoryId."'> ".$GetSubCategory." </option>
                                     </select>
                                    </div>
                                    <div class='form-group col-md-1' id='divCostPrice'>
                                     <input class='item_CostPrice form-control' id='item_CostPrice".$countRow."' onchange='CalculateTotalNoOfItemS()' value='".$GetCostPrice."' step='any' type='number' name='item_CostPrice[]'>
                                     </div>
                                     <div class='form-group col-md-1' id='divRetailPrice'>
                                      <input class='item_RetailPrice form-control' id='item_RetailPrice".$countRow."' onchange='CalculateTotalNoOfItemS()' value='".$GetRetailPrice."' step='any' type='number' name='item_RetailPrice[]'>
                                      </div>
                                      <div class='form-group col-md-1' id='divItemdescription'>
                                       <input class='item_description form-control' id='item_description".$countRow."' type='text' name='item_description[]' value='".$GetDetails."'>
                                      </div>
                                      <div class='form-group col-md-1' id='divItemDelete'>
                                        <input class='btn btn-danger btn-addon m-b-sm' id='item_total".$countRow."' onclick='removeFields(".$countRow.")' type='button' value='-'>
                                      </div>
                                  </div>"; 
      $i++;
      $countRow ++;
    }

}

include('header.php');
?>
                          <!-- Modal -->
<div id="myModal" class="modal fade" role="dialog" style="margin-top: 5%;">
  <div class="modal-dialog modal-lg">

    <!-- Modal content-->
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal">&times;</button>
        <h4 class="modal-title">Add Packets </h4>
      </div>
      <div class="modal-body">
        <div class="well well-sm col-md-12" id="divHolders">
<div class="form-group col-md-12" id="itemno">
<input class="form-control text-center" id="itemToFocus"  type="text" name="itemToFocus" value="Item" readonly> 
 </div>
 
<div class="form-group col-md-3" id="divDesignNo">
<label class="control-label"><strong>Design No</strong></label>
<input class="form-control" id="itemToAddDesignNo" type="text" name="itemToAddDesignNo">
</div>
<div class="form-group col-md-2" id="divTotalNags">
<label class="control-label"><strong>TotalNags</strong></label>
<input class="form-control" id="itemToAddTotalNags" type="text" name="itemToAddTotalNags">
</div>
<div class="form-group col-md-2" id="divMeter">
<label class="control-label"><strong>Meter</strong></label>
<input class="form-control" id="itemToAddMeter" type="text" name="itemToAddMeter">
</div>
 
<div class="form-group col-md-2" id="divQuantity">
<label class="control-label"><strong>Qty <span class="text-danger">*</span></strong></label>
<input class="form-control" id="itemToAddQty" type="number" name="itemToAddQty">
</div> 
 <div class="form-group col-md-3" id="divDiscount">
<label class="control-label"><strong>Type</strong></label>
 <select class="form-control select2 " id="itemToAddType" name="itemToType" style="width: 100%">
      <option value="t">3 Piece</option>
      <option value="k">Kurti</option>
    </select>
</div> 
  
 

<div class="form-group col-md-2" ><br/>
 <input type="button" value="Add +" id="filldetails"  class="btn btn-success btn-addon m-b-sm" onclick="AddItemToAdd()">

</div>
                                            <div class="form-group col-md-12" id="show_data"> 
                                            <!-- <select class="form-control col-md-12" id="eItem" name="eItem" onchange="show_item_to_add()">
                                                <? echo $ProductList; ?>
                                            </select> -->
                                            </div>

</div>
      </div>
      <div class="">
        <button type="button" class="btn btn-default" data-dismiss="modal"> </button>
      </div>
    </div>

  </div>
</div>
                                    <!-- Modal -->   

                                           <!-- Modal -->
<div id="myModalCustomer" class="modal fade" role="dialog" style="margin-top: 5%;">
  <div class="modal-dialog modal-lg">

    <!-- Modal content-->
    <div class="modal-content">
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
                                            <input type="text"  class="form-control" name="sup_shop" id="sup_shop" placeholder="Enter Shop Name">
                                            <input type="text"  class="form-control" name="sup_city" id="sup_city" placeholder="Enter Supplier City">
                                            <input type="number"  class="form-control" name="sup_phone" id="sup_phone" placeholder="Enter Supplier Phone No">
                                            <input type="text"  class="form-control" name="sup_account" id="sup_account" placeholder="Enter Supplier Account NO">
                                            <input type="number"  class="form-control" name="sup_paymentinday" id="sup_paymentinday" placeholder="Enter Supplier Payment in Day " min="0">
                                           <textarea class="form-control" name="sup_address" id="sup_address" placeholder="Supplier Address"></textarea>
                                           <textarea class="form-control" name="sup_notes" id="sup_notes" placeholder="Notes About Supplier"></textarea>
                                           <button onclick="submitSupplierinfo();" class="btn btn-danger ">Register</button>         


                                        </div>


</div>
      </div>
      <div class="">
        <button type="button" class="btn btn-default" data-dismiss="modal"> </button>
      </div>
    </div>

  </div>
</div>
                                    <!-- Modal -->     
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
                                    <form name="entry1_form" action="<? echo $locate."?updateok=yes"; ?>" method="post" enctype="multipart/form-data">
                                    

                                         

                                    <div class="form-group col-md-6">
                                            <label class="control-label"><strong>Name <span class="text-danger">*</span></strong></label>
                                           <input type="text" class="form-control m-b-sm" id="design_no" name="design_no" value="<? echo $UDesignNo; ?>">
                                    </div>
                                    <div class="form-group col-md-6">
                                            <label class="control-label"><strong>Code <span class="text-danger">*</span></strong></label>
                                           <input type="text" class="form-control m-b-sm" id="code" name="code" value="<? echo $UCode; ?>">
                                    </div>

                                    <div class="form-group col-md-6">
                                            <label class="control-label"><strong>Group<span class="text-danger">*</span></strong></label>
                                           <select name="brand_name" class="form-control">
                                               <option value="<? echo $UBrandName; ?>"><? echo $UPGroup; ?> Current Group</option>
                                               <? echo $PGroupLists; ?>
                                           </select>
                                    </div>

                                    <div class="form-group col-md-6">
                                            <label class="control-label"><strong>Brand<span class="text-danger">*</span></strong></label>
                                           <select name="brand_name" class="form-control">
                                               <option value="<? echo $UBrandName; ?>"><? echo $UBrandName; ?> Current Brand</option>
                                               <? echo $brands_list; ?>
                                           </select>
                                    </div>

                                    <div class="form-group col-md-6">
                                            <label class="control-label"><strong>Category<span class="text-danger">*</span></strong></label>
                                           <select name="category" class="form-control">
                                               <option value="<? echo $UCategory; ?>"><? echo $UCategory; ?> Current Category</option>
                                               <? echo $categories_list; ?>
                                           </select>
                                    </div>

                                    <div class="form-group col-md-6">
                                            <label class="control-label"><strong>Cost Price <span class="text-danger">*</span></strong></label>
                                           <input type="text" class="form-control m-b-sm" id="cost_price" name="cost_price" value="<? echo $UCostPrice; ?>">
                                    </div>
                                     <div class="form-group col-md-6">
                                            <label class="control-label"><strong>Retail Price <span class="text-danger">*</span></strong></label>
                                           <input type="text" class="form-control m-b-sm" id="retail_price" name="retail_price" value="<? echo $URetailPrice; ?>">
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
                                        }else{ ?>
 <div id="form1" class="panel-body visible ">
                                    <form name="entry1_form" action="<? echo $locate; ?>" method="post" enctype="multipart/form-data">
                                   <!-- this is from where all fields come from JS -->

                                   <div id="supplier_area" class="col-md-12 text-center" style="margin-bottom: 22px;">

                                    <div class="text-danger"> 
                                        <input type="text" name="title" id="SupplierInput" value="0"  title="Title" hidden/>  
                                        <input type="text" name="titleName" id="SupplierInputName" value="0" title="titleName" hidden />  
                                        <input type="text" name="totalMeter" id="totalMeter" value="0"  title="totalMeter"hidden />  
                                        <input type="text" name="totalNags" id="totalNags" value="0" title="totalNags"  hidden/>  
                                        <input type="text" name="totalqty" id="totalqty" value="0"  title="totalqty" hidden/>  
                                        <input type="text" name="total3piece" id="total3piece" value="0" title="total3piece" hidden />  
                                        <input type="text" name="totalkurti" id="totalkurti" value="0"  title="totalkurti" hidden/>  
                                        <input type="text" name="totalKurtiMeter" id="totalKurtiMeter" value="0"  title="totalkurtiMeter" hidden/>  
                                        <input type="text" name="total3pieceMeter" id="total3pieceMeter" value="0"  title="total3pieceMeter" hidden />  
                                        <input type="text" name="totalNoOfNags" id="totalNoOfNags" value="0" title="totalNoOfNags" hidden/>  
                                    </div>
                                      <div class="form-group col-md-3">
                                            <label class="control-label"><strong>Voucher # <span class="text-danger">*</span></strong></label>
                                           <input type="text" class="form-control m-b-sm" id="voucherno" name="voucherno" placeholder="Enter Voucher #" required>
                                    </div>
                                    <div class="form-group col-md-3">
                                            <label class="control-label"><strong>Mill-Name <span class="text-danger">*</span></strong></label>
                                           <input type="text" class="form-control m-b-sm" id="emillName" name="emillName" placeholder="Enter Mill Name" required>
                                    </div>
                                     <div class="form-group col-md-3">
                                            <label class="control-label"><strong>Date <span class="text-danger">*</span></strong></label>
                                           <input type="text" class="form-control m-b-sm date-picker" id="edate" name="edate" value="0" placeholder="Enter  Date" required>
                                    </div>
                                     <div class="form-group col-md-3">
                                            <label class="control-label"><strong>Details <span class="text-danger">*</span></strong></label>
                                           <input type="text" class="form-control m-b-sm" id="details" name="details" placeholder="Enter Details about this Voucher" required>
                                    </div>

                                   </div> 

                                            <button type="button" class="btn btn-success btn-lg col-md-12" data-toggle="modal" data-target="#myModal"  id="AddItemButton"><i class="glyphicon glyphicon-plus" ></i>Add Items</button>    
                                   
                                  

                                   
                                    
                                         

 <div id="section1">
                                    
                                    </div> 
                                    
                                  <!--   <div class="form-group col-md-12">
                                            <label for="exampleInputEmail1" class="control-label"><strong>Package Cost <span class="text-danger">Per Nag Price *</span></strong></label>
                                            <input type="text" name="pnag_cost_price" class="form-control" id="pnag_cost_price" placeholder="Per Nag Price">

                                        </div>  -->
                                     <div class="row"><!-- Row for new design -->
                                        <div class="col-md-12"> <!-- Div or Sidebar Col Md 4 --> 
                                          <div id="container" class="col-md-12 pre-scrollable">
                                            <div class="row" id="divHolders0" >
                                              <div class="form-group col-md-1" style="margin-right: -28px;">
                                                 <label class="control-label"><strong>No <span class="text-danger">*</span></strong></label>
                                              </div>
                                              <div class="form-group col-md-2">
                                                 <label class="control-label"><strong>DesignNo <span class="text-danger">*</span></strong></label>
                                              </div>
                                              <div class="form-group col-md-2">
                                                 <label class="control-label"><strong>TotalNags <span class="text-danger">*</span></strong></label>
                                              </div>
                                              <div class="form-group col-md-2">
                                                 <label class="control-label"><strong>Meter <span class="text-danger">*</span></strong></label>
                                              </div>
                                              <div class="form-group col-md-2">
                                                 <label class="control-label"><strong>Qty <span class="text-danger">*</span></strong></label>
                                              </div>
                                            <div class="form-group col-md-2">
                                               <label class="control-label"><strong>Type <span class="text-danger">*</span></strong></label>
                                            </div>
                                            
                                            <div class="form-group col-md-1" id="divItemDelete">
                                              <label class="control-label"><strong>Action</strong></label>
                                            </div>
                                             </div>
                                             <?
                                             if($UpdateNew)
                                             {
                                               for($i=1; $i<$countRow;$i++)
                                                {
                                                  echo $itemsListID[$i];

                                                }
                                             }
                                               
                                             if($showExcel)
                                             {
                                               for($i=1; $i<$countRow;$i++)
                                                  {
                                                    echo $itemsListID[$i];

                                                  }
                                             }
                                             ?>
                                          </div>
                                          

                                         </div> <!-- div end sidebar -->
                                         <div class="row  ">  <!-- div side bar start  -->
                 
 
                                           <div id="total_no_of_items" class="col-md-6"> </div>
                                          <div id="total_no_of_qty" class="col-md-6"> </div>
                                          <div id="total_no_of_meter" class="col-md-4"> </div>
                                          <div id="total_no_of_3Piece" class="col-md-4"> </div>
                                          <div id="total_no_of_Kurti" class="col-md-4"> </div>
                                          <div id="total_no_of_nags" class="col-md-4"> </div>
                                          <div id="total_no_of_KurtiMeter" class="col-md-4"> </div>
                                          <div id="total_no_of_3PieceMeter" class="col-md-4"> </div>
                                   

                                

                                         </div>
                                        </div>
                                    
                                       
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
  <script type="text/javascript">
 

  $(window).load(function(){
   function show_popup(){
      $("#item_designno1").click();
   };
   window.setTimeout( show_popup, 500 ); // 5 seconds
})
</script>       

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
    var SupplierAccount = document.getElementById("sup_account").value;
    var SupplierPhone = document.getElementById("sup_phone").value;
    var SupplierShop = document.getElementById("sup_shop").value;
    var SupplierAddress = document.getElementById("sup_address").value;
    var SupplierNotes = document.getElementById("sup_notes").value;
    var SupplierPaymentInDay = document.getElementById("sup_paymentinday").value;
    var SupplierCity = document.getElementById("sup_city").value;

    if(SupplierName == "" || SupplierAccount == "" || SupplierPhone == "" || SupplierShop == ""|| SupplierPaymentInDay == "" )
    {
      alert('Please Re Check Your Supplier Fields Dont Let Them Empty :) ');
    }else if(SupplierCity=="")
    {
      alert('You Must Have To Add City  ');

    }else
    {
      $.ajax({
                data: 'name='+SupplierName+'&accno='+SupplierAccount+'&phone='+SupplierPhone+'&shop='+SupplierShop+'&address='+SupplierAddress+'&notes='+SupplierNotes+'&paymentinday='+SupplierPaymentInDay+'&city='+SupplierCity,
                url: 'add_supplier_ajax.php',
                method: 'GET', // or 
                success: function(msg) {
                    if(msg!='error')
                    { 
                      check_customer1(msg,SupplierName);
                      var AddItemButton = document.getElementById("AddItemButton");
                      AddItemButton.className = "btn btn-success btn-lg col-md-6 ";

                    }else
                    {
                      alert(msg+"Sorry Theres something Happened We Can Let You add Supplier . Contact The Developer Please !");
                    }
                }
            }); 
    }

  }
  function show_item_to_add()
           {

             // var item_quantity = document.getElementById("itemToAddBrand").value;
             // var item_rate = document.getElementById("itemToAddCategory").value;
             // var item_total = document.getElementById("itemToAddSubCategory"); 
             var ItemToAddName = document.getElementById("itemToAddDesignNo"); 

             var ItemToAddCode = document.getElementById("itemToAddMeter"); 
             var ItemToAddQty = document.getElementById("itemToAddQty"); 
             var itemToAddBarcode = document.getElementById("itemToAddType"); 
             var ItemToAddCostPrice = document.getElementById("itemToAddqt"); 
             var ItemToAddRetailPrice = document.getElementById("itemToAddRetailPrice"); 

             var itemToAddDescription = document.getElementById("itemToAddDiscount"); 

                var EItemToAdd = document.getElementById("eItem");
             var check = EItemToAdd.options[EItemToAdd.selectedIndex].value;

            var SupplierArray = check.split(" ");
             var EitemQty = SupplierArray.slice(0,1);
             var EitemCode = SupplierArray.slice(1,2);
             var EitemCostPrice = SupplierArray.slice(2,3);
             var EitemRetailPrice = SupplierArray.slice(3,4);
             var EitemName = SupplierArray.slice(4,5);
             var EitemDescription = SupplierArray.slice(5,6);

             itemToAddName.value = EitemName;
             itemToAddDescription.value = EitemDescription;
             ItemToAddCode.value = EitemCode;
             ItemToAddCostPrice.value = EitemCostPrice;
             ItemToAddRetailPrice.value = EitemRetailPrice;
             ItemToAddQty.value = EitemQty;
 
           }
  function check_customer()
  {
    var Supplier = document.getElementById("esupplier");
    var InputSupplier = document.getElementById("SupplierInput");
    var InputSupplierName = document.getElementById("SupplierInputName");
    var ShowSupplier = document.getElementById("SupplierShow");
    var check = Supplier.options[Supplier.selectedIndex].value;

    var SupplierArray = check.split(" ");
     var SupplierId = SupplierArray.slice(0,1);
     var SupplierName = SupplierArray.slice(1,2);
     InputSupplier.value = SupplierId;
     InputSupplierName.value = SupplierName;
    InputSupplier.name = "title";
     ShowSupplier.innerHTML= "Existing Supplier : "+SupplierName;
     $('#myModalCustomer').modal('hide');
     var AddItemButton = document.getElementById("AddItemButton");
     AddItemButton.className = "btn btn-success btn-lg col-md-6 ";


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
     $('#myModalCustomer').modal('hide');

  }
   function removeFields(countc)
        {
            var container = document.getElementById("divHolders"+countc);
            // Clear previous contents of the container
            
                container.remove();

                if(countc==count)
                {
                countDecrease();
                }else
                {

                }
                CalculateTotalNoOfItemS(); 
        }
        function countDecrease()
        {

          count--;
        }
  
 function AddItemToAdd()
           {
            var Designno = document.getElementById("itemToAddDesignNo").value;
             var quantity = document.getElementById("itemToAddQty").value;
             var Type = document.getElementById("itemToAddType").value; 
             var Meter = document.getElementById("itemToAddMeter").value;  
             var TotalNags = document.getElementById("itemToAddTotalNags").value;  
 

             if(Designno=="" || quantity =="" || Type == "" || Meter=="" || TotalNags=="" )
             {
              alert("Please check Your Field Dont Let Them Empty !! ");

             } 
             else
             {

             clearField();

               

             addFields(Designno,TotalNags,quantity,Type,Meter);
 
             itemToFocus.focus();
             CalculateTotalNoOfItemS();
             var elmnt = document.getElementById("section1");
             elmnt.scrollIntoView();
             var elmnt1 = document.getElementById("divHolders"+count);
             elmnt1.scrollIntoView();
             }

            

           } 
function countall()
{
             CalculateTotalNoOfItemS();

}
var c = 0;
            function CalculateTotalNoOfItemS()
           {
            var elmsNo = document.querySelectorAll("[class='item_designno form-control']");
            var elmsNoQty = document.querySelectorAll("[class='item_quantity form-control']");
            var elmsNoCostPrice = document.querySelectorAll("[class='item_meter form-control']");
            var elmsNoType = document.querySelectorAll("[class='item_type form-control select2']");
            var elmsNoitemTotalNags = document.querySelectorAll("[class='item_TotalNags form-control']");
             var total_no_of_items = document.getElementById("total_no_of_items");
             var itemToFocus = document.getElementById("itemToFocus");
             var total_no_of_qty = document.getElementById("total_no_of_qty");
             var total_no_of_meter = document.getElementById("total_no_of_meter");
             var total_no_of_3Piece = document.getElementById("total_no_of_3Piece");
             var total_no_of_Kurti = document.getElementById("total_no_of_Kurti");
             var total_no_of_KurtiMeter = document.getElementById("total_no_of_KurtiMeter");
             var total_no_of_nags = document.getElementById("total_no_of_nags");
             var total_no_of_3PieceMeter = document.getElementById("total_no_of_3PieceMeter");
             var totalQty=totalCostPrice=TotalOk=totalQtykurti=totalQty3Piece=totalKurtiMeter=total3pieceMeter=Mul=TotalNoNags=0;
            for(var i=0; i<elmsNoQty.length; i++)
            {
            totalQty += +elmsNoQty[i].value; 
              
            }
            for(var i=0; i<elmsNoQty.length; i++)
            {
            totalQty11 = +elmsNoQty[i].value;
            TotalNoNags += +elmsNoitemTotalNags[i].value; 
            CheckType = elmsNoType[i].value;
                if(CheckType=='t')
                {
                    totalQty3Piece = totalQty3Piece+1;
                    total3pieceMeter += +elmsNoCostPrice[i].value; 
                }else
                {
                    totalQtykurti = totalQtykurti+1;
                    totalKurtiMeter += +elmsNoCostPrice[i].value; 
                }
              
            }
             
            for(var i=0; i<elmsNoCostPrice.length; i++)
            {
            Mul+= +elmsNoCostPrice[i].value;
              
            }
            var total = (elmsNo.length);
            total_no_of_items.innerHTML = "<strong>Total No of Products </strong> = " + total ;
            total_no_of_qty.innerHTML = "<strong>Total No of Qty</strong> = " + totalQty ;
            total_no_of_meter.innerHTML = "<strong>Total No of Meter</strong> = " + Mul ;
            total_no_of_Kurti.innerHTML = "<strong>Total No of 3Piece</strong> = " + totalQtykurti ;
            total_no_of_3Piece.innerHTML = "<strong>Total No of Kurtis</strong> = " + totalQty3Piece ;
            total_no_of_3PieceMeter.innerHTML = "<strong>Total 3Piece Meter</strong> = " + total3pieceMeter ;
            total_no_of_KurtiMeter.innerHTML = "<strong>Total Kurti Meter</strong> = " + totalKurtiMeter ;
            total_no_of_nags.innerHTML = "<strong>Total No Of Nags</strong> = " + TotalNoNags ;
            // counttc = ;
            itemToFocus.value =  count  +" Items";
                            var totalMeter = document.getElementById("totalMeter");
                            var totalqty = document.getElementById("totalqty");
                            var totalNags = document.getElementById("totalNags");
                            var total3piece = document.getElementById("total3piece");
                            var totalkurti = document.getElementById("totalkurti");
                            var valTotal3PieceMeter = document.getElementById("total3pieceMeter");
                            var valTotalKurtiMeter = document.getElementById("totalKurtiMeter");
                            var valtotalNoOfNags = document.getElementById("totalNoOfNags");
                            var totalkurti = document.getElementById("totalkurti");
                             totalMeter.value = Mul;
                             totalqty.value = totalQty;
                             totalNags.value = total;
                             total3piece.value = totalQty3Piece;
                             totalkurti.value = totalQtykurti;
                             valTotalKurtiMeter.value = totalKurtiMeter;
                             valTotal3PieceMeter.value = total3pieceMeter;
                             valtotalNoOfNags.value = TotalNoNags;


           }
            

           function check_discount()
           {

             var discount = document.getElementById("discount");
             var subtotal = document.getElementById("subtotal");
             var total_amount = document.getElementById("total_amount");
             var amount_to_pay = document.getElementById("amount_to_pay");
             var pay_amount = document.getElementById("pay_amount");

             var result = subtotal.value - discount.value;
             total_amount.value = amount_to_pay.value = result;
             pay_amount.value = "0";
           }

           function check_payamount()
           {

            
             var pay_amount = document.getElementById("pay_amount");
             var amount_to_pay = document.getElementById("amount_to_pay");
             var total_amount = document.getElementById("total_amount");

             var result = total_amount.value - pay_amount.value;
             amount_to_pay.value = result; 
           }

           function clearField() { 
             var item_quantity = document.getElementById("itemToAddQty");
             var itemToAddDesignNo = document.getElementById("itemToAddDesignNo");
             var item_rate = document.getElementById("itemToAddMeter");  
              item_quantity.value = "";
              itemToAddDesignNo.value = "";
              item_rate.value = ""; 

            // body...
           }

        var count=0;

 function addFields(DataDesignNo,DataItemTotalNags,DataItemQty,DataItemType,DataItemMeter){
            // Number of inputs to create well well-sm
            var number = 1;
            // Container <div> where dynamic content will be placed
            var container = document.getElementById("container");
            // Clear previous contents of the container
            // while (container.hasChildNodes()) {
            //     container.removeChild(container.lastChild);
            // }
            for (i=0;i<number;i++){
               // create a div for divHolders
                count++;
              var divHolders = document.createElement("div");
              // divHolders.setAttribute('class', ''); 
              divHolders.setAttribute('id', 'divHolders'+count); 
              divHolders.setAttribute('class', 'row'); 
              // divHolders.setAttribute('style', 'height: 1em;'); 

              // create a div for Design No
              var divDesignNo = document.createElement("div");
              divDesignNo.setAttribute('class', 'form-group col-md-1'); 
              divDesignNo.setAttribute('id', 'ItemNumber'+count);    
              divDesignNo.setAttribute('style', 'margin-right: -40px;');   

              // // Append a node with a random text
              //   var label = document.createElement("LABEL");
              //   label.setAttribute('class', 'control-label'); 
              //   label.innerHTML  = "<strong>Item <span class='text-danger'>*</span>";
              //   divDesignNo.appendChild(label);
                // Create an <input> element, set its type and name attributes 
                var input = document.createElement("div"); 
                input.innerHTML = count;
                divDesignNo.appendChild(input);

                

                divHolders.appendChild(divDesignNo); 

                 // create div for DesignNo 
              var divDesignNo = document.createElement("div");
              divDesignNo.setAttribute('class', 'form-group col-md-2'); 
              divDesignNo.setAttribute('id', 'divDesignNo'); 

              // // Append a node with a random text 
              //   var label = document.createElement("LABEL");
              //   label.setAttribute('class', 'control-label'); 
              //   label.innerHTML  = "<strong>DesignNo (Rs)";
              //   divDesignNo.appendChild(label);
                // Create an <input> element, set its type and name attributes
                  var input = document.createElement("input");
                input.setAttribute('class', 'item_designno form-control'); 
                input.setAttribute('id', 'item_designno'+count); 
                input.type = "text";
                input.name = "item_designno[]";
                input.value= DataDesignNo;
                divDesignNo.appendChild(input);

                divHolders.appendChild(divDesignNo);

                 // create div for TotalNags 
              var divTotalNags = document.createElement("div");
              divTotalNags.setAttribute('class', 'form-group col-md-2'); 
              divTotalNags.setAttribute('id', 'divTotalNags'); 

              // // Append a node with a random text 
              //   var label = document.createElement("LABEL");
              //   label.setAttribute('class', 'control-label'); 
              //   label.innerHTML  = "<strong>TotalNags (Rs)";
              //   divTotalNags.appendChild(label);
                // Create an <input> element, set its type and name attributes
                  var input = document.createElement("input");
                input.setAttribute('class', 'item_TotalNags form-control'); 
                input.setAttribute('id', 'item_TotalNags'+count); 
                input.type = "text";
                input.name = "item_TotalNags[]";
                input.value= DataItemTotalNags;
                divTotalNags.appendChild(input);

                divHolders.appendChild(divTotalNags);

                   // create div for Meter 
              var divMeter = document.createElement("div");
              divMeter.setAttribute('class', 'form-group col-md-2'); 
              divMeter.setAttribute('id', 'divMeter'); 

              // // Append a node with a random text 
              //   var label = document.createElement("LABEL");
              //   label.setAttribute('class', 'control-label'); 
              //   label.innerHTML  = "<strong>Meter (Rs)";
              //   divMeter.appendChild(label);
                // Create an <input> element, set its type and name attributes
                  var input = document.createElement("input");
                input.setAttribute('class', 'item_meter form-control'); 
                input.setAttribute('id', 'item_meter'+count); 
                input.type = "number";
                input.name = "item_meter[]";
                input.value= DataItemMeter;
                divMeter.appendChild(input);

                divHolders.appendChild(divMeter);

                   // create div for Qty 
              var divQty = document.createElement("div");
              divQty.setAttribute('class', 'form-group col-md-2'); 
              divQty.setAttribute('id', 'divQty'); 

              // // Append a node with a random text 
              //   var label = document.createElement("LABEL");
              //   label.setAttribute('class', 'control-label'); 
              //   label.innerHTML  = "<strong>Qty (Rs)";
              //   divQty.appendChild(label);
                // Create an <input> element, set its type and name attributes
                  var input = document.createElement("input");
                input.setAttribute('class', 'item_quantity form-control'); 
                input.setAttribute('id', 'item_quantity'+count); 
                input.type = "number";
                input.name = "item_quantity[]";
                input.value= DataItemQty;
                divQty.appendChild(input);

                divHolders.appendChild(divQty);



                  // create div for type 
              var divtype = document.createElement("div");
              divtype.setAttribute('class', 'form-group col-md-2'); 
              divtype.setAttribute('id', 'divtype'); 

              // // Append a node with a random text 
              //   var label = document.createElement("LABEL");
              //   label.setAttribute('class', 'control-label'); 
              //   label.innerHTML  = "<strong>brand (Rs)";
              //   divtype.appendChild(label);
                // Create an <input> element, set its type and name attributes
                if(DataItemType=="t")
                {
                    DataItemTypeName = "3 Piece";
                }
                else
                {
                    DataItemTypeName = "Kurti";

                }

                 var input = document.createElement("select");
                input.setAttribute('class', 'item_type form-control select2'); 
                input.setAttribute('id', 'item_type'+count); 
                input.type = "text";
                input.name = "item_type[]"; 
                input.innerHTML = "<option value='"+DataItemType+"'> "+DataItemTypeName+" </option>";
                divtype.appendChild(input);

                divHolders.appendChild(divtype);
 

    // create div for Item Item Price 
              var divItemPrice = document.createElement("div");
              divItemPrice.setAttribute('class', 'form-group col-md-1'); 
              divItemPrice.setAttribute('id', 'divItemDelete'); 

              // // Append a node with a random text 
              //   var label = document.createElement("LABEL");
              //   label.setAttribute('class', 'control-label'); 
              //   label.innerHTML  = "<strong>Amount";
              //   divItemPrice.appendChild(label);
                // Create an <input> element, set its type and name attributes
                 var input = document.createElement("input");
                input.setAttribute('class', 'btn btn-danger btn-addon m-b-sm'); 
                input.setAttribute('id', 'item_total'+count); 
                input.setAttribute('onclick', 'removeFields('+count+')'); 
                input.type = "button"; 
                input.value= "-";


                divItemPrice.appendChild(input);

                divHolders.appendChild(divItemPrice);

              
                


              container.appendChild(divHolders);
                
                

                //////////////

              
                //adding all div 
                // Append a line break 
                container.appendChild(document.createElement("hr"));
            }
        }

  </script>
</body>

</html>