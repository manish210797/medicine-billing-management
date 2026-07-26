<?php
include('connect.php');
include('navbar.php');
?>
<div class="no-print text-center container mt-5 pt-5">
    <form method="GET">
        <div class="input-group mb-3">
            <input type="text" class="form-control" name="bill_number" placeholder="Enter Bill Number" aria-label="Recipient’s username" value="<?php echo $_GET['billno'] ?? ''; ?>" aria-describedby="button-addon2" required>
            <button class="btn btn-success" type="submit" id="button-addon2">Submit</button>
        </div>
    </form>
</div>
<?php
// Connect to your database
// If bill number is submitted
$bill_data = [];
if (isset($_GET['bill_number'])) {
    $bill_number = $_GET['bill_number'];

    // Fetch all matching bills
    $sql = "SELECT consumer.org_name, consumer.address, consumer.mobile, consumer.gst_no, consumer.dl_no, bill.bill_no, bill.hsn, bill.pack, bill.medi_name, bill.batch, bill.expiry, bill.quantity, bill.free, bill.mrp, bill.price,bill.gst, bill.gsttotal, bill.total, bill.gen_date  FROM consumer INNER JOIN bill ON bill.cons_reg=consumer.id where bill.bill_no=$bill_number";

    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        while ($bill_rows = mysqli_fetch_assoc($result)) {
            array_push($bill_data, $bill_rows);
        }
?>
        <div class="container">
            <div class="card mb-0 shadow-lg">
                <div class="card-body ">
                    <div class="text-center">
                        <h6>🧾 GST Invoice</h6>
                    </div>
                    <div class="container" style="font-size: x-small;">
                        <div class="row border border-dark pt-2">
                            <div class="col">
                                <p style="font-size:12px">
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
                                <p style="font-size:12px;">
                                    <?php
                                    echo "<b>" . $bill_data['0']['org_name'] ?? '' . "</b></br>";
                                    echo $bill_data['0']['address'] . "</br>";
                                    echo "Mobile : " . $bill_data['0']['mobile'] . "</br>";
                                    echo "GST : " . $bill_data['0']['gst_no'] . "</br>";
                                    echo "D.L.No. : " . $bill_data['0']['dl_no'];
                                    ?>
                                </p>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col border border-dark p-1"><b style="font-size:13px;">Invoice No. : <?php echo $bill_number; ?> Date : <?php echo $bill_data['0']['gen_date']; ?></b></div>
                        </div>
                        <div class="col">
                            <table class="table">
                                <thead border="1">
                                    <tr>
                                        <th style="font-size:11px;">S.N.</th>
                                        <th style="font-size:11px;">HSN</th>
                                        <th style="font-size:11px;">Pack</th>
                                        <th style="font-size:11px;">Medicine Name</th>
                                        <th style="font-size:11px;">Batch</th>
                                        <th style="font-size:11px;">Expiry</th>
                                        <th style="font-size:11px;">Quantity</th>
                                        <th style="font-size:11px;">Free</th>
                                        <th style="font-size:11px;">MRP</th>
                                        <th style="font-size:11px;">Price</th>
                                        <th style="font-size:11px;">CGST</th>
                                        <th style="font-size:11px;">SGST</th>
                                        <th style="font-size:11px;" class="text-end">Total</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $n = 1;
                                    $rowCount = count($bill_data);
                                    $grandgsttotal = 0;
                                    $grandtotal = 0;
                                    $total = 0;
                                    foreach ($bill_data as $row) {
                                        //         // // Display actual data rows
                                        //         // for ($i = 0; $i < $rowCount; $i++) {
                                        //         //     (int)$gst1 = $gsts[$i];
                                        $ngst = $row['gst'] / 2;
                                        $qty = $row['quantity'];
                                        $price = $row['price'];
                                        $tot = $qty * $price;
                                        $grandtotal += $tot;
                                        $grandgsttotal += $row['gsttotal'];
                                        $total += $total;
                                    ?>

                                        <tr>
                                            <td><?php echo $n; ?></td>
                                            <td> <?php echo $row['hsn']; ?></td>
                                            <td> <?php echo $row['pack']; ?></td>
                                            <td> <?php echo $row['medi_name']; ?></td>
                                            <td> <?php echo $row['batch']; ?></td>
                                            <td> <?php echo $row['expiry']; ?></td>
                                            <td><?php echo $row['quantity']; ?></td>
                                            <td><?php echo $row['free']; ?></td>
                                            <td><?php echo $row['mrp']; ?></td>
                                            <td><?php echo $row['price']; ?></td>
                                            <td><?php echo $ngst . "%"; ?></td>
                                            <td><?php echo $ngst . "%"; ?></td>
                                            <td class='text-end'><?php echo $row['total']; ?></td>
                                        </tr>

                                    <?php
                                        $n++;
                                    }
                                    //         $rowCount++;
                                    //     }
                                    // }
                                    //Add empty rows if less than 5
                                    if ($rowCount < 5) {
                                        for ($j = $rowCount; $j < 5; $j++) {
                                            echo "<tr>
                                                <td>&nbsp;</td>
                                                <td>&nbsp;</td>
                                                <td>&nbsp;</td>
                                                <td>&nbsp;</td>
                                                <td>&nbsp;</td>
                                                <td>&nbsp;</td>
                                                <td>&nbsp;</td>
                                                <td>&nbsp;</td>
                                                <td>&nbsp;</td>
                                                <td>&nbsp;</td>
                                                <td>&nbsp;</td>
                                                <td>&nbsp;</td>
                                                <td>&nbsp;</td>
                                            </tr>";
                                        }
                                    }
                                    ?>
                                </tbody>
                            </table>

                            <div class="row border border-solid">
                                <div class="col-5">
                                    <?php
                                    function numberToWords($n)
                                    {
                                        $words = [
                                            0 => 'zero',
                                            'one',
                                            'two',
                                            'three',
                                            'four',
                                            'five',
                                            'six',
                                            'seven',
                                            'eight',
                                            'nine',
                                            'ten',
                                            'eleven',
                                            'twelve',
                                            'thirteen',
                                            'fourteen',
                                            'fifteen',
                                            'sixteen',
                                            'seventeen',
                                            'eighteen',
                                            'nineteen'
                                        ];
                                        $tens = [20 => 'twenty', 30 => 'thirty', 40 => 'forty', 50 => 'fifty', 60 => 'sixty', 70 => 'seventy', 80 => 'eighty', 90 => 'ninety'];
                                        $levels = ['', 'thousand', 'million', 'billion'];

                                        if (!is_numeric($n)) return 'Invalid number';
                                        if ($n == 0) return $words[0];

                                        $n = (int)$n;
                                        $output = '';
                                        $i = 0;

                                        while ($n > 0) {
                                            $chunk = $n % 1000;
                                            if ($chunk > 0) {
                                                $output = chunkToWords($chunk, $words, $tens) . ' ' . $levels[$i] . ' ' . $output;
                                            }
                                            $n = floor($n / 1000);
                                            $i++;
                                        }

                                        return trim($output);
                                    }

                                    function chunkToWords($num, $words, $tens)
                                    {
                                        $text = '';
                                        if ($num >= 100) {
                                            $text .= $words[floor($num / 100)] . ' hundred ';
                                            $num %= 100;
                                        }
                                        if ($num > 0) {
                                            if ($num < 20) {
                                                $text .= $words[$num];
                                            } else {
                                                $text .= $tens[floor($num / 10) * 10];
                                                if ($num % 10 > 0) {
                                                    $text .= '-' . $words[$num % 10];
                                                }
                                            }
                                        }
                                        return trim($text);
                                    }

                                    // ✅ Example usage
                                    // $total = 4521;
                                    echo "<b style='font-size:10px';>" . numberToWords($grandgsttotal) . " rupees only /-" . "</b>"; // Output: four thousand five hundred twenty-one
                                    ?>
                                    </br>
                                    <b style='font-size:15px' ;><i><u>Terms & Conditions</u></i></b>
                                    </br>
                                    Goods once sold will not be taken back or exchanged.</br>
                                    Bills not paid due date will attract 24% interest.
                                </div>
                                <div class="text-center col-3 border border-solid">
                                    For R.K. MEDICALS
                                    </br>
                                    </br>
                                    <b style='font-size:15px' ;> Reciver</b>
                                </div>
                                <div class="col-4">
                                    <table class="table table-success table-striped">
                                        <tr>
                                            <td>SUB TOTAL</td>
                                            <td class="text-end"><?php echo number_format($grandtotal, 2); ?></td>
                                        </tr>
                                        <tr>
                                            <td>GST PAYABLE</td>
                                            <td class="text-end"><?php echo number_format($subgst = $grandgsttotal - $grandtotal, 2); ?></td>
                                        </tr>
                                        <tr>
                                            <td><b>GRAND TOTAL</b></td>
                                            <td class="text-end"><b><?php echo number_format($grandgsttotal, 2); ?></b></td>
                                        </tr>
                                    </table>
                                </div>
                            </div>
                        </div>
                <?php
            }
        } else {
            echo "
             <div class='text-center'>    
            <h4>Please enter a valid bill number.</h4>
             </div>
            ";
        }
                ?>
                    </div>
                </div>
            </div>
        </div>
        </br>
        <div class="text-center mb-2">
            <button class="no-print" onclick="window.print()">🖨️ Print</button>
            <button class="no-print" onclick="window.location.href='index.php'">🔙 Back</button>
        </div>
        <script>
            // window.print();
            // window.location.href='index.php';
        </script>
        </body>

        </html>