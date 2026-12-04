# 在籍女性4人に聞いた40の質問・求人ブログの作成と公開

- Type: CREATE
- Start Date: 2026-12-04

## 目的

指定原稿の「実際に働いてみてどうなの？鹿児島デリヘルキャンディの在籍女性4人に聞いた40の質問♡」求人ブログを、正式なブログ仕様に従ってローカル作成・検証し、ユーザーが指示した範囲で GitHub 反映と本番公開まで完了する。

## 対象範囲

- 公開URL: `https://www.55810.com/kagoshima-deliveryhealth-blog-40-questions.php`
- slug: `40-questions`
- タイトル: 実際に働いてみてどうなの？鹿児島デリヘルキャンディの在籍女性4人に聞いた40の質問♡
- ブログカテゴリ: 求人
- ポイント色: コーラルオレンジ `#E58B73`（`blog-theme-coral-orange`）
- 画像: `HP/imgHtml/new_202601/blog/kagoshima-deliveryhealth-blog-40-questions_1.jpg`（TOP画）、`_2.jpg`〜`_5.jpg`（文中画像）
- 公開PHP、source HTML、dataset、`dataset_base.php`、ブログ一覧、TOP最新15件、サイトマップ、生成管理書、`blog.css` テーマ追加と参照 `v` 同期
- 実施範囲（ユーザー指示）: ローカル作成・検証、git add・commit・push、git add・commit・push（指示文に2回記載）、本番公開
- 指定範囲外の既存記事本文、記事別CSS、DB操作は対象外

## 完了条件

- 原稿の見出し、本文、画像、画像説明、本文内リンク2件を欠落させず、固定CTA・JSON-LD・一覧・TOP・サイトマップと一致している
- PCとスマートフォンで記事とTOPブログ欄の表示、画像、余白、改行、CTA、横スクロール、リンクを確認している
- 指示された Git 操作と本番公開を完了し、本番URLで対象ページの公開を確認している
- 対象外の未コミット変更をこの変更に含めていない

## 初期情報

- 原稿は会話内で提示された原文。著者と日付は未提供のため JSON-LD に追加しない。FAQ、女の子紹介はない。本文内リンクは `kagoshima-deliveryhealth-blog-private-waiting-room.php` と `kagoshima-deliveryhealth-blog-peaceofmindsupport.php` の2件。
- ブログカテゴリは「求人」。右CTAは「求人情報はコチラ」、リンク先は `./kagoshima-deliveryhealth-blog-privacy-measures.php`。
- 画像5点は作業開始時点でユーザーが配置済み（未追跡）で、いずれも 1000×750。画像パスは原稿指定どおり。
- 作業開始時点で、本件と無関係の未追跡ファイル（`romantic-girls` 画像5点、`Text_blog_data/cosplay.txt`、`records/20261202_CREATE_blog-body-type_20261202_2.md`、`records/20261202_CREATE_blog-cosplay_20261202_4.md`）が存在した。
