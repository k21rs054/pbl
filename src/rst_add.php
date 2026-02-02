<?php
if (!isset($_SESSION['user_id'])) {
  die('<h3>エラー：この機能はログインしないと利用できません</h3>');
}
require_once('db_inc.php');
$walkingtimes = array('0' => '~4分59秒以内', '1' => '5~9分59秒', '2' => '10~14分59秒', '3' => '15~19分59秒', '4' => '20分~');
$budgets = array('0' => '~499円以内', '1' => '500円~999円以内', '2' => '1000円~1499円以内', '3' => '1500円~1999円以内', '4' => '2000円~');
// 予算と徒歩時間の初期化
$budget_d = $walkingtime_d = 0;
// 店休日の初期化
$mons = $tues = $weds = $thus = $fris = $sats = $suns = $irregulars = 0;
// ジャンルの初期化
$noodles = $meats = $seafoods = $chineses = $japaneses = $italians = $frenchs = $asians = $westerns = $currys = $breads = $sweetss = $fastfoods = $others = 0;
$rst_name = $rst_address = $start_time = $end_time = $photo_path = '';
$rst_id = 0;
$m = 'l';
$act = 'insert'; // 新規登録の場合
/////////////////////////////////////////////////////////////////////////////
$holiday = FALSE;
if (isset($_GET['rst_id'])) { //既存を編集する場合
  $rst_id = $_GET['rst_id'];
  $m = $_GET['m'];
  // 既存の情報を検索するSQL文
  $sql = "SELECT * FROM t_rstinfo NATURAL JOIN t_genre NATURAL JOIN t_holiday WHERE rst_id='{$rst_id}'";
  // データベースへ問合せのSQL($sql)を実行する・・・
  $rs = $conn->query($sql);
  ;
  if (!$rs)
    die('エラー: ' . $conn->error);

  //問合せ結果を取得し、それぞれの変数に代入しておく
  $row = $rs->fetch_assoc();
  if ($row) { // 既存を編集するために、変数に代入
    $act = 'update';
    // 予算と徒歩時間の設定
    $budget_d = $row['budget'];
    $walkingtime_d = $row['walkingtime'];
    // 店休日の初期化
    $mons = $row['hol_mon'];
    $tues = $row['hol_tue'];
    $weds = $row['hol_wed'];
    $thus = $row['hol_thu'];
    $fris = $row['hol_fri'];
    $sats = $row['hol_sat'];
    $suns = $row['hol_sun'];
    $irregulars = $row['hol_irregular'];
    // ジャンルの初期化
    $noodles = $row['gnr_noodle'];
    $meats = $row['gnr_meat'];
    $seafoods = $row['gnr_seafood'];
    $chineses = $row['gnr_chinese'];
    $japaneses = $row['gnr_japanese'];
    $italians = $row['gnr_italian'];
    $frenchs = $row['gnr_french'];
    $asians = $row['gnr_asian'];
    $westerns = $row['gnr_western'];
    $currys = $row['gnr_curry'];
    $breads = $row['gnr_bread'];
    $sweetss = $row['gnr_sweets'];
    $fastfoods = $row['gnr_fastfood'];
    $others = $row['gnr_other'];
    // 店舗名・住所・開始終了時間
    $rst_name = $row['rst_name'];
    $rst_address = $row['rst_address'];
    $start_time = $row['start_time'];
    $end_time = $row['end_time'];
    $photo_path = $row['photo_path'];
  }
}
?>
<h2>店舗情報登録</h2>
<font color="red"> ※ の項目は必須項目です</font>



