<?php
//---ここから--実行権限チェック---
if (!isset($_SESSION['user_id'])) {
    die('<h3>エラー：この機能はログインしないと利用できません</h3>');
}
//---ここまで--実行権限チェック---
require_once('db_inc.php');

$user_id = $_SESSION['user_id'];
$rst_id = $_GET['rst_id'];
$rst_name = $_GET['rst_name'];

// 変数の初期化。新規登録か編集かにより異なる。
$act = 'insert';
$eval_point = 0;
$review_comment = '';
$m = $_GET['m'];

// 現在の状況
$sql = "SELECT * FROM t_review WHERE user_id='{$user_id}' AND rst_id='{$rst_id}'";
$rs = $conn->query($sql);
$row = $rs->fetch_assoc();
if ($row) {
    $act = 'update';
    $eval_point = $row['eval_point'];
    $review_comment = $row['review_comment'];
    $review_id = $row['review_id'];
}
?>
<p><a class="btn btn-outline-secondary" href="?do=rst_detail&rst_id=<?= $rst_id ?>&m=<?= $_GET['m'] ?>">戻る</a></p>
<?php
echo '<form action="?do=rst_comment_save&rst_id=' . $rst_id . '&m=' . (isset($_GET['m']) ? $_GET['m'] : '') . '" method="post">';
?>
<input type="hidden" name="act" value="<?= $act ?>">
<?php
echo '<h4>店舗名 : ' . $rst_name . '</h4>';
?>

<!--<h3>希望登録・変更</h3>-->
<form class="form-horizontal">
    <div style="text-align: right">
        <select name="eval_point">
            <?php
            if ($act == 'insert') {
                echo '<option value="1">★☆☆☆☆</option>';
                echo '<option value="2">★★☆☆☆</option>';
                echo '<option value="3">★★★☆☆</option>';
                echo '<option value="4">★★★★☆</option>';
                echo '<option value="5" selected>★★★★★</option>';
            } else {
                for ($j = 1; $j <= 5; $j++) {
                    echo '<option value="' . $j . '"';
                    if ($j == $eval_point)
                        echo 'selected';
                    echo '>';
                    $count = $j;
                    $countm = 5 - $j;
                    while ($count > 0) {
                        echo '★';
                        $count--;
                    }
                    while ($countm > 0) {
                        echo '☆';
                        $countm--;
                    }
                    echo '</option>';
                }
            }
            ?>
        </select>
    </div>
    <h3>レビュー</h3>
    <div class="col-sm-10">
        <?php
        echo '<textarea name="review_comment" class="form-control" rows="10">' . $review_comment . '</textarea>';
        ?>
    </div>
    </br>
    <input type="submit" value="登録" class="btn btn-outline-primary">
    &nbsp;<input type="reset" value="元に戻す" class="btn btn-outline-danger">
</form>

<!-- 削除ボタン専用のフォーム -->
</br>
<form action="?do=rst_comment_delete&rst_id=<?= $rst_id ?>&review_id=<?= $review_id ?>" method="post">
    <input type="hidden" name="act" value="delete">
    <input type="hidden" name="review_id" value="<?= $review_id ?>">
    <input type="submit" value="レビューを削除する" class="btn btn-outline-danger">
</form>