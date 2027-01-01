# GitHubへの保存と本番反映

- History: [`20270102_MODIFY_remove-amadare-me-connection.md`](../20270102_MODIFY_remove-amadare-me-connection.md)
- Record Date: 2027-01-02
- Sequence: 2
- Status: Completed

## 記録

### 決定

ユーザーの指示により、対象範囲にGitHub `main` へのコミット・Pushと、それに伴う本番への自動反映を追加した。

### 対応

- コミット `50fcc6105611fcab8fba1b2b05c940d4c938b63f` を `main` へPushした。本番対象は `HP/js/amadareAccess.1.0.js` の1ファイル。
- 通常料金の統一と料金ページの反映が終わってからPushした。会員ページなど、ほかの未コミットの変更は含めていない。

### 確認済み事実

- 自動デプロイは成功した（https://github.com/makotonishikubo0418-cmd/candy/actions/runs/53206219363）。
- 本番の `amadareAccess.1.0.js` はコミットした内容とSHA-256が一致し、`amadare.me` を含まない。
- トップ、一覧、出勤、料金、マイページ、お知らせ、会員ログイン、プロフィール1件はHTTP 200で、PHPエラーの表示はない。
- 本番のトップ（PC・スマホ幅）、一覧、料金、会員ログイン、プロフィール1件をChromeで開いた確認では、`amadare.me` への通信、`accessId` のCookie作成、JavaScriptのエラーはなかった。`amadareAcRec` はエラーなく呼び出せ、`persisted` の `pageshow` で再読み込みした。
- このファイルのブラウザ保存期間は1日（`max-age=86400`）。HTMLの読み込みタグは対象外のため、`?v=` は付けていない。反映前に読み込んだ訪問者のブラウザでは、最長1日、以前の処理が動くことがある。

### 未確認

- 実機のスマホの電話ボタンでの動作。

### 結果

GitHubへの保存と本番反映を完了した。

## 現在

- Remaining Work: None
- Next Action: None
