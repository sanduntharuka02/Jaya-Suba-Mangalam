<?php
include("auth_session.php");
include 'includes/header.php';
$ready_user = $_SESSION['user_type'];
if($ready_user != "Admin"){
  header("Location: index.php");
}
?>

<style type="text/css">
form.register-form,
form.login-form,
form#pahere_payement_form,
form#paypal_form,
form#product_items_admin_CRUD {
    width: 700px;
    max-width: 100%;
    margin: 0 auto;
    padding: 20px;
    border-radius: 5px;
}

#buy_now_btn {
    background-color: #413bff;
    border: 0px solid transparent;
    border-radius: 5px;
    padding: 10px 40px;
    color: #ffffff;
}

form#pahere_payement_form div div,
form#paypal_form div div,
#product_items_admin_CRUD div div div {
    width: 48% !important;
    display: inline-block !important;
    vertical-align: top !important;
    padding: 0px 20px;
}

/* =================== */
@media(max-width: 768px) {

    form#pahere_payement_form div div,
    form#paypal_form div div,
    #product_items_admin_CRUD div div div {
        width: 100% !important;
        display: inline-block !important;
    }
}
</style>

<div class="container">
    <div class="row">
        <div class="col-lg-12 text-center home-banner">

        </div>
    </div>
</div>




<div class="container-fluid" style="padding: 20px 15px !important;padding-top: 70px !important;">
    <div class="row">

        <div class="col-lg-12 text-center">
            <h5><a href="adminpanel.php"><strong>Back to Dashboard</strong></a></h5>
            <h4>Supplier Details Section</h4><br>
        </div>

        <div class="col-lg-12" id="crud_reload_position">
            <div class="present_post_details text-left">

                <?php require_once 'models/process_aprove_registration.php';?>

                <?php
					if (isset($_SESSION['message'])):
				?>

                <div class="alert-<?=$_SESSION['message_type']?>">
                    <?php
						echo $_SESSION['message'];
						unset($_SESSION['message']);
					?>
                </div>

                <?php 
					endif
				?>

            </div>
        </div>
    </div>
</div>


<div class="container" style="padding: 5px 15px !important;">
    <!-- <div class="row">

		<div class="col-lg-12" style="padding-left:20px;text-align: center;">

			<label><strong>Search any supplier info:</strong></label><br>
			<input class="search-input" index-table="auto-search" id="search" placeholder=" Search ..." style="border-radius: 4px !important;
			border: 1px solid #000000 !important;width:400px;max-width:90%;"/><br>

		</div> -->

    <div id="index_table_section" class="table-responsive"
        style="overflow: auto;width: 90% !important;margin: 0px auto !important;">

        <br>
        <table border="0" width="1000px" cellpadding="0" cellspacing="0"
            class="auto-search table table-light table-striped text-left">

            <?php

			require_once "db.php";

			// Check connection
			if ($conn->connect_error) {
			  die("Connection failed: " . $conn->connect_error);
			}

			$sql = "SELECT * FROM users";
			$result = $conn->query($sql);

			if ($result->num_rows > 0) {

			  echo "<tr class='index-table-heading' style='border-top: 1px solid #202020 !important;border-color: unset !important;'>
						<th>ID</th>
						<th>Name</th>
						<th>Email</th>
						<th>Phone</th>
						<th>Address</th>
						<th>Status</th>
						<th>Action</th>
					</tr>";

			  while($row = $result->fetch_assoc()) {
			  	  if ($row["status"] != 3){
					if ($row["status"] == 0){
						echo "<tr style='border-top: 1px solid #202020 !important;border-color: unset !important; background-color: #F8DBDC !important;'>";
					}
				    else{
						echo "<tr style='border-top: 1px solid #202020 !important;border-color: unset !important;'>";
					}
			  echo "<td>".$row["id"]."</td>
				    <td>".$row["username"]."</td>
				    <td>".$row["email"]."</td>
				    <td>".$row["phone_number"]."</td>
				    <td>".$row["address"]."</td>
				    <td>".$row["status"]."</td>";
				  }
			   ?>
            <!-- <td><img src='catelog/images/blog_images/".$row["product_image"]."' style='width:120px; height:70px;'/></td> -->

            <?php
			     if ($row["status"] != 3){
			   ?>
            <td>
                <a href="admin_aprove_registration.php?edit=<?php echo $row["id"]; ?>"
                    class="btn btn-info aprove-btn">Aprove</a>&emsp;
                <a href="admin_aprove_registration.php?remove=<?php echo $row["id"]; ?>" class="btn btn-danger"
                    style="color:#ffffff !important;">
                    Deactivate</a>
                <?php if($row["status"] == 1 && $row["id"] != 1) {?>
                <div class="button-container">
                    <div class="plan-form" style="display: inline-block;">
                        <input type="hidden" class="user_id" value="<?php echo $row['id']; ?>"required>
                        <input type="hidden" class="package_name" value="Free"required>
                        <button type="submit" class="plan-btn-exe">Free</button>
                    </div>

                    <div class="plan-form" style="display: inline-block;">
                        <input type="hidden" class="user_id" value="<?php echo $row['id']; ?>"required>
                        <input type="hidden" class="package_name" value="Silver"required>
                        <button type="submit" class="plan-btn-exe">Silver</button>
                    </div>

                    <div class="plan-form" style="display: inline-block;">
                        <input type="hidden" class="user_id" value="<?php echo $row['id']; ?>"required>
                        <input type="hidden" class="package_name" value="Gold"required>
                        <button type="submit" class="plan-btn-exe">Gold</button>
                    </div>

                    <div class="plan-form" style="display: inline-block;">
                        <input type="hidden" class="user_id" value="<?php echo $row['id']; ?>"required>
                        <input type="hidden" class="package_name" value="Platinum"required>
                        <button type="submit" class="plan-btn-exe">Platinum</button>
                    </div>
                    <!-- <button class="display-btn">Free</button>
						<button class="display-btn">Silver</button>
						<button class="display-btn">Gold</button>
						<button class="display-btn">Platinum</button> -->
                </div>
                <?php }?>
            </td>

            </tr>
            <?php
			     }
			   ?>


            <?php
			  }

			  echo "<br>";

			} else {

			  echo "0 results";
			  echo "<br>";

			}

			$conn->close();

			?>

        </table>

    </div>
    <div class="col-lg-12 text-center" style="padding-top:40px;">
        <h5><a href="adminpanel.php"><strong>Back to Dashboard</strong></a></h5>
    </div>
</div>
</div>



<?php include 'includes/footer.php'; ?>

<!-- package buttons -->

<!-- <script>
$(document).ready(function(){

	

  $(".aprove-btn").click(function(){
    $(this).next().next().show();
  });
  
  
});
</script> -->

<!-- package buttons -->


<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.js" integrity="sha512-n/4gHW3atM3QqRcbCn6ewmpxcLAHGaDjpEBu4xZd47N0W2oQ+6q7oc3PXstrJYXcbNU1OHdQ1T7pAP+gi5Yu8g==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>

<script>
    

function updateUserPackage(user_id, package_name) {
  $.ajax({
    
            type: "GET",
            url: "TEST_models/process_user_package_update.php?user_id=" + user_id +
                "&package_name=" + package_name,
            datatype: "html",
            success: function(response) {
                console.log(response);
               
            }
  });
}


$(document).ready(function() {
  //window.alert("ok");

  $(".plan-btn-exe").click(function() {

    var user_id = $(this).prev().prev().val();
    var package_name = $(this).prev().val();

    updateUserPackage(user_id, package_name);


  });

});


</script>