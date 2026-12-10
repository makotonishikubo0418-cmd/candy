# 未経験1ヶ月ブログの作成と公開 経過記録 20261210_1

- Status: In Progress
- Date: 2026-12-10

## この時点の計画

`C:\Codex\FSG\Candy` に求人ブログを作成し、ローカル検証後に `main` へ commit・push して本番公開する。`C:\Codex\Candy` は公開元にしない。

## 実行結果

- 公開PHP、source HTML、dataset、画像6枚、`dataset_base.php` の分岐、ブログ一覧末尾1件、TOP最新15件、サイトマップを追加した。
- `blog.css` に `blog-theme-dusty-apricot`（`#D49A82`）を追加した。LF の SHA-256 先頭8桁は `474b0d40`。新記事と正式テンプレートの `blog.css?v=` だけをこの値へ更新した。
- 関連リンクは共通ロジックの結果で、ブログが tallbeautygirl、slendergirl、petitegirl、エリアが koraicho、jigenjicho、yoshino。
- 共有検証は ERRORS 0。`candy-site-state.cmd write` は changed=7 unchanged=3。対象 check は structure=COMPLETE、seo=OK、images=OK、list=1、sitemap=1、issues=NONE。
- サイトマップの lastmod 事前確認は urls=362、changed=0。トップと `blog.php` は既に 2026-12-10 だった。
- ローカル表示は記事が幅477と1280で横スクロールなし、アクセント `#D49A82`、画像6枚の実寸は1000×750。幅1280の求人CTAは同じ行に横並び。TOPブログ欄は幅1280と390で15件、末尾が本記事、横スクロールなし。
- `php` は PATH になく、`php -l` は未実施。

## 確認済みの事実

- 作業ツリー `C:\Codex\FSG\Candy` の起点は `origin/main` `ac61692f367768a0ac56296227e7caaadcfac288`。
- 内部リンク `kagoshima-deliveryhealth-blog-female-staff.php` はこのツリーに存在する。

## 未確認

- git commit、push、GitHub Actions の本番反映、本番URLのHTTPと表示。

## 推測・推論

- なし。

## 残作業

- 対象ファイルだけを commit して `origin/main` へ push する。
- 本番デプロイ完了後、公開URLとTOPブログ欄を確認する。
- 確認できたらこの案件の完了記録を追加する。
