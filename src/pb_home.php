<?php
require_once('db_inc.php');

$where = '1';
//---ここから--実行権限チェック---
if (!isset($_SESSION['user_id'])){
    include('sys_login.php');
    die ('');
 }
//---ここまで--実行権限チェック---
include('rst_list.php');

?>