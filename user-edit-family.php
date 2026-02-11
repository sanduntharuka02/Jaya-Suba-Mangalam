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
	      <h3 class="secodary-font">Edit Family Details</h3>
	      <br><br>
	    </div>
	    
        <div class="col-lg-2 d-none d-lg-block text-center">
          <?php //include "models/popup_products.php"; ?>
          <?php //include "models/popup_products.php"; ?>
        </div>

		<div class="col-lg-8 col-md-12" id="crud_reload_position">
			<div class="present_post_details text-left">

				<?php require_once 'models/process-edit-family.php';?>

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
					<form action="models/process-edit-family.php" method="POST" id="product_items_admin_CRUD" class="form-bg-all-glass" enctype="multipart/form-data">
						<div id="crud_operation_section" style="padding-top: 30px;">
							<div class="row" style="">

								<input type="hidden" name="id" value="<?php echo $id;?>"></input>
                                <input type="hidden" name="user_id" value="<?php echo $user_id;?>"></input>
								
								<div class="form-group">
									<label>Father Ethnicity:</label><br>
									<select name="f_ethnicity" style="width:100% !important;padding: 8px 10px;" required>

													<?php if ($f_ethnicity == ""): ?>
													<option value="">Select a Option</option>
													<option value="sinhalese">Sinhalese</option>
													<option value="tamil">Tamil</option>
													<option value="muslim">Muslim</option>
													<option value="burgher">Burgher</option>
													<option value="other">Other</option>
													
													<?php else: ?>
														<option value="<?php echo $f_ethnicity; ?>">
														<?php echo $f_ethnicity; ?>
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
									<label>Father Religion:</label><br>
									<select name="f_religion" style="width:100% !important;padding: 8px 10px;" required>

													<?php if ($f_religion == ""): ?>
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
														<option value="<?php echo $f_religion; ?>">
														<?php echo $f_religion; ?>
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
									<label>Father Caste:</label><br>
									<input type="text" name="f_caste" class="form-control" value="<?php echo $f_caste; ?>"></input>
								</div>
								
								<div class="form-group">
									<label>Father Profession:</label><br>
									<select name="f_profession" style="width:100% !important;padding: 8px 10px;" required>

													<?php if ($f_profession == ""): ?>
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
														<option value="<?php echo $f_profession; ?>">
														<?php echo $f_profession; ?>
														</option>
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
													
									<?php endif ?>

									</select>
								</div>
								
								<div class="form-group">
									<label>Father Country:</label><br>
									<input type="text" name="f_country" class="form-control" value="<?php echo $f_country; ?>"></input>
								</div>
								
								<div class="form-group">
								<label>Father District:</label><br>
									<select name="f_district" style="width:100% !important;padding: 8px 10px;" required>

													<?php if ($f_district == ""): ?>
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
														<option value="<?php echo $f_district; ?>">
														<?php echo $f_district; ?>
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
									<label>Father City:</label><br>
									<input type="text" name="f_city" class="form-control" value="<?php echo $f_city; ?>"></input>
								</div>
								<div class="form-group">
									<label>Father Aditional Information:</label><br>
									<input type="text" name="f_additional_info" class="form-control" value="<?php echo $f_additional_info; ?>"></input>
								</div>

                                <div class="form-group">
									<label>Mother Ethnicity:</label><br>
									<select name="m_ethnicity" style="width:100% !important;padding: 8px 10px;" required>

													<?php if ($m_ethnicity == ""): ?>
													<option value="">Select a Option</option>
													<option value="sinhalese">Sinhalese</option>
													<option value="tamil">Tamil</option>
													<option value="muslim">Muslim</option>
													<option value="burgher">Burgher</option>
													<option value="other">Other</option>
													
													<?php else: ?>
														<option value="<?php echo $m_ethnicity; ?>">
														<?php echo $m_ethnicity; ?>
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
									<label>Mother Religion:</label><br>
									<select name="m_religion" style="width:100% !important;padding: 8px 10px;" required>

													<?php if ($m_religion == ""): ?>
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
														<option value="<?php echo $m_religion; ?>">
														<?php echo $m_religion; ?>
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
									<label>Mother Caste:</label><br>
									<input type="text" name="m_caste" class="form-control" value="<?php echo $m_caste; ?>"></input>
								</div>
								
								<div class="form-group">
									<label>Mother Profession:</label><br>
									<select name="m_profession" style="width:100% !important;padding: 8px 10px;" required>

													<?php if ($m_profession == ""): ?>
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
														<option value="<?php echo $m_profession; ?>">
														<?php echo $m_profession; ?>
														</option>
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
													
									<?php endif ?>

									</select>
								</div>
								
								<div class="form-group">
									<label>Mother Country:</label><br>
									<input type="text" name="m_country" class="form-control" value="<?php echo $m_country; ?>"></input>
								</div>
								
								<div class="form-group">
								<label>Mother District:</label><br>
									<select name="m_district" style="width:100% !important;padding: 8px 10px;" required>

													<?php if ($m_district == ""): ?>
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
														<option value="<?php echo $m_district; ?>">
														<?php echo $m_district; ?>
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
									<label>Mother City:</label><br>
									<input type="text" name="m_city" class="form-control" value="<?php echo $m_city; ?>"></input>
								</div>
								<div class="form-group">
									<label>Mother Aditional Information:</label><br>
									<input type="text" name="m_additional_info" class="form-control" value="<?php echo $m_additional_info; ?>"></input>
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



<?php include 'includes/footer.php' ?>



