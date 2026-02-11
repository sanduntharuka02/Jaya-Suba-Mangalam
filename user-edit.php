<?php
include("auth_session.php");
if ($_SESSION['username'] == "diaperboadmin"){
	include 'includes/header-admin.php';
}else{
	include 'includes/header.php';
}
?>

<div class="container">
  <div class="row">
    <div class="col-lg-12 text-center home-banner">
        
    </div>
  </div>
</div>



<div class="container">
  <div class="row">
    <div class="col-lg-12 text-center home-banner" style="padding-top:70px !important;">
        
    </div>
  </div>
</div>


<style type="text/css">

form#product_items_admin_CRUD{
  width: 900px;
  max-width: 100%;
  margin: 0 auto;
  padding: 20px;
  border-radius: 5px;
}
#product_items_admin_CRUD div div div{
  width: 48% !important;
  display: inline-block !important;
  vertical-align: top !important;
  padding: 0px 20px;
  padding-top: 0px !important;
}

@media(max-width: 768px){
  #product_items_admin_CRUD div div div{
    width: 100% !important;
    display: inline-block !important;
  }
}

#index_table_section {
  height: 400px !important;
}
table#index_table tbody th, table#index_table tbody td {
  max-width: 150px;
  overflow: hidden;
}
#index_table_section table tr th, #index_table_section table tr td {
  white-space: nowrap !important;
}

</style>
<?php
$user_id_from_url = "";

