<?php include 'db.php'; 
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'user') header("Location: index.php");

// Booking Logic (Same as before)
if (isset($_POST['book'])) {
    $uid = $_SESSION['user_id'];
    $model = $_POST['model'];
    $num = $_POST['number'];
    $type = $_POST['type'];
    $desc = $_POST['description'];
    $date = $_POST['date'];
    
    if(!empty($model) && !empty($num) && !empty($date)){
        $stmt = $conn->prepare("INSERT INTO bookings (user_id, vehicle_model, vehicle_number, service_type, description, service_date) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("isssss", $uid, $model, $num, $type, $desc, $date);
        if($stmt->execute()){
            echo "<script>alert('Booking Successful!'); window.location.href='dashboard.php';</script>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashboard | Vehicle Service</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="style.css?v=3.0">
</head>
<body>
    <!-- Header -->
    <nav class="navbar">
        <div class="brand"><i class="fa-solid fa-wrench"></i> Service Center</div>
        <div style="display:flex; align-items:center; gap:15px;">
            <span>Welcome, <b><?php echo $_SESSION['username']; ?></b></span>
            <a href="index.php" class="nav-btn"><i class="fa-solid fa-right-from-bracket"></i> Logout</a>
        </div>
    </nav>

    <main class="main-content">
        
        <!-- Card 1: Booking Form -->
        <div class="card">
            <div class="card-header">
                <h2><i class="fa-solid fa-calendar-plus"></i> Book New Service</h2>
            </div>
            <form method="post">
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                    <div class="form-group">
                        <label>Vehicle Model</label>
                        <input type="text" name="model" placeholder="e.g. Toyota Camry" required>
                    </div>
                    <div class="form-group">
                        <label>License Plate</label>
                        <input type="text" name="number" placeholder="e.g. AB-1234" required>
                    </div>
                </div>
                
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                    <div class="form-group">
                        <label>Service Type</label>
                        <select name="type">
                            <option>General Service</option>
                            <option>Oil Change</option>
                            <option>Engine Repair</option>
                            <option>Car Wash</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Preferred Date</label>
                        <input type="date" name="date" required>
                    </div>
                </div>

                <div class="form-group">
                    <label>Description of Problem</label>
                    <textarea name="description" rows="3" placeholder="Please describe the issue..." style="resize: vertical;"></textarea>
                </div>

                <button type="submit" name="book" class="btn-primary">Confirm Booking</button>
            </form>
        </div>

        <!-- Card 2: History Table -->
        <div class="card">
            <div class="card-header">
                <h2><i class="fa-solid fa-clock-rotate-left"></i> Service History</h2>
            </div>
            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>Vehicle</th>
                            <th>Service</th>
                            <th>Mechanic</th>
                            <th>Status</th>
                            <th>Invoice</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $uid = $_SESSION['user_id'];
                        $sql = "SELECT b.*, m.name as mech_name FROM bookings b LEFT JOIN mechanics m ON b.mechanic_id = m.id WHERE user_id='$uid' ORDER BY service_date DESC";
                        $result = $conn->query($sql);

                        if ($result->num_rows > 0) {
                            while ($row = $result->fetch_assoc()) {
                                $status_class = 'status-' . explode(' ', $row['status'])[0]; // Gets 'Pending' from 'Pending'
                                $mech = $row['mech_name'] ? "<i class='fa-solid fa-user-gear'></i> " . $row['mech_name'] : "<span class='text-muted'>Waiting...</span>";
                                
                                $bill = "---";
                                if ($row['status'] == 'Completed') {
                                    $bill = "<a href='invoice.php?id={$row['id']}' target='_blank' class='btn-primary btn-small' style='text-decoration:none;'>
                                             <i class='fa-solid fa-file-invoice'></i> &#8377;".number_format($row['cost'])."</a>";
                                }

                                echo "<tr>
                                        <td>
                                            <div class='text-bold'>{$row['vehicle_model']}</div>
                                            <div class='text-muted'>{$row['vehicle_number']}</div>
                                        </td>
                                        <td>
                                            <div class='text-bold'>{$row['service_type']}</div>
                                            <div class='text-muted' style='font-size:12px;'>{$row['description']}</div>
                                        </td>
                                        <td>$mech</td>
                                        <td><span class='badge $status_class'>{$row['status']}</span></td>
                                        <td>$bill</td>
                                      </tr>";
                            }
                        } else {
                            echo "<tr><td colspan='5' style='text-align:center; padding: 20px;'>No history found.</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>

    </main>
</body>
</html>