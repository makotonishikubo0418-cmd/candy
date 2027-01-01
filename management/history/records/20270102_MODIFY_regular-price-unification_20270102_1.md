# 通常料金のローカル修正と検証

- History: [`20270102_MODIFY_regular-price-unification.md`](../20270102_MODIFY_regular-price-unification.md)
- Record Date: 2027-01-02
- Sequence: 1
- Status: Completed

## 記録

### 対応

239ファイル、245か所を修正した。

| 対象 | ファイル数 | 箇所数 | 内容 |
|---|---|---|---|
| エリア | 164 | 167 | 60分14,000円・90分21,000円 → 60分15,000円・90分22,000円 |
| ホテル | 71 | 71 | 同上 |
| ひな形（`template_shop.html`、`template_kagoshima-deliveryhealth-hotel.html`） | 2 | 3 | 同上 |
| `index.html` | 1 | 3 | 60分14,000円 → 15,000円、90分21,000円 → 22,000円、120分27,000円 → 29,000円、180分40,000円 → 43,000円 |
| `kagoshima-deliveryhealth-blog-shimei-honshimei.html` | 1 | 1 | 60分14,000円 → 15,000円、本指名料を加えた合計15,000円 → 16,000円 |

### 確認済み事実

- エリア、ホテル、ひな形に古い料金の文言は残っていない。
- 修正前の控えと比べ、差分は料金の数字だけで、改行コードも変わっていない。
- 対象ファイルの構造化データ548件は、すべて正しく読み込めた。
- `index.html` の姉妹店の「60分14,000円～」2か所と、対象外のページは変更していない。

### 未確認

- ブラウザでの表示。
- `kagoshima-deliveryhealth-blog-3p-course.html` の3Pコース（60分28,000円、90分42,000円）が現在の正しい料金か。古い通常料金の2倍と同額だが、`system.html` に3Pコースの記載はなく、対象外のため変更していない。

### 結果

通常料金の表記をローカルで統一した。コミット、Push、本番反映、DB操作は行っていない。

## 現在

- Remaining Work: None
- Next Action: None（コミット、Push、本番反映は別途の指示で扱う）
