# 面接を受けたら必ず働かないといけない？ブログの作成と公開

- History: [`20261208_CREATE_blog-interview-no-obligation.md`](../20261208_CREATE_blog-interview-no-obligation.md)
- Record Date: 2026-12-08
- Sequence: 1
- Status: Completed

## 記録

### 確認済み事実

- 作業リポジトリは `C:\Codex\FSG\Candy`。作業前の `main` は `eb847ebdd6465a80c79dd6c6fc69a09301a6a18c` で、ライブ GitHub の `main` と一致した。ローカルブランチは `main` のみ。GitHub には `main` と同じ SHA のほか `feature/member-loyalty-mypage` がある。未コミットは `Text_hotel_data/画像データ/kagoshimadaiichihotelkamoike_2.jpg` のみだった。
- 同一 slug、canonical、一覧、サイトマップの既存登録はなかった。ブログ一覧 107 件と TOP 最新15件は作業前に一致していた。
- 画像6点を `C:\Users\OfficeLS\Desktop\Candy\HP\imgHtml\new_202601\blog` から `C:\Codex\FSG\Candy` の同じ相対パスへコピーした。コピー前の宛先は存在せず、上書きはしていない。コピー元6点は残っている。いずれも JPEG、1000×750。SHA-256 は `_1` が `8df8e6b28f98be1639bebe3f2c342d27953b105fd997b43a84525775aabf494b`、`_2` が `a2a949f2aa8a706e6fc7b1b95d05882edd7310c81b0702195923477b5f0168f2`、`_3` が `38a93b064c32ea96a79c5fcea7d7afbac6a2c642b9122aba4f42a8a598318211`、`_4` が `83396b8e65eb5743de41cf7c7af7d3fcb27d518288e1a90c7522a036d67e9721`、`_5` が `c23a5de65f7f4c7e0e99f1a8c16bda4a34b75dc842dd0dbe1cb74adb649eced2`、`_6` が `b11bf114d4ad6eb9b8d1a4b0e5495e5956f8a05a3b013983f10ec66de4dc34de`。
- 新規: `HP/kagoshima-deliveryhealth-blog-interview-no-obligation.php`、`HP/includefile/dataset_kagoshima-deliveryhealth-blog-interview-no-obligation.php`、`HP/source/kagoshima-deliveryhealth-blog-interview-no-obligation.html`、画像6点。
- 更新: `HP/css/blog.css`（`blog-theme-rose-pink-d98fa5` を追加。アクセント `#D98FA5`、強調色 `#BB758C`）、`HP/includefile/dataset_base.php`、`HP/source/blog.html`、`HP/source/index.html`（最新15件。最古の `romantic-girls` を外し、本記事を末尾へ追加。先頭は `staff-training`）、`HP/sitemap.xml`、新記事と正式テンプレートの `blog.css?v=599f89d2`、生成管理書。`blog.css?v=599f89d2` を参照する source HTML は本記事と正式テンプレートの2件だけ。
- 本文リンク3件は `class="fade"` を付けず、関連記事欄の6件だけ `fade`。JSON-LD は Article と BreadcrumbList。著者と公開日は入れていない。FAQ と女の子紹介カードはない。
- CTA: 導入文「女の子一覧と求人情報も、こちらからご覧ください。」左「女の子一覧」`./girls_list.php`（`blog-cta-link is-primary`）、右「求人情報はコチラ」`./kagoshima-deliveryhealth-blog-privacy-measures.php`（`blog-cta-link is-secondary`）。`.blog-cta` は1件。
- 2枚目画像の注意書き「※あくまでも想像上の人物です。」は画像コメントの次の別段落。文字色は `rgb(53, 21, 35)`、`font-weight` は 400。
- 関連記事は決定的選出のブログ3件（`glamourgirl`、`petitegirl`、`slendergirl`）とエリア3件（`kinseicho`、`jiyugaoka`、`jigenjicho`）。
- 生成管理書は `candy-site-state write` と `check --target kagoshima-deliveryhealth-blog-interview-no-obligation` が合格。サイトマップ `lastmod` の preview と sync は `changed=0`。SEO 台帳の本記事は OK。FAQPage と ItemList は出力していない。
- `CandyPHP\php.exe -d short_open_tag=1 -l` は公開PHP、dataset、`dataset_base.php` で構文エラーなし。
- ローカル `127.0.0.1:8766`: 記事は PC（幅1280、clientWidth 1270）とスマートフォン（幅390）で横スクロールなし。アクセント `#D98FA5`。画像6点は 1000×750。PC の CTA は横並び（各362×60）。スマートフォンの CTA は横並び（各147×56）。TOP画のスマートフォン表示は 390×293。TOPブログ欄は15件、先頭が `staff-training`、末尾が本記事、横スクロールなし。PC の枠幅は1050、ボタンは250×58。スマートフォンの枠幅は390、最長リンク幅は369。
- 本番記事 `https://www.55810.com/kagoshima-deliveryhealth-blog-interview-no-obligation.php`: HTTP 200。H1 は1件。テーマ、`blog.css?v=599f89d2`、求人CTA、本文リンク3件、注意書きを含む。FAQPage はない。画像6点は HTTP 200、`image/jpeg`、バイト数と SHA-256 がローカルと一致する。本番 `blog.css?v=599f89d2` は HTTP 200 で `#D98FA5` と `blog-theme-rose-pink-d98fa5` を含む。改行を除いた内容はローカルと一致する。生の SHA-256 は、ローカルが CRLF、本番応答が LF のため一致しない。
- 本番ブラウザ: PC幅1280（clientWidth 1270）で横スクロールなし、`--blog-accent` は `#D98FA5`、強調は `rgb(187, 117, 140)`、画像6点は読込完了で 1000×750、CTA は横並び（各362×60）。スマートフォン幅390で横スクロールなし、TOP画の表示は 390×293、CTA は横並び（各147×56）。
- 本番TOP: PC幅1280（clientWidth 1270）でブログリンク15件、枠幅1050、ボタン250×58、横スクロールなし。スマートフォン幅390で15件、枠幅390、最長リンク幅369、横スクロールなし。先頭は `staff-training`、末尾は本記事。`blog.php` と `sitemap.xml` と TOP に本記事URLが各1件ある。
- Git: `9e79f31428873c903d430f84738f66fd17a0a361` を `origin/main` へ push。ホテル画像は含めていない。push 後のライブ `main` はこの SHA と一致した。
- デプロイ: Actions run `48005338349`（head SHA `9e79f31428873c903d430f84738f66fd17a0a361`）は success。`https://github.com/makotonishikubo0418-cmd/candy/actions/runs/48005338349`
- `C:\Codex\Candy` には、この作業でファイルを作成・変更・削除していない。

