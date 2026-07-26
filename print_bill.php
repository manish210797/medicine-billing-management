<?php
include('connect.php');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $regi = $_POST['reg'];
    $hsn = $_POST['hsn_name'];
    $pack = $_POST['pack'];
    $medicine_names = $_POST['medicine_name'];
    $batch = $_POST['batch'];
    $exp = $_POST['exp'];
    $quantities = $_POST['quantity'];
    $free = $_POST['free'];
    $mrps = $_POST['mrp'];
    $prices = $_POST['price'];
    $gsts = $_POST['gst'];
    $gsttotal = $_POST['totals'];
    $totals = $_POST['total'];
}

// $invo = null;
// $query = "SELECT MAX(bill_no) AS last_bill FROM bill";
// $result = mysqli_query($conn, $query);
// $row = mysqli_fetch_assoc($result);
//         $invo = $row["bill_no"];
// $invoice = $invo + 1;
// $include_zero = ($invoice < 10 && $invoice >= 0) ? 0 : '';
// $bills_no = date("Ym") . $include_zero . $invoice;
$month = date("n"); // Numeric month (1–12)
$year = date("y");
if ($month >= 4) {
    // April to December → current year as start
    $financialYear = $year . "-" . ($year + 1);
} else {
    // January to March → previous year as start
    $financialYear = ($year - 1) . "-" . $year;
}
$prefix = str_replace("-", "", $financialYear); // e.g., "20252026"

$query = "SELECT MAX(bill_no) AS last_bill FROM bill WHERE bill_no LIKE '{$prefix}%'";

$result = mysqli_query($conn, $query);
$row = mysqli_fetch_assoc($result);

$lastBill = $row['last_bill'];

if ($lastBill) {
    // Extract numeric part after the prefix
    $lastSequence = (int)substr($lastBill, strlen($prefix));
    $invoice = $lastSequence + 1;
} else {
    $invoice = 1; // First bill of the financial year
}

// Final bill number
$bills_no = $prefix . str_pad($invoice, 4, "0", STR_PAD_LEFT); // e.g., 202520260001
$gen_date = date("d-m-Y");

for ($i = 0; $i < count($medicine_names); $i++) {
    $sql = "INSERT INTO bill (
            bill_no, cons_reg, hsn, pack, medi_name, batch, expiry,
            quantity, free, mrp, price, gst, gsttotal, total, gen_date
        ) VALUES (
            '$bills_no',
            '$regi',
            '{$hsn[$i]}',
            '{$pack[$i]}',
            '{$medicine_names[$i]}',
            '{$batch[$i]}',
            '{$exp[$i]}',
            '{$quantities[$i]}',
            '{$free[$i]}',
            '{$mrps[$i]}',
            '{$prices[$i]}',
            '{$gsts[$i]}',
            '{$gsttotal[$i]}',
            '{$totals[$i]}',
            '$gen_date'
        )";
    mysqli_query($conn, $sql);
}

$query = "select * from consumer where id=$regi";
$result = mysqli_query($conn, $query);
if (mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
?>
        <!DOCTYPE html>
        <html>

        <head>
            <title>Print Bill</title>
            <link href="bootstrap.min.css" rel="stylesheet">
            <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
            <script src="bootstrap.bundle.min.js"></script>
            <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
            <!-- <script src="https://code.jquery.com/jquery-3.7.1.slim.min.js"></script> -->
            <script src="jquery.min.js"></script>
            <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
            <style>
                @media print {
                    .no-print {
                        display: none;
                    }
                }
            </style>
        </head>

        <body>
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
                                    <p style="font-size:12px;"><?php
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
                                <div class="col border border-dark p-1"><b style="font-size:13px;">Invoice No. : <?php echo $bills_no; ?> Date : <?php echo $gen_date; ?></b></div>
                            </div>
                    <?php
                }
            }
                    ?>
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
                            <?php
                            $n = 1;
                            $rowCount = count($medicine_names);
                            // Display actual data rows
                            $grandtotal = 0;
                            $grandgsttotal = 0;
                            $total = 0;
                            for ($i = 0; $i < $rowCount; $i++) {
                                (int)$gst1 = $gsts[$i];
                                $ngst = $gst1 / 2;
                                // $gst2=$gsts[$i];
                                $qty = $quantities[$i];
                                $price = $prices[$i];
                                $tot = $qty * $price;
                                $grandtotal += $tot;
                                $grandgsttotal += $gsttotal[$i];
                                //$total += $totals[$i];
                                echo "<tbody>
                                <tr>
                                    <td>{$n}.</td>
                                    <td>{$hsn[$i]}</td>
                                    <td>{$pack[$i]}</td>
                                    <td>{$medicine_names[$i]}</td>
                                    <td>{$batch[$i]}</td>
                                    <td>{$exp[$i]}</td>
                                    <td>{$quantities[$i]}</td>
                                    <td>{$free[$i]}</td>
                                    <td>{$mrps[$i]}</td>
                                    <td>{$prices[$i]}</td>
                                    <td>{$ngst}%</td>
                                    <td>{$ngst}%</td>
                                    <td class='text-end'>{$totals[$i]}</td>
                                </tr>
                         </tbody>";

                                $n++;
                            }
                            // echo $grandtotal;
                            // Add empty rows if less than 5
                            if ($rowCount < 5) {
                                for ($j = $rowCount; $j < 5; $j++) {
                                    echo "<tbody>
                                    <tr>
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
                                    </tr>
                                </tbody>";
                                }
                            }
                            ?>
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

                        </div>
                    </div>
                </div>
            </div>

            <div class="text-center mb-2 mt-2">
                <button class="no-print" onclick="window.print()">🖨️ Print</button>
                <button class="no-print" onclick="window.location.href='index.php'">🔙 Back</button>
            </div>
            <!-- <script>
                window.print();
                setTimeout(() => {
                    window.location.href = 'index.php';
                }, 1000);
            </script> -->

        </body>

        </html>