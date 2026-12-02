# コスプレ衣装ブログの作成と公開

- Type: CREATE
- Start Date: 2026-12-02

## 目的

指定原稿の「キャンディにはどんなコスプレ衣装がある？全8種類をまとめてご紹介！」ブログを、正式なブログ仕様に従ってローカル作成・検証し、許可された範囲で GitHub 反映と本番公開まで完了する。

## 対象範囲

- 公開URL: `https://www.55810.com/kagoshima-deliveryhealth-blog-cosplay.php`
- slug: `cosplay`
- タイトル: キャンディにはどんなコスプレ衣装がある？全8種類をまとめてご紹介！
- ブログカテゴリ: 一般
- ポイント色: チェリーレッド `#C83D59`（`blog-theme-cherry-red`）
- 原文: `Text_blog_data/cosplay.txt`
- 画像: `HP/imgHtml/new_202601/blog/kagoshima-deliveryhealth-blog-cosplay_1.jpg`（TOP画）、`_2.jpg`〜`_9.jpg`（文中画像）
- 公開PHP、source HTML、dataset、`dataset_base.php`、ブログ一覧、TOP最新15件、サイトマップ、生成管理書、`blog.css` テーマ追加と参照 `v` 同期
- 指定範囲外の既存記事本文、記事別CSS、DB操作は対象外

## 完了条件

- 原稿の見出し、本文、画像、画像説明、指定リンクを欠落・変更させず、固定CTA・JSON-LD・一覧・TOP・サイトマップと一致している
- PCとスマートフォンで記事とTOPブログ欄の表示、画像、余白、改行、CTA、横スクロール、リンクを確認している
- 許可された Git 操作と本番公開を完了し、本番URLで対象ページの公開を確認している
- 対象外の未コミット変更をこの変更に含めていない

## 初期情報

- 原稿の保存先ファイルは当初存在せず、ユーザー指示により会話内で提示済みの原文を `Text_blog_data/cosplay.txt` へそのまま保存した。
- 原稿内の画像指示ブロックにある TOP画の `_9.jpg` は、ユーザーが `_1.jpg` へ訂正した。
- 著者と日付は未提供のため JSON-LD に追加しない。FAQと女の子紹介ブロックはない。
- 本文内リンク先は `kagoshima-deliveryhealth-blog-option.php`（存在確認済み）。
