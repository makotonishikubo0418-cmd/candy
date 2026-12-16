# 自分は自分でいいブログの本番公開

- History: [`20261216_CREATE_blog-be-yourself.md`](../20261216_CREATE_blog-be-yourself.md)
- Record Date: 2026-12-16
- Sequence: 2
- Status: Completed

## 記録

### 確認済み事実

- 公開コミットは `aeb93f74c7d581c458b5e61e173f4da7a92db234`。`main` へ push し、ライブ `main` は同じ SHA へ進んだ。
- Actions は成功。Run は `49707443429`、URL は `https://github.com/makotonishikubo0418-cmd/candy/actions/runs/49707443429`。deploy ジョブの各ステップは成功し、preview は skipped。PHP lint と本番入口契約の確認ステップも成功したため、同じ入口契約チェックは再実行していない。
- 本番 `https://www.55810.com/kagoshima-deliveryhealth-blog-be-yourself.php` は HTTP 200、`text/html; charset=UTF-8`。タイトルと H1 は指定文言、`robots=index`、`blog-theme-rose-pink-d9829c`、`blog.css?v=e3bb9c5f`。CTA は左「女の子一覧」`blog-cta-link is-primary`、右「求人情報はコチラ」`blog-cta-link is-secondary`。FAQPage、datePublished、JSON-LD の author はない。
- 画像5点は HTTP 200、`image/jpeg`。バイト数と SHA-256 はローカルと一致する。本番 CSS の SHA-256 先頭8桁は `e3bb9c5f` で、テーマクラスを含む。
- `blog.php` と TOP に記事タイトルと記事URLが各1件ある。`sitemap.xml` に公開URLが1件ある。
- 本番の記事は幅1920（clientWidth 1910）で横スクロールなし、accent `#D9829C`、画像5点は natural 1000×750、CTAは同じ行（各362×60、左586・右962）。幅390では横スクロールなし、ヒーロー390×293、画像は natural 1000×750、CTAは同じ行（各147×56、左43・右200）。
- 本番TOPは幅390と幅1920でブログ欄15件。先頭は「その「可愛いね」は本心ですか？ 女性と男性の「可愛い」の違い♡」、末尾が本記事。一覧ボタンは枠の外。横スクロールなし。枠幅は390と1050（左430）。
- ローカルの `php` コマンドは見つからず、`php -l` は未実施。Actions の PHP lint ステップは成功し、本番PHPは記事を描画している。
- `Text_hotel_data/画像データ/kagoshimadaiichihotelkamoike_2.jpg` はコミットしていない。

### 結果

- ローカル作成、GitHub反映、本番公開、本番表示確認が完了した。

## 現在

- Remaining Work: None
- Next Action: None
