# リード文削除と内部リンク移動の本番公開

- History: [`20261207_MODIFY_blog-bedtime-habit-link.md`](../20261207_MODIFY_blog-bedtime-habit-link.md)
- Record Date: 2026-12-07
- Sequence: 2
- Status: Completed

## 記録

### 確認済み事実

- ユーザーが git add・commit・push と本番公開を指示した。
- 記事HTMLを commit `a246ba00aeef88b227b945d045dc62147e9afdd5` として `main` へ push した。GitHub `main` は同 SHA。無関係な削除と未追跡ファイルは含めていない。
- GitHub Actions「CANDY Production Deploy」run `47772810898`（https://github.com/makotonishikubo0418-cmd/candy/actions/runs/47772810898）は `completed:success`。全ステップが success。preview ジョブは skipped。
- 本番URLは HTTP 200。削除対象の文はなく、本文先頭は「こんにちは♡ キャンディのまいまいです！」。内部リンクは文中画像①の画像コメント直下にあり、リンク先は `./kagoshima-deliveryhealth-blog-sudden-ideas.php`。
- 本番表示: PC（clientWidth 1270）とスマートフォン 390px とも横スクロールなし。

### 決定

- 公開 commit は記事HTMLのみとする。履歴は別 commit とし、再デプロイを起動しない。

### 対応

- 対象HTMLを push し、本番デプロイの完了と本番表示を確認した。

### 未確認事項

- ブラウザコンソールのエラー有無は個別には記録していない。
- Actions のジョブログ本文は取得していない。完了判定は run と step の `success`。

### 結果

- リード文の削除と内部リンクの移動を本番公開した。公開URLは `https://www.55810.com/kagoshima-deliveryhealth-blog-bedtime-habit.php`。

## 現在

- Remaining Work: None
- Next Action: None
