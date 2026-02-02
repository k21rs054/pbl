<h3>店舗詳細</h3>
<?php
//---ここから--実行権限チェック---
if (!isset($_SESSION['user_id'])) {
  die('<h3>エラー：この機能はログインしないと利用できません</h3>');
}
//---ここまで--実行権限チェック---
$walkingtimes = array('0' => '~4分59秒以内', '1' => '5~9分59秒', '2' => '10~14分59秒', '3' => '15~19分59秒', '4' => '20分~');
$budgets = array('0' => '~499円以内', '1' => '500円~999円以内', '2' => '1000円~1499円以内', '3' => '1500円~1999円以内', '4' => '2000円~');

require_once('db_inc.php');
$rst_id = $_GET['rst_id'];
$user_id = $_SESSION['user_id'];
$usertype_id = $_SESSION['usertype_id'];
// 詳細を検索するSQL文
$sql = "SELECT * FROM t_rstinfo NATURAL JOIN t_genre NATURAL JOIN t_holiday WHERE rst_id='{$rst_id}'";
//データベースへ問合せのSQL文($sql)を実行する・・・
$rs = $conn->query($sql);
if (!$rs)
  die('エラー: ' . $conn->error);

// 問合せ結果を出力する
$row = $rs->fetch_assoc();
if ($row) {
  $rst_id = $row['rst_id'];
  $rst_name = $row['rst_name'];
  $m = $_GET['m'];
  if ($m == 'l') {
    echo '<a class="btn btn-outline-secondary" href="?do=rst_list" role="button">戻る</a><br>';
  } else {
    echo '<a class="btn btn-outline-secondary" href="?do=mypage" role="button">戻る</a><br>';
  }
  // echo '<a class="btn btn-outline-secondary" href="#" onclick="history.back(); return false;" role="button">&lt;戻る&#40;JSで書いてるんで変更必須&#41;</a><br>';
  if ($row['user_id'] == $user_id or $usertype_id == '1') {
    echo '<div style="text-align: right"><a class="btn btn-secondary" href="?do=rst_add&rst_id=' . $rst_id . '&m=' . $m . '" role="button">編集</a>&emsp;';
    echo '<a class="btn btn-danger" href="?do=rst_delete&rst_id=' . $rst_id . '&rst_name=' . $rst_name . '&m=' . $m . '" role="button">削除</a></div><br>';
  }

  echo '<div class="container">';
  echo '<div class="row">';
  echo '<div class="col-md-3">';
  $imagePath = "C:/xampp82/htdocs/pbl2023/{$row['photo_path']}";//納品用
  // $imagePath = "C:/xampp/htdocs/PBL_web1/{$row['photo_path']}";
  //$imagePath = "C:/xampp82/htdocs/PBL_web1/{$row['photo_path']}";//xampp82の人はこちらを有効化

  if (file_exists($imagePath)) {
    $imageWidth = 200; // 任意の横幅に変更
    // echo '<img src="/PBL_web1/' . $row['photo_path'] . '" width="' . $imageWidth . '" alt="画像が登録されていません">';
    echo '<img src="/pbl2023/' . $row['photo_path'] . '" class="img-fluid" alt="画像が登録されていません">';
  } else {
    echo '画像が見つかりません';
  }
  echo '</div>';


  echo '<div class="col-md-9">';
  echo '<h4>店舗名 : ' . $row['rst_name'] . '</h4>'; //リンク（店舗情報詳細参照画面）にする必要あり
  echo '住所 : ' . $row['rst_address'] . '<br>';
  // データベースから取得した時刻
  $databaseTime_s = $row['start_time'];
  $databaseTime_e = $row['end_time'];
  // DateTimeオブジェクトを作成して時刻をパース
  $dateTime_s = DateTime::createFromFormat('H:i:s', $databaseTime_s);
  $dateTime_e = DateTime::createFromFormat('H:i:s', $databaseTime_e);
  // フォーマットを変更して表示
  $start_time = $dateTime_s->format('H:i');
  $end_time = $dateTime_e->format('H:i');
  echo '営業時間 : ' . $start_time . ' ~ ' . $end_time . '<br>';
  echo '店休日 : ';
  if ($row['hol_mon'] == '1') {
    echo '月曜日 ';
  }
  if ($row['hol_tue'] == '1') {
    echo '火曜日 ';
  }
  if ($row['hol_wed'] == '1') {
    echo '水曜日 ';
  }
  if ($row['hol_thu'] == '1') {
    echo '木曜日 ';
  }
  if ($row['hol_fri'] == '1') {
    echo '金曜日 ';
  }
  if ($row['hol_sat'] == '1') {
    echo '土曜日 ';
  }
  if ($row['hol_sun'] == '1') {
    echo '日曜日 ';
  }
  if ($row['hol_irregular'] == '1') {
    echo '不定休';
  }
  echo '<br>';
  echo '会社からの時間（徒歩） : ' . $walkingtimes[$row['walkingtime']] . '&emsp;';
  if ($row['budget'] != null) {
    echo '予算 : ' . $budgets[$row['budget']] . '<br>';
  } else {
    echo '予算は設定されていません。<br>';
  }
  echo 'ジャンル : ';
  if ($row['gnr_noodle'] == '1') {
    echo '麺類 ';
  }
  if ($row['gnr_meat'] == '1') {
    echo '肉 ';
  }
  if ($row['gnr_seafood'] == '1') {
    echo '海鮮 ';
  }
  if ($row['gnr_chinese'] == '1') {
    echo '中華 ';
  }
  if ($row['gnr_japanese'] == '1') {
    echo '日本食 ';
  }
  if ($row['gnr_italian'] == '1') {
    echo 'イタリアン ';
  }
  if ($row['gnr_french'] == '1') {
    echo 'フレンチ ';
  }
  if ($row['gnr_asian'] == '1') {
    echo 'アジアン ';
  }
  if ($row['gnr_western'] == '1') {
    echo '洋食 ';
  }
  if ($row['gnr_curry'] == '1') {
    echo 'カレー ';
  }
  if ($row['gnr_bread'] == '1') {
    echo 'パン ';
  }
  if ($row['gnr_sweets'] == '1') {
    echo 'スイーツ ';
  }
  if ($row['gnr_fastfood'] == '1') {
    echo 'ファストフード ';
  }
  if ($row['gnr_other'] == '1') {
    echo 'その他';
  }
  echo '<br>';
  //-----星の表示-----
  $sqls = "SELECT AVG(`eval_point`) AS avg FROM `t_review` WHERE rst_id='{$rst_id}'";
  $rss = $conn->query($sqls);
  $dat = mysqli_fetch_assoc($rss);
  if ($dat['avg'] != 0) {
    $count = 0;
    echo '<span style="color: #FFCC00">';
    while ($dat['avg'] > $count) {
      echo '★';
      $count++;
    }
    while ($count < 5) {
      echo '☆';
      $count++;
    }
    echo '</span> ' . number_format($dat['avg'], 1); // 1は小数点以下の桁数を指定する部分です
    //echo '</span> ' . $dat['avg'];
  } else {
    echo '未登録です。';
  }
  echo '</div>';
  echo '</div>';
  echo '</div>';
  // echo '<div class="text-end">';
  require_once('rst_itta.php');
  // echo '</td><td>';
  require_once('rst_favor.php');
  echo '<hr>';
  require_once('rst_comment.php');
} else {
  echo 'この店舗は存在しません！';
}

?>