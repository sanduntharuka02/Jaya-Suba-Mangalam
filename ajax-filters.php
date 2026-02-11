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

    function get_all_filter_details(filter_param_1, filter_param_4, filter_param_5, filter_param_6,
        filter_param_7, filter_param_8, filter_param_9, filter_param_10, filter_param_11, filter_param_12,
        filter_param_13) {
        $.ajax({
            type: "GET",
            url: "TEST_models/load-filter-products.php?filter_parameter_country_=" + filter_param_1 +
                "&filter_parameter_district_=" + filter_param_4 + "&filter_parameter_gender_=" +
                filter_param_5 + "&filter_parameter_ethnicity_=" + filter_param_6 +
                "&filter_parameter_religion_=" + filter_param_7 + "&filter_parameter_civil_status_=" +
                filter_param_8 + "&filter_parameter_profession_=" + filter_param_9 +
                "&filter_parameter_min_education_level__=" + filter_param_10 +
                "&filter_parameter_food_preference_=" + filter_param_11 +
                "&filter_parameter_drinking_=" + filter_param_12 + "&filter_parameter_smoking_=" +
                filter_param_13,
            datatype: "html",
            success: function(response) {
                console.log(response);
                $(".load-ajax-filter-product-data").html(response);
            }
        });
    }

    $(".common-filter-button-exe").click(function() {
        $(".initial-banner").hide();

        var filter_parameter_country_ = $("#country").val();
        var filter_parameter_district_ = $("#district").val();
        var filter_parameter_gender_ = $("#gender").val();
        var filter_parameter_ethnicity_ = $("#ethnicity").val();
        var filter_parameter_religion_ = $("#religion").val();
        var filter_parameter_civil_status_ = $("#civil_status").val();
        var filter_parameter_profession_ = $("#profession").val();
        var filter_parameter_min_education_level_ = $("#min_education_level").val();
        var filter_parameter_food_preference_ = $("#food_preference").val();
        var filter_parameter_drinking_ = $("#drinking").val();
        var filter_parameter_smoking_ = $("#smoking").val();

        console.log(filter_parameter_country_);
        console.log(filter_parameter_district_);
        console.log(filter_parameter_gender_);
        console.log(filter_parameter_ethnicity_);
        console.log(filter_parameter_religion_)
        console.log(filter_parameter_civil_status_)
        console.log(filter_parameter_profession_)
        console.log(filter_parameter_min_education_level_)
        console.log(filter_parameter_food_preference_)
        console.log(filter_parameter_drinking_)
        console.log(filter_parameter_smoking_)

        get_all_filter_details(filter_parameter_country_, filter_parameter_district_,
            filter_parameter_gender_, filter_parameter_ethnicity_, filter_parameter_religion_,
            filter_parameter_civil_status_, filter_parameter_profession_,
            filter_parameter_min_education_level_, filter_parameter_food_preference_,
            filter_parameter_drinking_, filter_parameter_smoking_);
    });

});
</script>