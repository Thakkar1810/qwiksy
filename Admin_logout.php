<?php
/* Admin Logout — destroy admin session completely, then redirect */

include_once "config.php"; /* includes auth.php */

/* Delete admin token from DB + clear cookie */
auth_logout_admin($conn);

/* Safety: also clear via raw SQL in case auth function had issues */
mysqli_query($conn, "DELETE FROM auth_sessions WHERE role='admin'");

/* Redirect to confirmation page */
header("Location: Admin_logout_confirm.php");
exit();
?>
