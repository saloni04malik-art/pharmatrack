<?php
$conn = mysqli_connect("localhost", "root", "", "pharma");

if(!$conn){
    echo "Connection failed";
    exit();
}

echo '<p><a href="welcome.html">← Back to Home</a></p>';
echo '<p><a href="search.html">go to search page</a></p>';

$med_name = $_POST['med_name'];
?>

<style>
.card {
    width: 500px;
    margin: 20px auto;
    background-color: white;
    padding: 20px;
    border-radius: 15px;
    box-shadow: 0px 0px 10px gray;
    text-align: left;
}
.title {
    font-size: 20px;
    font-weight: bold;
    color: darkgreen;
    margin-bottom: 10px;
}
.info {
    font-size: 16px;
    margin: 6px 0;
}
.label {
    font-weight: bold;
}
</style>

<?php
echo "<h2>Search Results for '$med_name'</h2>";
 
$q1 = "SELECT m.med_name, p.pname, p.address, pm.price, pm.quantity
        FROM medicine m
        JOIN pharmacy_medicine pm ON m.med_id = pm.med_id
        JOIN pharmacy p ON p.phar_id = pm.phar_id
        WHERE m.med_name LIKE '%$med_name%'";

$result = mysqli_query($conn, $q1);

if(mysqli_num_rows($result) > 0){

    while($row = mysqli_fetch_assoc($result)){
        echo "
        <div class='card'>
            <div class='title'>".$row['med_name']."</div>

            <div class='info'><span class='label'>Pharmacy:</span> ".$row['pname']."</div>
            <div class='info'><span class='label'>Address:</span> ".$row['address']."</div>
            <div class='info'><span class='label'>Price:</span> ₹".$row['price']."</div>
            <div class='info'><span class='label'>Quantity:</span> ".$row['quantity']."</div>
        </div>";
    }

} else {
    echo "<p>No results found for '$med_name'.</p>";
}

mysqli_close($conn);
?>
