# 男性の手元ブログの作成と公開

- Type: CREATE
- Start Date: 2026-12-03

## 目的

指定原稿の「男性の皆さん、その手元見られていますよ！？キャンディの女の子に聞いたリアルな本音♡」一般ブログを、正式なブログ仕様に従ってローカル作成・検証し、ユーザーが指示した範囲で GitHub 反映と本番公開まで完了する。

## 対象範囲

- 公開URL: `https://www.55810.com/kagoshima-deliveryhealth-blog-mens-hands.php`
- slug: `mens-hands`
- タイトル: 男性の皆さん、その手元見られていますよ！？キャンディの女の子に聞いたリアルな本音♡
- ブログカテゴリ: 一般
- ポイント色: スモーキーブルー `#607D9B`（新規テーマ `blog-theme-muted-smoky-blue`）
- 画像: `HP/imgHtml/new_202601/blog/kagoshima-deliveryhealth-blog-mens-hands_1.jpg`（TOP画）、`_2.jpg`、`_3.jpg`（文中画像）
- 公開PHP、source HTML、dataset、`dataset_base.php`、ブログ一覧、TOP最新15件、サイトマップ、生成管理書、`blog.css` テーマ追加と参照 `v` 同期
- 実施範囲（ユーザー指示）: ローカル作成・検証、git add・commit・push、git add・commit・push（指示文に2回記載）、本番公開
- 指定範囲外の既存記事本文、記事別CSS、DB操作は対象外

## 完了条件

- 原稿の見出し、本文、画像、画像説明、指定リンクを欠落・変更させず、固定CTA・JSON-LD・一覧・TOP・サイトマップと一致している
- PCとスマートフォンで記事とTOPブログ欄の表示、画像、余白、改行、CTA、横スクロール、リンクを確認している
- 指示された Git 操作と本番公開を完了し、本番URLで対象ページの公開を確認している
- 対象外の未コミット変更をこの変更に含めていない

## 初期情報

- 原稿は会話内で提示された原文。著者・日付・FAQ・女の子紹介ブロック（名前・プロフィールリンク・紹介画像）は原稿にない。女の子の発言は「Lちゃん」「Hちゃん」「Eちゃん」「Rちゃん」のイニシャル表記のみで、女の子情報台帳は使用しない。
- ブログカテゴリは「一般」。右CTAは「本日の出勤情報」、リンク先は `./schedule.php`。
- 画像3点は作業開始時点でユーザーが配置済み（未追跡）で、いずれも 1000×750。
- 外部リンクは原稿指定の `https://cancam.jp/archives/1086709?utm_source=chatgpt.com`（クエリ付き）で、リンク範囲は「CanCam｜手フェチとは？手フェチな人の心理やドキドキする瞬間・仕草♡」。
- 既存テーマ `blog-theme-smoky-blue` の基準色は `#547FA1` で指定色 `#607D9B` と異なり、既存記事が使用しているため変更せず、新規テーマを追加する。
- 作業開始時点で、本件と無関係の未追跡ファイル（`Text_blog_data/cosplay.txt`、`records/20261202_CREATE_blog-body-type_20261202_2.md`、`records/20261202_CREATE_blog-cosplay_20261202_4.md`）が存在した。
