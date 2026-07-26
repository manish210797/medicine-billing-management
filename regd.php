        <?php
        include('navbar.php');
        ?>
        <div class="container mt-5">
            <h2 class="text-center mb-4 pt-4">Register Medical</h2>
            <div class="card shadow-lg">
                <div class="card-body">
                    <form method="POST" action="register.php" class="row g-3 m-5">
                        <div class="col-md-6">
                            <label for="org_name" class="form-label">Organization Name</label>
                            <input type="text" class="form-control" id="org_name" name="org_name" required>
                        </div>
                        <div class="col-md-6">
                            <label for="mobile" class="form-label">Mobile</label>
                            <input type="mobile" class="form-control" id="mobile" name="mobile" minlength="10" maxlength="10" required>
                        </div>
                        <div class="col-12">
                            <label for="address" class="form-label">Address</label>
                            <textarea class="form-control" id="address" name="address" rows="2" required></textarea>
                        </div>
                        <div class="col-md-6">
                            <label for="gst" class="form-label">GST Number</label>
                            <input type="text" class="form-control" id="gst" name="gst" required>
                        </div>
                        <div class="col-md-6">
                            <label for="dl_no" class="form-label">Drug License Number</label>
                            <input type="text" class="form-control" id="dl_no" name="dl_no" required>
                        </div>
                        <div class="col-12">
                            <button type="submit" class="btn btn-primary">Register</button>
                            <button type="button" class="btn btn-danger" id="onclick" onclick="window.location.href='index.php'">Cancel</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <?php include_once('footer.php'); ?>