# ローカル作成・検証と本番公開準備

- History: [`20261201_CREATE_blog-blowjob-review.md`](../20261201_CREATE_blog-blowjob-review.md)
- Record Date: 2026-12-01
- Sequence: 1
- Status: Verification Pending

## 記録

### 確認済み事実

- slug `blowjob-review` の衝突はなく、指定画像5点はいずれも 1000×750 でローカルに存在した。
- 正式テンプレートに沿って source HTML・公開PHP・dataset を作成し、`dataset_base.php`・`blog.html`・`index.html`・`sitemap.xml` へ登録した。
- ブログカテゴリ「一般」に従い、固定CTAは「女の子一覧」「本日の出勤情報」。
- ポイント色は既存 `blog-theme-deep-plum` を使用し、記事別CSSは作成していない。
- FAQがないため FAQPage JSON-LD は省略し、Article と BreadcrumbList のみとした。著者は原文の「まいまい」を反映し、日付は未提供のため追加していない。
- 関連記事は共通ヘルパーの決定的選定結果（blog 3件 + area 3件）を使用した。
- `candy-site-state.cmd check --target blowjob-review` は `structure=COMPLETE`、`seo=OK`、`images=OK`、`issues=NONE`。
- ローカル表示確認（PC・390px幅）で記事画像5点の `naturalWidth/Height` が 1000×750、横スクロールなし、CTA順とTOP末尾15件末尾への新規記事表示を確認した。

### 対応

- ローカル作成一式と生成管理書同期まで完了。
- 続けて許可済みの git add・commit・push と本番公開確認を実施する。

### 結果

- ローカル作成・機械検証・PC/SP実表示確認まで完了。GitHub反映と本番公開は未実施。

## 現在

- Remaining Work: git add・commit・push、Actionsによる本番公開確認、完了履歴の追記
- Next Action: 対象ファイルのみを `main` へ commit / push し、本番URLを確認する
