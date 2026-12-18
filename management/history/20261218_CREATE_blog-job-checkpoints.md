# お店選びチェックブログの作成と公開

- Type: CREATE
- Start Date: 2026-12-18

## 目的

指定原稿の「もしも私が働くお店を探すなら、ここをチェックします！」を、正式なブログ仕様に従ってローカル作成・検証し、ユーザーが指示した範囲で GitHub 反映と本番公開まで完了する。

## 対象範囲

- 公開URL: `https://www.55810.com/kagoshima-deliveryhealth-blog-job-checkpoints.php`
- slug: `job-checkpoints`
- タイトル: もしも私が働くお店を探すなら、ここをチェックします！
- ブログカテゴリ: 求人
- ポイント色: くすみブルーグリーン `#4F7F86`（`blog-page blog-theme-deep-pink blog-theme-dusty-blue-green-4f7f86`）
- 画像: `HP/imgHtml/new_202601/blog/kagoshima-deliveryhealth-blog-job-checkpoints_1.jpg` から `_7.jpg`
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
- ブログカテゴリは「求人」。左CTAは「女の子一覧」、リンク先は `./girls_list.php`。右CTAは「求人情報はコチラ」、リンク先は `./kagoshima-deliveryhealth-blog-privacy-measures.php`。
- 指定リンクは「待機中ってどこで何してる？キャンディの個室待機スペースをご紹介」が `kagoshima-deliveryhealth-blog-private-waiting-room.php`、「男性にはちょっと相談しにくい…そんなときはどうする？」が `kagoshima-deliveryhealth-blog-female-staff.php`、「気づけば何年も在籍！？鹿児島デリヘルキャンディの居心地の良さとは？」が `kagoshima-deliveryhealth-blog-long-term-employment.php`。矢印記号はリンク範囲に含まれない。
- 画像1はTOP画で説明文なし。画像2から7は原稿の指定文の直下で、説明文は各画像コメント。
- 最後の画像指示はパスを `_6.jpg` と重複記載していた。デスクトップには `_1` から `_7` があり、`_6` は話している場面、`_7` は時計とチェックリストのある面接場面だった。
- 作業開始時、ワークスペース内に画像ファイルはなく、デスクトップ側の同名7ファイルが存在した。いずれも JPEG、1000×750。
- 作業開始時、ライブ `main` と `C:\Codex\FSG\Candy` の `main` は `ec64225ff53f1c6543e07b2a33a0c8f0c874bf52` で一致していた。作業ブランチは `main`。未コミットの `Text_hotel_data/画像データ/kagoshimadaiichihotelkamoike_2.jpg` があった。別ブランチ `feature/member-loyalty-mypage` はライブのみ存在し、この作業には使わない。
