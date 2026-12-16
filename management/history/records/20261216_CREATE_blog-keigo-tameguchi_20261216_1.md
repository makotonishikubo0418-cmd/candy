# 敬語とタメ口ブログのローカル作成

- History: [`20261216_CREATE_blog-keigo-tameguchi.md`](../20261216_CREATE_blog-keigo-tameguchi.md)
- Record Date: 2026-12-16
- Sequence: 1
- Status: In Progress

## 記録

### 確認済み事実

- 作業ツリーは `C:\Codex\FSG\Candy`。ローカル `main` とライブ `main` は `c9c3993820ab7fe0414ffd8bfaa5ee82ad39f423` で一致した。ローカルブランチは `main` のみ。
- 画像5件は `C:\Users\OfficeLS\Desktop\Candy\HP\imgHtml\new_202601\blog\` にあり、公開先へコピーした。いずれも JPEG、1000×750。
- 作成前のブログ一覧とTOP最新15件の整合エラーは0件。同一slugの既存ファイルはなかった。
- テーマは `blog-theme-lavender-purple-9678c6`、accent は `#9678C6`。`blog.css` のSHA-256先頭8桁は `5922b38a`。正式テンプレートと本記事の参照をこの値にした。既存記事の `blog.css?v=` は変更していない。
- 固定CTAは2件。左「女の子一覧」`./girls_list.php` `blog-cta-link is-primary`、右「本日の出勤情報」`./schedule.php` `blog-cta-link is-secondary`。誘導文は女の子一覧と本日の出勤情報を案内している。
- JSON-LDは Article と BreadcrumbList。FAQPage、著者、日付は入れていない。
- ローカル `http://127.0.0.1:8877` で記事HTMLを表示した。幅1920では横スクロールなし、accent `#9678C6`、画像5点は natural 1000×750、CTAは同じ行（各362×60）。幅390では横スクロールなし、ヒーロー390、CTAは同じ行（各147×56）。
- ローカルTOPは幅390と幅1920でブログ欄15件、末尾が本記事、一覧ボタンは枠の外、横スクロールなし。枠幅は390と1050。
- `candy-site-state check --target keigo-tameguchi` は `CHECK=OK`、`seo=OK`、`images=OK`、`issues=NONE`。
- ローカルの `php` コマンドは見つからず、`php -l` は未実施。
- `Text_hotel_data/画像データ/kagoshimadaiichihotelkamoike_2.jpg` はコミットしない。

### 決定

- 本番公開を含む commit と `main` への push を行う。完了記録は公開確認後に別記録とする。

## 現在

- Remaining Work: GitHub反映、本番公開、本番URLの表示確認
- Next Action: 対象ファイルだけを commit して `main` へ push し、Actions と本番URLを確認する