if (isset($_GET['edit'])){

    $user_id_from_url = $_GET['edit'];

}
?>
<div class="container-fluid" style="padding: 20px 15px !important;">
	<div class="row">

		<div class="col-lg-12 text-center">
	      <h3 class="secodary-font">Edit Profile</h3>
	      <br><br>
	    </div>
	    
        <div class="col-lg-2 d-none d-lg-block text-center">
          <?php //include "models/popup_products.php"; ?>
          <?php //include "models/popup_products.php"; ?>
        </div>

		<div class="col-lg-8 col-md-12" id="crud_reload_position">
			<div class="present_post_details text-left">

				<?php require_once 'models/process-edit-users.php';?>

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

				<div id="crud_wrapper" style="width:100%;margin: 0 auto;">
					<form action="models/process-edit-users.php" method="POST" id="product_items_admin_CRUD" class="form-bg-all-glass" enctype="multipart/form-data">
						<div id="crud_operation_section" style="padding-top: 30px;">
							<div class="row" style="">

								<input type="hidden" name="id" value="<?php echo $id;?>"></input>

								<div class="form-group">
									<label>User Profile Name:</label><br>
									<input type="text" name="username" class="form-control" value="<?php echo $username; ?>"></input>
								</div>
								<div class="form-group">
									<label>First Name:</label><br>
									<input type="text" name="first_name" class="form-control" value="<?php echo $first_name; ?>"></input>
								</div>
								<div class="form-group">
									<label>Last name:</label><br>
									<input type="text" name="last_name" class="form-control" value="<?php echo $last_name; ?>"></input>
								</div>
								
								<div class="form-group">
									<label>Address:</label><br>
									<input type="text" name="address" class="form-control" value="<?php echo $address; ?>"></input>
								</div>
								<div class="form-group">
									<label>Phone number:</label><br>
									<input type="text" name="phone_number" class="form-control" value="<?php echo $phone_number; ?>"></input>
								</div>
								<div class="form-group">
									<label>Email:</label><br>
									<input type="text" name="email" class="form-control" value="<?php echo $email; ?>"></input>
								</div>
								<div class="form-group">
									<label>NIC:</label><br>
									<input type="text" name="nic" class="form-control" value="<?php echo $nic; ?>"></input>
								</div>
								
								<div class="form-group" style="width: calc(100% - 30px) !important;">
									<label>Profile Image:</label><br>
									<input type="file" name="profile_image" id="profile_image" class="form-control"  onchange="validateProductFileExtension(this.value);" value="<?php echo $profile_image; ?>" style="display:none;"></input>
									<label for="profile_image" id="product_file_script_styles" class="form-control">Select Product Image</label>
								</div>
								<div class="form-group" style="width: calc(100% - 30px) !important;">
									<label>Full Image:</label><br>
									<input type="file" name="full_image" id="full_image" class="form-control"  onchange="validateProductFileExtension1(this.value);" value="<?php echo $profile_image; ?>" style="display:none;"></input>
									<label for="full_image" id="product_file_script_styles1" class="form-control">Select Product Image</label>
								</div>
								<div class="form-group">
									<label>Gender:</label><br>
									<select name="gender" style="width:100% !important;padding: 8px 10px;" required>

													<?php if ($gender == ""): ?>
													<option value="">Select a Option</option>
													<option value="Male">Male</option>
													<option value="Female">Female</option>
													<option value="Other">Other</option>
													
													
													<?php else: ?>
														<option value="<?php echo $gender; ?>">
														<?php echo $gender; ?>
														</option>
													<option value="Male">Male</option>
													<option value="Female">Female</option>
													<option value="Other">Other</option>
													
									<?php endif ?>

               						</select>
								</div>
								<div class="form-group">
									<label>Age:</label><br>
									<input type="text" name="age" class="form-control" value="<?php echo $age; ?>"></input>
								</div>
								
								<div class="form-group">
									<label>Ethnicity:</label><br>
									<select name="ethnicity" style="width:100% !important;padding: 8px 10px;" required>

													<?php if ($ethnicity == ""): ?>
													<option value="">Select a Option</option>
													<option value="sinhalese">Sinhalese</option>
													<option value="tamil">Tamil</option>
													<option value="muslim">Muslim</option>
													<option value="burgher">Burgher</option>
													<option value="other">Other</option>
													
													<?php else: ?>
														<option value="<?php echo $ethnicity; ?>">
														<?php echo $ethnicity; ?>
														</option>
													<option value="sinhalese">Sinhalese</option>
													<option value="tamil">Tamil</option>
													<option value="muslim">Muslim</option>
													<option value="burgher">Burgher</option>
													<option value="other">Other</option>
													
									<?php endif ?>

               						</select>
								</div>
								<div class="form-group">
									<label>Religion:</label><br>
									<select name="religion" style="width:100% !important;padding: 8px 10px;" required>

													<?php if ($religion == ""): ?>
													<option value="">Select a Option</option>
													<option value="buddhist">Buddhist</option>
													<option value="christian">Christian</option>
													<option value="islam">Islam</option>
													<option value="hindu">Hindu</option>
													<option value="agnostic">Agnostic</option>
													<option value="catholic">Catholic</option>
													<option value="none">None</option>
													<option value="other">Other</option>
													
													<?php else: ?>
														<option value="<?php echo $religion; ?>">
														<?php echo $religion; ?>
														</option>
													<option value="buddhist">Buddhist</option>
													<option value="christian">Christian</option>
													<option value="islam">Islam</option>
													<option value="hindu">Hindu</option>
													<option value="Agnostic">Agnostic</option>
													<option value="Catholic">Catholic</option>
													<option value="none">None</option>
													<option value="other">Other</option>
													
									<?php endif ?>

									</select>
								</div>
								<div class="form-group">
									<label>Civil Status:</label><br>
									<select name="civil_status" style="width:100% !important;padding: 8px 10px;" required>

													<?php if ($civil_status == ""): ?>
													<option value="">Select a Option</option>
													<option value="never married">Never Married</option>
													<option value="widowed">Widowed</option>
													<option value="divorced">Divorced</option>
													<option value="separated">Separated</option>
													<option value="other">Other</option>
													
													<?php else: ?>
														<option value="<?php echo $civil_status; ?>">
														<?php echo $civil_status; ?>
														</option>
													<option value="never married">Never Married</option>
													<option value="widowed">Widowed</option>
													<option value="divorced">Divorced</option>
													<option value="separated">Separated</option>
													<option value="other">Other</option>
													
									<?php endif ?>

               						</select>
								</div>
								<div class="form-group">
									<label>Profession:</label><br>
									<select name="profession" style="width:100% !important;padding: 8px 10px;" required>

													<?php if ($profession == ""): ?>
													<option value="">Select a Option</option>
													<option value="Accountant">Accountant</option>
													<option value="Architect">Architect</option>
													<option value="Banker">Banker</option>
													<option value="Business Owner">Business Owner</option>
													<option value="Chef">Chef</option>
													<option value="Doctor">Doctor</option>
													<option value="Driver">Driver</option>
													<option value="Engineer">Engineer</option>
													<option value="Farmer">Farmer</option>
													<option value="Government Service">Government Service</option>
													<option value="Graphic Designer">Graphic Designer</option>
													<option value="Hotelier">Hotelier</option>
													<option value="Housewife">Housewife</option>
													<option value="IT Professional">IT Professional</option>
													<option value="Lawyer">Lawyer</option>
													<option value="Lecturer">Lecturer</option>
													<option value="Manager">Manager</option>
													<option value="Medical Professional">Medical Professional</option>
													<option value="Military">Military</option>
													<option value="Not Employed">Not Employed</option>
													<option value="Nurse">Nurse</option>
													<option value="Police officer">Police officer</option>
													<option value="Quantity surveyor">Quantity surveyor</option>
													<option value="Researcher">Researcher</option>
													<option value="Sales Executive">Sales Executive</option>
													<option value="Self Employed">Self Employed</option>
													<option value="Surveyor">Surveyor</option>
													<option value="Teacher">Teacher</option>
													<option value="Technician">Technician</option>
													<option value="other">Other</option>
													
													<?php else: ?>
														<option value="<?php echo $profession; ?>">
														<?php echo $profession; ?>
														</option>
													<<option value="Accountant">Accountant</option>
													<option value="Architect">Architect</option>
													<option value="Banker">Banker</option>
													<option value="Business Owner">Business Owner</option>
													<option value="Chef">Chef</option>
													<option value="Doctor">Doctor</option>
													<option value="Driver">Driver</option>
													<option value="Engineer">Engineer</option>
													<option value="Farmer">Farmer</option>
													<option value="Government Service">Government Service</option>
													<option value="Graphic Designer">Graphic Designer</option>
													<option value="Hotelier">Hotelier</option>
													<option value="Housewife">Housewife</option>
													<option value="IT Professional">IT Professional</option>
													<option value="Lawyer">Lawyer</option>
													<option value="Lecturer">Lecturer</option>
													<option value="Manager">Manager</option>
													<option value="Medical Professional">Medical Professional</option>
													<option value="Military">Military</option>
													<option value="Not Employed">Not Employed</option>
													<option value="Nurse">Nurse</option>
													<option value="Police officer">Police officer</option>
													<option value="Quantity surveyor">Quantity surveyor</option>
													<option value="Researcher">Researcher</option>
													<option value="Sales Executive">Sales Executive</option>
													<option value="Self Employed">Self Employed</option>
													<option value="Surveyor">Surveyor</option>
													<option value="Teacher">Teacher</option>
													<option value="Technician">Technician</option>
													<option value="other">Other</option>
													
									<?php endif ?>

									</select>
								</div>
								<div class="form-group">
									<label>Min Education Level:</label><br>
									<select name="min_education_level" style="width:100% !important;padding: 8px 10px;" required>

													<?php if ($min_education_level == ""): ?>
													<option value="">Select a Option</option>
													<option value="Up to GCE O/L">Up to GCE O/L</option>
													<option value="UP to GCE A/L">UP to GCE A/L</option>
													<option value="Diploma">Diploma</option>
													<option value="Undergraduate">Undergraduate</option>
													<option value="Bachelor's Degree Equivalent">Bachelor's Degree Equivalent</option>
													<option value="Post Graduate Diploma">Post Graduate Diploma</option>
													<option value="Master's Degree or Equivalent">Master's Degree or Equivalent</option>
													<option value="Phd or post Doctoral">Phd or post Doctoral</option>
													
													<?php else: ?>
														<option value="<?php echo $min_education_level; ?>">
														<?php echo $min_education_level; ?>
														</option>
													<option value="Up to GCE O/L">Up to GCE O/L</option>
													<option value="UP to GCE A/L">UP to GCE A/L</option>
													<option value="Diploma">Diploma</option>
													<option value="Undergraduate">Undergraduate</option>
													<option value="Bachelor's Degree Equivalent">Bachelor's Degree Equivalent</option>
													<option value="Post Graduate Diploma">Post Graduate Diploma</option>
													<option value="Master's Degree or Equivalent">Master's Degree or Equivalent</option>
													<option value="Phd or post Doctoral">Phd or post Doctoral</option>
													
													
									<?php endif ?>

									</select>
								</div>
								<div class="form-group">
									<label>Height:</label><br>
									<input type="text" name="height" class="form-control" value="<?php echo $height; ?>"></input>
								</div>
								<div class="form-group">
									<label>Food Preference:</label><br>
									<select name="food_preference" style="width:100% !important;padding: 8px 10px;" required>

													<?php if ($food_preference == ""): ?>
													<option value="">Select a Option</option>
													<option value="Non vegetarian">Non vegetarian</option>
													<option value="Vegetarian">Vegetarian</option>
													<option value="vegan">Vegan</option>
													
													
													<?php else: ?>
														<option value="<?php echo $food_preference; ?>">
														<?php echo $food_preference; ?>
														</option>
													<option value="Non vegetarian">Non vegetarian</option>
													<option value="Vegetarian">Vegetarian</option>
													<option value="vegan">Vegan</option>
													
									<?php endif ?>

               						</select>
								</div>
								<div class="form-group">
									<label>Drinking:</label><br>
									<select name="drinking" style="width:100% !important;padding: 8px 10px;" required>

													<?php if ($drinking == ""): ?>
													<option value="">Select a Option</option>
													<option value="yes">Yes</option>
													<option value="no">No</option>
													
													
													<?php else: ?>
														<option value="<?php echo $drinking; ?>">
														<?php echo $drinking; ?>
														</option>
														<option value="yes">Yes</option>
														<option value="no">No</option>
													
									<?php endif ?>

               						</select>
								</div>
								<div class="form-group">
									<label>Smoking:</label><br>
									<select name="smoking" style="width:100% !important;padding: 8px 10px;" required>

													<?php if ($smoking == ""): ?>
													<option value="">Select a Option</option>
													<option value="yes">Yes</option>
													<option value="no">No</option>
													
													
													<?php else: ?>
														<option value="<?php echo $smoking; ?>">
														<?php echo $smoking; ?>
														</option>
														<option value="yes">Yes</option>
														<option value="no">No</option>
													
									<?php endif ?>

               						</select>
								</div>
								
								<div class="form-group">
									<label>Differently Abled:</label><br>
									<input type="text" name="differently_abled" class="form-control" value="<?php echo $differently_abled; ?>"></input>
								</div>
								<div class="form-group">
									<label>Account Created By:</label><br>
									<input type="date" name="account_created_by" class="form-control" value="<?php echo $account_created_by; ?>"></input>
								</div>
								<div class="form-group">
									<label>Id Verified:</label><br>
									<input type="text" name="id_verified" class="form-control" value="<?php echo $id_verified; ?>"></input>
								</div>
								<div class="form-group">
									<label>Publish Profile:</label><br>
									<select name="publish_profile" style="width:100% !important;padding: 8px 10px;" required>

													<?php if ($publish_profile == ""): ?>
													<option value="">Select a Option</option>
													<option value="yes">Yes</option>
													<option value="no">No</option>
													
													
													<?php else: ?>
														<option value="<?php echo $publish_profile; ?>">
														<?php echo $publish_profile; ?>
														</option>
														<option value="yes">Yes</option>
														<option value="no">No</option>
													
									<?php endif ?>

               						</select>
								</div>
								<div class="form-group">
									<label>Password:</label><br>
									<input type="password" name="password" class="form-control" value="<?php echo $password; ?>"></input>
								</div>
								<div class="form-group">
									<label>Country:</label><br>
									<input type="text" name="country" class="form-control" value="<?php echo $country; ?>"></input>
								</div>
								<div class="form-group">
								<label>District:</label><br>
									<select name="district" style="width:100% !important;padding: 8px 10px;" required>

													<?php if ($district == ""): ?>
													<option value="">Select a Option</option>
													<option value="Colombo">Colombo</option>
													<option value="Gampaha">Gampaha</option>
													<option value="Kalutara">Kalutara</option>
													<option value="Kandy">Kandy</option>
													<option value="Matale">Matale</option>
													<option value="Nuwara Eliya">Nuwara Eliya</option>
													<option value="Galle">Galle</option>
													<option value="Matara">Matara</option>
													<option value="Hambantota">Hambantota</option>
													<option value="Jaffna">Jaffna</option>
													<option value="Kilinochchi">Kilinochchi</option>
													<option value="Mannar">Mannar</option>
													<option value="Vavuniya">Vavuniya</option>
													<option value="Mullaitivu">Mullaitivu</option>
													<option value="Batticaloa">Batticaloa</option>
													<option value="Ampara">Ampara</option>
													<option value="Trincomalee">Trincomalee</option>
													<option value="Kurunegala">Kurunegala</option>
													<option value="Puttalam">Puttalam</option>
													<option value="Anuradhapura">Anuradhapura</option>
													<option value="Polonnaruwa">Polonnaruwa</option>
													<option value="Badulla">Badulla</option>
													<option value="Monaragala">Monaragala</option>
													<option value="Ratnapura">Ratnapura</option>
													<option value="Kegalle">Kegalle</option>
													
													
													<?php else: ?>
														<option value="<?php echo $district; ?>">
														<?php echo $district; ?>
														</option>
														<option value="Colombo">Colombo</option>
													<option value="Gampaha">Gampaha</option>
													<option value="Kalutara">Kalutara</option>
													<option value="Kandy">Kandy</option>
													<option value="Matale">Matale</option>
													<option value="Nuwara Eliya">Nuwara Eliya</option>
													<option value="Galle">Galle</option>
													<option value="Matara">Matara</option>
													<option value="Hambantota">Hambantota</option>
													<option value="Jaffna">Jaffna</option>
													<option value="Kilinochchi">Kilinochchi</option>
													<option value="Mannar">Mannar</option>
													<option value="Vavuniya">Vavuniya</option>
													<option value="Mullaitivu">Mullaitivu</option>
													<option value="Batticaloa">Batticaloa</option>
													<option value="Ampara">Ampara</option>
													<option value="Trincomalee">Trincomalee</option>
													<option value="Kurunegala">Kurunegala</option>
													<option value="Puttalam">Puttalam</option>
													<option value="Anuradhapura">Anuradhapura</option>
													<option value="Polonnaruwa">Polonnaruwa</option>
													<option value="Badulla">Badulla</option>
													<option value="Monaragala">Monaragala</option>
													<option value="Ratnapura">Ratnapura</option>
													<option value="Kegalle">Kegalle</option>
													
									<?php endif ?>

               						</select>
								</div>
								<div class="form-group">
									<label>City:</label><br>
									<input type="text" name="city" class="form-control" value="<?php echo $city; ?>"></input>
								</div>
								<div class="form-group">
									<label>Caste:</label><br>
									<input type="text" name="caste" class="form-control" value="<?php echo $caste; ?>"></input>
								</div>
								


								<div class="form-group">
								</div>
								<div style="width:100% !important;text-align:center !important;">
									<br><br>
									<?php if ($update == true): ?>

										<button type="submit" name="update" class="btn btn-primary" style="background-color: #0cb8b6;color: #ffffff;border: 0;padding: 8px 8px;width: 140px;">Update Record</button>
										<a href="profile_edit_button_page.php?edit=<?php echo $user_id_from_url; ?>" class="btn btn-primary" style="color:#ffffff !important;background-color: #0cb8b6;color: #ffffff;border: 0;padding: 8px 8px;width: 100px;">
											cancel
					                    </a><br><br>

									<?php else: ?>
								
										<!-- <button type="submit" name="save" class="btn btn-success">Insert Record</button> -->
										
									<?php endif ?>
								</div>
							</div>
						</div>
					</form>
					
				</div>
			</div>
		</div>
		
		<div class="col-lg-2 d-none d-lg-block text-center">
          <?php //include "models/popup_products.php"; ?>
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


