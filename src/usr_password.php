<h2>パスワードリセット</h2>
<form action="?do=usr_password" method="post">
</form>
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
  $usertype_id = $_GET['usertype_id'];
  echo '<h3>' . $user_name . 'のパスワード初期パスワードにリセットしますか?</h3></br>';
  echo '<a class="btn btn-outline-primary" href="?do=usr_password&user_id2=' . $user_id . '&usertype_id2=' . $usertype_id . '" role="button">リセットする</a> | <a class="btn btn-outline-danger" href="?do=usr_add&user_id=' . $user_id . '" role="button">リセットしない</a>';
} else if (isset($_GET['user_id2'])) {
  $user_id = $_GET['user_id2'];
  $usertype_id = $_GET['usertype_id2'];
  if ($usertype_id == '0') { // 社員
    $sql = "UPDATE t_user SET password='asdfghjkl' WHERE  user_id='{$user_id}'";
  } else { // 管理者
    $sql = "UPDATE t_user SET password='qwertyuiop' WHERE  user_id='{$user_id}'";
  }
  $conn->query($sql);
  header('Location:?do=usr_add&user_id=' . $user_id);
} else {
  echo '<h2>パスワードを変更するユーザIDは与えられていません</h2>';
}
?>
<?php
require_once('db_inc.php');
?>