<?php 
// Load environment variables.
require_once __DIR__ . '/env_loader.php';
loadEnv(dirname(__DIR__));

// DB credentials.
define('DB_HOST', getenv('DB_HOST') !== false ? getenv('DB_HOST') : '');
define('DB_USER', getenv('DB_USER') !== false ? getenv('DB_USER') : '');
define('DB_PASS', getenv('DB_PASS') !== false ? getenv('DB_PASS') : '');
define('DB_NAME', getenv('DB_NAME') !== false ? getenv('DB_NAME') : '');
// Establish database connection.
try
{
$dbh = new PDO("mysql:host=".DB_HOST.";dbname=".DB_NAME,DB_USER, DB_PASS,array(PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES 'utf8'"));
}
catch (PDOException $e)
{
exit("Error: " . $e->getMessage());
}
?>