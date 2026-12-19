<?php
// Opens the monitoring database. Settings come from the container's environment
// (see DockerProjects/websiteDeployment), so no passwords live in this repo.
function openLogsDb() {
  return new mysqli(getenv('DB_HOST'), getenv('DB_USER'), getenv('DB_PASSWORD'), getenv('DB_NAME'), 3306);
}
