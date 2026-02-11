<?php session_start(); ?>

<?php include 'includes/header.php'; ?>

<?php include 'all_package_info.php'; ?>

<?php

if(isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on') {
    $url = "https://";  
}else{
    $url = "http://";  
}

// Append the host(domain name, ip) to the URL.  
$url.= $_SERVER['HTTP_HOST'];  
// Append the requested resource location to the URL  
$url.= $_SERVER['REQUEST_URI'];    

//echo "<script>window.alert('$url');</script>";

$components = parse_url($url);
parse_str($components['query'], $results);
$filterParamValue = $results['id'];
$url_update_requist = $results['update_request'];

//echo "<script>window.alert('$filterParamValue');</script>";

$relatedProducts = '';
$relatedCategory = '';

$global_first_name = '';
$global_address = '';
$global_email = '';
$global_full_image = '';
$global_last_name = '';
$global_phone_number = '';
$global_nic = '';
?>

<div class="container">
    <div class="row">
        <?php

            require_once "db.php";

            if ($conn->connect_error) {
              die("Connection failed: " . $conn->connect_error);
            }

            $sql = "SELECT * FROM users WHERE id=$filterParamValue LIMIT 1";
            $result = $conn->query($sql);

            if ($result->num_rows > 0) {

              while($row = $result->fetch_assoc()) {
                  if ($row["status"] != 0){
                    $global_first_name = $row["first_name"];
                    $global_address = $row["address"];
                    $global_email = $row["email"];
                    $global_full_image = $row["full_image"];
                    $global_last_name = $row["last_name"];
                    $global_phone_number = $row["phone_number"];
                    $global_nic = $row["nic"];

                    ?>

        <div class="row">
            <div class='col-lg-12 col-md-12 col-sm-12'>
                <?php
                            
                            
                            
                        ?>
            </div>
        </div>

        <div class="row">
            <div class='col-lg-3 col-md-3 col-sm-3'>
                <?php
                            echo "<div style='text-align: center;'><img src='catelog/images/peoples/".$row["profile_image"]."' style='width:200px; height:200px; border-radius: 50%; margin-bottom: 35px;'/><br></div>";
                ?>
            </div>
            <div class='col-lg-3 col-md-3 col-sm-3'>
                <?php
                            echo "<label class='view-product-key'><span class='view-product-value'></span>".$row["username"]."</label><br>";
                ?>
            </div>
            <div class='col-lg-3 col-md-3 col-sm-3'>
                <?php
                            echo "<label class='view-product-key'><span class='view-product-value'></span>Weight : ".$row["weight"]."</label><br>";
                ?>
            </div>
            <div class='col-lg-3 col-md-3 col-sm-3'>
                <?php
                            echo "<label class='view-product-key'><span class='view-product-value'></span>Height : ".$row["height"]."</label><br>";
                ?>
            </div>
        </div>

        <div class="row">
            <div class='col-lg-3 col-md-3 col-sm-3'>
                <?php
                    echo "<label class='view-product-key'><span class='view-product-value'></span>Age : ".$row["age"]."</label><br>";
                    echo "<label class='view-product-key'><span class='view-product-value'></span>District : ".$row["district"]."</label><br>";
                    echo "<label class='view-product-key'><span class='view-product-value'></span>Religion : ".$row["religion"]."</label><br>";
                ?>
            </div>
            <div class='col-lg-3 col-md-3 col-sm-3'>
                <?php
                    echo "<label class='view-product-key'><span class='view-product-value'></span>Gender : ".$row["gender"]."</label><br>";
                    echo "<label class='view-product-key'><span class='view-product-value'></span>Caste : ".$row["caste"]."</label><br>";
                    echo "<label class='view-product-key'><span class='view-product-value'></span>Education Level : ".$row["min_education_level"]."</label><br>";
                ?>
            </div>
            <div class='col-lg-3 col-md-3 col-sm-3'>
                <?php
                    echo "<label class='view-product-key'><span class='view-product-value'></span>Birthday : ".$row["birthday"]."</label><br>";
                    echo "<label class='view-product-key'><span class='view-product-value'></span>Profession : ".$row["profession"]."</label><br>";
                    echo "<label class='view-product-key'><span class='view-product-value'></span>Marrige Status : ".$row["civil_status"]."</label><br>";
                ?>
            </div>
            <div class='col-lg-3 col-md-3 col-sm-3'>
                <?php
                    echo "<label class='view-product-key'><span class='view-product-value'></span>Race : ".$row["ethnicity"]."</label><br>";
                    echo "<label class='view-product-key'><span class='view-product-value'></span>Monthly Income : ".$row["monthly_income"]."</label><br>";
                    //echo "<label class='view-product-key'><span class='view-product-value'></span>".$row["brother_sister"]."</label><br>";
                ?>
            </div>
        </div>
        

        <?php
        require_once "db.php";
        $global_package_package_end_date = '';
        $global_request_limit = '';
        $current_date = date('Y-m-d');
        $update_request = 'false';

        

        if (isset($_SESSION['globalUserId'])){
            
                $globalUserId = $_SESSION['globalUserId'];

                $sql = "SELECT * FROM users WHERE id='$globalUserId' LIMIT 1";
                $result = $conn->query($sql);

                if ($result->num_rows > 0) {
                

                while($row = $result->fetch_assoc()) {
                    if ($row["status"] != 0){
                      
                        $global_package_package_end_date .= $row["package_end_date"];
                        $global_request_limit = $row["max_request_limit"];
                    
                    }
                }

                }
                if($current_date <= $global_package_package_end_date){
                    if($global_request_limit > 0){
                         //////////////////////////////////////////////////request and request cancel button
                    $sql = "SELECT requested_profile_id_list, rejected_profile_id_list, accepted_profile_id_list FROM users WHERE id=$globalUserId";
                    $result = $conn->query($sql);
    
                    if ($result->num_rows > 0) {
                        $row = $result->fetch_assoc();
                        $number_list = $row['requested_profile_id_list'];
                        $number_list_reject_request = $row['rejected_profile_id_list'];
                        $number_list_accept_request = $row['accepted_profile_id_list'];
    
                        // Step 2: Convert the number list into an array
                        $number_array = explode(',', $number_list);
                        $number_array_reject_request = explode(',', $number_list_reject_request);
                        $number_array_accept_request = explode(',', $number_list_accept_request);
    
                        // Step 3: Remove the specified number from the array
                        if(($key = array_search($filterParamValue, $number_array_reject_request)) !== false) {
                            echo "<form>
                                        <input type='hidden' name='request_limit' value='".$global_request_limit."'>
                                        <input type='hidden' name='request_profile_id' value='".$filterParamValue."'>
                                        <input type='hidden' name='request_limit_id' value='".$globalUserId."'>
                                        <div style='margin: 25px 0px 0px 0px;'>
                                            <label>SORRY REJECT YOUR REQUEST</label>
                                        </div>
                                 </form>";
                        }
                        else if(($key = array_search($filterParamValue, $number_array_accept_request)) !== false) {
                            
                               echo "   <input type='hidden' name='request_limit' value='".$global_request_limit."'>
                                        <input type='hidden' name='request_profile_id' value='".$filterParamValue."'>
                                        <input type='hidden' name='request_limit_id' value='".$globalUserId."'>
                                        <div style='margin: 25px 0px 0px 0px;'>
                                            <label style='display: none;'>CONGRATULATION ACCEPTED YOUR REQUEST</label>
                                            <div class='row'>
                                            <div class='col-lg-6 col-md-6 col-sm-6'>
                                    
                                                <label class='view-product-key'><span class='view-product-value'></span>First Name : ".$global_first_name."</label><br>
                                                <label class='view-product-key'><span class='view-product-value'></span>Address : ".$global_address."</label><br>
                                                <label class='view-product-key'><span class='view-product-value'></span>Email : ".$global_email."</label><br>
                                                <div style='text-align: center;'><img src='catelog/images/peoples/".$global_full_image."' style='width:200px; height:200px; border-radius: 50%; margin-bottom: 35px;'/><br></div>
                                                
                                            </div>
                                            <div class='col-lg-6 col-md-6 col-sm-6'>
                                                
                                                <label class='view-product-key'><span class='view-product-value'></span>Last Name : ".$global_last_name."</label><br>
                                                <label class='view-product-key'><span class='view-product-value'></span>Phone Number : ".$global_phone_number."</label><br>
                                                <label class='view-product-key'><span class='view-product-value'></span>NIC Number : ".$global_nic."</label><br>
                                                
                                            </div>
                                            </div>

                                        </div>";
                        }
                        else if(($key = array_search($filterParamValue, $number_array)) !== false) {
                            echo "<form method='POST' action='TEST_models/process_plan_exe.php'>
                                        <input type='hidden' name='request_limit' value='".$global_request_limit."'>
                                        <input type='hidden' name='request_profile_id' value='".$filterParamValue."'>
                                        <input type='hidden' name='request_limit_id' value='".$globalUserId."'>
                                        <div style='margin: 25px 0px 0px 0px;'>
                                            <button type='submit' name='cancel_request' style='border: 2px solid black; padding: 10px 20px; margin: 10px 0px;'>Cancel Request</button>
                                        </div>
                                 </form>";
                        }else{
                            
                                  echo "<form method='POST' action='TEST_models/process_plan_exe.php'>
                                        <input type='hidden' name='request_limit' value='".$global_request_limit."'>
                                        <input type='hidden' name='request_profile_id' value='".$filterParamValue."'>
                                        <input type='hidden' name='request_limit_id' value='".$globalUserId."'>
                                        <div style='margin: 25px 0px 0px 0px;'>
                                            <button type='submit' name='request' style='border: 2px solid black; padding: 10px 20px; margin: 10px 0px;'>Request</button>
                                        </div>
                                  </form>";
                          }
                    //////////////////////////////////////////////////request and request cancel button
                    }
                   
        //         if($global_request_limit > 0 && $url_update_requist == 'false'){

                    
        //        echo "<form method='POST' action='TEST_models/process_plan_exe.php'>
        //                     <input type='hidden' name='request_limit' value='".$global_request_limit."'>
        //                     <input type='hidden' name='request_profile_id' value='".$filterParamValue."'>
        //                     <input type='hidden' name='request_limit_id' value='".$globalUserId."'>
        //                     <div style='margin: 25px 0px 0px 0px;'>
        //                         <button type='submit' name='request' style='border: 2px solid black; padding: 10px 20px; margin: 10px 0px;'>Request</button>
        //                     </div>
        //             </form>";
        
        // }else{
        //       echo "<form method='POST' action='TEST_models/process_plan_exe.php'>
        //                     <input type='hidden' name='request_limit' value='".$global_request_limit."'>
        //                     <input type='hidden' name='request_profile_id' value='".$filterParamValue."'>
        //                     <input type='hidden' name='request_limit_id' value='".$globalUserId."'>
        //                     <div style='margin: 25px 0px 0px 0px;'>
        //                         <button type='submit' name='cancel_request' style='border: 2px solid black; padding: 10px 20px; margin: 10px 0px;'>Cancel Request</button>
        //                     </div>
        //             </form>";
        //     }
        }
    }
        }else{
            echo "<div><br><br><h3>You are not Logged in</h3><p>Please log in to show interest or respond to this advertisement online.</p></div>";
            echo " <div style='margin: 25px 0px 0px 0px;'><a class='external-link-controller' href='login.php' style='border: 2px solid black; padding: 10px 20px; margin: 10px 0px;'>Login </a><br><br></div>";
        }
        ?>
        <div style='margin: 25px 0px 0px 0px;'><a href='index.php' style='border: 2px solid black; padding: 10px 20px; margin: 10px 0px;'>Back</a></div>
        

        <?php   
                          }
        
        
                      }
        
                    }
        
                    ?>
    </div>
</div>

<?php include 'includes/footer.php'; ?>