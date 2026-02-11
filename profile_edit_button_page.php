<?php include 'includes/header.php'; ?>
<style>
    .edit-btn{
        display: inline-block;
        margin: auto;
        background-color: #0cb8b6;
        color: #ffffff;
        border: 0;
        padding: 8px 8px;
        width: 220px;
        border-radius: 5%;
        text-decoration: none;
        text-align: center;
    }
    .btn-group {
    margin: 0px auto !important;
    width: 100%;
    height: 100vh;
    max-width: 485px;
   
    }
</style>
<?php
if (isset($_GET['edit'])){

    $auto_incriment_id = $_GET['edit'];

    echo "<div style='text-align: center;'>";
    echo "<div class='btn-group'>";
    echo "<a href='user-edit.php?edit=".$auto_incriment_id."' class='edit-btn'>Edit Persanol Details</a>";
    echo "<a href='user-edit-family.php?edit=".$auto_incriment_id."' class='edit-btn'>Edit Family Details</a>";
    echo "</div>";
    echo "</div>";

}
?>

<?php include 'includes/footer.php'; ?>


