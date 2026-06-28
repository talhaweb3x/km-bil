<?php
include('connect_to_mysql.php') ;
include('session.php');
 
$createSlip = 0; $deleteType = 0; $page = " Emb Nags "; $deleteok = false;
$WHERE = " AND n.package_status <> 'delete'";
$getPost = $_POST['no'];
$Query = "SELECT n.old_designno OldDNo,n.total_qty total_qty,n.id Did,n.design_pic Dpic, u.full_name UName,n.date_time Dtime,n.design_no Dno,a.name Dmill,n.type Dtype,n.quantity DQty,n.receipt_photo Drecipt, a.id Millid FROM was_package n, was_users u, was_accounts a    LIMIT ".$getPost;
// echo $Query;die();
$sql = mysqli_query($con, $Query);
$Nags_list=" ";
$productCount = mysqli_num_rows($sql); // count the output amount
if ($productCount > 0) {
    $arr = array();
    while($row = mysqli_fetch_assoc($sql)){ 
        $arr[] = $row;
             $id = $row["Did"];
             $UFullName = $row["UName"];
             $Date = $row["Dtime"];
             $DesignNo = $row["Dno"];
             $DesignPic = $row["Dpic"];
             $total_qty = $row["total_qty"];
             $MillName = $row["Dmill"];
             $Millid = $row["Millid"];
             $OldDesignNo = $row["OldDNo"];
             $Type = $row["Dtype"];
             $Qty = $row["DQty"];
             $Recipt_Photo = $row["Drecipt"];
             $time = strtotime($Date);
             $Dt = date("d-m-y g:i A", $time);

             $usedQuantity = $total_qty - $Qty;
            $Nags_list .= "<tr>
                                                <td>$id </td>
                                                <td>$Dt </td> 
                                                <td>sdsdsd</td>
                                                <td>sdsdsd</td>
                                                <td>sdsdsd</td>
                                                <td>sdsdsd</td>
                                                <td>sdsd</td>
                                                <td> sdsd </td>
                                            </tr>";
            }
// $Nags_list.="</tbody>";
} else {
            // echo "$sql <hr/>".$con->error;       exit();
    
    $Nags_list = "You sdsdsd ";
} 

echo json_encode(array("data"=>$arr));
;