# 香水ブログの作成と公開

- Type: CREATE
- Start Date: 2026-12-11

## 目的

指定原稿の「香水はあり？なし？女性が思わずキュンとする男性の香りとは♡」を、正式なブログ仕様に従ってローカル作成・検証し、ユーザーが指示した範囲で GitHub 反映と本番公開まで完了する。

## 対象範囲

- 公開URL: `https://www.55810.com/kagoshima-deliveryhealth-blog-perfume.php`
- slug: `perfume`
- タイトル: 香水はあり？なし？女性が思わずキュンとする男性の香りとは♡
- ブログカテゴリ: 一般
- ポイント色: ダスティパープル `#9B7BAE`（`blog-page blog-theme-deep-pink blog-theme-dusty-purple-9b7bae`）
- 画像: `HP/imgHtml/new_202601/blog/kagoshima-deliveryhealth-blog-perfume_1.jpg` から `_6.jpg`
- 公開PHP、source HTML、dataset、`dataset_base.php`、ブログ一覧、TOP最新15件、サイトマップ、生成管理書、`blog.css` テーマ追加、新記事と正式テンプレートの参照 `v`
- 作業ディレクトリ: `C:\Codex\FSG\Candy`
- 画像は `C:\Users\OfficeLS\Desktop\Candy` からコピーする。コピー元は削除しない
- 実施範囲: ローカル作成・検証、git add・commit・push、本番公開
- `C:\Codex\Candy` は公開元にしない
- 指定範囲外の既存記事本文、既存記事の `blog.css?v=`、記事別CSS、DB操作は対象外

## 完了条件

- 原稿の見出し、本文、強調、絵文字、記号、疑問符、画像、画像説明、内部リンクを変更・欠落させず、固定CTA・JSON-LD・一覧・TOP・サイトマップと一致している
- PCとスマートフォンで記事とTOPブログ欄の表示、画像、余白、改行、CTA、横スクロール、リンクを確認している
- 指示された Git 操作と本番公開を完了し、本番URLで対象ページの公開を確認している
- 対象外の未コミット変更をこの変更に含めていない

## 初期情報

- 原稿は会話内で提示された原文。著者、日付、女の子紹介カード、FAQ の指定はない。
- ブログカテゴリは「一般」。左CTAは「女の子一覧」、リンク先は `./girls_list.php`。右CTAは「本日の出勤情報」、リンク先は `./schedule.php`。
- 画像6点は作業開始時点でリポジトリ内になく、デスクトップ側の同じ相対パスに存在した。設置指示コメントは記事に含めない。
- 既存の `blog-theme-dusty-purple` は `#754B91` であり、指定の `#9B7BAE` ではない。`blog-theme-dusty-purple-9b7bae` を追加する。
- ライブ GitHub の `main` は `d54ddae87a31e7390e31ee830098698134cc7926` で、作業ツリー `C:\Codex\FSG\Candy` の HEAD と一致した。`C:\Codex\Candy` の HEAD は `9c105a3ddef8e686d5cdb85e65e15c62bae30a39` で一致せず、ブログ対象ファイルに未コミット差分がある。
