# 初めて電話する方へブログの作成と公開

- Type: CREATE
- Start Date: 2026-12-09

## 目的

指定原稿の「鹿児島デリヘルキャンディに初めて電話する方へ♡ 気になる疑問や不安を解消！」を、正式なブログ仕様に従ってローカル作成・検証し、ユーザーが指示した範囲で GitHub 反映と本番公開まで完了する。

## 対象範囲

- 公開URL: `https://www.55810.com/kagoshima-deliveryhealth-blog-first-phone-call.php`
- slug: `first-phone-call`
- タイトル: 鹿児島デリヘルキャンディに初めて電話する方へ♡ 気になる疑問や不安を解消！
- ブログカテゴリ: 一般
- ポイント色: ミントグリーン `#5B9B91`（`blog-theme-deep-pink blog-theme-mint-green-5b9b91`）
- 画像: `HP/imgHtml/new_202601/blog/kagoshima-deliveryhealth-blog-first-phone-call_1.jpg` から `_5.jpg`
- 本文リンク: 「はじめてのデリヘル！女の子の選び方」から `https://www.55810.com/kagoshima-deliveryhealth-blog-girl-choice.php`、「女の子に接客を求めるなら、キャンディスタッフも接客のプロであるべき！」から `https://www.55810.com/kagoshima-deliveryhealth-blog-staff-training.php`
- 公開PHP、source HTML、dataset、`dataset_base.php`、ブログ一覧、TOP最新15件、サイトマップ、生成管理書、`blog.css` テーマ追加、新記事と正式テンプレートの参照 `v`
- 作業ディレクトリ: `C:\Codex\FSG\Candy`
- 画像は `C:\Users\OfficeLS\Desktop\Candy` からコピーする。コピー元は削除せず、既存ファイルは上書きしない
- 実施範囲: ローカル作成・検証、git add・commit・push、本番公開
- `C:\Codex\Candy` は変更しない
- 指定範囲外の既存記事本文、既存記事の `blog.css?v=`、記事別CSS、DB操作、作業開始前からあるホテル画像の変更は対象外

## 完了条件

- 原稿の見出し、本文、強調、絵文字、記号、画像、画像説明を変更・欠落させず、固定CTA・JSON-LD・一覧・TOP・サイトマップと一致している
- PCとスマートフォンで記事とTOPブログ欄の表示、画像、余白、改行、CTA、横スクロール、リンクを確認している
- 指示された Git 操作と本番公開を完了し、本番URLで対象ページの公開を確認している
- 対象外の未コミット変更をこの変更に含めていない

## 初期情報

- 原稿は会話内で提示された原文。著者、日付、女の子紹介カード、FAQ の指定はない。
- ブログカテゴリは「一般」。左CTAは「女の子一覧」、リンク先は `./girls_list.php`。右CTAは「本日の出勤情報」、リンク先は `./schedule.php`。
- 画像5点は作業開始時点で `C:\Codex\FSG\Candy` にはなく、デスクトップ側の同じ相対パスに存在した。設置指示コメントは記事に含めない。
- 既存テーマに `#5B9B91` はない。`blog-theme-mint-green-5b9b91` を追加する。
- 作業開始前から `Text_hotel_data/画像データ/kagoshimadaiichihotelkamoike_2.jpg` が未コミット変更として存在した。削除・変更・stage をしない。
