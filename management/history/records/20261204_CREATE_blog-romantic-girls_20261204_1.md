# ローカル作成・検証と GitHub 反映・本番公開準備

- History: [`20261204_CREATE_blog-romantic-girls.md`](../20261204_CREATE_blog-romantic-girls.md)
- Record Date: 2026-12-04
- Sequence: 1
- Status: Verification Pending

## 記録

### 確認済み事実

- Git 事前確認: ブランチ `main`、ローカル HEAD と GitHub `main` は同一 SHA `7ac8ac10bd1a34df82904e45dbd790246ee43745`（GitHub にはほかに `feature/member-loyalty-mypage` がある）。slug `romantic-girls` の既存ファイル・登録の衝突はなかった。
- `candy-blog-template.cmd create` で公開PHP・dataset・`dataset_base.php`・`blog.html`・`index.html`・`sitemap.xml` を準備し、source HTML を正式テンプレート構成（直近の一般ブログ `kiss` と同一構成）で本文完成版に差し替えた。
- ブログカテゴリ「一般」に従い、固定CTAは「女の子一覧」「本日の出勤情報」（誘導文は「女の子一覧と本日の出勤情報も、こちらからご覧ください。」）。
- 既存テーマに `#B84C68` はなく、`blog-theme-berry-rose`（accent `#B84C68`）を `blog.css` に新規追加した。記事別CSSは作成していない。`blog.css` の参照 `v` は作業コピー（CRLF）の SHA-256 先頭8桁 `434b4179` に揃え、`HP` 内の参照88件を同期した（直前案件と同じ方式。リポジトリ実ファイル（LF）の先頭8桁とは一致しない既知事象は別案件のまま）。
- JSON-LD は Article と BreadcrumbList のみ。著者・日付は追加していない。女の子 ItemList は、原稿にプロフィール画像・情報の掲載指定がなく台帳の `PUBLIC` 情報を表示しないため省略した。関連記事は共通ヘルパーの決定的選定結果（blog 3件 + area 3件）を使用した。TOP画（`_1.jpg`）は `blog-hero` と OGP・Article の画像に使用した。
- 原稿内の単独改行（3箇所）は `<br>` で保持した。H1 は PC・スマートフォンとも「キャンディ女子特集」が1語として折り返すよう `blog-nowrap` を使用した。
- `candy-blog-template.cmd check` は `CHECK_OK`。`candy-site-state.cmd write` 後の `check` は `CHECK=OK`、`check --target romantic-girls` は `structure=COMPLETE`、`seo=OK`、`images=OK`、`list=1`、`sitemap=1`、`issues=NONE`。`preview/sync-sitemap-lastmod` は変更0件。
- 独立検証（すべて合格）: 原稿77行（見出し・本文・リスト項目・太字）が記事内に原稿順で完全一致、画像4点（`_2`〜`_5`）は指定位置の直下に配置され画像説明が指定文どおり、目次と H2（scene1〜5）の一致、重複IDなし、H1 1件、robots=index、JSON-LD 2件の構文、プレースホルダなし、style 属性・styleブロックなし、プロフィールリンク3件の href、固定CTA 2件の順序・文言・href・class、`.blog-cta` が `.blog-related` の前に1件、ブログ一覧93件が一意でTOPが末尾15件と一致、公開PHP・dataset・`dataset_base.php` の `php -l` エラーなし、画像5点は 1000×750。
- ローカル表示確認（静的プレビューサーバー、`.php` を `HP/source/*.html` へ対応付け、Cursor ブラウザ）: PC 1280px・スマートフォン 390px とも横スクロールなし、画像5点が `complete`・natural 1000×750・`currentSrc` が画像URL、accent `#B84C68`、CTA 2ボタンは PC・スマートフォンとも1行に収まる、プロフィールリンクは下線付き。TOPブログ欄は PC・スマートフォンとも15行、末尾が本件、一覧ボタンは枠外、行のはみ出しなし。スクリーンショットで導入部・図とキャプション・プロフィールリンク・CTA・関連記事・TOPブログ欄の表示崩れがないことを目視確認した。

### 未確認事項

- ローカル表示は静的サーバーでの確認で、PHP実行（`dataset_base.php`）経由の表示とブラウザコンソールのエラー有無は未確認。

### 対応

- ローカル作成一式と生成管理書同期まで完了。続けて許可済みの git add・commit・push と本番公開確認を実施する。

### 結果

- ローカル作成・機械検証・PC/SP実表示確認まで完了。GitHub反映と本番公開は、この記録の作成時点で未実施。

## 現在

- Remaining Work: git add・commit・push、Actionsによる本番公開確認、完了履歴の追記
- Next Action: 対象ファイルのみを `main` へ commit / push し、本番URLを確認する
