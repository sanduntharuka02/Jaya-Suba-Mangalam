<?php session_start(); ?>
<?php include 'includes/header.php'; ?>
<?php require_once 'db.php'; ?>

    <!--==============================
    Hero Area
    ==============================-->
    <div class="hero-wrapper hero-1" id="hero">
        <div class="global-carousel" id="heroSlider1" data-fade="true" data-slide-show="1" data-lg-slide-show="1" data-md-slide-show="1" data-sm-slide-show="1" data-xs-slide-show="1" data-arrows="false">
            <div class="hero-slider" data-bg-src="assets/img/hero/hero_bg_1_1.png">
                <div class="hero-shape1_1 shape-mockup movingX" data-bottom="0" data-left="0">
                    <img src="assets/img/hero/hero_shape_1_1.png" alt="img">
                </div>  
                <div class="hero-shape1_2 shape-mockup movingX" data-top="-25%" data-right="35%">
                    <img src="assets/img/hero/hero_shape_1_2.png" alt="img">
                </div>  
                <div class="container">
                    <div class="row flex-row-reverse">
                        
                        <div class="col-lg-6 col-md-12">
                            <div class="hero-style1">
                                <span class="hero-subtitle" data-ani="slideindown" data-ani-delay="0.5s">December 29</span>
                                <span class="hero-subtitle2" data-ani="slideindown" data-ani-delay="0.4s">Are getting married! Save the date:</span>
                                <h1 class="hero-title" data-ani="slideindown" data-ani-delay="0.1s">MARY & PETE</h1>
                                <h1 class="hero-title" data-ani="slideinup" data-ani-delay="0.1s">LAVISH WEDDING</h1>
                                <div class="btn-group" data-ani="slideinup" data-ani-delay="0.4s">
                                    <a href="reservation.html" class="btn style2">MAKE RESERVATION </a>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6 align-self-end">
                            <div class="hero-thumb1" data-ani="slideinleft" data-ani-delay="0.1s">
                                <img src="assets/img/hero/hero_1_1.png" alt="img">
                            </div>
                        </div>

                    </div>                
                </div>
            </div>
            <div class="hero-slider" data-bg-src="assets/img/hero/hero_bg_1_1.png"> 
                <div class="hero-shape1_1 shape-mockup movingX" data-bottom="0" data-left="0">
                    <img src="assets/img/hero/hero_shape_1_1.png" alt="img">
                </div>  
                <div class="hero-shape1_2 shape-mockup movingX" data-top="-25%" data-right="35%">
                    <img src="assets/img/hero/hero_shape_1_2.png" alt="img">
                </div>   
                <div class="container">
                    <div class="row flex-row-reverse">
                        
                        <div class="col-lg-6 col-md-12">
                            <div class="hero-style1">
                                <span class="hero-subtitle" data-ani="slideindown" data-ani-delay="0.5s">December 29</span>
                                <span class="hero-subtitle2" data-ani="slideindown" data-ani-delay="0.4s">Are getting married! Save the date:</span>
                                <h1 class="hero-title" data-ani="slideindown" data-ani-delay="0.1s">MARY & PETE</h1>
                                <h1 class="hero-title" data-ani="slideinup" data-ani-delay="0.1s">LAVISH WEDDING</h1>
                                <div class="btn-group" data-ani="slideinup" data-ani-delay="0.4s">
                                    <a href="reservation.html" class="btn style2">MAKE RESERVATION </a>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6 align-self-end">
                            <div class="hero-thumb1" data-ani="slideinleft" data-ani-delay="0.1s">
                                <img src="assets/img/hero/hero_1_2.png" alt="img">
                            </div>
                        </div>
                    </div>                
                </div>
            </div>
        </div> 
    </div>
    <!--======== / Hero Section ========-->



    <!-- ============================================================================== -->
    <!-- ======================MY CREATED BODY========================================= -->
    <!-- ============================================================================== -->




            <!-- <h1>JAYA SUBA MANGALAM</h1> -->

            <?php //session_start(); ?>
            <?php //include 'includes/header.php'; ?>
            <?php //require_once 'db.php' ?>

            

            <!-- Home page main body -->

            <?php

            // Determine the current page number from the URL, default to 1
            $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
            $profilesPerPage = 4; // Number of profiles per page
            $offset = ($page - 1) * $profilesPerPage;

            ?>

            <style type="text/css">
            h2.button_style {
                padding-bottom: 15px;
                font-size: 20px;
            }

            .btn-danger {
                color: #fff;
                background-color: #ffb902;
                border-color: #ffb902;
            }

            .btn-danger:hover {
                color: #fff;
                background-color: #ffb902;
                border-color: #ffb902;
            }

            .btn-danger:focus {
                color: #fff;
                background-color: #ffb902;
                border-color: #ffb902;
            }

            .btn-danger:active {
                color: #fff;
                background-color: #ffb902;
                border-color: #ffb902;
            }
            .page-item.active .page-link {
                z-index: 3;
                color: #fff;
                background-color: var(--theme-color);
                border-color: var(--theme-color);
            }
            </style>

            <!-- My Test Dynamic Product Cards start -->
            <div class="container">
                <div class="row" style="padding-bottom: 150px; margin-top: 150px;">
                    <div class="col-lg-3 col-md-3">
                        <!-- product filter start-->
                        <div class="filter_box">

                            <div class="form-group filter_node">
                                <label>Country : </label><br>
                                <select id="country" class="form-control" name="country" onchange="populateModels();">
                                    <option value="_">Select a Country</option>
                                    <option value="Sri Lanka">Sri Lanka</option>
                                    <option value="Australia">Australia</option>
                                    <option value="Canada">Canada</option>
                                    <option value="Italy">Italy</option>
                                    <option value="Japan">Japan</option>
                                    <option value="Maldives">Maldives</option>
                                    <option value="New Zealand">New Zealand</option>
                                    <option value="United Kingdom">United Kingdom</option>
                                    <option value="Other">Other</option>
                                </select>
                            </div>

                            <div class="form-group filter_node">
                                <label>District:</label><br>
                                <select id="district" name="district" style="width:100% !important;padding: 8px 10px;">
                                    <option value="_">Select a district</option>
                                </select>
                            </div>


                            <div class="form-group filter_node">
                                <label>Gender : </label><br>
                                <select id="gender" class="form-control" name="gender">
                                    <option value="_">Select a Gender</option>
                                    <option value="Male">Male</option>
                                    <option value="Female">Female</option>
                                    <option value="Other">Other</option>
                                </select>
                            </div>


                            <!-- <div class="form-group filter_node">
                                <label>Age : </label><br>
                                <select id="province" class="form-control" name="province" onchange="populateModels();">
                                    <option value="_">Select a provinces</option>
                                    <option value="Sri Lanka">Sri Lanka</option>
                                    <option value="Australia">Australia</option>
                                    <option value="Canada">Canada</option>
                                    <option value="Italy">Italy</option>
                                    <option value="Japan">Japan</option>
                                    <option value="Maldives">Maldives</option>
                                    <option value="New Zealand">New Zealand</option>
                                    <option value="United Kingdom">United Kingdom</option>
                                    <option value="Other">Other</option>
                                </select>
                            </div> -->


                            <div class="form-group filter_node">
                                <label>Ethnicity : </label><br>
                                <select id="ethnicity" class="form-control" name="ethnicity">
                                    <option value="_">Select a Ethnicity</option>
                                    <option value="sinhalese">Sinhalese</option>
                                    <option value="tamil">Tamil</option>
                                    <option value="muslim">Muslim</option>
                                    <option value="burgher">Burgher</option>
                                    <option value="other">Other</option>
                                </select>
                            </div>


                            <div class="form-group filter_node">
                                <label>Religion : </label><br>
                                <select id="religion" class="form-control" name="religion">
                                    <option value="_">Select a Religion</option>
                                    <option value="buddhist">Buddhist</option>
                                    <option value="christian">Christian</option>
                                    <option value="islam">Islam</option>
                                    <option value="hindu">Hindu</option>
                                    <option value="agnostic">Agnostic</option>
                                    <option value="catholic">Catholic</option>
                                    <option value="none">None</option>
                                    <option value="other">Other</option>
                                </select>
                            </div>


                            <div class="form-group filter_node">
                                <label>Civil Status : </label><br>
                                <select id="civil_status" class="form-control" name="civil_status">
                                    <option value="_">Select a Civil Status</option>
                                    <option value="never married">Never Married</option>
                                    <option value="widowed">Widowed</option>
                                    <option value="divorced">Divorced</option>
                                    <option value="separated">Separated</option>
                                    <option value="other">Other</option>
                                </select>
                            </div>


                            <div class="form-group filter_node">
                                <label>Profession : </label><br>
                                <select id="profession" class="form-control" name="profession">
                                    <option value="_">Select a Profession</option>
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
                                </select>
                            </div>


                            <div class="form-group filter_node">
                                <label>Min Education Level : </label><br>
                                <select id="min_education_level" class="form-control" name="min_education_level">
                                    <option value="_">Select a Min Education Level</option>
                                    <option value="Up to GCE O/L">Up to GCE O/L</option>
                                    <option value="UP to GCE A/L">UP to GCE A/L</option>
                                    <option value="Diploma">Diploma</option>
                                    <option value="Undergraduate">Undergraduate</option>
                                    <option value="Bachelor's Degree Equivalent">Bachelor's Degree Equivalent</option>
                                    <option value="Post Graduate Diploma">Post Graduate Diploma</option>
                                    <option value="Master's Degree or Equivalent">Master's Degree or Equivalent</option>
                                    <option value="Phd or post Doctoral">Phd or post Doctoral</option>
                                </select>
                            </div>


                            <!-- <div class="form-group filter_node">
                                <label>Height : </label><br>
                                <select id="province" class="form-control" name="province" onchange="populateModels();">
                                    <option value="_">Select a provinces</option>
                                    <option value="Sri Lanka">Sri Lanka</option>
                                    <option value="Australia">Australia</option>
                                    <option value="Canada">Canada</option>
                                    <option value="Italy">Italy</option>
                                    <option value="Japan">Japan</option>
                                    <option value="Maldives">Maldives</option>
                                    <option value="New Zealand">New Zealand</option>
                                    <option value="United Kingdom">United Kingdom</option>
                                    <option value="Other">Other</option>
                                </select>
                            </div> -->


                            <div class="form-group filter_node">
                                <label>Food Preference : </label><br>
                                <select id="food_preference" class="form-control" name="food_preference">
                                    <option value="_">Select a Food Preference</option>
                                    <option value="Non vegetarian">Non vegetarian</option>
                                    <option value="Vegetarian">Vegetarian</option>
                                    <option value="vegan">Vegan</option>
                                </select>
                            </div>


                            <div class="form-group filter_node">
                                <label>Drinking : </label><br>
                                <select id="drinking" class="form-control" name="drinking">
                                    <option value="_">Select a Drinking</option>
                                    <option value="yes">Yes</option>
                                    <option value="no">No</option>
                                </select>
                            </div>


                            <div class="form-group filter_node">
                                <label>Smoking : </label><br>
                                <select id="smoking" class="form-control" name="smoking">
                                    <option value="_">Select a Smoking</option>
                                    <option value="yes">Yes</option>
                                    <option value="no">No</option>
                                </select>
                            </div>


                            <!-- <div class="form-group filter_node">
                                <label>Differently Abled : </label><br>
                                <select id="province" class="form-control" name="province" onchange="populateModels();">
                                    <option value="_">Select a provinces</option>
                                    <option value="Sri Lanka">Sri Lanka</option>
                                    <option value="Australia">Australia</option>
                                    <option value="Canada">Canada</option>
                                    <option value="Italy">Italy</option>
                                    <option value="Japan">Japan</option>
                                    <option value="Maldives">Maldives</option>
                                    <option value="New Zealand">New Zealand</option>
                                    <option value="United Kingdom">United Kingdom</option>
                                    <option value="Other">Other</option>
                                </select>
                            </div> -->


                            <!-- <div class="form-group filter_node">
                                <label>Account Created by : </label><br>
                                <select id="province" class="form-control" name="province" onchange="populateModels();">
                                    <option value="_">Select a provinces</option>
                                    <option value="Sri Lanka">Sri Lanka</option>
                                    <option value="Australia">Australia</option>
                                    <option value="Canada">Canada</option>
                                    <option value="Italy">Italy</option>
                                    <option value="Japan">Japan</option>
                                    <option value="Maldives">Maldives</option>
                                    <option value="New Zealand">New Zealand</option>
                                    <option value="United Kingdom">United Kingdom</option>
                                    <option value="Other">Other</option>
                                </select>
                            </div> -->


                            <!-- <div class="form-group filter_node">
                                <label>ID verified : </label><br>
                                <select id="province" class="form-control" name="province" onchange="populateModels();">
                                    <option value="_">Select a provinces</option>
                                    <option value="Sri Lanka">Sri Lanka</option>
                                    <option value="Australia">Australia</option>
                                    <option value="Canada">Canada</option>
                                    <option value="Italy">Italy</option>
                                    <option value="Japan">Japan</option>
                                    <option value="Maldives">Maldives</option>
                                    <option value="New Zealand">New Zealand</option>
                                    <option value="United Kingdom">United Kingdom</option>
                                    <option value="Other">Other</option>
                                </select>
                            </div> -->

                            <button class='common-filter-button-exe btn btn-primary'>Filter Product</button>
                            <a href="index.php" class='btn btn-primary'>Clear Filter</a>
                        </div>

                        <!-- product filter End-->
                    </div>
                    <div class="col-lg-9 col-md-9">
                        <div class="container" style="width:100% !important;">
                            <!-- product filter start-->
                            <div class="row">
                                <div class="col-lg-12 col-md-12 col-sm-12 text-center"
                                    style="border-bottom: 1px solid #ddd;margin-bottom: 20px;">
                                    <div class="row">

                                        <?php include 'ajax-filters.php'; ?>

                                    </div>
                                </div>
                            </div>
                            <!-- product filter End-->
                            <div class="row initial-main-product-wrapper">

                                <?php

                                // Fetch profiles from the database with limit and offset
                                $sql = "SELECT * FROM users WHERE status != 0 AND publish_profile = 'yes' LIMIT $profilesPerPage OFFSET $offset";
                                $result = $conn->query($sql);

                                if ($result->num_rows > 0) {
                                    while($row = $result->fetch_assoc()) {
                                        echo "<div class='col-lg-12 col-md-12 col-sm-12'>";
                                        echo "<div class='product-card' style=' padding: 40px 40px; margin-bottom: 50px;'>";
                                        echo "<a href='viewBlog.php?id=".$row["id"]."&update_request=false' >";
                                        echo "<div>";
                                        echo "<div class='row'>";
                                        echo "<div class='col-lg-4 col-md-4 col-sm-4'>";
                                        echo "<div style='text-align: center;'><img src='catelog/images/peoples/".$row["profile_image"]."' style='width:100px; height:100px; border-radius: 50%; margin-bottom: 35px;'/><br></div>";
                                        echo "</div>";
                                        echo "<div class='col-lg-4 col-md-4 col-sm-4'>";
                                        echo "<label style='color: black; font-size: 16px; font-weight: bold; padding-bottom: 20px;'>".$row["username"]."</label><br>";
                                        echo "</div>";
                                        echo "<div class='col-lg-4 col-md-4 col-sm-4'>";
                                        echo "<label style='color: black; font-size: 16px; font-weight: bold; padding-bottom: 20px;'>".$row["country"]."</label><br>";
                                        echo "<label style='color: black; font-size: 16px; font-weight: bold; padding-bottom: 20px;'>".$row["city"]."</label><br>";
                                        echo "</div>";
                                        echo "</div>";
                                        echo "<div class='row'>";
                                        echo "<div class='col-lg-4 col-md-4 col-sm-4'>";
                                        echo "<label style='color: black; font-size: 16px; font-weight: bold; padding-bottom: 20px;'>".$row["ethnicity"]."</label><br>";
                                        echo "</div>";
                                        echo "<div class='col-lg-4 col-md-4 col-sm-4'>";
                                        echo "<label style='color: black; font-size: 16px; font-weight: bold; padding-bottom: 20px;'>".$row["age"]."</label><br>";
                                        echo "</div>";
                                        echo "<div class='col-lg-4 col-md-4 col-sm-4'>";
                                        echo "<label style='color: black; font-size: 16px; font-weight: bold; padding-bottom: 20px;'>".$row["profession"]."</label><br>";
                                        echo "</div>";
                                        echo "</div>";
                                        echo "<div class='row'>";
                                        echo "<div class='col-lg-4 col-md-4 col-sm-4'>";
                                        echo "<label style='color: black; font-size: 16px; font-weight: bold; padding-bottom: 20px;'>".$row["religion"]."</label><br>";
                                        echo "</div>";
                                        echo "<div class='col-lg-4 col-md-4 col-sm-4'>";
                                        echo "<label style='color: black; font-size: 16px; font-weight: bold; padding-bottom: 20px;'>".$row["height"]."</label><br>";
                                        echo "</div>";
                                        echo "<div class='col-lg-4 col-md-4 col-sm-4'>";
                                        echo "<label style='color: black; font-size: 16px; font-weight: bold; padding-bottom: 20px;'>".$row["caste"]."</label><br>";
                                        echo "</div>";
                                        echo "</div>";
                                        echo "</div>";
                                        echo "</a>";
                                        echo "<div style='margin: 25px 0px 0px 0px;'><a href='viewBlog.php?id=".$row["id"]."&update_request=false' style=' padding: 10px 20px; margin: 10px 0px;' class='btn btn-primary'>View Profile</a></div>";
                                        echo "</div>";
                                        echo "</div>";
                                    }
                                } else {
                                    echo "<p>No profiles found.</p>";
                                }

                                // Pagination logic
                                $sql = "SELECT COUNT(*) AS total FROM users WHERE status != 0 AND publish_profile = 'yes'";
                                $result = $conn->query($sql);
                                $totalProfiles = $result->fetch_assoc()['total'];
                                $totalPages = ceil($totalProfiles / $profilesPerPage);

                                // Define range of pages to display
                                $startPage = max(1, $page - 1);
                                $endPage = min($totalPages, $page + 1);

                                echo '<nav aria-label="Page navigation">';
                                echo '<ul class="pagination justify-content-center">';

                                // Previous button
                                if ($page > 1) {
                                    echo '<li class="page-item"><a class="page-link" href="?page=' . ($page - 1) . '" aria-label="Previous">';
                                    echo '<span aria-hidden="true">&laquo;</span>';
                                    echo '</a></li>';
                                } else {
                                    echo '<li class="page-item disabled"><a class="page-link" href="#" aria-label="Previous">';
                                    echo '<span aria-hidden="true">&laquo;</span>';
                                    echo '</a></li>';
                                }

                                // Page numbers
                                for ($i = $startPage; $i <= $endPage; $i++) {
                                    $active = ($i == $page) ? 'active' : '';
                                    echo '<li class="page-item ' . $active . '"><a class="page-link" href="?page=' . $i . '">' . $i . '</a></li>';
                                }

                                // Next button
                                if ($page < $totalPages) {
                                    echo '<li class="page-item"><a class="page-link" href="?page=' . ($page + 1) . '" aria-label="Next">';
                                    echo '<span aria-hidden="true">&raquo;</span>';
                                    echo '</a></li>';
                                } else {
                                    echo '<li class="page-item disabled"><a class="page-link" href="#" aria-label="Next">';
                                    echo '<span aria-hidden="true">&raquo;</span>';
                                    echo '</a></li>';
                                }

                                echo '</ul>';
                                echo '</nav>';

                                ?>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- My Test Dynamic Product Cards end -->

            <link rel="stylesheet" href="https://code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css">
            <style>
            #slider {
                width: 100%;
                margin: 20px auto;
            }

            #values {
                display: flex;
                justify-content: space-between;
                margin: 0 auto;
                width: 100%;
            }

            #left-value,
            #right-value {
                width: 50px;
                text-align: center;
            }
            </style>

            <script src="https://code.jquery.com/ui/1.12.1/jquery-ui.min.js"></script>

            <!-- add the package page  -->

        <div class="container" style="margin-bottom: 150px;">
        <div class="row">
        <div class="col-lg-3 col-md-6">
            <form action='registration.php' class="packages" method='POST'>
                <input type="hidden" name='package_name' value='Free'>
                <h2>Free</h2>
                <p>Lorem, ipsum dolor sit amet consectetur adipisicing elit. Et fugiat voluptatum accusamus debitis porro facere velit laborum magnam reprehenderit repellendus quia laudantium expedita doloribus, nostrum totam quas exercitationem cum placeat.</p>
                <button name='package_btn' class='btn btn-primary'>Register</button>
            </form>
        </div>

        <div class="col-lg-3 col-md-6">
            <form action='registration.php' class="packages" method='POST'>
                <input type="hidden" name='package_name' value='Silver'>
                <h2>Silver</h2>
                <p>Lorem, ipsum dolor sit amet consectetur adipisicing elit. Et fugiat voluptatum accusamus debitis porro facere velit laborum magnam reprehenderit repellendus quia laudantium expedita doloribus, nostrum totam quas exercitationem cum placeat.</p>
                <button name='package_btn' class='btn btn-primary'>Register</button>
            </form>
        </div>

        <div class="col-lg-3 col-md-6">
            <form action='registration.php' class="packages" method='POST'>
                <input type="hidden" name='package_name' value='Gold'>
                <h2>Gold</h2>
                <p>Lorem, ipsum dolor sit amet consectetur adipisicing elit. Et fugiat voluptatum accusamus debitis porro facere velit laborum magnam reprehenderit repellendus quia laudantium expedita doloribus, nostrum totam quas exercitationem cum placeat.</p>
                <button name='package_btn' class='btn btn-primary'>Register</button>
            </form>
        </div>

        <div class="col-lg-3 col-md-6">
            <form action='registration.php' class="packages" method='POST'>
                <input type="hidden" name='package_name' value='Platinum'>
                <h2>Platinum</h2>
                <p>Lorem, ipsum dolor sit amet consectetur adipisicing elit. Et fugiat voluptatum accusamus debitis porro facere velit laborum magnam reprehenderit repellendus quia laudantium expedita doloribus, nostrum totam quas exercitationem cum placeat.</p>
                <button name='package_btn' class='btn btn-primary'>Register</button>
            </form>
        </div>
        </div>
        </div>

            <!-- add the package page  -->

            <?php include 'includes/footer.php'; ?>

            <script>
            $(document).ready(function() {
                // Custom JavaScript code
            });
            </script>

            <!-- province filter -->

            <script type='text/javascript' language='javascript'>
            //window.alert('root');
            function populateModels() {
                // window.alert('populateModels');
                var mainLocation = document.getElementById("country").value;
                var newDistrictDropdown = document.getElementById("district");

                newDistrictDropdown.innerHTML = "";

                if (mainLocation === "Sri Lanka") {
                    // window.alert('populateModels 1');
                    var thisDistricts = ["Select District", "Kandy", "Matale", "Nuwara Eliya", "Ampara", "Batticaloa",
                        "Trincomalee", "Anuradhapura", "Polonnaruwa", "Jaffna", "Kilinochchi", "Mannar", "Mullaitivu",
                        "Vavuniya", "Kurunegala", "Puttalam", "Kegalle", "Ratnapura", "Galle", "Matara", "Hambantota",
                        "Badulla", "Monaragala", "Colombo", "Gampaha", "Kalutara"
                    ];
                    populateOptions(thisDistricts);
                } else if (mainLocation === "Australia") {
                    //window.alert('populateModels 2');
                    var thisDistricts = ["Select District", "Australian Capital Territory", "New South Wales", "Northern Territory",
                        "Queensland", "South Australia", "Tasmania", "Victoria", "West Australia"
                    ];
                    populateOptions(thisDistricts);
                } else if (mainLocation === "Canada") {
                    //window.alert('populateModels 3');
                    var thisDistricts = ["Select District", "Albeta", "British Columbia", "Manitoba", "New Brunswick",
                        "New Foundland and Labrador", "Northwest Territory", "Nova Scotia", "Nunavut", "Ontario",
                        "Prince Edward Island", "Quebec", "Saskatchewan", "Yukon Territory"
                    ];
                    populateOptions(thisDistricts);
                } else if (mainLocation === "Italy") {
                    var thisDistricts = ["Select District", "Rome", "Milan", "Naples", "Turin", "Palermo", "Genoa",
                        "Bologna", "Florence", "Bari", "Catania", "Venice", "Verona", "Messina",
                        "Padua", "Trieste", "Taranto", "Brescia", "Prato", "Parma", "Modena",
                        "Reggio Calabria", "Reggio Emilia", "Perugia", "Livorno"
                    ];
                    populateOptions(thisDistricts);
                } else if (mainLocation === "Japan") {
                    var thisDistricts = ["Select District", "Tokyo", "Osaka", "Kyoto", "Hokkaido", "Kanagawa", "Aichi",
                        "Fukuoka", "Hyogo", "Saitama", "Chiba", "Hiroshima", "Miyagi", "Shizuoka",
                        "Nagano", "Niigata", "Gifu", "Okayama", "Kumamoto", "Ehime", "Okinawa",
                        "Fukushima", "Kagoshima", "Yamaguchi", "Nagasaki", "Toyama"
                    ];
                    populateOptions(thisDistricts);
                } else if (mainLocation === "Maldives") {
                    var thisDistricts = ["Select District", "Malé", "Addu City", "Fuvahmulah", "Haa Alif Atoll",
                        "Haa Dhaalu Atoll", "Shaviyani Atoll", "Noonu Atoll", "Raa Atoll",
                        "Baa Atoll", "Lhaviyani Atoll", "Kaafu Atoll", "Alif Alif Atoll",
                        "Alif Dhaalu Atoll", "Vaavu Atoll", "Meemu Atoll", "Faafu Atoll",
                        "Dhaalu Atoll", "Thaa Atoll", "Laamu Atoll", "Gaafu Alif Atoll",
                        "Gaafu Dhaalu Atoll", "Gnaviyani Atoll", "Seenu Atoll"
                    ];
                    populateOptions(thisDistricts);
                } else if (mainLocation === "New Zealand") {
                    var thisDistricts = ["Select District", "Auckland", "Wellington", "Christchurch", "Hamilton",
                        "Tauranga", "Napier", "Dunedin", "Palmerston North", "Nelson",
                        "Rotorua", "New Plymouth", "Whangarei", "Invercargill", "Whanganui",
                        "Gisborne", "Hastings", "Timaru", "Blenheim", "Queenstown",
                        "Taupo", "Masterton", "Kerikeri", "Kaikoura", "Greymouth"
                    ];
                    populateOptions(thisDistricts);
                } else if (mainLocation === "United Kingdom") {
                    var thisDistricts = ["Select District", "London", "Birmingham", "Manchester", "Leeds",
                        "Glasgow", "Liverpool", "Edinburgh", "Sheffield", "Bristol",
                        "Cardiff", "Coventry", "Leicester", "Bradford", "Belfast",
                        "Nottingham", "Newcastle", "Brighton", "Hull", "Plymouth",
                        "Stoke-on-Trent", "Derby", "Southampton", "Portsmouth", "Sunderland"
                    ];
                    populateOptions(thisDistricts);
                } else if (mainLocation === "Other") {
                    var thisDistricts = ["No regions to select"];
                    populateOptions(thisDistricts);
                } else {
                    var thisDistricts = ["_"];
                    populateOptions(thisDistricts);
                }


            }


            function populateOptions(districts) {
                //window.alert('populateOptions');
                var districtDropdown = document.getElementById("district");
                //window.alert(districtDropdown);
                for (var i = 0; i < districts.length; i++) {
                    //window.alert('populateOptions auto child for loop');
                    var option = document.createElement("option");
                    option.text = districts[i];
                    if (districts[i] == 'Select District'){
                        option.value = '_';
                    }
                    else{
                        option.value = districts[i];
                    }
                    
                    districtDropdown.add(option);
                }
            }

            populateModels();
            </script>

            <!-- province filter -->

    <!-- ============================================================================== -->
    <!-- ======================MY CREATED BODY========================================= -->
    <!-- ============================================================================== -->

   