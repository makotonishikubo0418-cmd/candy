# ぱっちりお目めブログの作成と公開

- Type: CREATE
- Start Date: 2026-12-18

## 目的

指定原稿の「その目で見つめられたら反則です♡ぱっちりお目めの女の子特集！」を、正式なブログ仕様に従ってローカル作成・検証し、ユーザーが指示した範囲で GitHub 反映と本番公開まで完了する。

## 対象範囲

- 公開URL: `https://www.55810.com/kagoshima-deliveryhealth-blog-big-eyes.php`
- slug: `big-eyes`
- タイトル: その目で見つめられたら反則です♡ぱっちりお目めの女の子特集！
- ブログカテゴリ: 一般
- ポイント色: ローズパープル `#B05B8E`（`blog-page blog-theme-deep-pink blog-theme-rose-purple-b05b8e`）
- 画像: `HP/imgHtml/new_202601/blog/kagoshima-deliveryhealth-blog-big-eyes_1.jpg` から `_5.jpg`
- 公開PHP、source HTML、dataset、`dataset_base.php`、ブログ一覧、TOP最新15件、サイトマップ、生成管理書、共通 `blog.css` の新規テーマ、正式テンプレートの `blog.css` 更新キー
- 作業ディレクトリ: `C:\Codex\FSG\Candy`
- 画像は `C:\Users\OfficeLS\Desktop\Candy\HP\imgHtml\new_202601\blog` の同名5ファイルを公開パスへコピーする。コピー元は削除しない
- 実施範囲: ローカル作成・検証、git add、commit、push、本番公開、公開後確認
- 指定範囲外の既存記事本文、既存記事の `blog.css?v=`、記事別CSS、DB操作、無関係なホテル画像の未コミット変更は対象外

## 完了条件

- 原稿の見出し、本文、絵文字、記号、疑問符、画像、画像説明、指定リンクを変更・欠落させず、固定CTA・JSON-LD・一覧・TOP・サイトマップと一致している
- PCとスマートフォンで記事とTOPブログ欄の表示、画像、余白、改行、CTA、横スクロール、リンクを確認している
- 指示された Git 操作と本番公開を完了し、本番URLで対象ページの公開を確認している
- 対象外の未コミット変更をこの変更に含めていない

## 初期情報

- 原稿は依頼メッセージの原文。著者と日付の指定はない。まいまいは原稿中のスタッフ名である。FAQの指定はない。
- ブログカテゴリは「一般」。左CTAは「女の子一覧」、リンク先は `./girls_list.php`。右CTAは「本日の出勤情報」、リンク先は `./schedule.php`。
- 女の子紹介は原稿のアロ（22歳、`girls.php?no=980`）、ノン（21歳、`girls.php?no=1452`）、ルイ（27歳、`girls.php?no=1383`）、マリナ（21歳、`girls.php?no=760`）。矢印記号はリンク範囲に含まれない。
- 画像1はTOP画で説明文なし。画像2はアロの見出し直下。画像3は「自分のお話で楽しそうに笑ってくれる姿に、ちょっぴり特別な気持ちを抱く男性もいらっしゃるのではないでしょうか？」の直下。画像4はルイの見出し直下。画像5は「普段の笑顔とはまた違った、照れたときの表情も可愛らしいですよね。」の直下。各説明文は原稿の画像コメント。
- 作業開始時、ワークスペース内に画像ファイルはなく、デスクトップ側の同名5ファイルが存在した。
- 作業開始時、ライブ `main` と `C:\Codex\FSG\Candy` の `main` は `bda78854335708b3b83b8287fc5cc773fd51a944` で一致していた。作業ブランチは `main`。未コミットの `Text_hotel_data/画像データ/kagoshimadaiichihotelkamoike_2.jpg` があった。別ブランチ `feature/member-loyalty-mypage` はライブのみ存在し、この作業には使わない。
