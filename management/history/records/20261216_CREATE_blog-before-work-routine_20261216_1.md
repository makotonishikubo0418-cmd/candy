# 出勤前ルーティンブログのローカル作成

- History: [`20261216_CREATE_blog-before-work-routine.md`](../20261216_CREATE_blog-before-work-routine.md)
- Record Date: 2026-12-16
- Sequence: 1
- Status: Verification Pending

## 記録

### 確認済み事実

- 作業ディレクトリは `C:\Codex\FSG\Candy`。ローカル `main` とライブ `main` は `2123d79700bdafa571da48fa0d60346981621628`。ライブには `feature/member-loyalty-mypage` もある。作業ブランチは `main`。
- 指定色 `#E8A04B` の既存テーマはなかった。`blog-theme-honey-orange` は `#D99538` のままとした。共通 CSS に `blog-theme-honey-orange-e8a04b` を追加し、更新キー `97159983` を本記事と正式テンプレートへ設定した。既存記事の `blog.css?v=` は変更していない。
- 画像7点はデスクトップの同じ相対パスからコピーし、コピー元は削除していない。JPEG、1000×750。`_6.jpg` はコーヒーマシン、`_7.jpg` は掃除機。
- `candy-site-state check --target kagoshima-deliveryhealth-blog-before-work-routine` は `CHECK=OK`、`structure=COMPLETE`、`seo=OK`、`images=OK`、`list=1`、`sitemap=1`、`issues=NONE`。`preview-sitemap-lastmod` と `sync-sitemap-lastmod` は changed=0。`write` は changed=7。本記事の `lastmod` は `2026-12-16`。
- ローカル表示は `http://127.0.0.1:8765/`。幅1920（clientWidth 1910）では横スクロールなし、`--blog-accent` は `#E8A04B`、画像7点の自然寸法は 1000×750、CTAは同じ行（各362×60）。幅390では横スクロールなし、ヒーロー表示幅390、CTAは同じ行（各147×56）。
- ローカルTOPは幅390と幅1920でブログ欄15件、先頭が香水、末尾が本記事、`ブログ一覧はコチラ` は枠の外、横スクロールなし。枠幅は幅390で390、幅1920で1050。
- 本文リンクは `kagoshima-deliveryhealth-blog-work-life-balance.php`。関連記事はブログ3件（`slendergirl`、`poccharigirl`、`tallbeautygirl`）とエリア3件（`arata`、`koraicho`、`jigenjicho`）。JSON-LDは Article と BreadcrumbList。FAQPage、author、datePublished、女の子紹介 ItemList はない。
- 求人CTAは左「女の子一覧」（`./girls_list.php`、`blog-cta-link is-primary`）、右「求人情報はコチラ」（`./kagoshima-deliveryhealth-blog-privacy-measures.php`、`blog-cta-link is-secondary`）。誘導文は「女の子一覧と求人情報も、こちらからご覧ください。」
- `Text_hotel_data/画像データ/kagoshimadaiichihotelkamoike_2.jpg` は commit していない。

### 決定

- 著者と公開日は原稿にないため JSON-LD に入れない。FAQ と女の子紹介カードは置かない。
- `#E8A04B` は既存のハニーオレンジ `#D99538` と別テーマにする。既存記事の CSS 更新キーは更新しない。
- 本番公開は `main` への push で行う。

### 結果

- ローカルの記事、一覧、TOP、サイトマップ、生成管理書の確認が完了した。本番公開は未了。`php` コマンドは見つからず、`php -l` は未実施。

## 現在

- Remaining Work: commit、push、本番公開、本番URLの確認、`php -l`
- Next Action: 対象ファイルだけを commit して `main` へ push し、Actions と本番表示を確認する
