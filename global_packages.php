<table id='global_package_info_db' border="0" width="1000px" cellpadding="0" cellspacing="0" class="auto-search table table-light table-striped text-left">
<?php
require_once "db.php";
$sql = "SELECT * FROM packages";
$result = $conn->query($sql);
if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        if ($row["status"] != 0){
        echo "<tr style='border-top: 1px solid #202020 !important;border-color: unset !important;'>
        <td class='global_package_name'>".$row["package_name"]."</td>
        <td class='global_price'>".$row["price"]."</td>
        <td class='global_request_limit'>".$row["request_limit"]."</td>
        <td class='global_accept_limit'>".$row["accept_limit"]."</td>
        <td class='global_contact_limit'>".$row["contact_limit"]."</td></tr>";
        }
    }
}
?>
</table>