# 敬語とタメ口ブログの本番公開

- History: [`20261216_CREATE_blog-keigo-tameguchi.md`](../20261216_CREATE_blog-keigo-tameguchi.md)
- Record Date: 2026-12-16
- Sequence: 2
- Status: Completed

## 記録

### 確認済み事実

- 公開コミットは `10662aa8183558dbef2dcb2b65a7ce9da49ff7ed`。`main` へ push し、ライブ `main` は同じ SHA へ進んだ。
- Actions は成功。Run は `49699139335`、URL は `https://github.com/makotonishikubo0418-cmd/candy/actions/runs/49699139335`。deploy ジョブの各ステップは成功し、preview は skipped。本番入口契約の確認ステップも成功したため、同じ入口契約チェックは再実行していない。
- 本番 `https://www.55810.com/kagoshima-deliveryhealth-blog-keigo-tameguchi.php` は HTTP 200、`text/html`。タイトルと H1 は指定文言、`robots=index`、`blog-theme-lavender-purple-9678c6`、`blog.css?v=5922b38a`。CTA は左「女の子一覧」`blog-cta-link is-primary`、右「本日の出勤情報」`blog-cta-link is-secondary`。本文リンク2件がある。FAQPage、datePublished、JSON-LD の author はない。
- 画像5点は HTTP 200、`image/jpeg`。バイト数と SHA-256 はローカルと一致する。本番 CSS の SHA-256 先頭8桁は `5922b38a` で、テーマクラスを含む。
- `blog.php` と TOP に記事タイトルと記事URLがある。`sitemap.xml` に公開URLがある。
- 本番の記事は幅1920（clientWidth 1910）で横スクロールなし、accent `#9678C6`、画像5点は natural 1000×750、CTAは同じ行（各362×60）。幅390では横スクロールなし、ヒーロー390×293、CTAは同じ行（各147×56、左43・右200）。
- 本番TOPは幅390と幅1920でブログ欄15件。先頭は待機中の記事、末尾が本記事。一覧ボタンは枠の外。横スクロールなし。枠幅は390と1050。
- ローカルの `php` コマンドは見つからず、`php -l` は未実施。Actions の PHP lint ステップは成功し、本番PHPは記事を描画している。
- `Text_hotel_data/画像データ/kagoshimadaiichihotelkamoike_2.jpg` はコミットしていない。

### 結果

- ローカル作成、GitHub反映、本番公開、本番表示確認が完了した。

## 現在

- Remaining Work: None
- Next Action: None
