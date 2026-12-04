# GitHub 反映と本番公開の完了確認

- History: [`20261204_CREATE_blog-staff-training.md`](../20261204_CREATE_blog-staff-training.md)
- Record Date: 2026-12-04
- Sequence: 2
- Status: Completed

## 記録

### 確認済み事実

- コミット `17c65da49ef1dd3a50a1e6c0df83325194a54fa5`（109ファイル。既存88件の変更は `blog.css` 参照 `v` のみ）を `main` へ push 済み（`d18910db..17c65da4`）。`git ls-remote` で GitHub `main` が同 SHA であることを確認した。本件と無関係の未追跡ファイルは含めていない。
- GitHub Actions「CANDY Production Deploy」run `47290546904`（https://github.com/makotonishikubo0418-cmd/candy/actions/runs/47290546904）は `completed:success`。デプロイ job の全ステップ（FTP前検査、PHP構文検査、承認済み操作の適用、本番入口契約の検証）が success。
- 本番確認（HTTP取得）: 公開URLが HTTP 200。title・canonical・`robots=index`、`blog-theme-steel-blue`、scene1・scene4、固定CTA 2件（「女の子一覧」`./girls_list.php`、「求人情報はコチラ」`./kagoshima-deliveryhealth-blog-privacy-measures.php`）、JSON-LD（Article・BreadcrumbList）、本文内リンク2件が期待どおり。プレースホルダなし。
- 本番画像3点は HTTP 200・`image/jpeg`・SHA-256 がローカルと一致。本番 `css/blog.css?v=ed4c4f36` は HTTP 200 で `blog-theme-steel-blue` と `--blog-accent: #527A9B` を含む。
- 本番 `blog.php` と `sitemap.xml` に本記事が各1件含まれる。本番TOPのブログ欄は15件で末尾が本記事。
- `/source/kagoshima-deliveryhealth-blog-staff-training.html` は 404、`/includefile/dataset_kagoshima-deliveryhealth-blog-staff-training.php` は 403。本文内リンク先、CTA リンク先、関連記事6件の合計10件はすべて HTTP 200。
- 本番表示（Cursor ブラウザ、DOM 計測）: 記事は PC 1280px・スマートフォン 390px とも横スクロールなし・はみ出し要素0件、画像3点が `complete`・natural 1000×750・`currentSrc` が画像URL、accent `#527A9B`、CTA 2ボタンは両幅で各1行に並ぶ。本番TOPのブログ欄は PC 1280px・スマートフォン 390px とも15行、末尾が本記事、行のはみ出し0件、「ブログ一覧はコチラ」ボタンは枠外の下。

### 未確認事項

- 本番での PHP 実行時のブラウザコンソールエラー有無は未確認。
- 本番表示のスクリーンショットによる目視確認は行っておらず、DOM 計測値のみを根拠とした（ローカル表示は PC のスクリーンショットで目視確認済み）。

### 結果

- ローカル作成、GitHub 反映、本番公開を完了した。

## 現在

- Remaining Work: なし
- Next Action: なし
