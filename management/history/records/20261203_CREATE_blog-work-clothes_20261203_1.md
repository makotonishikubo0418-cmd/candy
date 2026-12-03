# ローカル作成・検証と GitHub 反映・本番公開準備

- History: [`20261203_CREATE_blog-work-clothes.md`](../20261203_CREATE_blog-work-clothes.md)
- Record Date: 2026-12-03
- Sequence: 1
- Status: Verification Pending

## 記録

### 確認済み事実

- Git 事前確認: ブランチ `main`、HEAD と GitHub `main` は同一 SHA `1a395f3bed5f761f5269d54a748fc287c3c865a9`。slug `work-clothes` の既存ファイル・登録の衝突はなかった。
- `candy-blog-template.cmd create` で公開PHP・dataset・`dataset_base.php`・`blog.html`・`index.html`・`sitemap.xml` を準備し、source HTML を正式テンプレート構成（直近の求人ブログと同一構成）で本文完成版に差し替えた。
- ブログカテゴリ「求人」に従い、固定CTAは「女の子一覧」「求人情報はコチラ」（誘導文は「女の子一覧と求人情報も、こちらからご覧ください。」）。
- 既存テーマに `#7395B5` はなく、`blog-theme-dusty-blue` を `blog.css` に新規追加した。記事別CSSは作成していない。`blog.css` の参照 `v` は作業コピー（CRLF）の SHA-256 先頭8桁 `a1f03e56` に揃え、`HP/source` 等の参照85ファイル中84件を同期した（直前案件 `20261203_CREATE_blog-quit_20261203_1.md` と同じ方式。リポジトリ実ファイル（LF）の先頭8桁とは一致しない既知事象は別案件のまま）。
- FAQ・女の子紹介・本文内リンクがないため FAQPage と ItemList は省略し、Article と BreadcrumbList のみとした。著者・日付は追加していない。関連記事は共通ヘルパーの決定的選定結果（blog 3件 + area 3件）を使用した。TOP画（`_1.jpg`）は他記事と同じ `blog-hero` と OGP・Article の画像に使用した。
- `candy-blog-template.cmd check` は `CHECK_OK`。`candy-site-state.cmd write` 後の `check` は `CHECK=OK`、`check --target work-clothes` は `structure=COMPLETE`、`seo=OK`、`images=OK`、`list=1`、`sitemap=1`、`issues=NONE`。`preview/sync-sitemap-lastmod` は変更0件。
- 独立検証（すべて合格）: 原稿64行（見出し・本文・画像コメント）が記事内に原稿順で全て存在し、記事内の原稿外テキストは H1・目次見出し・パンくず用ラベルのみ。目次と H2（scene1〜5）の一致、重複IDなし、H1 1件、title/description/canonical/OGP/JSON-LD の一致、robots=index、JSON-LD 2件の構文、プレースホルダなし、画像4点の実在・1000×750・`nolazy`、固定CTA 2件の順序・文言・href・class、`.blog-cta` が `.blog-related` の前に1件、関連記事6件の公開PHP実在、ブログ一覧89件が一意でTOPが末尾15件と一致、公開PHP・dataset・`dataset_base.php` の `php -l` エラーなし。
- ローカル表示確認（静的プレビューサーバー、`.php` を `HP/source/*.html` へ対応付け、Cursor ブラウザ）: PC 1280px・スマートフォン 390px とも横スクロールなし、画像4点が `complete`・natural 1000×750・`currentSrc` が画像URL、accent `#7395B5`、CTA 2ボタンは PC・スマートフォンとも1行に収まる。TOPブログ欄は PC・スマートフォンとも15行、末尾が本件、一覧ボタンは枠外、行のはみ出しなし。スクリーンショットで導入部・図とキャプション・CTA・関連記事・HOMEボタン・TOPブログ欄の表示崩れがないことを目視確認した。

### 未確認事項

- ローカル表示は静的サーバーでの確認で、PHP実行（`dataset_base.php`）経由の表示とブラウザコンソールのエラー有無は未確認。

### 対応

- ローカル作成一式と生成管理書同期まで完了。続けて許可済みの git add・commit・push と本番公開確認を実施する。

### 結果

- ローカル作成・機械検証・PC/SP実表示確認まで完了。GitHub反映と本番公開は、この記録の作成時点で未実施。

## 現在

- Remaining Work: git add・commit・push、Actionsによる本番公開確認、完了履歴の追記
- Next Action: 対象ファイルのみを `main` へ commit / push し、本番URLを確認する
