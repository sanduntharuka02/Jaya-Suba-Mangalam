<?php
require_once "db.php";
//session_start();


$global_package_name = ''; // THIS COLUMN IS ON THE BOTH TABLES IN THE DB.(users, packages)
$global_package_package_end_date = '';
$global_request_limit = 0;
$global_accept_limit = 0;
$global_contact_limit = 0;

$current_date = date('Y-m-d');


if (isset($_SESSION['globalUserId'])){



	// GET THE CORRECT PACKAGE NAME OF THE LOGGED USER. (From the user table) - START -------------------------------

	$globalUserId = $_SESSION['globalUserId'];

	$sql = "SELECT * FROM users WHERE id='$globalUserId' LIMIT 1";
	$result = $conn->query($sql);

	if ($result->num_rows > 0) {
       

	  while($row = $result->fetch_assoc()) {
	  	  if ($row["status"] != 0){
		    $global_package_name .= $row["package_name"];
			$global_package_package_end_date .= $row["package_end_date"];
			$global_request_limit = $row["max_request_limit"];
		    $global_accept_limit = $row["max_accept_limit"];
            $global_contact_limit = $row["max_contact_limit"];
		  }
	  }

	}


	// -------------------------------


}

echo "<div style='position:absolute;z-index:5000;top100px;left:100px;font-size:20px;color:#ffffff;background-color:#000000;display:block;'>";

	echo "Package Name : ".$global_package_name."<br>";
	echo "Request Limit : ".$global_request_limit."<br>";
	echo "Accept Limit : ".$global_accept_limit."<br>";
	echo "Contact Limit : ".$global_contact_limit."<br>";
	echo "Package End Date : ".$global_package_package_end_date."<br>";

	echo "Current Date : ".$current_date."<br>";

	if($current_date <= $global_package_package_end_date){
		
	}

echo "</div>";

?>

