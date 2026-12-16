# 出勤前ルーティンブログの作成と公開

- Type: CREATE
- Start Date: 2026-12-16

## 目的

指定原稿の「キャンディの現役キャストに聞いてみた！出勤前に必ずすることは？♡」を、正式なブログ仕様に従ってローカル作成・検証し、ユーザーが指示した範囲で GitHub 反映と本番公開まで完了する。

## 対象範囲

- 公開URL: `https://www.55810.com/kagoshima-deliveryhealth-blog-before-work-routine.php`
- slug: `before-work-routine`
- タイトル: キャンディの現役キャストに聞いてみた！出勤前に必ずすることは？♡
- ブログカテゴリ: 求人
- ポイント色: ハニーオレンジ `#E8A04B`（`blog-page blog-theme-deep-pink blog-theme-honey-orange-e8a04b`）
- 画像: `HP/imgHtml/new_202601/blog/kagoshima-deliveryhealth-blog-before-work-routine_1.jpg` から `_7.jpg`
- 公開PHP、source HTML、dataset、`dataset_base.php`、ブログ一覧、TOP最新15件、サイトマップ、生成管理書、共通 `blog.css` の新規テーマ、正式テンプレートの `blog.css` 更新キー
- 作業ディレクトリ: `C:\Codex\FSG\Candy`
- 画像は `C:\Users\OfficeLS\Desktop\Candy\HP` からコピーする。コピー元は削除しない
- 実施範囲: ローカル作成・検証、git add、commit、push、本番公開、公開後確認
- 指定範囲外の既存記事本文、既存記事の `blog.css?v=`、記事別CSS、DB操作、無関係なホテル画像の未コミット変更は対象外

## 完了条件

- 原稿の見出し、本文、絵文字、記号、疑問符、画像、画像説明、内部リンクを変更・欠落させず、固定CTA・JSON-LD・一覧・TOP・サイトマップと一致している
- PCとスマートフォンで記事とTOPブログ欄の表示、画像、余白、改行、CTA、横スクロール、リンクを確認している
- 指示された Git 操作と本番公開を完了し、本番URLで対象ページの公開を確認している
- 対象外の未コミット変更をこの変更に含めていない

## 初期情報

- 原稿は依頼メッセージの原文。著者、日付、FAQ、女の子紹介カードの指定はない。まいまいは原稿中のスタッフ名である。AちゃんからEちゃんは原稿中の匿名回答であり、女の子台帳の公開レコードではない。
- ブログカテゴリは「求人」。左CTAは「女の子一覧」、リンク先は `./girls_list.php`。右CTAは「求人情報はコチラ」、リンク先は `./kagoshima-deliveryhealth-blog-privacy-measures.php`。
- 本文リンクは「お仕事モードはいつ解除！？頑張る私と、ぐうたらな私♡」が `https://www.55810.com/kagoshima-deliveryhealth-blog-work-life-balance.php`。矢印記号はリンク範囲に含まれない。
- 既存の `blog-theme-honey-orange` は `#D99538` であり、指定の `#E8A04B` ではない。
- 画像は作業開始時点で `_6.jpg` が欠けるか、掃除機の画像と入れ替わっていた。ユーザー修正後、`_6.jpg` はコーヒーマシン、`_7.jpg` は掃除機である。
- 作業開始時のローカル `main` とライブ `main` は `2123d79700bdafa571da48fa0d60346981621628`。作業ブランチは `main`。
