# 男性のヒゲブログの作成と公開

- Type: CREATE
- Start Date: 2026-12-19

## 目的

指定原稿の「キャンディの女の子に聞いた！男性のヒゲはあり？なし？」を、正式なブログ仕様に従ってローカル作成・検証し、ユーザーが指示した範囲で GitHub 反映と本番公開まで完了する。

## 対象範囲

- 公開URL: `https://www.55810.com/kagoshima-deliveryhealth-blog-mens-beard.php`
- slug: `mens-beard`
- タイトル: キャンディの女の子に聞いた！男性のヒゲはあり？なし？
- ブログカテゴリ: 一般
- ポイント色: ダスティーローズ `#C45D83`（`blog-page blog-theme-deep-pink blog-theme-dusty-rose-c45d83`）
- 画像: `HP/imgHtml/new_202601/blog/kagoshima-deliveryhealth-blog-mens-beard_1.jpg` から `_7.jpg`
- 公開PHP、source HTML、dataset、`dataset_base.php`、ブログ一覧、TOP最新15件、サイトマップ、生成管理書、共通 `blog.css` の新規テーマ、正式テンプレートの `blog.css` 更新キー
- 作業ディレクトリ: `C:\Codex\FSG\Candy`
- 画像は `C:\Users\OfficeLS\Desktop\Candy\HP\imgHtml\new_202601\blog` の同名7ファイルを公開パスへコピーする。コピー元は削除しない
- 実施範囲: ローカル作成・検証、git add、commit、push、本番公開、公開後確認
- 指定範囲外の既存記事本文、既存記事の `blog.css?v=`、記事別CSS、DB操作、無関係なホテル画像の未コミット変更は対象外

## 完了条件

- 原稿の見出し、本文、絵文字、記号、疑問符、画像、画像説明、指定リンクを変更・欠落させず、固定CTA・JSON-LD・一覧・TOP・サイトマップと一致している
- PCとスマートフォンで記事とTOPブログ欄の表示、画像、余白、改行、CTA、横スクロール、リンクを確認している
- 指示された Git 操作と本番公開を完了し、本番URLで対象ページの公開を確認している
- 対象外の未コミット変更をこの変更に含めていない

## 初期情報

- 原稿は依頼メッセージの原文。著者と日付の指定はない。まいまいは原稿中のスタッフ名である。FAQと女の子紹介の指定はない。
- ブログカテゴリは「一般」。左CTAは「女の子一覧」、リンク先は `./girls_list.php`。右CTAは「本日の出勤情報」、リンク先は `./schedule.php`。
- 指定リンクは「香水はあり？なし？女性が思わずキュンとする男性の香りとは♡」が `kagoshima-deliveryhealth-blog-perfume.php`、「女性は意外と見ている！？男性の手元や指先についてキャンディの女の子に聞いてみた♡」が `kagoshima-deliveryhealth-blog-mens-hands.php`。矢印記号はリンク範囲に含まれない。
- 画像1はTOP画で説明文なし。画像2から6は原稿の指定文の直下で、説明文なし。画像7は「今では男性のヒゲ脱毛に興味津々な私です🤣（笑）」の直下で、説明文は「私の代わりに、痛みを体験してきてくれませんか？🤣（笑）」。
- 作業開始時、ワークスペース内に画像ファイルはなく、デスクトップ側の同名7ファイルが存在した。いずれも JPEG、1000×750。
- 作業開始時、ライブ `main` と `C:\Codex\FSG\Candy` の `main` は `091ba29770988c1d558b09c286e5a9409f5e90a5` で一致していた。作業ブランチは `main`。未コミットの `Text_hotel_data/画像データ/kagoshimadaiichihotelkamoike_2.jpg` があった。別ブランチ `feature/member-loyalty-mypage` はライブのみ存在し、この作業には使わない。
