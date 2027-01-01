# 鹿児島のデリヘルは朝も利用できる？ホテルのチェックアウト前の注意点をキャンディが解説！：サイトマップ更新日の修正

- History: [`20270102_CREATE_blog-morning-checkout.md`](../20270102_CREATE_blog-morning-checkout.md)
- Record Date: 2027-01-02
- Sequence: 2
- Status: Completed

## 記録

### 確認済み事実

- 記事公開後、生成管理書の検査がサイトマップの更新日の不一致237件で停止し、履歴を保存できなかった。
- 237件は、本日の別作業（料金表記の統一など）のcommitで内容が変わったページで、サイトマップの更新日だけが未更新だった。今回の記事が原因ではない。
- 本番の自動確認は途中で通信の時間切れが3回あり、再実行で合格した。時間切れの原因は未確認。

### 決定

- ユーザーの指示により、全ページを一律の日付にせず、各ページの実際の変更日に基づいて修正した。

### 対応

- `candy-site-state.cmd sync-sitemap-lastmod` で237件を更新した。残る170件は変更していない。
- commit `0697c7785c999e3dc8d3860c88b997cdfdbe371c` で本番へ反映した（https://github.com/makotonishikubo0418-cmd/candy/actions/runs/53211077455）。

### 結果

- 全407件の更新日が、対応するHTMLのGit最終変更日と一致した。更新日以外の差分はない。
- 本番の `sitemap.xml` はcommitした内容と一致した（改行コードを除く）。
- 記事の本番画面は、PC幅1280とスマートフォン幅375で確認し、問題はなかった。

## 現在

- Remaining Work: None
- Next Action: None
