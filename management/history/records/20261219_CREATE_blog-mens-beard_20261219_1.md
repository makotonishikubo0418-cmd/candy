# 男性のヒゲブログの本番公開

- History: [`20261219_CREATE_blog-mens-beard.md`](../20261219_CREATE_blog-mens-beard.md)
- Record Date: 2026-12-19
- Sequence: 1
- Status: Completed

## 記録

### 確認済み事実

- 公開コミットは `d15b3f942a0e429a2553b280b5887521b11f46f0`。`main` へ push し、ライブ `main` の SHA と一致した。履歴記録のコミットは別途 `[skip ci]` で送る。
- Actions は成功。Run は `50422862059`、URL は `https://github.com/makotonishikubo0418-cmd/candy/actions/runs/50422862059`。deploy ジョブは成功し、preview は skipped。PHP lint、本番入口契約、承認済み配置の各ステップは成功した。
- 本番 `https://www.55810.com/kagoshima-deliveryhealth-blog-mens-beard.php` は HTTP 200、`text/html; charset=UTF-8`。タイトルと H1 は指定の記事タイトル、`robots=index`、`blog-theme-dusty-rose-c45d83`、`blog.css?v=fefd8959`。CTA は左「女の子一覧」`blog-cta-link is-primary`、右「本日の出勤情報」`blog-cta-link is-secondary`。FAQPage、datePublished、JSON-LD の author はない。
- 本文リンク2件の表示文言とリンク先は指定どおり。本番のリンク先2件、女の子一覧、出勤情報、関連記事6件は HTTP 200。
- 関連記事はブログ3件（`slendergirl`、`tallbeautygirl`、`glamourgirl`）とエリア3件（`jigenjicho`、`kinkocho`、`jiyugaoka`）。
- 画像7点は HTTP 200、`image/jpeg`。バイト列の SHA-256 は commit した JPEG と一致する。本番 CSS の SHA-256 先頭8桁は `fefd8959` で、テーマクラスと `#C45D83` を含む。
- `blog.php`、TOP、`sitemap.xml` に公開URLが各1件ある。`sync-sitemap-lastmod` は `changed=2`。
- 本番の記事は幅1280（clientWidth 1270）で横スクロールなし、accent `#C45D83`、強調は `rgb(142, 63, 94)`、画像7点は natural 1000×750。CTAは同じ行（各362×60、左266・右642）。幅390では横スクロールなし、ヒーロー390×293、本文画像390×293、CTAは同じ行（各147×56、左43・右200）。目次先頭は `#scene1` へ遷移した。画像7の説明文は表示された。
- 本番TOPは幅390と幅1280でブログ欄15件。先頭は「キャンディの現役キャストに聞いてみた！出勤前に必ずすることは？♡」、末尾が本記事。一覧ボタンは枠の外。横スクロールなし。枠幅は390と1050（左110）。幅1280のボタンは250×58。幅390の最長リンク幅は369。
- ローカル `127.0.0.1:8795` でも同じ記事とTOPを確認した。目次先頭は `#scene1` へ遷移した。画像7点の `currentSrc` は画像URL、natural 1000×750、横スクロールなし、CTAの並びは本番と同じだった。
- ローカルの CandyPHP で公開PHP、dataset、`dataset_base.php` の構文検査は成功した。Actions の PHP lint ステップも成功し、本番PHPは記事を描画している。
- `candy-site-state check --target kagoshima-deliveryhealth-blog-mens-beard` は合格。`structure=COMPLETE`、`seo=OK`、`images=OK`、`list=1`、`sitemap=1`、`issues=NONE`。同じ実行の `candy-site-state check` は `CHECK=OK documents=10` を出力した。
- `Text_hotel_data/画像データ/kagoshimadaiichihotelkamoike_2.jpg` はコミットしていない。既存記事の `blog.css?v=` は変更していない。正式テンプレートと本記事の更新キーは `fefd8959`。

### 決定

- 指定色 `#C45D83` は既存テーマにないため、共通CSSへ `blog-theme-dusty-rose-c45d83` を追加した。記事別CSSは作成していない。
- まいまいは原稿中のスタッフ名として本文に残した。女の子紹介の指定はないため、ItemList と FAQPage は作っていない。
- 原稿中の `？` は記事本文として保持した。

### 結果

- ローカル作成、GitHub反映、本番公開、本番表示確認が完了した。

## 現在

- Remaining Work: None
- Next Action: None
