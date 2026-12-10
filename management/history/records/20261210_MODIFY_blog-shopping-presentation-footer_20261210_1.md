# お買い物プレゼンブログのフッター表示修正

- History: [`20261210_MODIFY_blog-shopping-presentation-footer.md`](../20261210_MODIFY_blog-shopping-presentation-footer.md)
- Record Date: 2026-12-10
- Sequence: 1
- Status: Completed

## 記録

### 確認済み事実

- 修正前の本番ページでは、フッターが `div.wrap` の外にあり、フッターメニューの各項目は `display: list-item` で縦に並んでいた。
- 原因は、関連記事の直後にある余分な `</div>` が記事ラッパーを早く閉じ、その次の `</div>` が `div.wrap` を閉じていたこと。
- その `</div>` を1つ削除した。追加済みの「（ちなみに、誕生日はまだ2週間ほど先です🙄）」は残している。
- コミット `727bf2b5858560b245c62dd82bbd2073a15c0760` を `origin/main` へ push した。ホテル画像は含めていない。
- デプロイ: Actions run `48520367387` は success。`https://github.com/makotonishikubo0418-cmd/candy/actions/runs/48520367387`
- 本番ページは HTTP 200。フッターは `div.wrap` の中にあり、幅 1280px でメニュー項目は同一行、文字色は白。

### 決定

- 本文や画像は変えず、余分な閉じタグだけを削除する。

### 対応

- source HTML から余分な `</div>` を1つ削除し、`origin/main` へ push して本番デプロイの完了を確認した。

### 結果

- 公開ページのフッターメニューは横並びに戻っている。

## 現在

- Remaining Work: None
- Next Action: None
