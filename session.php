<?php 

date_default_timezone_set('Asia/Karachi');
$timezone = 'Asia/Karachi';
$script_tz = date_default_timezone_get();
    $date = date('Y-m-d H:i:s');

session_start();
if (!isset($_SESSION["manager"])) {
  // echo $_SESSION["manager"];exit();
    header("location: login.php?error=You Must Login First"); 
    exit();
}
// Be sure to check that this manager SESSION value is in fact in the database
$managerID = preg_replace('#[^0-9]#i', '', $_SESSION["id"]); // filter everything but numbers and letters
$manager = preg_replace('#[^A-Za-z0-9]#i', '', $_SESSION["manager"]); // filter everything but numbers and letters
$password = preg_replace('#[^A-Za-z0-9]#i', '', $_SESSION["password"]); // filter everything but numbers and letters
$password = encryptIt($password);
// Run mySQL query to be sure that this person is an admin and that their password session var equals the database information
// Connect to the MySQL database 
$sql = mysqli_query($con, "SELECT * FROM was_users WHERE id='$managerID' AND username='$manager' AND password='$password' LIMIT 1"); // query the person

// ------- MAKE SURE PERSON EXISTS IN DATABASE ---------
$existCount = mysqli_num_rows($sql); // count the row nums
if ($existCount == 0) { // evaluate the count
         header("location: login.php?error=Login Is Required To Access That Page  ");
     
     exit();
}
if ($existCount > 0) {
    while($row = mysqli_fetch_array($sql)){ 
                     
                     $_SESSION["Uid"] = $row["id"];
             $fullname = $row["full_name"];
             $Dp = $row["profile_pic"];
             $_SESSION["UType"] = $row["type"];
             $UShop= $row["shop"];
$_SESSION["UFullName"] = $fullname;
$_SESSION["UDp"] = $Dp;

$uid = $_SESSION["Uid"] ;
$uFullName =$_SESSION["UFullName"] ;
$uProfilePic = $_SESSION["UDp"];
$UType = $_SESSION["UType"];
 
 




             }
         }

$sqlShop = mysqli_query($con, "SELECT * FROM was_shops WHERE id='$UShop' LIMIT 1"); // query the person

