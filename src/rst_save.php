<?php
//---ここから--実行権限チェック---
if (!isset($_SESSION['usertype_id'])) {
  die('<h3>エラー：この機能はログインしないと利用できません</h3>');
}
//---ここまで--実行権限チェック---
require_once('db_inc.php');
$act = $_POST['act'];
$rst_id = $_POST['rst_id'];
// ----- 店休日 -----
if (isset($_POST['mon'])) {
  $mon = $_POST['mon'];
} else {
  $mon = "0";
}
if (isset($_POST['tue'])) {
  $tue = $_POST['tue'];
} else {
  $tue = "0";
}
if (isset($_POST['wed'])) {
  $wed = $_POST['wed'];
} else {
  $wed = "0";
}
if (isset($_POST['thu'])) {
  $thu = $_POST['thu'];
} else {
  $thu = "0";
}
if (isset($_POST['fri'])) {
  $fri = $_POST['fri'];
} else {
  $fri = "0";
}
if (isset($_POST['sat'])) {
  $sat = $_POST['sat'];
} else {
  $sat = "0";
}
if (isset($_POST['sun'])) {
  $sun = $_POST['sun'];
} else {
  $sun = "0";
}
if (isset($_POST['irregular'])) {
  $irregular = $_POST['irregular'];
} else {
  $irregular = "0";
}
// ----- ジャンル -----
if (isset($_POST['noodle'])) {
  $noodle = $_POST['noodle'];
} else {
  $noodle = "0";
}
if (isset($_POST['meat'])) {
  $meat = $_POST['meat'];
} else {
  $meat = "0";
}
if (isset($_POST['seafood'])) {
  $seafood = $_POST['seafood'];
} else {
  $seafood = "0";
}
if (isset($_POST['chinese'])) {
  $chinese = $_POST['chinese'];
} else {
  $chinese = "0";
}
if (isset($_POST['japanese'])) {
  $japanese = $_POST['japanese'];
} else {
  $japanese = "0";
}
if (isset($_POST['italian'])) {
  $italian = $_POST['italian'];
} else {
  $italian = "0";
}
if (isset($_POST['french'])) {
  $french = $_POST['french'];
} else {
  $french = "0";
}
if (isset($_POST['asian'])) {
  $asian = $_POST['asian'];
} else {
  $asian = "0";
}
if (isset($_POST['western'])) {
  $western = $_POST['western'];
} else {
  $western = "0";
}
if (isset($_POST['curry'])) {
  $curry = $_POST['curry'];
} else {
  $curry = "0";
}
if (isset($_POST['bread'])) {
  $bread = $_POST['bread'];
} else {
  $bread = "0";
}
if (isset($_POST['sweets'])) {
  $sweets = $_POST['sweets'];
} else {
  $sweets = "0";
}
if (isset($_POST['fastfood'])) {
  $fastfood = $_POST['fastfood'];
} else {
  $fastfood = "0";
}
if (isset($_POST['other'])) {
  $other = $_POST['other'];
} else {
  $other = "0";
}
$rst_name = $_POST['rst_name']; // 店舗名
$rst_address = $_POST['rst_address']; // 住所
$start_time = $_POST['start_time']; // 開始時間
$end_time = $_POST['end_time']; // 終了時間
$user_id = $_SESSION['user_id']; // 登録ユーザ検索
$walkingtime = $_POST['walkingtime']; // 徒歩時間
$budget = $_POST['budget']; // 予算
//$photo_path = $_POST['photo_path'];

