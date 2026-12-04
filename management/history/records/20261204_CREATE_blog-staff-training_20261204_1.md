# ローカル作成・検証と GitHub 反映・本番公開準備

- History: [`20261204_CREATE_blog-staff-training.md`](../20261204_CREATE_blog-staff-training.md)
- Record Date: 2026-12-04
- Sequence: 1
- Status: Verification Pending

## 記録

### 確認済み事実

- Git 事前確認: ブランチ `main`、HEAD と GitHub `main` は同一 SHA `d18910dbfc0985bb5158f8f99d137523cf3ca696`（GitHub にはほかに `feature/member-loyalty-mypage` がある）。slug `staff-training` の既存ファイル・登録の衝突はなかった。
- `candy-blog-template.cmd create` で公開PHP・dataset・`dataset_base.php`・`blog.html`・`index.html`・`sitemap.xml` を準備し、source HTML を正式テンプレート構成（直近の求人ブログ `40-questions` と同一構成）で本文完成版に差し替えた。
- ブログカテゴリ「求人」に従い、固定CTAは「女の子一覧」「求人情報はコチラ」（誘導文は「女の子一覧と求人情報も、こちらからご覧ください。」）。
- 既存テーマに `#527A9B` はなく、`blog-theme-steel-blue`（accent `#527A9B`）を `blog.css` に新規追加した。記事別CSSは作成していない。`blog.css` の参照 `v` は作業コピー（CRLF）の SHA-256 先頭8桁 `ed4c4f36` に揃え、`HP` 内の参照89件（既存88件の更新＋本記事）を同期した（直前案件と同じ方式）。
- 本文内の2リンクは `class="fade"` を付けていない（関連記事の数え上げとの不整合を避ける既存方式）。本文内リンクは `blog.css` の `.blog-section p a` で下線付き表示にした。
- FAQ・女の子紹介がないため FAQPage と ItemList は省略し、Article と BreadcrumbList のみとした。著者・日付は追加していない。関連記事は共通ヘルパーの決定的選定結果（blog 3件 + area 3件）を使用した。TOP画（`_1.jpg`）は `blog-hero` と OGP・Article の画像に使用した。meta description は原稿の趣旨のみから作成した。
- 画像3点の配置は原稿指定どおり（TOP画、「キャンディではスタッフも接客研修を行っています！」見出し直下、「…大切な役割なんです♡」段落直下）。画像説明は2点に原稿指定の文を `figcaption` で設置し、原稿内の設置指示コメントと `-` の仕切り線は記事に含めていない。
- `candy-blog-template.cmd check` は `CHECK_OK`。`candy-site-state.cmd write` 後の `check` は `CHECK=OK`、`check --target staff-training` は `structure=COMPLETE`、`seo=OK`、`images=OK`、`list=1`、`sitemap=1`、`issues=NONE`。`preview/sync-sitemap-lastmod` は変更0件。
- 独立検証（50項目。49合格、1件は検査式の誤検知）: 原稿の見出し・本文・リスト項目・画像説明の全行が記事内に原稿順で完全一致、目次と H2（scene1〜4）の一致、重複IDなし、H1 1件、title/description/canonical/OGP/JSON-LD の一致、robots=index、JSON-LD 2件の構文、プレースホルダなし、画像3点の実在・1000×750・`nolazy`・alt、固定CTA 2件の順序・文言・href・class、`.blog-cta` が `.blog-related` の前に1件、関連記事6件と本文内リンク2件の公開PHP実在、ブログ一覧の一意性と末尾追加、TOPが末尾15件と一致、サイトマップ1件、`dataset_base.php` の登録、公開PHP・dataset・`dataset_base.php` の `php -l` エラーなし。不合格1件は、記事共通の末尾スクリプト内の文字列 `.faq-item` を FAQ 本体と誤検知したもので、FAQ 表示・FAQPage・ItemList は存在しない。
- ローカル表示確認（静的プレビューサーバー、`.php` を `HP/source/*.html` へ対応付け、Cursor ブラウザ）: PC 1280px・スマートフォン 390px とも横スクロールなし、画像3点が `complete`・natural 1000×750・`currentSrc` が画像URL、accent `#527A9B`、CTA 2ボタンは PC・スマートフォンとも1行に収まる。TOPブログ欄は PC・スマートフォンとも15行、末尾が本件、一覧ボタンは枠外、行のはみ出しなし。PC のスクリーンショットで導入部・目次・図とキャプション・本文内リンク・CTA・関連記事・TOPブログ欄の表示崩れがないことを目視確認した。スマートフォンのスクリーンショットは取得ツールの切り出し制約で連結画像となり、画像・見出し・CTA付近の目視確認にとどめ、行・ボタン・横幅は DOM 計測値を根拠とした。

### 未確認事項

- ローカル表示は静的サーバーでの確認で、PHP実行（`dataset_base.php`）経由の表示とブラウザコンソールのエラー有無は未確認。

### 対応

- ローカル作成一式と生成管理書同期まで完了。続けて許可済みの git add・commit・push と本番公開確認を実施する。

### 結果

- ローカル作成・機械検証・PC/SP表示確認まで完了。GitHub反映と本番公開は、この記録の作成時点で未実施。

## 現在

- Remaining Work: git add・commit・push、Actionsによる本番公開確認、完了履歴の追記
- Next Action: 対象ファイルのみを `main` へ commit / push し、本番URLを確認する
