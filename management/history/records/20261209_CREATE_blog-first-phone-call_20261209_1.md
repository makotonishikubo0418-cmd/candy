# 初めて電話する方へブログの作成と公開

- History: [`20261209_CREATE_blog-first-phone-call.md`](../20261209_CREATE_blog-first-phone-call.md)
- Record Date: 2026-12-09
- Sequence: 1
- Status: Completed

## 記録

### 確認済み事実

- 作業リポジトリは `C:\Codex\FSG\Candy`。作業前の `main` は `ee0418d96b56c6c22b3f7125d3e218d89be6b87d` で、ライブ GitHub の `main` と一致した。ローカルブランチは `main` のみ。GitHub には `main` と同じ SHA のほか `feature/member-loyalty-mypage`（`eec1bd3046f614d90fff30f31ad5f96ecaae1c45`）がある。未コミットは `Text_hotel_data/画像データ/kagoshimadaiichihotelkamoike_2.jpg` のみだった。
- 同一 slug、canonical、一覧、サイトマップの既存登録はなかった。
- 画像5点を `C:\Users\OfficeLS\Desktop\Candy\HP\imgHtml\new_202601\blog` から `C:\Codex\FSG\Candy` の同じ相対パスへコピーした。コピー前の宛先は存在せず、上書きはしていない。コピー元5点は残っている。いずれも JPEG、1000×750。SHA-256 は `_1` が `19bc2c1bd53a723f69ba48dd8e4e1a7cd25cb7b797d97d9ed7c3e11c0248df58`（80,908 bytes）、`_2` が `7da6c828ed7b437a1fad0abae58194fd4bb06933306acf3e458cac110e873a6b`（88,306 bytes）、`_3` が `9ed87712dac10447b0543b183702f760626feba4497d44cf71d71e64141b789e`（57,584 bytes）、`_4` が `132ca30f3154763ff82f845ea4b71fef2e2eca27288ec04153c520ace4b62bf1`（86,112 bytes）、`_5` が `651f2c0d02ad8e7893855598212c7eebaa6122b535c77e5d479e1263840e8f90`（87,482 bytes）。
- 新規: `HP/kagoshima-deliveryhealth-blog-first-phone-call.php`、`HP/includefile/dataset_kagoshima-deliveryhealth-blog-first-phone-call.php`、`HP/source/kagoshima-deliveryhealth-blog-first-phone-call.html`、画像5点。
- 更新: `HP/css/blog.css`（`blog-theme-mint-green-5b9b91` を追加。アクセント `#5B9B91`、強調色 `#487A72`）、`HP/includefile/dataset_base.php`、`HP/source/blog.html`、`HP/source/index.html`（最新15件。最古の `gracoro-2026` を外し、本記事を末尾へ追加。先頭は `work-benefits`）、`HP/sitemap.xml`、新記事と正式テンプレートの `blog.css?v=396bd54d`、生成管理書。
- 本文リンク2件は `class="fade"` を付けず、関連記事欄の6件だけ `fade`。JSON-LD は Article と BreadcrumbList。著者と公開日は入れていない。FAQ と女の子紹介カードはない。
- CTA: 導入文「女の子一覧と本日の出勤情報も、こちらからご覧ください。」左「女の子一覧」`./girls_list.php`（`blog-cta-link is-primary`）、右「本日の出勤情報」`./schedule.php`（`blog-cta-link is-secondary`）。`.blog-cta` は1件。
- 関連記事は決定的選出のブログ3件（`shiroutogirl`、`tallbeautygirl`、`poccharigirl`）とエリア3件（`koraicho`、`kasugacho`、`kinkocho`）。
- 生成管理書の `check --target kagoshima-deliveryhealth-blog-first-phone-call` は `structure=COMPLETE`、`seo=OK`、`images=OK`、`list=1`、`sitemap=1`、`issues=NONE`、`CHECK=OK`。fingerprint は `sha256:bdcd762689b01c8ba25bc231f3b9386cfbd57f8dada70b1ea4a9ecdf04879b36`。サイトマップの本記事 `lastmod` は `2026-12-09`。TOP と `blog.php` の `lastmod` は作業前から `2026-12-09` だったため、同期の変更件数は 0。
- ローカル `127.0.0.1:8766`: 記事は PC（幅1280、clientWidth 1270）とスマートフォン（幅390）で横スクロールなし。アクセント `#5B9B91`。画像5点は 1000×750。PC の CTA は横並び（各362×60）。スマートフォンの CTA は横並び（各147×56、各1行）。TOP画のスマートフォン表示は 390×293。本文画像のスマートフォン表示幅は 346。TOPブログ欄は15件、先頭が `work-benefits`、末尾が本記事、横スクロールなし。PC の枠幅は1050、ボタンは250×58。スマートフォンの枠幅は390、最長リンク幅は369。
- 本番記事 `https://www.55810.com/kagoshima-deliveryhealth-blog-first-phone-call.php`: HTTP 200。H1 は1件。テーマ、`blog.css?v=396bd54d`、一般CTA、本文リンク2件を含む。`robots` は index。FAQPage と author はない。画像5点は HTTP 200、`image/jpeg`、バイト数と SHA-256 がローカルと一致する。本番 `blog.css?v=396bd54d` は HTTP 200、`text/css` で `#5B9B91` と `blog-theme-mint-green-5b9b91` を含む。`blog.php`、TOP、`sitemap.xml` に本記事URLが各1件ある。
- 本番ブラウザ: PC幅1280（clientWidth 1270）で横スクロールなし、`--blog-accent` は `#5B9B91`、強調は `rgb(72, 122, 114)`、画像5点は読込完了で 1000×750、CTA は横並び（各362×60）。スマートフォン幅390で横スクロールなし、TOP画の表示は 390×293、CTA は横並び（各147×56、各1行）。
- 本番TOP: PC幅1280（clientWidth 1270）でブログリンク15件、枠幅1050、ボタン250×58、枠外、横スクロールなし。スマートフォン幅390で15件、枠幅390、最長リンク幅369、枠外、横スクロールなし。先頭は `work-benefits`、末尾は本記事。
- Git: `109849c590aa50184e0b3082cb5984074b98261e` を `origin/main` へ push。ホテル画像は含めていない。push 後のライブ `main` はこの SHA と一致した。
- デプロイ: Actions run `48237912854`（head SHA `109849c590aa50184e0b3082cb5984074b98261e`）は success。`https://github.com/makotonishikubo0418-cmd/candy/actions/runs/48237912854`
- `C:\Codex\Candy` には、この作業でファイルを作成・変更・削除していない。