// 画像がアップロードされているかを確認
if (!empty($_FILES['photo_pass']['name'])) {
  $targetDirectory = 'C:/xampp82/htdocs/pbl2023/img/';//納品用
  // $targetDirectory = 'C:/xampp/htdocs/PBL_web1/img/';  // 写真を保存するフォルダのパス
  //$targetDirectory = 'C:/xampp82/htdocs/PBL_web1/img/';  // 写真を保存するフォルダのパス xampp82の人はこちらを有効化
  $targetFileName = $targetDirectory . basename($_FILES['photo_pass']['name']);
  $imageFileType = strtolower(pathinfo($targetFileName, PATHINFO_EXTENSION));

  // 写真の拡張子が jpg または jpeg であるかを確認
  if ($imageFileType == 'jpg' || $imageFileType == 'jpeg') {
    // アップロードされたファイルを指定のフォルダに移動
    if (move_uploaded_file($_FILES['photo_pass']['tmp_name'], $targetFileName)) {
      // アップロード成功時の処理
      $photo_path = 'img/' . basename($_FILES['photo_pass']['name']);
      //echo '写真のアップロードが成功しました。';
    } else {
      echo '写真のアップロードに失敗しました。';
    }
  } else {
    echo '写真の形式は jpg または jpeg にしてください。';
  }
}

//新規作成する場合
// t_rstinfo

if (!empty($rst_name) && !empty($rst_address) && !empty($start_time) && !empty($end_time) && !empty($photo_path)) {
  $sql_info = "INSERT INTO t_rstinfo(rst_name,rst_address,start_time,end_time,user_id,walkingtime,budget,photo_path) 
    VALUES ('{$rst_name}','{$rst_address}','{$start_time}','{$end_time}','{$user_id}','{$walkingtime}','{$budget}','{$photo_path}')";
  if ($act == 'update') {  //編集する場合
    $sql_info = "UPDATE t_rstinfo SET rst_name='{$rst_name}', rst_address='{$rst_address}', start_time='{$start_time}', end_time='{$end_time}', user_id='{$user_id}', walkingtime='{$walkingtime}', budget='{$budget}', photo_path='{$photo_path}' WHERE rst_id='{$rst_id}'";
  }
  $conn->multi_query($sql_info);
  // t_holiday
  $sql_holiday = "INSERT INTO t_holiday(hol_mon,hol_tue,hol_wed,hol_thu,hol_fri,hol_sat,hol_sun,hol_irregular) 
    VALUES ('{$mon}','{$tue}','{$wed}','{$thu}','{$fri}','{$sat}','{$sun}','{$irregular}')";
  if ($act == 'update') {  //編集する場合
    $sql_holiday = "UPDATE t_holiday SET hol_mon='{$mon}', hol_tue='{$tue}', hol_wed='{$wed}', hol_thu='{$thu}', hol_fri='{$fri}', hol_sat='{$sat}', hol_sun='{$sun}', hol_irregular='{$irregular}' WHERE rst_id='{$rst_id}'";
  }
  $conn->multi_query($sql_holiday);
  // t_genre
  $sql_genre = "INSERT INTO t_genre(gnr_noodle,gnr_meat,gnr_seafood,gnr_chinese,gnr_japanese,gnr_italian,gnr_french,gnr_asian,gnr_western,gnr_curry,gnr_bread,gnr_sweets,gnr_fastfood,gnr_other) 
    VALUES ('{$noodle}','{$meat}','{$seafood}','{$chinese}','{$japanese}','{$italian}','{$french}','{$asian}','{$western}','{$curry}','{$bread}','{$sweets}','{$fastfood}','{$other}')";
  if ($act == 'update') {  //編集する場合
    $sql_genre = "UPDATE t_genre SET gnr_noodle='{$noodle}', gnr_meat='{$meat}', gnr_seafood='{$seafood}', gnr_chinese='{$chinese}', gnr_japanese='{$japanese}', gnr_italian='{$italian}', gnr_french='{$french}', gnr_asian='{$asian}', gnr_western='{$western}', gnr_curry='{$curry}', gnr_bread='{$bread}', gnr_sweets='{$sweets}', gnr_fastfood='{$fastfood}', gnr_other='{$other}' WHERE rst_id='{$rst_id}'";
  }
  $conn->multi_query($sql_genre);
  echo '<h3>店舗が更新されました</h3>';
  echo '<meta http-equiv="refresh" content="3;?do=rst_list">';
  echo '3秒後に移動します。移動しない場合は<a href="?do=rst_list">こちら</a>をクリックしてください。';
} else {
  echo '<h3>未入力の箇所があります</h3>';
}
