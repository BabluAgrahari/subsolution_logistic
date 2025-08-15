<?php
session_start();
unset($_SESSION['admin_logged_in']);
unset($_SESSION['username']);
?>
<script>window.location.href="../index.php"</script>
<?php
?>