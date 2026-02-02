<?php
$usertype_id = 9;
if (isset($_POST['usertype_id'])) {
  $usertype_id = $_POST['usertype_id'];
}
$keyword = '';
if (isset($_POST['keyword'])) {
  $keyword = $_POST['keyword'];
}
$usertype_ids = array(
  '0' => '社員',
  '1' => '管理者',
  '9' => 'すべて'
);
echo '<form action="?do=usr_list" method="post">';

foreach ($usertype_ids as $role => $name) {
  $checked = ($role == $usertype_id) ? ' checked' : '';
  echo '<input class="form-check-input" type="radio" name="usertype_id" value="' . $role . '" ' . $checked . '>';
  echo '<label class="form-check-label">' . $name . '</label>&emsp;';

}
echo '<input type="text" class="form-control" name="keyword" placeholder="キーワードを入力してください" aria-label="キーワード" aria-describedby="basic-addon2">';
//echo '<br>';
echo '<button type="submit" class="btn btn-primary">検索</button>';
echo '</form>';
$where = '1';
if ($usertype_id != '9') {
  $where .= " AND usertype_id='$usertype_id'";
}
if (!empty($keyword)) {
  $where .= " AND ( user_name LIKE '%$keyword%'";
  $where .= " OR  user_id LIKE '%$keyword%')";
}