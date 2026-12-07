# 体臭・口臭ブログの作成と公開

- Type: CREATE
- Start Date: 2026-12-07

## 目的

指定原稿の「男性の体臭・口臭って気になる？女性の本音と今すぐできるニオイ対策♡」を、正式なブログ仕様に従ってローカル作成・検証し、ユーザーが指示した範囲で GitHub 反映と本番公開まで完了する。

## 対象範囲

- 公開URL: `https://www.55810.com/kagoshima-deliveryhealth-blog-body-odor-bad-breath.php`
- slug: `body-odor-bad-breath`
- タイトル: 男性の体臭・口臭って気になる？女性の本音と今すぐできるニオイ対策♡
- ブログカテゴリ: 一般
- ポイント色: くすみブルー `#5B9DB5`（`blog-theme-deep-pink blog-theme-dusty-blue-5b9db5`）
- 画像: `HP/imgHtml/new_202601/blog/kagoshima-deliveryhealth-blog-body-odor-bad-breath_1.jpg`（TOP画）、`_2.jpg`（「男性のニオイって女性は気になるの？」の直下）、`_3.jpg`（「せっかく洗濯したのに、もう一度洗濯機行きです（笑）」の直下）、`_4.jpg`（香水のつけ方の文の直下）、`_5.jpg`（「ちょっとしたことで変わる！？ニオイ対策♡」の直下）
- 本文リンク: 「ニオイ以外にも気になるポイントが！？女性が初対面で見ているところとは♡」から `./kagoshima-deliveryhealth-blog-first-impression.php`（直前の 👉 はリンク外）、「👉 ちょっとしたひと言も嬉しいもの♡ 女性が喜ぶ男性の言葉とは？」から `./kagoshima-deliveryhealth-blog-words-that-make-women-happy.php`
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
- ブログカテゴリは「一般」。左CTAは「女の子一覧」、リンク先は `./girls_list.php`。右CTAは「本日の出勤情報」、リンク先は `./schedule.php`。
- 画像5点は作業開始時点で `C:\Codex\FSG\Candy` にはなく、デスクトップ側の同じ相対パスに存在した。設置指示コメントは記事に含めない。
- 既存の dusty-blue 系テーマは指定の `#5B9DB5` と一致しない。`blog-theme-dusty-blue-5b9db5` を追加する。
- ユーザーは今後の正規作業ディレクトリを `C:\Codex\FSG\Candy` に統一するよう指示した。
- 作業開始前から `Text_hotel_data/画像データ/kagoshimadaiichihotelkamoike_2.jpg` が未コミット変更として存在した。削除・変更・stage をしない。
