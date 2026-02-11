<?php
ob_start();
include("auth_session.php");
if ($_SESSION['username'] == "diaperboadmin"){
  include 'includes/header-admin.php';
}else{
  include 'includes/header.php';
}
?>

<?php include 'all_package_info.php'; ?>

<div class="container">
    <div class="row">
        <div class="col-lg-12 text-center home-banner">

        </div>
    </div>
</div>

<?php

// $global_username = "";
// $global_user_email = "";
// $global_user_first_name = "";
// $global_user_last_name = "";
// $global_user_phone = "";
// $global_user_address = "";
// $global_user_city = "";

// $global_nic = "";
// $global_profile_image = "";
// $global_mbbs_number = "";
// $global_username = "";
// $global_email = "";
// $global_first_name = "";
// $global_last_name = "";
// $global_phone = "";
// $global_phone_2 = "";
// $global_address = "";
// $global_city = "";
// $global_province = "";
// $global_district = "";
// $global_specialisation = "";

$global_username = "";
$global_first_name = "";
$global_last_name = "";
$global_address = "";
$global_phone_number = "";
$global_email = "";
$global_nic = "";
$global_profile_image = "";
$global_full_image = "";
$global_gender = "";
$global_age = "";
//$global_country_of_residence = "";
$global_ethnicity = "";
$global_religion = "";
$global_civil_status = "";
$global_profession = "";
$global_min_education_level = "";
$global_height = "";
$global_food_preference = "";
$global_drinking = "";
$global_smoking = "";
$global_differently_abled = "";
$global_account_created_by = "";
$global_id_verified = "";
$global_publish_profile = "";
$global_country = "";
$global_district = "";
$global_city = "";
$global_caste = "";
// family
$global_f_ethnicity = "";
$global_f_religion = "";
$global_f_caste = "";
$global_f_profession = "";
$global_f_country = "";
$global_f_district = "";
$global_f_city = "";
$global_f_additional_info = "";
$global_m_ethnicity = "";
$global_m_religion = "";
$global_m_caste = "";
$global_m_profession = "";
$global_m_country = "";
$global_m_district = "";
$global_m_city = "";
$global_m_additional_info = "";

?>

