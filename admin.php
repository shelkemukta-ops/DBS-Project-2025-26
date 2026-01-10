<?php include 'db.php'; 
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') header("Location: index.php");

// Update Logic
if (isset($_POST['update_booking'])) {
    $id = $_POST['booking_id'];
    $status = $_POST['status'];
    $mechanic = $_POST['mechanic_id'] == '0' ? NULL : $_POST['mechanic_id'];
    $cost = $_POST['cost'];

    $stmt = $conn->prepare("UPDATE bookings SET status=?, mechanic_id=?, cost=? WHERE id=?");
    $stmt->bind_param("sidi", $status, $mechanic, $cost, $id);
    $stmt->execute();
    echo "<script>window.location.href='admin.php';</script>";
}

// Get Mechanics
$mechanics = [];
$m_res = $conn->query("SELECT * FROM mechanics");
while($m = $m_res->fetch_assoc()) $mechanics[] = $m;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin | Service Center</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="style.css?v=3.0">
    <script>
        function searchTable() {
            var input = document.getElementById("searchInput").value.toUpperCase();
            var rows = document.getElementById("bookingTable").getElementsByTagName("tr");
            for (var i = 1; i < rows.length; i++) {
                var text = rows[i].innerText.toUpperCase();
                rows[i].style.display = text.indexOf(input) > -1 ? "" : "none";
            }
        }
    </script>
</head>
<body>
    <nav class="navbar">
        <div class="brand"><i class="fa-solid fa-screwdriver-wrench"></i> Admin Panel</div>
        <a href="index.php" class="nav-btn"><i class="fa-solid fa-right-from-bracket"></i> Logout</a>
    </nav>

    <main class="main-content" style="max-width: 1400px;"> <!-- Wider for Admin -->
        <div class="card">
            <div class="card-header">
                <h2>Manage Requests</h2>
                <input type="text" id="searchInput" onkeyup="searchTable()" class="search-box" placeholder="Search vehicle or ID...">
            </div>
            
            <div class="table-wrapper">
                <table id="bookingTable">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Vehicle Info</th>
                            <th>Service Details</th>
                            <th>Assign Mechanic</th>
                            <th>Status</th>
                            <th>Cost (&#8377;)</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $sql = "SELECT b.*, m.name as mech_name FROM bookings b LEFT JOIN mechanics m ON b.mechanic_id = m.id ORDER BY service_date DESC";
                        $result = $conn->query($sql);

                        if ($result->num_rows > 0) {
                            while ($row = $result->fetch_assoc()) {
                                echo "<tr>
                                    <form method='post'>
                                        <td>#{$row['id']}</td>
                                        <td>
                                            <div class='text-bold'>{$row['vehicle_number']}</div>
                                            <div class='text-muted'>{$row['vehicle_model']}</div>
                                        </td>
                                        <td>
                                            <div class='text-bold'>{$row['service_type']}</div>
                                            <div class='text-muted' style='font-size:12px; max-width:200px;'>{$row['description']}</div>
                                        </td>
                                        <td>
                                            <select name='mechanic_id' style='padding: 5px;'>
                                                <option value='0'>-- Select --</option>";
                                                foreach($mechanics as $mech) {
                                                    $sel = ($row['mechanic_id'] == $mech['id']) ? 'selected' : '';
                                                    echo "<option value='{$mech['id']}' $sel>{$mech['name']}</option>";
                                                }
                                echo "      </select>
                                        </td>
                                        <td>
                                            <select name='status' style='padding: 5px; font-weight:bold;'>
                                                <option value='Pending' ".($row['status']=='Pending'?'selected':'').">Pending</option>
                                                <option value='In Progress' ".($row['status']=='In Progress'?'selected':'').">In Progress</option>
                                                <option value='Completed' ".($row['status']=='Completed'?'selected':'').">Completed</option>
                                            </select>
                                        </td>
                                        <td>
                                            <input type='number' name='cost' value='{$row['cost']}' step='0.01' style='width: 80px; padding: 5px;'>
                                        </td>
                                        <td>
                                            <input type='hidden' name='booking_id' value='{$row['id']}'>
                                            <button type='submit' name='update_booking' class='btn-primary btn-small' style='background-color: var(--success);'>
                                                <i class='fa-solid fa-check'></i> Save
                                            </button>
                                        </td>
                                    </form>
                                </tr>";
                            }
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>
</body>
</html>