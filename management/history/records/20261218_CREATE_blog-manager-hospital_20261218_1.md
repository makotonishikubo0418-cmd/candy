# 店長の病院騒動ブログの本番公開

- History: [`20261218_CREATE_blog-manager-hospital.md`](../20261218_CREATE_blog-manager-hospital.md)
- Record Date: 2026-12-18
- Sequence: 1
- Status: Completed

## 記録

### 確認済み事実

- 公開コミットは `1a0861f00c995b4ae116037bc0219146bad4b0d8`。`main` へ push し、ライブ `main` の SHA と一致した。履歴記録のコミットは別途 `[skip ci]` で送る。
- Actions は成功。Run は `50221171270`、URL は `https://github.com/makotonishikubo0418-cmd/candy/actions/runs/50221171270`。deploy ジョブは成功し、preview は skipped。PHP lint、本番入口契約、承認済み配置の各ステップは成功した。
- 本番 `https://www.55810.com/kagoshima-deliveryhealth-blog-manager-hospital.php` は HTTP 200、`text/html; charset=UTF-8`。タイトルと H1 は指定の記事タイトル、`robots=index`、`blog-theme-orange-e58a3c`、`blog.css?v=2573e418`。CTA は左「女の子一覧」`blog-cta-link is-primary`、右「本日の出勤情報」`blog-cta-link is-secondary`。FAQPage、datePublished、JSON-LD の author はない。
- 本文リンクの本番タイトルは「買ってから始まるプレゼン！？店長とまいまいのお買い物騒動♡」。関連記事はブログ3件（`petitegirl`、`poccharigirl`、`tallbeautygirl`）とエリア3件（`kasugacho`、`jigenjicho`、`jiyugaoka`）。
- 画像6点は HTTP 200、`image/jpeg`。バイト列の SHA-256 は commit した JPEG と一致する。本番 CSS の SHA-256 先頭8桁は `2573e418` で、テーマクラスと `#E58A3C` を含む。
- `blog.php`、TOP、`sitemap.xml` に公開URLが各1件ある。
- 本番の記事は幅1920（clientWidth 1910）で横スクロールなし、accent `#E58A3C`、画像6点は natural 1000×750。CTAは同じ行（各362×60、左586・右962）。幅390では横スクロールなし、ヒーロー390×293、CTAは同じ行（各147×56、左43・右200）。
- 本番TOPは幅390と幅1920でブログ欄15件。先頭は「プロフィール写真が非公開の女の子ってどんな子？気になるその理由とは♡」、末尾が本記事。一覧ボタンは枠の外。横スクロールなし。枠幅は390と1050（左430）。幅1920のボタンは250×58。幅390の本記事リンク幅は364。
- ローカルの `php` コマンドは未使用。Actions の PHP lint ステップは成功し、本番PHPは記事を描画している。
- `candy-site-state check --target kagoshima-deliveryhealth-blog-manager-hospital` は合格。`structure=COMPLETE`、`seo=OK`、`images=OK`、`list=1`、`sitemap=1`、`issues=NONE`。commit 後の `preview-sitemap-lastmod` は `changed=0`。
- `Text_hotel_data/画像データ/kagoshimadaiichihotelkamoike_2.jpg` はコミットしていない。既存記事の `blog.css?v=` は変更していない。正式テンプレートと本記事の更新キーは `2573e418`。

### 決定

- 指定色 `#E58A3C` は既存の `blog-theme-warm-orange`（`#E58A45`）と異なるため、共通CSSへ `blog-theme-orange-e58a3c` を追加した。記事別CSSは作成していない。
- まいまいは原稿中のスタッフ名として本文に残し、女の子紹介カードと ItemList は作っていない。FAQPageは作っていない。

### 結果

- ローカル作成、GitHub反映、本番公開、本番表示確認が完了した。

## 現在

- Remaining Work: None
- Next Action: None
