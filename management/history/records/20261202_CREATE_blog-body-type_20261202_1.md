# ローカル作成・検証と本番公開準備

- History: [`20261202_CREATE_blog-body-type.md`](../20261202_CREATE_blog-body-type.md)
- Record Date: 2026-12-02
- Sequence: 1
- Status: Verification Pending

## 記録

### 確認済み事実

- slug `body-type` の衝突はなく、指定画像4点はいずれも 1000×750 でローカルに存在した。
- `candy-blog-template.cmd create` で公開PHP・dataset・`dataset_base.php`・`blog.html`・`index.html`・`sitemap.xml` を準備し、source HTML を正式テンプレート構成（既存の求人ブログと同一構成）で本文完成版に差し替えた。
- ブログカテゴリ「求人」に従い、固定CTAは「女の子一覧」「求人情報はコチラ」。
- 既存テーマに `#A58BC5` はなく（`blog-theme-dusty-lavender` は `#8976AF`、`blog-theme-lavender-purple` は `#9575B5`）、`blog-theme-muted-lavender` を `blog.css` に新規追加し、参照 `v=62554a9f` を blog.css を参照する全HTMLへ同期した。記事別CSSは作成していない。
- FAQがないため FAQPage JSON-LD は省略し、Article と BreadcrumbList のみとした。著者・日付は未提供のため追加していない。
- 関連記事は共通ヘルパーの決定的選定結果（blog 3件 + area 3件）を使用した。
- `candy-blog-template.cmd check` は、原稿指定の本文内リンク1件を関連記事として数えるため「関連記事数不整合: 7」で STOP を返す。これは本文内リンクを関連記事と同一視する検査仕様の制約であり、既存の求人ブログ（本文内リンクあり）でも同条件になる。記事の不備ではないと判断し、`candy-site-state.cmd check --target body-type` と独立検証で代替確認した。
- `candy-site-state.cmd write` 後の `check` は `CHECK=OK`、`check --target body-type` は `structure=COMPLETE`、`seo=OK`、`images=OK`、`list=1`、`sitemap=1`、`issues=NONE`。
- 独立検証（JSON-LD構文、title/description/canonical/OGP一致、目次とH2、重複ID、固定CTA、画像配置と画像説明、原稿全行の存在、ブログ一覧・TOP末尾15件・サイトマップ）はすべて合格。
- ローカル表示確認（PC 1280px、スマートフォン 390px）で、記事画像4点が `naturalWidth/Height` 1000×750、accent `#A58BC5`、横スクロールなし、求人CTAの順序、TOPブログ欄（15件、末尾が本件、一覧ボタンは枠外）を確認した。

### 対応

- ローカル作成一式と生成管理書同期まで完了。
- 続けて許可済みの git add・commit・push（各1回）と本番公開確認を実施する。

### 結果

- ローカル作成・機械検証・PC/SP実表示確認まで完了。GitHub反映と本番公開は、この記録の作成時点で未実施。

## 現在

- Remaining Work: git add・commit・push、Actionsによる本番公開確認、完了履歴の追記
- Next Action: 対象ファイルのみを `main` へ commit / push し、本番URLを確認する
