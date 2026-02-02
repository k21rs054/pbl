<?php
//---ここから--実行権限チェック---
if (!isset($_SESSION['usertype_id'])) {
  die('<h3>エラー：この機能はログインしないと利用できません</h3>');
} elseif ($_SESSION['usertype_id'] != 1) {
  die('<h3>エラー：この機能は管理者でないと利用できません</h3>');
}
//---ここまで--実行権限チェック---
require_once('db_inc.php');
if (isset($_GET['user_id'])) {
  $user_id = $_GET['user_id'];
  $user_name = $_GET['user_name'];
  echo '<h2>' . $user_name . 'を本当に削除しますか?</h2></br>';
  echo '<a class="btn btn-outline-primary" href="?do=usr_list" role="button">取消</a> | <a class="btn btn-outline-danger" href="?do=usr_delete&user_id2=' . $user_id . '" role="button">削除</a>';
} else if (isset($_GET['user_id2'])) {
  $user_id = $_GET['user_id2'];
  $sql_user = "DELETE FROM t_user WHERE user_id='{$user_id}'";
  $conn->query($sql_user);
  $sql_favorite = "DELETE FROM t_favorite WHERE user_id='{$user_id}'";
  $conn->query($sql_favorite);
  $sql_itta = "DELETE FROM t_itta WHERE user_id='{$user_id}'";
  $conn->query($sql_itta);
  $sql_review = "DELETE FROM t_review WHERE user_id='{$user_id}'";
  $conn->query($sql_review);
  $sql_rstinfo = "UPDATE t_rstinfo SET user_id='staff_01' WHERE user_id='{$user_id}'";
  $conn->query($sql_rstinfo);
  header('Location:?do=usr_list');
} else {
  echo '<h2>削除するユーザIDは与えられていません</h2>';
  echo '<a href="?do=usr_list">戻る</a>';
}
