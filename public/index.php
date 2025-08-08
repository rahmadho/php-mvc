<?php 
session_start();
require_once __DIR__."/../vendor/autoload.php";
require_once __DIR__."/../src/utils/Helpers.php";

$dotenv = Dotenv\Dotenv::createImmutable(__DIR__."/../");
$dotenv->load();

include_once __DIR__.'/../src/routes/route.php';
// untuk menjalankan servernya
// php -S localhost:8000