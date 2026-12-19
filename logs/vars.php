<?php
require '/var/www/html/included/db.php';
function getVars(){

  $freeMem = array();
  $usedMem = array();
  $cpuPerc = array();

  // Defaults for the first few seconds, before the monitor has written any data
  $free = $total = "0";
  $plexStatus = $nextcloudStatus = $grafanaStatus = "Offline";
  $uptime = $uptimeDateStamp = "";

  $conn = openLogsDb();
  $memSql = "SELECT * FROM mem ORDER BY ID ASC LIMIT 50;";
  $memResult = $conn->query($memSql);

  if ($memResult->num_rows > 0){
    while($row = $memResult->fetch_assoc()){
      $free = $row["free"];
      $total = $row["total"];
      $total = preg_replace("/[^0-9]/", "", $total); // Removes KB ending
      $available = $row["available"];
      $available = preg_replace("/[^0-9]/", "", $available); // Removes KB ending
      $used = $total - $available;
      $used = floor($used / 1000);
      array_push($usedMem, $used);

      $free = preg_replace("/[^0-9]/", "", $free); // Removes KB ending
      $free = floor($free / 1000); // Converts KB to MB
      array_push($freeMem, $free); 
      $total = floor($total / 1000);
    }
  }
  else{
  }

  $cpuSql = "SELECT * FROM cpu ORDER BY ID ASC LIMIT 100;";
  $cpuResult = $conn->query($cpuSql);

  if($cpuResult->num_rows > 0){
    while($row = $cpuResult->fetch_assoc()){
      $perc = $row["perc"];

      array_push($cpuPerc, $perc);
    }
  }

  $containerSql = "SELECT * FROM containers;";
  $containerResult = $conn->query($containerSql);

  if($containerResult->num_rows > 0){
    while($row = $containerResult->fetch_assoc()){
      $plexStatus = $row["plexStatus"];
      $nextcloudStatus = $row["nextcloudStatus"];
      $grafanaStatus = $row["grafanaStatus"];
      $lastUpdated = $row["time"];
    }
  }

  $uptimeSql = "SELECT * FROM uptime;";
  $uptimeResult = $conn->query($uptimeSql);

  if($uptimeResult->num_rows > 0){
    while($row = $uptimeResult->fetch_assoc()){
      $uptime = $row["uptime"];
      $uptimeDateStamp = $row["dateStamp"];
    }
  }
    
	  

  $conn->close();

  $varsData = new \stdClass();
  $varsData->free = preg_replace("/[^0-9]/", "", $free);
  $varsData->total = preg_replace("/[^0-9]/", "", $total);
  $varsData->freeMem = $freeMem;
  $varsData->usedMem = $usedMem;

  $varsData->cpuPerc = $cpuPerc;

  $varsData->plexStatus = $plexStatus;
  $varsData->nextcloudStatus = $nextcloudStatus;
  $varsData->grafanaStatus = $grafanaStatus;

  $varsData->uptime = $uptime;
  $varsData->uptimeDateStamp = $uptimeDateStamp;

  $JSON = json_encode($varsData);
  echo $JSON;

}
try {
  getVars();
} catch (mysqli_sql_exception $e) {
  error_log($e->getMessage());
  http_response_code(503);
}
?>