<form action="?do=rst_save" method="post" enctype="multipart/form-data">
  <input type="hidden" name="act" value="<?php echo $act; ?>">
  <table class="table table-hover">
    <tr>
      <td>写真のアップロード<font color="red">※</font> : </td>
      <td>
        <!-- 既存の画像があれば表示 -->
        <?php if (!empty($photo_path)): ?>
          <img src="<?php echo $photo_path; ?>" height="180">
          <br>
        <?php endif; ?>

        <!-- ファイルアップロード用の入力フィールド -->
        <input type="file" name="photo_pass" class="form-control">

        <!-- 既存の画像パスを隠しフィールドで送信 -->
        <input type="hidden" name="existing_photo_path" value="<?php echo basename($photo_path); ?>">
      </td>
    </tr>


    <tr>
      <td>店舗名<font color="red">※</font> : </td>
      <td>
        <input type="text" name="rst_name" value="<?php echo $rst_name; ?>" class="form-control" minlength="1"
          maxlength="32">
      </td>
    </tr>
    <tr>
      <td>住所<font color="red">※</font> : </td>
      <td>
        <input type="text" name="rst_address" value="<?php echo $rst_address; ?>" placeholder="○○県○○市○○"
          class="form-control" minlength="1" maxlength="128">
      </td>
    </tr>
    <tr>
      <td>営業時間<font color="red">※</font> : </td>
      <td>
        <div class="row">
          <div class="col">
            <input type="time" name="start_time" value="<?php echo $start_time; ?>" placeholder="○○:○○"
              class="form-control" minlength="1">
          </div>
          <div class="col-1">
            <a> ～ </a>
          </div>
          <div class="col">
            <input type="time" name="end_time" value="<?php echo $end_time; ?>" placeholder="○○:○○" class="form-control"
              minlength="1">
          </div>
        </div>
      </td>
    </tr>
    <tr>
      <td>定休日<font color="red">※</font> : </td>
      <td>
        <?php
        echo '<input type="checkbox" name="mon" value="1" ';
        if ($mons == 1) {
          echo 'checked';
        }
        echo '> 月曜日</input>';
        echo '<input type="checkbox" name="tue" value="1" ';
        if ($tues == 1) {
          echo 'checked';
        }
        echo '> 火曜日</input>';
        echo '<input type="checkbox" name="wed" value="1" ';
        if ($weds == 1) {
          echo 'checked';
        }
        echo '> 水曜日</input>';
        echo '<input type="checkbox" name="thu" value="1" ';
        if ($fris == 1) {
          echo 'checked';
        }
        echo '> 木曜日</input>';
        echo '<input type="checkbox" name="fri" value="1" ';
        if ($sats == 1) {
          echo 'checked';
        }
        echo '> 金曜日</input>';
        echo '<input type="checkbox" name="sat" value="1" ';
        if ($sats == 1) {
          echo 'checked';
        }
        echo '> 土曜日</input>';
        echo '<input type="checkbox" name="sun" value="1" ';
        if ($suns == 1) {
          echo 'checked';
        }
        echo '> 日曜日</input>';
        echo '<input type="checkbox" name="irregular" value="1" ';
        if ($irregulars == 1) {
          echo 'checked';
        }
        echo '> 不定休</input>';
        ?>
      </td>
    </tr>
    <tr>
      <td>会社からの時間（徒歩）<font color="red">※</font> : </td>
      <td>
        <?php
        echo '<select name="walkingtime" class="form-control">';
        foreach ($walkingtimes as $key => $value) {
          if ($key == $walkingtime_d) {
            echo "<option value=$key selected>" . $value . "</option>";
          } else {
            echo "<option value=$key>" . $value . "</option>";
          }
        }
        echo '</select>';
        ?>
      </td>
    </tr>
    <tr>
      <td>予算 : </td>
      <td>
        <?php
        echo '<select name="budget" class="form-control">';
        foreach ($budgets as $key => $value) {
          if ($key == $budget_d) {
            echo "<option value=$key selected>" . $value . "</option>";
          } else {
            echo "<option value=$key>" . $value . "</option>";
          }
        }
        echo '</select>';
        ?>
      </td>
    </tr>
    <tr>
      <td>ジャンル<font color="red">※1つ以上</font> : </td>
      <td>
        <?php
        echo '<input type="checkbox" name="noodle" value="1" ';
        if ($noodles == 1) {
          echo 'checked';
        }
        echo '> 麺類</input>';
        echo '<input type="checkbox" name="meat" value="1" ';
        if ($meats == 1) {
          echo 'checked';
        }
        echo '> 肉</input>';
        echo '<input type="checkbox" name="seafood" value="1" ';
        if ($seafoods == 1) {
          echo 'checked';
        }
        echo '> 海鮮</input>';
        echo '<input type="checkbox" name="chinese" value="1" ';
        if ($chineses == 1) {
          echo 'checked';
        }
        echo '> 中華</input>';
        echo '<input type="checkbox" name="japanese" value="1" ';
        if ($japaneses == 1) {
          echo 'checked';
        }
        echo '> 日本食</input>';
        echo '<input type="checkbox" name="italian" value="1" ';
        if ($italians == 1) {
          echo 'checked';
        }
        echo '> イタリアン</input>';
        echo '<input type="checkbox" name="french" value="1" ';
        if ($frenchs == 1) {
          echo 'checked';
        }
        echo '> フレンチ</input>';
        echo '<input type="checkbox" name="asian" value="1" ';
        if ($asians == 1) {
          echo 'checked';
        }
        echo '> アジアン</input>';
        echo '<input type="checkbox" name="western" value="1" ';
        if ($westerns == 1) {
          echo 'checked';
        }
        echo '> 洋食</input>';
        echo '<input type="checkbox" name="curry" value="1" ';
        if ($currys == 1) {
          echo 'checked';
        }
        echo '> カレー</input>';
        echo '<input type="checkbox" name="bread" value="1" ';
        if ($breads == 1) {
          echo 'checked';
        }
        echo '> パン</input>';
        echo '<input type="checkbox" name="sweets" value="1" ';
        if ($sweetss == 1) {
          echo 'checked';
        }
        echo '> スイーツ</input>';
        echo '<input type="checkbox" name="fastfood" value="1" ';
        if ($fastfoods == 1) {
          echo 'checked';
        }
        echo '> ファストフード</input>';
        echo '<input type="checkbox" name="other" value="1" ';
        if ($others == 1) {
          echo 'checked';
        }
        echo '> その他</input>';
        ?>
  </table>
  <?php
  echo '<input type="hidden" name="rst_id" value="' . $rst_id . '">'; //非表示送信
  ?>
  <?php
  if (isset($_GET['rst_id'])) {
    echo '<a class="btn btn-outline-primary" href="?do=rst_detail&rst_id=' . $rst_id . '&m=' . $m . '" role="button">取消</a>&emsp;';
  } else {
    echo '<a class="btn btn-outline-primary" href="?do=rst_list" role="button">取消</a>&emsp;';
  }

  ?>
  <input type="submit" value="登録" class="btn btn-primary">
</form>