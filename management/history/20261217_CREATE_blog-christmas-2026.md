# クリスマス2026ブログの作成と公開

- Type: CREATE
- Start Date: 2026-12-17

## 目的

指定原稿の「クリスマスまであと少し♡ キャンディの女の子たちはどんなクリスマスがお好き？」を、正式なブログ仕様に従ってローカル作成・検証し、ユーザーが指示した範囲で GitHub 反映と本番公開まで完了する。

## 対象範囲

- 公開URL: `https://www.55810.com/kagoshima-deliveryhealth-blog-christmas-2026.php`
- slug: `christmas-2026`
- タイトル: クリスマスまであと少し♡ キャンディの女の子たちはどんなクリスマスがお好き？
- ブログカテゴリ: 一般
- ポイント色: クリスマスレッド `#B52B3A`（`blog-page blog-theme-deep-pink blog-theme-christmas-red-b52b3a`）
- 画像: `HP/imgHtml/new_202601/blog/kagoshima-deliveryhealth-blog-christmas-2026_1.jpg` から `_5.jpg`
- 公開PHP、source HTML、dataset、`dataset_base.php`、ブログ一覧、TOP最新15件、サイトマップ、生成管理書、共通 `blog.css` の新規テーマ、正式テンプレートの `blog.css` 更新キー
- 作業ディレクトリ: `C:\Codex\FSG\Candy`
- 画像は `C:\Users\OfficeLS\Desktop\Candy\HP\imgHtml\new_202601\blog` からコピーする。コピー元は削除しない
- 実施範囲: ローカル作成・検証、git add、commit、push、本番公開、公開後確認
- 指定範囲外の既存記事本文、既存記事の `blog.css?v=`、記事別CSS、DB操作、無関係なホテル画像の未コミット変更は対象外

## 完了条件

- 原稿の見出し、本文、絵文字、記号、疑問符、画像、画像説明、指定リンクを変更・欠落させず、固定CTA・JSON-LD・一覧・TOP・サイトマップと一致している
- PCとスマートフォンで記事とTOPブログ欄の表示、画像、余白、改行、CTA、横スクロール、リンクを確認している
- 指示された Git 操作と本番公開を完了し、本番URLで対象ページの公開を確認している
- 対象外の未コミット変更をこの変更に含めていない

## 初期情報

- 原稿は依頼メッセージの原文。著者、日付、FAQ、名前付き女の子紹介の指定はない。まいまいは原稿中のスタッフ名である。Aちゃん、Bちゃん、Cちゃんは匿名の回答であり、女の子紹介カードは作らない。
- ブログカテゴリは「一般」。左CTAは「女の子一覧」、リンク先は `./girls_list.php`。右CTAは「本日の出勤情報」、リンク先は `./schedule.php`。
- 本文リンクは「気づけばもう年末！皆様、今年はどんな1年でしたか？」が `https://www.55810.com/kagoshima-deliveryhealth-blog-year-end-2026.php`。矢印記号はリンク範囲に含まれない。
- 画像1はTOP画で説明文なし。画像2は「綺麗なイルミネーションも魅力的ですが、寒さと人混みを考えると、暖かいお家の魅力が勝ってしまうのでしょうね（笑）」の直下。画像3は「私も食べてみたいですが、あの大きな七面鳥を一体何人で食べるのでしょうか？🤣（笑）」の直下。画像4は「憧れと現実は、なかなか一致しないものです。」の直下。画像5は「なぜ私のケーキが省略されたのでしょうか！？🙄（笑）」の直下。各説明文は原稿の画像コメント。
- 既存の `blog-theme-christmas-red` は `#B22234` であり、指定の `#B52B3A` ではない。
- 作業開始時、ライブ `main` と `C:\Codex\FSG\Candy` の `main` は `7ce8272999811c63059d7553c37a62d17c024bfa` で一致していた。作業ブランチは `main`。未コミットの `Text_hotel_data/画像データ/kagoshimadaiichihotelkamoike_2.jpg` があった。
