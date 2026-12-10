# 女性スタッフ相談ブログの作成と公開

- History: [`20261210_CREATE_blog-female-staff.md`](../20261210_CREATE_blog-female-staff.md)
- Record Date: 2026-12-10
- Sequence: 1
- Status: Completed

## 記録

### 確認済み事実

- 作業リポジトリは `C:\Codex\FSG\Candy`。作業前の `main` は `986b582545c8eee7170fa78afeeb14c5367c1f87` で、ライブ GitHub の `main` と一致した。ローカルブランチは `main` のみ。GitHub には `main` と同じ SHA のほか `feature/member-loyalty-mypage`（`eec1bd3046f614d90fff30f31ad5f96ecaae1c45`）がある。管理ブランチはローカルにも GitHub にも `NOT_PRESENT`。未コミットは `Text_hotel_data/画像データ/kagoshimadaiichihotelkamoike_2.jpg` のみだった。同期判定は、その未コミット変更があるためリポジトリ全体としては未同期。作業ブランチは `main`。
- 同一 slug、canonical、一覧、サイトマップの既存登録はなかった。ブログ一覧と TOP の事前整合は、作成ツールの dry-run が `DRY_RUN_OK` だった。
- 画像5点を `C:\Users\OfficeLS\Desktop\Candy\HP\imgHtml\new_202601\blog` から `C:\Codex\FSG\Candy` の同じ相対パスへコピーした。コピー前の宛先は存在せず、上書きはしていない。コピー元5点は残している。いずれも JPEG、1000×750。SHA-256 は `_1` が `6ee6099a7c81032266e4b71bab9b5c0018b1af1a5934d5306cdeb5a28b33b535`（86,912 bytes）、`_2` が `2692ed8195401f85846bdf2ea0aba12284dc62c5b40a722b0d5f284fb5cd2bcd`（81,175 bytes）、`_3` が `7ffb2daefb169defec20a11b38f3b785e237c4276f459075e324798a3ca7a2d5`（101,354 bytes）、`_4` が `69500f53bf6f1f09fb91890d541a03a3da5e8aad77f89756bd1c8c83b40172c7`（94,602 bytes）、`_5` が `59c9bc1f76e21587c0061ea5bb1e8c9fd9e9120d373789ca94790e95ca480d8c`（105,263 bytes）。
- 新規: `HP/kagoshima-deliveryhealth-blog-female-staff.php`、`HP/includefile/dataset_kagoshima-deliveryhealth-blog-female-staff.php`、`HP/source/kagoshima-deliveryhealth-blog-female-staff.html`、画像5点。
- 更新: `HP/css/blog.css`（`blog-theme-rose-pink-d88e9f` を追加。アクセント `#D88E9F`、強調色 `#BA7486`）、`HP/includefile/dataset_base.php`、`HP/source/blog.html`、`HP/source/index.html`（最新15件。最古の `fluffy-bust` を外し、本記事を末尾へ追加。先頭は `bedtime-habit`）、`HP/sitemap.xml`、新記事と正式テンプレートの `blog.css?v=7efd61f2`、生成管理書。
- Git 上の `blog.css` と本番バイトは一致し、SHA-256 先頭8桁は `7efd61f2`。Windows 作業コピーは CRLF で先頭8桁が `fa2b45ef` だったため、公開後に参照 `v` を公開バイトの `7efd61f2` へ合わせた。
- JSON-LD は Article と BreadcrumbList。著者と公開日は入れていない。FAQ と女の子紹介カードはない。
- CTA: 導入文「女の子一覧と求人情報も、こちらからご覧ください。」左「女の子一覧」`./girls_list.php`（`blog-cta-link is-primary`）、右「求人情報はコチラ」`./kagoshima-deliveryhealth-blog-privacy-measures.php`（`blog-cta-link is-secondary`）。`.blog-cta` は1件。DOM順は左が先。ヘッダーとフッターの「出勤情報」は共通ナビであり、記事CTAではない。
- 関連記事は決定的選出のブログ3件（`poccharigirl`、`petitegirl`、`slendergirl`）とエリア3件（`jiyugaoka`、`jigenjicho`、`kinseicho`）。本文内リンクは指定の `persistent-customer`。
- 生成管理書の `check --target kagoshima-deliveryhealth-blog-female-staff` は最終的に `structure=COMPLETE`、`seo=OK`、`images=OK`、`list=1`、`sitemap=1`、`issues=NONE`、`CHECK=OK`。fingerprint は `sha256:f06b953088d8cec3199a517c98ad027842717d9f60001631ece6f4d24f0e6003`。サイトマップ `lastmod` の追加更新は 0 件。本記事の `lastmod` は `2026-12-10`。
- ローカル `127.0.0.1:8789`: 記事は PC（幅1280、clientWidth 1270）とスマートフォン（幅390）で横スクロールなし。アクセント `#D88E9F`。強調は `rgb(186, 116, 134)`。画像5点は読込完了で自然寸法 1000×750。PC の CTA は横並び（各362×60）。スマートフォンの CTA は横並び（各147×56）。TOP画のスマートフォン表示は 390×293。目次の先頭リンクは `#scene1` へ遷移した。TOPブログ欄は15件、先頭が `bedtime-habit`、末尾が本記事、横スクロールなし。PC の枠幅は1050、ボタンは250×58で枠外。スマートフォンの枠幅は390、最長リンク幅は369、ボタンは枠外。
- ローカル PHP lint は `php -d short_open_tag=1 -l` で公開PHPと dataset PHP が `No syntax errors detected`。
- 本番記事は HTTP 200。H1 は1件。テーマ、`blog.css?v=7efd61f2`、求人CTAを含む。`robots` は index。FAQPage と author と datePublished はない。画像5点は HTTP 200、`image/jpeg`、バイト数と SHA-256 がローカルと一致する。本番 `blog.css` は HTTP 200、`text/css` で `#D88E9F` と `blog-theme-rose-pink-d88e9f` を含み、Git blob とバイト一致、SHA-256 先頭8桁は `7efd61f2`。`blog.php`、TOP、`sitemap.xml` に本記事URLが各1件ある。
- 本番ブラウザ（キャッシュキー修正前、CSSバイトは最終公開物と同一）: PC幅1280（clientWidth 1270）で横スクロールなし、`--blog-accent` は `#D88E9F`、強調は `rgb(186, 116, 134)`、画像5点は読込完了で自然寸法 1000×750、CTA は横並び（各362×60）。目次の先頭は `#scene1` へ遷移した。スマートフォン幅390で横スクロールなし、TOP画は 390×293、本文画像は 390×293、CTA は横並び（各147×56）。
- 本番TOP: PC幅1280（clientWidth 1270）でブログリンク15件、枠幅1050、ボタン250×58、枠外、横スクロールなし。スマートフォン幅390で15件、枠幅390、最長リンク幅369、ボタン250×58で枠外、横スクロールなし。先頭は `bedtime-habit`、末尾は本記事。
- Git: `839fef4c68879acddeeba8a0497b06446e0154fe` と、キャッシュキー修正の `c566106308648bc6f4d2efe2264ea541834a2d93` を `origin/main` へ push。ホテル画像は含めていない。ライブ `main` は後者の SHA。
- デプロイ: Actions run `48484366466`（head SHA `839fef4c68879acddeeba8a0497b06446e0154fe`）と `48485826792`（head SHA `c566106308648bc6f4d2efe2264ea541834a2d93`）はいずれも success。確認URLは `https://github.com/makotonishikubo0418-cmd/candy/actions/runs/48484366466` と `https://github.com/makotonishikubo0418-cmd/candy/actions/runs/48485826792`。両 run の PHP lint、FTP 適用、本番入口契約の確認は success。
- `C:\Codex\Candy` には、この作業でファイルを作成・変更・削除していない。

