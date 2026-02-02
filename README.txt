サンプルコードの利用手順

a. サンプルコードを展開し、開発環境に配置する
a1. サンプルコード（zipファイル）を展開し、ドキュメントルート（下記）に置く
　c:/xampp82/htdocs/
 ├ pbl2023/
   ├─ css/   CSSファイルが入っている
   ├─ docs/  データベースの構成等の説明が入っている
   ├─ img/   画像ファイルが入っている
   ├─ src/   主要機能や画面の実装のPHPソースファイルが入っている
   └─ index.php　各機能への入り口。
       pg_header, pg_footerの読み込み、メニュー表示を含む
       ※各機能(例えばsrc/foo.php)へのリンクは、
　　　「index.php?do=foo」もしくはindex.phpを省略して「?do=foo」と書く
   └─ README.txt　このドキュメント
　
a2. Visual Studio Codeを起動する 
　フォルダ「pbl2023」を開く    
　上記のフォルダにサンプルコードが含まれていることを確認

以上で、サンプルコード導入完了

b. データベースを構築する

b1. 開発環境Xamppのトップ画面を開く

b2. データベース管理画面phpMyAdminを開く

b3. 新規データベース（pbl2023）を作成する
　　データベース名：pbl2023
    照合順序：utf8mb4_general_ci (正しく指定しないと,文字化けになる)
    ※データベース名(pbl2023)がsrc\db_inc.phpに使われている

b4. 作成したデータベースを開く
　　データベース名(pbl2023)をクリック

b5. SQL編集画面を開く
　　SQLタブをクリック

b6. docs内にある以下のSQLを実行（各チームの設計案に合わせて適宜追加・修正）
   SAMPLE_DB_SCHEMA.sql :データベーススキーマを定義するSQL文 
   SAMPLE_DB_DATA.sql：データベースにサンプルデータを追加するSQL文

以上で、データベース構築完了


c. サンプルを使ってみる
c1. システムのTOPを開く
 　URL:　http://localhost/pbl2023/
c2. 会員としてログイン
　 ID: u001～u010
   PW: 1234

c3. ゲストとしてログイン
　 ID: t001～u003
   PW: 3456

c4. 管理者としてログイン
　 ID: admin
   PW: 5678

////////////////////
//ファイルについて（12/01時点）
//"★"は新規作成
//bootstrapのバージョンが古いものを使用していたため最新のものに変更しています。
//そのため若干見た目が異なります。
////////////////////
├─ db_inc.php：編集しなくてよい
├─ mypage.php：マイページ画面
├─ pg_home.php：ホーム画面
├─ pg_footer.php：フッター
├─ pg_header.php：ヘッダー
├─ rst_add.php：店舗情報登録画面
├─ rst_delete.php：店舗削除画面
├─ rst_detail.php：店舗情報詳細参照画面
├─ rst_favor.php：お気に入り（不要？）
├─ rst_list.php：店舗一覧
├─ rst_review.php：レビュー記載画面
├─ rst_search_list.php：店舗情報一覧参照画面の店舗検索用
├─ rst_search_list.php：マイページ画面の店舗検索用（必要ありません）
├─ sys_check.php：
├─ sys_login.php：ログイン画面
├─ sys_logout.php：ログアウト
├─ usr_add.php：アカウント登録・編集
├─ usr_delete.php：ユーザ削除
├─ usr_detail.php：ユーザ詳細
├─ usr_list.php：アカウント一覧画面
├─ usr_password.php：パスワードリセット画面
├─ usr_save.php：アカウント情報の更新
├─ usr_search.php：ユーザ検索用