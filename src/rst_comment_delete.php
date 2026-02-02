<?php
// //---ここから--実行権限チェック---
// if (!isset($_SESSION['usertype_id'])){
//   die ('<h3>エラー：この機能はログインしないと利用できません</h3>');
// }elseif($_SESSION['usertype_id'] != 1 ){
//   die ('<h3>エラー：この機能は管理者でないと利用できません</h3>');
// }
// //---ここまで--実行権限チェック---


require_once('db_inc.php');
$user_id = $_SESSION['user_id'];

if (isset($_POST['act'])) {
  $act = $_POST['act'];
  $rst_id = $_GET['rst_id'];
  $review_id = $_GET['review_id'];
  $sql = "DELETE FROM t_review WHERE review_id='{$review_id}'";
  $rs = $conn->query($sql);
  if ($conn->errno) {
    echo 'エラー：' . $conn->error;
  } else {
    echo '<h3>レビューが削除されました</h3>';
    // $lを確認してから使用する
    $l = isset($_GET['m']) ? $_GET['m'] : '';

    // リダイレクト先のURLを生成
    $redirect_url = '?do=rst_detail&rst_id=' . $rst_id . '&m=' . $l;

    // ページ自動遷移のHTMLタグを出力
    echo '<meta http-equiv="refresh" content="3;url=' . $redirect_url . '">';

    // リダイレクト先に移動するメッセージを表示
    echo '3秒後に移動します。移動しない場合は<a href="' . $redirect_url . '">こちら</a>をクリックしてください。';
  }
} else {
  echo '削除できませんでした。';
}
?>