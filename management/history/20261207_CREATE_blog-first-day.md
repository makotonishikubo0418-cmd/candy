# 初出勤ブログの作成と公開

- Type: CREATE
- Start Date: 2026-12-07

## 目的

指定原稿の「誰にでもあった初出勤の日。キャンディの女の子たちが振り返るあの日の思い出」求人ブログを、正式なブログ仕様に従ってローカル作成・検証し、ユーザーが指示した範囲で GitHub 反映と本番公開まで完了する。

## 対象範囲

- 公開URL: `https://www.55810.com/kagoshima-deliveryhealth-blog-first-day.php`
- slug: `first-day`
- タイトル: 誰にでもあった初出勤の日。キャンディの女の子たちが振り返るあの日の思い出
- ブログカテゴリ: 求人
- ポイント色: ローズベージュ `#B58A78`（`blog-theme-deep-pink blog-theme-rose-beige-b58a78`）
- 画像: `HP/imgHtml/new_202601/blog/kagoshima-deliveryhealth-blog-first-day_1.jpg`（TOP画）、`_2.jpg`（当日の様子を教えて、の文直下）、`_3.jpg`（お迎えの車の文直下）、`_4.jpg`（話を聞くのも楽しい、の文直下）
- 本文リンク: 「女の子たちの意外な一面が分かる40の質問♡」から `https://www.55810.com/kagoshima-deliveryhealth-blog-40-questions.php`、「面接から初出勤までの流れが気になる方はこちら♡」から `https://www.55810.com/kagoshima-deliveryhealth-blog-trial-entry.php`
- 公開PHP、source HTML、dataset、`dataset_base.php`、ブログ一覧、TOP最新15件、サイトマップ、生成管理書、`blog.css` テーマ追加と参照 `v` 同期
- 実施範囲（ユーザー指示）: ローカル作成・検証、git add・commit・push、本番公開
- 指定範囲外の既存記事本文、記事別CSS、DB操作、作業開始前からある無関係な削除は対象外

## 完了条件

- 原稿の見出し、本文、強調、絵文字、記号、画像、画像説明を変更・欠落させず、固定CTA・JSON-LD・一覧・TOP・サイトマップと一致している
- PCとスマートフォンで記事とTOPブログ欄の表示、画像、余白、改行、CTA、横スクロール、リンクを確認している
- 指示された Git 操作と本番公開を完了し、本番URLで対象ページの公開を確認している
- 対象外の未コミット変更をこの変更に含めていない

## 初期情報

- 原稿は会話内で提示された原文。原稿内に「？」が含まれる。ユーザーの指示は作成・公開であり、疑問符は原稿本文の表現として扱った。著者、日付、女の子紹介カードの指定はない。登場するのは K・N・R・M の匿名エピソード。FAQ はない。
- ブログカテゴリは「求人」。右CTAは「求人情報はコチラ」、リンク先は `./kagoshima-deliveryhealth-blog-privacy-measures.php`。左CTAは「女の子一覧」、リンク先は `./girls_list.php`。
- 画像4点のパスと画像コメントは原稿指定どおり。設置指示コメントと `-` の仕切り線は記事に含めない。
- 既存 `blog-theme-rose-beige` は `#C58F96` のため変更せず、`#B58A78` 用に `blog-theme-rose-beige-b58a78` を追加した。
- ユーザー指定パス `C:\Codex\FSG\Candy\management\specs\BLOG_CREATION.md` は 2026-10-14 版で、ポイント色とブログカテゴリの欄がない。作業リポジトリ `C:\Codex\Candy` の同書は 2026-11-05 版で、依頼の指定欄と一致する。公開対象サイトとリンク先 `40-questions`、`trial-entry` は `C:\Codex\Candy` にある。作業は `C:\Codex\Candy` で行った。
- 作業開始時点で、本件と無関係の削除と未追跡ファイルが作業ツリーに存在した。
