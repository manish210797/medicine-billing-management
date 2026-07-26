<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $conn = new mysqli("localhost", "root", "", "pharmacy");

    if ($conn->connect_error) {
        die("<div class='alert alert-danger'>Connection failed: " . $conn->connect_error . "</div>");
    }

    $org_name = $conn->real_escape_string($_POST['org_name']);
    $address = $conn->real_escape_string($_POST['address']);
    $mobile = $conn->real_escape_string($_POST['mobile']);
    $gst = $conn->real_escape_string($_POST['gst']);
    $dl_no = $conn->real_escape_string($_POST['dl_no']);

    $sql = "INSERT INTO consumer (org_name, address, mobile, gst_no, dl_no)
                VALUES ('$org_name', '$address', '$mobile', '$gst', '$dl_no')";

    if ($conn->query($sql) === TRUE) {
        echo "<div class='alert alert-success'>Consumer registered successfully!</div>";
    } else {
        echo "<div class='alert alert-danger'>Error: " . $conn->error . "</div>";
    }

    $conn->close();
    header("Location:index.php");
} else {
    header("Location:index.php");
}
