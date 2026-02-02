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
  '2' => '登録順'
);
echo '<form action="?do=mypage" method="post">';
echo '店舗名&emsp;:&emsp;';
echo '<input type="text" name="keyword" value="' . $keyword . '">';
//ここに並び替え用のプルダウンを設置
echo '<input type="submit" value="検索">';
echo '</form>';
$where = '1';

if (!empty($keyword)) {
  $where .= " AND ( rst_name LIKE '%$keyword%'";
  $where .= " OR  rst_id LIKE '%$keyword%')";
}