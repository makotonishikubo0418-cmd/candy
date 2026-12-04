# ローカル作成・検証と GitHub 反映・本番公開準備

- History: [`20261204_CREATE_blog-seiso-personality.md`](../20261204_CREATE_blog-seiso-personality.md)
- Record Date: 2026-12-04
- Sequence: 1
- Status: Verification Pending

## 記録

### 確認済み事実

- 作業リポジトリは `C:\Codex\Candy`（ブランチ `main`、HEAD は GitHub `main` と同一 SHA `1cf27791`）。作業ツリーで欠落していた `management/specs` 等のうち、HEAD と同一内容の 1834 ファイルを作業環境へ復元して管理書を参照した（コミット対象外）。PHP が未導入だったため PHP 8.2.36 をユーザー領域へ導入し、`candy-blog-template doctor` が `READY_LOCAL` になることを確認した。slug `seiso-personality` の既存ファイル・登録の衝突はなかった。
- `candy-blog-template create` で公開PHP・dataset・`dataset_base.php`・`blog.html`・`index.html`・`sitemap.xml` を準備し、source HTML を正式テンプレート構成（直近の一般ブログ `romantic-girls` と同一構成）で本文完成版に差し替えた。本文は原稿ファイルから機械的に生成し、手入力による転記は行っていない。
- ブログカテゴリ「一般」に従い、固定CTAは「女の子一覧」「本日の出勤情報」（誘導文は「女の子一覧と本日の出勤情報も、こちらからご覧ください。」）。
- 既存の `blog-theme-dusty-blue` は `#7395B5` で `work-clothes` が使用中のため変更せず、指定色 `#7895B2` の `blog-theme-dusty-blue-7895b2` を `blog.css` に新規追加した（accent `#7895B2`、同系色相で濃淡を派生）。記事別CSSは作成していない。`blog.css` の参照 `v` は作業コピー（CRLF）の SHA-256 先頭8桁 `c318bd02` に揃え、`HP` 内の参照90件（既存89件の更新＋本記事、各1行のみの差分）を同期した。
- 原稿の `**…**` は `<strong>` にした。本文内リンクは原稿の `👉` 表記と空白をそのままに、`seiso-girls` へのリンクは `class="fade"` なし、`girls.php` の3件は既存の一般ブログ（`romantic-girls`）と同じ `class="fade"` とした。リンク先は既存記事と同じ相対 URL（`./…php`）。
- 画像4点の配置は原稿指定どおり（TOP画、各女の子 H3 見出し直下）。画像説明3点は原稿指定の文を `figcaption` で設置し、設置指示コメントと `-` の仕切り線は記事に含めていない。alt は実画像を確認して作成した。H1 は「キャンディ」の途中改行を避けるため、既存の `blog-nowrap` を「キャンディ」にだけ付与した（表示文言は変更なし）。
- FAQ がなく、女の子紹介は台帳の公開レコードを使うカード形式ではないため FAQPage と ItemList は省略し、Article と BreadcrumbList のみとした。著者・日付は追加していない。meta description は原稿の趣旨のみから作成した。関連記事は scaffold の決定的選定結果（blog 3件 + area 3件）を `aside.blog-related` で使用した。
- `candy-blog-template check` は `CHECK_OK`。`candy-site-state write` 後の `check` は `CHECK=OK`、`check --target seiso-personality` は `structure=COMPLETE`、`seo=OK`、`images=OK`、`list=1`、`sitemap=1`、`issues=NONE`。`php -d short_open_tag=1 -l` は公開PHP・dataset・`dataset_base.php` でエラーなし。
- 独立検証: 原稿の見出し・本文 67 単位（強調記号を除く）が記事内に原稿順で完全一致、原稿ファイルがユーザー原文と一致、目次と H2（scene1〜4）の一致、重複IDなし、H1 1件、title/description/canonical/OGP の一致、robots=index、JSON-LD 2件の構文、プレースホルダなし、画像4点の実在・1000×750・`nolazy`、固定CTA 2件の順序・文言・href・class、`.blog-cta` が `.blog-related` の前、リンク先の公開PHP実在、`blog.css` の `v` と実ハッシュの一致、テーマCSSの定義。
- ローカル表示確認（`.php` を `HP/source/*.html` へ対応付けた一時 PHP サーバー、Cursor ブラウザ）: PC 1280px 相当・スマートフォン 390px とも横スクロールなし、画像4点が `complete`・natural 1000×750、accent `#7895B2`、CTA 2ボタンは PC・スマートフォンとも1行に並ぶ。TOPブログ欄は 15 行で末尾が本件、順序は `blog.html` と一致、横スクロールなし、一覧ボタンは枠外。PC（62%縮小表示）とスマートフォンのスクリーンショットで導入部・目次・図とキャプション・本文内リンク・CTA・関連記事・TOPブログ欄の表示崩れがないことを目視確認した。

### 未確認事項

- ローカル表示は静的対応サーバーでの確認で、`dataset_base.php` 経由の PHP 実行時の表示とブラウザコンソールのエラー有無は未確認。
- PC のスクリーンショットは実ビューポート 1280px ではなく 62% 縮小表示で確認した。

### 対応

- ローカル作成一式と生成管理書同期まで完了。続けて許可済みの git add・commit・push（1回）と本番公開確認を実施する。

### 結果

- ローカル作成・機械検証・PC/SP表示確認まで完了。GitHub反映と本番公開は、この記録の作成時点で未実施。

## 現在

- Remaining Work: git add・commit・push（1回）、Actionsによる本番公開確認
- Next Action: 対象ファイルのみを `main` へ commit / push し、本番URLを確認する
