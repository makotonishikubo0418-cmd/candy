# 初出勤ブログの作成と公開

- Type: CREATE
- Date: 2026-12-07
- History: [20261207_CREATE_blog-first-day.md](../20261207_CREATE_blog-first-day.md)

## 内容

求人ブログ `first-day` を新規作成し、ローカル検証、GitHub `main` への push、本番URLでの表示確認まで行った。

## 実施結果

- 新規: `HP/kagoshima-deliveryhealth-blog-first-day.php`、`HP/includefile/dataset_kagoshima-deliveryhealth-blog-first-day.php`、`HP/source/kagoshima-deliveryhealth-blog-first-day.html`、画像4点（いずれも 1000×750）。
- 更新: `HP/css/blog.css`（`blog-theme-rose-beige-b58a78` を追加。既存 `blog-theme-rose-beige` の `#C58F96` は変更していない）、`HP/includefile/dataset_base.php`、`HP/source/blog.html`、`HP/source/index.html`（最新15件。最古の `smile.php` を外し、本記事を末尾へ追加）、`HP/sitemap.xml`、`blog.css?v=65a2abf2` の参照同期、生成管理書。
- 本文リンク2件は `class="fade"` を付けず、関連記事欄の6件だけ `fade`。JSON-LD は Article と BreadcrumbList。著者と公開日は入れていない。FAQ と女の子紹介カードはない。
- CTA: 導入文「女の子一覧と求人情報も、こちらからご覧ください。」左「女の子一覧」`./girls_list.php`（`blog-cta-link is-primary`）、右「求人情報はコチラ」`./kagoshima-deliveryhealth-blog-privacy-measures.php`（`blog-cta-link is-secondary`）。
- ローカル `127.0.0.1:8765`: 記事PC（幅1910）とスマホ（幅390）で横スクロールなし、アクセント `#B58A78`、画像4点 1000×750、CTA は横並び。TOPブログ欄は15件、先頭が退店事情、末尾が本記事、横スクロールなし。
- 本番記事 `https://www.55810.com/kagoshima-deliveryhealth-blog-first-day.php`: HTTP 200。タイトル、テーマ、`blog.css?v=65a2abf2`、求人CTA、本文リンク2件を含む。画像4点は HTTP 200 で、バイト数と SHA-256 がローカルと一致。
- 本番ブラウザ: PC幅1270で横スクロールなし、アクセント `#B58A78`、画像4点 1000×750、CTA は横並び（各362×60、上端3120）。スマホ幅390で横スクロールなし、画像4点読込済み、CTA は横並び（各147×56、上端8872）。
- 本番TOP: PC幅1270と幅528でブログリンク15件、先頭が退店事情、末尾が本記事、横スクロールなし。`blog.php` と `sitemap.xml` に本記事URLがある。
- Git: `77e4276aa8536ee02c24d9fd94682750f1bee3ce` を `origin/main` へ push。対象外の既存削除と未追跡ファイルは含めていない。
- デプロイ: Actions run `47766522995`（head SHA `77e4276aa8536ee02c24d9fd94682750f1bee3ce`）の開始を確認した。その後の conclusion は GitHub API が 403 となり再取得していない。本番URLの内容は上記のとおり確認済み。

## 未確認

- Actions run `47766522995` の最終 conclusion。
- 本番ブラウザのコンソールエラー一覧。画像とページは HTTP 200 で、DOM 上の画像4点は読込完了。
