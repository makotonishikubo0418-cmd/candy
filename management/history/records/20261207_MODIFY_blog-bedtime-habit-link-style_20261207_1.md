# 内部リンクの余白・表記・色の調整

- History: [`20261207_MODIFY_blog-bedtime-habit-link-style.md`](../20261207_MODIFY_blog-bedtime-habit-link-style.md)
- Record Date: 2026-12-07
- Sequence: 1
- Status: Completed

## 記録

### 確認済み事実

- 変更したファイルは `HP/source/kagoshima-deliveryhealth-blog-bedtime-habit.html` のみ。共通CSS、共通テンプレート、ほかの記事は変更していない。
- 対象リンクの表記は「👉 アイディアは突然に！まいまいが枕元にノートとペンを置く理由はこちら♡」。リンク先は `./kagoshima-deliveryhealth-blog-sudden-ideas.php`。
- 文字色の計算値は `rgb(128, 112, 163)`、font-weight は 700。
- 余白の調整は、このリンクの段落だけに適用する style で行った。PC は `margin-top: -46px`、768px 以下は `-38px`。
- ローカル表示: PC（clientWidth 1270）の画像コメントからリンクまでは 46px。調整前の 92px の半分。リンクから次の本文までは 24px のまま。別画像のコメントから本文までは 88px。横スクロールなし。
- スマートフォン 390px の画像コメントからリンクまでは 37px。調整前の 75px の約半分。リンクから次の本文までは 23px のまま。別画像のコメントから本文までは 72px。リンク幅は 350px で列内。横スクロールなし。

### 決定

- 共通CSSは変えず、この記事の対象リンクだけ余白と文字の指定を持つ。
- この依頼に Git 操作と本番公開は含まれないため、commit、push、本番反映は行わない。

### 対応

- source HTML の対象リンクだけを修正し、PC とスマートフォンで表示を確認した。

### 未確認事項

- 本番URLは未更新。公開ページは修正前の内容のまま。
- ブラウザコンソールのエラー有無は個別には記録していない。

### 結果

- 指定のローカル修正と表示確認は完了した。GitHub と本番には反映していない。

## 現在

- Remaining Work: None
- Next Action: None
