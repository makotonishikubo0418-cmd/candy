# 色白美人ブログの本番公開

- History: [`20261216_CREATE_blog-fair-skin-girls.md`](../20261216_CREATE_blog-fair-skin-girls.md)
- Record Date: 2026-12-16
- Sequence: 1
- Status: Completed

## 記録

### 確認済み事実

- 公開コミットは `88f7cf582453fce84057fd0d1c26b87e36bfcc06`。`main` へ push し、ライブ `main` は同じ SHA へ進んだ。
- Actions は成功。Run は `49715884347`、URL は `https://github.com/makotonishikubo0418-cmd/candy/actions/runs/49715884347`。deploy ジョブの各ステップは成功し、preview は skipped。PHP lint と本番入口契約の確認ステップも成功したため、同じ入口契約チェックは再実行していない。
- 本番 `https://www.55810.com/kagoshima-deliveryhealth-blog-fair-skin-girls.php` は HTTP 200、`text/html; charset=UTF-8`。タイトルと H1 は指定文言、`robots=index`、`blog-theme-soft-lavender-b69acb`、`blog.css?v=2efec558`。CTA は左「女の子一覧」`blog-cta-link is-primary`、右「本日の出勤情報」`blog-cta-link is-secondary`。FAQPage、datePublished、JSON-LD の author はない。
- プロフィール3件は公開前に HTTP 200。タイトルはスズナ、ニコ、オトネのプロフィールページだった。
- 画像5点は HTTP 200、`image/jpeg`。バイト数と SHA-256 はローカルと一致する。本番 CSS の SHA-256 先頭8桁は `2efec558` で、テーマクラスを含む。
- `blog.php` と TOP に記事URLが各1件ある。TOPのブログ欄は15件で、先頭は胸キュン体験談、末尾が本記事。`sitemap.xml` に公開URLが1件ある。
- 本番の記事は幅1920（clientWidth 1910）で横スクロールなし、accent `#B69ACB`、画像5点は natural 1000×750、CTAは同じ行（各362×60、左586・右962）。幅390では横スクロールなし、ヒーロー390×293、CTAは同じ行（各147×56、左43・右200）。
- 本番TOPは幅390と幅1920でブログ欄15件。末尾が本記事。一覧ボタンは枠の外。横スクロールなし。枠幅は390と1050（左430）。
- ローカルの `php` コマンドは未使用。Actions の PHP lint ステップは成功し、本番PHPは記事を描画している。
- `Text_hotel_data/画像データ/kagoshimadaiichihotelkamoike_2.jpg` はコミットしていない。既存記事の `blog.css?v=` は変更していない。

### 結果

- ローカル作成、GitHub反映、本番公開、本番表示確認が完了した。

## 現在

- Remaining Work: None
- Next Action: None
