<?php
require_once("include/initialize.php");

$student_id = $_SESSION['IDNO'];

// Get student information
$student_query = "SELECT * FROM tblstudent WHERE IDNO = " . $student_id;
$student_result = mysqli_query($mydb->conn, $student_query) or die(mysqli_error($mydb->conn));
$student = mysqli_fetch_assoc($student_result);

// Get payment information
$payment_query = "SELECT * FROM tblpayment WHERE IDNO = " . $student_id . " ORDER BY IDNO DESC LIMIT 1";
$payment_result = mysqli_query($mydb->conn, $payment_query) or die(mysqli_error($mydb->conn));
$payment = mysqli_fetch_assoc($payment_result);

// Get course information
$course_query = "SELECT * FROM course WHERE COURSE_ID = " . $payment['COURSE_ID'];
$course_result = mysqli_query($mydb->conn, $course_query) or die(mysqli_error($mydb->conn));
$course = mysqli_fetch_assoc($course_result);

?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Payment Receipt - Bestlink College of The Philippines</title>
    <link href="<?php echo web_root; ?>css/bootstrap.min.css" rel="stylesheet">
    <style type="text/css">
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            padding: 20px;
        }
        .receipt-container {
            max-width: 800px;
            margin: 0 auto;
            background-color: white;
            padding: 40px;
            border-radius: 5px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        .receipt-header {
            text-align: center;
            border-bottom: 3px solid #2a5298;
            padding-bottom: 20px;
            margin-bottom: 30px;
        }
        .receipt-header h1 {
            margin: 0;
            color: #2a5298;
            font-size: 28px;
        }
        .receipt-header p {
            margin: 5px 0 0 0;
            color: #666;
        }
        .receipt-title {
            text-align: center;
            font-size: 22px;
            color: #2a5298;
            margin: 20px 0;
            font-weight: bold;
        }
        .receipt-section {
            margin-bottom: 30px;
        }
        .receipt-section h3 {
            color: #2a5298;
            border-bottom: 2px solid #2a5298;
            padding-bottom: 10px;
            font-size: 16px;
            text-transform: uppercase;
        }
        .receipt-info {
            display: flex;
            justify-content: space-between;
            padding: 8px 0;
            border-bottom: 1px solid #ddd;
        }
        .receipt-info strong {
            color: #333;
            width: 40%;
        }
        .receipt-info span {
            text-align: right;
            color: #666;
        }
        .receipt-info.total {
            font-size: 18px;
            background-color: #f0f0f0;
            padding: 10px;
            border-radius: 3px;
            border-bottom: none;
        }
        .receipt-info.total strong {
            color: #2a5298;
        }
        .receipt-info.total span {
            color: #2a5298;
            font-weight: bold;
        }
        .receipt-footer {
            text-align: center;
            margin-top: 40px;
            padding-top: 20px;
            border-top: 2px solid #2a5298;
            color: #666;
        }
        .btn-container {
            text-align: center;
            margin-top: 30px;
        }
        .btn-container a {
            background-color: #2a5298;
            color: white;
            padding: 12px 30px;
            text-decoration: none;
            border-radius: 3px;
            margin: 0 10px;
            display: inline-block;
            font-weight: bold;
        }
        .btn-container a:hover {
            background-color: #1a3f78;
        }
        .print-btn {
            background-color: #666 !important;
        }
        .print-btn:hover {
            background-color: #333 !important;
        }
        .success-badge {
            display: inline-block;
            background-color: #28a745;
            color: white;
            padding: 10px 20px;
            border-radius: 20px;
            font-weight: bold;
            margin: 10px 0;
        }
        @media print {
            body {
                background-color: white;
            }
            .btn-container {
                display: none;
            }
        }
    </style>
</head>
<body>
    <div class="receipt-container">
        <div class="receipt-header">
            <h1>Bestlink College of The Philippines</h1>
            <p>Online Enrollment System</p>
        </div>

        <div style="text-align: center;">
            <div class="success-badge">✓ PAYMENT SUCCESSFUL</div>
            <div class="receipt-title">Payment Receipt</div>
        </div>

        <!-- Student Information -->
        <div class="receipt-section">
            <h3>Student Information</h3>
            <div class="receipt-info">
                <strong>Name:</strong>
                <span><?php echo $student['FNAME'] . ' ' . $student['MNAME'] . ' ' . $student['LNAME']; ?></span>
            </div>
            <div class="receipt-info">
                <strong>Student ID:</strong>
                <span><?php echo $student['IDNO']; ?></span>
            </div>
            <div class="receipt-info">
                <strong>Course:</strong>
                <span><?php echo $course['COURSE_NAME']; ?></span>
            </div>
            <div class="receipt-info">
                <strong>Year Level:</strong>
                <span><?php echo $payment['COURSE_LEVEL']; ?></span>
            </div>
        </div>

        <!-- Enrollment Information -->
        <div class="receipt-section">
            <h3>Enrollment Information</h3>
            <div class="receipt-info">
                <strong>Academic Year:</strong>
                <span><?php echo $_SESSION['SY']; ?></span>
            </div>
            <div class="receipt-info">
                <strong>Semester:</strong>
                <span><?php echo $payment['SEMESTER']; ?></span>
            </div>
            <div class="receipt-info">
                <strong>Total Units:</strong>
                <span><?php echo $payment['TOTALUNITS']; ?></span>
            </div>
            <div class="receipt-info">
                <strong>Date of Enrollment:</strong>
                <span><?php echo date('F d, Y'); ?></span>
            </div>
        </div>

        <!-- Payment Information -->
        <div class="receipt-section">
            <h3>Payment Details</h3>
            <div class="receipt-info">
                <strong>Entrance Fee:</strong>
                <span>₱ <?php echo number_format($payment['ENTRANCEFEE'], 2); ?></span>
            </div>
            <div class="receipt-info">
                <strong>Amount Paid:</strong>
                <span>₱ <?php echo number_format($payment['PARTIALPAYMENT'], 2); ?></span>
            </div>
            <div class="receipt-info">
                <strong>Balance:</strong>
                <span>₱ <?php echo number_format($payment['BALANCE'], 2); ?></span>
            </div>
            <div class="receipt-info total">
                <strong>Total Amount Due:</strong>
                <span>₱ <?php echo number_format($payment['TOTALSEMESTER'], 2); ?></span>
            </div>
        </div>

        <!-- Payment Status -->
        <div class="receipt-section">
            <h3>Payment Status</h3>
            <div class="receipt-info">
                <strong>Status:</strong>
                <span style="color: #28a745; font-weight: bold;">
                    <?php 
                        if($payment['BALANCE'] == 0) {
                            echo "FULLY PAID";
                        } else {
                            echo "PARTIAL PAYMENT";
                        }
                    ?>
                </span>
            </div>
            <div class="receipt-info">
                <strong>Transaction Date:</strong>
                <span><?php echo date('F d, Y g:i A'); ?></span>
            </div>
        </div>

        <div class="receipt-footer">
            <p><strong>Thank you for your enrollment!</strong></p>
            <p>This is an official receipt from Bestlink College of The Philippines</p>
            <p>For inquiries, please contact: Admission@bestlink.edu.ph</p>
        </div>

        <div class="btn-container">
            <button class="btn-container print-btn" onclick="window.print();" style="border: none; cursor: pointer;">🖨️ Print Receipt</button>
            <a href="<?php echo web_root; ?>index.php?q=profile">Go to Profile</a>
        </div>
    </div>
</body>
</html>
