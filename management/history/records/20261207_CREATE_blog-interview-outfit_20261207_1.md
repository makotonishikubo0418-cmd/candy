# 面接服装ブログの作成と公開

- History: [`20261207_CREATE_blog-interview-outfit.md`](../20261207_CREATE_blog-interview-outfit.md)
- Record Date: 2026-12-07
- Sequence: 1
- Status: Completed

## 記録

### 確認済み事実

- 新規: `HP/kagoshima-deliveryhealth-blog-interview-outfit.php`、`HP/includefile/dataset_kagoshima-deliveryhealth-blog-interview-outfit.php`、`HP/source/kagoshima-deliveryhealth-blog-interview-outfit.html`、画像5点（いずれも JPEG 1000×750）。
- 更新: `HP/css/blog.css`（`blog-theme-dusty-blue-7895ad` を追加。アクセント `#7895AD`）、`HP/includefile/dataset_base.php`、`HP/source/blog.html`、`HP/source/index.html`（最新15件。最古の `mens-hands` を外し、本記事を末尾へ追加）、`HP/sitemap.xml`、新記事と正式テンプレートの `blog.css?v=ef3d28c6`、生成管理書。
- 本文リンク2件は `class="fade"` を付けず、関連記事欄の6件だけ `fade`。JSON-LD は Article と BreadcrumbList。著者と公開日は入れていない。FAQ と女の子紹介カードはない。
- CTA: 導入文「女の子一覧と求人情報も、こちらからご覧ください。」左「女の子一覧」`./girls_list.php`（`blog-cta-link is-primary`）、右「求人情報はコチラ」`./kagoshima-deliveryhealth-blog-privacy-measures.php`（`blog-cta-link is-secondary`）。
- ローカル `127.0.0.1:8765`: 記事は PC（幅1280、clientWidth 1270）とスマートフォン（幅390）で横スクロールなし。アクセント `#7895AD`。画像5点は 1000×750。PC の CTA は横並び（各362×60）。スマートフォンの CTA は横並び（各147×56）。TOPブログ欄は15件、先頭が服装事情、末尾が本記事、横スクロールなし。
- 本番記事 `https://www.55810.com/kagoshima-deliveryhealth-blog-interview-outfit.php`: HTTP 200。タイトル、テーマ、`blog.css?v=ef3d28c6`、求人CTA、本文リンク2件を含む。画像5点は HTTP 200 で、バイト数と SHA-256 がローカルと一致。
- 本番ブラウザ: PC幅1280（clientWidth 1270）で横スクロールなし、`--blog-accent` は `#7895AD`、強調と本文リンクは `#4E6D7B`、画像5点は読込完了で 1000×750、CTA は横並び（各362×60、上端9841）。スマートフォン幅390で横スクロールなし、TOP画の表示は 390×293、CTA は横並び（各147×56、上端9535）。
- 本番TOP: PC幅1280（clientWidth 1270）とスマートフォン幅390でブログリンク15件、先頭が服装事情、末尾が本記事、横スクロールなし。`blog.php` と `sitemap.xml` と TOP に本記事URLがある。
- 公開入口: `ENTRY_CONTRACT_OK=root_200,title,canonical,h1,public_indexable,index_redirect,http_www_redirect,https_non_www_redirect,http_non_www_redirect,direct_host_noindex`。
- Git: `609a3d35b17b17f8acc9f7b503081dfdc190aba1` を `origin/main` へ push。ホテル画像は含めていない。push 後の SHA-256 は作業前と同じ `D15F826805DBAE77F19D5F3CE9BA2FE910F7A5826FC5EAC825B87D5D9B4C545A`。
- デプロイ: Actions run `47794016562`（head SHA `609a3d35b17b17f8acc9f7b503081dfdc190aba1`）は success。`https://github.com/makotonishikubo0418-cmd/candy/actions/runs/47794016562`

### 決定

- 作業と push は、fast-forward 後の `C:\Codex\FSG\Candy` で行う。remote は `https://github.com/makotonishikubo0418-cmd/candy.git`。
- 女の子紹介カードは原稿にないため、女の子情報管理の掲載仕様は記事本文の出典に使わない。
- 未提供の著者と日付は JSON-LD に入れない。FAQPage と ItemList は作らない。
- 記事別CSSは作らず、共通 `blog.css` に `#7895AD` のテーマを追加する。
- `blog.css?v=` の更新は、本記事と正式テンプレートだけとする。既存記事98件は `?v=15ced40f` のままにする。既存テーマの規則は変更しておらず、新しい class を使うのは本記事だけであるため。

### 対応

- 原稿、画像5点、本文リンク2件、公開PHP、dataset、一覧、TOP最新15件、サイトマップ、共通テーマを作成し、ローカルと本番で表示を確認した。
- 公開コミットを `origin/main` へ push し、本番デプロイの完了を確認した。

### 未確認事項

- PHP が PATH にないため、`php -l` は未実施。本番記事は HTTP 200 で、原稿の見出しと本文を表示している。
- ブラウザコンソールのエラー一覧は個別には記録していない。ページと画像5点は HTTP 200 で、DOM 上の画像は読込完了。
- Search Console のインデックス登録は確認していない。
- デプロイログ内の操作件数は、ログに接続情報が出る可能性があるため取得していない。Actions の結論は success。

### 結果

- 指定範囲のローカル作成、検証、GitHub 反映、本番公開は完了した。本番記事と TOP ブログ欄の PC・スマートフォン表示を確認した。

## 現在

- Remaining Work: None
- Next Action: None
