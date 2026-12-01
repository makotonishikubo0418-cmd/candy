# 口コミフェラ褒め女の子ブログの作成と公開

- Type: CREATE
- Start Date: 2026-12-01

## 目的

指定原稿の「「バキュームすごい」「極上」…口コミでフェラを褒められてたキャンディの女の子」一般ブログを、正式なブログ仕様に従ってローカル作成・検証し、許可済みの GitHub 反映と本番公開まで完了する。

## 対象範囲

- 公開URL: `https://www.55810.com/kagoshima-deliveryhealth-blog-blowjob-review.php`
- slug: `blowjob-review`
- タイトル: 「バキュームすごい」「極上」…口コミでフェラを褒められてたキャンディの女の子
- ブログカテゴリ: 一般
- ポイント色: `blog-theme-deep-plum`（基準 `#854D70`。既存テーマを使用）
- 画像: `HP/imgHtml/new_202601/blog/kagoshima-deliveryhealth-blog-blowjob-review_1.jpg`〜`_5.jpg`
- 公開PHP、source HTML、dataset、`dataset_base.php`、ブログ一覧、TOP最新15件、サイトマップ、生成管理書
- 実施範囲に明示された git add・commit・push と本番公開
- 指定範囲外の既存記事本文、記事別CSS、DB操作は対象外

## 完了条件

- 原稿の見出し、本文、画像、画像説明、指定リンクを欠落させず、固定CTA・JSON-LD・一覧・TOP・サイトマップと一致している
- PCとスマートフォンで記事とTOPブログ欄の表示、画像、余白、改行、CTA、横スクロール、リンクを確認している
- `main` へ push し、本番URLで対象ページの公開を確認している
- 対象外の未コミット変更をこの変更に含めていない

## 初期情報

- 原稿はユーザー指定の原文。著者は原文末尾で「まいまい」と明示。公開日付フィールドは未提供のため JSON-LD の datePublished は追加しない。FAQはない。店長おすすめ女の子ブロック（ItemList）はなく、本文内のH3紹介とプロフィールリンクのみ。
- ブログカテゴリは「一般」。右CTAは「本日の出勤情報」、リンク先は `./schedule.php`。
- 指定画像5点は作成前からローカルに存在し、いずれも 1000×750。
- 本文内リンク先は `girls.php?no=1133` / `106` / `425` / `410`。
