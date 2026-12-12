# モデル系美女ブログの作成と公開 経過記録 20261212_1

- History: [`20261212_CREATE_blog-model-girls.md`](../20261212_CREATE_blog-model-girls.md)
- Record Date: 2026-12-12
- Sequence: 1
- Status: In Progress

## 記録

### 確認済み事実

- 公開URLの slug `model-girls` は、作業開始時点の PHP、source HTML、dataset、一覧、サイトマップに存在しなかった。
- 画像4点は JPEG、1000×750。公開パスへコピーした。コピー元は削除していない。
- ブログカテゴリは一般。CTAは左「女の子一覧」`./girls_list.php`、右「本日の出勤情報」`./schedule.php`。誘導文は「女の子一覧と本日の出勤情報も、こちらからご覧ください。」
- 原稿に FAQ と女の子紹介カードの指定はない。JSON-LD は Article と BreadcrumbList の2件で、FAQPage と ItemList は出していない。著者と日付は原稿にないため Article に入れてない。
- H2 は目次を除き5件。目次の文言、順序、`#scene1` から `#scene5` は本文と一致する。H1 は1件。
- 本文リンクは `kagoshima-deliveryhealth-blog-petitegirl.php`、`girls.php?no=1460`、`girls.php?no=1016`、`kagoshima-deliveryhealth-blog-gap-moe.php?utm_source=chatgpt.com`、`girls.php?no=951`。関連記事はブログ3件、エリア3件。
- レイラちゃんの画像説明は「♡」の直後に `<br>` を入れ、空行のない1件の説明として表示した。
- ローカルプレビュー `http://127.0.0.1:8766/` で確認した。記事は幅1440（clientWidth 1430）と幅390で横スクロールなし。`--blog-accent` は `#B48EAD`。画像4点の実寸は1000×750で、`currentSrc` は各JPEG。幅1440のCTAは同じ行で横並び（各362×60）。幅390でも2つのボタンが同じ行（各147×56）。
- 同じプレビューのトップは、幅1440（clientWidth 1430）と幅390でスタッフブログ欄15件。先頭は面接不安、末尾は本記事。`ブログ一覧はコチラ` は白枠の外。枠幅は1440で1050、幅390で390。横スクロールなし。
- サイトマップの lastmod は `preview-sitemap-lastmod` と `sync-sitemap-lastmod` が `changed=0`。`candy-site-state check` は `CHECK=OK`。
- ローカルに `php` コマンドの実行確認は、この記録時点では未了。公開PHPとdatasetは既存ブログと同じ形で、`dataset_base.php` は同形の case と `str_replace` を1件追加した。

### 決定

- 既存記事の `blog.css?v=` は変更しない。新しい `v=def6a015` は本記事と正式テンプレートだけに付ける。
- `Text_hotel_data/画像データ/kagoshimadaiichihotelkamoike_2.jpg` は今回の commit に含めない。
- 女の子紹介は本文のプロフィールリンクとして掲載し、店長おすすめカードと ItemList は出さない。

## 現在

- Remaining Work: `main` への commit、push、本番公開の確認
- Next Action: 対象ファイルだけを commit して `origin/main` へ push し、本番デプロイと公開URLを確認する
