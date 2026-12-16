# 面白い男性と優しい男性ブログの本番公開

- History: [`20261216_CREATE_blog-funny-kind-men.md`](../20261216_CREATE_blog-funny-kind-men.md)
- Record Date: 2026-12-16
- Sequence: 1
- Status: Completed

## 記録

### 確認済み事実

- 公開コミットは `ce42c5670fa795bae6f3d3bb39577aa1c7e10005`。`main` へ push し、ライブ `main` はその SHA へ進んだ。履歴記録のコミットは別途 `[skip ci]` で送る。
- Actions は成功。Run は `49729093417`、URL は `https://github.com/makotonishikubo0418-cmd/candy/actions/runs/49729093417`。deploy ジョブは成功し、preview は skipped。PHP lint、本番入口契約、承認済み配置の各ステップは成功した。
- 本番 `https://www.55810.com/kagoshima-deliveryhealth-blog-funny-kind-men.php` は HTTP 200、`text/html; charset=UTF-8`。タイトルと H1 は指定文言、`robots=index`、`blog-theme-coral-orange-c76b55`、`blog.css?v=63beb3e8`。CTA は左「女の子一覧」`blog-cta-link is-primary`、右「本日の出勤情報」`blog-cta-link is-secondary`。FAQPage、datePublished、JSON-LD の author はない。
- 本文リンクは `kagoshima-deliveryhealth-blog-ng-conversation.php` と `kagoshima-deliveryhealth-blog-words-that-make-women-happy.php`。関連記事はブログ3件（`glamourgirl`、`shiroutogirl`、`poccharigirl`）とエリア3件（`kasugacho`、`jigenjicho`、`yoshino`）。
- 画像5点は HTTP 200、`image/jpeg`。バイト列の SHA-256 は commit した JPEG と一致する。本番 CSS の SHA-256 先頭8桁は `63beb3e8` で、テーマクラスと `#C76B55` を含む。
- `blog.php`、TOP、`sitemap.xml` に公開URLが各1件ある。
- 本番の記事は幅1920（clientWidth 1910）で横スクロールなし、accent `#C76B55`、画像5点は natural 1000×750、CTAは同じ行（各362×60、左586・右962）。幅390では横スクロールなし、ヒーロー390×293、画像は natural 1000×750、CTAは同じ行（各147×56、左43・右200）。
- 本番TOPは幅390と幅1920でブログ欄15件。先頭は「お仕事モードはいつ解除！？頑張る私と、ぐうたらな私♡」、末尾が本記事。一覧ボタンは枠の外。横スクロールなし。枠幅は390と1050（左430）。幅1920のボタンは250×58。幅390の本記事リンク幅は364。
- ローカルの `php` コマンドは未使用。Actions の PHP lint ステップは成功し、本番PHPは記事を描画している。
- `candy-site-state check --target kagoshima-deliveryhealth-blog-funny-kind-men` は合格。`structure=COMPLETE`、`seo=OK`、`images=OK`、`list=1`、`sitemap=1`、`issues=NONE`。
- `Text_hotel_data/画像データ/kagoshimadaiichihotelkamoike_2.jpg` はコミットしていない。既存記事の `blog.css?v=` は変更していない。正式テンプレートと本記事の更新キーは `63beb3e8`。
- 元画像 `♡00.jpg` を `_1`、`♡01.jpg` を `_2`、`♡03.jpg` を `_3`、`♡04.jpg` を `_4`、`♡05.jpg` を `_5` としてコピーした。コピー元は残している。

### 結果

- ローカル作成、GitHub反映、本番公開、本番表示確認が完了した。

## 現在

- Remaining Work: None
- Next Action: None