### 決定

- 作業と push は `C:\Codex\FSG\Candy` の `main` で行う。remote は `https://github.com/makotonishikubo0418-cmd/candy.git`。
- 女の子紹介カードは原稿にないため、女の子情報管理の掲載仕様は記事本文の出典に使わない。
- 未提供の著者と日付は JSON-LD に入れない。FAQPage と ItemList は作らない。
- 記事別CSSは作らず、共通 `blog.css` に `#5B9B91` のテーマを追加する。
- `blog.css?v=` の更新は、本記事と正式テンプレートだけとする。既存記事は以前の `?v=` のままにする。既存テーマの規則は変更しておらず、新しい class を使うのは本記事だけであるため。
- 履歴ファイルだけの反映には `[skip ci]` を付け、この公開の再デプロイを起動しない。

### 対応

- 原稿、画像5点、本文リンク2件、公開PHP、dataset、一覧、TOP最新15件、サイトマップ、共通テーマを作成し、ローカルと本番で表示を確認した。
- 公開コミットを `origin/main` へ push し、本番デプロイの完了を確認した。

### 未確認事項

- ローカルの `php.exe` は見つからず、公開PHPと dataset の `php -l` は未実施。本番デプロイは success。
- ブラウザコンソールのエラー一覧は個別には記録していない。ページと画像5点は HTTP 200 で、DOM 上の画像は読込完了。
- Search Console のインデックス登録は確認していない。
- デプロイログ内の操作件数は、ログに接続情報が出る可能性があるため取得していない。Actions の結論は success。
- サイト全体の入口リダイレクト契約は再実行していない。対象記事URL、`blog.php`、TOP、`sitemap.xml` の公開確認は完了している。

### 結果

- 指定範囲のローカル作成、検証、GitHub 反映、本番公開は完了した。本番記事と TOP ブログ欄の PC・スマートフォン表示を確認した。

## 現在

- Remaining Work: None
- Next Action: None
