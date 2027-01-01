# 公式サイトから amadare.me への接続をなくす

- Type: MODIFY
- Start Date: 2027-01-02

## 目的

存在しないドメイン `amadare.me` へ訪問者の閲覧情報を送ろうとする処理をなくし、第三者がこのドメインを取得したときに閲覧情報が渡るおそれを解消する。

## 対象範囲

`HP/js/amadareAccess.1.0.js` の1ファイルと、その説明を管理する仕様書。ローカルの修正と確認のみとし、コミット、Push、本番反映、DB操作は含めない。HTMLの読み込みタグと電話ボタンの `onClick` は変更しない。

## 完了条件

- `HP` 内に `amadare.me` と `amadareAccessServer` が0件である。
- JavaScriptの構文エラーがなく、読み込んでも外部への送信が起きず、`amadareAcRec` を呼んでもエラーにならない。
- 戻る操作で表示されたときに再読み込みする動作が残っている。
- 本件によるHP内の変更が `HP/js/amadareAccess.1.0.js` だけである。

## 初期情報

- [`20270102_INVESTIGATE_first-page-ranking-analysis.md`](20270102_INVESTIGATE_first-page-ranking-analysis.md) の調査で判明した。SEOの順位対策ではなく、安全面の対応である。
- `amadare.me` はDNSに存在せず、アクセス記録は取れていないため、止めても失う機能はない。
- 本番で読み込むのは公開565ページのうち165ページと、会員ログイン。`amadareAcRec` は `HP/source` の414ファイルの電話ボタンから呼ばれている。
