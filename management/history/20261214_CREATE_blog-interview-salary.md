# 面接お給料ブログの作成と公開

- Type: CREATE
- Start Date: 2026-12-14

## 目的

指定原稿の「面接でお給料のことばかり聞いたら印象が悪い？お金の話は遠慮しなくていいんです♡」を、正式なブログ仕様に従ってローカル作成・検証し、ユーザーが指示した範囲で GitHub 反映と本番公開まで完了する。

## 対象範囲

- 公開URL: `https://www.55810.com/kagoshima-deliveryhealth-blog-interview-salary.php`
- slug: `interview-salary`
- タイトル: 面接でお給料のことばかり聞いたら印象が悪い？お金の話は遠慮しなくていいんです♡
- ブログカテゴリ: 求人
- ポイント色: キャラメルゴールド `#C58B52`（`blog-page blog-theme-deep-pink blog-theme-caramel-gold-c58b52`）
- 画像: `HP/imgHtml/new_202601/blog/kagoshima-deliveryhealth-blog-interview-salary_1.jpg` から `_6.jpg`
- 公開PHP、source HTML、dataset、`dataset_base.php`、ブログ一覧、TOP最新15件、サイトマップ、生成管理書、共通 `blog.css` の新規テーマ、正式テンプレートの `blog.css` 更新キー
- 作業ディレクトリ: `C:\Codex\Candy`
- 画像は `C:\Users\OfficeLS\Desktop\Candy\HP` からコピーする。コピー元は削除しない
- 実施範囲: ローカル作成・検証、git add、commit、push、本番公開、公開後確認
- 指定範囲外の既存記事本文、既存記事の `blog.css?v=`、記事別CSS、DB操作、既存の削除689件、無関係な未追跡4件は対象外

## 完了条件

- 原稿の見出し、本文、絵文字、記号、疑問符、画像、画像説明、内部リンクを変更・欠落させず、固定CTA・JSON-LD・一覧・TOP・サイトマップと一致している
- PCとスマートフォンで記事とTOPブログ欄の表示、画像、余白、改行、CTA、横スクロール、リンクを確認している
- 指示された Git 操作と本番公開を完了し、本番URLで対象ページの公開を確認している
- 対象外の未コミット変更をこの変更に含めていない

## 初期情報

- 原稿は依頼メッセージの原文。著者、日付、FAQ、女の子紹介の指定はない。まいまいは原稿中のスタッフ名である。
- ブログカテゴリは「求人」。左CTAは「女の子一覧」、リンク先は `./girls_list.php`。右CTAは「求人情報はコチラ」、リンク先は `./kagoshima-deliveryhealth-blog-privacy-measures.php`。
- 本文リンクは「キャンディで働くなら知っておきたい！待機中に使える設備・備品」が `https://www.55810.com/kagoshima-deliveryhealth-blog-waiting-room-facilities.php`、「買ってから始まるプレゼン！？店長とまいまいのお買い物騒動♡」が `https://www.55810.com/kagoshima-deliveryhealth-blog-shopping-presentation.php`、「面接を受けたら必ず働かないといけないと思っている女性へ」が `https://www.55810.com/kagoshima-deliveryhealth-blog-interview-no-obligation.php`。
- 画像6点は作業開始時点で `C:\Codex\Candy` 内になく、デスクトップ側の同じ相対パスに存在した。JPEG、1000×750。設置指示コメントは記事に含めない。
- 既存のキャラメルブラウンは `#A87545`、既存のシャンパンゴールドは `#B68C52` と `#B59A68` であり、指定の `#C58B52` ではない。
- 記事 commit 前のライブ `main` は `3bd84129f80a97ddff1f965550752eeae83ca911`。作業ブランチは `main`。
