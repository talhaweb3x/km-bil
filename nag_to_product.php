<?php
include('connect_to_mysql.php') ;
include('session.php');

$locate = "nag_to_product.php";

// for checking the page if its authenticate for this page or not 
checkPage($locate);

    // echo "<pre>";print_r($_POST);die();
if (isset($_GET['error'])) {
$error = $_GET['error'];
    echo "<script type='text/javascript'>alert('$error!')</script>";

}
// ?actionid=" +id+"&type=papproved
if(isset($_GET['nagid']))
{
    $NImage = "null.jpg";
    $id = $_GET['nagid'];
    $GetNagId = $_GET['nagid'];
    $GetSlipId = $_GET['slip'];
    $quantity = $_GET['qty'];
    $GetNagQty = $_GET['qty'];
    // nag_to_product.php?slip=369245&nagid=1717&qty=6
    $Product_list = "";
    $sql_product = mysqli_query($con, "SELECT * FROM was_product where old_designid = '$GetNagId' and shop_id='$UShop'");
    $productCount = mysqli_num_rows($sql_product); // count the output amount
    if ($productCount > 0) 
    {
        while($row = mysqli_fetch_array($sql_product)){ 
                 $ProductId = $row["id"];
                 $ProductDesignNo = $row["design_no"];
                 $ProductPrice = $row["price"];
                 $ProductDesignPhoto = $row["design_pic"];
                 $ProductType = $row["type"];
                 $NagType = $ProductType;
                 $ProductQuantity = $row["quantity"];
                 $ProductNotes = $row["notes"];
                 $Show = "product";
                 $NImage = $ProductDesignPhoto;
        }
    } else 
    {
        $sql_show = mysqli_query($con, "SELECT * FROM was_read_package where id='$id'");
        if (mysqli_num_rows($sql_show) > 0) 
        {
            // output data of each row
            while($row = mysqli_fetch_assoc($sql_show)) {
                 $Nagid = $row["id"];
                 $NagDesignNo = $row["design_no"];
                 $NagMeter = $row["meter"];
                 $NagType = $row["type"];
                 $NagQuantity = $row["quantity"];
                 $NagTotalQTY = $row["total_qty"];
                 $NagNote = $row["notes"];
                 $NagDesignPic = $row["design_pic"];
                 $sDateTime = $row["date_time"];
                 $sPackageStatus = $row["package_status"];
                 $Show = "nag";
                 $NImage = $NagDesignPic;

               }
        }
    }

    $result = mysqli_query($con, "SELECT max(id) ii FROM was_product");
    if (mysqli_num_rows($result) > 0) {
        // output data of each row
        while($row = mysqli_fetch_assoc($result)) {
                 $SerialNo= $row['ii'];
                 $SerialNo++;
        }
    }

if (isset($_POST['product_design_no']))
{
    
    if($_POST['product_design_no']=="" || $_POST['price']=="" || $_POST['type']==""  || $_POST['quantity']=="")
    {
        $locate = $locate."?error=Please Fill All Required Fields&slip=$GetSlipId&nagid=".$id."&qty=".$quantity;

        header("location: $locate"); 
        exit();
    }

    $EDesignNo = mysqli_real_escape_string($con, $_POST['product_design_no']);
    $EPrice = mysqli_real_escape_string($con, $_POST['price']);
    $EExisitingProduct = mysqli_real_escape_string($con, $_POST['exisitingProduct']);
    $EQuantity = mysqli_real_escape_string($con, $_POST['quantity']);
    $Enotes = mysqli_real_escape_string($con, $_POST['notes']);
    $Enotes = $Enotes . " <br/>".$ProductNotes;
    $Etype = mysqli_real_escape_string($con, $_POST['type']);
    $EShopId = $UShop;

    ///--------------------------------- new product mein add karna ho to 
    if($EExisitingProduct!="0")
    {
        //echo "EExisitingProduct 0 nai hey ";exit();

        //fetch product data 
        $sql_products = mysqli_query($con, "SELECT * FROM was_product where id='$EExisitingProduct'");
        if (mysqli_num_rows($sql_products) > 0) 
        {
            // output data of each row
            while($row = mysqli_fetch_assoc($sql_products)) 
            {
                     $PDesignNo = $row["design_no"];
                     $PQuantity = $row["quantity"];
                     $PNotes = $row["notes"];

                     $EoldQty = $EQuantity;

                     $EQuantity = $EQuantity + $PQuantity;
                     $Enotes = $Enotes . " <br/>" . $PNotes;

            }
        }

        $sqlUpdate = "UPDATE was_product set notes='$Enotes',quantity='$EQuantity',orig_qty='$EQuantity' where id='$EExisitingProduct';";
        if($con->query($sqlUpdate)===true)
        {
            echo "sqlUpdate ho gyaa <hr/>";
            $notificationSubject = $EoldQty." Pieces From Nag #".$EDesignNo." Added in Product ".$PDesignNo;
            $sql2 = "INSERT INTO was_notification (subject, activity_type, source_id, parent, date_time, status,shop_id) VALUES('$notificationSubject','product','$EExisitingProduct','$uid','$date','unread','$UShop'),('$notificationSubject','nags','$GetNagId','$uid','$date','unread','$EShopId')";
    
            if ($con->query($sql2) === TRUE) 
            {
                echo "sql2 ho gyaa <hr/>";

             ///////////// for making a story about nag 

                $nameForNagSubject = $EoldQty." Pieces From Nag #".$EDesignNo." Added in Product ".$PDesignNo;
                $nameForNagdetails = $EoldQty." Pieces From Nag #".$EDesignNo." Added in Product ".$PDesignNo."<br/><br/> Added By : ".$uFullName."<br/>Date - ".$date;
                $sqlstory= "INSERT INTO nag_story (nag_id, subject, details, quantity, type, left_qty,shop_id,user_id,date_time) VALUES('$GetNagId','$nameForNagSubject','$nameForNagdetails','$GetNagQty','Nag Serial Change','$GetNagQty','$UShop','$uid','$date')";
                if($con->query($sqlstory)===true)
                {
                    echo "sqlstory ho gyaa <hr/>";
                    // for nag story of product

                    $nameForNagSubject = "$EoldQty Pieces From $EDesignNo Added ";
                    $nameForNagdetails = "$EoldQty Pieces From <a href='show.php?id=$GetNagId&showt=nags'>$EDesignNo Added </a>";
                    $nameForNagdetails = mysqli_real_escape_string($con,$nameForNagdetails);

                    $sql1= "INSERT INTO product_story (nag_id, subject, details, quantity, type, left_qty,shop_id,user_id,date_time) VALUES('$EExisitingProduct','$nameForNagSubject','$nameForNagdetails','$EoldQty','recieve','$EQuantity','$EShopId','$uid','$date')";
                    if($con->query($sql1)===true)
                    {

                // end for nag story
                      header("location: packing_slips.php?recievestatus=ok&actionid=$GetSlipId&type=papproved&start=true"); 

                      exit();
                    }else
                    {
                        echo $con->error;
                        echo "these Problem Pleease contact your DEveloper ";exit();
                    }
                }// end sqlstory


                   
            }else
            {
              echo "Query mein error hey "; exit();
            }

        }// sqlupdate
                 //end fetch
    }else
    {

        //--------------------------------- end new product
        $EQuantity = $ProductQuantity + $EQuantity;
        
        $sqlUpdate = "UPDATE was_product set notes='$Enotes',quantity='$EQuantity',price='$EPrice' where design_no='$EDesignNo';";
        if($con->query($sqlUpdate)===true)
        {
            header("location: packing_slips.php?recievestatus=ok&actionid=$GetSlipId&type=papproved&start=true"); 
                                    exit();
        }else
        {
          echo "Query mein error hey "; exit();
        }
    }

}// END if (isset($_POST['product_design_no']))
/* -------------------------------------------------------------------------------------
 agr product kurta type hua tab ka code */
if (isset($_POST['kurtaProduct'])) 
{

    $EKurtaProduct = mysqli_real_escape_string($con, $_POST['kurtaProduct']);
    $EShop = mysqli_real_escape_string($con, $_POST['shop_id']);
    $EnewProduct = mysqli_real_escape_string($con, $_POST['newProduct']);
    $EShopArray = explode(" ",$EShop);
    $EShopId = $EShopArray[0];
    $EShopName = $EShopArray[1];
    $Enotes = mysqli_real_escape_string($con, $_POST['notes']);
    $date = date('Y-m-d H:i:s');
    $EPrice = (isset($_POST['price'])) ? $_POST['price'] : '0';
    $ECostPrice = (isset($_POST['cost_price'])) ? $_POST['cost_price'] : '0';
    $EType = (isset($_POST['type'])) ? $_POST['type'] : 'special-kurti';
    $EImage = (isset($_POST['image'])) ? $_POST['image'] : 'null.jpg';
    $EQuantity = (isset($_POST['quantity'])) ?  mysqli_real_escape_string($con, $_POST['quantity']) : '0';
    // echo "<pre>";print_r($_POST);die();

    if($EQuantity<1)
    {
       echo "You have to add Quantity Go back and try again ";exit();
    }

    if($EImage != "null.jpg" && $EKurtaProduct == '0')
    {
        copy("uploads/nags/".$EImage, "uploads/products/".$EImage);
    }
    if($EnewProduct!='0')
    {


        $sql_products = "INSERT INTO was_product (design_no,old_designid, price, cost_price,type,quantity, orig_qty, shortage_qty , design_pic, shop_id, user_id, notes,meter , date_time) VALUES('$EnewProduct','$Nagid','$EPrice','$ECostPrice','$EType','$EQuantity','$EQuantity','0','$EImage','$EShopId','$uid','$Enotes','0','$date')";
        if($con->query($sql_products) === TRUE)
        {
            $submitId = mysqli_insert_id($con);
            $EKurtaProduct = $submitId;
            // do something if you want n
            $storySubject = mysqli_real_escape_string($con,"Created Product While Reciveing Packing Slip # : $GetSlipId ");
            $storyDetails = mysqli_real_escape_string($con,"Created Product While Reciveing Packing Slip # : $GetSlipId  <br/> 0 Pieces  ");
 
                 $sql_productstorey = mysqli_query($con, "INSERT INTO product_story (nag_id,subject,details,quantity,type,left_qty, shop_id, user_id, date_time) VALUES('$EKurtaProduct','$storySubject','$storyDetails','$EQuantity','product-created','0','$UShop','$uid','$date')");
                  header("location: packing_slips.php?recievestatus=ok&actionid=$GetSlipId&type=papproved&start=true"); 
                                    exit();
        }else
        {
            echo "theres error while while creating Product please contact developer :) ";exit();
        }

    }else
    {
        $EnterQty = $EQuantity ;

        $sql_products = mysqli_query($con, "SELECT * FROM was_product where id='$EKurtaProduct'");
        if (mysqli_num_rows($sql_products) > 0) 
        {
            // output data of each row
            while($row = mysqli_fetch_assoc($sql_products)) 
            {
                     $PQuantity = $row["quantity"];

                     $EQuantity = $EQuantity + $PQuantity;

            }
        }else
        {
            echo "Product not found Please Contact Developer ";die;
        }
        $sqlUpdate = "UPDATE was_product set notes='$Enotes',quantity='$EQuantity' where id='$EKurtaProduct';";
        if($con->query($sqlUpdate)===true)
        {
            // for nag story of product
            $nameForNagSubject = "$EQuantity Pieces From $NagDesignNo Added ";
            $nameForNagdetails = "$EQuantity Pieces From <a href='show.php?id=$Nagid&showt=nags'>$NagDesignNo Added </a>";
            $nameForNagdetails = mysqli_real_escape_string($con,$nameForNagdetails);

            $sql1= "INSERT INTO product_story (nag_id, subject, details, quantity, type, left_qty,shop_id,user_id,date_time) VALUES('$EKurtaProduct','$nameForNagSubject','$nameForNagdetails','$EnterQty','recieve','$EQuantity','$EShopId','$uid','$date')";
            if($con->query($sql1)===true)
            {

            // end for nag story
                 header("location: packing_slips.php?recievestatus=ok&actionid=$GetSlipId&type=papproved&start=true"); 
                                    exit();
            }else
            {
                echo $con->error;
                echo "these Problem Pleease contact your DEveloper ";exit();
            }


                   
        }else
        {
          echo "Query mein error hey "; exit();
        }
    }// else part enewnag ka 0 nai hey jo
} /* END if (isset($_POST['kurtaProduct'])) 
  start agr product three piece hua to 
  ------------------------------------------------------------------------------------------*/
else if (isset($_POST['design_no'])) 
{
    
    if($_POST['design_no']=="" || $_POST['price']=="")
    {
        $locate = $locate."?error=Please Fill All Required Fields&slip=$GetSlipId&nagid=".$id."&qty=".$quantity;

        header("location: $locate"); 
        exit();
    }
    if(isset($_POST['newSerialNo']))
    {
        $EnewSerialNo = mysqli_real_escape_string($con, $_POST['newSerialNo']);
    }else
    {
        $EnewSerialNo = mysqli_real_escape_string($con, $_POST['newProduct']);
    }

    $EDesignNo = mysqli_real_escape_string($con, $_POST['design_no']);
    $EExisitingProduct = mysqli_real_escape_string($con, $_POST['exisitingProduct']);
    $EPrice = mysqli_real_escape_string($con, $_POST['price']);
    $EMeter = mysqli_real_escape_string($con, $_POST['meter']);
    $EQuantity = mysqli_real_escape_string($con, $_POST['quantity']);
    $EShortageQty = 0;
    $EShop = mysqli_real_escape_string($con, $_POST['shop_id']);
    $Enotes = mysqli_real_escape_string($con, $_POST['notes']);
    $Etype = mysqli_real_escape_string($con, $_POST['type']);
    $Ecost_price = mysqli_real_escape_string($con, $_POST['cost_price']);
    $NagType = $Etype;
    $EShopArray = explode(" ",$EShop);
    $EShopId = $EShopArray[0];
    $EShopName = $EShopArray[1];
    $date = date('Y-m-d H:i:s');
      
    $EnewSerialNo = $EnewSerialNo;
     // for shortage section ///
        // if($EShortageQty=="")
        // {
        //   $EShortageQty=0;
        // }
    $EShortType = mysqli_real_escape_string($con, $_POST['shortage_type']);
    $EShortageDetails = " ";

    if($EShortType=="kurta")
    {
        // $EShortageQty = mysqli_real_escape_string($con, $_POST['shortage_qty']);


    }else if($EShortType=="3piece")
    {

        // $EShortageQty = mysqli_real_escape_string($con, $_POST['shortage_qty']);
        

        
    }// if wala part end ho rha yaha for Eshorttype
    else
    {
        $EShortKurta = 0;
        $Eto_short_kurta = "null";

        $EShortKameez = 0;
        $Eto_short_kameez = "null";

        $EShortShalwar = 0;
        $Eto_short_shalwar = "null";

        $EShortDuppata = 0;
        $Eto_short_dupatta = "null";
        // ye sai karna
         $EMillShortKurta = 0;
        $Eto_Mill_short_kurta = "null";
        $EMillShortKameez = 0;
        $Eto_Mill_short_kameez = "null";
        $EMillShortShalwar = 0;
        $Eto_Mill_short_shalwar = "null";
        $EMillShortDuppata = 0;
        $Eto_Mill_short_dupatta = "null";
    }
     // end shortage section // 

    if($EExisitingProduct!="0")
    {
        //echo "EExisitingProduct 0 nai hey ";exit();

        //fetch product data 
        $sql_products = mysqli_query($con, "SELECT * FROM was_product where id='$EExisitingProduct'");
        if (mysqli_num_rows($sql_products) > 0) 
        {
            // output data of each row
            while($row = mysqli_fetch_assoc($sql_products)) 
            {
                     $PDesignNo = $row["design_no"];
                     $PQuantity = $row["quantity"];
                     $PNotes = $row["notes"];

                     $EoldQty = $EQuantity;

                     $EQuantity = $EQuantity + $PQuantity;
                     $Enotes = $Enotes . " <br/>" . $PNotes;

            }
        }

        $sqlUpdate = "UPDATE was_product set notes='$Enotes',quantity='$EQuantity',orig_qty='$EQuantity' where id='$EExisitingProduct';";
        if($con->query($sqlUpdate)===true)
        {
            // echo "sqlUpdate ho gyaa <hr/>";

            $notificationSubject = $EoldQty." Pieces From Nag #".$EDesignNo." Added in Product ".$PDesignNo;
            $sql2 = "INSERT INTO was_notification (subject, activity_type, source_id, parent, date_time, status,shop_id) VALUES('$notificationSubject','product','$EExisitingProduct','$uid','$date','unread','$UShop'),('$notificationSubject','nags','$GetNagId','$uid','$date','unread','$EShopId')";

            if ($con->query($sql2) === TRUE) 
            {
                // echo "sql2 ho gyaa <hr/>";

                 ///////////// for making a story about nag 

                $nameForNagSubject = $EoldQty." Pieces From Nag #".$EDesignNo." Added in Product ".$PDesignNo;
                $nameForNagdetails = $EoldQty." Pieces From Nag #".$EDesignNo." Added in Product ".$PDesignNo."<br/><br/> Added By : ".$uFullName."<br/>Date - ".$date;
                $sqlstory= "INSERT INTO nag_story (nag_id, subject, details, quantity, type, left_qty,shop_id,user_id,date_time) VALUES('$GetNagId','$nameForNagSubject','$nameForNagdetails','$GetNagQty','Nag Serial Change','$GetNagQty','$UShop','$uid','$date')";

                if($con->query($sqlstory)===true)
                {
                    // echo "sqlstory ho gyaa <hr/>";

                    // for nag story of product

                    $nameForNagSubject = "$EoldQty Pieces From $EDesignNo Added ";
                    $nameForNagdetails = "$EoldQty Pieces From <a href='show.php?id=$GetNagId&showt=nags'>$EDesignNo Added </a>";
                    $nameForNagdetails = mysqli_real_escape_string($con,$nameForNagdetails);

                    $sql1= "INSERT INTO product_story (nag_id, subject, details, quantity, type, left_qty,shop_id,user_id,date_time) VALUES('$EExisitingProduct','$nameForNagSubject','$nameForNagdetails','$EoldQty','recieve','$EQuantity','$EShopId','$uid','$date')";
                    if($con->query($sql1)===true)
                    {

                            // end for nag story
                          header("location: packing_slips.php?recievestatus=ok&actionid=$GetSlipId&type=papproved&start=true"); 
                          die();
                    }else
                    {
                        echo $con->error;
                        echo "these Problem Pleease contact your DEveloper ";exit();
                    }
                }// end sqlstory
            }else
            {
              echo "Query mein error hey "; exit();
            }

        }// sqlupdate
         //end fetch

    }else if($EnewSerialNo!="0")
    {
        ////////////////////////////////
         $newname = "null.jpg";
        $newname = "product_".$NagType."_" . $EnewSerialNo ."_pid-".$SerialNo."_S_".$UShop.".jpg";
        if(!empty($_FILES["fileToUpload"]["name"])) // yaha sy kam shuru karna hey 
        {
                // Place image in the folder 
                $newname = "product_".$NagType."_" . $EnewSerialNo ."_pid-".$SerialNo."_S_".$UShop.".jpg";

            // Image Upload Code written here 
            $target_dir = "uploads/products/";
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
                        $path = "uploads/products/";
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

        }else
        {
            if($NagDesignPic!="null.jpg")
            {
                $copyFrom = "uploads/nags/".$NagDesignPic;
                $copyTo = "uploads/products/".$newname;
              copy($copyFrom, $copyTo);
            }else
            {
            $newname = "null.jpg";

            }

        }

        // image code ends here
        $NagNote .="<br/> Total <strong>". $quantity." Piece </strong> Send to Shop After Packing ( Slip # : S-".$GetSlipId." )";
        $sqlUpdate = "UPDATE was_package set notes='$NagNote' where id='$GetNagId';";
        if($con->query($sqlUpdate)===true)
        {
            $sql = "INSERT INTO was_product (design_no,old_designid, price, cost_price,type,quantity, orig_qty, shortage_qty , design_pic, shop_id, user_id, notes,meter , date_time) VALUES('$EnewSerialNo','$Nagid','$EPrice','$Ecost_price','$NagType','$EQuantity','$EQuantity','$EShortageQty','$newname','$EShopId','$uid','$Enotes','$EMeter','$date')";
            if ($con->query($sql) === TRUE) 
            {

                 //for notification 
                $submitId = mysqli_insert_id($con);
                $notificationSubject = $EQuantity." Pieces From Nag #".$EDesignNo." Added in Shop ".$EShopName;
                $sql2 = "INSERT INTO was_notification (subject, activity_type, source_id, parent, date_time, status,shop_id) VALUES('$notificationSubject','product','$submitId','$uid','$date','unread','$UShop'),('$notificationSubject','nags','$submitId','$uid','$date','unread','$EShopId')";
    
                if ($con->query($sql2) === TRUE) 
                {
                    ///////////// for making a story about nag 

                    $nameForNagSubject = $EQuantity." Pieces From Nag #".$EDesignNo." Added in Shop ".$EShopName;
                    $nameForNagdetails = $EQuantity." Pieces From Nag #".$EDesignNo." Added in ".$EShopName."<br/>Design No Change to <strong>".$EnewSerialNo." </strong><br/> Added By : ".$uFullName."<br/>Date - ".$date;
                    $sqlstory= "INSERT INTO nag_story (nag_id, subject, details, quantity, type, left_qty,shop_id,user_id,date_time) VALUES('$submitId','$nameForNagSubject','$nameForNagdetails','$GetNagQty','Nag Serial Change','$GetNagQty','$UShop','$uid','$date')";

                    // for making a product history 
                    $sqlProdcutstory= "INSERT INTO product_story (nag_id, subject, details, quantity, type, left_qty,shop_id,user_id,date_time) VALUES('$submitId','$nameForNagSubject','$nameForNagdetails','$GetNagQty','Nag Serial Change','$GetNagQty','$UShop','$uid','$date')";
                    $con->query($sqlProdcutstory);
                    if($con->query($sqlstory)===true)
                    {
             
                                        header("location: packing_slips.php?recievestatus=ok&actionid=$GetSlipId&type=papproved&start=true"); 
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
}//END if(isset($_GET['nagid']))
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

                                <div id="form1" class="panel-body visible">
                                <div class="well well-sm">
                                       
                                       
                          <? if($Show == "product")
                          { 
                                if($NagType=="Kurta")
                                {
                                    $kurtaProductList = "";
                                    $sql_kurtaProductList = mysqli_query($con, "SELECT * FROM was_product where type='classic-kurti' or type='kurti' or type='net-kurti' or type='special-kurti' ORDER BY date_time desc");
                                    $productCount = mysqli_num_rows($sql_kurtaProductList); // count the output amount
                                    if ($productCount > 0) 
                                    {
                                        while($row = mysqli_fetch_array($sql_kurtaProductList))
                                        { 
                                                 $Pid = $row["id"];
                                                 $PDesignNo = $row["design_no"];
                                                 $PQty = $row["quantity"];
                                                 $PNotes = $row["notes"];
                                                 $kurtaProductList .= "  <option value='$Pid'>$PDesignNo ($PQty Pieces In Stock) </option> ";
                                        }
                                    } else 
                                    {
                                        $kurtaProductList = " <option value='0' >Pleasee Add One Before adding this </option> ";
                                    }

                                }
                                else
                                {
                                   $kurtaProductList = "<option value='0'>Select Product</option>";
                                    $sql_kurtaProductList = mysqli_query($con, "SELECT * FROM was_product where type<>'classic-kurti' or type<>'kurti' or type<>'net-kurti' or type<>'special-kurti' ORDER BY date_time desc");
                                 
                                      $productCount = mysqli_num_rows($sql_kurtaProductList); // count the output amount
                                    if ($productCount > 0) {
                                        while($row = mysqli_fetch_array($sql_kurtaProductList)){ 
                                                 $Pid = $row["id"];
                                                 $PDesignNo = $row["design_no"];
                                                 $PQty = $row["quantity"];
                                                 $PNotes = $row["notes"];
                                                 $kurtaProductList .= "  <option value='$Pid'>$PDesignNo ($PQty Pieces In Stock) </option> ";
                                        }
                                    } else {
                                        $kurtaProductList = " <option value='0'>Pleasee Add One Before adding this </option> ";
                                    }  
                                }
                            ?>
                                   <h4>This Nag Is Already Found So You have to Add That Quantity in Existing Nag (Ye NAg Ka DesignNo Sy Already Product Ban Chuka hey so usi Product Mein Ye Quantity Add Ho gi ) </h4>
                                    </div>
                                  <div id="Form1" >

                                   <form name="entry1_form" action="<? echo $locate."?slip=$GetSlipId&nagid=$GetNagId&qty=$GetNagQty"; ?>"  onsubmit="return btnsubmt();" method="post" enctype="multipart/form-data">
                                    <div class="form-group col-md-6">
                                            <label class="control-label"><strong>Product<span class="text-danger">*</span></strong></label>
                                           
                                            <input type="text" id="product_design_no" name="product_design_no" value="<? echo $ProductDesignNo; ?>" class="form-control"  readonly>
                                                
                                            
                                    </div>
                                    <div class="form-group col-md-6">
                                   
                                            <label class="control-label"><strong>Or Add in Product<span class="text-danger">*</span></strong> <span class="text-info">(This Will Add Quantity in This Product)</span></label>
                                           <select id="exisitingProduct" name="exisitingProduct" class="form-control">
                                           <? echo $kurtaProductList; ?>
                                           </select>
                                           <input type="text" id="image" name="image" value="<?=$NImage;?>" value="" class="form-control hide" >
                                            <a href="uploads/nags/<?=$NImage;?>" target="_blank"><img src="uploads/nags/<?=$NImage;?>" width='75px' /></a>
                                    </div>
                                   

                                    <div class="form-group col-md-3">
                                            <label class="control-label"><strong>Price<span class="text-danger">*</span></strong></label>
                                           
                                            <input type="number" id="price" name="price" value="<? echo $ProductPrice; ?>"  class="form-control" >
                                                
                                            
                                    </div>

                                    <div class="form-group col-md-3">
                                            <label class="control-label"><strong>Type <span class="text-danger">*</span></strong> <span class="text-info">(Type of This Product)</span> </strong></label>
                                            <input type="text" id="type" name="type" value="<? echo $ProductType; ?>"  class="form-control" >
                                           
                                                
                                            
                                    </div>
                                   
                                 <div class="row">

                                    <div class="form-group col-md-3">
                                            <label class="control-label"><strong>Quantity<span class="text-danger">*</span></strong></label>
                                           
                                            <input type="number" id="quantity" name="quantity" value="<? echo $quantity; ?>" class="form-control" >
                                                
                                            
                                    </div>
                                     <div class="form-group col-md-3">
                                            <label for="exampleInputEmail1" class="control-label"><strong>Shortage Type </strong></label>
                                           <select id="shortage_type" name="shortage_type" onchange="getComboA(<? echo $GetNagId; ?>)" class="js-states form-control">
                                             <option value="0">
                                               Select Type
                                             </option>
                                             <option value="<? echo $ProductType; ?>">
                                               <? echo $ProductType; ?>
                                             </option>
                                           </select>
                                            
                                        </div>
                                    <div id="container" class="col-md-12"></div>


                                  </div>

                                    <div class="form-group col-md-6">
                                           <a href="uploads/products/<? echo $ProductDesignPhoto; ?>" target="_blank"><img src="uploads/products/<? echo $ProductDesignPhoto; ?>" width="20%" /></a>
                                            
                                    </div>

                                    <div class="form-group col-md-6">
                                            <label class="control-label"><strong>Note</strong></label>
                                           
                                           <textarea class="form-control" name="notes" id="notes">Additional <? echo $quantity; ?> Pieces Added After Recieving From Packing  </textarea>
                                            
                                    </div>

                                     <div class="form-group col-md-12">
                                         <?
                                        if(isset($_SESSION["packingBulkSlips"]))
                                        {
                                            $slipCurrentIndex = $_SESSION["packingBulkSlipsIndex"];
                                            $slipsArr = $_SESSION["packingBulkSlips"];

                                            $btnText = "UPDATE Nag-".$slipsArr[$slipCurrentIndex]['nagid'] . " (" .$slipCurrentIndex."/".count($slipsArr).")";
                                        }else
                                        {
                                            $btnText = "UPDATE +";
                                        }
                                        ?>
                                    <input type="submit" value="<?=$btnText;?>" name="submit"  class="btn btn-success btn-addon btn-lg col-md-12 " id="btnsbm"  >
                                    <script type="text/javascript">
                                        function btnsubmt()
                                        {
                                            var nagQTY ="<?=$GetNagQty;?>";
                                            if(parseInt($("#quantity").val()) != parseInt(nagQTY))
                                            {
                                                alert("Please Enter Valid Qty Qty to Approve is "+nagQTY);
                                                return(false);
                                            }
                                           var btnsbm = document.getElementById("btnsbm");
                                           btnsbm.className = "btn btn-success btn-addon m-b-sm disabled";

                                        }
                                    </script>      
                                             </div>
                                             </form>
                                </div>
                                  </div>

                                  <? }else if($Show == "nag"){ 

                                    if($NagType=="Kurta")
                                    {
                                      $kurtaProductList = "<option value='0'> Select Product </option>";
                                      $sql_kurtaProductList = mysqli_query($con, "SELECT * FROM was_product ORDER BY date_time ASC");
                                     
                                      $productCount = mysqli_num_rows($sql_kurtaProductList); // count the output amount
                                        if ($productCount > 0) {
                                            while($row = mysqli_fetch_array($sql_kurtaProductList)){ 
                                                     $Pid = $row["id"];
                                                     $PDesignNo = $row["design_no"];
                                                     $PQty = $row["quantity"];
                                                     $PNotes = $row["notes"];
                                                     $kurtaProductList .= "  <option value='$Pid'>$PDesignNo ($PQty Pieces In Stock) </option> ";
                                            }
                                        } else {
                                            $kurtaProductList = " <option value='0'>Pleasee Add One Before adding this </option> ";
                                        }

                                        ?>
                                       <div id="Form2" >
                                   <form name="entry1_form" action="<? echo $locate."?slip=$GetSlipId&nagid=$GetNagId&qty=$GetNagQty"; ?>" onsubmit="return btnsubmt();" method="post" enctype="multipart/form-data">
                                    <div class="form-group col-md-12">
                                            <label class="control-label"><strong>Design No<span class="text-danger">*</span></strong></label>
                                           
                                            <input type="text" id="design_no" name="design_no" value="<? echo $NagDesignNo; ?>" class="form-control"  readonly>
                                                
                                            
                                    </div>
                                    <div class="form-group col-md-2">
                                   
                                            <label class="control-label"><strong>Add in Product<span class="text-danger">*</span></strong> <span class="text-info">(  Add qty  ) kurta</span></label>
                                           <select id="kurtaProduct" name="kurtaProduct" class="form-control m-b-sm">
                                           <? echo $kurtaProductList; ?>
                                           </select>
                                    </div>
                                    <div class="form-group col-md-2">
                                   
                                            <label class="control-label"><strong>New Design Serial #<span class="text-danger">*</span></strong> <span class="text-info"> </span></label>
                                            <input type="text" id="newProduct" name="newProduct" value="0" placeholder="Example ( Krisma , Khaadi) " class="form-control" >
                                            <input type="text" id="image" name="image" value="<?=$NImage;?>" value="" class="form-control hide" >
                                            <a href="uploads/nags/<?=$NImage;?>" target="_blank"><img src="uploads/nags/<?=$NImage;?>" width='75px' /></a>
                                    </div>
                                    <div class="form-group col-md-2">
                                            <label class="control-label"><strong>Price<span class="text-danger">*</span></strong></label>
                                           
                                            <input type="number" id="price" name="price" value=" "  class="form-control" >
                                                
                                            
                                    </div>
                                    <div class="form-group col-md-2">
                                             <label class="control-label"><strong>Cost Price<span class="text-danger">*</span></strong></label>
                                           
                                            <input type="number" id="cost_price" name="cost_price" value="0" class="form-control req" >
                                    </div>
                                    <div class="form-group col-md-3">
                                            <label class="control-label"><strong>Type <span class="text-danger">*</span></strong> <span class="text-info">(Type of This Product)</span> </strong></label>
                                            <input type="text" id="type" name="type" value="<?=$NagType;?>" placeholder="three-piece or "  class="form-control" >
                                           
                                                
                                            
                                    </div>

                                    <div class="form-group col-md-2">

                                            <label class="control-label"><strong>Quantity<span class="text-danger">*</span></strong></label>
                                           
                                            <input type="number" id="quantity" name="quantity" value="<? echo $quantity; ?>" class="form-control" >
                                                
                                            
                                    </div>
                                      <div class="form-group col-md-2">
                                            <label for="exampleInputEmail1" class="control-label"><strong>Shortage Type </strong></label>
                                           <select id="shortage_type" name="shortage_type" onchange="getComboA(<? echo $GetNagId; ?>)" class="js-states form-control">
                                             <option value="0">
                                               Select Type
                                             </option>
                                             <option value="<? echo $NagType; ?>">
                                               <? echo $NagType; ?>
                                             </option>
                                           </select>
                                            
                                        </div>

                                     <div class="form-group col-md-12 hidden">
                                            <label for="exampleInputEmail1" class="control-label"><strong>Shortage Type </strong></label>
                                           <select id="shortage_type" name="shortage_type" onchange="getComboA(<? echo $GetNagId; ?>)" class="js-states form-control">
                                             <option value="kurta">
                                               kurta
                                             </option>
                                           </select>
                                            
                                        </div>


                                  

                                    <div class="form-group col-md-2">
                                            <label class="control-label"><strong>Shop <span class="text-danger">*</span></strong> <span class="text-info"> </span> </strong></label>
                                           
                                            <select name="shop_id" class="form-control">
                                              <? echo $shop_list; ?>
                                            </select>
                                                
                                            
                                    </div>

                                    <div class="form-group col-md-2">
                                            <label class="control-label"><strong>Note</strong></label>
                                           
                                           <textarea class="form-control" name="notes" id="notes"> Addition <? echo $quantity; ?> Added in This Product After Receve from packing </textarea>
                                            
                                    </div>
                                    <div class="form-group col-md-12">
                                        <?
                                        if(isset($_SESSION["packingBulkSlips"]))
                                        {
                                            $slipCurrentIndex = $_SESSION["packingBulkSlipsIndex"];
                                            $slipsArr = $_SESSION["packingBulkSlips"];
                                            $TotalCount = $_SESSION["packingBulkSlipsTotalCount"];

                                            $btnText = "Approve Nag-".$slipsArr[$slipCurrentIndex]['nagid'] . " (" .($slipCurrentIndex+1)."/".$TotalCount.")";
                                        }else
                                        {
                                            $btnText = "Approve";
                                        }
                                        ?>
                                        <input type="submit" value="<?=$btnText?>" name="submit"  class="btn btn-success btn-addon btn-lg col-md-12 " id="btnsbm" >
                                        <script type="text/javascript">
                                            function btnsubmt()
                                            {
                                                var nagQTY ="<?=$GetNagQty;?>";
                                                if(parseInt($("#quantity").val()) != parseInt(nagQTY))
                                                {
                                                    alert("Please Enter Valid Qty Qty to Approve is "+nagQTY);
                                                    return(false);
                                                }
                                               var btnsbm = document.getElementById("btnsbm");
                                               btnsbm.className = "btn btn-success btn-addon m-b-sm disabled";

                                            }
                                        </script>      
                                     </div>
                                    <div id="container" class="col-md-12"></div>

                                       
                                     
                                             </form>
                                </div>



                                      <? }else{ 


 $kurtaProductList = "<option value='0'>Select Product</option>";
    $sql_kurtaProductList = mysqli_query($con, "SELECT * FROM was_product where type<>'classic-kurti' or type<>'kurti' or type<>'net-kurti' or type<>'special-kurti' ORDER BY date_time desc");
 
  $productCount = mysqli_num_rows($sql_kurtaProductList); // count the output amount
if ($productCount > 0) {
    while($row = mysqli_fetch_array($sql_kurtaProductList)){ 
             $Pid = $row["id"];
             $PDesignNo = $row["design_no"];
             $PQty = $row["quantity"];
             $PNotes = $row["notes"];
             $kurtaProductList .= "  <option value='$Pid'>$PDesignNo ($PQty Pieces In Stock) </option> ";
    }
} else {
    $kurtaProductList = " <option value='0'>Pleasee Add One Before adding this </option> ";
}
                                        ?>
                                   <p>Please Upload Design Photo for Approve this Nag</p>
                                    </div>
                                  <div id="Form2" >
                                   <form name="entry1_form" action="<? echo $locate."?slip=$GetSlipId&nagid=$GetNagId&qty=$GetNagQty"; ?>" onsubmit="return btnsubmt();" method="post" enctype="multipart/form-data">
                                    <div class="form-group col-md-12">
                                            <label class="control-label"><strong>Design No<span class="text-danger">*</span></strong></label>
                                           
                                            <input type="text" id="design_no" name="design_no" value="<? echo $NagDesignNo; ?>" class="form-control"  readonly>
                                                <input type="text" id="image" name="image" value="<?=$NImage;?>" value="" class="form-control hide" >
                                            <a href="uploads/nags/<?=$NImage;?>" target="_blank"><img src="uploads/nags/<?=$NImage;?>" width='75px' /></a>
                                            
                                    </div>
                                    <div class="form-group col-md-2">
                                   
                                            <label class="control-label"><strong>Add in Product<span class="text-danger">*</span></strong> <span class="text-info">( Add QTY)  </span></label>
                                           <select id="exisitingProduct" name="exisitingProduct" class="form-control req">
                                           <? echo $kurtaProductList; ?>
                                           </select>
                                    </div>
                                    <div class="form-group col-md-2">
                                   
                                            <label class="control-label"><strong>New Design Serial #<span class="text-danger">*</span></strong> <span class="text-info"> </span></label>
                                            <input type="text" id="newSerialNo" name="newSerialNo" value="0" placeholder="Example ( Krisma , Khaadi) " class="form-control req" >
                                    </div>

                                    <div class="form-group col-md-2">
                                            <label class="control-label"><strong>Price<span class="text-danger">*</span></strong></label>
                                           
                                            <input type="number" id="price" name="price"  value="0" placeholder="example ( 12.00 )" class="form-control req" >
                                                
                                            
                                    </div>

                                    <div class="form-group col-md-2">
                                            <label class="control-label"><strong>Type <span class="text-danger">*</span></strong> <span class="text-info">(Type of This Product)</span> </strong></label>
                                            <input type="text" id="type" name="type" placeholder="Example( Kurti, Kurti Classic , Three Piece)" value=" <? echo $NagType; ?> " class="form-control req" >
                                           
                                                
                                            
                                    </div>
                                    <div class="form-group col-md-2">
                                            <label class="control-label"><strong>Meter<span class="text-danger">*</span></strong></label>
                                           
                                            <input type="number" id="meter" name="meter" placeholder="example ( 12.00 )" value="<? echo $NagMeter; ?>" class="form-control req" >
                                                
                                            
                                    </div>
                                

                                    <div class="form-group col-md-2">

                                            <label class="control-label"><strong>Quantity<span class="text-danger">*</span></strong></label>
                                           
                                            <input type="number" id="quantity" name="quantity" value="<? echo $quantity; ?>" class="form-control req" >
                                                
                                            
                                    </div>

                                    
                                      <div class="form-group col-md-2">
                                            <label for="exampleInputEmail1" class="control-label"><strong>Shortage Type </strong></label>
                                           <select id="shortage_type" name="shortage_type" onchange="getComboA(<? echo $GetNagId; ?>)" class="js-states form-control ">
                                             <option value="0">
                                               Select Type
                                             </option>
                                             <option value="three-piece">
                                               Three Piece
                                             </option>
                                           </select>
                                            
                                        </div> 

                                    <div class="form-group col-md-2">
                                             <label class="control-label"><strong>Cost Price<span class="text-danger">*</span></strong></label>
                                           
                                            <input type="number" id="cost_price" name="cost_price" value="0" class="form-control req" >
                                                
                                            
                                    </div>

                                    <div class="form-group col-md-2">
                                            <label class="control-label "><strong>Shop <span class="text-danger">*</span></strong> <span class="text-info"> </span> </strong></label>
                                           
                                            <select name="shop_id" class="form-control">
                                              <? echo $shop_list; ?>
                                            </select>
                                                
                                            
                                    </div>

                                    <div class="form-group col-md-2">
                                            <label class="control-label"><strong>Note</strong></label>
                                           
                                           <textarea class="form-control" name="notes" id="notes"></textarea>
                                            
                                    </div>
                                      <div class=" form-group col-md-2">
                                              <label for="slipPhoto" class="control-label"><strong>Design Photo</strong></label>
                                              <div style="position:relative;">
                                              <a class='btn btn-primary col-md-12' href='javascript:;'>
                                              Choose File...
                                              <input type="file" name="fileToUpload" id="fileToUpload" style='position:absolute;z-index:2;top:0;left:0;filter: alpha(opacity=0);-ms-filter:"progid:DXImageTransform.Microsoft.Alpha(Opacity=0)";opacity:0;background-color:transparent;color:transparent;' name="file_source" size="40"  onchange='$("#upload-file-info").html($(this).val());'>
                                              </a>
                                              &nbsp;
                                              <span class='label label-info' id="upload-file-info"></span>
                                              </div>
                                        </div>
                                         <div class="form-group col-md-2">
                                            <br/>
                                            <input type="submit" value="Approve +" name="submit"  class="btn btn-success btn-addon m-b-sm col-md-12" id="btnsbm"  >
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

                                                    var nagQTY ="<?=$GetNagQty;?>";
                                                    if(parseInt($("#quantity").val()) != parseInt(nagQTY))
                                                    {
                                                        alert("Please Enter Valid Qty Qty to Approve is "+nagQTY);
                                                        return(false);
                                                    }

                                                     if(!isOk)
                                                     {
                                                       alert("Please Fill All Required fields");
                                                     }else
                                                     {

                                                      var btnsbm = document.getElementById("btnsbm");
                                                     btnsbm.className = "btn btn-success btn-addon m-b-sm disabled";
                                                     }
                                                    return isOk;
                                                   var btnsbm = document.getElementById("btnsbm");
                                                   btnsbm.className = "btn btn-success btn-addon m-b-sm disabled";

                                                }
                                            </script>      
                                         </div>

                                    <div id="container" class="col-md-12"></div>
                     </form>
                                </div>
                                  </div>
                                  <? } }?>

                                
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

         function getComboA(selectObject) {
    var value = selectObject;  
   
      var container = document.getElementById("container");

      while (container.hasChildNodes()) {
                container.removeChild(container.lastChild);
            }

      var iframe = document.createElement('iframe');
              iframe.setAttribute('width', '100%'); 
              iframe.setAttribute('height', '250'); 

            iframe.src = 'wapsi_approve.php?id='+value;
            container.appendChild(iframe);
  }

            function adjust_qty()
            {
                 var quantity = document.getElementById("quantity");
                 var shortage_qty = document.getElementById("shortage_qty");
                 var notes = document.getElementById("notes");

                 quantity.value = quantity.value - shortage_qty.value;
                 notes.value = "Shortage of "+ shortage_qty.value +" Pieces While Recieving From Packing ";

            }
            function check_shortage()
           {

             var shortage_type = document.getElementById("shortage_type");
             var shortage_three_div = document.getElementById("shortage_three_div");
             var shortage_div = document.getElementById("shortage_div");

             

             var check = shortage_type.options[shortage_type.selectedIndex].value;
            
             if(check == 0)
             {

              shortage_three_div.className  = "hidden col-md-12 well well-sm";
              shortage_div.className  = "hidden col-md-12 well well-sm";

             }else if(check == "kurta")
             {
              shortage_three_div.className  = "hidden col-md-12 well well-sm";
              shortage_div.className  = "visible col-md-12 well well-sm";
              
             }else{

              shortage_three_div.className  = "visible col-md-12 well well-sm";
              shortage_div.className  = "hidden col-md-12 well well-sm";
              

             }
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
        <script src="assets/plugins/summernote-master/summernote.min.js"></script>
        <script src="assets/plugins/bootstrap-datepicker/js/bootstrap-datepicker.js"></script>
        <script src="assets/plugins/bootstrap-colorpicker/js/bootstrap-colorpicker.js"></script>
        <script src="assets/js/modern.min.js"></script>
        <script src="assets/plugins/select2/js/select2.min.js"></script>
        <script src="assets/js/pages/form-elements.js"></script>
        <script src="assets/js/pages/form-select2.js"></script>
        
    </body>
</html>