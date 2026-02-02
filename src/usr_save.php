<?php
//---ここから--実行権限チェック---
if (!isset($_SESSION['usertype_id'])) {
  die('<h3>エラー：この機能はログインしないと利用できません</h3>');
}
//---ここまで--実行権限チェック---
require_once('db_inc.php');
if (isset($_POST['act'])) {
  $user_id = $_POST['user_id'];
  $act = $_POST['act'];
  $usertype_id = $_POST['usertype_id'];
  $user_name = $_POST['user_name'];
  $user_nickname = $_POST['user_nickname'];
  // 新規ユーザ・既存ユーザの確認
  $sql = "SELECT * FROM t_user WHERE user_id= '{$user_id}'";
  $rs = $conn->query($sql);
  if (!$rs)
    die('エラー: ' . $conn->error);
  $rows = $rs->fetch_assoc();
  if ($rows) { // 既存ユーザ
    $user_pass = $_POST['pass'];
    if ($user_pass != '1' and $user_pass != '2') { // ユーザIDが被っていないかを確認
      // 現在のパスワードの確認
      $sql = "SELECT * FROM t_user WHERE user_id= '{$user_id}'  AND password='{$user_pass}'";
      $rs = $conn->query($sql);
      if (!$rs)
        die('エラー: ' . $conn->error);
      $row = $rs->fetch_assoc();
      if ($row) {
        if ($_POST['pass1'] === $_POST['pass2'] && $_POST['pass1'] == '') { // 現在のパスワードのみ
          $sql = "UPDATE t_user SET user_nickname='{$user_nickname}',  user_name='{$user_name}', usertype_id='{$usertype_id}' WHERE user_id='{$user_id}'";
          //echo $sql;
          $conn->query($sql);
          echo '<h3>アカウントが更新されました</h3>';
          $_SESSION['user_nickname'] = $user_nickname;
          //リダイレクトOK
          echo '<meta http-equiv="refresh" content="3;?do=mypage">';
          echo '3秒後に移動します。移動しない場合は<a href="?do=mypage">こちら</a>をクリックしてください。';
        } else if ($_POST['pass1'] === $_POST['pass2']) { // パスワードも変更
          $upass = $_POST['pass1']; //パスワード
          $sql = "UPDATE t_user SET user_nickname='{$user_nickname}', password='{$upass}', user_name='{$user_name}', usertype_id='{$usertype_id}' WHERE user_id='{$user_id}'";
          //echo $sql;
          $conn->query($sql);
          echo '<h3>アカウントが更新されました</h3>';
          //リダイレクトOK
          echo '<meta http-equiv="refresh" content="3;?do=mypage">';
          echo '3秒後に移動します。移動しない場合は<a href="?do=mypage">こちら</a>をクリックしてください。';
        } else {
          echo '<h3>エラー：パスワードが一致しません</h3>';
        }
      } else {
        echo '<h3>エラー：パスワードが一致しません</h3>';

      }
    } else if ($user_pass != '1') {
      $sql = "UPDATE t_user SET user_name='{$user_name}', usertype_id='{$usertype_id}' WHERE user_id='{$user_id}'";
      $conn->query($sql);
      echo '<h3>アカウントが更新されました</h3>';
      //リダイレクトOK
      echo '<meta http-equiv="refresh" content="3;?do=usr_list">';
      echo '3秒後に移動します。移動しない場合は<a href="?do=usr_list">こちら</a>をクリックしてください。';
    } else {
      echo '<h3>エラー：このユーザIDはすでに使用されています。</h3>';
    }
  } else { // 新規ユーザ
    if ($_POST['pass1'] === $_POST['pass2']) {
      if ($_POST['pass1'] != '') {
        $upass = $_POST['pass1']; //パスワード
        if (!empty($_POST['user_name']) && !empty($_POST['user_id']) && !empty($_POST['user_nickname'])) {
          $sql = "INSERT INTO t_user(user_id,user_nickname,password,user_name,usertype_id) VALUES ('{$user_id}','{$user_nickname}','{$upass}','{$user_name}','{$usertype_id}')";
          //echo $sql;
          $conn->query($sql);
          echo '<h3>新規アカウントが登録されました</h3>';
          //リダイレクトOK
          echo '<meta http-equiv="refresh" content="3;?do=usr_list">';
          echo '3秒後に移動します。移動しない場合は<a href="?do=usr_list">こちら</a>をクリックしてください。';
        } else {
          echo '<h3>入力されていない部分があります</h3>';
        }
      } else {
        echo '<h3>パスワードを設定してください。</h3>';
      }
    } else {
      echo '<h3>パスワードが一致しません</h3>';
    }
  }
}
