<?php
require_once '../../config.php';
$dService = mysqli_query($db, "DELETE FROM layanan_pulsa WHERE provider='MP'");
if($dService == TRUE ) {
    $_SESSION['alert'] = ['success','Success!','Hapus Layanan Medan Pedia Berhasil | create by LynchStore'];
    exit(header('location: /admin/setting/provider'));
} else {
    $_SESSION['alert'] = ['danger','Failed!','Hapus Layanan Medan Pedia Gagal | create by LynchStore'];
    exit(header('location: /admin/setting/provider'));
}
?>