<?php
include('../connect_to_mysql.php') ;
include('../session.php');

$locate = "packages.php";

// for checking the page if its authenticate for this page or not 
checkPage($locate);
 

if(isset($_GET['id']))
{
    $id = $_GET['id'];
    $Nags_list = "";
    $sql = mysqli_query($con, "SELECT n.id Did,n.title Dtitle, u.full_name UName,n.date_time Dtime,n.design_no Dno,a.name Dmill,n.package_status package_status,n.type Dtype,n.quantity DQty,n.receipt_photo Drecipt, a.id Millid FROM was_nags n, was_users u, was_accounts a where n.mill_name=a.id and n.user_id= u.id and n.id='$id' and n.shop_id='$UShop'");
}else if(isset($_GET['filterday']))
{
    $FilterDay = $_GET['filterday'];
    $FilterYear = $_GET['filteryear'];
    $Nags_list = "";
    $sql = mysqli_query($con, "SELECT n.id Did,n.title Dtitle, u.full_name UName,n.date_time Dtime,n.design_no Dno,a.name Dmill,n.package_status package_status,n.type Dtype,n.quantity DQty,n.receipt_photo Drecipt, a.id Millid FROM was_nags n, was_users u, was_accounts a where n.date_time > DATE_SUB(NOW(), INTERVAL $FilterDay $FilterYear) and n.mill_name=a.id and n.user_id= u.id and n.shop_id='$UShop'");
}else if(isset($_GET['filter']))
{
    $custom = $_GET['filter'];
    $Nags_list = "";
    $sql = mysqli_query($con, "SELECT n.id Did,n.title Dtitle, u.full_name UName,n.date_time Dtime,n.design_no Dno,a.name Dmill,n.package_status package_status,n.type Dtype,n.quantity DQty,n.receipt_photo Drecipt, a.id Millid FROM was_nags n, was_users u, was_accounts a where n.mill_name=a.id and n.user_id= u.id and n.shop_id='$UShop' and n.package_status = '$custom'");
}else if(isset($_GET['start']))
{
     $Nags_list = "";
    $sql = mysqli_query($con, "SELECT n.id Did,n.title Dtitle, u.full_name UName,n.date_time Dtime,n.design_no Dno,a.name Dmill,n.package_status package_status,n.type Dtype,n.quantity DQty,n.receipt_photo Drecipt, a.id Millid FROM was_nags n, was_users u, was_accounts a where n.mill_name=a.id and n.user_id= u.id and n.shop_id='$UShop' ORDER BY n.id DESC LIMIT 200");
}
else{

    $Nags_list = "";
    $sql = mysqli_query($con, "SELECT n.id Did,n.title Dtitle, u.full_name UName,n.date_time Dtime,n.design_no Dno,a.name Dmill,n.package_status package_status,n.type Dtype,n.quantity DQty,n.receipt_photo Drecipt, a.id Millid 
        FROM was_nags n
        JOIN was_users u on n.user_id = u.id 
        JOIN was_accounts a on n.mill_name = a.id 
        where  n.shop_id='$UShop' ");
  
}
 
$productCount = mysqli_num_rows($sql); // count the output amount
if ($productCount > 0) {
    while($row = mysqli_fetch_array($sql)){ 
             $id = $row["Did"];
             $UFullName = $row["UName"];
             $UFullName = $row["UName"];
             $Date = $row["Dtime"];
             $DesignNo = $row["Dno"];
             $NagTitle = $row["Dtitle"];
             $MillName = $row["Dmill"];
             $Millid = $row["Millid"];
             $Type = $row["Dtype"];
             $Qty = $row["DQty"];
             $Recipt_Photo = $row["Drecipt"];
             $nagStatus = $row["package_status"];
             $time = strtotime($Date);
            $Dt = date("d-m-y g:i A", $time);

             $s = "&#39;". $NagTitle. "&#39;";
             
            if($nagStatus=="notready")
            {
                $slipStatus =  'Sending Slip';
                $checkboxName = 'ship';
                $checkboxStyle = 'style=" outline: 5px solid #f25656;"';
                $button = "| <button class='btn btn-danger m-b-sm' onclick='delete_nag($id)'><i class='fa fa-thumbs-down'></i> Delete</button> | <button class='btn btn-info m-b-sm' onclick='approve_nag($id)' id='appsubmit'><i class='fa fa-check-square'></i> Approve</button> <br/> <span><input type='checkbox' title='$slipStatus' $checkboxStyle class='form-control  pull-right checkbox ".$checkboxName."' name='".$checkboxName."[]' id='$id' value='$id' >  ";
                $editButton = "<li><a href='javascript:;' onclick='edit_nag($id);'><i class='fa fa-search'></i>Edit</a></li>";

            }
            else
            {
             $editButton = "";
                $button = " ";
            }
             $returnArr = array(
                "1" => $id, 
                "2" => "$Dt", 
                "3" =>  "$DesignNo", 
                "4" => " $UFullName ", 
                "5" => "<a href='comp_data.php?id=$Millid' class='btn btn-primary'>$MillName</a>", 
                "6" => "$Type", 
                "7" => $Qty, 
                "8" => "<div class='btn-group m-b-sm'>
                            
                          <button type='button' class='btn btn-primary dropdown-toggle' data-toggle='dropdown' aria-expanded='false'>
                              <i class='fa fa-gears'></i>  Action <span class='caret'></span>
                            </button>
                            <ul class='dropdown-menu' role='menu'>
                                <li><a href='javascript:;' onclick='show_nag($id);'><i class='fa fa-search'></i>View This</a></li>
                                $editButton
                                <li class='divider'></li>
                                <li><a href='javascript:;' onclick='show_nag_Title($s);'><i class='fa fa-search'></i> View By $NagTitle</button></a></li>
                               
                            </ul>
                            </div> $button", 
            );
              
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
    );
    $arr[] = $returnArr;
    $Nags_list = "You have no Nags in Store Yet Please Add One";
}
 


echo json_encode(array("data"=>$arr));
;