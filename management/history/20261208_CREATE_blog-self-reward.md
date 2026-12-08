# 自分へのご褒美ブログの作成と公開

- Type: CREATE
- Start Date: 2026-12-08

## 目的

指定原稿の「自分へのご褒美も立派な働くモチベーション♡ キャンディで初めてのお給料、何を買った？」を、正式なブログ仕様に従ってローカル作成・検証し、ユーザーが指示した範囲で GitHub 反映と本番公開まで完了する。

## 対象範囲

- 公開URL: `https://www.55810.com/kagoshima-deliveryhealth-blog-self-reward.php`
- slug: `self-reward`
- タイトル: 自分へのご褒美も立派な働くモチベーション♡ キャンディで初めてのお給料、何を買った？
- ブログカテゴリ: 求人
- ポイント色: ローズピンク `#D88FA3`（`blog-theme-deep-pink blog-theme-rose-pink-d88fa3`）
- 画像: `HP/imgHtml/new_202601/blog/kagoshima-deliveryhealth-blog-self-reward_1.jpg`（TOP画）、`_2.jpg`（「1人目の女の子が購入したのは、なんとホールケーキ🎂」の直下）、`_3.jpg`（「そして、2人目の女の子が購入したのは、ルイ・ヴィトンのバッグ👜」の直下）、`_4.jpg`（「続いて3人目の女の子は、コンビニでお菓子を爆買い🍫」の直下）、`_5.jpg`（「「可愛い〜♡」なんて言いながら、店員さんに気づかれないようにこそっと確認（笑）」の直下）
- 本文リンク: 「現役女性たちの初出勤の思い出はこちら♡」から `./kagoshima-deliveryhealth-blog-first-day.php`、「ダブルワークについて詳しくはこちら」から `./kagoshima-deliveryhealth-blog-double-work.php`、「キャンディの待機環境についてはこちら」から `./kagoshima-deliveryhealth-blog-private-waiting-room.php`。各リンク直前の 👉 はリンク外
- 公開PHP、source HTML、dataset、`dataset_base.php`、ブログ一覧、TOP最新15件、サイトマップ、生成管理書、`blog.css` テーマ追加、新記事と正式テンプレートの参照 `v`
- 作業ディレクトリ: `C:\Codex\FSG\Candy`
- 画像は `C:\Users\OfficeLS\Desktop\Candy` からコピーする。コピー元は削除せず、既存ファイルは上書きしない
- 実施範囲（ユーザー指示）: ローカル作成・検証、今回の記事に関連するファイルのみの git add・commit・push、本番公開、公開後の動作確認
- `C:\Codex\Candy` と `C:\Users\OfficeLS\Desktop\Candy` は変更しない
- 指定範囲外の既存記事本文、既存記事の `blog.css?v=`、記事別CSS、DB操作、作業開始前からあるホテル画像の変更は対象外

## 完了条件

- 原稿の見出し、本文、強調、絵文字、記号、画像、画像説明を変更・欠落させず、固定CTA・JSON-LD・一覧・TOP・サイトマップと一致している
- PCとスマートフォンで記事とTOPブログ欄の表示、画像、余白、改行、CTA、横スクロール、リンクを確認している
- 指示された Git 操作と本番公開を完了し、本番URLで対象ページの公開を確認している
- 対象外の未コミット変更と、他の2つの Candy ディレクトリをこの変更に含めていない

## 初期情報

- 原稿は会話内で提示された原文。著者、日付、女の子紹介カードの指定はない。FAQ はない。
- ブログカテゴリは「求人」。左CTAは「女の子一覧」、リンク先は `./girls_list.php`。右CTAは「求人情報はコチラ」、リンク先は `./kagoshima-deliveryhealth-blog-privacy-measures.php`。
- 画像5点は作業開始時点で `C:\Codex\FSG\Candy` にはなく、デスクトップ側の同じ相対パスに存在した。設置指示コメントは記事に含めない。
- 既存のローズピンク系テーマは指定の `#D88FA3` と一致しない。`blog-theme-rose-pink-d88fa3` を追加する。
- 作業開始前から `Text_hotel_data/画像データ/kagoshimadaiichihotelkamoike_2.jpg` が未コミット変更として存在した。削除・変更・stage をしない。
