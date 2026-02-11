<?php include 'includes/header.php'; ?>

<div class="container" style="margin-bottom: 150px; margin-top: 150px;">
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

<?php include 'includes/footer.php'; ?>