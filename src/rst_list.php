<h2>店舗一覧</h2>
<table>
  <tr>
    <?php
    //---ここから--実行権限チェック---
    if (!isset($_SESSION['usertype_id'])) {
      die('<h3>エラー：この機能はログインしないと利用できません</h3>');
    }
    //---ここまで--実行権限チェック---
    
    require_once('db_inc.php');
    $where = '1';

    $holidays = array('0' => '月曜日', '1' => '火曜日', '2' => '水曜日', '3' => '木曜日', '4' => '金曜日', '5' => '土曜日', '6' => '日曜日', '7' => '不定休');
    $walkingtimes = array('0' => '~4分59秒以内', '1' => '5~9分59秒', '2' => '10~14分59秒', '3' => '15~19分59秒', '4' => '20分~');
    $budgets = array('0' => '~499円以内', '1' => '500円~999円以内', '2' => '1000円~1499円以内', '3' => '1500円~1999円以内', '4' => '2000円~');
    $genres = array('0' => '麺類', '1' => '肉', '2' => '海鮮', '3' => '中華', '4' => '日本食', '5' => 'イタリアン', '6' => 'フレンチ', '7' => 'アジアン', '8' => '洋食', '9' => 'カレー', '10' => 'パン', '11' => 'スイーツ', '12' => 'ファストフード', '13' => 'その他');
    $rst_name = $rst_address = $start_time = $end_time = '';
    //$a = isset($_POST['rst_ids']);
// $sort = '0';
// echo "a".$sort;
    $sort = 'rst_id';
    $sql = "SELECT * FROM t_rstinfo NATURAL JOIN t_genre NATURAL JOIN t_holiday WHERE $where ORDER BY $sort";
    echo '<div style="text-align: right"><a class="btn btn-secondary" href="?do=rst_add" role="button">+登録</a></div>';
    include('rst_search_list.php');
    echo '<hr>';
    //架空の店舗ID（1～3）を使って一覧を作っている
//実際の店舗情報は、DBから検索したものを使ってください
//DBからデータを検索し、while文で複数の店舗の情報を一つずつ受けとり、画像とどもに表示する
    
    //---------絞り込み機能----------------------
//左右分割画面表示　左側
// echo '<div id="content">';
// echo '<div id="sublist">';
    echo '<div class="container">';
    echo '<div class="row">';
    echo '<div class="col-md-2">'; // 一定のサイズで上下に分割
    include('rst_filter_list.php');
    echo '</div>';
    // echo '</div>';
    
    //左右分割画面表示　右側
// echo '<div id="main">';
//---------絞り込み機能----------------------
    
    //define('MAX_ROWS', 5);// 1ページあたりの店舗の表示数
    
    $rs = $conn->query($sql);
    $num_rows = mysqli_num_rows($rs);
    //$max_page = ceil($num_rows/ MAX_ROWS);
    if ($num_rows != 0) {
      //表示したいページの番号、行番号を求める
      $page = isset($_GET['p']) ? $_GET['p'] : 1;
      if ($page < 1)
        $page = 1; //無効なページ番号を回避
      // if ($page > $max_page) $page = $max_page;
      // $offset = ($page - 1)  * MAX_ROWS;
    
      //指定ページの結果を取り出す
      //$sql .= ' LIMIT ' . MAX_ROWS . ' OFFSET ' . $offset;
    }
    if (!$rs)
      die('エラー: ' . $conn->error);
    echo '<div class="col-md-10">'; // 一定のサイズで上下に分割
//店舗一覧を表示
//テーブルにする予定です
    $rs = $conn->query($sql);
    echo '<div class="row">';
    while ($row = $rs->fetch_assoc()) {
      $rst_id = $row['rst_id'];
      echo '<div class="col-md-3">';
      $imagePath = "C:/xampp82/htdocs/pbl2023/{$row['photo_path']}";//納品用
      // $imagePath = "C:/xampp/htdocs/PBL_web1/{$row['photo_path']}";
      // $imagePath = "C:/xampp82/htdocs/PBL_web1/{$row['photo_path']}";//xampp82の人はこちらを有効化
    
      if (file_exists($imagePath)) {
        $imageWidth = 200; // 任意の横幅に変更
        // echo '<img src="/PBL_web1/' . $row['photo_path'] . '" width="' . $imageWidth . '" alt="画像が登録されていません">';
        echo '<img src="/pbl2023/' . $row['photo_path'] . '" class="img-fluid" alt="画像が登録されていません">';
      } else {
        echo '画像が見つかりません';
      }


      echo '</div>';
      echo '<div class="col-md-9">';
      echo '<h4><a href="?do=rst_detail&rst_id=' . $rst_id . '&m=l">' . $row['rst_name'] . '</a></h4>'; //リンク（店舗情報詳細参照画面）にする必要あり
      echo '住所 : ' . $row['rst_address'] . '<br>';
      echo '営業時間 : ' . $row['start_time'] . ' ~ ' . $row['end_time'] . '<br>';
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
      //-----星の表示-----
      echo '<hr>';
      // $row= $rs->fetch_assoc();
    }
    //---------絞り込み機能----------------------
    echo '</div>';
    echo '</div>';
    //---------絞り込み機能----------------------
    echo '</div>';
    echo '</div>';
    ?>
  </tr>
</table>
<?php

?>