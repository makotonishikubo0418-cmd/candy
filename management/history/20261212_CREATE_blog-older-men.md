# 年上の男性ブログの作成と公開

- Type: CREATE
- Start Date: 2026-12-12

## 目的

指定原稿の「年上の男性ってどう思う？気になる女性たちの本音とは♡」を、正式なブログ仕様に従ってローカル作成・検証し、ユーザーが指示した範囲で GitHub 反映と本番公開まで完了する。

## 対象範囲

- 公開URL: `https://www.55810.com/kagoshima-deliveryhealth-blog-older-men.php`
- slug: `older-men`
- タイトル: 年上の男性ってどう思う？気になる女性たちの本音とは♡
- ブログカテゴリ: 一般
- ポイント色: ダスティパープル `#8D7BA8`（`blog-page blog-theme-deep-pink blog-theme-dusty-purple-8d7ba8`）
- 画像: `HP/imgHtml/new_202601/blog/kagoshima-deliveryhealth-blog-older-men_1.jpg` から `_5.jpg`
- 公開PHP、source HTML、dataset、`dataset_base.php`、ブログ一覧、TOP最新15件、サイトマップ、生成管理書、`blog.css` テーマ追加、新記事と正式テンプレートの参照 `v`
- 作業ディレクトリ: `C:\Codex\FSG\Candy`
- 画像は `C:\Users\OfficeLS\Desktop\Candy\HP` からコピーする。コピー元は削除しない
- 実施範囲: ローカル作成・検証、git add、commit、push、本番公開
- `C:\Codex\Candy` は公開元にしない
- 指定範囲外の既存記事本文、既存記事の `blog.css?v=`、記事別CSS、DB操作は対象外

## 完了条件

- 原稿の見出し、本文、強調、絵文字、記号、疑問符、画像、画像説明、内部リンクを変更・欠落させず、固定CTA・JSON-LD・一覧・TOP・サイトマップと一致している
- PCとスマートフォンで記事とTOPブログ欄の表示、画像、余白、改行、CTA、横スクロール、リンクを確認している
- 指示された Git 操作と本番公開を完了し、本番URLで対象ページの公開を確認している
- 対象外の未コミット変更をこの変更に含めていない

## 初期情報

- 原稿は依頼メッセージの原文。著者、日付、FAQ、店長おすすめの女の子カードの指定はない。本文内の Aちゃんから Eちゃんは仮名のアンケート回答であり、女の子台帳の公開レコードではない。まいまいは原稿中のスタッフ名である。
- ブログカテゴリは「一般」。左CTAは「女の子一覧」、リンク先は `./girls_list.php`。右CTAは「本日の出勤情報」、リンク先は `./schedule.php`。
- 画像5点は作業開始時点で `C:\Codex\FSG\Candy` 内になく、デスクトップ側の同じ相対パスに存在した。JPEG、1000×750。設置指示コメントは記事に含めない。
- 既存テーマ `blog-theme-dusty-purple` の基準色は `#754B91`、`blog-theme-dusty-purple-8070a3` は `#8070A3`、`blog-theme-dusty-purple-9b7bae` は `#9B7BAE` であり、指定の `#8D7BA8` ではない。`blog-theme-dusty-purple-8d7ba8` を追加する。
- 作業開始時、ライブ GitHub の `main` は `a9b9a511f074cebff7c8847f2d5665b16c9fc3e5` で、`C:\Codex\FSG\Candy` の HEAD と一致した。未コミットは `Text_hotel_data/画像データ/kagoshimadaiichihotelkamoike_2.jpg` の1件だけで、今回の対象と重ならない。
- ローカルブランチは `main` のみ。GitHub には `main` と `feature/member-loyalty-mypage` がある。作業ブランチは、本番公開の指示と現行 `main` の一致により `main`。
- `C:\Codex\Candy` は別リポジトリであり、公開元にしない。
