<?php 
if ($GoDate)  
{ 
    $count =0;
$sql_aa = mysqli_query($con, "SELECT DATE(i.date_time) AS date, SUM(i.item_total) AS total_sales
FROM was_invoice i
WHERE i.status='paid' and i.date_time BETWEEN '$targetStartDate' AND '$targetEndDate' and i.shop_id = '$UShop' and i.type<>'wapsi_bill' 
GROUP BY date");
 $totalProdName[]=array();
$totalInvoices[]=array();
$ProdQty[]=array();
$InvCountArr[]=array();
  $productCount = mysqli_num_rows($sql_aa); // count the output amount
if ($productCount > 0) {
    while($row = mysqli_fetch_array($sql_aa)){ 
             $Date = $row["date"];
             $TotalSales = $row["total_sales"];

              $time = strtotime($Date);

              $CharDate = date("d,M Y", $time); 

             $totalProdName[$count] = "$CharDate";
             $totalInvoices[$count] = "$TotalSales";
            
             $count++;
            
    }
} else { echo $con->error;
}


$count_invoices =0;
$sql_bb = mysqli_query($con, "SELECT A.invoice_id AS PDno, avg(A.pay_amount) as PayAmount , avg(A.amount_to_pay) as AmountToPay 
FROM was_invoice A
WHERE A.date_time BETWEEN '$targetStartDate' AND '$targetEndDate' and A.shop_id = '$UShop' and A.type<>'wapsi_bill'
GROUP BY A.invoice_id
ORDER BY A.invoice_id DESC LIMIT 40;");
 $InvNameArr[]=array();
$totalInvArr[]=array();
$totalAmountToPayArr[]=array();
  $productCount = mysqli_num_rows($sql_bb); // count the output amount
if ($productCount > 0) {
    while($row = mysqli_fetch_array($sql_bb)){ 
            $InvoiceNo = $row["PDno"];
             $InvPayAmount = $row["PayAmount"];
             $InvAmountToPay = $row["AmountToPay"];
             

             $InvNameArr[$count_invoices] = "$InvoiceNo";
             trim($InvNameArr[$count_invoices], '"');
             $totalInvArr[$count_invoices] = "$InvPayAmount";
             $totalAmountToPayArr[$count_invoices] = "$InvAmountToPay";
             $count_invoices++;
            
    }
} else { echo $con->error;
}

// {
            
//             label: "Talha"
//         },


$count_Accounts =0;
$sql_bb = mysqli_query($con, "SELECT * FROM was_accounts WHERE total > 0 and (type<>'Company-mill' and type<>'Company-Emb' and type<>'Company-Pack') and status!='close' and date_time BETWEEN '$targetStartDate' AND '$targetEndDate' and shop_id='$UShop' ORDER BY total DESC LIMIT 10");
 $accNameArr[]=array();
$accBalArr[]=array();
  $productCount = mysqli_num_rows($sql_bb); // count the output amount
if ($productCount > 0) {
    while($row = mysqli_fetch_array($sql_bb)){ 
            $AccName = $row["name"];
             $AccBalance = $row["total"];


             $a=array("#281a3d","#22BAA0","#F2CA4C","#949FB1","#6d45a5");
$random_keys=array_rand($a,3);
  $var = $a[$random_keys[0]] ;


             $accNameArr[$count_Accounts] = "{value: $AccBalance,color:'$var',highlight: '#6d45a5',label: '$AccName'}";
             trim($accNameArr[$count_Accounts], '"');
             $accBalArr[$count_Accounts] = "$AccBalance";
             $count_Accounts++;
            
    }
} else { echo $con->error;
}
    $date = date('Y-m-d');

$ProductSalesRs = $ProductCostRs =0;
$sql_drRoznama = mysqli_query($con, "SELECT SUM(i.item_total) as TotalOfItemSaleRs,SUM(i.item_quantity) as TotalOfItemSaleQty  FROM was_invoice i,was_product p where i.item_id=p.id  and i.type='products' and i.status='paid' and i.shop_id='$UShop' and i.date_time BETWEEN '$targetStartDate' AND '$targetEndDate'");
 $RoznamaArr[]=array();

  $productCount = mysqli_num_rows($sql_drRoznama); // count the output amount
if ($productCount > 0) {
    while($row = mysqli_fetch_array($sql_drRoznama)){ 
            $total = $row["TotalOfItemSaleRs"];
            $ProductSalesRs = $total;
            if(!isset($total))
            {

             $RoznamaArr[0] = "{value: 1,color:'#F25656',highlight: '#FD7A7A',label: 'Product Sale'}";
            }else
            {

             $RoznamaArr[0] = "{value: $total,color:'#F25656',highlight: '#FD7A7A',label: 'Product Sale'}";
             trim($RoznamaArr[0], '"');
            }
            
    }
} else { $RoznamaArr[0] = "{value: 0,color:'#F25656',highlight: '#FD7A7A',label: 'Product Sale'}";
}
$TotalCostPrice=0;
$sql_crRoznama = mysqli_query($con, "SELECT p.design_no Namee,p.orig_qty ProductQty,p.cost_price PCostPrice,p.price PRetailPrice  FROM was_invoice i,was_product p where i.item_id=p.id  and i.type='products' and i.status='paid' and i.shop_id='$UShop' and i.date_time BETWEEN '$targetStartDate' AND '$targetEndDate' GROUP BY i.item_id");

  $productCount = mysqli_num_rows($sql_crRoznama); // count the output amount
if ($productCount > 0) {
    while($row = mysqli_fetch_array($sql_crRoznama)){  

           $ProductQty = $row["ProductQty"];
            $PCostPrice = $row["PCostPrice"];
             if($PCostPrice!=0)
            {
                $TCP = $ProductQty * $PCostPrice; 
                $TotalCostPrice += $TCP; 
            }
            
    }
    $total = $TotalCostPrice;
            $ProductCostRs = $total;
            if(!isset($total))
            {

             $RoznamaArr[1] = "{value: 1,color:'#22BAA0',highlight: '#36E7C8',label: 'Product Cost'}";
            }else
            {
             $RoznamaArr[1] = "{value: $total,color:'#22BAA0',highlight: '#36E7C8',label: 'Product Cost'}";
             trim($RoznamaArr[1], '"');
            }
} else { $RoznamaArr[1] = "{value: 0,color:'#22BAA0',highlight: '#36E7C8',label: 'Product Cost'}";
}

// $sql_ProductCategory = mysqli_query($con, "SELECT sum(amount) as ii FROM was_roznama a where a.account_id = '0' and a.shop_id='$UShop' and a.type='cr' and a.date_time like '$date%' ORDER BY a.id ASC");
//   $productCount = mysqli_num_rows($sql_ProductCategory); // count the output amount
// if ($productCount > 0) {
//     while($row = mysqli_fetch_array($sql_ProductCategory)){ 
//             $total = $row["ii"];
//             if(!isset($total))
//             {

//              $RoznamaArr[1] = "{value: 1,color:'#22BAA0',highlight: '#36E7C8',label: 'Credit ( Naam )'}";
//             }else
//             {
//              $RoznamaArr[1] = "{value: $total,color:'#22BAA0',highlight: '#36E7C8',label: 'Credit ( Naam )'}";
//              trim($RoznamaArr[1], '"');
//             }
//     }
// } else { echo $con->error;
// }

}else//-----------------------------------------------------------date ka iff --------------------------------------------------------------------
{
   $count =0;
$sql_aa = mysqli_query($con, "SELECT DATE(i.date_time) AS date, SUM(i.item_total) AS total_sales
FROM was_invoice i
WHERE i.status='paid' and i.date_time > DATE_SUB(NOW(), INTERVAL 1 MONTH) and i.shop_id = '$UShop' and i.type<>'wapsi_bill'
GROUP BY date");
 $totalProdName[]=array();
$totalInvoices[]=array();
$ProdQty[]=array();
$InvCountArr[]=array();
  $productCount = mysqli_num_rows($sql_aa); // count the output amount
if ($productCount > 0) {
    while($row = mysqli_fetch_array($sql_aa)){ 
             $Date = $row["date"];
             $TotalSales = $row["total_sales"];

              $time = strtotime($Date);

              $CharDate = date("d,M Y", $time); 

             $totalProdName[$count] = "$CharDate";
             $totalInvoices[$count] = "$TotalSales";
            
             $count++;
            
    }
} else { echo $con->error;
}


$count_invoices =0;
$sql_bb = mysqli_query($con, "SELECT A.invoice_id AS PDno, avg(A.pay_amount) as PayAmount , avg(A.amount_to_pay) as AmountToPay 
FROM was_invoice A
WHERE A.date_time > DATE_SUB(NOW(), INTERVAL 1 MONTH) and A.shop_id = '$UShop' and A.type<>'wapsi_bill'
GROUP BY A.invoice_id
ORDER BY A.invoice_id DESC LIMIT 40;");
 $InvNameArr[]=array();
$totalInvArr[]=array();
$totalAmountToPayArr[]=array();
  $productCount = mysqli_num_rows($sql_bb); // count the output amount
if ($productCount > 0) {
    while($row = mysqli_fetch_array($sql_bb)){ 
            $InvoiceNo = $row["PDno"];
             $InvPayAmount = $row["PayAmount"];
             $InvAmountToPay = $row["AmountToPay"];
             

             $InvNameArr[$count_invoices] = "$InvoiceNo";
             trim($InvNameArr[$count_invoices], '"');
             $totalInvArr[$count_invoices] = "$InvPayAmount";
             $totalAmountToPayArr[$count_invoices] = "$InvAmountToPay";
             $count_invoices++;
            
    }
} else { echo $con->error;
}

// {
            
//             label: "Talha"
//         },


$count_Accounts =0;
$sql_bb = mysqli_query($con, "SELECT * FROM was_accounts WHERE total > 0 and (type<>'Company-mill' and type<>'Company-Emb' and type<>'Company-Pack') and status!='close' and date_time > DATE_SUB(NOW(), INTERVAL 1 MONTH) and shop_id='$UShop' ORDER BY total DESC LIMIT 10");
 $accNameArr[]=array();
$accBalArr[]=array();
  $productCount = mysqli_num_rows($sql_bb); // count the output amount
if ($productCount > 0) {
    while($row = mysqli_fetch_array($sql_bb)){ 
            $AccName = $row["name"];
             $AccBalance = $row["total"];


             $a=array("#281a3d","#22BAA0","#F2CA4C","#949FB1","#6d45a5");
$random_keys=array_rand($a,3);
  $var = $a[$random_keys[0]] ;


             $accNameArr[$count_Accounts] = "{value: $AccBalance,color:'$var',highlight: '#6d45a5',label: '$AccName'}";
             trim($accNameArr[$count_Accounts], '"');
             $accBalArr[$count_Accounts] = "$AccBalance";
             $count_Accounts++;
            
    }
} else { echo $con->error;
}
    $date = date('Y-m-d');

    
$ProductSalesRs = $ProductCostRs =0;
$sql_drRoznama = mysqli_query($con, "SELECT SUM(i.item_total) as TotalOfItemSaleRs,SUM(i.item_quantity) as TotalOfItemSaleQty  FROM was_invoice i,was_product p where i.item_id=p.id  and i.type='products' and i.status='paid' and i.shop_id='$UShop' and i.date_time > DATE_SUB(NOW(), INTERVAL 1 MONTH)");
 $RoznamaArr[]=array();

  $productCount = mysqli_num_rows($sql_drRoznama); // count the output amount
if ($productCount > 0) {
    while($row = mysqli_fetch_array($sql_drRoznama)){ 
            $total = $row["TotalOfItemSaleRs"];
            $ProductSalesRs = $total;
            if(!isset($total))
            {

             $RoznamaArr[0] = "{value: 1,color:'#F25656',highlight: '#FD7A7A',label: 'Product Sale'}";
            }else
            {

             $RoznamaArr[0] = "{value: $total,color:'#F25656',highlight: '#FD7A7A',label: 'Product Sale'}";
             trim($RoznamaArr[0], '"');
            }
            
    }
} else { $RoznamaArr[0] = "{value: 0,color:'#F25656',highlight: '#FD7A7A',label: 'Product Sale'}";
}
$TotalCostPrice=0;
$sql_crRoznama = mysqli_query($con, "SELECT p.design_no Namee,p.orig_qty ProductQty,p.cost_price PCostPrice,p.price PRetailPrice  FROM was_invoice i,was_product p where i.item_id=p.id  and i.type='products' and i.status='paid' and i.shop_id='$UShop' and i.date_time > DATE_SUB(NOW(), INTERVAL 1 MONTH) GROUP BY i.item_id;");
  $productCount = mysqli_num_rows($sql_crRoznama); // count the output amount
if ($productCount > 0) {
    while($row = mysqli_fetch_array($sql_crRoznama)){  

           $ProductQty = $row["ProductQty"];
            $PCostPrice = $row["PCostPrice"];
            if($PCostPrice!=0)
            {
                $TCP = $ProductQty * $PCostPrice; 
                $TotalCostPrice += $TCP; 
            }
            
    }
    $total = $TotalCostPrice;
            $ProductCostRs = $total;
            if(!isset($total))
            {

             $RoznamaArr[1] = "{value: 1,color:'#22BAA0',highlight: '#36E7C8',label: 'Product Cost'}";
            }else
            {
             $RoznamaArr[1] = "{value: $total,color:'#22BAA0',highlight: '#36E7C8',label: 'Product Cost'}";
             trim($RoznamaArr[1], '"');
            }
} else { $RoznamaArr[1] = "{value: 0,color:'#22BAA0',highlight: '#36E7C8',label: 'Product Cost'}";
}

// $sql_ProductCategory = mysqli_query($con, "SELECT sum(amount) as ii FROM was_roznama a where a.account_id = '0' and a.shop_id='$UShop' and a.type='cr' and a.date_time like '$date%' ORDER BY a.id ASC");
//   $productCount = mysqli_num_rows($sql_ProductCategory); // count the output amount
// if ($productCount > 0) {
//     while($row = mysqli_fetch_array($sql_ProductCategory)){ 
//             $total = $row["ii"];
//             if(!isset($total))
//             {

//              $RoznamaArr[1] = "{value: 1,color:'#22BAA0',highlight: '#36E7C8',label: 'Credit ( Naam )'}";
//             }else
//             {
//              $RoznamaArr[1] = "{value: $total,color:'#22BAA0',highlight: '#36E7C8',label: 'Credit ( Naam )'}";
//              trim($RoznamaArr[1], '"');
//             }
//     }
// } else { echo $con->error;
// }


}

?>