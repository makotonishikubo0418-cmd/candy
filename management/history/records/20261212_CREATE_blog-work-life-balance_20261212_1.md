# お仕事とプライベートの切り替えブログの作成と公開 経過記録 20261212_1

- History: [`20261212_CREATE_blog-work-life-balance.md`](../20261212_CREATE_blog-work-life-balance.md)
- Record Date: 2026-12-12
- Sequence: 1
- Status: Completed

## 記録

### 確認済み事実

- `C:\Codex\FSG\Candy` の `main` へ `e063eb46083240a472059b5fe429fd35311d6d58` を commit し、`bf702a2a..e063eb46` を `origin/main` へ push した。ライブ `main` は `e063eb46083240a472059b5fe429fd35311d6d58` と一致した。
- ステージした `blog.css` は LF で、SHA-256 先頭8桁は `fba21e9e`。新記事と正式テンプレートの `blog.css?v=` は `fba21e9e`。既存記事の `?v=` は変更していない。
- GitHub Actions の CANDY Production Deploy run `48949683233` は `e063eb46` に対して `completed` / `success`。URL は `https://github.com/makotonishikubo0418-cmd/candy/actions/runs/48949683233`。deploy job の PHP lint、承認済み配置、本番入口確認は success。preview は skipped。
- 本番 `https://www.55810.com/kagoshima-deliveryhealth-blog-work-life-balance.php` は HTTP 200、`text/html; charset=UTF-8`。`blog-theme-sage-green-8eab96`、`blog.css?v=fba21e9e`、`robots` は `index`、求人CTAがある。FAQPage と author と datePublished はない。H1 は1件。
- 画像5点は HTTP 200、`image/jpeg`。バイト数と SHA-256 は commit した JPEG と一致する。`blog.css?v=fba21e9e` は HTTP 200、`text/css` で `#8EAB96` と `blog-theme-sage-green-8eab96` があり、SHA-256 先頭8桁は `fba21e9e`。
- 本番表示は幅1440（clientWidth 1430）と幅390で横スクロールなし。`--blog-accent` は `#8EAB96`。画像5点の実寸は1000×750。幅1440のCTAは同じ行で横並び（各362×60）。幅390でも2つのボタンが同じ行（各147×56）。
- 本番トップは HTTP 200。幅1440（clientWidth 1430）と幅390でスタッフブログ欄は15件、先頭がハイレベル女子、末尾が本記事、`ブログ一覧はコチラ` は枠の外、横スクロールなし。枠幅は1440で1050、幅390で390。`blog.php` は HTTP 200で本記事がある。サイトマップの本記事 URL があり、`lastmod` は `2026-12-12`。
- 本文リンクと関連記事、求人CTAの公開URLはいずれも HTTP 200。
- `Text_hotel_data/画像データ/kagoshimadaiichihotelkamoike_2.jpg` は commit していない。公開元は `C:\Codex\FSG\Candy`。
- ローカルの `candy-site-state check` は `CHECK=OK`。サイトマップ lastmod の preview と sync は `changed=0`。

### 結果

- 記事の公開と、本番URL・トップ・ブログ一覧・サイトマップの確認が完了した。

## 現在

- Remaining Work: None
- Next Action: None