<div class="container">
    <div class="row">

        <div class="col-lg-12 text-center" style=""><br><br>
            <h3 class="secodary-font">My Profile</h3>
        </div>

        <div class="col-lg-12 text-center home-banner" style="padding-top:40px !important;">

            <?php
            $globalUserId = " ";
            
            if (isset($_SESSION['globalUserId'])){
              $globalUserId = $_SESSION['globalUserId'];
            }
            
            $sql = "SELECT * FROM users WHERE id=$globalUserId";
            $result = $conn->query($sql);
            $all_user_count = $result->num_rows;
            
            while($all_user_count > 0){
            
              if ($result->num_rows >= 1) {
                while($row = $result->fetch_assoc()) {
                  if ($row["status"] == 1){
                    if (isset($_SESSION['globalUserId'])){
                        
                        // $global_username .= strval($row["username"]);
                        // $global_user_email .= strval($row["email"]);
                        // $global_user_first_name .= strval($row["first_name"]);
                        // $global_user_last_name .= strval($row["last_name"]);
                        // $global_user_phone .= strval($row["phone"]);
                        // $global_user_address .= strval($row["address"]);
                        // $global_user_city .= strval($row["city"]); 

                        $global_username .= strval($row["username"]);
                        $global_first_name .= strval($row['first_name']);
                        $global_last_name .= strval($row["last_name"]);
                        $global_address .= strval($row["address"]);
                        $global_phone_number .= strval($row["phone_number"]);
                        $global_email .= strval($row["email"]);
                        $global_nic .= strval($row["nic"]);
                        $global_profile_image .= strval($row["profile_image"]);
                        $global_full_image .= strval($row["full_image"]);
                        $global_gender .= strval($row["gender"]);
                        $global_age .= strval($row["age"]);
                        //$global_country_of_residence .= strval($row["country_of _residence"]);
                        $global_ethnicity .= strval($row["ethnicity"]);
                        $global_religion .= strval($row["religion"]);
                        $global_civil_status .= strval($row["civil_status"]);
                        $global_profession .= strval($row['profession']);
                        $global_min_education_level .= strval($row["min_education_level"]);
                        $global_height .= strval($row["height"]);
                        $global_food_preference .= strval($row["food_preference"]);
                        $global_drinking .= strval($row["drinking"]);
                        $global_smoking .= strval($row["smoking"]);
                        $global_differently_abled .= strval($row["differently_abled"]);
                        $global_account_created_by .= strval($row["account_created_by"]);
                        $global_id_verified .= strval($row["id_verified"]);
                        $global_publish_profile .= strval($row["publish_profile"]);
                        $global_country .= strval($row["country"]);
                        $global_district .= strval($row["district"]);
                        $global_city .= strval($row["city"]);
                        $global_caste .= strval($row["caste"]);
            
                        break;
            
                    }
                  }
                }
              }
              $all_user_count -= 1;
            }

            $sql_ = "SELECT * FROM family WHERE user_id=$globalUserId";
            $result_ = $conn->query($sql_);
            $all_user_count_ = $result_->num_rows;
            
            //echo "<h1>".$globalUserId."</h1>";
            while($all_user_count_ > 0){
            
              if ($result_->num_rows >= 1) {
                while($row = $result_->fetch_assoc()) {
                  
                    if (isset($_SESSION['globalUserId'])){
                        
                        $global_f_ethnicity .= strval($row["f_ethnicity"]);
                        $global_f_religion .= strval($row['f_religion']);
                        $global_f_caste .= strval($row["f_caste"]);
                        $global_f_profession .= strval($row["f_profession"]);
                        $global_f_country .= strval($row["f_country"]);
                        $global_f_district .= strval($row["f_district"]);
                        $global_f_city .= strval($row["f_city"]);
                        $global_f_additional_info .= strval($row["f_additional_info"]);
                        $global_m_ethnicity .= strval($row["m_ethnicity"]);
                        $global_m_religion .= strval($row["m_religion"]);
                        $global_m_caste .= strval($row["m_caste"]);
                        $global_m_profession .= strval($row["m_profession"]);
                        $global_m_country .= strval($row["m_country"]);
                        $global_m_district .= strval($row["m_district"]);
                        $global_m_city .= strval($row['m_city']);
                        $global_m_additional_info .= strval($row["m_additional_info"]);
                        
                        break;
            
                    }
                  
                }
              }
              $all_user_count_ -= 1;
            }
        ?>

        </div>
    </div>
</div>


<?php
if (isset($_POST['submit'])){

		    require_once "db.php"; 

        $email = $_POST['email'];
        $password = $_POST['password'];

        // Check user is exist in the database
        $query = "SELECT * FROM users WHERE email='$email'
                  AND password='$password'";
        $result = mysqli_query($conn, $query) or die(mysql_error());
        $rows = mysqli_num_rows($result);

        if ($rows == 1) {

            $_SESSION['email'] = $email;

            $userIdForProfileUpdate;
            $sql_userId = "SELECT id FROM users WHERE  email='$email'
                              AND password='$password'";
            $result_userId = $conn->query($sql_userId);
            if ($result_userId->num_rows > 0) {
              while($row = $result_userId->fetch_assoc()) {
                $userIdForProfileUpdate = $row["id"];
                //echo $userIdForProfileUpdate;
              }
            }
            // Redirect to user home page
            header("Location: profile_edit_button_page.php?edit=".$userIdForProfileUpdate);

        } else {
            echo "<script>window.alert('Invalid email or password.');</script>";
        }
 }
 ob_end_flush();
?>

<style type="text/css">
form#user-profile-verify-form {
    width: 100%;
    max-width: 600px;
    margin: 0 auto;
    padding: 40px;
    padding-top: 65px !important;
    border-radius: 5px;
    border: 1px solid #eaeaea;
    background-color: rgba(250, 250, 250, 0.5);
}

form#user-profile-verify-form div {
    width: 100% !important;
    display: inline-block !important;
    vertical-align: top !important;
    padding: 0px 10px;
}

