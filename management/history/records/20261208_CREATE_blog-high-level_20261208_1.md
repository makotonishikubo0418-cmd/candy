# ハイレベル女子3人ブログの作成と公開

- History: [`20261208_CREATE_blog-high-level.md`](../20261208_CREATE_blog-high-level.md)
- Record Date: 2026-12-08
- Sequence: 1
- Status: Completed

## 記録

### 確認済み事実

- 作業リポジトリは `C:\Codex\FSG\Candy`。作業前の `main` は `47b01cd411497f34ecca58bfc8f8bf2fd084408d` で、ライブ GitHub の `main` と一致した。ローカルブランチは `main` のみ。GitHub には `main` と同じ SHA のほか `feature/member-loyalty-mypage` がある。未コミットは `Text_hotel_data/画像データ/kagoshimadaiichihotelkamoike_2.jpg` のみだった。同期判定は、その未コミット1件があるため未同期。ahead / behind は `0 / 0`。
- 同一 slug、canonical、一覧、サイトマップの既存登録はなかった。ブログ一覧と TOP 最新15件は作業前に一致していた。
- 画像4点を `C:\Users\OfficeLS\Desktop\Candy\HP\imgHtml\new_202601\blog` から `C:\Codex\FSG\Candy` の同じ相対パスへコピーした。コピー前の宛先は存在せず、上書きはしていない。コピー元4点は残っている。いずれも JPEG、1000×750。SHA-256 は `_1` が `4e8692ab3a356f008aae16d3edc5027b8e1fd7119de5baaab8efa3038b1fdd69`、`_2` が `41c17a7cf0955a2dd85b5b6669b14d609f6795c8aaf0d4ca39ca535a15887f13`、`_3` が `966f0ab3d6d3d659e53014276188fd367a6395b9cf9f24ca653ed9bb6ccf6d8d`、`_4` が `0880b395ea54679a3facccc306a1fa5463667f8885d4a7e4ca22f9c4dc74be3f`。
- 新規: `HP/kagoshima-deliveryhealth-blog-high-level.php`、`HP/includefile/dataset_kagoshima-deliveryhealth-blog-high-level.php`、`HP/source/kagoshima-deliveryhealth-blog-high-level.html`、画像4点。
- 更新: `HP/css/blog.css`（`blog-theme-rose-pink-c05c80` を追加。アクセント `#C05C80`、強調色 `#A54B6C`）、`HP/includefile/dataset_base.php`、`HP/source/blog.html`、`HP/source/index.html`（最新15件。最古の `staff-training` を外し、本記事を末尾へ追加。先頭は `seiso-personality`）、`HP/sitemap.xml`、新記事と正式テンプレートの `blog.css?v=b66ce9c1`、生成管理書。
- 本文リンク3件は `class="fade"` を付けず、関連記事欄の6件だけ `fade`。JSON-LD は Article と BreadcrumbList。著者と公開日は入れていない。FAQ と女の子紹介カードはない。
- CTA: 導入文「女の子一覧と本日の出勤情報も、こちらからご覧ください。」左「女の子一覧」`./girls_list.php`（`blog-cta-link is-primary`）、右「本日の出勤情報」`./schedule.php`（`blog-cta-link is-secondary`）。`.blog-cta` は1件。
- 関連記事は決定的選出のブログ3件（`petitegirl`、`tallbeautygirl`、`shiroutogirl`）とエリア3件（`korimoto`、`arata`、`yoshino`）。
- 生成管理書は `candy-site-state write` と `check` が合格。サイトマップ `lastmod` の preview と sync は `changed=0`。
- ローカル `127.0.0.1:8765`: 記事は PC（幅1920）とスマートフォン（幅390）で横スクロールなし。アクセント `#C05C80`。画像4点は 1000×750。PC の CTA は横並び。スマートフォンの CTA は横並び（各147×56）。TOP画のスマートフォン表示幅は 390。TOPブログ欄は15件、先頭が `seiso-personality`、末尾が本記事、横スクロールなし。PC の枠幅は1050。スマートフォンの枠幅は390、本記事リンク幅は364。
- 本番記事 `https://www.55810.com/kagoshima-deliveryhealth-blog-high-level.php`: HTTP 200。H1 は1件。テーマ、`blog.css?v=b66ce9c1`、一般CTA、本文リンク3件を含む。FAQPage と author はない。画像4点は HTTP 200、`image/jpeg`、バイト数と SHA-256 がローカルと一致する。本番 `blog.css?v=b66ce9c1` は HTTP 200 で `#C05C80` と `blog-theme-rose-pink-c05c80` を含む。
- 本番ブラウザ: PC幅1920で横スクロールなし、`--blog-accent` は `#C05C80`、画像4点は読込完了で 1000×750、CTA は横並び（各362×60）。スマートフォン幅390で横スクロールなし、TOP画の表示幅は 390、CTA は横並び（各147×56）。
- 本番TOP: PC幅1920でブログリンク15件、枠幅1050、一覧ボタンは枠の外、横スクロールなし。スマートフォン幅390で15件、枠幅390、本記事リンク幅364、横スクロールなし。先頭は `seiso-personality`、末尾は本記事。`blog.php` と `sitemap.xml` と TOP に本記事URLが各1件ある。
- Git: `3d4effc4fc461c767dfe046a1eb7ff75426f4688` を `origin/main` へ push。ホテル画像は含めていない。push 後のライブ `main` はこの SHA と一致した。
- デプロイ: Actions run `48022076893`（head SHA `3d4effc4fc461c767dfe046a1eb7ff75426f4688`）は success。`https://github.com/makotonishikubo0418-cmd/candy/actions/runs/48022076893`
- `C:\Codex\Candy` には、この作業でファイルを作成・変更・削除していない。

### 決定

- 作業と push は `C:\Codex\FSG\Candy` の `main` で行う。remote は `https://github.com/makotonishikubo0418-cmd/candy.git`。
- 女の子紹介カードは原稿にないため、女の子情報台帳から本文や ItemList を追加しない。プロフィールリンクは原稿指定の3件だけを使う。
- 未提供の著者と日付は JSON-LD に入れない。FAQPage と ItemList は作らない。
- 記事別CSSは作らず、共通 `blog.css` に `#C05C80` のテーマを追加する。
- `blog.css?v=` の更新は、本記事と正式テンプレートだけとする。既存記事は以前の `?v=` のままにする。既存テーマの規則は変更しておらず、新しい class を使うのは本記事だけであるため。

### 対応

- 原稿、画像4点、本文リンク3件、公開PHP、dataset、一覧、TOP最新15件、サイトマップ、共通テーマを作成し、ローカルと本番で表示を確認した。
- 公開コミットを `origin/main` へ push し、本番デプロイの完了を確認した。

### 未確認事項

- ローカルの `php.exe` は見つからず、公開PHPと dataset の `php -l` は未実施。本番デプロイは success。
- ブラウザコンソールのエラー一覧は個別には記録していない。ページと画像4点は HTTP 200 で、DOM 上の画像は読込完了。
- Search Console のインデックス登録は確認していない。
- デプロイログ内の操作件数は取得していない。Actions の結論は success。
- サイト全体の入口リダイレクト契約は再実行していない。対象記事URL、`blog.php`、TOP、`sitemap.xml` の公開確認は完了している。

### 結果

- 指定範囲のローカル作成、検証、GitHub 反映、本番公開は完了した。本番記事と TOP ブログ欄の PC・スマートフォン表示を確認した。

## 現在

- Remaining Work: None
- Next Action: None
