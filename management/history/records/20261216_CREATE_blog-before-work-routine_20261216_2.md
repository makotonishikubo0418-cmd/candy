# 出勤前ルーティンブログの本番公開

- History: [`20261216_CREATE_blog-before-work-routine.md`](../20261216_CREATE_blog-before-work-routine.md)
- Record Date: 2026-12-16
- Sequence: 2
- Status: Completed

## 記録

### 確認済み事実

- 公開コミットは `c2bbb5118529fce3f002d3b3bb6869059f4d7257`。`main` へ push し、ライブ `main` は同じ SHA へ進んだ。
- Actions は成功。Run は `49694491847`、URL は `https://github.com/makotonishikubo0418-cmd/candy/actions/runs/49694491847`。
- 本番 `https://www.55810.com/kagoshima-deliveryhealth-blog-before-work-routine.php` は HTTP 200。タイトル、`robots=index`、`blog-theme-honey-orange-e8a04b`、`blog.css?v=97159983`、求人CTA、本文リンク、画像7点の参照がある。FAQPage と datePublished はない。
- 画像7点は HTTP 200、`image/jpeg`、バイト数がローカルと一致し、SHA-256 も一致する。
- `blog.php` と TOP に記事タイトルがある。`sitemap.xml` に公開URLがある。
- 本番の記事は幅1920（clientWidth 1910）で横スクロールなし、accent `#E8A04B`、画像は 1000×750、CTAは同じ行（各362×60）。幅390では横スクロールなし、ヒーロー390、CTAは同じ行（各147×56）。
- 本番TOPは幅390と幅1920でブログ欄15件、末尾が本記事、一覧ボタンは枠の外、横スクロールなし。枠幅は390と1050。
- ローカルの `php` コマンドは見つからず、`php -l` は未実施。本番PHPは記事を描画している。
- `Text_hotel_data/画像データ/kagoshimadaiichihotelkamoike_2.jpg` はコミットしていない。

### 結果

- ローカル作成、GitHub反映、本番公開、本番表示確認が完了した。

## 現在

- Remaining Work: None
- Next Action: None
