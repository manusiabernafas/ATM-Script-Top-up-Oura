<?php
define("BASEPATH", __DIR__.'/system/');

$_CONFIG = [
	'db' => [ 
		'host' => 'localhost', 
		'username' => 'tridisos_subxios', 
		'password' => 'tridisos_subxios', 
		'name' => 'tridisos_subxios' 
	],
];
require_once BASEPATH.'core.php';
require_once BASEPATH.'helpers/db.php';
require 'lynchstore/cron/status.php';
require 'lynchstore/lib/phpqrcode/qrlib.php';
require 'lynchstore/lib/smileone.php';
require 'lynchstore/lib/Xendit.php';
$_CONFIG = array_merge($_CONFIG, [
    'web' => [ 
		'environment' => 'production', 
		'url' => 'https://xios.triwdv.id/', 
		'assets' => 'https://xios.triwdv.id/assets', 
		'title' => opt_get('dGl0bGVfd2Vi'), 
        'title_web' => opt_get('dGl0bGU='), 
		'description' => opt_get('ZGVzY3JpcHRpb24='), 
		'keywords' => opt_get('a2V5d29yZHM='), 
		'author' => opt_get('YXV0aG9y'), 
		'timezone' => 'Asia/Jakarta'
		],
]);
if(preg_match('#Mozilla/4.05 [fr] (Win98; I)#',$user_agent)
    || preg_match('/Java1.1.4/si',$user_agent)
    || preg_match('/MS FrontPage Express/si',$user_agent)
    || preg_match('/HTTrack/si',$user_agent)
    || preg_match('/IDentity/si',$user_agent)
    || preg_match('/HyperBrowser/si',$user_agent)
    || preg_match('/Lynx/si',$user_agent)
) die('LS Groups');