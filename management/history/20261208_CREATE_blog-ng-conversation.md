# 初対面NG話題ブログの作成と公開

- Type: CREATE
- Start Date: 2026-12-08

## 目的

指定原稿の「悪気はなくても要注意！？初対面の女性との会話で避けたいNG話題5選♡」を、正式なブログ仕様に従ってローカル作成・検証し、ユーザーが指示した範囲で GitHub 反映と本番公開まで完了する。

## 対象範囲

- 公開URL: `https://www.55810.com/kagoshima-deliveryhealth-blog-ng-conversation.php`
- slug: `ng-conversation`
- タイトル: 悪気はなくても要注意！？初対面の女性との会話で避けたいNG話題5選♡
- ブログカテゴリ: 一般
- ポイント色: くすみオレンジ `#D98A50`（`blog-theme-deep-pink blog-theme-dusty-orange-d98a50`）
- 画像: `HP/imgHtml/new_202601/blog/kagoshima-deliveryhealth-blog-ng-conversation_1.jpg`（TOP画）、`_2.jpg`（「なんて思っちゃいます🤣（笑）」の直下）、`_3.jpg`（「自分が聞かれて嫌なことは、相手も聞かれたくないことなのかもしれません🥰」の直下）、`_4.jpg`（「おっと！今回も心の声が漏れてしまいました🤣（笑）」の直下）、`_5.jpg`（「なんて思っちゃいます。」の直下）、`_6.jpg`（「失礼いたしました🤣（笑）」の直下）
- 本文リンク: 「女性が思わず嬉しくなる男性のひと言とは？♡」から `./kagoshima-deliveryhealth-blog-words-that-make-women-happy.php`、「喋って、笑って「もう時間！？」キャンディの会話が楽しい女の子3人♡」から `./kagoshima-deliveryhealth-blog-fun-conversation.php`。各リンク直前の 👉 はリンク外
- 公開PHP、source HTML、dataset、`dataset_base.php`、ブログ一覧、TOP最新15件、サイトマップ、生成管理書、`blog.css` テーマ追加、新記事と正式テンプレートの参照 `v`
- 作業ディレクトリ: `C:\Codex\FSG\Candy`
- 画像は `C:\Users\OfficeLS\Desktop\Candy` からコピーする。コピー元は削除せず、既存ファイルは上書きしない
- 実施範囲（ユーザー指示）: ローカル作成・検証、git add・commit・push、本番公開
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
- 画像6点は作業開始時点で `C:\Codex\FSG\Candy` にはなく、デスクトップ側の同じ相対パスに存在した。設置指示コメントは記事に含めない。
- 既存テーマに `#D98A50` はない。`blog-theme-dusty-orange-d98a50` を追加する。
- 作業開始前から `Text_hotel_data/画像データ/kagoshimadaiichihotelkamoike_2.jpg` が未コミット変更として存在した。削除・変更・stage をしない。
