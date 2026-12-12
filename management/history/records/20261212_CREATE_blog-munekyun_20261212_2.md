# 胸キュン体験談ブログの作成と公開 経過記録 20261212_2

- History: [`20261212_CREATE_blog-munekyun.md`](../20261212_CREATE_blog-munekyun.md)
- Record Date: 2026-12-12
- Sequence: 2
- Status: Completed

## 記録

### 確認済み事実

- `C:\Codex\FSG\Candy` の `main` へ `a819b485e8a89899365ad67619de5eca7eb4fd75` を commit し、`cc6cba8d..a819b485` を `origin/main` へ push した。ライブ `main` はこの SHA と一致した。
- GitHub Actions の CANDY Production Deploy run `48928081079` は `completed` / `success`。対象 SHA は `a819b485e8a89899365ad67619de5eca7eb4fd75`。URL は `https://github.com/makotonishikubo0418-cmd/candy/actions/runs/48928081079`。PHP lint と本番入口確認を含む deploy job が成功した。
- 本番 `https://www.55810.com/kagoshima-deliveryhealth-blog-munekyun.php` は HTTP 200、`text/html; charset=UTF-8`。`blog-theme-rose-pink-e8799f`、`blog.css?v=72f5f427`、`robots` は `index`、求人CTA、本文リンク2件がある。FAQPage はない。
- 画像5点は HTTP 200、`image/jpeg`。SHA-256 は commit した JPEG と一致する。`blog.css?v=72f5f427` に `#E8799F` と `blog-theme-rose-pink-e8799f` がある。
- 本番表示は幅1440（clientWidth 1430）と幅390で横スクロールなし。`--blog-accent` は `#E8799F`。画像5点の実寸は1000×750。幅1440のCTAは同じ行で横並び（各362×60）。幅390でも2つのボタンが同じ行（各147×56）。
- 本番トップは HTTP 200。幅1440（clientWidth 1430）と幅390でスタッフブログ欄は15件、先頭がNG話題、末尾が本記事、`ブログ一覧はコチラ` は枠の外、横スクロールなし。枠幅は1440で1050。`blog.php` は HTTP 200で本記事がある。サイトマップの本記事 URL があり、`lastmod` は `2026-12-12`。
- `Text_hotel_data/画像データ/kagoshimadaiichihotelkamoike_2.jpg` は commit していない。公開元は `C:\Codex\FSG\Candy`。

### 結果

- 記事の公開と、本番URL・トップ・ブログ一覧・サイトマップの確認が完了した。

## 現在

- Remaining Work: None
- Next Action: None