### 決定

- 作業と push は `C:\Codex\FSG\Candy` の `main` で行う。remote は `https://github.com/makotonishikubo0418-cmd/candy.git`。
- 女の子紹介カードは原稿にないため、女の子情報管理の掲載仕様は記事本文の出典に使わない。
- 未提供の著者と日付は JSON-LD に入れない。FAQPage と ItemList は作らない。
- 記事別CSSは作らず、共通 `blog.css` に `#D98FA5` のテーマを追加する。
- `blog.css?v=` の更新は、本記事と正式テンプレートだけとする。既存記事は以前の `?v=` のままにする。既存テーマの規則は変更しておらず、新しい class を使うのは本記事だけであるため。

### 対応

- 原稿、画像6点、本文リンク3件、公開PHP、dataset、一覧、TOP最新15件、サイトマップ、共通テーマを作成し、ローカルと本番で表示を確認した。
- 公開コミットを `origin/main` へ push し、本番デプロイの完了を確認した。

### 未確認事項

- ブラウザコンソールのエラー一覧は個別には記録していない。ページと画像6点は HTTP 200 で、DOM 上の画像は読込完了。
- Search Console のインデックス登録は確認していない。
- デプロイログ内の操作件数は、ログに接続情報が出る可能性があるため取得していない。Actions の結論は success。
- サイト全体の入口リダイレクト契約は再実行していない。対象記事URL、`blog.php`、TOP、`sitemap.xml` の公開確認は完了している。

### 結果

- 指定範囲のローカル作成、検証、GitHub 反映、本番公開は完了した。本番記事と TOP ブログ欄の PC・スマートフォン表示を確認した。

## 現在

- Remaining Work: None
- Next Action: None
