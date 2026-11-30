# 美肌女子ブログの作成と公開

- Type: CREATE
- Start Date: 2026-11-30

## 目的

指定原稿の「思わず触れたくなる美しい肌…鹿児島デリヘルキャンディの美肌女子をご紹介♡」一般ブログを、正式なブログ仕様に従ってローカル作成・検証し、許可済みの GitHub 反映と本番公開まで完了する。

## 対象範囲

- 公開URL: `https://www.55810.com/kagoshima-deliveryhealth-blog-beautiful-skin.php`
- slug: `beautiful-skin`
- タイトル: 思わず触れたくなる美しい肌…鹿児島デリヘルキャンディの美肌女子をご紹介♡
- ブログカテゴリ: 一般
- ポイント色: `blog-theme-rose-beige`（基準 `#C58F96`）
- 画像: `HP/imgHtml/new_202601/blog/kagoshima-deliveryhealth-blog-beautiful-skin_1.jpg`〜`_5.jpg`
- 公開PHP、source HTML、dataset、`dataset_base.php`、ブログ一覧、TOP最新15件、サイトマップ、生成管理書、`blog.css` テーマ追加と参照 `v` 同期
- 実施範囲に明示された git add・commit・push と本番公開
- 指定範囲外の既存記事本文、記事別CSS、DB操作、他の未追跡画像は対象外

## 完了条件

- 原稿の見出し、本文、画像、画像説明、指定プロフィールリンクを欠落させず、固定CTA・JSON-LD・一覧・TOP・サイトマップと一致している
- PCとスマートフォンで記事とTOPブログ欄の表示、画像、余白、改行、CTA、横スクロール、リンクを確認している
- `main` へ push し、本番URLで対象ページの公開を確認している
- 対象外の未コミット変更をこの変更に含めていない

## 初期情報

- 原稿はユーザー指定の原文。著者と日付は未提供のため JSON-LD に追加しない。FAQはない。
- 女の子紹介は原稿内の H3 紹介（エミリ・ミホ・ネイロ・カーラ）と指定ブログ画像・プロフィールURLを用いる。店長おすすめブロック／台帳画像の追加公開は対象外。
- ブログカテゴリは「一般」。右CTAは「本日の出勤情報」、リンク先は `./schedule.php`。
- 指定画像5点は作成前からローカルに存在し、いずれも 1000×750。
- 既存 `blog-theme-dusty-pink` は `#C58E9B` のため、指定 `#C58F96` 用に `blog-theme-rose-beige` を新規追加する。
