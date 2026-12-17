<?php
include_once "config.php"; // includes auth.php

/* Delete user token from DB + clear cookie */
auth_logout_user($conn);

/* Redirect to confirmation */
header("Location: logout_confirm.php");
exit();
?>
