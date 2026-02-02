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
    '2' => 'おすすめ度順'
);
$sort_op = 0;
$holidays = array('0' => '　月曜日', '1' => '　火曜日', '2' => '　水曜日', '3' => '　木曜日', '4' => '　金曜日', '5' => '　土曜日', '6' => '　日曜日', '7' => '　不定休');
$walkingtimes = array('0' => '　~4分59秒以内', '1' => '　5~9分59秒', '2' => '　10~14分59秒', '3' => '　15~19分59秒', '4' => '　20分~');
$budgets = array('0' => '　~499円以内', '1' => '　500円~999円以内', '2' => '　1000円~1499円以内', '3' => '　1500円~1999円以内', '4' => '　2000円~');
$genres = array('0' => '　麺類', '1' => '　肉', '2' => '　海鮮', '3' => '　中華', '4' => '　日本食', '5' => '　イタリアン', '6' => '　フレンチ', '7' => '　アジアン', '8' => '　洋食', '9' => '　カレー', '10' => '　パン', '11' => '　スイーツ', '12' => '　ファストフード', '13' => '　その他');
$rst_name = $rst_address = $start_time = $end_time = '';

$wheres = '1';

echo '<form id="filterForm" action="?do=mypage" method="post">';
echo '<div class="row">';
echo '<div class="col">';

echo '会社からの時間(徒歩)：<br>';
foreach ($walkingtimes as $key => $value) {
    echo '<input type="checkbox" name="walkingtime[]" value="' . $key . '" class="form-check-input"';
    if (isset($_POST['walkingtime']) && in_array($key, $_POST['walkingtime'])) {
        echo 'checked';
    }
    echo '>' . $value . '<br>';
}
echo '<br>予算：<br>';
foreach ($budgets as $key => $value) {
    echo '<input type="checkbox" name="budget[]" value="' . $key . '" class="form-check-input"';
    if (isset($_POST['budget']) && in_array($key, $_POST['budget'])) {
        echo 'checked';
    }
    echo '>' . $value . '<br>';
}
echo '<br>ジャンル：<br>';
foreach ($genres as $key => $value) {
    echo '<input type="checkbox" name="genre[]" value="' . $key . '" class="form-check-input"';
    if (isset($_POST['genre']) && in_array($key, $_POST['genre'])) {
        echo 'checked';
    }
    echo '>' . $value . '<br>';
}
echo '<br>';

echo '</div>';
echo '<div class="w-100">';
echo '<div class="col">';
echo '<input type="submit" class="btn btn-primary mb-2" value="絞り込み">';
echo '</div>';
echo '</div>';
echo '</div>';
echo '</form>';

//並べ替えと絞り込みをする
echo '<script>';
echo 'function updateFilterForm(value) {';
echo '  document.getElementById(\'filterForm\').insertAdjacentHTML(\'beforeend\', `<input type="hidden" name="rst_ids" value="${value}">`);';
echo '}';
echo '</script>';


//walkingtime[],budget[],genre[]
$flag = false;
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $wheres = '';
    //徒歩時間(walkingtime)
    if (isset($_POST['walkingtime']) && !empty($_POST['walkingtime'])) {
        // 選択されたアイテムがある場合の処理
        $wheres .= "(";
        $selectedItems = $_POST['walkingtime'];
        foreach ($selectedItems as $item) {
            if ($item == 0) {
                $wheres .= "walkingtime = '0' OR ";
            } else if ($item == 1) {
                $wheres .= "walkingtime = '1' OR ";
            } else if ($item == 2) {
                $wheres .= "walkingtime = '2' OR ";
            } else if ($item == 3) {
                $wheres .= "walkingtime = '3' OR ";
            } else if ($item == 4) {
                $wheres .= "walkingtime = '4' OR ";
            }
        }
        $wheres = rtrim($wheres, ' OR ');
        $wheres .= ")";
        $wheres .= ' AND ';
    }
    //予算(budget)
    if (isset($_POST['budget']) && !empty($_POST['budget'])) {
        // 選択されたアイテムがある場合の処理
        $wheres .= "(";
        $selectedItems = $_POST['budget'];
        foreach ($selectedItems as $item) {
            if ($item == 0) {
                $wheres .= "budget = '0' OR ";
            } else if ($item == 1) {
                $wheres .= "budget = '1' OR ";
            } else if ($item == 2) {
                $wheres .= "budget = '2' OR ";
            } else if ($item == 3) {
                $wheres .= "budget = '3' OR ";
            } else if ($item == 4) {
                $wheres .= "budget = '4' OR ";
            }
        }
        $wheres = rtrim($wheres, ' OR ');
        $wheres .= ")";
        $wheres .= ' AND ';
    }
    //ジャンル(genre)
    if (isset($_POST['genre']) && !empty($_POST['genre'])) {
        // 選択されたアイテムがある場合の処理
        $wheres .= "(";
        $selectedItems = $_POST['genre'];
        foreach ($selectedItems as $item) {
            if ($item == 0) {
                $wheres .= "gnr_noodle = 1 OR ";
            } else if ($item == 1) {
                $wheres .= "gnr_meat = 1 OR ";
            } else if ($item == 2) {
                $wheres .= "gnr_seafood = 1 OR ";
            } else if ($item == 3) {
                $wheres .= "gnr_chinese = 1 OR ";
            } else if ($item == 4) {
                $wheres .= "gnr_japanese = 1 OR ";
            } else if ($item == 5) {
                $wheres .= "gnr_italian = 1 OR ";
            } else if ($item == 6) {
                $wheres .= "gnr_french = 1 OR ";
            } else if ($item == 7) {
                $wheres .= "gnr_asian = 1 OR ";
            } else if ($item == 8) {
                $wheres .= "gnr_western = 1 OR ";
            } else if ($item == 9) {
                $wheres .= "gnr_curry = 1 OR ";
            } else if ($item == 10) {
                $wheres .= "gnr_bread = 1 OR ";
            } else if ($item == 11) {
                $wheres .= "gnr_sweets = 1 OR ";
            } else if ($item == 12) {
                $wheres .= "gnr_fastfood = 1 OR ";
            } else if ($item == 13) {
                $wheres .= "gnr_other = 1 OR ";
            }
        }
        $wheres = rtrim($wheres, ' OR ');
        $wheres .= ")";
        $wheres .= ' AND ';
    }
    if ($wheres == '') {
        $wheres = '1';
    }
    $wheres = rtrim($wheres, ' OR ');
    $wheres = rtrim($wheres, ' AND ');
    //echo $wheres.$_POST['rst_ids']; //確認用
    //////////////////////////////////////////////////////////////////////////////////////////////////////////
    $user_id = $_SESSION['user_id'];
    $favoriteQuery = "SELECT rst_id FROM t_favorite WHERE user_id='{$user_id}'";
    $result = $conn->query($favoriteQuery);
    $favoriteRstIds = array();
    $rs = null;
    // お気に入り店舗が存在するか確認
    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $favoriteRstIds[] = $row['rst_id'];
        }

        $rstIdsString = implode(',', $favoriteRstIds);
        $where = "rst_id IN ({$rstIdsString})";
        $listQuery = "SELECT * FROM t_rstinfo NATURAL JOIN t_genre NATURAL JOIN t_holiday WHERE {$where} AND $wheres ORDER BY rst_id";
        // $listQuery を実行して一覧を取得し、表示処理を行う
        $rs = $conn->query($listQuery);

    } else {
        echo "<h3>お気に入り店舗がありませんでした</h3>";
        // お気に入り店舗が存在しない場合のメッセージを表示しましたが、必要に応じて他の処理を追加してください。
    }

}