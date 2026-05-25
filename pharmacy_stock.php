<?php
session_start();

if (!isset($_SESSION['phar_id'])) {
    echo "Unauthorized access!";
    exit();
}

$phar_id = $_SESSION['phar_id']; 
$conn = mysqli_connect("localhost", "root", "", "pharma");

if (!$conn) {
    echo "Connection failed!";
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Pharmacy Stock Overview</title>

    <style>
        table {
            border-collapse: collapse;
            width: 80%;
            margin: 20px auto;
            background: white;
        }
        th, td {
            padding: 10px;
            text-align: center;
            border: 1px solid black;
        }
        th {
            background: lightgray;
        }
        a.btn-edit {
            color: blue;
            font-weight: bold;
            text-decoration: none;
        }
        a.btn-delete {
            color: red;
            font-weight: bold;
            text-decoration: none;
        }
    </style>

</head>

<body>

<p><a href="pharmacy_dashboard.html">Back to Dashboard</a> | 
<a href="welcome.html">Home</a></p>

<h1 style="text-align:center;">Pharmacy Stock Overview</h1>

<?php
$pname_q = mysqli_query($conn, "SELECT pname FROM pharmacy WHERE phar_id = $phar_id");
$pname_row = mysqli_fetch_assoc($pname_q);
$pname = $pname_row['pname'];
?>

<h3 style="text-align:center;">Pharmacy: <strong><?php echo $pname; ?></strong></h3>

<h2 style="text-align:center;">Total Stock for Each Medicine</h2>

<?php
$q1 = "
SELECT m.med_id, m.med_name, pm.quantity AS total_quantity, pm.balance AS remaining_stock
FROM pharmacy_medicine pm
JOIN medicine m ON pm.med_id = m.med_id
WHERE pm.phar_id = $phar_id
";

$r1 = mysqli_query($conn, $q1);

echo "<table>
<tr>
    <th>Medicine</th>
    <th>Total Quantity</th>
    <th>Remaining Stock</th>
    <th>Actions</th>
</tr>";

while ($row = mysqli_fetch_assoc($r1)) {
    echo "
    <tr>
        <td>{$row['med_name']}</td>
        <td>{$row['total_quantity']}</td>
        <td>{$row['remaining_stock']}</td>

        <td>
            <a class='btn-edit' href='update_medicine.php?med_id={$row['med_id']}&phar_id={$phar_id}'>Edit</a> | 
            <a class='btn-delete' 
               href='delete_medicine.php?med_id={$row['med_id']}&phar_id={$phar_id}'
               onclick='return confirm(\"Are you sure you want to delete this medicine?\")'>
               Delete
            </a>
        </td>
    </tr>";
}

echo "</table>";
?>

<h2 style="text-align:center;">Medicines with Low Stock</h2>

<?php
$q2 = "
SELECT m.med_name, pm.balance
FROM pharmacy_medicine pm
JOIN medicine m ON pm.med_id = m.med_id
WHERE pm.phar_id = $phar_id
AND pm.balance < (pm.quantity * 0.5)
";

$r2 = mysqli_query($conn, $q2);

echo "<table>
<tr>
    <th>Medicine</th>
    <th>Remaining Stock</th>
</tr>";

if (mysqli_num_rows($r2) > 0) {
    while ($row = mysqli_fetch_assoc($r2)) {
        echo "
        <tr>
            <td>{$row['med_name']}</td>
            <td>{$row['balance']}</td>
        </tr>";
    }
} else {
    echo "<tr><td colspan='2'>No low-stock medicines!</td></tr>";
}

echo "</table>";

mysqli_close($conn);
?>

</body>
</html>
