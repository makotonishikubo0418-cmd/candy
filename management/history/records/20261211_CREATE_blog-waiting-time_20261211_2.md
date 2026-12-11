# 待機時間ブログの作成と公開 経過記録 20261211_2

- History: [`20261211_CREATE_blog-waiting-time.md`](../20261211_CREATE_blog-waiting-time.md)
- Record Date: 2026-12-11
- Sequence: 2
- Status: Completed

## 記録

### 確認済み事実

- `C:\Codex\FSG\Candy` の `main` へ `96e69677ffef61b7b36a545eabd2cc3d0ca6df01` を commit し、`9c180808..96e69677` を `origin/main` へ push した。ライブ `main` はこの SHA と一致した。
- GitHub Actions の CANDY Production Deploy run `48734272022` は `completed` / `success`。対象 SHA は `96e69677ffef61b7b36a545eabd2cc3d0ca6df01`。checkout、deployment plan、本番反映前の PHP lint、件数と制限の検証、承認済み操作の反映、production entry contract の確認はいずれも success。
- 本番 `https://www.55810.com/kagoshima-deliveryhealth-blog-waiting-time.php` は HTTP 200。title、canonical の対象URL、`robots` は `index`、`blog-theme-lavender-a68bc4`、`blog.css?v=bda05d38`、求人CTA、本文リンク、関連記事、画像5点の参照がある。FAQPage はない。H1 は1つ。
- 画像5点は HTTP 200、`image/jpeg`。バイト数と SHA-256 は commit した JPEG と一致する。`blog.css?v=bda05d38` に `#A68BC4` と `blog-theme-lavender-a68bc4` がある。
- 本番表示は幅1440（clientWidth 1430）と幅390で横スクロールなし。`--blog-accent` は `#A68BC4`。画像5点の実寸は1000×750。幅1440のCTAは同じ行で横並び（各362×60）。幅390でも2つのボタンが同じ行（各147×56）。
- 本番トップは HTTP 200。幅1280（clientWidth 1270）と幅390でスタッフブログ欄は15件、先頭が体臭・口臭、末尾が本記事、`ブログ一覧はコチラ` は枠の外、横スクロールなし。`blog.php` は HTTP 200で本記事がある。サイトマップの本記事 `lastmod` は `2026-12-11`。
- `Text_hotel_data/画像データ/kagoshimadaiichihotelkamoike_2.jpg` は commit していない。公開元は `C:\Codex\FSG\Candy`。

### 結果

- 記事の公開と、本番URL・トップ・ブログ一覧・サイトマップの確認が完了した。

## 現在

- Remaining Work: None
- Next Action: None
