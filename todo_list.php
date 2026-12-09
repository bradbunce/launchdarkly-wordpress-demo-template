<?php
// Database credentials come from the server environment, never from this file.
// Set TODO_DB_USER, TODO_DB_PASSWORD and TODO_DB_NAME (and optionally
// TODO_DB_HOST, default "localhost"), e.g. with Apache's SetEnv in the vhost
// config or env[...] in the PHP-FPM pool config.
$host     = getenv("TODO_DB_HOST") ?: "localhost";
$user     = getenv("TODO_DB_USER");
$password = getenv("TODO_DB_PASSWORD");
$database = getenv("TODO_DB_NAME");
$table    = "todo_list";

if ($user === false || $password === false || $database === false) {
  error_log("todo_list.php: TODO_DB_USER, TODO_DB_PASSWORD and TODO_DB_NAME must be set");
  http_response_code(500);
  die("Error: database is not configured.");
}

try {
  $db = new PDO("mysql:host=$host;dbname=$database", $user, $password);
  echo "<h2>TODO</h2><ol>";
  foreach($db->query("SELECT content FROM $table") as $row) {
    echo "<li>" . htmlspecialchars($row['content'], ENT_QUOTES, 'UTF-8') . "</li>";
  }
  echo "</ol>";
} catch (PDOException $e) {
    error_log("todo_list.php: " . $e->getMessage());
    http_response_code(500);
    die("Error: could not load the TODO list.");
}
