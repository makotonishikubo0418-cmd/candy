# GitHub 反映と本番公開の完了確認

- History: [`20261204_CREATE_blog-romantic-girls.md`](../20261204_CREATE_blog-romantic-girls.md)
- Record Date: 2026-12-04
- Sequence: 2
- Status: Completed

## 記録

### 確認済み事実

- `main` へ commit `1b65a9c893ba88ee09b91c4993035096d3406693`（「Publish romantic-girls general blog with berry rose theme, registry, TOP, and sitemap sync.」）を push した。push 前の HEAD と GitHub `main` は `7ac8ac10bd1a34df82904e45dbd790246ee43745` で一致しており、push は `7ac8ac10..1b65a9c8` で成功した。`origin/main` が同 SHA であることを確認した。コミット対象は110ファイル（`blog.css`、参照 `v` 同期による既存 `HP/source` HTML、`blog.html`、`index.html`、新規記事HTML、`dataset_base.php`、公開PHP、dataset、`sitemap.xml`、画像5点、生成管理書7件、`HISTORY_LIST.md`、本件履歴2件）。他案件の未追跡ファイル（`staff-training` 画像3点、`Text_blog_data/cosplay.txt`、`20261202_CREATE_blog-body-type_20261202_2.md`、`20261202_CREATE_blog-cosplay_20261202_4.md`）は含めていない。
- GitHub Actions `CANDY Production Deploy`（run 47286665209）は `completed:success`。`candy_release_check.py --sha 1b65a9c8… --url …romantic-girls.php --expect-text "恋人気分を味わいたい"` は `HTTP_STATUS=200`。
- 本番URL `https://www.55810.com/kagoshima-deliveryhealth-blog-romantic-girls.php`: HTTP 200。title、canonical、robots=index、`blog-theme-berry-rose`、scene1〜5、固定CTA（「女の子一覧」`./girls_list.php`、「本日の出勤情報」`./schedule.php`、`.blog-cta` 1件）、プロフィールリンク3件（`no=1454`・`1426`・`622`、各リンク先は本番で HTTP 200）、JSON-LD 2件（Article・BreadcrumbList）、プレースホルダなしを確認した。
- 本番画像5点: すべて HTTP 200、`image/jpeg`、ローカルと SHA-256 一致。ブラウザ上で全点が `complete`・1000×750。
- 本番 `blog.css?v=434b4179` は HTTP 200 で `blog-theme-berry-rose` と `#B84C68` を含む。
- 本番 `blog.php` と `sitemap.xml` に本件URLがある。本番TOPのブログ欄はリンク15件で末尾が本件。
- `/source/kagoshima-deliveryhealth-blog-romantic-girls.html` は 404、`/includefile/dataset_kagoshima-deliveryhealth-blog-romantic-girls.php` は 403。
- Cursor ブラウザの本番表示（DOM 計測）で、記事は PC 1280px・スマートフォン 390px とも横スクロールなし、はみ出し要素なし、accent `#B84C68`、CTA 2ボタンが同一行・文字は折り返さない、プロフィールリンクは下線付き。本番TOPのブログ欄は PC・スマートフォンとも15行、末尾が本件、一覧ボタンは枠外、行のはみ出しなし。

### 未確認事項

- ブラウザコンソールのエラー有無（ローカル・本番とも）。
- 本番の記事・TOPブログ欄のスクリーンショットによる目視確認は未実施（本番は DOM 計測のみ。ローカルのスクリーンショットは一部切り取られたため、ローカルも DOM 計測を主な根拠とした）。
- `blog.css?v=434b4179` と実ファイル（LF）の先頭8桁の不一致は未解決（別案件）。機能影響は確認していない。

### 対応

- 完了記録として本記録を追加し、履歴ファイルのみを GitHub へ反映する（`[skip ci]`）。

### 結果

- 記事の GitHub 反映と本番公開は完了。

## 現在

- Remaining Work: なし（未確認事項を除く）
- Next Action: なし
