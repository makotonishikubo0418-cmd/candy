# 店長の病院騒動ブログの作成と公開

- Type: CREATE
- Start Date: 2026-12-18

## 目的

指定原稿の「「俺、死ぬかもしれない」突然始まった店長の大騒動！！」を、正式なブログ仕様に従ってローカル作成・検証し、ユーザーが指示した範囲で GitHub 反映と本番公開まで完了する。

## 対象範囲

- 公開URL: `https://www.55810.com/kagoshima-deliveryhealth-blog-manager-hospital.php`
- slug: `manager-hospital`
- タイトル: 「俺、死ぬかもしれない」突然始まった店長の大騒動！！
- ブログカテゴリ: 一般
- ポイント色: オレンジ `#E58A3C`（`blog-page blog-theme-deep-pink blog-theme-orange-e58a3c`）
- 画像: `HP/imgHtml/new_202601/blog/kagoshima-deliveryhealth-blog-manager-hospital_1.jpg` から `_6.jpg`
- 公開PHP、source HTML、dataset、`dataset_base.php`、ブログ一覧、TOP最新15件、サイトマップ、生成管理書、共通 `blog.css` の新規テーマ、正式テンプレートの `blog.css` 更新キー
- 作業ディレクトリ: `C:\Codex\FSG\Candy`
- 画像は `C:\Users\OfficeLS\Desktop\Candy\HP\imgHtml\new_202601\blog` の `manager-hospital_1.jpg` から `_6.jpg` を、指定の公開ファイル名へコピーする。コピー元は削除しない
- 実施範囲: ローカル作成・検証、git add、commit、push、本番公開、公開後確認
- 指定範囲外の既存記事本文、既存記事の `blog.css?v=`、記事別CSS、DB操作、無関係なホテル画像の未コミット変更は対象外

## 完了条件

- 原稿の見出し、本文、絵文字、記号、疑問符、画像、画像説明、指定リンクを変更・欠落させず、固定CTA・JSON-LD・一覧・TOP・サイトマップと一致している
- PCとスマートフォンで記事とTOPブログ欄の表示、画像、余白、改行、CTA、横スクロール、リンクを確認している
- 指示された Git 操作と本番公開を完了し、本番URLで対象ページの公開を確認している
- 対象外の未コミット変更をこの変更に含めていない

## 初期情報

- 原稿は依頼メッセージの原文。著者、日付、FAQ、名前付き女の子紹介の指定はない。まいまいは原稿中のスタッフ名である。
- ブログカテゴリは「一般」。左CTAは「女の子一覧」、リンク先は `./girls_list.php`。右CTAは「本日の出勤情報」、リンク先は `./schedule.php`。
- 本文リンクは「買ってから始まるプレゼン！？店長とまいまいのお買い物騒動♡」が `https://www.55810.com/kagoshima-deliveryhealth-blog-shopping-presentation.php`。矢印記号はリンク範囲に含まれない。
- 画像1はTOP画で説明文なし。画像2は「えっ！？もう行ったの！？😳」の直下。画像3は「私、いつの間に秘書になったのでしょうか！？🤣（笑）」の直下。画像4は「一体、何に納得したのでしょうか！？🤣（笑）」の直下。画像5は「そのベストを着た店長は、「これくらい全然余裕だ！」と言わんばかりに、私たちスタッフの前でわざわざ走ってみせたんです。」の直下。画像6は「移動する私の後ろをついてきては、ひたすら喋り続けております。」の直下。各説明文は原稿の画像コメント。
- 既存の `blog-theme-warm-orange` は `#E58A45` であり、指定の `#E58A3C` ではない。
- 作業開始時、ライブ `main` と `C:\Codex\FSG\Candy` の `main` は `c80cd972b5b41196dcef1730e296715367cd7f8f` で一致していた。作業ブランチは `main`。未コミットの `Text_hotel_data/画像データ/kagoshimadaiichihotelkamoike_2.jpg` があった。別ブランチ `feature/member-loyalty-mypage` はライブのみ存在し、この作業には使わない。
