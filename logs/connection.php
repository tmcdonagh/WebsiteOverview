<?php
require '/var/www/html/included/db.php';
function getDBData(){

	$conn = openLogsDb();

	$sql = "SELECT * FROM logs ORDER BY ID DESC";
	$result = $conn->query($sql);

	echo "<h3>Connection Loss Data</h3>";

	if ($result->num_rows > 0) {
		echo "<center><table class=\"table-bordered\"><tr><th>Status</th><th>Date</th></tr>";
		// output data of each row
		while($row = $result->fetch_assoc()) {
			echo "<tr><td>".$row["status"]."</td><td>".$row["time"]."</td></tr>";
		}
		echo "</table>";
	} else {
		echo "No connection loss data";
	}
	$conn->close();
}
try {
	getDBData();
} catch (mysqli_sql_exception $e) {
	error_log($e->getMessage());
	http_response_code(503);
	echo "Connection data is unavailable right now";
}

?>
