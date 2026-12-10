# お買い物プレゼンブログの作成と公開

- History: [`20261210_CREATE_blog-shopping-presentation.md`](../20261210_CREATE_blog-shopping-presentation.md)
- Record Date: 2026-12-10
- Sequence: 1
- Status: Completed

## 記録

### 確認済み事実

- 作業リポジトリは `C:\Codex\FSG\Candy`。作業前の `main` は `2a539f9c33dba531b395795364f3bd3becc71e67` で、ライブ GitHub の `main` と一致した。ローカルブランチは `main` のみ。GitHub には `main` と同じ SHA のほか `feature/member-loyalty-mypage`（`eec1bd3046f614d90fff30f31ad5f96ecaae1c45`）がある。管理ブランチはローカルにも GitHub にも `NOT_PRESENT`。未コミットは `Text_hotel_data/画像データ/kagoshimadaiichihotelkamoike_2.jpg` のみだった。同期判定は、その未コミット変更があるためリポジトリ全体としては未同期。作業ブランチは `main`。
- 同一 slug、canonical、一覧、サイトマップの既存登録はなかった。ブログ一覧と TOP の事前整合は合格だった。
- 画像6点を `C:\Users\OfficeLS\Desktop\Candy\HP\imgHtml\new_202601\blog` から `C:\Codex\FSG\Candy` の同じ相対パスへコピーした。コピー前の宛先は存在せず、上書きはしていない。コピー元6点は残っている。いずれも JPEG、1000×750。SHA-256 は `_1` が `d4a795c2c42c87299a91de846e11eb8cbdf892d5bc5589449cb7d25690c35c33`（78,155 bytes）、`_2` が `b4944ddf17b38f5a729356c5d556bac7d557b4605926b2f0d4f3f243ed659fbd`（52,347 bytes）、`_3` が `d5e791459f20649174db88b4ddc684f34442dec98924c89681f8c3a297c4cdc5`（86,787 bytes）、`_4` が `5b257726759359fd7f414f7d04efacc3e106062d5644f749eaa2ecc42b250d78`（95,400 bytes）、`_5` が `d6fb8010e6dd773d04db35620a9e9a89db80afb7a379f70c159bfabc4e05954a`（95,985 bytes）、`_6` が `19151c7c52fbc7c256ff70ff1b19ae1b2220932dd15120f14a595d766f4e3ada`（74,672 bytes）。
- 新規: `HP/kagoshima-deliveryhealth-blog-shopping-presentation.php`、`HP/includefile/dataset_kagoshima-deliveryhealth-blog-shopping-presentation.php`、`HP/source/kagoshima-deliveryhealth-blog-shopping-presentation.html`、画像6点。
- 更新: `HP/css/blog.css`（`blog-theme-warm-orange` を追加。アクセント `#E58A45`、強調色 `#B87745`）、`HP/includefile/dataset_base.php`、`HP/source/blog.html`、`HP/source/index.html`（最新15件。最古の `new-year-work` を外し、本記事を末尾へ追加。先頭は `fluffy-bust`）、`HP/sitemap.xml`、新記事と正式テンプレートの `blog.css?v=b4b3b9df`、生成管理書。
- 公開された `blog.css` の本番バイトと Git blob の SHA-256 先頭8桁は `b4b3b9df`。参照 `v` はその値。
- JSON-LD は Article と BreadcrumbList。著者と公開日は入れていない。FAQ と女の子紹介カードはない。
- CTA: 導入文「女の子一覧と本日の出勤情報も、こちらからご覧ください。」左「女の子一覧」`./girls_list.php`（`blog-cta-link is-primary`）、右「本日の出勤情報」`./schedule.php`（`blog-cta-link is-secondary`）。`.blog-cta` は1件。DOM順は左が先。
- 関連記事は決定的選出のブログ3件（`petitegirl`、`shiroutogirl`、`glamourgirl`）とエリア3件（`jiyugaoka`、`jigenjicho`、`arata`）。本文内リンクは指定の `sudden-ideas`。
- 生成管理書の `check --target kagoshima-deliveryhealth-blog-shopping-presentation` は `structure=COMPLETE`、`seo=OK`、`images=OK`、`list=1`、`sitemap=1`、`issues=NONE`、`CHECK=OK`。fingerprint は `sha256:9bce1807cffb5b5442419f8a4c8123dfd8ec1a37b58f7a20b4473531cdbae14a`。サイトマップ `lastmod` の変更はトップと `blog.php` の2件で、いずれも `2026-12-10`。本記事の `lastmod` は `2026-12-10`。
- ローカル `127.0.0.1:8788`: 記事は PC（幅1280、clientWidth 1270）とスマートフォン（幅390）で横スクロールなし。アクセント `#E58A45`。強調は `rgb(184, 119, 69)`。画像6点は読込完了で自然寸法 1000×750。PC の CTA は横並び（各362×60）。スマートフォンの CTA は横並び（各147×56）。TOP画のスマートフォン表示は 390×293。目次の先頭リンクは `#scene1` へ遷移した。TOPブログ欄は15件、先頭が `fluffy-bust`、末尾が本記事、横スクロールなし。PC の枠幅は1050、ボタンは250×58で枠外。スマートフォンの枠幅は390、最長リンク幅は369、ボタンは枠外。
- 本番記事 `https://www.55810.com/kagoshima-deliveryhealth-blog-shopping-presentation.php`: HTTP 200。H1 は1件。テーマ、`blog.css?v=b4b3b9df`、一般CTAを含む。`robots` は index。FAQPage と author と datePublished はない。画像6点は HTTP 200、`image/jpeg`、バイト数と SHA-256 がローカルと一致する。本番 `blog.css?v=b4b3b9df` は HTTP 200、`text/css` で `#E58A45` と `blog-theme-warm-orange` を含み、SHA-256 先頭8桁は `b4b3b9df`。`blog.php`、TOP、`sitemap.xml` に本記事URLが各1件ある。
- 本番ブラウザ: PC幅1280（clientWidth 1270）で横スクロールなし、`--blog-accent` は `#E58A45`、強調は `rgb(184, 119, 69)`、画像6点は読込完了で自然寸法 1000×750、CTA は横並び（各362×60）。目次の先頭は `#scene1` へ遷移した。スマートフォン幅390で横スクロールなし、TOP画は 390×293、導入画像は 346×260、CTA は横並び（各147×56）。
- 本番TOP: PC幅1280（clientWidth 1270）でブログリンク15件、枠幅1050、ボタン250×58、枠外、横スクロールなし。スマートフォン幅390で15件、枠幅390、最長リンク幅369、ボタン250×58で枠外、横スクロールなし。先頭は `fluffy-bust`、末尾は本記事。
- Git: `f6a878c9412890d93168f8550ba01aa2feccfe85` を `origin/main` へ push。ホテル画像は含めていない。ライブ `main` は同じ SHA。
- デプロイ: Actions run `48481161322`（head SHA `f6a878c9412890d93168f8550ba01aa2feccfe85`）は success。確認URLは `https://github.com/makotonishikubo0418-cmd/candy/actions/runs/48481161322`。PHP lint、FTP 適用、本番入口契約の確認はいずれも success。
- `C:\Codex\Candy` には、この作業でファイルを作成・変更・削除していない。

