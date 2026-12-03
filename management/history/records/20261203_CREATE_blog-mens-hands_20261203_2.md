# 男性の手元ブログの GitHub 反映と本番公開完了

- History: [`20261203_CREATE_blog-mens-hands.md`](../20261203_CREATE_blog-mens-hands.md)
- Record Date: 2026-12-03
- Sequence: 2
- Status: Completed

## 記録

### 確認済み事実

- 公開コミット `74adc423fb5d7ef33d1df84acd0375e6f8e8b00a`（104ファイル）を `origin/main`（`3dc0ead9..74adc423`）へプッシュした。リモート `main` の SHA が一致することを `git ls-remote` で確認した。
- GitHub Actions「CANDY Production Deploy」は `completed:success`。Run: https://github.com/makotonishikubo0418-cmd/candy/actions/runs/47045294875
- `candy_release_check.py`（`--sha`、`--url`、`--expect-text`）が合格し、本番 URL `https://www.55810.com/kagoshima-deliveryhealth-blog-mens-hands.php` は HTTP 200 で、タイトル文言を含む。
- 本番ページに `blog-theme-muted-smoky-blue` と `blog.css?v=60492b84` が含まれる。
- 本番画像3点は HTTP 200 で、SHA-256 がローカルファイルと一致した。
- `/source/kagoshima-deliveryhealth-blog-mens-hands.html` は 404、`/includefile/dataset_kagoshima-deliveryhealth-blog-mens-hands.php` は 403 だった。
- 本番ブログ一覧（`blog.php`）、本番 TOP、本番 `sitemap.xml` に本記事が各1件含まれる。

### 未確認事項

- 本番ページの PC / SP 実表示（目視）とブラウザコンソールエラーは確認していない。表示はローカルで確認済みで、本番では HTTP・文言・CSS参照・画像ハッシュのみ確認した。
- 3枚目画像の右端でロゴ「KAGOSHIMA」が一部切れている。指定画像のため加工していない。

### 結果

- 完了条件のうち、Git 反映と本番公開、本番URLでの公開確認を完了した。
- 本件と無関係の未追跡ファイル（`Text_blog_data/cosplay.txt`、他案件の進捗記録2件）は含めていない。

## 現在

- Remaining Work: なし
- Next Action: なし
