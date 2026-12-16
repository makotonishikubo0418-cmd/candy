# 口コミの書き方ブログの本番公開

- History: [`20261216_CREATE_blog-review-writing.md`](../20261216_CREATE_blog-review-writing.md)
- Record Date: 2026-12-16
- Sequence: 2
- Status: Completed

## 記録

### 確認済み事実

- 公開 commit は `723ae5aa8e8d852941bc53c32a606b698d6b61f2`。`main` へ `6737a5cb..723ae5aa` を push した。`Text_hotel_data/画像データ/kagoshimadaiichihotelkamoike_2.jpg` は commit していない。
- GitHub Actions の CANDY Production Deploy run `49688021281` は `723ae5aa8e8d852941bc53c32a606b698d6b61f2` に対して `completed` / `success`。URL は `https://github.com/makotonishikubo0418-cmd/candy/actions/runs/49688021281`。deploy job は success、preview は skipped。checkout、配置スクリプト検証、FTPなし計画、承認値、analytics 注入確認、PHP lint、件数と計画トークン、承認済み配置、本番入口契約の各 step は success。配置ログの operation count 行は取得していない。
- `candy_release_check.py --sha 723ae5aa8e8d852941bc53c32a606b698d6b61f2 --url https://www.55810.com/kagoshima-deliveryhealth-blog-review-writing.php` は `ACTIONS_STATE=completed:success`、`HTTP_STATUS=200`。
- 本番記事、画像5点、`blog.php`、`https://www.55810.com/`、`sitemap.xml` はいずれも HTTP 200。画像の応答サイズはローカルの JPEG と一致した（98855、87431、74182、73378、79178 バイト）。
- 本番記事の `robots` は `index`。テーマは `blog-theme-dusty-blue-648eaa`。`blog.css?v=d4ed5e8c`。FAQPage はない。本文リンクは `kagoshima-deliveryhealth-blog-girl-choice.php` で、`👉` はアンカーの外。H2 は目次、指定の6節、関連記事・対応エリア。
- サイトマップの本記事、`https://www.55810.com/`、`blog.php` の `lastmod` は `2026-12-16`。
- 本番記事の幅1920（clientWidth 1910）は横スクロールなし、`--blog-accent` は `#648EAA`、画像5点の自然寸法は 1000×750、CTAは同じ行（女の子一覧 x=586、本日の出勤情報 x=962、各362×60）。幅390は横スクロールなし、ヒーロー表示幅390、CTAは同じ行（x=43 と x=200、各147×56）、accent は `#648EAA`。
- 本番TOPは幅390と幅1920でブログ欄15件、先頭が未経験1ヶ月、末尾が本記事、`ブログ一覧はコチラ` は枠の外、横スクロールなし。枠幅は幅390で390、幅1920で1050。`blog.php` に本記事タイトルがある。

### 決定

- 完了記録は公開 commit の後に追加し、再デプロイを起こさない `[skip ci]` commit とする。

### 結果

- 指定記事のローカル作成、GitHub 反映、本番公開、本番表示確認が完了した。

## 現在

- Remaining Work: なし
- Next Action: なし
