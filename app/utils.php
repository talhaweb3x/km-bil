<?php
include('../connect_to_mysql.php') ;
include('../session.php');


$createSlip = 0; $deleteType = 0; $page = " Emb Nags "; $deleteok = false; 
 
if(isset($_GET['type']))
{
    $getType = $_GET['type'];
    if($getType == "customerInvoice")
    {
        $customerId = $_POST['customerId'];
        $items_list = "<option value='0'> Please Select Item </option>";
        $sql_item = mysqli_query($con, "SELECT 
            p.*,
            (SELECT i.item_rate FROM was_invoice i WHERE i.item_id = p.id AND i.cust_id = '".$customerId."' ORDER BY i.id DESC LIMIT 1) As ItemRate
             FROM was_product p where p.quantity > 0 and p.shop_id='$UShop' ORDER BY p.date_time DESC");
        $productCount = mysqli_num_rows($sql_item); // count the output amont
        if ($productCount > 0) {
            while($row = mysqli_fetch_array($sql_item)){ 
                     $Pid = $row["id"];
                     $Pdesign_no = $row["design_no"];
                     $Pprice = $row["price"];
                     $Ptype = $row["type"];
                     $Pquantity = $row["quantity"];
                     $ItemRate = $row["ItemRate"];
                     $LastItemRate = "";
                     if(!empty($ItemRate))
                     {
                        $LastItemRate = "---------- ".$ItemRate." Rs";
                     }

                   

                     $items_list .= "<option value='$Pid $Pdesign_no $Pprice $Pquantity'>$Pdesign_no - $Ptype ( $Pquantity Pieces )  $LastItemRate</option>";
                   
            }
            } else 
            {
                $items_list = "There is not Data Found ";
            }
        echo $items_list;
        die();
    }else if($getType == "getNagPhoto")
    { 
        $getNagId = $_POST['nagid'];
        $sql_item = mysqli_query($con, "SELECT design_pic FROM ".$_POST['type']." WHERE id ='".$getNagId."' LIMIT 1");
        $row = mysqli_fetch_assoc($sql_item);
        echo $row['design_pic'];die();
    }
    $code = $_POST['code']; 
    $Nags_list = "";
    $Query = "SELECT p.quantity,p.total_qty, pp.quantity As PQty,pp.total_qty as PTotalQty,p.design_no,q.* 
    FROM nag_qty_details q
    JOIN was_package p ON p.id = q.nag_id
    LEFT JOIN was_read_package pp ON pp.id = q.nag_id 
    WHERE q.code = '".$code."' AND q.status = 'active' AND q.slip_for = '".$_GET['slip_for']."' AND q.qty_left <> '0' and q.shop_id='$UShop' "; 
} 
// echo $Query;die();
$arr = array();
$sql = mysqli_query($con, $Query);
$productCount = mysqli_num_rows($sql); // count the output amount
if ($productCount > 0) {
    while($row = mysqli_fetch_assoc($sql)){ 
        if($row['slip_for'] == "embroidery")
        {
          unset($row['PQty']);   
          unset($row['PTotalQty']);   
        }else
        {
            $row['quantity'] = $row['PQty'];
            $row['total_qty'] = $row['PTotalQty'];
        }
        $arr = $row;
        $arr['success'] = "1";
               
    }
} else {
     
        $arr['message'] = "No Data Found";
}

echo json_encode(array("data"=>$arr));
;