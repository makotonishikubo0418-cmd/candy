# ブログ判断材料記事の作成と公開

- Type: CREATE
- Start Date: 2026-12-16

## 目的

指定原稿の「求人ページだけで決めていませんか？ブログも立派な判断材料です♡」を、正式なブログ仕様に従ってローカル作成・検証し、ユーザーが指示した範囲で GitHub 反映と本番公開まで完了する。

## 対象範囲

- 公開URL: `https://www.55810.com/kagoshima-deliveryhealth-blog-blog-selection.php`
- slug: `blog-selection`
- タイトル: 求人ページだけで決めていませんか？ブログも立派な判断材料です♡
- ブログカテゴリ: 求人
- ポイント色: くすみブルー `#7C8BB8`（`blog-page blog-theme-deep-pink blog-theme-dusty-blue-7c8bb8`）
- 画像: `HP/imgHtml/new_202601/blog/kagoshima-deliveryhealth-blog-blog-selection_1.jpg` から `_4.jpg`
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

- 原稿は依頼メッセージの原文。著者、日付、FAQ、名前付き女の子紹介の指定はない。まいまいは原稿中のスタッフ名である。
- ブログカテゴリは「求人」。左CTAは「女の子一覧」、リンク先は `./girls_list.php`。右CTAは「求人情報はコチラ」、リンク先は `./kagoshima-deliveryhealth-blog-privacy-measures.php`。
- 本文リンクは「女の子に接客を求めるなら、キャンディスタッフも接客のプロであるべき！」が `https://www.55810.com/kagoshima-deliveryhealth-blog-staff-training.php`、「見た目と性格のギャップにキュン！鹿児島デリヘルキャンディのギャップ萌え女子」が `https://www.55810.com/kagoshima-deliveryhealth-blog-gap-moe.php`、「キャンディのブログ、実はこんなふうに作っています！📝」が `https://www.55810.com/kagoshima-deliveryhealth-blog-making.php`、「ブログを書いてる「まいまい」って誰？」が `https://www.55810.com/kagoshima-deliveryhealth-blog-maimai-profile.php`。矢印記号はリンク範囲に含まれない。
- 画像1はTOP画で説明文なし。画像2は「気になるお店が見つかったら、いろいろなサイトのブログを読み比べてみるのも面白いと思います！」の直下で、説明文は「私だったら、気になる条件はとことん比較してしまいそうです🤭♡」。画像3は「お仕事の話だけでは見えてこない、スタッフの素顔を知るきっかけにもなるかもしれません😊」の直下で、説明文は「ちなみにこちらは、東京ばな奈をフライングして食べてしまった店長のお話です🤣（笑）」。画像4は「なんてこともしばしば。」の直下で、説明文は「話が脱線した結果、書いている本人が迷子になっております🤣（笑）」。
- 原稿冒頭の見出しは「求人ページだけでお店を決めていませんか？実はブログも立派な判断材料なんです♡」であり、記事タイトル欄とは異なる。
- 既存のくすみブルーテーマは `#7895AD` と `#648EAA` であり、指定の `#7C8BB8` ではない。
- 作業開始時、ライブ `main` と `C:\Codex\FSG\Candy` の `main` は `1d0ef457ee4d4a3ec1957e54486e2f3d27c793f3` で一致していた。作業ブランチは `main`。未コミットの `Text_hotel_data/画像データ/kagoshimadaiichihotelkamoike_2.jpg` があった。GitHub には `feature/member-loyalty-mypage` もある。
