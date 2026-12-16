# 職場の人間関係ブログの本番公開

- History: [`20261216_CREATE_blog-workplace-relationships.md`](../20261216_CREATE_blog-workplace-relationships.md)
- Record Date: 2026-12-16
- Sequence: 1
- Status: Completed

## 記録

### 確認済み事実

- 公開コミットは `2fce5fd0da258a8883e76efc87fc8e3001ffd8a4`。`main` へ push し、ライブ `main` はその SHA へ進んだ。履歴記録のコミットは別途 `[skip ci]` で送る。
- Actions は成功。Run は `49724896028`、URL は `https://github.com/makotonishikubo0418-cmd/candy/actions/runs/49724896028`。deploy ジョブの各ステップは成功し、preview は skipped。PHP lint と本番入口契約の確認ステップも成功したため、同じ入口契約チェックは再実行していない。
- 本番 `https://www.55810.com/kagoshima-deliveryhealth-blog-workplace-relationships.php` は HTTP 200、`text/html; charset=UTF-8`。タイトルと H1 は指定文言、`robots=index`、`blog-theme-muted-pink-d98b9d`、`blog.css?v=0de6d878`。CTA は左「女の子一覧」`blog-cta-link is-primary`、右「求人情報はコチラ」`blog-cta-link is-secondary`。FAQPage、datePublished、JSON-LD の author はない。
- 本文リンクは `kagoshima-deliveryhealth-blog-private-waiting-room.php` と `kagoshima-deliveryhealth-blog-female-staff.php`。関連記事はブログ3件（`shiroutogirl`、`glamourgirl`、`slendergirl`）とエリア3件（`arata`、`yoshino`、`kinkocho`）。
- 画像5点は HTTP 200、`image/jpeg`。バイト数と SHA-256 はローカルと一致する。本番 CSS の SHA-256 先頭8桁は `0de6d878` で、テーマクラスを含む。
- `blog.php` と TOP に記事URLが各1件ある。TOPのブログ欄は15件で、先頭はモデル系美女特集、末尾が本記事。`sitemap.xml` に公開URLが1件ある。
- 本番の記事は幅1920（clientWidth 1910）で横スクロールなし、accent `#D98B9D`、画像5点は natural 1000×750、CTAは同じ行（各362×60、左586・右962）。幅390では横スクロールなし、ヒーロー390×293、本文画像390×293、CTAは同じ行（各147×56、左43・右200）。
- 本番TOPは幅390と幅1920でブログ欄15件。末尾が本記事。一覧ボタンは枠の外。横スクロールなし。枠幅は390と1050（左430）。幅1920のボタンは250×58。幅390の最長リンク幅は369。
- ローカルの `php` コマンドは未使用。Actions の PHP lint ステップは成功し、本番PHPは記事を描画している。
- `Text_hotel_data/画像データ/kagoshimadaiichihotelkamoike_2.jpg` はコミットしていない。既存記事の `blog.css?v=` は変更していない。正式テンプレートと本記事の更新キーは `0de6d878`。
- `candy-site-state check` は合格。対象確認は `structure=COMPLETE`、`seo=OK`、`images=OK`、`list=1`、`sitemap=1`、`issues=NONE`。

### 結果

- ローカル作成、GitHub反映、本番公開、本番表示確認が完了した。

## 現在

- Remaining Work: None
- Next Action: None
