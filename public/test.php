<?php
echo "PHP is working!<br>";
echo "Request URI: " . $_SERVER['REQUEST_URI'] . "<br>";
echo "Query String: " . $_GET['url'] ?? 'none' . "<br>";
echo "Path Info: " . ($_SERVER['PATH_INFO'] ?? 'none') . "<br>";
phpinfo();