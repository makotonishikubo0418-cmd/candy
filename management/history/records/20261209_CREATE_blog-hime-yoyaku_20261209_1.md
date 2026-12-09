# 姫予約ブログの作成と公開

- History: [`20261209_CREATE_blog-hime-yoyaku.md`](../20261209_CREATE_blog-hime-yoyaku.md)
- Record Date: 2026-12-09
- Sequence: 1
- Status: Completed

## 記録

### 確認済み事実

- 作業リポジトリは `C:\Codex\FSG\Candy`。作業前の `main` は `e80d2da75a69316fc3f630ca67dfe9f8693ef1fa` で、ライブ GitHub の `main` と一致した。ローカルブランチは `main` のみ。GitHub には `main` と同じ SHA のほか `feature/member-loyalty-mypage`（`eec1bd3046f614d90fff30f31ad5f96ecaae1c45`）がある。管理ブランチはローカルにも GitHub にも `NOT_PRESENT`。未コミットは `Text_hotel_data/画像データ/kagoshimadaiichihotelkamoike_2.jpg` のみだった。同期判定は、その未コミット変更があるためリポジトリ全体としては未同期。作業ブランチは `main`。
- 同一 slug、canonical、一覧、サイトマップの既存登録はなかった。ブログ一覧と TOP の事前整合は合格だった。
- 画像5点を `C:\Users\OfficeLS\Desktop\Candy\HP\imgHtml\new_202601\blog` から `C:\Codex\FSG\Candy` の同じ相対パスへコピーした。コピー前の宛先は存在せず、上書きはしていない。コピー元5点は残っている。いずれも JPEG、1000×750。SHA-256 は `_1` が `4771765b8f52f06b8d90b68bf4da25eb7f38315a13376d05e3c2a92238ba5ae6`（49,062 bytes）、`_2` が `25a023c6138eee223e0945b7a8820304ab0cfea4386f625388e5dcd37be3d120`（67,757 bytes）、`_3` が `feef9b3d2ff94fb037c0426c7f48c11755908757d83298f7cebb0b90032f7b2f`（95,758 bytes）、`_4` が `566171618ea7ba483a3355f241d160bf812afc92e936e6eafb31aef6fe0862a7`（71,865 bytes）、`_5` が `4ff153e6e382d198bfad445686062d1961d0098587e7a2ece4d285345fd0355e`（70,401 bytes）。
- 新規: `HP/kagoshima-deliveryhealth-blog-hime-yoyaku.php`、`HP/includefile/dataset_kagoshima-deliveryhealth-blog-hime-yoyaku.php`、`HP/source/kagoshima-deliveryhealth-blog-hime-yoyaku.html`、画像5点。
- 更新: `HP/css/blog.css`（`blog-theme-rose-pink-c77d9b` を追加。アクセント `#C77D9B`、強調色 `#AB6682`）、`HP/includefile/dataset_base.php`、`HP/source/blog.html`、`HP/source/index.html`（最新15件。最古の `highly-sensitive-women` を外し、本記事を末尾へ追加。先頭は `new-year-work`）、`HP/sitemap.xml`、新記事と正式テンプレートの `blog.css?v=4d40136d`、生成管理書。
- 公開された `blog.css` の Git blob と本番バイトは一致し、SHA-256 先頭8桁は `4d40136d`。作業ツリーは改行が CRLF のため別ハッシュだった。参照 `v` は公開バイトのハッシュへ合わせた。
- JSON-LD は Article と BreadcrumbList。著者と公開日は入れていない。FAQ と女の子紹介カードはない。
- CTA: 導入文「女の子一覧と本日の出勤情報も、こちらからご覧ください。」左「女の子一覧」`./girls_list.php`（`blog-cta-link is-primary`）、右「本日の出勤情報」`./schedule.php`（`blog-cta-link is-secondary`）。`.blog-cta` は1件。DOM順は左が先。
- 関連記事は決定的選出のブログ3件（`shiroutogirl`、`poccharigirl`、`petitegirl`）とエリア3件（`korimoto`、`yoshino`、`koraicho`）。
- 生成管理書の `check --target kagoshima-deliveryhealth-blog-hime-yoyaku` は `structure=COMPLETE`、`seo=OK`、`images=OK`、`list=1`、`sitemap=1`、`issues=NONE`、`CHECK=OK`。fingerprint は `sha256:039adf388a203e6b37f9bf94e385a54eec6b119bc54ba3d08eabf9c7885090bd`。サイトマップ `lastmod` の変更件数は 0。本記事の `lastmod` は `2026-12-09`。
- ローカル `127.0.0.1:8788`: 記事は PC（幅1280、clientWidth 1270）とスマートフォン（幅390）で横スクロールなし。アクセント `#C77D9B`。画像5点は読込完了で 1000×750。PC の CTA は横並び（各362×60）。スマートフォンの CTA は横並び（各147×56）。TOP画と本文画像のスマートフォン表示は 390×293。目次の先頭リンクは `#scene1` へ遷移した。TOPブログ欄は15件、先頭が `new-year-work`、末尾が本記事、横スクロールなし。PC の枠幅は1050、ボタンは250×58で枠外。スマートフォンの枠幅は390、最長リンク幅は369、ボタンは枠外。
- 本番記事 `https://www.55810.com/kagoshima-deliveryhealth-blog-hime-yoyaku.php`: HTTP 200。H1 は1件。テーマ、`blog.css?v=4d40136d`、一般CTAを含む。`robots` は index。FAQPage と author はない。画像5点は HTTP 200、`image/jpeg`、バイト数と SHA-256 がローカルと一致する。本番 `blog.css?v=4d40136d` は HTTP 200、`text/css` で `#C77D9B` と `blog-theme-rose-pink-c77d9b` を含み、Git blob とバイト一致する。`blog.php`、TOP、`sitemap.xml` に本記事URLが各1件ある。
- 本番ブラウザ: PC幅1280（clientWidth 1270）で横スクロールなし、`--blog-accent` は `#C77D9B`、強調は `rgb(171, 102, 130)`、画像5点は読込完了で 1000×750、CTA は横並び（各362×60）。スマートフォン幅390で横スクロールなし、TOP画と本文画像の表示は 390×293、CTA は横並び（各147×56）。
- 本番TOP: PC幅1280（clientWidth 1270）でブログリンク15件、枠幅1050、ボタン250×58、枠外、横スクロールなし。スマートフォン幅390で15件、枠幅390、最長リンク幅369、枠外、横スクロールなし。先頭は `new-year-work`、末尾は本記事。
- Git: `8a877b666befbe81e2e30970507904b8f963a98d` を `origin/main` へ push。ホテル画像は含めていない。ライブ `main` は同じ SHA。
- デプロイ: Actions run `48264384228`（head SHA `8a877b666befbe81e2e30970507904b8f963a98d`）は success。確認URLは `https://github.com/makotonishikubo0418-cmd/candy/actions/runs/48264384228`。
- `C:\Codex\Candy` には、この作業でファイルを作成・変更・削除していない。

