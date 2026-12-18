# 目標金額ブログの作成と公開

- Type: CREATE
- Start Date: 2026-12-18

## 目的

指定原稿の「月にあと10万円欲しい！目標金額から考える自分に合った働き方♡」を、正式なブログ仕様に従ってローカル作成・検証し、ユーザーが指示した範囲で GitHub 反映と本番公開まで完了する。

## 対象範囲

- 公開URL: `https://www.55810.com/kagoshima-deliveryhealth-blog-income-goal.php`
- slug: `income-goal`
- タイトル: 月にあと10万円欲しい！目標金額から考える自分に合った働き方♡
- ブログカテゴリ: 求人
- ポイント色: モスグリーン `#6B8E6B`（`blog-page blog-theme-deep-pink blog-theme-moss-green-6b8e6b`）
- 画像: `HP/imgHtml/new_202601/blog/kagoshima-deliveryhealth-blog-income-goal_1.jpg` から `_6.jpg`
- 公開PHP、source HTML、dataset、`dataset_base.php`、ブログ一覧、TOP最新15件、サイトマップ、生成管理書、共通 `blog.css` の新規テーマ、正式テンプレートの `blog.css` 更新キー
- 作業ディレクトリ: `C:\Codex\FSG\Candy`
- 画像は `C:\Users\OfficeLS\Desktop\Candy\HP\imgHtml\new_202601\blog` の同名6ファイルを公開パスへコピーする。コピー元は削除しない
- 実施範囲: ローカル作成・検証、git add、commit、push、本番公開、公開後確認
- 指定範囲外の既存記事本文、既存記事の `blog.css?v=`、記事別CSS、DB操作、無関係なホテル画像の未コミット変更は対象外

## 完了条件

- 原稿の見出し、本文、絵文字、記号、疑問符、表、画像、画像説明、指定リンクを変更・欠落させず、固定CTA・JSON-LD・一覧・TOP・サイトマップと一致している
- PCとスマートフォンで記事とTOPブログ欄の表示、画像、余白、改行、CTA、横スクロール、リンクを確認している
- 指示された Git 操作と本番公開を完了し、本番URLで対象ページの公開を確認している
- 対象外の未コミット変更をこの変更に含めていない

## 初期情報

- 原稿は依頼メッセージの原文。著者と日付の指定はない。まいまいは原稿中のスタッフ名である。FAQと女の子紹介の指定はない。
- ブログカテゴリは「求人」。左CTAは「女の子一覧」、リンク先は `./girls_list.php`。右CTAは「求人情報はコチラ」、リンク先は `./kagoshima-deliveryhealth-blog-privacy-measures.php`。
- 指定リンクは「デリヘルキャンディのリアルなお給料事情♡」が `kagoshima-deliveryhealth-blog-high-income-salary.php`、「面接でお給料のことばかり聞いたら印象が悪い？」が `kagoshima-deliveryhealth-blog-interview-salary.php`。矢印記号はリンク範囲に含まれない。
- 画像1はTOP画で説明文なし。画像2から6は原稿の指定文の直下で、説明文は各画像コメント。
- 作業開始時、ワークスペース内に画像ファイルはなく、デスクトップ側の同名6ファイルが存在した。いずれも JPEG、1000×750。
- 作業開始時、ライブ `main` と `C:\Codex\FSG\Candy` の `main` は `0fe0951cf8a53478ab40d1492c365bcf29d74af4` で一致していた。作業ブランチは `main`。未コミットの `Text_hotel_data/画像データ/kagoshimadaiichihotelkamoike_2.jpg` があった。別ブランチ `feature/member-loyalty-mypage` はライブのみ存在し、この作業には使わない。
