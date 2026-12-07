# 面接服装ブログの作成と公開

- Type: CREATE
- Start Date: 2026-12-07

## 目的

指定原稿の「デリヘルの面接は普段着でOK♡ 面接時の服装と身だしなみについて」を、正式なブログ仕様に従ってローカル作成・検証し、ユーザーが指示した範囲で GitHub 反映と本番公開まで完了する。

## 対象範囲

- 公開URL: `https://www.55810.com/kagoshima-deliveryhealth-blog-interview-outfit.php`
- slug: `interview-outfit`
- タイトル: デリヘルの面接は普段着でOK♡ 面接時の服装と身だしなみについて
- ブログカテゴリ: 求人
- ポイント色: くすみブルー `#7895AD`（`blog-theme-deep-pink blog-theme-dusty-blue-7895ad`）
- 画像: `HP/imgHtml/new_202601/blog/kagoshima-deliveryhealth-blog-interview-outfit_1.jpg`（TOP画）、`_2.jpg`（お出かけ用とお家用のスウェットの文の直下）、`_3.jpg`（シンプルなTシャツとデニムの文の直下）、`_4.jpg`（ナチュラルメイクの文の直下）、`_5.jpg`（お仕事帰りのスーツの文の直下）
- 本文リンク: 「面接から初出勤までの流れが気になる方はこちら♡」から `https://www.55810.com/kagoshima-deliveryhealth-blog-trial-entry.php`、「実際に働く時はどんな服装？キャンディの服装や貸衣装についてはこちら♡」から `https://www.55810.com/kagoshima-deliveryhealth-blog-work-clothes.php`
- 公開PHP、source HTML、dataset、`dataset_base.php`、ブログ一覧、TOP最新15件、サイトマップ、生成管理書、`blog.css` テーマ追加、新記事と正式テンプレートの参照 `v`
- 実施範囲（ユーザー指示）: fast-forward pull、ローカル作成・検証、git add・commit・push、本番公開
- 指定範囲外の既存記事本文、既存記事の `blog.css?v=`、記事別CSS、DB操作、作業開始前からあるホテル画像の変更は対象外

## 完了条件

- 原稿の見出し、本文、強調、絵文字、記号、画像、画像説明を変更・欠落させず、固定CTA・JSON-LD・一覧・TOP・サイトマップと一致している
- PCとスマートフォンで記事とTOPブログ欄の表示、画像、余白、改行、CTA、横スクロール、リンクを確認している
- 指示された Git 操作と本番公開を完了し、本番URLで対象ページの公開を確認している
- 対象外の未コミット変更をこの変更に含めていない

## 初期情報

- 原稿は会話内で提示された原文。原稿内に「？」が含まれる。ユーザーの指示は作成・公開であり、疑問符は原稿本文の表現として扱った。著者、日付、女の子紹介カードの指定はない。FAQ はない。
- ブログカテゴリは「求人」。左CTAは「女の子一覧」、リンク先は `./girls_list.php`。右CTAは「求人情報はコチラ」、リンク先は `./kagoshima-deliveryhealth-blog-privacy-measures.php`。
- 画像5点のパスと画像コメントは原稿指定どおり。設置指示コメントと `-` の仕切り線は記事に含めない。
- 既存の dusty-blue は `#7395B5`、dusty-blue-7895b2 は `#7895B2` で、指定の `#7895AD` とは一致しない。`blog-theme-dusty-blue-7895ad` を追加する。
- 作業開始前の `C:\Codex\FSG\Candy` は GitHub の `main` より 280 commit 遅れていた。ユーザーが fast-forward pull を許可したため、`9c105a3ddef8e686d5cdb85e65e15c62bae30a39` へ fast-forward した。競合はなかった。
- 作業開始前から `Text_hotel_data/画像データ/kagoshimadaiichihotelkamoike_2.jpg` が未コミット変更として存在した。SHA-256 は `D15F826805DBAE77F19D5F3CE9BA2FE910F7A5826FC5EAC825B87D5D9B4C545A`。削除・変更・stage をしない。
