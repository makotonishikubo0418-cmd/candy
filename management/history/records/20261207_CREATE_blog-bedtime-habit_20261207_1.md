# ローカル作成から本番公開までの完了

- History: [`20261207_CREATE_blog-bedtime-habit.md`](../20261207_CREATE_blog-bedtime-habit.md)
- Record Date: 2026-12-07
- Sequence: 1
- Status: Completed

## 記録

### 確認済み事実

- 作業リポジトリは `C:\Codex\Candy`、ブランチ `main`。公開前の HEAD と GitHub `main` は `be4ce6df49a75526db90d5a29382873a53b58593`。公開一式を commit `1195d67a5e4f19a0c50b97517b83305cbb885815`（115ファイル、+987/−578）として `main` へ push した。`git ls-remote` で GitHub `main` が同 SHA であることを確認した。作業開始前からある無関係な削除と未追跡ファイルは含めていない。
- 既存の `blog-theme-dusty-purple` は accent `#754B91` であり、指定色 `#8070A3` とは別である。この既存テーマは変更していない。共通 CSS に `blog-theme-dusty-purple-8070a3` を追加した（accent `#8070A3`、accent-dark `#6C5A7A`、accent-deep `#483B52`）。記事の class は `blog-theme-deep-pink blog-theme-dusty-purple-8070a3`。記事別 CSS は作成していない。`blog.css` の参照 `v` は配信バイトの SHA-256 先頭8桁 `cf0f9f4c`。既存 HTML の更新はこの `v` の1行のみ。
- ブログカテゴリ「一般」に従い、固定CTAは「女の子一覧」「本日の出勤情報」。女の子紹介の指定がないため女の子カードは置いていない。著者と日付は未提供のため JSON-LD に追加していない。JSON-LD は Article と BreadcrumbList。FAQ と ItemList はない。
- 画像5点は原稿指定位置。画像コメント4点は `figcaption`。TOP画に `figcaption` はない。設置指示コメントと仕切り線は記事に含めていない。本文リンクは sudden-ideas。関連記事は決定的選定の blog 3件（tallbeautygirl、poccharigirl、slendergirl）と area 3件（kasugacho、arata、koraicho）。
- `candy-site-state` の write は `WRITE=OK changed=7 unchanged=3`。full check は `CHECK=OK documents=10 mode=content`、`state_fingerprint=sha256:fc10416914de3535453c3266f015375cd0cef29a987b96e86eee56ce15a15657`。サイトマップ同期は `SITEMAP_LASTMOD=SYNC_OK urls=346 changed=96 unchanged=250`。新規URLの lastmod は 2026-12-07。
- ローカル表示（一時対応サーバー、Cursor ブラウザ）: PC 1280px 相当・スマートフォン 390px とも横スクロールなし。画像5点は `complete`、natural 1000×750。accent は `#8070A3`。CTA 2ボタンは両幅で1行。TOPブログ欄は15件で末尾が本記事、一覧ボタンは白枠の外。
- GitHub Actions「CANDY Production Deploy」run `47761211622`（https://github.com/makotonishikubo0418-cmd/candy/actions/runs/47761211622）は `completed:success`。対象 SHA は `1195d67a5e4f19a0c50b97517b83305cbb885815`。FTP前検査、PHP構文検査、承認済み操作の適用、本番入口契約の検証を含む全ステップが success。preview ジョブは skipped。
- 本番確認: 公開URL、`blog.php`、TOP、`sitemap.xml` は HTTP 200。公開HTMLにタイトル、`robots=index`、`blog-theme-dusty-purple-8070a3`、`blog.css?v=cf0f9f4c`、sudden-ideas リンク、固定CTA、関連記事、画像5点の参照がある。画像5点は HTTP 200 で、バイト数と SHA-256 がローカルと一致する。
- 本番表示（Cursor ブラウザ、DOM 計測）: 記事は PC 1280px（clientWidth 1270）・スマートフォン 390px とも横スクロールなし。画像5点は `complete`、natural 1000×750。accent は `#8070A3`。CTA は「女の子一覧」「本日の出勤情報」で両幅とも1行。PC は各 362×60、スマートフォンは各 147×56。本番TOPは年齢確認の ENTER 後、ブログ欄15件、先頭が笑顔美人特集、末尾が本記事、白枠幅は PC で 1050、一覧ボタンは白枠の外、横スクロールなし。末尾タイトルの表示高さは 21px。

### 決定

- 原稿内の「？」は本文の表現として作成する。ユーザー指示が `AGENTS.md` より優先する。
- `#8070A3` は既存の `blog-theme-dusty-purple`（`#754B91`）に置き換えず、共通テーマを追加する。
- 未提供の著者、日付、女の子情報は追加しない。
- ユーザー指定の FSG 管理書は 2026-10-14 版のため、ポイント色とブログカテゴリを含む 2026-11-05 版がある `C:\Codex\Candy` を作業対象とする。

### 対応

- 正式テンプレートで source HTML、公開PHP、dataset、`dataset_base.php`、ブログ一覧、TOP最新15件、サイトマップ、生成管理書を作成し、共通テーマと `v` を同期した。
- 対象ファイルだけを commit `1195d67a` として push し、push で起動した本番デプロイの完了と本番表示を確認した。

### 未確認事項

- ブラウザコンソールのエラー有無は、ローカル・本番とも個別には記録していない。画像の読み込み完了と HTTP 200 は確認した。
- Actions のジョブログ本文は取得していない。完了判定は API の run と step の `success` を使用した。
- ローカルに PHP 実行ファイルは見つからなかった。PHP構文検査は Actions の成功を根拠にした。

### 結果

- ローカル作成、GitHub 反映、本番公開を完了した。公開URLは `https://www.55810.com/kagoshima-deliveryhealth-blog-bedtime-habit.php`。

## 現在

- Remaining Work: None
- Next Action: None
