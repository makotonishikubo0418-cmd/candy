# しつこいお客様への対応ブログの作成と公開

- History: [`20261209_CREATE_blog-persistent-customer.md`](../20261209_CREATE_blog-persistent-customer.md)
- Record Date: 2026-12-09
- Sequence: 1
- Status: Completed

## 記録

### 確認済み事実

- 作業リポジトリは `C:\Codex\FSG\Candy`。作業前の `main` は `42567fac9423c07f071332391a241223469089e6` で、ライブ GitHub の `main` と一致した。ローカルブランチは `main` のみ。GitHub には `main` と同じ SHA のほか `feature/member-loyalty-mypage` がある。未コミットは `Text_hotel_data/画像データ/kagoshimadaiichihotelkamoike_2.jpg` のみだった。
- 同一 slug、canonical、一覧、サイトマップの既存登録はなかった。ブログ一覧 109 件と TOP 最新15件は作業前に一致していた。
- 画像5点を `C:\Users\OfficeLS\Desktop\Candy\HP\imgHtml\new_202601\blog` から `C:\Codex\FSG\Candy` の同じ相対パスへコピーした。コピー前の宛先は存在せず、上書きはしていない。コピー元5点は残っている。いずれも JPEG、1000×750。SHA-256 は `_1` が `4f6367d11be49488c06017091eb2bf0492be59a595ae4679e68eccb2719c5493`、`_2` が `5c4e46bcf12e1f7ff67d6105a67b639d7099726a768cb43e3c0019581d05e7e2`、`_3` が `ba4086ca9ca5ea0facc46e14c4cc5bbf97ae7715c96a1e76502efc510509b046`、`_4` が `ca71d94d868d6da96d84308ca9d9120849ec3111b3b54ae6119e00d49a1d4bee`、`_5` が `0553ea6d4b506a51b5b95472f1da79997efccd6064f99c9d7209c2d36dd92137`。
- 新規: `HP/kagoshima-deliveryhealth-blog-persistent-customer.php`、`HP/includefile/dataset_kagoshima-deliveryhealth-blog-persistent-customer.php`、`HP/source/kagoshima-deliveryhealth-blog-persistent-customer.html`、画像5点。
- 更新: `HP/css/blog.css`（`blog-theme-muted-rose-pink-c56c88` を追加。アクセント `#C56C88`、強調色 `#AA5873`）、`HP/includefile/dataset_base.php`、`HP/source/blog.html`、`HP/source/index.html`（最新15件。最古の `seiso-personality` を外し、本記事を末尾へ追加。先頭は `gracoro-2026`）、`HP/sitemap.xml`、新記事と正式テンプレートの `blog.css?v=d0c7f9c8`、生成管理書。
- 本文リンク2件は `class="fade"` を付けず、関連記事欄の6件だけ `fade`。JSON-LD は Article と BreadcrumbList。著者と公開日は入れていない。FAQ と女の子紹介カードはない。
- CTA: 導入文「女の子一覧と求人情報も、こちらからご覧ください。」左「女の子一覧」`./girls_list.php`（`blog-cta-link is-primary`）、右「求人情報はコチラ」`./kagoshima-deliveryhealth-blog-privacy-measures.php`（`blog-cta-link is-secondary`）。`.blog-cta` は1件。
- 関連記事は決定的選出のブログ3件（`shiroutogirl`、`poccharigirl`、`glamourgirl`）とエリア3件（`koraicho`、`korimoto`、`arata`）。
- 生成管理書は `candy-site-state write` が `WRITE=OK changed=7`、`check --target kagoshima-deliveryhealth-blog-persistent-customer` が `structure=COMPLETE`、`seo=OK`、`images=OK`、`list=1`、`sitemap=1`、`issues=NONE`、`CHECK=OK`。サイトマップ `lastmod` は TOP と `blog.php` の2件を `2026-12-09` に更新し、本記事も `2026-12-09`。
- ローカル `127.0.0.1:8766`: 記事は PC（幅1280、clientWidth 1270）とスマートフォン（幅390）で横スクロールなし。アクセント `#C56C88`。画像5点は 1000×750。PC の CTA は横並び（各362×60）。スマートフォンの CTA は横並び（各147×56）。TOP画のスマートフォン表示は 390×293。TOPブログ欄は15件、先頭が `gracoro-2026`、末尾が本記事、横スクロールなし。PC の枠幅は1050、ボタンは250×58。スマートフォンの枠幅は390、最長リンク幅は369。
- 本番記事 `https://www.55810.com/kagoshima-deliveryhealth-blog-persistent-customer.php`: HTTP 200。H1 は1件。テーマ、`blog.css?v=d0c7f9c8`、求人CTA、本文リンク2件を含む。FAQPage と author はない。画像5点は HTTP 200、`image/jpeg`、バイト数と SHA-256 がローカルと一致する。本番 `blog.css?v=d0c7f9c8` は HTTP 200 で `#C56C88` と `blog-theme-muted-rose-pink-c56c88` を含む。
- 本番ブラウザ: PC幅1280（clientWidth 1270）で横スクロールなし、`--blog-accent` は `#C56C88`、強調は `rgb(170, 88, 115)`、画像5点は読込完了で 1000×750、CTA は横並び（各362×60）。スマートフォン幅390で横スクロールなし、TOP画の表示は 390×293、CTA は横並び（各147×56）。
- 本番TOP: PC幅1280（clientWidth 1270）でブログリンク15件、枠幅1050、ボタン250×58、横スクロールなし。スマートフォン幅390で15件、枠幅390、最長リンク幅369、横スクロールなし。先頭は `gracoro-2026`、末尾は本記事。`blog.php` と `sitemap.xml` と TOP に本記事URLが各1件ある。
- Git: `e58f7fea973424ae65514188f15160123537dbd6` を `origin/main` へ push。ホテル画像は含めていない。push 後のライブ `main` はこの SHA と一致した。
- デプロイ: Actions run `48224780982`（head SHA `e58f7fea973424ae65514188f15160123537dbd6`）は success。`https://github.com/makotonishikubo0418-cmd/candy/actions/runs/48224780982`
- `C:\Codex\Candy` には、この作業でファイルを作成・変更・削除していない。

### 決定

- 作業と push は `C:\Codex\FSG\Candy` の `main` で行う。remote は `https://github.com/makotonishikubo0418-cmd/candy.git`。
- 女の子紹介カードは原稿にないため、女の子情報管理の掲載仕様は記事本文の出典に使わない。
- 未提供の著者と日付は JSON-LD に入れない。FAQPage と ItemList は作らない。
- 記事別CSSは作らず、共通 `blog.css` に `#C56C88` のテーマを追加する。
- `blog.css?v=` の更新は、本記事と正式テンプレートだけとする。既存記事は以前の `?v=` のままにする。既存テーマの規則は変更しておらず、新しい class を使うのは本記事だけであるため。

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