// ------- MAKE SURE PERSON EXISTS IN DATABASE ---------
$existCountShop = mysqli_num_rows($sqlShop); // count the row nums
if ($existCountShop > 0) {
    while($rowShop = mysqli_fetch_array($sqlShop)){ 
                     
                     $shop_id = $rowShop["id"];
             $_SESSION["UShop"] = $rowShop["name"];
             $Shop_Name = $_SESSION["UShop"];
}
}

         function time_elapsed_string($datetime, $full = false)
         {
             $now = new DateTime;
             $ago = new DateTime($datetime);
             $diff = $now->diff($ago);

             $diff->w = floor($diff->d / 7);
             $diff->d -= $diff->w * 7;

             $string = array(
                 'y' => 'year',
                 'm' => 'month',
                 'w' => 'week',
                 'd' => 'day',
                 'h' => 'hour',
                 'i' => 'minute',
                 's' => 'second',
             );
             foreach ($string as $k => &$v) {
                 if ($diff->$k) {
                     $v = $diff->$k . ' ' . $v . ($diff->$k > 1 ? 's' : '');
                 } else {
                     unset($string[$k]);
                 }
             }

             if (!$full) $string = array_slice($string, 0, 1);
             return $string ? implode(', ', $string) . ' ago' : 'just now';
         }


         function checkValidity($var,$v)
         {
           global $UType;
           if($v)
           {
             return $var;
           }
         }

         function check($v1,$v2,$v3)
         {
          global $UType;
           if($UType==$v1)
           {
             return true;
           }else if($UType==$v2)
           {
             return true;
           }else if($UType==$v3)
           {
             return true;
           }
           else{
            return false;
           }  
         }

         function checkPage($var)
         {
            global $UType;
            $ok=0;
            $superAdminAccess = array("slips.php","add_slips.php","add_shop.php","shops.php","show.php","packages.php","add_package.php","add_gatepass.php","gatepass.php","user_add.php","users.php","add_packing_slips.php","packing_slips.php","app_nag.php","nags.php","notes.php","nag_to_product.php","products.php","accounts.php","add_account.php","acc_data.php","add_acc_data.php","invoices.php","add_invoice.php","invoice_type.php","invoice_show.php","add_product.php","add_roznama.php","roznama.php","comp_data.php","add_bill.php","wapsi.php","add_wapsi_bill.php","inv_return.php","inv_return_nag.php","return_inv.php","return_inv_nag.php","add_invoice_test.php","sales.php","sales_show.php","add_nag.php","cashbook.php","add_cashbook.php","add_cashbook_multi.php","accounts_emb_pack.php","inv_edit.php","inv_nag_edit.php");

            $normaladminAccess = array("slips.php","add_slips.php","show.php","packages.php","add_package.php","add_packing_slips.php","packing_slips.php","app_nag.php","nags.php","notes.php","nag_to_product.php","products.php","accounts.php","add_account.php","acc_data.php","add_acc_data.php","invoices.php","add_invoice.php","invoice_type.php","invoice_show.php","add_product.php","add_roznama.php","roznama.php","comp_data.php","add_bill.php","wapsi.php","add_wapsi_bill.php","inv_return.php","inv_return_nag.php","return_inv.php","return_inv_nag.php","sales.php","sales_show.php","add_nag.php","cashbook.php","add_cashbook.php","add_cashbook_multi.php","accounts_emb_pack.php","inv_edit.php","inv_nag_edit.php");

            $normalUserAccess = array("show.php","products.php","notes.php","accounts.php","add_account.php","acc_data.php","add_acc_data.php","invoice.php","add_invoice.php","invoice_type.php","invoice_show.php","add_product.php");

            $arrlengthSuper = count($superAdminAccess);

            for($x = 0; $x < $arrlengthSuper; $x++) {
              if($var== $superAdminAccess[$x] && $UType == 0)
               {
                    $ok = 1;
                    break;
                }
             }

             $arrlengthNormal = count($normaladminAccess);

            for($x = 0; $x < $arrlengthNormal; $x++) {
              if($var== $normaladminAccess[$x] && $UType == 1)
               {
                    $ok = 1;
                    break;
                }
             }

              $arrlengthUser = count($normalUserAccess);

            for($x = 0; $x < $arrlengthUser; $x++) {
              if($var== $normalUserAccess[$x] && $UType == 2)
               {
                    $ok = 1;
                    break;
               }
             }

            if(!$ok==1){
               header("location: no_access.php?error=You Dont have Access to This Page "); 
            }

         }



