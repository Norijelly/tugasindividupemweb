<?php
define('FCPATH', __DIR__ . DIRECTORY_SEPARATOR);
chdir(__DIR__);
require FCPATH . 'app/Config/Paths.php';
require FCPATH . 'vendor/autoload.php';
$app = require FCPATH . 'app/Config/App.php';
$db = \Config\Database::connect();
$db->query('DROP TABLE IF EXISTS users');
echo 'Table dropped';
