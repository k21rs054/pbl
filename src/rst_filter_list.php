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

echo '<form id="filterForm" action="?do=rst_list" method="post">';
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
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if ($where == '1') {
        $where = '';
    } else {
        $where .= ' AND ';
    }
    //徒歩時間(walkingtime)
    if (isset($_POST['walkingtime']) && !empty($_POST['walkingtime'])) {
        // 選択されたアイテムがある場合の処理
        $where .= "(";
        $selectedItems = $_POST['walkingtime'];
        foreach ($selectedItems as $item) {
            if ($item == 0) {
                $where .= "walkingtime = '0' OR ";
            } else if ($item == 1) {
                $where .= "walkingtime = '1' OR ";
            } else if ($item == 2) {
                $where .= "walkingtime = '2' OR ";
            } else if ($item == 3) {
                $where .= "walkingtime = '3' OR ";
            } else if ($item == 4) {
                $where .= "walkingtime = '4' OR ";
            }
        }
        $where = rtrim($where, ' OR ');
        $where .= ")";
        $where .= ' AND ';
    }
    //予算(budget)
    if (isset($_POST['budget']) && !empty($_POST['budget'])) {
        // 選択されたアイテムがある場合の処理
        $where .= "(";
        $selectedItems = $_POST['budget'];
        foreach ($selectedItems as $item) {
            if ($item == 0) {
                $where .= "budget = '0' OR ";
            } else if ($item == 1) {
                $where .= "budget = '1' OR ";
            } else if ($item == 2) {
                $where .= "budget = '2' OR ";
            } else if ($item == 3) {
                $where .= "budget = '3' OR ";
            } else if ($item == 4) {
                $where .= "budget = '4' OR ";
            }
        }
        $where = rtrim($where, ' OR ');
        $where .= ")";
        $where .= ' AND ';
    }
    //ジャンル(genre)
    if (isset($_POST['genre']) && !empty($_POST['genre'])) {
        // 選択されたアイテムがある場合の処理
        $where .= "(";
        $selectedItems = $_POST['genre'];
        foreach ($selectedItems as $item) {
            if ($item == 0) {
                $where .= "gnr_noodle = 1 OR ";
            } else if ($item == 1) {
                $where .= "gnr_meat = 1 OR ";
            } else if ($item == 2) {
                $where .= "gnr_seafood = 1 OR ";
            } else if ($item == 3) {
                $where .= "gnr_chinese = 1 OR ";
            } else if ($item == 4) {
                $where .= "gnr_japanese = 1 OR ";
            } else if ($item == 5) {
                $where .= "gnr_italian = 1 OR ";
            } else if ($item == 6) {
                $where .= "gnr_french = 1 OR ";
            } else if ($item == 7) {
                $where .= "gnr_asian = 1 OR ";
            } else if ($item == 8) {
                $where .= "gnr_western = 1 OR ";
            } else if ($item == 9) {
                $where .= "gnr_curry = 1 OR ";
            } else if ($item == 10) {
                $where .= "gnr_bread = 1 OR ";
            } else if ($item == 11) {
                $where .= "gnr_sweets = 1 OR ";
            } else if ($item == 12) {
                $where .= "gnr_fastfood = 1 OR ";
            } else if ($item == 13) {
                $where .= "gnr_other = 1 OR ";
            }
        }
        $where = rtrim($where, ' OR ');
        $where .= ")";
        $where .= ' AND ';
    }

    if ($where == '') {
        $where = '1';
    }
    $where = rtrim($where, ' OR ');
    $where = rtrim($where, ' AND ');
    //echo $where; //確認用
    $_SESSION['filter_condition'] = $where;
    $sql = "SELECT * FROM t_rstinfo NATURAL JOIN t_genre NATURAL JOIN t_holiday WHERE $where ORDER BY $sort";
    $photoPath = "img/noImage.jpg";

}
