# 口コミの書き方ブログの作成と公開

- Type: CREATE
- Start Date: 2026-12-16

## 目的

指定原稿の「口コミって何を書けばいいの？文章が苦手な男性へ♡」を、正式なブログ仕様に従ってローカル作成・検証し、ユーザーが指示した範囲で GitHub 反映と本番公開まで完了する。

## 対象範囲

- 公開URL: `https://www.55810.com/kagoshima-deliveryhealth-blog-review-writing.php`
- slug: `review-writing`
- タイトル: 口コミって何を書けばいいの？文章が苦手な男性へ♡
- ブログカテゴリ: 一般
- ポイント色: くすみブルー `#648EAA`（`blog-page blog-theme-deep-pink blog-theme-dusty-blue-648eaa`）
- 画像: `HP/imgHtml/new_202601/blog/kagoshima-deliveryhealth-blog-review-writing_1.jpg` から `_5.jpg`
- 公開PHP、source HTML、dataset、`dataset_base.php`、ブログ一覧、TOP最新15件、サイトマップ、生成管理書、共通 `blog.css` の新規テーマ、正式テンプレートの `blog.css` 更新キー
- 作業ディレクトリ: `C:\Codex\FSG\Candy`
- 画像は `C:\Users\OfficeLS\Desktop\Candy\HP` からコピーする。コピー元は削除しない
- 実施範囲: ローカル作成・検証、git add、commit、push、本番公開、公開後確認
- 指定範囲外の既存記事本文、既存記事の `blog.css?v=`、記事別CSS、DB操作、無関係なホテル画像の未コミット変更は対象外

## 完了条件

- 原稿の見出し、本文、絵文字、記号、疑問符、画像、画像説明、内部リンクを変更・欠落させず、固定CTA・JSON-LD・一覧・TOP・サイトマップと一致している
- PCとスマートフォンで記事とTOPブログ欄の表示、画像、余白、改行、CTA、横スクロール、リンクを確認している
- 指示された Git 操作と本番公開を完了し、本番URLで対象ページの公開を確認している
- 対象外の未コミット変更をこの変更に含めていない

## 初期情報

- 原稿は依頼メッセージの原文。著者、日付、FAQ、女の子紹介カードの指定はない。まいまいは原稿中のスタッフ名である。Aちゃん、Bちゃん、Cちゃんは原稿中の匿名回答であり、女の子台帳の公開レコードではない。
- ブログカテゴリは「一般」。左CTAは「女の子一覧」、リンク先は `./girls_list.php`。右CTAは「本日の出勤情報」、リンク先は `./schedule.php`。
- 本文リンクは「女の子を選ぶ際の口コミの参考にし方についても、こちらの記事でご紹介しております♡」が `https://www.55810.com/kagoshima-deliveryhealth-blog-girl-choice.php`。
- 画像5点は作業開始時点で `C:\Codex\FSG\Candy` 内になく、デスクトップ側の同じ相対パスに存在した。JPEG、1000×750。設置指示コメントは記事に含めない。
- 既存のくすみブルーは `#7895AD` と `#5B9DB5` であり、指定の `#648EAA` ではない。
- 作業開始時のローカル `main` は `3bd84129f80a97ddff1f965550752eeae83ca911`、ライブ `main` は `6737a5cb294f5fb4694bb445c1325e21221ccdcf`。ローカルに独自コミットはなく、編集前に `origin/main` へ fast-forward した。作業ブランチは `main`。
