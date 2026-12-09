# しつこいお客様への対応ブログの作成と公開

- Type: CREATE
- Start Date: 2026-12-09

## 目的

指定原稿の「デリヘルで働きたいけど、しつこいお客様がいたらどうしよう？」を、正式なブログ仕様に従ってローカル作成・検証し、ユーザーが指示した範囲で GitHub 反映と本番公開まで完了する。

## 対象範囲

- 公開URL: `https://www.55810.com/kagoshima-deliveryhealth-blog-persistent-customer.php`
- slug: `persistent-customer`
- タイトル: デリヘルで働きたいけど、しつこいお客様がいたらどうしよう？
- ブログカテゴリ: 求人
- ポイント色: くすみローズピンク `#C56C88`（`blog-theme-deep-pink blog-theme-muted-rose-pink-c56c88`）
- 画像: `HP/imgHtml/new_202601/blog/kagoshima-deliveryhealth-blog-persistent-customer_1.jpg` から `_5.jpg`
- 本文リンク: 「デリヘルで嫌なお客様に当たったら？鹿児島キャンディの安心サポートを紹介！」から `./kagoshima-deliveryhealth-blog-peaceofmindsupport.php`、「面接を受けたら必ず働かないといけないと思っている女性へ」から `./kagoshima-deliveryhealth-blog-interview-no-obligation.php`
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
- ブログカテゴリは「求人」。左CTAは「女の子一覧」、リンク先は `./girls_list.php`。右CTAは「求人情報はコチラ」、リンク先は `./kagoshima-deliveryhealth-blog-privacy-measures.php`。
- 画像5点は作業開始時点で `C:\Codex\FSG\Candy` にはなく、デスクトップ側の同じ相対パスに存在した。設置指示コメントは記事に含めない。
- 既存テーマに `#C56C88` はない。`blog-theme-muted-rose-pink-c56c88` を追加する。
- 作業開始前から `Text_hotel_data/画像データ/kagoshimadaiichihotelkamoike_2.jpg` が未コミット変更として存在した。削除・変更・stage をしない。
