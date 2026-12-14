# プロフィール写真非公開ブログの作成と公開 経過記録 20261214_1

- History: [`20261214_CREATE_blog-private-photo.md`](../20261214_CREATE_blog-private-photo.md)
- Record Date: 2026-12-14
- Sequence: 1
- Status: Completed

## 記録

### 確認済み事実

- `C:\Codex\FSG\Candy` の `main` へ `9b4e0b89dadc53b5d37fc439cf5560d9eca46ecb` を commit し、`ffb3b20a..9b4e0b89` を `origin/main` へ push した。ライブ `main` は `9b4e0b89dadc53b5d37fc439cf5560d9eca46ecb` と一致した。
- 追加した `blog.css` の SHA-256 先頭8桁は `3b1ef972`。新記事と正式テンプレートの `blog.css?v=` は `3b1ef972`。既存記事の `?v=` は変更していない。
- GitHub Actions の CANDY Production Deploy run `49209670601` は `9b4e0b89` に対して `completed` / `success`。URL は `https://github.com/makotonishikubo0418-cmd/candy/actions/runs/49209670601`。deploy job は success、preview は skipped。
- 本番 `https://www.55810.com/kagoshima-deliveryhealth-blog-private-photo.php` は HTTP 200。`blog-theme-blue-gray-8c9fb5`、`blog.css?v=3b1ef972`、`robots` は `index`、一般CTAがある。FAQPage、author、datePublished はない。JSON-LD は2件。H1 は1件。見出しアンカーは scene1 から scene5。
- 画像4点は HTTP 200、JPEG。バイト数と SHA-256 は commit した JPEG と一致する。`blog.css?v=3b1ef972` は HTTP 200 で SHA-256 先頭8桁は `3b1ef972`。本番表示の `--blog-accent` は `#8C9FB5`。
- 本番表示は幅1920（clientWidth 1910）と幅390で横スクロールなし。画像4点の実寸は1000×750。幅1910のCTAは同じ行で横並び（各362×60）。幅390でも2つのボタンが同じ行（各147×56）。ヒーロー画像の表示幅は390で390。
- 本番トップは HTTP 200。幅1910と幅390でスタッフブログ欄は15件、先頭が愛嬌、末尾が本記事、`ブログ一覧はコチラ` は枠の外、横スクロールなし。枠幅は1910で1050、幅390で390。`blog.php` は HTTP 200で本記事がある。サイトマップの本記事 URL、トップ、`blog.php` の `lastmod` は `2026-12-14`。
- 本文リンク2件は本番HTMLにあり、関連記事6件は記事内にある。
- `candy-site-state` の `preview-sitemap-lastmod` と `sync-sitemap-lastmod` は changed=0。`write` は changed=7。`check --target kagoshima-deliveryhealth-blog-private-photo` は `CHECK=OK`、`seo=OK`、`images=OK`、`issues=NONE`。
- `Text_hotel_data/画像データ/kagoshimadaiichihotelkamoike_2.jpg` は commit していない。公開元は `C:\Codex\FSG\Candy`。`C:\Codex\Candy` は変更していない。
- ローカルの `php` は PATH になく、ローカルの `php -l` は未実施。本番 deploy job の成功が、その実行の事前検査通過の証拠である。

### 結果

- 記事の公開と、本番URL・トップ・ブログ一覧・サイトマップの確認が完了した。

## 現在

- Remaining Work: None
- Next Action: None
