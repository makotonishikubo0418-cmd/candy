# GitHub 反映と本番公開の完了確認

- History: [`20261203_CREATE_blog-work-clothes.md`](../20261203_CREATE_blog-work-clothes.md)
- Record Date: 2026-12-03
- Sequence: 2
- Status: Completed

## 記録

### 確認済み事実

- `main` へ commit `d35a11c4e6979b4606a91a8e48633cfff9f9c453`（「Publish work-clothes recruitment blog with dusty-blue theme, registry, TOP, and sitemap sync.」）を push した。push 前の HEAD と GitHub `main` は `1a395f3bed5f761f5269d54a748fc287c3c865a9` で一致しており、push 後の GitHub `main` は `d35a11c4…` を指した。コミット対象は106ファイル（`blog.css` 参照同期による既存 `HP/source` HTML、`blog.html`、`index.html`、新規記事HTML、`blog.css`、`dataset_base.php`、公開PHP、dataset、`sitemap.xml`、画像4点、生成管理書7件、`HISTORY_LIST.md`、本件履歴2件）で、`Text_blog_data/cosplay.txt` と他案件の未追跡記録2件は含めていない。
- GitHub Actions `CANDY Production Deploy`（run 47055570248）は `completed:success`。
- `candy_release_check.py --sha d35a11c4… --url …work-clothes.php --expect-text "稼ぐ前から出費"` は `ACTIONS_STATE=completed:success`、`HTTP_STATUS=200`。
- 本番URL `https://www.55810.com/kagoshima-deliveryhealth-blog-work-clothes.php`: HTTP 200。title、canonical、robots=index、`blog-theme-dusty-blue`、scene1〜5、固定CTA（「女の子一覧」`./girls_list.php`、「求人情報はコチラ」`./kagoshima-deliveryhealth-blog-privacy-measures.php`、`.blog-cta` 1件）、プレースホルダなしを確認した。
- 本番画像4点: すべて HTTP 200、`image/jpeg`、ローカルと SHA-256 一致。ブラウザ上で全点が `complete`・1000×750。
- 本番 `blog.css?v=a1f03e56` は HTTP 200 で `blog-theme-dusty-blue` と `--blog-accent: #7395B5` を含む。
- 本番 `blog.php` と `sitemap.xml` に本件URLがある。本番TOPのブログ欄は本件を含み、リンク15件で、押し出された `long-term-employment` は含まれない。
- `/source/kagoshima-deliveryhealth-blog-work-clothes.html` は 404、`/includefile/dataset_kagoshima-deliveryhealth-blog-work-clothes.php` は 403。
- Cursor ブラウザの本番表示で、PC 1280px・スマートフォン 390px とも横スクロールなし（scrollWidth がそれぞれ 1265 / 390）、accent `#7395B5`、CTA 2ボタンが同一行に収まることを確認した。

### 未確認事項

- ブラウザコンソールのエラー有無（ローカル・本番とも）。
- 本番TOPブログ欄の PC・スマートフォン実表示は未確認（ローカルのTOPでは確認済み。本番TOPはHTTP応答の内容のみ確認）。
- `blog.css?v=a1f03e56` と実ファイル（LF）の先頭8桁の不一致は未解決（別案件）。機能影響は確認していない。

### 対応

- 完了記録として本記録を追加し、履歴ファイルのみを GitHub へ反映する（`[skip ci]`）。

### 結果

- 記事の GitHub 反映と本番公開は完了。

## 現在

- Remaining Work: なし（未確認事項を除く）
- Next Action: なし
