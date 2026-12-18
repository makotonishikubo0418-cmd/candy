# 褒め上手ブログの本番公開

- History: [`20261218_CREATE_blog-compliment.md`](../20261218_CREATE_blog-compliment.md)
- Record Date: 2026-12-18
- Sequence: 1
- Status: Completed

## 記録

### 確認済み事実

- 公開コミットは `d1b100b51b2fcae41319e46a697d4ad5fc95b34f`。`main` へ push し、ライブ `main` の SHA と一致した。履歴記録のコミットは別途 `[skip ci]` で送る。
- Actions は成功。Run は `50243391898`、URL は `https://github.com/makotonishikubo0418-cmd/candy/actions/runs/50243391898`。deploy ジョブは成功し、preview は skipped。PHP lint、本番入口契約、承認済み配置の各ステップは成功した。
- 本番 `https://www.55810.com/kagoshima-deliveryhealth-blog-compliment.php` は HTTP 200、`text/html; charset=UTF-8`。タイトルと H1 は指定の記事タイトル、`robots=index`、`blog-theme-rose-pink-c46a86`、`blog.css?v=0763f005`。CTA は左「女の子一覧」`blog-cta-link is-primary`、右「本日の出勤情報」`blog-cta-link is-secondary`。FAQPage、datePublished、JSON-LD の author はない。
- 本文リンク2件の表示文言とリンク先は指定どおり。本番のリンク先2件は HTTP 200。
- 関連記事はブログ3件（`tallbeautygirl`、`slendergirl`、`poccharigirl`）とエリア3件（`kinkocho`、`jiyugaoka`、`kasugacho`）。
- 画像4点は HTTP 200、`image/jpeg`。バイト列の SHA-256 は commit した JPEG と一致する。本番 CSS の SHA-256 先頭8桁は `0763f005` で、テーマクラスと `#C46A86` を含む。
- `blog.php`、TOP、`sitemap.xml` に公開URLが各1件ある。公開前の `preview-sitemap-lastmod` は `changed=0`。
- 本番の記事は幅1280（clientWidth 1270）で横スクロールなし、accent `#C46A86`、強調は `rgb(157, 80, 104)`、画像4点は natural 1000×750。CTAは同じ行（各362×60、左266・右642）。幅390では横スクロールなし、ヒーロー390×293、本文画像390×293、CTAは同じ行（各147×56、左43・右200）。
- 本番TOPは幅390と幅1280でブログ欄15件。先頭は「面接でお給料のことばかり聞いたら印象が悪い？お金の話は遠慮しなくていいんです♡」、末尾が本記事。一覧ボタンは枠の外。横スクロールなし。枠幅は390と1050（左110）。幅1280のボタンは250×58。幅390の最長リンク幅は369。
- ローカル `127.0.0.1:8793` でも同じ記事とTOPを確認した。目次先頭は `#scene1` へ遷移した。画像4点の `currentSrc` は画像URL、natural 1000×750、横スクロールなし、CTAの並びは本番と同じだった。
- ローカルの `php` コマンドは未使用。Actions の PHP lint ステップは成功し、本番PHPは記事を描画している。
- `candy-site-state check --target kagoshima-deliveryhealth-blog-compliment` は合格。`structure=COMPLETE`、`seo=OK`、`images=OK`、`list=1`、`sitemap=1`、`issues=NONE`。同じ実行の `candy-site-state check` は `CHECK=OK` を出力した。
- `Text_hotel_data/画像データ/kagoshimadaiichihotelkamoike_2.jpg` はコミットしていない。既存記事の `blog.css?v=` は変更していない。正式テンプレートと本記事の更新キーは `0763f005`。

### 決定

- 指定色 `#C46A86` は既存テーマにないため、共通CSSへ `blog-theme-rose-pink-c46a86` を追加した。記事別CSSは作成していない。
- まいまいは原稿中のスタッフ名として本文に残した。女の子紹介の指定はないため、ItemList と FAQPage は作っていない。
- 原稿中の `？` は記事本文として保持した。

### 結果

- ローカル作成、GitHub反映、本番公開、本番表示確認が完了した。

## 現在

- Remaining Work: None
- Next Action: None
