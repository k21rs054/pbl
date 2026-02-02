-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- ホスト: 127.0.0.1
-- 生成日時: 2023-12-10 18:31:01
-- サーバのバージョン： 10.4.27-MariaDB
-- PHP のバージョン: 8.2.0

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- データベース: `pbl2023`
--

-- --------------------------------------------------------

--
-- テーブルの構造 `t_favorite`
--

CREATE TABLE `t_favorite` (
  `favorite_id` bigint(20) UNSIGNED NOT NULL COMMENT 'お気に入りID',
  `user_id` varchar(32) NOT NULL COMMENT '登録ユーザID',
  `rst_id` bigint(20) NOT NULL COMMENT '店舗ID'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci COMMENT='お気に入り';

--
-- テーブルのデータのダンプ `t_favorite`
--

INSERT INTO `t_favorite` (`favorite_id`, `user_id`, `rst_id`) VALUES
(23, 'u002', 1),
(26, 'staff_01', 1),
(27, 'staff_01', 3),
(28, 'staff_01', 4),
(29, 'u001', 1),
(30, 'u001', 3);

-- --------------------------------------------------------

--
-- テーブルの構造 `t_genre`
--

CREATE TABLE `t_genre` (
  `rst_id` bigint(20) NOT NULL COMMENT '店舗ID',
  `gnr_noodle` tinyint(1) DEFAULT NULL COMMENT '麺類',
  `gnr_meat` tinyint(1) DEFAULT NULL COMMENT '肉',
  `gnr_seafood` tinyint(1) DEFAULT NULL COMMENT '海鮮',
  `gnr_chinese` tinyint(1) DEFAULT NULL COMMENT '中華',
  `gnr_japanese` tinyint(1) DEFAULT NULL COMMENT '日本食',
  `gnr_italian` tinyint(1) DEFAULT NULL COMMENT 'イタリアン',
  `gnr_french` tinyint(1) DEFAULT NULL COMMENT 'フレンチ',
  `gnr_asian` tinyint(1) DEFAULT NULL COMMENT 'アジアン',
  `gnr_western` tinyint(1) DEFAULT NULL COMMENT '洋食',
  `gnr_curry` tinyint(1) DEFAULT NULL COMMENT 'カレー',
  `gnr_bread` tinyint(1) DEFAULT NULL COMMENT 'パン',
  `gnr_sweets` tinyint(1) DEFAULT NULL COMMENT 'スイーツ',
  `gnr_fastfood` tinyint(1) DEFAULT NULL COMMENT 'ファストフード',
  `gnr_other` tinyint(1) DEFAULT NULL COMMENT 'その他'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci COMMENT='ジャンル';

--
-- テーブルのデータのダンプ `t_genre`
--

INSERT INTO `t_genre` (`rst_id`, `gnr_noodle`, `gnr_meat`, `gnr_seafood`, `gnr_chinese`, `gnr_japanese`, `gnr_italian`, `gnr_french`, `gnr_asian`, `gnr_western`, `gnr_curry`, `gnr_bread`, `gnr_sweets`, `gnr_fastfood`, `gnr_other`) VALUES
(1, 1, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0),
(3, 1, 1, 0, 0, 1, 0, 0, 0, 0, 0, 0, 0, 0, 0),
(4, 0, 1, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0),
(5, 1, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0),
(6, 0, 0, 0, 0, 0, 0, 0, 1, 0, 0, 0, 0, 0, 0),
(7, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 1, 1, 0, 0),
(8, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 1),
(9, 0, 0, 1, 0, 1, 0, 1, 0, 0, 0, 0, 0, 0, 0),
(15, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 1, 0),
(26, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0);

-- --------------------------------------------------------

--
-- テーブルの構造 `t_holiday`
--

CREATE TABLE `t_holiday` (
  `rst_id` bigint(20) NOT NULL COMMENT '店舗ID',
  `hol_mon` tinyint(1) DEFAULT NULL COMMENT '月曜日',
  `hol_tue` tinyint(1) DEFAULT NULL COMMENT '火曜日',
  `hol_wed` tinyint(1) DEFAULT NULL COMMENT '水曜日',
  `hol_thu` tinyint(1) DEFAULT NULL COMMENT '木曜日',
  `hol_fri` tinyint(1) DEFAULT NULL COMMENT '金曜日',
  `hol_sat` tinyint(1) DEFAULT NULL COMMENT '土曜日',
  `hol_sun` tinyint(1) DEFAULT NULL COMMENT '日曜日',
  `hol_irregular` tinyint(1) DEFAULT NULL COMMENT '不定休'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci COMMENT='店休日';

--
-- テーブルのデータのダンプ `t_holiday`
--

INSERT INTO `t_holiday` (`rst_id`, `hol_mon`, `hol_tue`, `hol_wed`, `hol_thu`, `hol_fri`, `hol_sat`, `hol_sun`, `hol_irregular`) VALUES
(1, 1, 1, 1, 1, 1, 1, 0, 0),
(3, 0, 0, 0, 0, 0, 0, 0, 1),
(4, 0, 0, 0, 1, 1, 1, 1, 0),
(5, 0, 0, 0, 0, 0, 0, 1, 0),
(6, 0, 0, 0, 0, 0, 1, 1, 0),
(7, 0, 0, 0, 1, 0, 0, 0, 0),
(8, 0, 0, 0, 0, 0, 0, 0, 1),
(9, 1, 1, 1, 1, 0, 1, 1, 0),
(15, 0, 0, 0, 0, 0, 0, 0, 0),
(26, 0, 0, 0, 0, 0, 0, 0, 0);

-- --------------------------------------------------------

--
-- テーブルの構造 `t_itta`
--

CREATE TABLE `t_itta` (
  `itta_id` bigint(20) UNSIGNED NOT NULL COMMENT '行ったID',
  `user_id` varchar(32) NOT NULL COMMENT '登録ユーザID',
  `rst_id` bigint(20) NOT NULL COMMENT '店舗ID'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci COMMENT='行った';

--
-- テーブルのデータのダンプ `t_itta`
--

INSERT INTO `t_itta` (`itta_id`, `user_id`, `rst_id`) VALUES
(4, 'u001', 1);

-- --------------------------------------------------------

--
-- テーブルの構造 `t_review`
--

CREATE TABLE `t_review` (
  `review_id` bigint(20) UNSIGNED NOT NULL COMMENT '口コミID',
  `eval_point` int(11) NOT NULL COMMENT '評価点, 1..5',
  `review_comment` varchar(1024) DEFAULT NULL COMMENT 'コメント',
  `rst_id` bigint(20) NOT NULL COMMENT '店舗ID',
  `user_id` varchar(32) NOT NULL COMMENT '登録ユーザID'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci COMMENT='口コミ';

--
-- テーブルのデータのダンプ `t_review`
--

INSERT INTO `t_review` (`review_id`, `eval_point`, `review_comment`, `rst_id`, `user_id`) VALUES
(1, 1, 'まじで美味しくなかった。', 1, 'u001'),
(2, 1, '不味すぎた。', 1, 'u002'),
(3, 5, '普通ですな。', 3, 'u001'),
(4, 5, '美味しすぎです。', 4, 'u001'),
(14, 5, 'おいしい。', 15, 'staff_01'),
(15, 3, 'まずくはない。', 26, 'staff_01');

-- --------------------------------------------------------

--
-- テーブルの構造 `t_rstinfo`
--

CREATE TABLE `t_rstinfo` (
  `rst_id` bigint(20) UNSIGNED NOT NULL COMMENT '店舗ID',
  `rst_name` varchar(64) NOT NULL COMMENT '店舗名',
  `rst_address` varchar(256) DEFAULT NULL COMMENT '住所',
  `start_time` time DEFAULT NULL COMMENT '営業開始時間',
  `end_time` time DEFAULT NULL COMMENT '営業終了時間',
  `user_id` varchar(32) NOT NULL COMMENT '登録ユーザID:店舗を登録したユーザのID',
  `walkingtime` int(11) NOT NULL COMMENT '徒歩時間',
  `photo_path` varchar(255) DEFAULT NULL COMMENT '\r\n店舗写真',
  `photo1` blob DEFAULT NULL COMMENT '写真1',
  `budget` int(11) DEFAULT NULL COMMENT '予算'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci COMMENT='店舗情報';

--
-- テーブルのデータのダンプ `t_rstinfo`
--

INSERT INTO `t_rstinfo` (`rst_id`, `rst_name`, `rst_address`, `start_time`, `end_time`, `user_id`, `walkingtime`, `photo_path`, `photo1`, `budget`) VALUES
(1, 'テスト店舗さん', '福岡県〇〇市◯◯◯1111-11', '11:12:00', '13:00:00', 'staff_01', 0, 'img/noImage.jpg', NULL, 1),
(3, 'アルテリア（九州産業大学中央会館学食）', '福岡県福岡市東区松香台２丁目３−１ 中央会館', '10:50:00', '14:00:00', 'staff_01', 1, 'img/noImage.jpg', NULL, 2),
(4, 'クラブハウス（九州産業大学8号館学食）', '福岡県福岡市東区松香台２丁目３−階 8号館', '10:00:00', '17:00:00', 'staff_01', 3, 'img/noImage.jpg', NULL, 1),
(5, 'ラーメンABC', '〇〇県××市△△abc-xyz', '10:00:00', '15:00:00', 'u001', 1, 'img/noImage.jpg', NULL, 3),
(6, 'テスト店舗②', '福岡県〇〇市◯◯◯1111-11', '11:12:00', '13:00:00', 'u002', 3, 'img/noImage.jpg', NULL, 0),
(7, 'テスト店舗③', '福岡県〇〇市◯◯◯1111-11', '11:12:00', '13:00:00', 'u002', 2, 'img/noImage.jpg', NULL, 1),
(8, 'テスト店舗④', '福岡県〇〇市◯◯◯1111-11', '11:12:00', '13:00:00', 'staff_01', 0, 'img/noImage.jpg', NULL, 1),
(9, 'テスト店舗⑤', '福岡県〇〇市◯◯◯1111-11', '11:12:00', '13:00:00', 'staff_01', 1, 'img/noImage.jpg', NULL, 2),
(15, 'おいしい店', '福岡県xx町1234-5', '10:00:00', '23:21:00', 'staff_01', 0, 'img/noImage.jpg', NULL, 0),
(26, 'まずい店', '福岡県xx町1234-5', '18:39:00', '18:41:00', 'staff_01', 0, 'img/noImage.jpg', NULL, 0);

-- --------------------------------------------------------

--
-- テーブルの構造 `t_user`
--

CREATE TABLE `t_user` (
  `user_id` varchar(32) NOT NULL COMMENT 'ユーザID:ユーザのログインID',
  `user_nickname` varchar(32) NOT NULL COMMENT 'アカウント名:ユーザのニックネーム',
  `password` varchar(32) NOT NULL COMMENT 'パスワード:ユーザのログインパスワード',
  `user_name` varchar(32) NOT NULL COMMENT 'アカウント名:ユーザの氏名',
  `usertype_id` varchar(1) NOT NULL COMMENT 'ユーザ種別ID'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci COMMENT='ユーザ';

--
-- テーブルのデータのダンプ `t_user`
--

INSERT INTO `t_user` (`user_id`, `user_nickname`, `password`, `user_name`, `usertype_id`) VALUES
('staff_01', '管理者', 'qwertyuiop', '管理者', '1'),
('staff_02', 'かんりしゃさん', 'qwertyuiop', '管理者さん', '1'),
('u001', 'はなおくん', 'asdfghjkl', 'テスト花男', '0'),
('u002', 'たろー', 'asdfghjkl', '九産太郎', '0'),
('u004', 'はなこ', 'asdfghjkl', '九産花子', '0');

-- --------------------------------------------------------

--
-- テーブルの構造 `t_usertype`
--

CREATE TABLE `t_usertype` (
  `usertype_id` varchar(1) NOT NULL COMMENT 'ユーザ種別ID',
  `usertype` varchar(16) NOT NULL COMMENT 'ユーザ種別:ユーザ種別名'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci COMMENT='ユーザ種別';

--
-- テーブルのデータのダンプ `t_usertype`
--

INSERT INTO `t_usertype` (`usertype_id`, `usertype`) VALUES
('0', '社員'),
('1', '管理者');

--
-- ダンプしたテーブルのインデックス
--

--
-- テーブルのインデックス `t_favorite`
--
ALTER TABLE `t_favorite`
  ADD PRIMARY KEY (`favorite_id`),
  ADD UNIQUE KEY `favorite_id` (`favorite_id`);

--
-- テーブルのインデックス `t_genre`
--
ALTER TABLE `t_genre`
  ADD PRIMARY KEY (`rst_id`);

--
-- テーブルのインデックス `t_holiday`
--
ALTER TABLE `t_holiday`
  ADD PRIMARY KEY (`rst_id`);

--
-- テーブルのインデックス `t_itta`
--
ALTER TABLE `t_itta`
  ADD PRIMARY KEY (`itta_id`),
  ADD UNIQUE KEY `itta_id` (`itta_id`);

--
-- テーブルのインデックス `t_review`
--
ALTER TABLE `t_review`
  ADD PRIMARY KEY (`review_id`),
  ADD UNIQUE KEY `review_id` (`review_id`);

--
-- テーブルのインデックス `t_rstinfo`
--
ALTER TABLE `t_rstinfo`
  ADD PRIMARY KEY (`rst_id`),
  ADD UNIQUE KEY `rst_id` (`rst_id`);

--
-- テーブルのインデックス `t_user`
--
ALTER TABLE `t_user`
  ADD PRIMARY KEY (`user_id`);

--
-- テーブルのインデックス `t_usertype`
--
ALTER TABLE `t_usertype`
  ADD PRIMARY KEY (`usertype_id`);

--
-- ダンプしたテーブルの AUTO_INCREMENT
--

--
-- テーブルの AUTO_INCREMENT `t_favorite`
--
ALTER TABLE `t_favorite`
  MODIFY `favorite_id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT COMMENT 'お気に入りID', AUTO_INCREMENT=31;

--
-- テーブルの AUTO_INCREMENT `t_genre`
--
ALTER TABLE `t_genre`
  MODIFY `rst_id` bigint(20) NOT NULL AUTO_INCREMENT COMMENT '店舗ID', AUTO_INCREMENT=27;

--
-- テーブルの AUTO_INCREMENT `t_holiday`
--
ALTER TABLE `t_holiday`
  MODIFY `rst_id` bigint(20) NOT NULL AUTO_INCREMENT COMMENT '店舗ID', AUTO_INCREMENT=27;

--
-- テーブルの AUTO_INCREMENT `t_itta`
--
ALTER TABLE `t_itta`
  MODIFY `itta_id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT COMMENT '行ったID', AUTO_INCREMENT=8;

--
-- テーブルの AUTO_INCREMENT `t_review`
--
ALTER TABLE `t_review`
  MODIFY `review_id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT COMMENT '口コミID', AUTO_INCREMENT=16;

--
-- テーブルの AUTO_INCREMENT `t_rstinfo`
--
ALTER TABLE `t_rstinfo`
  MODIFY `rst_id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT COMMENT '店舗ID', AUTO_INCREMENT=27;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
