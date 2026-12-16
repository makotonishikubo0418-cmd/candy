# 職場の人間関係ブログの作成と公開

- Type: CREATE
- Start Date: 2026-12-16

## 目的

指定原稿の「女の子同士って仲良くしないといけないの？気になる職場の人間関係♡」を、正式なブログ仕様に従ってローカル作成・検証し、ユーザーが指示した範囲で GitHub 反映と本番公開まで完了する。

## 対象範囲

- 公開URL: `https://www.55810.com/kagoshima-deliveryhealth-blog-workplace-relationships.php`
- slug: `workplace-relationships`
- タイトル: 女の子同士って仲良くしないといけないの？気になる職場の人間関係♡
- ブログカテゴリ: 求人
- ポイント色: くすみピンク `#D98B9D`（`blog-page blog-theme-deep-pink blog-theme-muted-pink-d98b9d`）
- 画像: `HP/imgHtml/new_202601/blog/kagoshima-deliveryhealth-blog-workplace-relationships_1.jpg` から `_5.jpg`
- 公開PHP、source HTML、dataset、`dataset_base.php`、ブログ一覧、TOP最新15件、サイトマップ、生成管理書、共通 `blog.css` の新規テーマ、正式テンプレートの `blog.css` 更新キー
- 作業ディレクトリ: `C:\Codex\FSG\Candy`
- 画像は `C:\Users\OfficeLS\Desktop\Candy\HP` からコピーする。コピー元は削除しない
- 実施範囲: ローカル作成・検証、git add、commit、push、本番公開、公開後確認
- 指定範囲外の既存記事本文、既存記事の `blog.css?v=`、記事別CSS、DB操作、無関係なホテル画像の未コミット変更は対象外

## 完了条件

- 原稿の見出し、本文、絵文字、記号、疑問符、画像、画像説明、指定リンクを変更・欠落させず、固定CTA・JSON-LD・一覧・TOP・サイトマップと一致している
- PCとスマートフォンで記事とTOPブログ欄の表示、画像、余白、改行、CTA、横スクロール、リンクを確認している
- 指示された Git 操作と本番公開を完了し、本番URLで対象ページの公開を確認している
- 対象外の未コミット変更をこの変更に含めていない

## 初期情報

- 原稿は依頼メッセージの原文。著者、日付、FAQ、女の子紹介カードの指定はない。まいまいは原稿中のスタッフ名である。
- ブログカテゴリは「求人」。左CTAは「女の子一覧」、リンク先は `./girls_list.php`。右CTAは「求人情報はコチラ」、リンク先は `./kagoshima-deliveryhealth-blog-privacy-measures.php`。
- 本文リンクは「待機中ってどこで何してる？キャンディの個室待機スペースをご紹介」が `https://www.55810.com/kagoshima-deliveryhealth-blog-private-waiting-room.php`、「男性にはちょっと相談しにくい…そんなときはどうする？」が `https://www.55810.com/kagoshima-deliveryhealth-blog-female-staff.php`。矢印記号はリンク範囲に含まれない。
- 画像1はTOP画で説明文なし。画像2は「そう考えると、職場で気の合う女の子に出会えるって素敵なことですよね😊」の直下で、説明文は「大人になってからの新しい友達との出会いも嬉しいものですよね♡」。画像3は「ただ、お店に入って一人でご飯を食べるとなると、どうも苦手なんです😅」の直下で、説明文は「メニューを見るところまでは順調なんですけどねぇ…🙄（笑）」。画像4は「そういう関係にちょっぴり憧れもあるんですよ。」の直下で、説明文は「旅行に憧れているわりに、ソファから動く気配がありません🤣」。画像5は「そんな日があってもいいんです♡」の直下で、説明文は「誰にも気を遣わず、好きなことに没頭できる時間も幸せですよね♡」。
- 既存テーマに `#D98B9D` はなかった。
- 作業開始時、ライブ `main` と `C:\Codex\FSG\Candy` の `main` は `22d28b97302abedfe044e755b1cb3c4e380817b5` で一致していた。作業ブランチは `main`。未コミットの `Text_hotel_data/画像データ/kagoshimadaiichihotelkamoike_2.jpg` があった。
