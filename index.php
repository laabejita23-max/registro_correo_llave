<?php
require_once 'includes/config.php';

if (isset($_SESSION['user_id'])) {
    header("Location: registro.php");
} else {
    header("Location: login.php");
}
exit();
?>