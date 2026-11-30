# 料金相場ブログの作成と公開

- Type: CREATE
- Start Date: 2026-11-30

## 目的

指定原稿の「鹿児島デリヘルの料金相場は？「安い」と「お得」の違いを考えてみた」一般ブログを、正式なブログ仕様に従ってローカル作成・検証し、許可済みの GitHub 反映と本番公開まで完了する。

## 対象範囲

- 公開URL: `https://www.55810.com/kagoshima-deliveryhealth-blog-price-comparison.php`
- slug: `price-comparison`
- タイトル: 鹿児島デリヘルの料金相場は？「安い」と「お得」の違いを考えてみた
- ブログカテゴリ: 一般
- ポイント色: `blog-theme-antique-gold`（指定 `#A68B5B`／既存CSS実測 `#a27b43`）
- 画像: `HP/imgHtml/new_202601/blog/kagoshima-deliveryhealth-blog-price-comparison_1.jpg`〜`_3.jpg`
- 公開PHP、source HTML、dataset、`dataset_base.php`、ブログ一覧、TOP最新15件、サイトマップ、生成管理書
- 実施範囲に明示された git add・commit・push と本番公開
- 指定範囲外の既存記事本文、記事別CSS、DB操作、本件外の未追跡画像は対象外

## 完了条件

- 原稿の見出し、本文、画像、画像説明、指定リンクを欠落させず、固定CTA・JSON-LD・一覧・TOP・サイトマップと一致している
- PCとスマートフォンで記事とTOPブログ欄の表示、画像、余白、改行、CTA、横スクロール、リンクを確認している
- `main` へ push し、本番URLで対象ページの公開を確認している
- 対象外の未コミット変更をこの変更に含めていない

## 初期情報

- 原稿はユーザー指定の原文。著者と日付は未提供のため JSON-LD に追加しない。FAQと女の子紹介はない。
- ブログカテゴリは「一般」。右CTAは「本日の出勤情報」、リンク先は `./schedule.php`。
- 本文内リンクは料金システム（`./system.php`）1件。
- 指定画像3点は作成前からローカルに未追跡で存在していた。
- 「アンティークゴールド」は既存共通テーマ `blog-theme-antique-gold` を使用する。指定HEX `#A68B5B` と既存アクセント値は一致しない。
