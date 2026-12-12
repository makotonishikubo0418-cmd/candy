# 可愛いの違いブログの作成と公開 経過記録 20261212_2

- History: [`20261212_CREATE_blog-kawaii-difference.md`](../20261212_CREATE_blog-kawaii-difference.md)
- Record Date: 2026-12-12
- Sequence: 2
- Status: Completed

## 記録

### 確認済み事実

- `C:\Codex\FSG\Candy` の `main` へ `79a97c7ccb4c42cbf79b089f985140a4f0b4de77` を commit し、`3f0f8dc8..79a97c7c` を `origin/main` へ push した。ライブ `main` はこの SHA と一致した。
- GitHub Actions の CANDY Production Deploy run `48923856435` は `completed` / `success`。対象 SHA は `79a97c7ccb4c42cbf79b089f985140a4f0b4de77`。
- 本番 `https://www.55810.com/kagoshima-deliveryhealth-blog-kawaii-difference.php` は HTTP 200、`text/html; charset=UTF-8`。`blog-theme-rose-pink-d17c9d`、`blog.css?v=3f65b7d7`、`robots` は `index`、一般CTA、本文リンク2件がある。FAQPage はない。
- 画像6点は HTTP 200、`image/jpeg`。SHA-256 は commit した JPEG と一致する。`blog.css?v=3f65b7d7` に `#D17C9D` と `blog-theme-rose-pink-d17c9d` がある。
- 本番表示は幅1440（clientWidth 1430）と幅390で横スクロールなし。`--blog-accent` は `#D17C9D`。画像6点の実寸は1000×750。幅1440のCTAは同じ行で横並び（各362×60）。幅390でも2つのボタンが同じ行（各147×56）。
- 本番トップは HTTP 200。幅1440（clientWidth 1430）と幅390でスタッフブログ欄は15件、先頭が自分へのご褒美、末尾が本記事、`ブログ一覧はコチラ` は枠の外、横スクロールなし。枠幅は1440で1050。`blog.php` は HTTP 200で本記事がある。サイトマップの本記事 URL があり、`lastmod` の `2026-12-12` がある。
- `Text_hotel_data/画像データ/kagoshimadaiichihotelkamoike_2.jpg` は commit していない。公開元は `C:\Codex\FSG\Candy`。

### 結果

- 記事の公開と、本番URL・トップ・ブログ一覧・サイトマップの確認が完了した。

## 現在

- Remaining Work: None
- Next Action: None
