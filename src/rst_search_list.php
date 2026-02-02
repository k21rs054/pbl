<?php
$rst_id = 0;
if (isset($_POST['rst_id'])) {
  $rst_id = $_POST['rst_id'];
}
$keyword = '';
if (isset($_POST['keyword'])) {
  $keyword = $_POST['keyword'];
}
$rst_ids = array(
  '0' => '登録順（デフォルト）',
  '1' => '近場順',
  '2' => '予算順'
);
$sort_op = 0;
$holidays = array('0' => '月曜日', '1' => '火曜日', '2' => '水曜日', '3' => '木曜日', '4' => '金曜日', '5' => '土曜日', '6' => '日曜日', '7' => '不定休');
$walkingtimes = array('0' => '~4分59秒以内', '1' => '5~9分59秒', '2' => '10~14分59秒', '3' => '15~19分59秒', '4' => '20分~');
$budgets = array('0' => '~499円以内', '1' => '500円~999円以内', '2' => '1000円~1499円以内', '3' => '1500円~1999円以内', '4' => '2000円~');
$genres = array('0' => '麺類', '1' => '肉', '2' => '海鮮', '3' => '中華', '4' => '日本食', '5' => 'イタリアン', '6' => 'フレンチ', '7' => 'アジアン', '8' => '洋食', '9' => 'カレー', '10' => 'パン', '11' => 'スイーツ', '12' => 'ファストフード', '13' => 'その他');
$rst_name = $rst_address = $start_time = $end_time = '';
echo '<form class="form-inline" action="?do=rst_list" method="post">';
//echo '店舗名&emsp;:&emsp;';
echo '<div class="row">';
echo '<div class="col">';
echo '<input id="searchBox" type="text" name="keyword" value="' . $keyword . '" placeholder="店舗名" class="form-control">&emsp;';
echo '</div>';
//ここに並び替え用のプルダウンを設置
echo '<div class="col">';
echo '<select name="rst_ids" class="form-control">';
// echo '<option value="regist">登録順</option>';
// echo '<option value="close">近場順</option>';
// echo '<option value="recommend">おすすめ度順</option>';
foreach ($rst_ids as $value => $label):
  //echo '<option value= '.$value.'> '.$label.' </option>';
  if ($_POST['rst_ids'] == $value) {
    echo '<option value= ' . $value . ' selected> ' . $label . ' </option>';
  } else {
    echo '<option value= ' . $value . ' > ' . $label . ' </option>';
  }
endforeach;
echo '</select>&emsp;';
echo '</div>';
echo '<div class="col">';
echo '<input type="submit" class="btn btn-primary mb-2" value="検索">';
echo '</div>';
echo '</div>';
echo '</form>';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  if (isset($_POST['rst_ids']) && $_POST['rst_ids'] != '') {
    $sort_op = $_POST['rst_ids'];
    if ($sort_op == 1) {
      $sort = 'walkingtime';
    } else if ($sort_op == 2) {
      $sort = 'budget';
    } else {
      $sort = 'rst_id';
    }
  } else if (empty($_POST['walkingtime']) && empty($_POST['budget']) && empty($_POST['genre'])) {
    // echo 'エラー: オプションが選択されていません！';
  }
}



$backwhere = isset($_SESSION['backwhere']) ? $_SESSION['backwhere'] : '';
$back = isset($_SESSION['back']) ? $_SESSION['back'] : '';
if (!empty($keyword)) {
  // セッションから絞り込み条件を取得
  if (isset($_SESSION['filter_condition'])) {
    $filter_condition = $_SESSION['filter_condition'];
    //echo "(mm".$backwhere."&&".$filter_condition."mm)----";
    if ($backwhere !== $filter_condition) {
      $where = $filter_condition;
    } else {
      $where = '1';
    }
  }
  if (strpos($where, "AND ( rst_name LIKE ") !== false) {
    $where = rtrim($where, " AND ( rst_name LIKE '%$back%' OR  rst_id LIKE '%$back%')");
    if ($where != '1') {
      $where .= ")";
    }
  }
  $where .= " AND ( rst_name LIKE '%$keyword%'";
  $where .= " OR  rst_id LIKE '%$keyword%')";
  $_SESSION['back'] = $keyword;
  $_SESSION['backwhere'] = $where;
  //echo $where;
}