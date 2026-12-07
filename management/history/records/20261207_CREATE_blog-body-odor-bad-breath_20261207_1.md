# 体臭・口臭ブログの作成と公開

- History: [`20261207_CREATE_blog-body-odor-bad-breath.md`](../20261207_CREATE_blog-body-odor-bad-breath.md)
- Record Date: 2026-12-07
- Sequence: 1
- Status: Completed

## 記録

### 確認済み事実

- 画像5点を `C:\Users\OfficeLS\Desktop\Candy\HP\imgHtml\new_202601\blog` から `C:\Codex\FSG\Candy` の同じ相対パスへコピーした。コピー前の宛先は存在せず、上書きはしていない。コピー元5点は残っている。いずれも JPEG、1000×750。SHA-256 は `_1` が `CC6E98BDBE09B9849F2090AF5BD0CE8E3E45C3755286C7BC55E28F104D87A891`、`_2` が `B0D2C4D45AABD67B7F9EA8DA4DD9D698C77C4DEF780360B474434E21ECA06959`、`_3` が `9191CF64BE72276FF7F5AA962829E5FD4A149D47B842653EA39FE87CD9BBC43A`、`_4` が `6E104736ECF0942CA0C2AD6176758F6F1A4C9F4DAA1032E23AC7812F1F26A27A`、`_5` が `AB849F28B2A0BDE85657B40D6C01331534B4E1EC68C5863AA8E7C78CE9C4504D`。
- 新規: `HP/kagoshima-deliveryhealth-blog-body-odor-bad-breath.php`、`HP/includefile/dataset_kagoshima-deliveryhealth-blog-body-odor-bad-breath.php`、`HP/source/kagoshima-deliveryhealth-blog-body-odor-bad-breath.html`、画像5点。
- 更新: `HP/css/blog.css`（`blog-theme-dusty-blue-5b9db5` を追加。アクセント `#5B9DB5`、強調色 `#3E7388`）、`HP/includefile/dataset_base.php`、`HP/source/blog.html`、`HP/source/index.html`（最新15件。最古の `work-clothes` を外し、本記事を末尾へ追加。先頭は `kiss`）、`HP/sitemap.xml`、新記事と正式テンプレートの `blog.css?v=236305c0`、生成管理書。`blog.css?v=236305c0` を参照する source HTML は本記事と正式テンプレートの2件だけ。
- 本文リンク2件は `class="fade"` を付けず、関連記事欄の6件だけ `fade`。JSON-LD は Article と BreadcrumbList。著者と公開日は入れていない。FAQ と女の子紹介カードはない。
- CTA: 導入文「女の子一覧と本日の出勤情報も、こちらからご覧ください。」左「女の子一覧」`./girls_list.php`（`blog-cta-link is-primary`）、右「本日の出勤情報」`./schedule.php`（`blog-cta-link is-secondary`）。
- ローカル `127.0.0.1:8765`: 記事は PC（幅1280、clientWidth 1270）とスマートフォン（幅390）で横スクロールなし。アクセント `#5B9DB5`。画像5点は 1000×750。PC の CTA は横並び（各362×60）。スマートフォンの CTA は横並び（各147×56）。TOPブログ欄は15件、先頭がキス、末尾が本記事、横スクロールなし。
- 本番記事 `https://www.55810.com/kagoshima-deliveryhealth-blog-body-odor-bad-breath.php`: HTTP 200。タイトル、テーマ、`blog.css?v=236305c0`、一般CTA、本文リンク2件を含む。H1 は1件。FAQPage はない。画像5点は HTTP 200 で、バイト数と SHA-256 がローカルと一致。
- 本番ブラウザ: PC幅1280（clientWidth 1270）で横スクロールなし、`--blog-accent` は `#5B9DB5`、強調は `rgb(62, 115, 136)`、画像5点は読込完了で 1000×750、CTA は横並び（各362×60、上端10966）。スマートフォン幅390で横スクロールなし、TOP画の表示は 390×293、CTA は横並び（各147×56、上端11362）。
- 本番TOP: PC幅1280（clientWidth 1270）とスマートフォン幅390でブログリンク15件、先頭がキス、末尾が本記事、横スクロールなし。PC の枠幅は1050、ボタンは250×58。スマートフォンの枠幅は390、最長リンク幅は369。`blog.php` と `sitemap.xml` と TOP に本記事URLが各1件ある。
- Git: `79e4a8de000d4c4ba8696c9a5295d5d233e45edb` を `origin/main` へ push。ホテル画像は含めていない。push 後の SHA-256 は `D15F826805DBAE77F19D5F3CE9BA2FE910F7A5826FC5EAC825B87D5D9B4C545A`。
- デプロイ: Actions run `47803260962`（head SHA `79e4a8de000d4c4ba8696c9a5295d5d233e45edb`）は success。`https://github.com/makotonishikubo0418-cmd/candy/actions/runs/47803260962`
- `C:\Codex\Candy` と `C:\Users\OfficeLS\Desktop\Candy` には、この作業でファイルを作成・変更・削除していない。

### 決定

- 作業と push は `C:\Codex\FSG\Candy` で行う。remote は `https://github.com/makotonishikubo0418-cmd/candy.git`。
- 女の子紹介カードは原稿にないため、女の子情報管理の掲載仕様は記事本文の出典に使わない。
- 未提供の著者と日付は JSON-LD に入れない。FAQPage と ItemList は作らない。
- 記事別CSSは作らず、共通 `blog.css` に `#5B9DB5` のテーマを追加する。
- `blog.css?v=` の更新は、本記事と正式テンプレートだけとする。既存記事は以前の `?v=` のままにする。既存テーマの規則は変更しておらず、新しい class を使うのは本記事だけであるため。

### 対応

- 原稿、画像5点、本文リンク2件、公開PHP、dataset、一覧、TOP最新15件、サイトマップ、共通テーマを作成し、ローカルと本番で表示を確認した。
- 公開コミットを `origin/main` へ push し、本番デプロイの完了を確認した。

### 未確認事項

- PHP が PATH にないため、`php -l` は未実施。本番記事は HTTP 200 で、原稿の見出しと本文を表示している。
- ブラウザコンソールのエラー一覧は個別には記録していない。ページと画像5点は HTTP 200 で、DOM 上の画像は読込完了。
- Search Console のインデックス登録は確認していない。
- デプロイログ内の操作件数は、ログに接続情報が出る可能性があるため取得していない。Actions の結論は success。
- サイト全体の入口リダイレクト契約は、この記録の時点では再実行していない。対象記事URLの公開確認は完了している。

### 結果

- 指定範囲のローカル作成、検証、GitHub 反映、本番公開は完了した。本番記事と TOP ブログ欄の PC・スマートフォン表示を確認した。

## 現在

- Remaining Work: None
- Next Action: None
