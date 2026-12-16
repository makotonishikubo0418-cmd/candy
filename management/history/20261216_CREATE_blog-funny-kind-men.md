# 面白い男性と優しい男性ブログの作成と公開

- Type: CREATE
- Start Date: 2026-12-16

## 目的

指定原稿の「面白い男性と優しい男性、どっちが魅力的？女性目線でそれぞれの魅力を語ります♡」を、正式なブログ仕様に従ってローカル作成・検証し、ユーザーが指示した範囲で GitHub 反映と本番公開まで完了する。

## 対象範囲

- 公開URL: `https://www.55810.com/kagoshima-deliveryhealth-blog-funny-kind-men.php`
- slug: `funny-kind-men`
- タイトル: 面白い男性と優しい男性、どっちが魅力的？女性目線でそれぞれの魅力を語ります♡
- ブログカテゴリ: 一般
- ポイント色: コーラルオレンジ `#C76B55`（`blog-page blog-theme-deep-pink blog-theme-coral-orange-c76b55`）
- 画像: `HP/imgHtml/new_202601/blog/kagoshima-deliveryhealth-blog-funny-kind-men_1.jpg` から `_5.jpg`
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

- 原稿は依頼メッセージの原文。著者、日付、FAQ、名前付き女の子紹介の指定はない。まいまいは原稿中のスタッフ名である。女の子5人の回答は匿名の本文であり、女の子紹介カードは作らない。
- ブログカテゴリは「一般」。左CTAは「女の子一覧」、リンク先は `./girls_list.php`。右CTAは「本日の出勤情報」、リンク先は `./schedule.php`。
- 本文リンクは「初対面の女性との会話で避けたいNG話題5選」が `https://www.55810.com/kagoshima-deliveryhealth-blog-ng-conversation.php`、「女性が思わず嬉しくなる男性のひと言♡ キャンディの女の子の本音とは？」が `https://www.55810.com/kagoshima-deliveryhealth-blog-words-that-make-women-happy.php`。矢印記号はリンク範囲に含まれない。
- 画像1はTOP画で説明文なし。画像2は「もちろん、どれも面白い男性の特徴ですよね♡」の直下で、説明文は「楽しい時間って、どうしてこんなにも早く過ぎてしまうのでしょうね🤭♡」。画像3は「こちらから何かをお願いしたわけでもないのに、自然と気遣ってくれる姿にキュンとしてしまうことも🤭♡」の直下で、説明文は「何も言わずにスッと車道側を歩いてくださる男性、素敵です♡」。画像4は「なんだか可愛らしい回答に、私までほっこりしてしまいました🤭」の直下で、説明文は「譲っていただく前に「これ、食べる？」と聞いてしまいそうな私です🤣（笑）」。画像5は「完全に私のわがままに合わせてくださる男性ですね🤣（笑）」の直下で、説明文は「「あれ取って♡」の一言で済ませてしまう私です🤣」。
- デスクトップ上の元ファイルは `♡00.jpg`、`♡01.jpg`、`♡03.jpg`、`♡04.jpg`、`♡05.jpg` の5点。`02` はない。公開名は内容と設置位置に合わせて `_1` から `_5` へ対応させる。
- 既存の `blog-theme-coral-orange` は `#E58B73` であり、指定の `#C76B55` ではない。
- 作業開始時、ライブ `main` と `C:\Codex\FSG\Candy` の `main` は `fee4c29c466f55f0ac1b93cc8676e427877b38de` で一致していた。作業ブランチは `main`。未コミットの `Text_hotel_data/画像データ/kagoshimadaiichihotelkamoike_2.jpg` があった。
