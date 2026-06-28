<?php
include('../connect_to_mysql.php') ;
include('../session.php');

$locate = "add_slips.php";

// for checking the page if its authenticate for this page or not 
checkPage($locate);

 

$showSending = false;
if (isset($_GET['sending'])) {
    $SendingId = $_GET['sending'];
    $showSending=true;
  }

$showUpdate = false;
 
$max_id=0;
$all_ok = 0;
$sql = 
$result = mysqli_query($con, "SELECT max(id) ii FROM was_slips");
if (mysqli_num_rows($result) > 0) {
    // output data of each row
    while($row = mysqli_fetch_assoc($result)) {
        $max_id= $row['ii'];
        $max_id++;
    }
} 
  
$newname_Foruser = "null.jpg";
$newname_ForSlip = "null.jpg";
// echo "<pre>";print_r($_FILES); 
// echo "<pre>";print_r($_POST);die();
if (isset($_POST['slip'])) {
    
    if($_POST['slip']=="" || $_POST['slip_type']==""  )
    {
      header("location: $locate?error=You have to fill All Fields For Entry Please Try Again ");
      exit();
    }

    $Eslip = mysqli_real_escape_string($con, $_POST['slip']);
    
    $Eslip_type = mysqli_real_escape_string($con, $_POST['slip_type']);
    $Erec_nameArr =$_POST['reciever_name']; 
    $EBulkCode = RandomId();
    $i=0;
    while($i<count($Erec_nameArr))
    { 
      $Erec_name = mysqli_real_escape_string($con, $_POST['reciever_name'][$i]);
      $Edesignno = mysqli_real_escape_string($con, $_POST['Nag'][$i]);
      $Epiece_qty = mysqli_real_escape_string($con, $_POST['piece_qty'][$i]);
      $EsendTo = mysqli_real_escape_string($con, $_POST['send_to'][$i]);
      if(isset($_POST['code'][$i]))
      {
        $Ecode = mysqli_real_escape_string($con, $_POST['code'][$i]);
      }else
      {
         
        $Ecode = "c".getSlipCode();
      }
      $EnagArray = explode("@",$Edesignno);
      $EnagId = $EnagArray[0];
      $EtotalQty = $EnagArray[1];
      $ConsatantNagQuantity = $EnagArray[2];

      $EshopId = $UShop;
      $EuId = $uid;
      $Approved_By = 0;
      $EShortageQty = 0;
      $oldCode = 0;
      $ESlipShortageDetails ="";

        
      $date = date('Y-m-d H:i:s');

      if($EsendTo == 0)
      {
         //  $sql = "INSERT INTO was_accounts (name,total,total_limit,user_id,shop_id,status,type,notes, date_time,mobile) VALUES('$EsendTo1','0','0','$uid','$UShop','open','Company-Emb','User Account Created While Adding Slip Embroidery','$date','0')";
         //  if ($con->query($sql) === TRUE) {
         //   $EsendToId = mysqli_insert_id($con);
         //   $EsendToNAme = $EsendTo1;
         // }else
         // {
         //    echo "Error".$sql."<br/>".$con->error;
         //    echo "error While inserting Account NAme ";exit();
         // }
      }else
      {
        $EsendTo1 =0; 
        $EsendtoArr = explode("@", $EsendTo);
        $EsendToId = $EsendtoArr[0];
        $EsendToNAme = $EsendtoArr[1];
      }
       $EsendtoArr = explode("@", $EsendTo);
        $EsendToId = $EsendtoArr[0];
        $EsendToNAme = $EsendtoArr[1];

      if($Eslip=="recieve")
      { 
        // for recieving party calculation Slip
            $result = mysqli_query($con, "SELECT * FROM nag_qty_details where code='$Ecode' and slip_for='embroidery' and status='active' and shop_id='$UShop' ORDER by date_time DESC LIMIT 1");
            if (mysqli_num_rows($result) > 0) {
                // output data of each row
                while($row = mysqli_fetch_assoc($result)) {
                    $UpE_id= $row['id'];
                    $UpE_QtyLeft= $row['qty_left'];
                    $UPE_QtyCurrent= $row['qty'];
                    $UpE_Total= $row['qty_total'];
                    $UpE_CompanyId= $row['company_id'];
                    $UpE_SlipType= $row['slip_type'];
                    $UpE_CompanyName= $row['company_name'];

                    if($UpE_SlipType=="send")
                    {
                      $UPELEFT = $UPE_QtyCurrent - $Epiece_qty; 
                    }else
                    {
                      $UPELEFT = $UpE_QtyLeft - $Epiece_qty; 
                    }

                     $EqtyField = "'$UpE_Total','$Epiece_qty','$UPELEFT'";
                     $oldCode=$UpE_id;
                }
            }
            else
            {
              echo "Error: " . $result . "<br>" . $con->error."<br/> You cannot MAke Recieving Slip Because We Dont Have Any Sending Slip Data Regarding About This Nag ! So please Make Sending Slip First !! ";
              break;
            }

            // for checking ky quanity zyada to mangwaaaa rhaa 

           
            if($UPELEFT<0 )
            {
              echo "Please Check Your Quantity You enter <strong>$Epiece_qty</strong> Qty Pieces But In Our Record $UPE_QtyCurrent Pieces Left From Embroidery to $UpE_CompanyName <button onclick='window.history.back()'>Go Back and Correct it</button> ";
              break;
            }else if($EsendToId != $UpE_CompanyId)
            {
              echo "Please Check Your Your Embroidery Company Because You Are Recieving from <strong>$EsendToNAme </strong> But In Our Record $UPE_QtyCurrent Pieces Left From Embroidery to $UpE_CompanyName <button onclick='window.history.back()'>Go Back and Correct it</button> ";
              break;
            }
            //------------------- for caluculation end 
            // $sql_nagQtyUpdate = "UPDATE nag_qty_details set status='inactive' WHERE id='$UpE_id'";
           // $con->query($sql_nagQtyUpdate);
      }

      if($Eslip == "send")
      {
        $EslipStatus = "napprove";
                 // $UpE_LeftTotalsend = $UpE_Total + $Epiece_qty;
        $EqtyField = "'$Epiece_qty','$Epiece_qty','$Epiece_qty'";
      }else{
        $EslipStatus = "pnapprove";
      }


      if($Eslip=="send")
      {
          $name = "S_";
      }else{
          $name = "R_";
      }

      if(!empty($_FILES["fileToUploadSlip"][$i]["name"])) // yaha sy kam shuru karna hey 
      {
        $newname_ForSlip = $name . $Eslip_type."_". $max_id ."_shop_".$EshopId.".jpg";
        // Image Upload Code written here 
        $target_dir = "uploads/slips/";
        $target_file = $target_dir . basename($_FILES["fileToUploadSlip"][$i]["name"]);
        $uploadOk = 1;
        $imageFileType = pathinfo($target_file,PATHINFO_EXTENSION);
          if($check = getimagesize($_FILES["fileToUploadSlip"][$i]["tmp_name"]))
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
            header("location: $locate?error=Sorry, your file was not uploaded. slip!");
        // if everything is ok, try to upload file
        } else {
                   
          //-------------- for resizing and convert image to jpg
            $path = "uploads/slips/";
            $img = $_FILES["fileToUploadSlip"][$i]["tmp_name"];

          $dst = $path . $newname_ForSlip;

          if (($img_info = getimagesize($img)) === FALSE)
          {
            die("Image not found or not an image");
          }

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
          $all_ok = 1;

                    
              
        }
      }
      // image code ends here
      // Image Upload Code written here 
      if(!empty($_FILES["fileToUploadUser"][$i]["name"]))
      {
        $newname_Foruser = $name ."sl_". $max_id . "_". "u_" . $uid ."_shop_".$EshopId.".jpg";

        $target_dir = "uploads/slips/";
        $target_file = $target_dir . basename($_FILES["fileToUploadUser"][$i]["name"]);
        $uploadOk = 1;
        $imageFileType = pathinfo($target_file,PATHINFO_EXTENSION);
        if($check = getimagesize($_FILES["fileToUploadUser"][$i]["tmp_name"]))
        {
          if($check !== false) {
              $uploadOk = 1;
          } else {

          header("location: $locate?error=File is not an image "); 

              $uploadOk = 0;
          }
        }else
        {
            header("location: $locate?error=You must have to Upload a User Photo"); 
        }

        // Allow certain file formats
        if($imageFileType != "jpg" && $imageFileType != "png" && $imageFileType != "jpeg"
        && $imageFileType != "gif" ) {

            header("location: $locate?error=Sorry, only JPG, JPEG, PNG & GIF files are allowed. "); 

            $uploadOk = 0;
        }

         if ($uploadOk == 0) {
            header("location: $locate?error=Sorry, your file was not uploaded. user!");
          // if everything is ok, try to upload file
          } else {
              //-------------- for resizing and convert image to jpg
              $path = "uploads/slips/";
              $img = $_FILES["fileToUploadUser"][$i]["tmp_name"];

              $dst = $path . $newname_Foruser;

              if (($img_info = getimagesize($img)) === FALSE)
              {
                die("Image not found or not an image");
              }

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
      // image code ends heree
 
        // Place image in the folder  
      $EShortageId = 0; 
      // shortage section Ends 

      $sql = "INSERT INTO was_slips (bulk_code,slip, slip_type, reciever_name, user_id,shop_id, nag_id, app_by, piece_qty, send_to,sendto_name,user_photo,slip_photo,slip_status,notes,date_time,oldcode,shortage_qty,shortage_id) VALUES('$EBulkCode','$Eslip','$Eslip_type','$Erec_name','$EuId','$EshopId','$EnagId','$Approved_By','$Epiece_qty','$EsendToId','$EsendToNAme','$newname_Foruser','$newname_ForSlip','$EslipStatus','empty','$date','$oldCode','$EShortageQty','$EShortageId')";
        if ($con->query($sql) === TRUE) {
          // echo $sql."<br/>";
          $EslipId = mysqli_insert_id($con);
          // if ka else part khatam ho rha recieve wala 
          $sql_nagQty= "INSERT INTO nag_qty_details (nag_id, code, slip_id, company_id, company_name, qty_total, qty,qty_left,qty_details,slip_type,slip_for,status,user_id,shop_id,date_time) VALUES('$EnagId','$Ecode','$EslipId','$EsendToId','$EsendToNAme',$EqtyField,'$ESlipShortageDetails','$Eslip','$Eslip_type','inactive','$EuId','$EshopId','$date')";

          if ($con->query($sql_nagQty) === TRUE) {
          // echo $sql_nagQty."<hr/>";
          }
        }else
        {
          echo $sql." Error : ".$con->error;
        }
      sleep(1);  
      //----- INSERT DB
      $i++; 

    }//--For Loop Ends
    
           
    // Place image in the folder  
    $EShortageId = 0; 
    // shortage section Ends 
    //for notification echo 
    $submitId = $EBulkCode;
    $notificationSubject = "New Bulk Emb Slips ".$EBulkCode."  Waiting For Approval  ";
    // for making a story about nag 
    $nameForNagSubject = $Eslip." Slip Submit for ".$Eslip_type." of BulkCode #:".$EBulkCode." Waiting For Approval";
    $nameForNagdetails = $Eslip." Slip Submit for ".$Eslip_type." of BulkCode #:".$EBulkCode." Waiting For Approval <br /><strong> Reciever Name :</strong>".$Erec_name."<br /><strong> Quantity :</strong>".$Epiece_qty." <br /><strong>Company Name :</strong>".$EsendToNAme;

    $sql1= "INSERT INTO nag_story (nag_id, subject, details, quantity, type, left_qty,shop_id,user_id,date_time) VALUES('$EnagId','$nameForNagSubject','$nameForNagdetails','$Epiece_qty','$Eslip','$EtotalQty','$EshopId','$uid','$date')";
    $con->query($sql1);
     //---  for notification of slip
    $sql2 = "INSERT INTO was_notification (subject, activity_type, source_id, parent, date_time, status,shop_id) VALUES('$notificationSubject','slips','$submitId','$uid','$date','unread','$EshopId')";

    if ($con->query($sql2) === TRUE) {
      // if its not working then add header
     header("Location: ../slips.php?start=true&show=Added SuccessFully !");die();
   }else {
     echo "Error: " . $sql2 . "<br>" . $con->error;
   }

}