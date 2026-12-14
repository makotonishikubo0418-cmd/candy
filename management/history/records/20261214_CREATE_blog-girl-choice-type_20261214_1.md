# 女の子の選び方ブログの作成と公開 経過記録 20261214_1

- History: [`20261214_CREATE_blog-girl-choice-type.md`](../20261214_CREATE_blog-girl-choice-type.md)
- Record Date: 2026-12-14
- Sequence: 1
- Status: Completed

## 記録

### 確認済み事実

- `C:\Codex\FSG\Candy` の `main` へ `275036ee6a9dd5d93fddba2fbb42ecd505fa24a7` を commit し、`cbdc439e..275036ee` を `origin/main` へ push した。ライブ `main` は `275036ee6a9dd5d93fddba2fbb42ecd505fa24a7` と一致した。
- ポイント色 `#D48FA6` は既存の `blog-theme-soft-dusty-pink` を使用した。`blog.css` は変更していない。記事別CSSは作成していない。
- 画像5点はデスクトップの同じ相対パスからコピーし、コピー元は削除していない。JPEG、1000×750。
- commit 前の `candy-site-state check --target kagoshima-deliveryhealth-blog-girl-choice-type` は `CHECK=OK`、`seo=OK`、`images=OK`、`issues=NONE`。`preview-sitemap-lastmod` と `sync-sitemap-lastmod` は changed=0。`write` は changed=7。
- commit 後、対象外の `Text_hotel_data/画像データ/kagoshimadaiichihotelkamoike_2.jpg` が未コミットのまま残っているため、再実行した check は台帳の `content_drift` で `CHECK=FAIL` になった。同じ実行の対象ページは `structure=COMPLETE`、`seo=OK`、`images=OK`、`list=1`、`sitemap=1`、`issues=NONE`。
- GitHub Actions の CANDY Production Deploy run `49218283888` は `275036ee` に対して `completed` / `success`。URL は `https://github.com/makotonishikubo0418-cmd/candy/actions/runs/49218283888`。deploy job は success、preview は skipped。PHP lint、plan token、本番入口契約の各 step は success。
- 本番 `https://www.55810.com/kagoshima-deliveryhealth-blog-girl-choice-type.php` は HTTP 200。`blog-theme-soft-dusty-pink`、`robots` は `index`、一般CTAがある。FAQPage、author、datePublished はない。JSON-LD は2件。H1 は1件。見出しは scene1 から scene7。
- 画像5点は HTTP 200、JPEG。バイト列の SHA-256 は commit した JPEG と一致する。本番表示の `--blog-accent` は `#D48FA6`。実寸は1000×750。
- 本番表示は幅1920（clientWidth 1910）と幅390で横スクロールなし。幅1910のCTAは同じ行で横並び（各362×60）。幅390でも2つのボタンが同じ行（各147×56）。ヒーロー画像の表示幅は390で390。
- 本番トップは HTTP 200。幅1910と幅390でスタッフブログ欄は15件、先頭がお買い物プレゼン、末尾が本記事、`ブログ一覧はコチラ` は枠の外、横スクロールなし。枠幅は1910で1050、幅390で390。`blog.php` は HTTP 200で本記事が1件ある。サイトマップの本記事 `lastmod` は `2026-12-14`。
- 本文リンクは `kagoshima-deliveryhealth-blog-shimei-change.php` と `kagoshima-deliveryhealth-blog-perfume.php`。関連記事はブログ3件（`shiroutogirl`、`glamourgirl`、`tallbeautygirl`）とエリア3件（`kinkocho`、`koraicho`、`korimoto`）。
- ローカルの `php` は PATH にない。ローカルの `php -l` は未実施。本番 deploy job の PHP lint step の成功が、その実行の事前検査通過の証拠である。
- `Text_hotel_data/画像データ/kagoshimadaiichihotelkamoike_2.jpg` は commit していない。

### 決定

- 一般カテゴリの固定CTAは、左が「女の子一覧」、右が「本日の出勤情報」。誘導文は「女の子一覧と本日の出勤情報も、あわせてご覧ください。」
- 著者と公開日は原稿にないため JSON-LD に入れない。FAQ と女の子紹介カードは置かない。

### 結果

- 記事の公開と、本番URL・トップ・ブログ一覧・サイトマップの確認が完了した。

## 現在

- Remaining Work: None
- Next Action: None
