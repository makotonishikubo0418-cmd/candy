# 清楚系の個性ブログの作成と公開

- Type: CREATE
- Start Date: 2026-12-04

## 目的

指定原稿の「清楚系っておとなしいだけじゃない♡ キャンディの個性豊かな清楚系女子」一般ブログを、正式なブログ仕様に従ってローカル作成・検証し、ユーザーが指示した範囲で GitHub 反映と本番公開まで完了する。

## 対象範囲

- 公開URL: `https://www.55810.com/kagoshima-deliveryhealth-blog-seiso-personality.php`
- slug: `seiso-personality`
- タイトル: 清楚系っておとなしいだけじゃない♡ キャンディの個性豊かな清楚系女子
- ブログカテゴリ: 一般
- ポイント色: ダスティブルー `#7895B2`（`blog-theme-dusty-blue-7895b2`）
- 画像: `HP/imgHtml/new_202601/blog/kagoshima-deliveryhealth-blog-seiso-personality_1.jpg`（TOP画）、`_2.jpg`・`_3.jpg`・`_4.jpg`（フワリちゃん・ナギサちゃん・ヒマリちゃん見出し直下）
- 公開PHP、source HTML、dataset、`dataset_base.php`、ブログ一覧、TOP最新15件、サイトマップ、生成管理書、`blog.css` テーマ追加と参照 `v` 同期
- 実施範囲（ユーザー指示）: ローカル作成・検証、git add・commit・push（重複記載のため作業完了後に1回）、本番公開
- 指定範囲外の既存記事本文、記事別CSS、DB操作は対象外

## 完了条件

- 原稿の見出し、本文、強調、絵文字、記号、画像、画像説明、本文内リンク4件を変更・欠落させず、固定CTA・JSON-LD・一覧・TOP・サイトマップと一致している
- PCとスマートフォンで記事とTOPブログ欄の表示、画像、余白、改行、CTA、横スクロール、リンクを確認している
- 指示された Git 操作（1回）と本番公開を完了し、本番URLで対象ページの公開を確認している
- 対象外の未コミット変更をこの変更に含めていない

## 初期情報

- 原稿は会話内で提示された原文。原稿内の「？」は本文の表現であり、質問ではないとユーザーが明示した。著者と日付は未提供のため JSON-LD に追加しない。FAQ はない。本文内リンクは `kagoshima-deliveryhealth-blog-seiso-girls.php`、`girls.php?no=1382`・`no=67`・`no=139` の4件。
- ブログカテゴリは「一般」。右CTAは「本日の出勤情報」、リンク先は `./schedule.php`。
- 画像4点は作業開始時点でユーザーが配置済み（未追跡）で、いずれも 1000×750。画像パスは原稿指定どおり。
- ユーザー指定の管理書パス `C:\Codex\FSG\Candy\...` は古い複製で、現行リポジトリは `C:\Codex\Candy`（HEAD と GitHub `main` が一致）。作業と検証は現行リポジトリの管理書で行った。
- 作業開始時点で、本件と無関係の未追跡ファイル（`Text_blog_data/cosplay.txt`、`records/20261202_CREATE_blog-body-type_20261202_2.md`、`records/20261202_CREATE_blog-cosplay_20261202_4.md`）が存在した。
