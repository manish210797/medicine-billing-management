<?php
include 'navbar.php';
include('connect.php');
// Total medicines
$total = $conn->query("SELECT COUNT(*) AS total FROM consumer")->fetch_assoc()['total'];

// All medicines
$consumer = $conn->query("SELECT * FROM consumer order by id desc");
?>
<div class="text-center container mt-5 pt-3">
    <h2 class="text-center mb-4">📊 Medicine Billing Dashboard</h2>
    <!-- Summary Cards -->
    <div class="text-center row mb-4">
        <div class="col-md">
            <div class="card text-white bg-primary mb-3">
                <div class="card-body">
                    <h5 class="card-title">Number Of Regd. Medical Store</h5>
                    <p class="card-text fs-4"><?= $total ?></p>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="container">
    <!-- Medicine Table -->
    <div class="table-responsive">
        <table class="text-center table table-bordered table-hover">
            <thead class="table-dark">
                <tr>
                    <th>S.N.</th>
                    <th>Name</th>
                    <th>Address</th>
                    <th>Mobile</th>
                    <th>GST</th>
                    <th>DL No.</th>
                    <th>Date</th>
                    <th>Go to</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $a = 1;
                while ($row = $consumer->fetch_assoc()):
                    $reg = $row['id'];
                ?>
                    <tr>
                        <td><?= $a ?></td>
                        <td><?= $row['org_name'] ?></td>
                        <td><?= $row['address'] ?></td>
                        <td><?= $row['mobile'] ?></td>
                        <td><?= $row['gst_no'] ?></td>
                        <td><?= $row['dl_no'] ?></td>
                        <!-- <td><?= $row['date'] ?></td> -->
                        <td class="text-nowrap"><?= date("d F Y", strtotime($row['date'])); ?></td>
                        <td><input class="btn btn-success" type="button" value="Billing" id="" id="onclick" onclick="window.location.href='billing.php?name=<?php echo $reg ?>'"></td>
                    </tr>
                <?php
                    $a++;
                endwhile;  ?>
            </tbody>
        </table>
    </div>
</div>
<?php include_once('footer.php');    ?>