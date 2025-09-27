<?php
session_start();
session_destroy();
header("Location: boutique.php");
exit;
?>