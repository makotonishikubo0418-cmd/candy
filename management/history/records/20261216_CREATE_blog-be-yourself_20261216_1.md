# 自分は自分でいいブログのローカル作成

- History: [`20261216_CREATE_blog-be-yourself.md`](../20261216_CREATE_blog-be-yourself.md)
- Record Date: 2026-12-16
- Sequence: 1
- Status: In Progress

## 記録

### 確認済み事実

- 作業ツリーは `C:\Codex\FSG\Candy`。ローカル `main` とライブ `main` は `ff3996a37c44fa4ffae9854e35349d348a6b5314` で一致した。ローカルブランチは `main` のみ。作業ツリーには無関係な `Text_hotel_data/画像データ/kagoshimadaiichihotelkamoike_2.jpg` の未コミット変更があった。
- 画像5件は `C:\Users\OfficeLS\Desktop\Candy\HP\imgHtml\new_202601\blog\` にあり、公開先へコピーした。いずれも JPEG、1000×750。
- 作成前のブログ一覧とTOP最新15件の整合エラーは0件。同一slugの既存ファイルはなかった。
- テーマは `blog-theme-rose-pink-d9829c`、accent は `#D9829C`。`blog.css` のSHA-256先頭8桁は `e3bb9c5f`。正式テンプレートと本記事の参照をこの値にした。既存記事の `blog.css?v=` は変更していない。
- 固定CTAは2件。左「女の子一覧」`./girls_list.php` `blog-cta-link is-primary`、右「求人情報はコチラ」`./kagoshima-deliveryhealth-blog-privacy-measures.php` `blog-cta-link is-secondary`。誘導文は女の子一覧と求人情報を案内している。
- JSON-LDは Article と BreadcrumbList。FAQPage、著者、日付は入れていない。
- ローカル `http://127.0.0.1:8765` で記事HTMLを表示した。幅1920では横スクロールなし、accent `#D9829C`、画像5点は natural 1000×750、CTAは同じ行（各362×60）。幅390では横スクロールなし、画像表示幅390、CTAは同じ行（各147×56、左43・右200）。
- ローカルTOPは幅390と幅1920でブログ欄15件、末尾が本記事、一覧ボタンは枠の外、横スクロールなし。枠幅は390と1050。
- `candy-site-state check` は `CHECK=OK`。ページ台帳とSEO行は `blog:be-yourself` で `OK`。
- ローカルの `php` コマンドは見つからず、`php -l` は未実施。
- `Text_hotel_data/画像データ/kagoshimadaiichihotelkamoike_2.jpg` はコミットしない。

### 決定

- 本番公開を含む commit と `main` への push を行う。完了記録は公開確認後に別記録とする。

## 現在

- Remaining Work: GitHub反映、本番公開、本番URLの表示確認
- Next Action: 対象ファイルだけを commit して `main` へ push し、Actions と本番URLを確認する
