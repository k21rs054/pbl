-- 店舗情報 ◯
create table t_rstinfo (
    rst_id SERIAL comment '店舗ID'
    , rst_name VARCHAR(64) not null comment '店舗名'
    , rst_address VARCHAR(256) comment '住所'
    , start_time TIME comment '営業開始時間'
    , end_time TIME comment '営業終了時間'
    , user_id VARCHAR(32) not null comment '登録ユーザID:店舗を登録したユーザのID'
    , walkingtime INT not null comment '徒歩時間'
    , tel_num VARCHAR(32) comment '電話番号'
    , photo1 BLOB comment '写真1'
    , budget INT comment '予算'
    , holiday INT comment '店休日'
    , genres INT comment 'ジャンル'
    , constraint t_rstinfo_pkc primary key (rst_id)
) comment '店舗情報' ;

-- ユーザ種別　◯
create table t_usertype (
    usertype_id VARCHAR(1) not null comment 'ユーザ種別ID'
    , usertype VARCHAR(16) not null comment 'ユーザ種別:ユーザ種別名'
    , constraint t_usertype_pkc primary key (usertype_id)
) comment 'ユーザ種別' ;

-- 口コミ ◯
create table t_review (
    review_id SERIAL comment '口コミID'
    , eval_point INT not null comment '評価点, 1..5'
    , review_comment VARCHAR(1024) comment 'コメント'
    , rst_id BIGINT not null comment '店舗ID'
    , user_id VARCHAR(32) not null comment '登録ユーザID'
    , constraint t_review_pkc primary key (review_id)
) comment '口コミ' ;

-- ユーザ !
create table t_user (
    user_id VARCHAR(32) not null comment 'ユーザID:ユーザのログインID'
    , user_nickname VARCHAR(32) not null comment 'アカウント名:ユーザのニックネーム'
    , password VARCHAR(32) not null comment 'パスワード:ユーザのログインパスワード'
    , user_name VARCHAR(32) not null comment 'アカウント名:ユーザの氏名'
    , usertype_id VARCHAR(1) not null comment 'ユーザ種別ID'
    -- テーブル設計に「ユーザ種別」あるけど必要ない。
    , constraint t_user_pkc primary key (user_id)
) comment 'ユーザ' ;

-- お気に入り ◯
create table t_favorite (
    favorite_id SERIAL comment 'お気に入りID'
    , user_id VARCHAR(32) not null comment '登録ユーザID'
    , rst_id BIGINT not null comment '店舗ID'
    , constraint t_favorite_pck primary key (favorite_id)
) comment 'お気に入り' ;

-- 行った ◯
create table t_itta (
    itta_id SERIAL comment '行ったID'
    , user_id VARCHAR(32) not null comment '登録ユーザID'
    , rst_id BIGINT not null comment '店舗ID'
    , constraint t_itta primary key (itta_id)
) comment '行った' ;