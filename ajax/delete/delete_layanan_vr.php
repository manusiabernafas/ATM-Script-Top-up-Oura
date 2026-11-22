<?php
require_once '../../config.php';
$dService = mysqli_query($db, "DELETE FROM layanan_pulsa WHERE provider='VR'");
if($dService == TRUE ) {
    $_SESSION['alert'] = ['success','Success!','Hapus Layanan Vip Reseller Berhasil | create by LynchStore'];
    exit(header('location: /admin/setting/provider'));
} else {
    $_SESSION['alert'] = ['danger','Failed!','Hapus Layanan Reseller Gagal | create by LynchStore'];
    exit(header('location: /admin/setting/provider'));
}
?>