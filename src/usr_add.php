<?php
require_once('db_inc.php');
$codes = array('0' => '社員', '1' => '管理者');
$usertype_ids = $_SESSION['usertype_id'];
$user_ids = $_SESSION['user_id'];
// 変数の初期化。新規登録か編集かにより異なる。
$act = 'insert'; // 新規登録の場合
$user_id = $user_nickname = $user_name = '';
$usertype_id = 0;
if (isset($_GET['user_id'])) { //既存アカウントを編集する場合
  $user_id = $_GET['user_id'];
  // 既存アカウントの情報を検索するSQL文
  $sql = "SELECT * FROM t_user WHERE user_id='{$user_id}'";
  // データベースへ問合せのSQL($sql)を実行する・・・
  $rs = $conn->query($sql);
  ;
  if (!$rs)
    die('エラー: ' . $conn->error);

  //問合せ結果を取得し、それぞれの変数に代入しておく
  $row = $rs->fetch_assoc();
  if ($row) { // 既存アカウントを編集するために、変数に代入
    $act = 'update';
    $user_name = $row['user_name'];
    $user_nickname = $row['user_nickname'];
    $usertype_id = $row['usertype_id'];
  }
}
?>
<h2>アカウント登録・編集</h2>
<form action="?do=usr_save" method="post">
  <input type="hidden" name="act" value="<?php echo $act; ?>">
  <table class="table table-hover">
    <tr>
      <td>ユーザID : </td>
      <td>
        <?php
        if ($act == 'insert') {
          echo '<input type="text" name="user_id" class="form-control">'; //テキストボックス
        } else {
          echo '<input type="hidden" name="user_id" value="' . $user_id . '">'; //非表示送信
          echo "<b>$user_id</b>";
        }
        ?>
      </td>
    </tr>
    <?php
    //氏名（管理者）
    if ($usertype_ids == '1') {
      echo '<tr><td>氏 名：</td><td>';
      echo '<input type="text" name="user_name"  value="' . $user_name . '" class="form-control">';
      echo '</td></tr>';
    } else {
      echo '<input type="hidden" name="user_name" value="' . $user_name . '">'; //非表示送信
    }

    //パスワード設定・ニックネーム変更（社員・管理者）
    if ($usertype_ids == '0' or ($usertype_id == '1' and $user_ids == $user_id) or $act == 'insert') {
      echo '<tr><td width="40%">ニックネーム：</td><td>';
      echo '<input type="text" name="user_nickname"  value="' . $user_nickname . '" class="form-control">';
      echo '</td></tr>';
      if ($act == 'update') {
        echo '<tr><td>現在のパスワード</td><td>';
        echo '<input type="password" name="pass" class="form-control">';
        echo '</td></tr>';
      } else {
        echo '<input type="hidden" name="pass" value="1">'; //非表示送信
      }
      echo '<tr><td>新しいパスワード</td><td>';
      echo '<input type="password" name="pass1" class="form-control" minlength="4" maxlength="128">';
      echo '</td></tr>';
      echo '<tr><td>新しいパスワード（再入力）：</td><td>';
      echo '<input type="password" name="pass2" class="form-control" minlength="4" maxlength="128">';
      echo '</td></tr>';
    } else {
      echo '<input type="hidden" name="user_nickname" value="' . $user_nickname . '">'; //非表示送信
      echo '<input type="hidden" name="pass" value="2">'; //非表示送信
    }

    //ユーザ種別変更（管理者）
    if ($usertype_ids == '1') {
      echo '<tr><td>ユーザ種別</td><td>';
      foreach ($codes as $key => $value) {
        if ($key == $usertype_id) {
          echo '<input type="radio" name="usertype_id" value="' . $key . '" checked>' . $value;
        } else {
          echo '<input type="radio" name="usertype_id" value="' . $key . '">' . $value;
        }
      }
      echo '</td></tr>';
    } else {
      echo '<input type="hidden" name="usertype_id" value="' . $usertype_id . '">'; //非表示送信
    }
    ?>
  </table>
  <?php
  // echo '<a class="btn btn-outline-danger" href="?do=mypage" role="button">取消</a> | <a class="btn btn-outline-primary" href="?do=usr_list" role="button">登録</a>';//ここの削除は後ほど登録の挙動に変更
  if ($usertype_ids == '0' or ($usertype_ids == '1' and $act == 'update' and $user_ids == $user_id)) {
    echo '<a class="btn btn-outline-danger" href="?do=mypage" role="button">取消</a>';
  } else {
    echo '<a class="btn btn-outline-danger" href="?do=usr_list" role="button">取消</a>';
  }
  ?>
  <!-- <input class="btn btn-outline-danger" type="reset" value="取消"> -->
  <a> | </a><input class="btn btn-outline-primary" type="submit" value="登録">
</form>
<br>
<?php
//パスワードリセット（管理者）
if ($usertype_ids == '1' and $act == 'update') {
  echo '<a class="btn btn-outline-primary" href="?do=usr_password&user_id=' . $user_id . '&user_name=' . $user_name . '&usertype_id=' . $usertype_id . '">パスワードリセット</a>';
}
?>