### 決定

- 作業と push は `C:\Codex\FSG\Candy` の `main` で行う。remote は `https://github.com/makotonishikubo0418-cmd/candy.git`。
- 女の子紹介カードは原稿にないため、女の子情報管理の掲載仕様は記事本文の出典に使わない。
- 未提供の著者と日付は JSON-LD に入れない。FAQPage と ItemList は作らない。
- 記事別CSSは作らず、共通 `blog.css` に `#D88E9F` のテーマを追加する。
- `blog.css?v=` の更新は、本記事と正式テンプレートだけとする。既存記事は以前の `?v=` のままにする。既存テーマの規則は変更しておらず、新しい class を使うのは本記事だけであるため。公開バイトの SHA-256 先頭8桁 `7efd61f2` を参照値にする。
- 履歴ファイルだけの反映には `[skip ci]` を付け、この公開の再デプロイを起動しない。

### 対応

- 正式テンプレートに原稿、画像、求人カテゴリの固定CTA、関連記事、Article と BreadcrumbList を配置した。
- 共通登録、ブログ一覧末尾、TOP最新15件、サイトマップ、生成管理書を同じ変更単位で更新した。
- 公開後、参照 `v` を Git と本番の `blog.css` バイトに合わせた。

### 結果

- ローカル検証、GitHub の `main` 反映、本番デプロイ、本番の記事とTOPブログ欄の確認が完了した。
- JavaScript コンソールのメッセージ一覧は別途保存していない。対象画像と `blog.css` の取得は HTTP 200 で、実DOMの自然寸法は 0 より大きい。

## 現在

- Remaining Work: None
- Next Action: None
