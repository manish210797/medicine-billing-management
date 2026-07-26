<?php
session_start();
include("connect.php");
include("navbar.php");
// Query to fetch data
$reg = urldecode($_GET['name']);
//echo $reg;
if ($reg == '') {
    header('location: index.php');
    // header("Location: print_preview.php");
}

$query = "SELECT * FROM consumer where id = '$reg'";
$result = mysqli_query($conn, $query);
if (mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
?>
        <div class="text-center mt-2 pt-5 ">
            <h6>🧾 GST Invoice</h6>
        </div>
        <div class="container transparent-bg">
            <div class="row border border-dark pt-2">
                <div class="col">
                    <p>
                        <b>R. K. MEDICALS</b></br>
                        Baragaon - Mau (U.P.)-275101</br>
                        <b>Whole sale medicine dealer</b></br>
                        Mob. : 9532341882</br>
                        G.S.T.No. : 09CGZPR5107A1Z3</br>
                        Pan No. : CGZPR5107A
                        DL.No. : UP54-20B000943,UP54-21B000943
                    </p>
                </div>
                <div class="col">
                    <p><?php
                        echo "<b>" . $row['org_name'] . "</b></br>";
                        echo $row['address'] . "</br>";
                        echo "Mobile : " . $row['mobile'] . "</br>";
                        echo "GST : " . $row['gst_no'] . "</br>";
                        echo "D.L.No. : " . $row['dl_no'];
                        ?></p>
                </div>
            </div>
            <div class="row">
                <!-- <div class="col-4 border border-dark pt-1"></div>
                    <div class="col-2 border border-dark pt-1"><b>GST INVOICE</b></div> -->
                <div class="col border border-dark pt-1">Invoice No. : Please Wait... Date : <?php echo date("d-m-Y h:i A"); ?></div>
            </div>
    <?php
    }
}
    ?>
    <div class="row mt-3">
        <form method="POST" action="print_bill.php" class="no-print">
            <button type="submit" class="btn btn-success">🖨️ Print & View Bill</button>
            <button type="button" class="btn btn-danger" id="onclick" onclick="window.location.href='index.php'">Cancel</button>
            <input type="text" class="" name="reg" value="<?php echo $reg; ?>" hidden>
            <div id="medicineRows">

                <table>
                    <tbody>
                        <tr>
                            <td>
                                <input type="text" name="hsn_name[]" id="name" class="form-control" onkeyup="medicinedata(this.value)" placeholder="HSN" required>
                            </td>
                            <td>
                                <input type="text" name="pack[]" id="name" class="form-control" onkeyup="medicinedata(this.value)" placeholder="PACK" required>
                            </td>
                            <td>
                                <input type="text" name="medicine_name[]" id="name" class="form-control" onkeyup="medicinedata(this.value)" placeholder="Medicine Name" required>
                            </td>
                            <td>
                                <input type="text" name="batch[]" id="name" class="form-control" onkeyup="medicinedata(this.value)" placeholder="Batch No." required>
                            </td>
                            <td>
                                <input type="text" name="exp[]" id="name" class="form-control" onkeyup="medicinedata(this.value)" placeholder="Expiry" required>
                            </td>
                            <td>
                                <input type="number" name="quantity[]" class="form-control" placeholder="Quantity" required>
                            </td>
                            <td>
                                <input type="number" name="free[]" class="form-control" placeholder="Free" required>
                            </td>
                            <td>
                                <input type="number" name="mrp[]" class="form-control" placeholder="MRP (₹)" step="any" required>
                            </td>
                            <td>
                                <input type="number" name="price[]" class="form-control" placeholder="Rate (₹)" step="any" required>
                            </td>
                            <td>
                                <input type="number" name="gst[]" class="form-control" placeholder="GST" required>
                            </td>
                            <td>
                                <input type="number" name="totals[]" class="form-control" placeholder="Totals (₹)" step="any" readonly required>
                            </td>
                            <td>
                                <input type="number" name="total[]" class="form-control" placeholder="Total (₹)" step="any" readonly required>
                            </td>
                            <td>
                                <button disabled="remove-btn">❌</button>
                            </td>
                        </tr>

                        <script>
                            // Add new row when Enter is pressed in any input field
                            document.addEventListener('keydown', function(event) {
                                if (event.key === 'Enter') {
                                    event.preventDefault(); // Prevent form submission
                                    addMedicineRow();
                                }
                            });

                            function addMedicineRow() {
                                const container = document.getElementById('medicineRows');
                                const newRow = document.createElement('tbody');
                                newRow.className = 'tbody';
                                newRow.innerHTML = `
         <table class="table">
                <tbody>
                            <tr>
                                <td>
                                    <input type="text" name="hsn_name[]" id="name" class="form-control" onkeyup="medicinedata(this.value)" placeholder="HSN" required>
                                </td>
                                 <td>
                                    <input type="text" name="pack[]" id="name" class="form-control" onkeyup="medicinedata(this.value)" placeholder="PACK" required>
                                </td>
                                <td>
                                    <input type="text" name="medicine_name[]" id="name" class="form-control" onkeyup="medicinedata(this.value)" placeholder="Medicine Name" required>
                                </td>
                                <td>
                                    <input type="text" name="batch[]" id="name" class="form-control" onkeyup="medicinedata(this.value)" placeholder="Batch No." required>
                                </td>
                                <td>
                                    <input type="text" name="exp[]" id="name" class="form-control" onkeyup="medicinedata(this.value)" placeholder="Expiry" required>
                                </td>
                                <td>
                                    <input type="number" name="quantity[]" class="form-control" placeholder="Quantity" required>
                                </td>
                                <td>
                                    <input type="number" name="free[]" class="form-control" placeholder="Free" required>
                                </td>
                                <td>
                                    <input type="number" name="mrp[]" class="form-control" placeholder="MRP (₹)" step="any" required>
                                </td>
                                <td>
                                    <input type="number" name="price[]" class="form-control" placeholder="Rate (₹)" step="any" required>
                                </td>
                                <td>
                                    <input type="number" name="gst[]" class="form-control" placeholder="GST" required>
                                </td>
                                <td>
                                    <input type="number" name="totals[]"  class="form-control" placeholder="Totals (₹)" step="any" readonly required>
                                </td>
                                <td>                                
                                    <input type="number" name="total[]"  class="form-control" placeholder="Total (₹)" step="any" readonly required>
                                </td>
                                <td>
                                    <button class="remove-btn">❌</button>
                                </td>
                            </tr>

                        </tbody>
                        </table>
                        
        `;
                                container.appendChild(newRow);
                                const buttons = container.nextElementSibling;
                                container.insertBefore(newRow, buttons);

                                // Add remove functionality
                                newRow.querySelector('.remove-btn').addEventListener('click', function() {
                                    newRow.remove();
                                });
                            }
                        </script>
                        <script>
                            function calculateTotal(row) {
                                const quantity = parseFloat(row.querySelector('input[name="quantity[]"]').value) || 0;
                                const price = parseFloat(row.querySelector('input[name="price[]"]').value) || 0;
                                const gst = parseFloat(row.querySelector('input[name="gst[]"]').value) || 0;

                                const baseAmount = quantity * price;
                                const gstAmount = (baseAmount * gst) / 100;
                                const total = baseAmount; // + gstAmount;
                                const totals = baseAmount + gstAmount;

                                row.querySelector('input[name="total[]"]').value = total.toFixed(2);
                                row.querySelector('input[name="totals[]"]').value = totals.toFixed(2);
                            }

                            // Attach event listeners to all relevant inputs
                            document.addEventListener('input', function(event) {
                                if (event.target.name === 'quantity[]' || event.target.name === 'price[]' || event.target.name === 'gst[]') {
                                    const row = event.target.closest('tr');
                                    calculateTotal(row);
                                }
                            });
                        </script>
                    </tbody>
                </table>

            </div>
        </form>
    </div>
        </div>
        </body>

        </html>