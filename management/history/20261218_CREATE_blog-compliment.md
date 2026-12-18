# 褒め上手ブログの作成と公開

- Type: CREATE
- Start Date: 2026-12-18

## 目的

指定原稿の「褒め上手な男性って、女性のどこを見ているのでしょうか？♡」を、正式なブログ仕様に従ってローカル作成・検証し、ユーザーが指示した範囲で GitHub 反映と本番公開まで完了する。

## 対象範囲

- 公開URL: `https://www.55810.com/kagoshima-deliveryhealth-blog-compliment.php`
- slug: `compliment`
- タイトル: 褒め上手な男性って、女性のどこを見ているのでしょうか？♡
- ブログカテゴリ: 一般
- ポイント色: ローズピンク `#C46A86`（`blog-page blog-theme-deep-pink blog-theme-rose-pink-c46a86`）
- 画像: `HP/imgHtml/new_202601/blog/kagoshima-deliveryhealth-blog-compliment_1.jpg` から `_4.jpg`
- 公開PHP、source HTML、dataset、`dataset_base.php`、ブログ一覧、TOP最新15件、サイトマップ、生成管理書、共通 `blog.css` の新規テーマ、正式テンプレートの `blog.css` 更新キー
- 作業ディレクトリ: `C:\Codex\FSG\Candy`
- 画像は `C:\Users\OfficeLS\Desktop\Candy\HP\imgHtml\new_202601\blog` の同名4ファイルを公開パスへコピーする。コピー元は削除しない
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
- 指定リンクは「その「可愛いね」は本心ですか？🤣 女性と男性の「可愛い」の違い♡」が `kagoshima-deliveryhealth-blog-kawaii-difference.php`、「面白い男性と優しい男性、どっちが魅力的？女性目線でそれぞれの魅力を語ります♡」が `kagoshima-deliveryhealth-blog-funny-kind-men.php`。矢印記号はリンク範囲に含まれない。
- 画像1はTOP画で説明文なし。画像2から4は原稿の指定文の直下で、説明文は各画像コメント。
- 作業開始時、ワークスペース内に画像ファイルはなく、デスクトップ側の同名4ファイルが存在した。いずれも JPEG、1000×750。
- 作業開始時、ライブ `main` と `C:\Codex\FSG\Candy` の `main` は `656c11663696bfb9efd4373e8f4fc7a3a9ff0e9a` で一致していた。作業ブランチは `main`。未コミットの `Text_hotel_data/画像データ/kagoshimadaiichihotelkamoike_2.jpg` があった。別ブランチ `feature/member-loyalty-mypage` はライブのみ存在し、この作業には使わない。
