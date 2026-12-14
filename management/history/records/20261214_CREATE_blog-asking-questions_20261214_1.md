# 「分かりました！」ブログの作成と公開 経過記録 20261214_1

- History: [`20261214_CREATE_blog-asking-questions.md`](../20261214_CREATE_blog-asking-questions.md)
- Record Date: 2026-12-14
- Sequence: 1
- Status: Completed

## 記録

### 確認済み事実

- `C:\Codex\FSG\Candy` の `main` へ `79861043666fffeb4e190625b3304a2fae5547c4` を commit し、`d82f0bdf..79861043` を `origin/main` へ push した。ライブ `main` は `79861043666fffeb4e190625b3304a2fae5547c4` と一致した。
- 追加した `blog.css` の SHA-256 先頭8桁は `2ff57cb0`。新記事と正式テンプレートの `blog.css?v=` は `2ff57cb0`。既存記事の `?v=` は変更していない。
- GitHub Actions の CANDY Production Deploy run `49206672924` は `79861043` に対して `completed` / `success`。URL は `https://github.com/makotonishikubo0418-cmd/candy/actions/runs/49206672924`。deploy job は success、preview は skipped。
- 本番 `https://www.55810.com/kagoshima-deliveryhealth-blog-asking-questions.php` は HTTP 200。`blog-theme-camel-beige-d4a373`、`blog.css?v=2ff57cb0`、`robots` は `index`、求人CTAがある。FAQPage、ItemList、author、datePublished はない。JSON-LD は2件。H1 は1件。見出しアンカーは scene1 から scene6。
- 画像6点は HTTP 200、JPEG。バイト数と SHA-256 は commit した JPEG と一致する。`blog.css?v=2ff57cb0` は HTTP 200 で `#D4A373` と `blog-theme-camel-beige-d4a373` があり、SHA-256 先頭8桁は `2ff57cb0`。
- 本番表示は幅1920（clientWidth 1910）と幅390で横スクロールなし。`--blog-accent` は `#D4A373`。画像6点の実寸は1000×750。幅1910のCTAは同じ行で横並び（各362×60）。幅390でも2つのボタンが同じ行（各147×56）。ヒーロー画像の表示幅は390で390。
- 本番トップは HTTP 200。幅1910と幅390でスタッフブログ欄は15件、先頭が初めて電話する方へ、末尾が本記事、`ブログ一覧はコチラ` は枠の外、横スクロールなし。枠幅は1910で1050、幅390で390。`blog.php` は HTTP 200で本記事がある。サイトマップの本記事 URL、トップ、`blog.php` の `lastmod` は `2026-12-14`。
- 本文リンク2件は本番HTMLにあり、関連記事6件は記事内にある。
- `Text_hotel_data/画像データ/kagoshimadaiichihotelkamoike_2.jpg` は commit していない。公開元は `C:\Codex\FSG\Candy`。`C:\Codex\Candy` の作業差分は変更していない。
- ローカルの `php` は PATH になく、ローカルの `php -l` は未実施。

### 結果

- 記事の公開と、本番URL・トップ・ブログ一覧・サイトマップの確認が完了した。

## 現在

- Remaining Work: None
- Next Action: None
