# 敬語とタメ口ブログの作成と公開

- Type: CREATE
- Start Date: 2026-12-16

## 目的

指定原稿の「敬語とタメ口、どっちが心地いい？女の子たちの本音を聞いてみました♡」を、正式なブログ仕様に従ってローカル作成・検証し、ユーザーが指示した範囲で GitHub 反映と本番公開まで完了する。

## 対象範囲

- 公開URL: `https://www.55810.com/kagoshima-deliveryhealth-blog-keigo-tameguchi.php`
- slug: `keigo-tameguchi`
- タイトル: 敬語とタメ口、どっちが心地いい？女の子たちの本音を聞いてみました♡
- ブログカテゴリ: 一般
- ポイント色: ラベンダーパープル `#9678C6`（`blog-page blog-theme-deep-pink blog-theme-lavender-purple-9678c6`）
- 画像: `HP/imgHtml/new_202601/blog/kagoshima-deliveryhealth-blog-keigo-tameguchi_1.jpg` から `_5.jpg`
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

- 原稿は依頼メッセージの原文。著者、日付、FAQ、女の子紹介カードの指定はない。まいまいは原稿中のスタッフ名である。回答者6名は原稿中の匿名であり、女の子台帳の公開レコードではない。
- ブログカテゴリは「一般」。左CTAは「女の子一覧」、リンク先は `./girls_list.php`。右CTAは「本日の出勤情報」、リンク先は `./schedule.php`。
- 本文リンクは「女の子は初対面の男性のどこを見ているの？」が `https://www.55810.com/kagoshima-deliveryhealth-blog-first-impression.php`、「会話が楽しい女の子3人をご紹介♡」が `https://www.55810.com/kagoshima-deliveryhealth-blog-fun-conversation.php`。矢印記号はリンク範囲に含まれない。
- 画像2から4は説明文を表示しない。画像5の説明文は「敬語が行方不明になる瞬間です🤣」。
- 既存の `blog-theme-lavender-purple` は `#9575B5` であり、指定の `#9678C6` ではない。
- 作業開始時、ライブ `main` と `C:\Codex\FSG\Candy` の `main` は `c9c3993820ab7fe0414ffd8bfaa5ee82ad39f423`。作業ブランチは `main`。`C:\Codex\Candy` の HEAD は別SHAであり、この案件の作業場所ではない。
