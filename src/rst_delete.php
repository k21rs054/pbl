<h3>店舗削除</h3>
<?php
//---ここから--実行権限チェック---
if (!isset($_SESSION['usertype_id'])) {
  die('<h3>エラー：この機能はログインしないと利用できません</h3>');
}
//---ここまで--実行権限チェック---
//////////////////////////////////////////////////////////////
require_once('db_inc.php');
if (isset($_GET['rst_id'])) {
  $rst_id = $_GET['rst_id'];
  $rst_name = $_GET['rst_name'];
  echo '<h2>' . $rst_name . 'を本当に削除しますか?</h2>';
  if ($_GET['m'] == 'l') {
    echo '<a class="btn btn-outline-primary" href="?do=rst_list" role="button">取消</a>';
  } else {
    echo '<a class="btn btn-outline-primary" href="?do=mypage" role="button">取消</a>';
  }
  echo '| <a class="btn btn-outline-danger" href="?do=rst_delete&rst_id2=' . $rst_id . '" role="button">削除</a>';
} else if (isset($_GET['rst_id2'])) {
  $rst_id = $_GET['rst_id2'];
  $sql_info = "DELETE FROM t_rstinfo WHERE rst_id='{$rst_id}'";
  $conn->query($sql_info);
  $sql_genre = "DELETE FROM t_genre WHERE rst_id='{$rst_id}'";
  $conn->query($sql_genre);
  $sql_holiday = "DELETE FROM t_holiday WHERE rst_id='{$rst_id}'";
  $conn->query($sql_holiday);
  $sql_itta = "DELETE FROM t_itta WHERE rst_id='{$rst_id}'";
  $conn->query($sql_itta);
  $sql_favorite = "DELETE FROM t_favorite WHERE rst_id='{$rst_id}'";
  $conn->query($sql_favorite);
  $sql_review = "DELETE FROM t_review WHERE rst_id='{$rst_id}'";
  $conn->query($sql_review);
  header('Location:?do=rst_list');
} else {
  echo '<h2>削除するユーザIDは与えられていません</h2>';
  echo '<a href="?do=usr_list">戻る</a>';
}
