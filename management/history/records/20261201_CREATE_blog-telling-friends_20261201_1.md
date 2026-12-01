# ローカル作成・検証と本番公開準備

- History: [`20261201_CREATE_blog-telling-friends.md`](../20261201_CREATE_blog-telling-friends.md)
- Record Date: 2026-12-01
- Sequence: 1
- Status: Verification Pending

## 記録

### 確認済み事実

- slug `telling-friends` の衝突はなく、指定画像4点はいずれも 1000×750 でローカルに存在した。
- 正式テンプレートに沿って source HTML・公開PHP・dataset を作成し、`dataset_base.php`・`blog.html`・`index.html`・`sitemap.xml` へ登録した。
- ブログカテゴリ「求人」に従い、固定CTAは「女の子一覧」「求人情報はコチラ」。
- 既存テーマに `#548C88` はなく、`blog-theme-deep-mint`（`#438C83`）・`blog-theme-deep-teal`（`#417F80`）とも異なるため、`blog-theme-teal-green` を `blog.css` に新規追加し、参照 `v=9f23e40b` を同期した。記事別CSSは作成していない。
- FAQがないため FAQPage JSON-LD は省略し、Article と BreadcrumbList のみとした。著者・日付は未提供のため追加していない。
- 関連記事は共通ヘルパーの決定的選定結果（blog 3件 + area 3件）を使用した。
- `candy-site-state.cmd check --target telling-friends` は `structure=COMPLETE`、`seo=OK`、`images=OK`、`issues=NONE`。
- ローカル表示確認（PC・390px幅）で記事画像4点の `naturalWidth/Height` が 1000×750、accent `#548C88`、横スクロールなし、求人CTA順、TOP末尾15件末尾への新規記事表示を確認した。

### 対応

- ローカル作成一式と生成管理書同期まで完了。
- 続けて許可済みの git add・commit・push と本番公開確認を実施する。

### 結果

- ローカル作成・機械検証・PC/SP実表示確認まで完了。GitHub反映と本番公開は未実施。

## 現在

- Remaining Work: git add・commit・push、Actionsによる本番公開確認、完了履歴の追記
- Next Action: 対象ファイルのみを `main` へ commit / push し、本番URLを確認する
