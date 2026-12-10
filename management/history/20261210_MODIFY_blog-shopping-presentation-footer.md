# お買い物プレゼンブログのフッター表示修正

- Type: MODIFY
- Start Date: 2026-12-10

## 目的

公開済みのお買い物プレゼンブログで、フッターメニューが縦並びの素のリンクになっていた原因を直し、本番へ反映する。

## 対象範囲

- 対象: `HP/source/kagoshima-deliveryhealth-blog-shopping-presentation.html`
- 公開URL: `https://www.55810.com/kagoshima-deliveryhealth-blog-shopping-presentation.php`
- 修正: 関連記事の直後にあった余分な `</div>` を1つ削除し、フッターを `div.wrap` の中に戻す
- 対象外: 本文、画像、画像コメント、内部リンク、デザイン指定、作業開始前からあるホテル画像

## 完了条件

- フッターが `div.wrap` の中にあり、PC表示のフッターメニューが横並びになる
- 修正後の source HTML が本番へ反映されている

## 初期情報

- 記事作成時に、関連記事の直後へ余分な `</div>` が入っていた。
- フッター用の横並び指定は `div.wrap div.footer` を前提にしている。
