<?
include('connect_to_mysql.php');
$count1= $count2 = 0;
 $sql = mysqli_query($con, "SELECT p.id as EmbId,r.id PackId,p.design_no as PDesignNo,r.design_no RDesignNo FROM was_package p , was_read_package r WHERE p.design_no=r.design_no;");
                   $productCount = mysqli_num_rows($sql); // count the output amount
                 if ($productCount > 0) {
                     while($row = mysqli_fetch_array($sql)){ 
                              $EmbId = $row["EmbId"];
                              $PackId = $row["PackId"];
                              $EmbDesignNo = $row["PDesignNo"];
                              $PackDesignNo = $row["RDesignNo"]; 
                              $count1++;

                             $sqlUUUU =  "UPDATE was_read_package SET id='$EmbId' where id = '$PackId';";
                             if($con->query($sqlUUUU)===true){
                                  echo "ho gya $EmbId - $EmbDesignNo <hr/>'"; 
                              $count2++;
                                 }else
                                 {
                                    echo $sqlUUUU.$con->error;exit();
                                 }

                          }
                      }
                      echo "<hr/>--------------------------------------- $count1 Itny thy or $count2 itny huy ";

?>