### 決定

- 作業と push は `C:\Codex\FSG\Candy` の `main` で行う。remote は `https://github.com/makotonishikubo0418-cmd/candy.git`。
- 女の子紹介カードは原稿にないため、女の子情報管理の掲載仕様は記事本文の出典に使わない。
- 未提供の著者と日付は JSON-LD に入れない。FAQPage と ItemList は作らない。
- 記事別CSSは作らず、共通 `blog.css` に `#C77D9B` のテーマを追加する。
- `blog.css?v=` の更新は、本記事と正式テンプレートだけとする。既存記事は以前の `?v=` のままにする。既存テーマの規則は変更しておらず、新しい class を使うのは本記事だけであるため。
- 履歴ファイルだけの反映には `[skip ci]` を付け、この公開の再デプロイを起動しない。

### 対応

- 正式テンプレートに原稿、画像、一般カテゴリの固定CTA、関連記事、Article と BreadcrumbList を配置した。
- 共通登録、ブログ一覧末尾、TOP最新15件、サイトマップ、生成管理書を同じ変更単位で更新した。

### 結果

- ローカル検証、GitHub の `main` 反映、本番デプロイ、本番の記事とTOPブログ欄の確認が完了した。
- ローカルに PHP CLI がなく、ローカルの `php -l` は実行していない。本番デプロイ run は success で終了した。
- JavaScript コンソールのメッセージ一覧は別途保存していない。対象画像と `blog.css` の取得は HTTP 200 で、実DOMの自然寸法は 0 より大きい。

## 現在

- Remaining Work: None
- Next Action: None
