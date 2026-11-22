<?php
$check_user = $db->query("SELECT * FROM users WHERE username = '{$session}'");
$data_user = $check_user->fetch_assoc();

?>