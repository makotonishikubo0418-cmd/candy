# ブログ判断材料記事の本番公開

- History: [`20261216_CREATE_blog-blog-selection.md`](../20261216_CREATE_blog-blog-selection.md)
- Record Date: 2026-12-16
- Sequence: 1
- Status: Completed

## 記録

### 確認済み事実

- 公開コミットは `17070c338e8ed89c6c3fd1b9a5b59415d74fbfc2`。`main` へ push した。履歴記録のコミットは別途 `[skip ci]` で送る。
- Actions は成功。Run は `49733638021`、URL は `https://github.com/makotonishikubo0418-cmd/candy/actions/runs/49733638021`。deploy ジョブは成功し、preview は skipped。PHP lint、本番入口契約、承認済み配置の各ステップは成功した。
- 本番 `https://www.55810.com/kagoshima-deliveryhealth-blog-blog-selection.php` は HTTP 200、`text/html; charset=UTF-8`。タイトルと H1 は指定の記事タイトル、`robots=index`、`blog-theme-dusty-blue-7c8bb8`、`blog.css?v=377fc036`。CTA は左「女の子一覧」`blog-cta-link is-primary`、右「求人情報はコチラ」`blog-cta-link is-secondary`。FAQPage、datePublished、JSON-LD の author はない。
- 本文リンクは `staff-training`、`gap-moe`、`making`、`maimai-profile`。関連記事はブログ3件（`poccharigirl`、`tallbeautygirl`、`slendergirl`）とエリア3件（`jigenjicho`、`koraicho`、`kasugacho`）。
- 画像4点は HTTP 200、`image/jpeg`。バイト列の SHA-256 は commit した JPEG と一致する。本番 CSS の SHA-256 先頭8桁は `377fc036` で、テーマクラスと `#7C8BB8` を含む。
- `blog.php`、TOP、`sitemap.xml` に公開URLが各1件ある。
- 本番の記事は幅1920（clientWidth 1910）で横スクロールなし、accent `#7C8BB8`、画像4点は natural 1000×750。CTAは同じ行（各362×60、左586・右962）。幅390では横スクロールなし、ヒーロー390×293、画像は natural 1000×750 かつ complete、CTAは同じ行（各147×56、左43・右200）。
- 本番TOPは幅390と幅1920でブログ欄15件。先頭は「年上の男性ってどう思う？気になる女性たちの本音とは♡」、末尾が本記事。一覧ボタンは枠の外。横スクロールなし。枠幅は390と1050（左430）。幅1920のボタンは250×58。幅390の本記事リンク幅は364。
- ローカルの `php` コマンドは未使用。Actions の PHP lint ステップは成功し、本番PHPは記事を描画している。
- `candy-site-state check --target kagoshima-deliveryhealth-blog-blog-selection` は合格。`structure=COMPLETE`、`seo=OK`、`images=OK`、`list=1`、`sitemap=1`、`issues=NONE`。
- `Text_hotel_data/画像データ/kagoshimadaiichihotelkamoike_2.jpg` はコミットしていない。既存記事の `blog.css?v=` は変更していない。正式テンプレートと本記事の更新キーは `377fc036`。
- デスクトップ上の同名4画像を公開パスへコピーした。コピー元は残している。

### 決定

- 記事タイトル欄の文言を title、OGP、H1、パンくず、JSON-LD の見出しに使った。原稿冒頭の長い見出しは公開タイトルと分けず、指定タイトルへ揃えた。

### 結果

- ローカル作成、GitHub反映、本番公開、本番表示確認が完了した。

## 現在

- Remaining Work: None
- Next Action: None