@media(max-width: 768px) {
    form#user-profile-verify-form div {
        width: 100% !important;
        display: inline-block !important;
    }
}

/* --------------------- */
.user-info-table {}

.user-info-table td {
    width: 49%;
}

.new-key,
.new-value {
    width: 49%;
    text-align: left;
}

.new-key {
    font-weight: bold;
    padding-bottom: 10px;
}

/* --------------------- */

@media(max-width:600px) {
    .user-info-table td {
        width: 100%;
        display: flex;
        justify-content: center;
        align-items: flex-start;
    }

    .user-info-table td .new-value {
        padding-left: 20px;
    }
}
</style>


<div class="container" style="padding: 20px 15px !important;">
    <div class="row">

        <div class="col-lg-12 text-center">

            <table class="user-info-table" width="100%" border="0" cellspacing="0" cellpadding="0">

                <tr>
                    <!-- <td><label class="new-key">Profile Image: </label><label class="new-value"><?php //echo $global_profile_image; ?></label></td> -->
                    <td><img src="catelog/images/peoples/<?php echo $global_profile_image; ?>"
                            style='width:120px; height:70px;' /></td>
                    <td><img src="catelog/images/peoples/<?php echo $global_full_image; ?>"
                            style='width:120px; height:70px;' /></td>
                </tr>
                <tr>
                    <td><label class="new-key">NIC: </label><label class="new-value"><?php echo $global_nic; ?></label>
                    </td>
                    <td><label class="new-key">Name: </label><label
                            class="new-value"><?php echo $global_username; ?></label></td>
                </tr>
                <tr>
                    <td><label class="new-key">First Name: </label><label
                            class="new-value"><?php echo $global_first_name; ?></label></td>
                    <td><label class="new-key">Last Name: </label><label
                            class="new-value"><?php echo $global_last_name; ?></label></td>
                </tr>
                <tr>
                    <td><label class="new-key">Address: </label><label
                            class="new-value"><?php echo $global_address; ?></label></td>
                    <td><label class="new-key">Phone: </label><label
                            class="new-value"><?php echo $global_phone_number; ?></label></td>
                </tr>
                <tr>
                    <td><label class="new-key">Email: </label><label
                            class="new-value"><?php echo $global_email; ?></label></td>
                    <td><label class="new-key">Gender: </label><label
                            class="new-value"><?php echo $global_gender; ?></label></td>
                </tr>
                <tr>
                    <td><label class="new-key">Age: </label><label class="new-value"><?php echo $global_age; ?></label>
                    </td>
                    <td><label class="new-key">Publish Profile: </label><label
                            class="new-value"><?php echo $global_publish_profile; ?></label></td>
                </tr>
                <tr>
                    <td><label class="new-key">Ethnicity: </label><label
                            class="new-value"><?php echo $global_ethnicity; ?></label></td>
                    <td><label class="new-key">Religion: </label><label
                            class="new-value"><?php echo $global_religion; ?></label></td>
                </tr>
                <tr>
                    <td><label class="new-key">Country: </label><label
                            class="new-value"><?php echo $global_country; ?></label></td>
                    <td><label class="new-key">District: </label><label
                            class="new-value"><?php echo $global_district; ?></label></td>
                </tr>
                <tr>
                    <td><label class="new-key">City: </label><label
                            class="new-value"><?php echo $global_city; ?></label></td>
                    <td><label class="new-key">Caste: </label><label
                            class="new-value"><?php echo $global_caste; ?></label></td>
                    <!-- <td><label class="new-key">Country Of Residence: </label><label class="new-value"><?php //echo $global_country_of_residence; ?></label></td> -->
                </tr>
                <tr>
                    <td><label class="new-key">Civil Status: </label><label
                            class="new-value"><?php echo $global_civil_status; ?></label></td>
                    <td><label class="new-key">Profession: </label><label
                            class="new-value"><?php echo $global_profession; ?></label></td>
                </tr>
                <tr>
                    <td><label class="new-key">Min Education Level: </label><label
                            class="new-value"><?php echo $global_min_education_level; ?></label></td>
                    <td><label class="new-key">Height: </label><label
                            class="new-value"><?php echo $global_height; ?></label></td>
                </tr>
                <tr>
                    <td><label class="new-key">Food Preference: </label><label
                            class="new-value"><?php echo $global_food_preference; ?></label></td>
                    <td><label class="new-key">Drinking: </label><label
                            class="new-value"><?php echo $global_drinking; ?></label></td>
                </tr>
                <tr>
                    <td><label class="new-key">Smoking: </label><label
                            class="new-value"><?php echo $global_smoking; ?></label></td>
                    <td><label class="new-key">Differently Abled: </label><label
                            class="new-value"><?php echo $global_differently_abled; ?></label></td>
                </tr>
                <tr>
                    <td><label class="new-key">Account Created By: </label><label
                            class="new-value"><?php echo $global_account_created_by; ?></label></td>
                    <td><label class="new-key">ID Verified: </label><label
                            class="new-value"><?php echo $global_id_verified; ?></label></td>
                </tr>

                <tr>
                    <td><label class="new-key">Father Ethnicity: </label><label
                            class="new-value"><?php echo $global_f_ethnicity; ?></label></td>
                    <td><label class="new-key">Father Religion: </label><label
                            class="new-value"><?php echo $global_f_religion; ?></label></td>
                </tr>
                <tr>
                    <td><label class="new-key">Father Caste: </label><label
                            class="new-value"><?php echo $global_f_caste; ?></label></td>
                    <td><label class="new-key">Father Profession: </label><label
                            class="new-value"><?php echo $global_f_profession; ?></label></td>
                </tr>
                <tr>
                    <td><label class="new-key">Father Country: </label><label
                            class="new-value"><?php echo $global_f_country; ?></label></td>
                    <td><label class="new-key">Father District: </label><label
                            class="new-value"><?php echo $global_f_district; ?></label></td>
                </tr>
                <tr>
                    <td><label class="new-key">Father City: </label><label
                            class="new-value"><?php echo $global_f_city; ?></label></td>
                    <td><label class="new-key">Father Additional Information: </label><label
                            class="new-value"><?php echo $global_f_additional_info; ?></label></td>
                </tr>
                <tr>
                    <td><label class="new-key">Mother Ethnicity: </label><label
                            class="new-value"><?php echo $global_m_ethnicity; ?></label></td>
                    <td><label class="new-key">Mother Religion: </label><label
                            class="new-value"><?php echo $global_m_religion; ?></label></td>
                </tr>
                <tr>
                    <td><label class="new-key">Mother Caste: </label><label
                            class="new-value"><?php echo $global_m_caste; ?></label></td>
                    <td><label class="new-key">Mother Profession: </label><label
                            class="new-value"><?php echo $global_m_profession; ?></label></td>
                </tr>
                <tr>
                    <td><label class="new-key">Mother Country: </label><label
                            class="new-value"><?php echo $global_m_country; ?></label></td>
                    <td><label class="new-key">Mother District: </label><label
                            class="new-value"><?php echo $global_m_district; ?></label></td>
                </tr>
                <tr>
                    <td><label class="new-key">Mother City: </label><label
                            class="new-value"><?php echo $global_m_city; ?></label></td>
                    <td><label class="new-key">Mother Additional Information: </label><label
                            class="new-value"><?php echo $global_m_additional_info; ?></label></td>
                </tr>


            </table>

            <br><br>
        </div>

        <!-- Display the get request -->

        <div class="col-lg-12 text-center">

        <div>
        <table border="0" width="1000px" cellpadding="0" cellspacing="0" class="auto-search table table-light table-striped text-left">
            <?php

                require_once "db.php";

                // Check connection
                if ($conn->connect_error) {
                die("Connection failed: " . $conn->connect_error);
                }

                $sql = "SELECT * FROM users WHERE id=$globalUserId";
                $result = $conn->query($sql);

                if ($result->num_rows > 0) {

                    echo "<tr class='index-table-heading' style='border-top: 1px solid #202020 !important;border-color: unset !important;'>
						
						<th>Requested User</th>
						<th>Action</th>
					</tr>";

                    while($row = $result->fetch_assoc()) {
                        if ($row["status"] != 0){
                            
                        //echo $row["ready_to_accept"]. "<br>";

                        $number_list = $row["ready_to_accept"]; // Your original string
                        $number_array = explode(',', $number_list); // Split the string into an array

                        $number_list1 = $row["conform_the_request"];
                        $number_array1 = explode(',', $number_list1);
                        

                        // Loop through the array and print each element
                        for ($i = 0; $i < count($number_array); $i++) {
                            //echo $number_array[$i] . "<br>";
                        
                            // Corrected and highlighted code
                            $sql = "SELECT * FROM users WHERE id = ?";
                            $stmt = $conn->prepare($sql);
                            $stmt->bind_param("i", $number_array[$i]); // "i" denotes an integer type
                            $stmt->execute();
                            $result = $stmt->get_result();
                        
                            if ($result->num_rows > 0) {
                                while ($row = $result->fetch_assoc()) {

                                    echo "<tr style='border-top: 1px solid #202020 !important;border-color: unset !important;'>
                                    <td>".$row["username"]."</td>";
            ?>

                                    <td>
                                    <a href="viewBlog.php?id=<?php echo $row["id"]; ?>&update_request=false" class="btn btn-info" target="_blank">View Profile</a>&emsp;
                                    <div class="accept_reject_btn 333" style="display: inline-block;">
                                    <div class="plan-form" style="display: inline-block;">
                                        <form action="TEST_models/process_plan_exe.php" method = "POST">
                                            <input type="hidden" class="user_id" value="<?php echo $globalUserId; ?>" name="accept_conformd_user" required>
                                            <input type="hidden" class="user_id" value="<?php echo $row['id']; ?>" name="requst_send_user" required>
                                            <button type="submit" class="accept-btn" name="conform_the_request">Accept</button>&emsp;
                                        </form>
                                    </div>
                                    <div class="plan-form" style="display: inline-block;">
                                        <form action="TEST_models/process_plan_exe.php" method = "POST">
                                            <input type="hidden" class="user_id" value="<?php echo $globalUserId; ?>" name="accept_reject_user" required>
                                            <input type="hidden" class="user_id" value="<?php echo $row['id']; ?>" name="requst_send_user" required>
                                            <button type="submit" class="riject-btn" name="riject-btn">Riject</button>&emsp;
                                        </form>
                                    </div>
                                    </div>
                                    <br>
                                    <!-- ///////////////////////////// -->
                                    
                                    
                                    <!-- ///////////////////////////// -->
                                    <!-- <button> Accept </button>&emsp;
                                    <button> Riject </button>&emsp;<br> -->
                                    </td>
                                    </tr>

            <?php
                                    
                                }
                            }
                        
                            //$stmt->close();
                        }
            ?>

            <!-- for print the accepted profiles -->
            
            <?php
            for ($i = 0; $i < count($number_array1); $i++) {
                            //echo $number_array[$i] . "<br>";
                        
                            // Corrected and highlighted code
                            $sql = "SELECT * FROM users WHERE id = ?";
                            $stmt = $conn->prepare($sql);
                            $stmt->bind_param("i", $number_array1[$i]); // "i" denotes an integer type
                            $stmt->execute();
                            $result = $stmt->get_result();
                        
                            if ($result->num_rows > 0) {
                                while ($row = $result->fetch_assoc()) {

                                    echo "<tr style='border-top: 1px solid #202020 !important;border-color: unset !important;'>
                                    <td>".$row["username"]."</td>";
            ?>

                                    <td>
                                    <a href="viewBlog.php?id=<?php echo $row["id"]; ?>&update_request=false" class="btn btn-info" target="_blank">View Profile</a>&emsp;
                                    <div class="accept_reject_btn 333" style="display: inline-block;">
                                    <div class="plan-form" style="display: inline-block;">
                                            <input type="hidden" class="user_id" value="<?php echo $globalUserId; ?>" name="accept_conformd_user" required>
                                            <input type="hidden" class="user_id" value="<?php echo $row['id']; ?>" name="requst_send_user" required>
                                            <button>Accepted</button>&emsp;
                                    </div>
                                    </div>
                                    <br>
                                    <!-- ///////////////////////////// -->
                                    
                                    
                                    <!-- ///////////////////////////// -->
                                    <!-- <button> Accept </button>&emsp;
                                    <button> Riject </button>&emsp;<br> -->
                                    </td>
                                    </tr>

            <?php
                                    
                                }
                            }
                        
                            //$stmt->close();
                        }
            ?>

            <!-- for print the accepted profiles -->

            <?php
                        }
                    }
                }
            ?>
        </table>
        </div>
        </div>

        <!-- Display the get request -->

        <div class="col-lg-12 text-center 111">
            <button class="btn btn-primary confirm-account-edit-btn"
                style="background-color: #0cb8b6;color: #ffffff;border: 0;padding: 8px 8px;width: 220px; border-radius:5%;">Edit
                My Profile</button>
            <br><br>
        </div>

        <div class="col-lg-12 text-center 222">
            <h3 class="secodary-font">Confirm your account to edit</h3>
            <br><br>
        </div>

        <div class="col-lg-2 d-none d-lg-block text-center">
            <?php //include "models/popup_products.php"; ?>
        </div>

        <div class="col-lg-8 col-md-12 222" id="crud_reload_position">
            <div class="present_post_details text-left">

                <div id="crud_wrapper" style="width:100%;margin: 0 auto;">
                    <form action="user-profile.php" method="POST" id="user-profile-verify-form"
                        class="form-bg-all-glass">

                        <input type="hidden" name="id" value="<?php echo $id;?>"></input>

                        <div class="form-group">
                            <label>Email:</label><br>
                            <input type="text" name="email" class="form-control" value="" placeholder="Email"></input>
                        </div><br><br>

                        <div class="form-group">
                            <label>Password:</label><br>
                            <input type="password" name="password" class="form-control" value=""
                                placeholder="Password"></input>
                        </div><br><br>


                        <div class="form-group">
                            <div style="width:100% !important;text-align:center !important;">
                                <button type="submit" name="submit" class="btn btn-primary"
                                    style="background-color: #0cb8b6;color: #ffffff;border: 0;padding: 8px 8px;width: 100px; border-radius:5%;">Edit</button>
                                <label class="btn btn-primary cancel-exe"
                                    style="color:#ffffff !important;background-color: #0cb8b6;color: #ffffff;border: 0;padding: 8px 8px;width: 100px; border-radius:5%;">
                                    cancel
                                </label><br><br>
                            </div>
                        </div>

                    </form>

                </div>
            </div>
        </div>

        <div class="col-lg-2 d-none d-lg-block text-center">
            <?php //include "models/popup_products.php"; ?>
        </div>

    </div>