### 決定

- 作業と push は `C:\Codex\FSG\Candy` の `main` で行う。remote は `https://github.com/makotonishikubo0418-cmd/candy.git`。
- 女の子紹介カードは原稿にないため、女の子情報管理の掲載仕様は記事本文の出典に使わない。
- 未提供の著者と日付は JSON-LD に入れない。FAQPage と ItemList は作らない。
- 記事別CSSは作らず、共通 `blog.css` に `#E58A45` のテーマを追加する。
- `blog.css?v=` の更新は、本記事と正式テンプレートだけとする。既存記事は以前の `?v=` のままにする。既存テーマの規則は変更しておらず、新しい class を使うのは本記事だけであるため。
- 履歴ファイルだけの反映には `[skip ci]` を付け、この公開の再デプロイを起動しない。

### 対応

- 正式テンプレートに原稿、画像、一般カテゴリの固定CTA、関連記事、Article と BreadcrumbList を配置した。
- 共通登録、ブログ一覧末尾、TOP最新15件、サイトマップ、生成管理書を同じ変更単位で更新した。

### 結果

- ローカル検証、GitHub の `main` 反映、本番デプロイ、本番の記事とTOPブログ欄の確認が完了した。
- ローカルに PHP CLI がなく、ローカルの `php -l` は実行していない。本番デプロイ run の PHP lint は success。
- JavaScript コンソールのメッセージ一覧は別途保存していない。対象画像と `blog.css` の取得は HTTP 200 で、実DOMの自然寸法は 0 より大きい。

## 現在

- Remaining Work: None
- Next Action: None
