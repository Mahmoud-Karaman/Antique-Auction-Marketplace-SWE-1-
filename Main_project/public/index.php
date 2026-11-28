<?php
session_start();

require_once '../core/App.php';
require_once '../core/Controller.php';
require_once '../core/Database.php';

define("BASE_URL", rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\') . '/');

$app = new App();