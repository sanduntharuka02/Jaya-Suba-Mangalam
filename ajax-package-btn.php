<style type="text/css">
.ajax-category-menu {
    padding: 10px;
    background-color: #f4f4f4;
    margin-bottom: 40px;
}

td.ajax-category-loader-btn-holder {
    background-color: #f4f4f4;
    cursor: pointer !important;
}

td.ajax-category-loader-btn-holder:hover {
    background-color: #dddddd;
    cursor: pointer !important;
}

label.ajax-category-loader-btn {
    width: 100%;
    display: block;
    padding: 10px 20px;
    cursor: pointer !important;
}
</style>




<div class="load-ajax-filter-product-data mob-center" style="text-align:left;">

</div>


<script src="https://code.jquery.com/jquery-3.7.1.js" integrity="sha256-eKhayi8LEQwp4NKxN+CfCh+3qOVUtJn3QNZ0TciWLP4="
    crossorigin="anonymous"></script>
<script>
$(document).ready(function() {

    function get_all_filter_details(btn_value1_) {
        $.ajax({
            type: "GET",
            url: "TEST_models/process_plan_exe.php?btn_value_=" + btn_value1_,
            datatype: "html",
            success: function(response) {
                console.log(response);
                $(".load-ajax-filter-product-data").html(response);
            }
        });
    }

    $("#free").click(function() {
        window.alert('..........................');
        $(".initial-banner").hide();

        var btn_value_ = $("#free_").val();
        window.alert(btn_value_);
        console.log(btn_value_);

        get_all_filter_details(btn_value_);
    });

});
</script>