# 生理・体調不良ブログの作成と公開 経過記録 20261214_1

- History: [`20261214_CREATE_blog-period-health.md`](../20261214_CREATE_blog-period-health.md)
- Record Date: 2026-12-14
- Sequence: 1
- Status: Completed

## 記録

### 確認済み事実

- `C:\Codex\FSG\Candy` の `main` へ `89f905921ec725f8cd8dc2927776b10455fdb3ff` を commit し、`ff6c25a6..89f90592` を `origin/main` へ push した。ライブ `main` は `89f905921ec725f8cd8dc2927776b10455fdb3ff` と一致した。
- 追加した `blog.css` の SHA-256 先頭8桁は `d3ffa445`。新記事と正式テンプレートの `blog.css?v=` は `d3ffa445`。既存記事の `?v=` は変更していない。
- 指定色 `#B58C9D` は既存の `blog-theme-dusty-rose`（`#D58D9F`）と異なるため、`blog-theme-dusty-rose-b58c9d` を追加した。
- 「なんてこともありますよね。」は原稿に2か所ある。画像5の説明が検温の再測定なので、発熱の段落の直下に置いた。
- GitHub Actions の CANDY Production Deploy run `49214367565` は `89f90592` に対して `completed` / `success`。URL は `https://github.com/makotonishikubo0418-cmd/candy/actions/runs/49214367565`。deploy job は success、preview は skipped。
- 本番 `https://www.55810.com/kagoshima-deliveryhealth-blog-period-health.php` は HTTP 200。`blog-theme-dusty-rose-b58c9d`、`blog.css?v=d3ffa445`、`robots` は `index`、求人CTAがある。FAQPage、author、datePublished はない。JSON-LD は2件。H1 は1件。見出しアンカーは scene1 から scene6。
- 画像5点は HTTP 200、JPEG。バイト列の SHA-256 は commit した JPEG と一致する。`blog.css?v=d3ffa445` は HTTP 200 で、ローカル `blog.css` とバイト一致し、SHA-256 先頭8桁は `d3ffa445`。本番表示の `--blog-accent` は `#B58C9D`。
- 本番表示は幅1920（clientWidth 1910）と幅390で横スクロールなし。画像5点の実寸は1000×750。幅1910のCTAは同じ行で横並び（各362×60）。幅390でも2つのボタンが同じ行（各147×56）。ヒーロー画像の表示幅は390で390。
- 本番トップは HTTP 200。幅1910と幅390でスタッフブログ欄は15件、先頭が姫予約、末尾が本記事、`ブログ一覧はコチラ` は枠の外、横スクロールなし。枠幅は1910で1050、幅390で390。隣接は姉妹店情報。`blog.php` は HTTP 200で本記事が1件ある。サイトマップの本記事 `lastmod` は `2026-12-14`。
- 本文リンクは `kagoshima-deliveryhealth-blog-female-staff.php`。関連記事はブログ3件（`glamourgirl`、`slendergirl`、`tallbeautygirl`）とエリア3件（`jiyugaoka`、`koraicho`、`yoshino`）。
- `candy-site-state` の `preview-sitemap-lastmod` と `sync-sitemap-lastmod` は changed=0。`write` は changed=7。`check --target kagoshima-deliveryhealth-blog-period-health` は `CHECK=OK`、`seo=OK`、`images=OK`、`issues=NONE`。
- `Text_hotel_data/画像データ/kagoshimadaiichihotelkamoike_2.jpg` は commit していない。公開元は `C:\Codex\FSG\Candy`。`C:\Codex\Candy` は変更していない。
- ローカルの `php` は PATH になく、ローカルの `php -l` は未実施。本番 deploy job の成功が、その実行の事前検査通過の証拠である。

### 決定

- 求人カテゴリの固定CTAは、左が「女の子一覧」、右が「求人情報はコチラ」。誘導文は「女の子一覧と求人情報も、こちらからご覧ください。」
- 著者と公開日は原稿にないため JSON-LD に入れない。FAQ と女の子紹介カードは置かない。

### 結果

- 記事の公開と、本番URL・トップ・ブログ一覧・サイトマップの確認が完了した。

## 現在

- Remaining Work: None
- Next Action: None
