<?php
include('navbar.php');
include('connect.php');
$cu_date = date('Y-m-d');
$query = "SELECT consumer.org_name, consumer.address, consumer.mobile, consumer.gst_no, consumer.dl_no , bill.bill_no , bill.gen_date  FROM consumer INNER JOIN bill ON bill.cons_reg=consumer.id where DATE(bill.gen_date)=$cu_date  GROUP BY bill.bill_no order by bill.bill_no desc";
$result = mysqli_query($conn, $query);
?>
<div class="container">
    <div class="table-responsive mt-5">
        <h2 class="text-center mt-3"><u>Recent Billing Details</u></h2>
        <table class="table table-success table-striped">
            <thead>
                <tr>
                    <th>S.N.</th>
                    <th class="text-nowrap">Bill No</th>
                    <th class="text-nowrap">Custmer name</th>
                    <th class="text-nowrap">Mobile</th>
                    <th class="text-nowrap">Address</th>
                    <th class="text-nowrap">DL no</th>
                    <th class="text-nowrap">GST no</th>
                    <th class="text-nowrap">Date</th>
                </tr>
            </thead>
            <tbody>
                <?php
                if (mysqli_num_rows($result) > 0) {
                    $n = 1;
                    while ($row = mysqli_fetch_assoc($result)) {
                ?>
                        <tr>
                            <td class="text-center text-nowrap"><?php echo $n; ?></td>
                            <td><a href="oldbill.php?billno=<?php echo $row['bill_no']; ?>" class="text-decoration-none "><?php echo $row['bill_no']; ?></a></td>
                            <td> <?php echo $row['org_name']; ?></td>
                            <td><?php echo $row['mobile']; ?></td>
                            <td> <?php echo $row['address']; ?></td>
                            <td><?php echo $row['dl_no']; ?></td>
                            <td><?php echo $row['gst_no']; ?></td>
                            <td class="text-nowrap"><?php echo $row['gen_date']; ?></td>


                        </tr>
                <?php
                        $n++;
                    }
                }
                ?>

            </tbody>
        </table>
    </div>
</div>
<?php
include('footer.php');
?>