function check_for_notification($check)
{

  if($check=="nags")
  {
    $check = "n.activity_type IN ('nags', 'oldNags')";
  }else if($check=="slips")
  {
    $check = "n.activity_type IN ('slips', 'packing_slips', 'packing_slips')";
  }else if($check == "all")
  {
    $check = "activity_type!='slips' and activity_type!='users' and activity_type!='packing_slips' and activity_type!='oldNags' and activity_type!='nags'";

  }

    global $UShop,$con;
$show_list = "";
$link = "#";
$icon = "icon-social-dropbox";
$sql = mysqli_query($con, "SELECT n.id id,n.subject subject,n.activity_type activity_type,n.source_id source_id,n.parent parent,n.status status,n.shop_id shop_id,n.date_time date_time,u.full_name UFullName FROM was_notification n, was_users u WHERE $check and  n.parent = u.id and shop_id='$UShop' ORDER BY date_time DESC LIMIT 20");
$productCount = mysqli_num_rows($sql); // count the output amount
if ($productCount > 0) {
    while($row = mysqli_fetch_array($sql)){ 
             $id = $row["id"];
             $Subject = $row["subject"];
             $ActivityType = $row["activity_type"];
             $SourceId = $row["source_id"];
             $Parent = $row["parent"];
             $Status = $row["status"];
             $ShopId = $row["shop_id"];
             $Date = $row["date_time"];
             $UFullName = $row["UFullName"];
             $time = strtotime($Date);
             $Dt = time_elapsed_string($Date);

             if($ActivityType=="slips" )
             {
               $icon = "icon-book-open";
               $link = "show.php?id=$SourceId&showt=slips";
               $go = "read_noti_slips($id,$SourceId)";

          

             }else if($ActivityType=="users"){
               $icon = "icon-user";
               $link = "users.php?id=$SourceId";
               $go = "read_noti_users($id,$SourceId)";


             }else if($ActivityType=="oldNags"){
               $icon = "icon-briefcase";
          
               $link = "show.php?id=$SourceId&showt=oldNags";
               $go = "read_noti_nags($id,$SourceId)";

             }
             else if($ActivityType=="oldnag_details"){
               $icon = "icon-briefcase";
             $SourceId = "$SourceId";
   
               $link = "show.php?id=$SourceId&showt=oldnag_details";
               $go = "read_noti_nags($id,$SourceId)";

             }
             else if($ActivityType=="nags"){
               $icon = "icon-briefcase";
               $link = "show.php?id=$SourceId&showt=nags";
               $go = "read_noti_nags($id,$SourceId)";

             }
             else if($ActivityType=="product"){
               $icon = "icon-basket";
               $link = "show.php?id=$SourceId&showt=product";
               $go = "read_noti_products($id,$SourceId)";

             }
             else if($ActivityType=="gatepass"){
               $icon = "icon-plane";
               $link = "gatepass.php?id=$SourceId";
               $go = "read_noti_gatepass($id,$SourceId)";

             }else if($ActivityType=="packing_slips"){
               $icon = "icon-book-open";
               $link = "show.php?id=$SourceId&showt=packing_slips";
               $go = "read_noti_packing_slips($id,$SourceId)";

             }
   if($Status=="read"){
                 $show_list .= " <li>
                                                    <a href='$link'>
                                                        <div class='task-icon badge badge-success'><i class='$icon'></i></div>
                                                        <span class='badge badge-roundless badge-default pull-right'>$Dt</span>
                                                        <p class='task-details'>$UFullName </p>
                                                        <p class='task-details'>$Subject </p>
                                                    </a>
                                                </li>";
             }else{
                 $show_list .= "<li class='alert-info'>
                                                    <a href='#' onclick='$go'>
                                                        <div class='task-icon badge badge-success'><i class='$icon'></i></div>
                                                        <span class='badge badge-roundless badge-default pull-right'>$Dt</span>
                                                        <p class='task-details'>$UFullName </p>
                                                        <p class='task-details'>$Subject </p>
                                                    </a>
                                                </li>";

             }

            
    }
} else {
    $show_list = "<li class='alert-info'>
                                                    <a href='#'>
                                                        <div class='task-icon badge badge-success'><i class='icon-globe'></i></div>
                                                        <span class='badge badge-roundless badge-default pull-right'></span>
                                                        <p class='task-details'>You have no Notification.</p>
                                                    </a>
                                                </li>";
}
echo $show_list;
}

