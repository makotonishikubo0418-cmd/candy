# amadare.me への接続のローカル修正と検証

- History: [`20270102_MODIFY_remove-amadare-me-connection.md`](../20270102_MODIFY_remove-amadare-me-connection.md)
- Record Date: 2027-01-02
- Sequence: 1
- Status: Completed

## 記録

### 対応

- `HP/js/amadareAccess.1.0.js` から、WebSocket接続、`amadareAccess`、`serverRestart`、`amadareAcHook`、画像・fetch・sendBeaconによる送信、`/pc/js/amadareAccessServer.php` への送信、`accessId` のCookie作成を削除した。
- `amadareAcRec` は、電話ボタンのエラーを防ぐため、何も送信しない空の関数として残した。
- `pageshow` の `e.persisted` で再読み込みする動作は残した。
- `management/specs/CANDY_CODE_FILE_STRUCTURE.md` の同ファイルの説明を実態に合わせ、`Updated` を追加した。

### 確認済み事実

- 削除した変数と関数は、HP内の他のファイルで使われていない。`love2.js` の `ua` は関数内の別の変数である。
- `HP` 内の `amadare.me` と `amadareAccessServer` は0件。
- 構文エラーはない。文字コード（UTF-8、BOMなし）と改行コード（CRLF）は変わっていない。
- 検証用ページをChromeで開いた確認では、外部への通信、Cookieの作成、`amadareAcRec` 呼び出し時のエラーはなく、`persisted` の `pageshow` で再読み込みした。

### 未確認

- 実際のサイトのページと、実機のスマホの電話ボタンでの動作。
- 生成台帳（`management/specs/generated/`）との一致。別件の未コミットの変更が混ざるため、再生成していない。

### 結果

ローカルの修正で `amadare.me` への接続をなくした。コミット、Push、本番反映、DB操作は行っておらず、本番では接続処理が残っている。

## 現在

- Remaining Work: None
- Next Action: None（コミット、Push、本番反映は別途の指示で扱う）
