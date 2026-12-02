# 体型と魅力・求人ブログの作成と公開

- Type: CREATE
- Start Date: 2026-12-02

## 目的

指定原稿の「細ければいいって本当？鹿児島デリヘルキャンディが伝えたい体型と魅力の話」求人ブログを、正式なブログ仕様に従ってローカル作成・検証し、許可済みの GitHub 反映と本番公開まで完了する。

## 対象範囲

- 公開URL: `https://www.55810.com/kagoshima-deliveryhealth-blog-body-type.php`
- slug: `body-type`
- タイトル: 細ければいいって本当？鹿児島デリヘルキャンディが伝えたい体型と魅力の話
- ブログカテゴリ: 求人
- ポイント色: くすみラベンダー `#A58BC5`（`blog-theme-muted-lavender`）
- 画像: `HP/imgHtml/new_202601/blog/kagoshima-deliveryhealth-blog-body-type_1.jpg`〜`_4.jpg`
- 公開PHP、source HTML、dataset、`dataset_base.php`、ブログ一覧、TOP最新15件、サイトマップ、生成管理書、`blog.css` テーマ追加と参照 `v` 同期
- 実施範囲に明示された git add・commit・push と本番公開（各1回）
- 指定範囲外の既存記事本文、記事別CSS、DB操作は対象外

## 完了条件

- 原稿の見出し、本文、画像、画像説明、指定リンクを欠落させず、固定CTA・JSON-LD・一覧・TOP・サイトマップと一致している
- PCとスマートフォンで記事とTOPブログ欄の表示、画像、余白、改行、CTA、横スクロール、リンクを確認している
- `main` へ push し、本番URLで対象ページの公開を確認している
- 対象外の未コミット変更をこの変更に含めていない

## 初期情報

- 原稿はユーザー指定の原文。著者と日付は未提供のため JSON-LD に追加しない。FAQと女の子紹介ブロックはない。
- ブログカテゴリは「求人」。右CTAは「求人情報はコチラ」、リンク先は `./kagoshima-deliveryhealth-blog-privacy-measures.php`。
- 指定画像4点は作成前からローカルに存在し、いずれも 1000×750。
- 本文内リンク先は `kagoshima-deliveryhealth-blog-muchimuchigirl.php`（原稿指定）。
- 作業開始時、別案件の未追跡ファイル（`kagoshima-deliveryhealth-blog-smile_*.jpg`、`Text_blog_data/cosplay.txt`、`20261202_CREATE_blog-cosplay_20261202_4.md`）が存在した。本案件の対象外。