function check_noti_number($check)
{
  if($check=="nags")
  {
    $check = "n.activity_type IN ('nags', 'oldNags')";
  }else if($check=="slips")
  {
    $check = "n.activity_type IN ('slips', 'packing_slips', 'packing_slips')";
  }else if($check == "all")
  {
    $check = "activity_type!='slips' and activity_type!='users' and activity_type!='packing_slips' and activity_type!='oldNags' and activity_type!='nags'";

  }else if($check=='bbbb')
  {
    return 0;
  }
    global $con,$UShop;
    $sql = mysqli_query($con, "SELECT count(*) ii FROM was_notification n WHERE $check and n.shop_id='$UShop' and n.status='unread' ORDER BY date_time DESC");
$productCount = mysqli_num_rows($sql); // count the output amount
if ($productCount > 0) {
    while($row = mysqli_fetch_array($sql)){ 
             $id = $row["ii"];
             return $id;

      }
   }
}

function fetchData($tableName,$fields=[],$values=[],$action='get')
{
  global $con,$UShop;
  if($action=="get")
  {
    $Query = "SELECT " ;
    if(empty($fields))
    {
      $Query .= " * ";
    }else
    {
      foreach ($fields as $key => $value) {
        $Query .= " ".$value." ,";
      }
    }
    $Query = substr($Query, 0, -1);
    $Query .= " FROM ".$tableName." ";
    $Query .= " WHERE ";
    foreach ($values as $key => $value) {
      $Query .= $key." = '".$value."' AND ";
    }
    $Query .= " 1 ";
    $returnObj = array();
    $sql = mysqli_query($con, $Query);
    $productCount = mysqli_num_rows($sql); // count the output amount
    if ($productCount > 0) {
      while($row = mysqli_fetch_assoc($sql)){ 
               $returnObj[] = $row;
        }
     }else
     {
      $returnObj = [];
     }
     return $returnObj;
  } 
  
}

function encryptIt( $q ) {
    $cryptKey  = 'qJB0rGtIn5UB1xG03efyCp';
    $qEncoded      = base64_encode( mcrypt_encrypt( MCRYPT_RIJNDAEL_256, md5( $cryptKey ), $q, MCRYPT_MODE_CBC, md5( md5( $cryptKey ) ) ) );
    return( $qEncoded );
}

function decryptIt( $q ) {
    $cryptKey  = 'qJB0rGtIn5UB1xG03efyCp';
    $qDecoded      = rtrim( mcrypt_decrypt( MCRYPT_RIJNDAEL_256, md5( $cryptKey ), base64_decode( $q ), MCRYPT_MODE_CBC, md5( md5( $cryptKey ) ) ), "\0");
    return( $qDecoded );
}
function RandomId()
{
    return sprintf('%04X%04X', mt_rand(0, 65535), mt_rand(0, 65535), mt_rand(0, 65535), mt_rand(16384, 20479), mt_rand(32768, 49151), mt_rand(0, 65535), mt_rand(0, 65535), mt_rand(0, 65535));
}
function getSlipCode()
{
    global $con,$UShop;
    $BMConn = $con;
    $Qry = "UPDATE was_data SET slip_code = slip_code + 1 WHERE id='1' LIMIT 1";
    mysqli_query($BMConn, $Qry);
    $Query = "SELECT slip_code AS ID FROM was_data";
    $rst = mysqli_query($BMConn, $Query);
    $obj = mysqli_fetch_assoc($rst);
    return $obj['ID'];  
} 
function getProductBillCode($isUpdate = false)
{
    global $con,$UShop;
    $BMConn = $con;
    if($isUpdate)
    {
      $Qry = "UPDATE was_data SET product_bill = product_bill + 1 WHERE id='1' LIMIT 1";
      mysqli_query($BMConn, $Qry);
    }
    $Query = "SELECT product_bill AS ID FROM was_data";
    $rst = mysqli_query($BMConn, $Query);
    $obj = mysqli_fetch_assoc($rst);
    return $obj['ID'];  
} 
function logToFile($filename, $msg)
{ 
    // open file
    $fd = fopen($filename, "a");
    // append date/time to message
    $str = "[" . date("Y/m/d H:i:s", time()) . "] " . $msg. "\n"; 
    // write string
    fwrite($fd, $str . "\r\n");
    // close file
    fclose($fd);
}
?>