</div>



<div class="container">
    <div class="row">
        <div class="col-lg-12 text-center home-banner">

        </div>
    </div>
</div>


<div class="container">
    <div class="row">

    </div>
</div>


<?php include 'includes/footer.php' ?>

<script>
$(document).ready(function() {

    $(".111").show();
    $(".222").hide();

    $(".confirm-account-edit-btn").click(function() {
        $(".111").hide();
        $(".222").show();
    });

    $(".cancel-exe").click(function() {
        $(".111").show();
        $(".222").hide();
    });

});
</script>
<!-- 
<script>
$(document).ready(function() {

    $(".333").show();
    $(".444").hide();
    $(".555").hide();

    $(".accept-btn").click(function() {
        var x = $(this).prev().val();
        var y = $(this).prev().prev().val();

       // window.alert(y);

        $(this).parent().parent().next().show();
        $(this).parent().parent().hide();

        update_the_database(x,y);
    });

    $(".riject-btn").click(function() {
        var x = $(this).prev().val();
        var y = $(this).prev().prev().val();

        // window.alert(y);

        $(this).parent().parent().hide();

        update_the_database(x,y);
    });

});


function update_the_database(x,y) {
        $.ajax({
            type: "GET",
            url: "TEST_models/process_accept_reject_btn.php?x=" + x +
                "&y=" + y ,
            datatype: "html",
            success: function(response) {
                console.log(response);
                $(".load-ajax-filter-product-data").html(response);
            }
        });
    }

</script> -->