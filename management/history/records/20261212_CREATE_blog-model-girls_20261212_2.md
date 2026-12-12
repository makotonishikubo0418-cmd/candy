# モデル系美女ブログの作成と公開 経過記録 20261212_2

- History: [`20261212_CREATE_blog-model-girls.md`](../20261212_CREATE_blog-model-girls.md)
- Record Date: 2026-12-12
- Sequence: 2
- Status: Completed

## 記録

### 確認済み事実

- `C:\Codex\FSG\Candy` の `main` へ `a70a83c428133c8c7e2b8de30dd7bb6e945d9b73` を commit し、`bd7614c0..a70a83c4` を `origin/main` へ push した。続けて `dfecca5359c004b046984d54f3dc6c8571b4d17f` を commit し、`a70a83c4..dfecca53` を `origin/main` へ push した。ライブ `main` は `dfecca5359c004b046984d54f3dc6c8571b4d17f` と一致した。
- 作業ツリーの `blog.css` は CRLF で SHA-256 先頭8桁が `def6a015` だった。Git に保存され本番へ出たバイトは LF で、先頭8桁は `35843818`。2件目の commit で、本記事と正式テンプレートの `blog.css?v=` を `35843818` に合わせた。既存記事の `?v=` は変更していない。
- GitHub Actions の CANDY Production Deploy run `48932448136` は `a70a83c4` に対して `completed` / `success`。run `48932833780` は `dfecca53` に対して `completed` / `success`。URL は `https://github.com/makotonishikubo0418-cmd/candy/actions/runs/48932833780`。どちらの deploy job も PHP lint、承認済み配置、本番入口確認が success。preview は skipped。配置ログの `DEPLOYED` 行は取得していない。
- 本番 `https://www.55810.com/kagoshima-deliveryhealth-blog-model-girls.php` は HTTP 200、`text/html; charset=UTF-8`。`blog-theme-mauve-pink-b48ead`、`blog.css?v=35843818`、`robots` は `index`、一般CTA、本文リンク5件がある。FAQPage と author と datePublished はない。H1 は1件。
- 画像4点は HTTP 200、`image/jpeg`。バイト数と SHA-256 は commit した JPEG と一致する。`blog.css?v=35843818` は HTTP 200、`text/css` で `#B48EAD` と `blog-theme-mauve-pink-b48ead` があり、SHA-256 先頭8桁は `35843818`。
- 本番表示は幅1440（clientWidth 1430）と幅390で横スクロールなし。`--blog-accent` は `#B48EAD`。画像4点の実寸は1000×750。幅1440のCTAは同じ行で横並び（各362×60）。幅390でも2つのボタンが同じ行（各147×56）。
- 本番トップは HTTP 200。幅1440（clientWidth 1430）と幅390でスタッフブログ欄は15件、先頭が面接不安、末尾が本記事、`ブログ一覧はコチラ` は枠の外、横スクロールなし。枠幅は1440で1050、幅390で390。`blog.php` は HTTP 200で本記事がある。サイトマップの本記事 URL があり、`lastmod` は `2026-12-12`。
- 本文リンクの `petitegirl.php`、`gap-moe.php`、`girls.php?no=1460`、`1016`、`951`、`girls_list.php`、`schedule.php` はいずれも HTTP 200。
- `Text_hotel_data/画像データ/kagoshimadaiichihotelkamoike_2.jpg` は commit していない。公開元は `C:\Codex\FSG\Candy`。ローカルに `php` コマンドは見つからなかった。

### 結果

- 記事の公開と、本番URL・トップ・ブログ一覧・サイトマップの確認が完了した。

## 現在

- Remaining Work: None
- Next Action: None
