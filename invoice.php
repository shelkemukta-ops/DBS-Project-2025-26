<?php include 'db.php'; 
if (!isset($_SESSION['user_id'])) header("Location: index.php");

if (isset($_GET['id'])) {
    $booking_id = $_GET['id'];
    $sql = "SELECT b.*, u.username, m.name as mechanic_name 
            FROM bookings b 
            JOIN users u ON b.user_id = u.id 
            LEFT JOIN mechanics m ON b.mechanic_id = m.id 
            WHERE b.id = '$booking_id'";
    $result = $conn->query($sql);
    $data = $result->fetch_assoc();
}
?>

<!DOCTYPE html>
<html>
<head>
    <!-- CRITICAL: This line ensures symbols like ₹ print correctly -->
    <meta charset="utf-8"> 
    <title>Invoice #<?php echo $data['id']; ?></title>
    <style>
        body { font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif; padding: 40px; color: #555; }
        .invoice-box { 
            max-width: 800px; 
            margin: auto; 
            border: 1px solid #eee; 
            padding: 30px; 
            box-shadow: 0 0 10px rgba(0,0,0,0.15); 
        }
        .title { font-size: 45px; color: #333; line-height: 45px; }
        table { width: 100%; line-height: inherit; text-align: left; border-collapse: collapse; }
        td { padding: 10px; vertical-align: top; }
        
        tr.heading td { background: #eee; border-bottom: 1px solid #ddd; font-weight: bold; }
        
        /* Styling for the Total Row */
        .total-row td { border-top: 2px solid #333; font-weight: bold; font-size: 20px; padding-top: 15px; }
        
        /* Hide button when printing */
        @media print { 
            .no-print { display: none; } 
            .invoice-box { border: none; box-shadow: none; }
        }
    </style>
</head>
<body>
    <div class="invoice-box">
        <table>
            <tr>
                <td colspan="2">
                    <h1 class="title">Service Center</h1>
                </td>
                <td style="text-align:right;">
                    <strong>Invoice #:</strong> <?php echo $data['id']; ?><br>
                    <strong>Date:</strong> <?php echo date("Y-m-d"); ?><br>
                    <strong>Status:</strong> <span style="color:green; font-weight:bold;">Paid</span>
                </td>
            </tr>
            <tr>
                <td colspan="3"><hr style="border: 0; border-top: 1px solid #eee;"></td>
            </tr>
            <tr>
                <td>
                    <strong>Bill To:</strong><br>
                    <?php echo strtoupper($data['username']); ?>
                </td>
                <td>
                    <strong>Vehicle Details:</strong><br>
                    <?php echo $data['vehicle_model']; ?><br>
                    (<?php echo strtoupper($data['vehicle_number']); ?>)
                </td>
                <td>
                    <strong>Technician:</strong><br>
                    <?php echo $data['mechanic_name'] ? $data['mechanic_name'] : 'General Staff'; ?>
                </td>
            </tr>
        </table>
        
        <br><br>
        
        <table border="1" style="border: 1px solid #eee;">
            <tr class="heading">
                <td>Service Description</td>
                <td style="text-align:right;">Price</td>
            </tr>
            
            <tr>
                <td>
                    <strong><?php echo $data['service_type']; ?></strong> <br> 
                    <small>Details: <?php echo $data['description']; ?></small>
                </td>
                <!-- RUPEE SYMBOL ADDED HERE -->
                <td style="text-align:right;">&#8377; <?php echo number_format($data['cost'], 2); ?></td>
            </tr>

            <!-- Empty rows for spacing look (optional) -->
            <tr style="height: 50px;"><td></td><td></td></tr>

            <tr class="total-row">
                <td style="text-align:right;"><strong>Total Amount:</strong></td>
                <!-- RUPEE SYMBOL ADDED HERE -->
                <td style="text-align:right;">&#8377; <?php echo number_format($data['cost'], 2); ?></td>
            </tr>
        </table>
        
        <br><br>
        <center class="no-print">
            <button onclick="window.print()" style="padding: 12px 25px; background: #0779e4; color: white; border: none; cursor: pointer; font-size: 16px; border-radius: 5px;">Print Invoice</button>
            <br><br>
            <a href="dashboard.php" style="text-decoration: none; color: #555;">Back to Dashboard</a>
        </center>
    </div>
</body>
</html>