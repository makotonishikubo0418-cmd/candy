# 年上の男性ブログの作成と公開 経過記録 20261212_1

- History: [`20261212_CREATE_blog-older-men.md`](../20261212_CREATE_blog-older-men.md)
- Record Date: 2026-12-12
- Sequence: 1
- Status: Completed

## 記録

### 確認済み事実

- `C:\Codex\FSG\Candy` の `main` へ `b3ced2b2f9808438a2ead15a66ffdda41516d920` を commit し、`a9b9a511..b3ced2b2` を `origin/main` へ push した。ライブ `main` は `b3ced2b2f9808438a2ead15a66ffdda41516d920` と一致した。
- ステージした `blog.css` は LF で、SHA-256 先頭8桁は `ecef3b5d`。新記事と正式テンプレートの `blog.css?v=` は `ecef3b5d`。既存記事の `?v=` は変更していない。
- GitHub Actions の CANDY Production Deploy run `48952150178` は `b3ced2b2` に対して `completed` / `success`。URL は `https://github.com/makotonishikubo0418-cmd/candy/actions/runs/48952150178`。deploy job は success、preview は skipped。
- 本番 `https://www.55810.com/kagoshima-deliveryhealth-blog-older-men.php` は HTTP 200、`text/html; charset=UTF-8`。`blog-theme-dusty-purple-8d7ba8`、`blog.css?v=ecef3b5d`、`robots` は `index`、一般CTAがある。FAQPage と author と datePublished はない。H1 は1件。
- 画像5点は HTTP 200、`image/jpeg`。バイト数と SHA-256 は commit した JPEG と一致する。`blog.css?v=ecef3b5d` は HTTP 200、`text/css` で `#8D7BA8` と `blog-theme-dusty-purple-8d7ba8` があり、SHA-256 先頭8桁は `ecef3b5d`。
- 本番表示は幅1440（clientWidth 1430）と幅390で横スクロールなし。`--blog-accent` は `#8D7BA8`。画像5点の実寸は1000×750。幅1440のCTAは同じ行で横並び（各362×60）。幅390でも2つのボタンが同じ行（各147×56）。表の幅は幅390で354。
- 本番トップは HTTP 200。幅1440（clientWidth 1430）と幅390でスタッフブログ欄は15件、先頭がしつこいお客様、末尾が本記事、`ブログ一覧はコチラ` は枠の外、横スクロールなし。枠幅は1440で1050、幅390で390。`blog.php` は HTTP 200で本記事がある。サイトマップの本記事 URL があり、`lastmod` は `2026-12-12`。
- 本文リンク2件は本番HTMLにあり、関連記事6件は記事内にある。
- `Text_hotel_data/画像データ/kagoshimadaiichihotelkamoike_2.jpg` は commit していない。公開元は `C:\Codex\FSG\Candy`。
- ローカルの `candy-site-state check` は `CHECK=OK`。サイトマップ lastmod の preview と sync は `changed=0`。ブログテンプレート check は `CHECK_OK`。

### 結果

- 記事の公開と、本番URL・トップ・ブログ一覧・サイトマップの確認が完了した。

## 現在

- Remaining Work: None
- Next Action: None
