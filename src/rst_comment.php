<?php
//---ここから--実行権限チェック---
if (!isset($_SESSION['usertype_id'])) {
    die('<h3>エラー：この機能はログインしないと利用できません</h3>');
}
//---ここまで--実行権限チェック---
$rst_id = $_GET['rst_id'];
echo '<table class="table">';
echo '<tr><td style="border-bottom: none"><h3>レビュー</h3></td>';
echo '<td style="border-bottom: none"><div style="text-align: right"><a class="btn btn-secondary" href="?do=rst_review&rst_id=' . $rst_id . '&rst_name=' . $rst_name . '&m=' . $m . '" role="button">投稿する</a></div></td></tr>';

$sql = "SELECT * FROM t_review NATURAL JOIN t_user WHERE rst_id='{$rst_id}'";
$rs = $conn->query($sql);
if (!$rs)
    die('エラー: ' . $conn->error);

//店舗一覧を表示
//テーブルにする予定です
$row = $rs->fetch_assoc();
while ($row) {
    echo '<tr><td style="border-bottom: none">' . $row['user_nickname'] . 'さん</td>';
    echo '<td rowspan="2">';
    $count = 0;
    while ($row['eval_point'] > $count) {
        echo '★';
        $count++;
    }
    while ($count < 5) {
        echo '☆';
        $count++;
    }
    echo '</td></tr>';
    echo '<tr><td>' . $row['review_comment'] . '</td></tr>';
    $row = $rs->fetch_assoc();
}
echo '</table>';
?>