# 口コミの書き方ブログのローカル作成

- History: [`20261216_CREATE_blog-review-writing.md`](../20261216_CREATE_blog-review-writing.md)
- Record Date: 2026-12-16
- Sequence: 1
- Status: Verification Pending

## 記録

### 確認済み事実

- 作業ディレクトリは `C:\Codex\FSG\Candy`。編集前のローカル `main` は `3bd84129f80a97ddff1f965550752eeae83ca911` で、ライブ `main` は `6737a5cb294f5fb4694bb445c1325e21221ccdcf`。ローカル独自コミットは 0、ライブ側は 2 件先だった。`git merge --ff-only origin/main` 後の HEAD は `6737a5cb294f5fb4694bb445c1325e21221ccdcf`。
- 指定色 `#648EAA` は既存テーマになかった。`blog.css` に `blog-theme-dusty-blue-648eaa` を追加し、更新キー `d4ed5e8c` を本記事と正式テンプレートへ設定した。既存記事の `blog.css?v=` は変更していない。記事別CSSは作成していない。
- 画像5点はデスクトップの同じ相対パスからコピーし、コピー元は削除していない。JPEG、1000×750。
- `candy-site-state check --target kagoshima-deliveryhealth-blog-review-writing` は `CHECK=OK`、`structure=COMPLETE`、`seo=OK`、`images=OK`、`list=1`、`sitemap=1`、`issues=NONE`。`preview-sitemap-lastmod` と `sync-sitemap-lastmod` は changed=2。更新された `lastmod` は `https://www.55810.com/` と `https://www.55810.com/blog.php`。本記事の `lastmod` は `2026-12-16`。`write` は changed=8。
- ローカル表示は `http://127.0.0.1:8765/` で source HTML をサイトルート相対の確認用コピーから表示した。確認用コピーは削除した。幅1920（clientWidth 1910）では横スクロールなし、`--blog-accent` は `#648EAA`、画像5点の自然寸法は 1000×750、CTAは同じ行（各362×60）。幅390では横スクロールなし、ヒーロー表示幅390、CTAは同じ行（各147×56）。
- ローカルTOPは幅390と幅1920でブログ欄15件、先頭が未経験1ヶ月、末尾が本記事、`ブログ一覧はコチラ` は枠の外、横スクロールなし。枠幅は幅390で390、幅1920で1050。
- 本文リンクは `kagoshima-deliveryhealth-blog-girl-choice.php`。関連記事はブログ3件（`poccharigirl`、`glamourgirl`、`petitegirl`）とエリア3件（`koraicho`、`korimoto`、`jigenjicho`）。JSON-LDは Article と BreadcrumbList。FAQPage、author、datePublished、女の子紹介 ItemList はない。
- `Text_hotel_data/画像データ/kagoshimadaiichihotelkamoike_2.jpg` は commit していない。

### 決定

- 一般カテゴリの固定CTAは、左が「女の子一覧」、右が「本日の出勤情報」。誘導文は「女の子一覧と本日の出勤情報も、あわせてご覧ください。」
- 著者と公開日は原稿にないため JSON-LD に入れない。FAQ と女の子紹介カードは置かない。Aちゃん、Bちゃん、Cちゃんの回答は本文の見出しとして残す。
- `#648EAA` は既存のくすみブルー `#7895AD`、`#5B9DB5` と別テーマにする。既存記事の CSS 更新キーは、範囲外変更と公開操作数の上限を避けるため更新しない。
- 本番公開は `main` への push で行う。

### 結果

- ローカルの記事、一覧、TOP、サイトマップ、生成管理書の確認が完了した。本番公開は未了。

## 現在

- Remaining Work: commit、push、本番公開、本番URLの確認
- Next Action: 対象ファイルだけを commit して `main` へ push し、Actions と本番表示を確認する
