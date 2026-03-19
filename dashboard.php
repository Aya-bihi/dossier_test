<?php

echo "Welcome ".$_GET['user'];

$page = $_GET['page'];

include($page);

?>