<!-- js image validation for profile image -->

<script type="text/javascript" language="javascript">
// Upload Product Image Files and Extention validation - Execution
function validateProductFileExtension(profile_image){
 
  var ext = profile_image.substr(profile_image.lastIndexOf('.')+1);
  var allow_ = ["png","jpg","jpeg"];

  if ((allow_[0].lastIndexOf(ext) == -1) && (allow_[1].lastIndexOf(ext) == -1) && (allow_[2].lastIndexOf(ext) == -1)){
    $('#profile_image').val("");
    window.alert("Please check the file extension.\nThe program will be accepted only '.png, '.jpg' or '.jpeg' files only.");
    document.getElementById("product_file_script_styles").style.background="#ffffff";
    document.getElementById("product_file_script_styles").style.color="#555555";
  }
  else{
    document.getElementById("product_file_script_styles").style.background="#7895E7";
    document.getElementById("product_file_script_styles").style.color="#000000";
    window.alert("Your product image is ready for upload.");
  }
}
// Upload Product Image Files and Extention validation - Execution
</script>

<!-- js image validation for profile image -->

<!-- js image validation for full image -->

<script type="text/javascript" language="javascript">
// Upload Product Image Files and Extention validation - Execution
function validateProductFileExtension1(full_image){
 
  var ext = full_image.substr(full_image.lastIndexOf('.')+1);
  var allow_ = ["png","jpg","jpeg"];

  if ((allow_[0].lastIndexOf(ext) == -1) && (allow_[1].lastIndexOf(ext) == -1) && (allow_[2].lastIndexOf(ext) == -1)){
    $('#full_image').val("");
    window.alert("Please check the file extension.\nThe program will be accepted only '.png, '.jpg' or '.jpeg' files only.");
    document.getElementById("product_file_script_styles1").style.background="#ffffff";
    document.getElementById("product_file_script_styles1").style.color="#555555";
  }
  else{
    document.getElementById("product_file_script_styles1").style.background="#7895E7";
    document.getElementById("product_file_script_styles1").style.color="#000000";
    window.alert("Your product image is ready for upload.");
  }
}
// Upload Product Image Files and Extention validation - Execution
</script>

<!-- js image validation for full image -->



<?php include 'includes/footer.php' ?>



