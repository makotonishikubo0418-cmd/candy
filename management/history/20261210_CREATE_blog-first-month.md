# 未経験1ヶ月ブログの作成と公開

- Type: CREATE
- Start Date: 2026-12-10

## 目的

指定原稿の「未経験から働き始めて1ヶ月。入店前と入店後で何が変わった？」を、正式なブログ仕様に従ってローカル作成・検証し、ユーザーが指示した範囲で GitHub 反映と本番公開まで完了する。

## 対象範囲

- 公開URL: `https://www.55810.com/kagoshima-deliveryhealth-blog-first-month.php`
- slug: `first-month`
- タイトル: 未経験から働き始めて1ヶ月。入店前と入店後で何が変わった？
- ブログカテゴリ: 求人
- ポイント色: ダスティアプリコット `#D49A82`（`blog-page blog-theme-deep-pink blog-theme-dusty-apricot`）
- 画像: `HP/imgHtml/new_202601/blog/kagoshima-deliveryhealth-blog-first-month_1.jpg` から `_6.jpg`
- 公開PHP、source HTML、dataset、`dataset_base.php`、ブログ一覧、TOP最新15件、サイトマップ、生成管理書、`blog.css` テーマ追加、新記事と正式テンプレートの参照 `v`
- 作業ディレクトリ: `C:\Codex\FSG\Candy`
- 画像は `C:\Users\OfficeLS\Desktop\Candy` からコピーする。コピー元は削除しない
- 実施範囲: ローカル作成・検証、git add・commit・push、本番公開
- `C:\Codex\Candy` は公開元にしない
- 指定範囲外の既存記事本文、既存記事の `blog.css?v=`、記事別CSS、DB操作は対象外

## 完了条件

- 原稿の見出し、本文、強調、絵文字、記号、画像、画像説明、内部リンク3件を変更・欠落させず、固定CTA・JSON-LD・一覧・TOP・サイトマップと一致している
- PCとスマートフォンで記事とTOPブログ欄の表示、画像、余白、改行、CTA、横スクロール、リンクを確認している
- 指示された Git 操作と本番公開を完了し、本番URLで対象ページの公開を確認している
- 対象外の未コミット変更をこの変更に含めていない

## 初期情報

- 原稿は会話内で提示された原文。著者、日付、女の子紹介カード、FAQ の指定はない。
- ブログカテゴリは「求人」。左CTAは「女の子一覧」、リンク先は `./girls_list.php`。右CTAは「求人情報はコチラ」、リンク先は `./kagoshima-deliveryhealth-blog-privacy-measures.php`。
- 画像6点は作業開始時点でリポジトリ内になく、デスクトップ側の同じ相対パスに存在した。設置指示コメントは記事に含めない。
- 既存テーマに `#D49A82` はない。`blog-theme-dusty-apricot` を追加する。
- 公開時点の `origin/main` は `ac61692f367768a0ac56296227e7caaadcfac288` で、作業ツリーは `C:\Codex\FSG\Candy` である。`C:\Codex\Candy` の `HEAD` は祖先 `9c105a3ddef8e686d5cdb85e65e15c62bae30a39` であり、そこから push すると fast-forward にならない。
