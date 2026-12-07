# 差し入れブログの作成と公開

- Type: CREATE
- Start Date: 2026-12-07

## 目的

指定原稿の「差し入れって何が喜ばれる？鹿児島デリヘルキャンディの女性たちに本音を聞いてみました♡」を、正式なブログ仕様に従ってローカル作成・検証し、ユーザーが指示した範囲で GitHub 反映と本番公開まで完了する。

## 対象範囲

- 公開URL: `https://www.55810.com/kagoshima-deliveryhealth-blog-present.php`
- slug: `present`
- タイトル: 差し入れって何が喜ばれる？鹿児島デリヘルキャンディの女性たちに本音を聞いてみました♡
- ブログカテゴリ: 一般
- ポイント色: ローズピンク `#D88C9A`（`blog-theme-deep-pink blog-theme-rose-pink-d88c9a`）
- 画像: `HP/imgHtml/new_202601/blog/kagoshima-deliveryhealth-blog-present_1.jpg`（TOP画）、`_2.jpg`（手元にお菓子がある文の直下）、`_3.jpg`（採れたてのお野菜の直下）、`_4.jpg`（出稼ぎの荷物の文の直下）、`_5.jpg`（何が欲しいの文の直下）
- 本文リンク: 「女性はどんなひと言が嬉しい？ キャンディの女性たちの本音はこちら♡」から `https://www.55810.com/kagoshima-deliveryhealth-blog-words-that-make-women-happy.php`、「写メ日記から知る女性たちの意外な一面はこちら♡」から `https://www.55810.com/kagoshima-deliveryhealth-blog-photo-diary-charm.php`
- 公開PHP、source HTML、dataset、`dataset_base.php`、ブログ一覧、TOP最新15件、サイトマップ、生成管理書、`blog.css` テーマ追加と参照 `v` 同期
- 実施範囲（ユーザー指示）: ローカル作成・検証、git add・commit・push、本番公開
- 指定範囲外の既存記事本文、記事別CSS、DB操作、作業開始前からある無関係な削除は対象外

## 完了条件

- 原稿の見出し、本文、強調、絵文字、記号、画像、画像説明を変更・欠落させず、固定CTA・JSON-LD・一覧・TOP・サイトマップと一致している
- PCとスマートフォンで記事とTOPブログ欄の表示、画像、余白、改行、CTA、横スクロール、リンクを確認している
- 指示された Git 操作と本番公開を完了し、本番URLで対象ページの公開を確認している
- 対象外の未コミット変更をこの変更に含めていない

## 初期情報

- 原稿は会話内で提示された原文。原稿内に「？」が含まれる。ユーザーの指示は作成・公開であり、疑問符は原稿本文の表現として扱った。著者、日付、女の子紹介カードの指定はない。FAQ はない。
- ブログカテゴリは「一般」。左CTAは「女の子一覧」、リンク先は `./girls_list.php`。右CTAは「本日の出勤情報」、リンク先は `./schedule.php`。
- 画像5点のパスと画像コメントは原稿指定どおり。設置指示コメントと `-` の仕切り線は記事に含めない。
- 既存テーマに `#D88C9A` はない。近い `#D98C9B` の既存テーマは変更せず、`blog-theme-rose-pink-d88c9a` を追加する。
- ユーザー指定パス `C:\Codex\FSG\Candy\management\specs\BLOG_CREATION.md` は 2026-10-14 版で、ポイント色とブログカテゴリの欄がない。作業リポジトリ `C:\Codex\Candy` の同書は 2026-11-05 版で、依頼の指定欄と一致する。公開対象サイトとリンク先は `C:\Codex\Candy` にある。作業は `C:\Codex\Candy` で行う。
- 作業開始時点で、本件と無関係の削除と未追跡ファイルが作業ツリーに存在した。
