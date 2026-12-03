# ローカル作成・検証完了、指示済みの Git 反映・本番公開へ進行

- History: [`20261203_CREATE_blog-mens-hands.md`](../20261203_CREATE_blog-mens-hands.md)
- Record Date: 2026-12-03
- Sequence: 1
- Status: In Progress

## 記録

### 確認済み事実

- Git 事前確認: ブランチ `main`、HEAD と GitHub `main` は同一 SHA `3dc0ead9d51f5e5c2b1e6b1978402053a333a81e`。GitHub には他に `feature/member-loyalty-mypage`（`4f790a89fa867d6bad0ab1883c31d2c18ab723fe`）が存在する。
- slug `mens-hands` の既存ファイル・登録の衝突はなく、画像3点はいずれも 1000×750 でローカルに存在した。
- `candy-blog-template.cmd create`（事前 dry-run 成功後）で公開PHP・dataset・`dataset_base.php`・`blog.html`・`index.html`・`sitemap.xml` を登録し、source HTML を正式テンプレートのスタッフブログ構成へ差し替えた。H2 は5件（scene1〜scene5）、H3 は4件（ゴツゴツした男らしい手♡・スラッとしたきれいな指♡・自分よりも大きな手♡・血管が浮き出た手♡）。画像は TOP画を `blog-hero`、2枚目を「好きッ💗ってなるんですよね！」直下、3枚目を「もちろん、これも好みのひとつです♡」直下に、画像コメント付き `figure` で配置した。
- ブログカテゴリ「一般」に従い、固定CTAは「女の子一覧」「本日の出勤情報」（`./girls_list.php`、`./schedule.php`）。誘導文は共通テンプレートの「女の子のプロフィールと本日の出勤情報をご確認ください。」で、選択した2つのリンク先と一致する。
- `blog.css` の既存テーマ `blog-theme-smoky-blue` は基準色 `#547FA1` で、指定色 `#607D9B` と異なる（既存記事6件が使用）ため、新規テーマ `blog-theme-muted-smoky-blue`（基準 `#607D9B`）を追加した。本文リンク（`.blog-section p a`）が通常文字と区別できなかったため、同テーマ内だけでリンク色と下線を指定した。参照 `v=60492b84`（作業コピーの SHA-256 先頭8桁、既存運用と同じ算出）へ `HP/source` の参照HTML84件（テンプレート・本件含む）を同期した。記事別CSSは作成していない。
- meta description・og:description・JSON-LD description は原稿に存在しないため、原稿に書かれた内容のみで作成した。FAQ・人物ItemList・著者・日付は原稿にないため JSON-LD に追加せず、Article と BreadcrumbList のみとした。
- 原稿の「Rちゃん」のみ太字だった発言者名は、4件とも同じ強調表示に統一した（内容は変更なし）。原稿の「---」区切り、「画像設置」「リンク設置」指示ブロックは設置後に削除した。
- 外部リンク1件（CanCam）は原稿指定のURLを `target="_blank" rel="noopener noreferrer"` で設置した。URL中の `utm_source=chatgpt.com` は原稿指定のとおり保持している。
- 関連記事は共通ヘルパーの決定的選定結果（blog 3件 + area 3件）を使用し、既存記事と同じ `blog-related` 形式で設置した。
- 機械検証: JSON-LD 構文（Article・BreadcrumbList の2件）、ID重複なし、目次とH2の一致（5件）、内部リンク先・画像の実在、H1 1件、プレースホルダー0件、固定CTAの件数・文言・href・class・順序、PHP構文（公開PHP・dataset・`dataset_base.php`）、ブログ一覧に本件1件（末尾）、TOP が一覧末尾15件と一致、TOP枠構造エラー0件と同期再実行で変化なし、サイトマップ登録1件、`candy-blog-template check`（CHECK_OK）、`candy-site-state.cmd write` / `check`（OK）が合格。サイトマップ lastmod は preview・sync とも changed=0。
- ローカル実表示確認（HP をリポジトリ外のローカルHTTPで配信、Edge headless、PC 1280px幅 / SP 390px幅（390px幅 iframe））: 記事画像3点の表示、横スクロールなし、スモーキーブルーの配色、リンクの視認、CTA順（女の子一覧→本日の出勤情報）、SPで CTA 2ボタンが幅内に並ぶこと、TOP の BLOG INFO 枠が15件で末尾が本件・一覧ボタンが枠外であること（PC・SP）を確認した。

### 決定

- ユーザーの実施範囲指示（git add・commit・push、本番公開）に従い、対象ファイルのみをステージして反映する。本件に無関係な未追跡ファイル（`Text_blog_data/cosplay.txt`、他案件の進捗記録2件）は含めない。

### 結果

- ローカル作成・機械検証・PC/SP実表示確認まで完了。

## 現在

- Remaining Work: git add・commit・push、Actionsによる本番公開確認、公開後の本番URL確認、完了履歴の追記
- Next Action: 対象ファイルのみをステージ・コミット・プッシュし、本番公開を確認する
