<?php
include('../connect_to_mysql.php') ;
include('../session.php');

$locate = "invoices.php";

// for checking the page if its authenticate for this page or not 
checkPage($locate);
 
 $look = "";
if(isset($_GET['id']))
{
    $id = $_GET['id'];
    $product_list = "";
    $Query ="SELECT * FROM was_invoice p where  p.id='$id' and p.shop_id='$UShop' GROUP BY p.invoice_id";
}else if(isset($_GET['filterday']))
{
    $FilterDay = $_GET['filterday'];
    $FilterYear = $_GET['filteryear'];
    $product_list = "";
    $Query ="SELECT * FROM was_invoice p where p.date_time > DATE_SUB(NOW(), INTERVAL $FilterDay $FilterYear) and p.shop_id='$UShop' and p.type <> 'ProductBill'  GROUP BY p.invoice_id";
}else if(isset($_GET['filter']))
{
    $custom = $_GET['filter'];
    $product_list = "";
    $Query ="SELECT * FROM was_invoice p where p.status = 'unpaid' and p.type <> 'ProductBill'   and p.shop_id='$UShop' GROUP BY p.invoice_id";
}else if(isset($_GET['type']))
{
    $look = 1;
    $custom = $_GET['type'];
    if($custom=="wapsi_bill")
    {
        $look = 2;
    }else if($custom=="Products")
    {

        $look = 0;
    }
    $product_list = "";
    $Query ="SELECT * FROM was_invoice p where p.type='$custom'  and p.shop_id='$UShop' GROUP BY p.invoice_id";
}else if(isset($_GET['start']))
{
  $look = 0;

    $product_list = "";
    $Query ="SELECT * FROM was_invoice p where p.shop_id='$UShop' and p.type <> 'ProductBill' GROUP BY p.invoice_id ORDER BY p.id DESC LIMIT 200";

}
else{
    $look = 0;

    $product_list = "";
    $Query ="SELECT * FROM was_invoice p where p.shop_id='$UShop' and p.type <> 'ProductBill'  GROUP BY p.invoice_id";
    // echo "SELECT * FROM was_invoice p where p.shop_id='$UShop' GROUP BY p.invoice_id";die();

     if (isset($_GET['s_date']) && isset($_GET['e_date']))  
        {
            $targetStartDate = $_GET['s_date'];
             $timestamp = strtotime($targetStartDate);
            $targetStartDate = date('Y-m-d', $timestamp);

            $targetEndDate = $_GET['e_date']; 
            $timestamp = strtotime($targetEndDate);
            $targetEndDate = date('Y-m-d', $timestamp);
            $GoDate = true;

            $showDate = $targetStartDate ." To " . $targetEndDate;

            $Query = "SELECT * FROM was_invoice p where p.shop_id='$UShop' and p.date_time BETWEEN '$targetStartDate' AND '$targetEndDate' GROUP BY p.invoice_id";

        } 
  
}
// echo $Query;die();
$sql = mysqli_query($con, $Query);
$TotalPayAmount = $TotalDueAmount = 0;
$productCount = mysqli_num_rows($sql); // count the output amount
if ($productCount > 0) {
    while($row = mysqli_fetch_array($sql)){ 
              $id = $row["id"];
             $SInvoiceId = $row["invoice_id"];
             $SitemName = $row["item_name"];
             $StotalItems = $row["total_items"];
             $Sitemid = $row["item_id"];
             $Sitemrate = $row["item_rate"];
             $SitemQty = $row["item_quantity"];
             $SitemTotal = $row["item_total"];
             $SitemDiscount = $row["item_discount"];
             $SpayAmount = $row["pay_amount"];
             $SamountToPay = $row["amount_to_pay"];
             $ScustId = $row["cust_id"];
             $ScustName = $row["cust_name"];
             $SsubTotal = $row["sub_total"];
             $STotalPrice = $row["total_price"];
             $Sstatus = $row["status"];
             $SdateTime = $row["date_time"];
             $SdueDate = $row["due_date"];
             $Snotes = $row["notes"];
             $Suserid = $row["user_id"];
             $SshopId = $row["shop_id"];
             $SuserName = $row["cust_name"];
             $SshopName = $row["shop_name"];
             $Stype = $row["type"];
             $time = strtotime($SdateTime);
             $Dt = date("d-m-y g:i A", $time);

             $timedue = strtotime($SdueDate);
             $DtDue = date("d-m-y g:i A", $timedue);

             $s = "&#39;". $SInvoiceId. "&#39;";

             if($Sstatus=='cancell')
             {
              $color = 'style="background-color: rgb(239, 146, 146);"';
              $cancellText = "<br/><span class='text-warning'> Cancelled </span>";
              $btnLink ='btn btn-default'; 
                      if($Stype =='wapsi_bill')
                      {
                        $look = 0;
                     $Gos = "&#39;Bill-Wap&#39;";
                      $cancellButton = "";
                      }else if($Stype=='Products')
                      {
                        $look = 1;
                     $Gos = "&#39;Inv&#39;";

                      $cancellButton = " <li><a href='javascript:;' onclick='edit_product($s,$Gos);'><i class='fa fa-thumbs-up'></i> EditNew</button></a></li>";
                      }else if($Stype=='return-product')
                      {
                        $look = 2;
                     $Gos = "&#39;Ret_Inv&#39;";

                      $cancellButton = " ";
                      }else if($Stype=='Nags')
                      {
                        $look = 3;
                     $Gos = "&#39;Bill&#39;";

                      $cancellButton = " <li><a href='javascript:;' onclick='edit_nag($s,$Gos);'><i class='fa fa-thumbs-up'></i> EditNew</button></a></li>";
                      }else if($Stype=='return-nags')
                      {
                        $look = 4;
                     $Gos = "&#39;Return_Bill&#39;";

                      $cancellButton = " ";
                      }
             }else
             {
              $color = '';
              $cancellText = "";
               if($Stype =='wapsi_bill')
                      {

                        $look = 0;
                        $btnLink = "btn btn-success";
                     $Gos = "&#39;Bill-Wap&#39;";
                      $cancellButton = "";
                      }else if($Stype=='Products')
                      {
                     $Gos = "&#39;Inv&#39;";

                        $btnLink = "btn btn-warning";
                        $look = 1;
              $cancellButton = " <li><a href='javascript:;' onclick='delete_nag($s,$Gos);'><i class='fa fa-thumbs-down'></i> Cancell</button></a></li>";
                      }else if($Stype=='return-product')
                      {
                        $look = 2;
                        $btnLink = "btn btn-danger";
                     $Gos = "&#39;Ret_Inv&#39;";

                      $cancellButton = " ";
                      }else if($Stype=='Nags')
                      {
                        $look = 3;
                        $btnLink = "btn btn-info";
                     $Gos = "&#39;Bill&#39;";

              $cancellButton = " <li><a href='javascript:;' onclick='delete_nag($s,$Gos);'><i class='fa fa-thumbs-down'></i> Cancell</button></a></li>";
                      }else if($Stype=='return-nags')
                      {
                     $Gos = "&#39;Return_Bill&#39;";
                        $btnLink = "btn btn-danger";
                        $look = 4;

                      $cancellButton = " ";
                      }

             }
             $invid = "show_nag($s,$look);";
             $returnArr = array(
                "1" => "<span $color> $id </span>", 
                "2" => "<span $color> $Dt </span>", 
                "3" =>  "<a $color href='javascript:;' onclick='$invid' class='$btnLink'>$SInvoiceId </a>  $cancellText", 
                "4" => "<span $color> $DtDue </span>", 
                "5" => "<span $color> $StotalItems </span>", 
                "6" => "<span $color> $SpayAmount </span>", 
                "7" => "<a $color href='acc_data.php?id=$ScustId'>$ScustName</a>", 
                "8" => "<span $color> $STotalPrice </span>", 
                "9" => " <div $color class='btn-group m-b-sm'>
                                            
                                          <button type='button' class='btn btn-primary dropdown-toggle' data-toggle='dropdown' aria-expanded='false'>
                                              <i class='fa fa-gears'></i>  Action <span class='caret'></span>
                                            </button>
                                            <ul class='dropdown-menu' role='menu'>
                                                <li><a href='javascript:;' onclick='$invid'><i class='fa fa-search'></i>View</a></li>
                                               $cancellButton
                                                <li><a href='javascript:;' onclick='add_note($id);'><i class='fa fa-file-archive-o'></i> Add Note</button></a></li>
                                                <li class='divider'></li>
                                            </ul>
                                            </div>", 
            );
             $product_list .= "<tr $color>
                                                <td>$id</td>
                                                <td>$Dt</td>
                                                <td></td>
                                                <td>  </td>
                                                <td>$</td>
                                                <td>$</td>
                                                <td></td>
                                                <td>$</td>
                                                <td>
                                            </tr>";
             if($Sstatus!='cancell')
             {
             $TotalPayAmount += $SpayAmount;
             $TotalDueAmount += $SamountToPay;
             }
    $arr[] = $returnArr;
    }
} else {
    $returnArr = array(
        "1" => " ", 
        "2" => " ", 
        "3" =>  "Sorry", 
        "4" => " No ", 
        "5" => "Data", 
        "6" => "Found", 
        "7" => $sql, 
        "8" => $con->error, 
        "9" => " ", 
    );
    $arr[] = $returnArr;
    $product_list = "You have no Nags in Store Yet Please Add One";
}



echo json_encode(array("data"=>$arr));
;