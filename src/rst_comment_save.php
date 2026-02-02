<?php
require_once('db_inc.php');
$user_id = $_SESSION['user_id'];

if (isset($_POST['act'])) {
  $act = $_POST['act'];
  $eval_point = $_POST['eval_point'];
  $review_comment = $_POST['review_comment'];
  $rst_id = $_GET['rst_id'];

  if ($act == 'update') { // 新規・編集($act)による場合分けでSQL文を作成
    // $sql = "UPDATE tbl_wish SET pid={$pid},reason='{$reason}',updated_at=now() WHERE sid='{$sid}'";
    $sql = "UPDATE t_review SET eval_point={$eval_point},review_comment='{$review_comment}',rst_id='{$rst_id}',user_id='{$user_id}' WHERE user_id='{$user_id}' AND rst_id='{$rst_id}'";
  } else {
    //  $sql="INSERT INTO tbl_wish VALUES('{$sid}',{$pid},'{$reason}',now())";
    $sql = "INSERT INTO t_review VALUES('','{$eval_point}','{$review_comment}','{$rst_id}','{$user_id}')";
  }
  // データベースへ問合せのSQL($sql)を実行する
  // 「登録完了」メッセージを表示
  $rs = $conn->query($sql);
  if ($conn->errno) {
    echo 'エラー：' . $conn->error;
  } else {
    echo '<h3>レビューが更新されました</h3>';

    // $lを確認してから使用する
    $l = isset($_GET['m']) ? $_GET['m'] : '';

    // リダイレクト先のURLを生成
    $redirect_url = '?do=rst_detail&rst_id=' . $rst_id . '&m=' . $l;

    // ページ自動遷移のHTMLタグを出力
    echo '<meta http-equiv="refresh" content="3;url=' . $redirect_url . '">';

    // リダイレクト先に移動するメッセージを表示
    echo '3秒後に移動します。移動しない場合は<a href="' . $redirect_url . '">こちら</a>をクリックしてください。';

    // // リダイレクト
    // header('refresh:3;url=' . $redirect_url);
    // exit;
  }
} else {
  echo '送信できませんでした。';
}
?>