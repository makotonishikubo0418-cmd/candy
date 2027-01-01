# トップページの表示遅延と再読み込み動作の調査結果

- History: [`20270102_INVESTIGATE_top-page-speed-reload.md`](../20270102_INVESTIGATE_top-page-speed-reload.md)
- Record Date: 2027-01-02
- Sequence: 1
- Status: Completed

## 記録

### 確認済み事実

- 年齢確認のENTERは、Cookie保存後に `window.location.reload()` を実行する（`HP/source/index.html:430-431`）。Cookieはセッション限り。
- bfcacheから復元された場合も `reload()` する（`HP/js/amadareAccess.1.0.js:6-8`）。
- ENTERを押さない状態では、ブラウザ計測6回ともHTML取得は1回で、自動の再読み込みはなかった。
- トップのTLS完了後の待ち時間は平均0.55〜0.65秒。`robots.txt` と `system.php` は約0.03秒（curl各5回）。
- HTMLは118KB、無圧縮、`no-store`。計測した自社サーバーの200応答は `Connection: close`。
- `candyStyle.mp4`（約9.8MB）を年齢確認の段階で要求する。実転送量は未計測。
- コード上、トップ1回の表示で通常15件のクエリと2本のDB接続を行う。`girls_images` は店舗全員分をLIMITなしで取得する（`HP/includefile/dataset_index.php:258-263`）。
- `/____photo____` が毎回404になる。`wss://amadare.me/access/9005/` の接続は失敗するが、再読み込みは起こさない。
- `HP/includefile/dataset_base.php:2963-2980` は、`candyfav` Cookieの値を検証・エスケープせずSQLへ連結し、件数上限もない。

### 推測

- ユーザーが感じる再読み込みは、ENTER後の `reload()` が最有力。同時に始まる0.6秒のフェードと、再表示される白い `#loading` が動きを目立たせる。
- トップの待ち時間の大半はPHP/DB処理。両者の内訳は未特定。

### 未確認

- ENTER後の実表示、実機・低速回線での計測。
- 本番DBの索引、件数、実行計画、クエリ別の時間。
- 外部設定ファイル側でのCookie値の無害化の有無。

### 結果

再読み込みの発生箇所と、遅延の主な要因を特定した。サイトの変更、Git操作、DB・サーバー接続は行っていない。

修正時の注意: `reload()` の削除だけでは、PCの女の子タイルが表示されない。タイル用の `tmplate` がCookieありの分岐でのみ作られるため（`HP/source/index.html:1752-1757`、`HP/js/candyTile.js:7`）。

## 現在

- Remaining Work: None
- Next Action: None（修正は別途の指示で扱う）
