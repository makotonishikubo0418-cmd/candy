# 面接お給料ブログの作成と公開 経過記録 20261214_1

- History: [`20261214_CREATE_blog-interview-salary.md`](../20261214_CREATE_blog-interview-salary.md)
- Record Date: 2026-12-14
- Sequence: 1
- Status: Completed

## 記録

### 確認済み事実

- `C:\Codex\Candy` の `main` へ `95c0b8b1ce0d8d1dcae5802445014dd2e3eb9cb9` を commit し、`3bd84129f..95c0b8b1c` を `origin/main` へ push した。ライブ `main` は `95c0b8b1ce0d8d1dcae5802445014dd2e3eb9cb9` と一致した。
- 指定色 `#C58B52` は既存テーマになかった。`blog.css` に `blog-theme-caramel-gold-c58b52` を追加し、更新キー `e2178ca0` を本記事と正式テンプレートへ設定した。既存記事の `blog.css?v=` は commit していない。記事別CSSは作成していない。
- 画像6点はデスクトップの同じ相対パスからコピーし、コピー元は削除していない。JPEG、1000×750。
- commit 前の `candy-site-state check --target interview-salary` は `CHECK=OK`、`structure=COMPLETE`、`seo=OK`、`images=OK`、`list=1`、`sitemap=1`、`issues=NONE`。最終のサイトマップ差分は本記事の URL 追加のみで、`lastmod` は `2026-12-14`。
- GitHub Actions の CANDY Production Deploy run `49243652236` は `95c0b8b1ce0d8d1dcae5802445014dd2e3eb9cb9` に対して `completed` / `success`。URL は `https://github.com/makotonishikubo0418-cmd/candy/actions/runs/49243652236`。deploy job は success、preview は skipped。PHP lint、plan token、本番入口契約の各 step は success。
- 本番 `https://www.55810.com/kagoshima-deliveryhealth-blog-interview-salary.php` は HTTP 200。`blog-theme-caramel-gold-c58b52`、`robots` は `index`、求人CTAがある。FAQPage、author、datePublished はない。JSON-LD は2件。H1 は1件。見出しは scene1 から scene5。
- 画像6点は HTTP 200、JPEG。バイト列の SHA-256 は commit した JPEG と一致する。本番表示の `--blog-accent` は `#C58B52`。実寸は1000×750。
- 本番表示は幅1920（clientWidth 1910）と幅390で横スクロールなし。幅1910のCTAは同じ行で横並び（各362×60）。幅390でも2つのボタンが同じ行（各147×56）。ヒーロー画像の表示幅は390で390。
- 右CTA「求人情報はコチラ」を押すと `https://www.55810.com/kagoshima-deliveryhealth-blog-privacy-measures.php` が開く。タイトルは「「働きたいけど身バレが不安…」鹿児島デリヘルキャンディの身バレ対策をご紹介！」。
- 本番トップは HTTP 200。年齢確認の「ENTER 18歳以上の方」を通過したあと、幅1910と幅390でスタッフブログ欄は15件、先頭が身長140cm台、末尾が本記事、`ブログ一覧はコチラ` は枠の外、横スクロールなし。枠幅は1910で1050、幅390で390。`blog.php` は HTTP 200で本記事がある。サイトマップの本記事 `lastmod` は `2026-12-14`。
- 本文リンクは `waiting-room-facilities`、`shopping-presentation`、`interview-no-obligation`。関連記事はブログ3件（`shiroutogirl`、`poccharigirl`、`slendergirl`）とエリア3件（`kinkocho`、`jiyugaoka`、`kasugacho`）。
- ローカルの `php -l` は PHP が見つからず未実施。本番 deploy job の PHP lint step の成功が、その実行の事前検査通過の証拠である。
- 既存の削除689件と無関係な未追跡4件は commit していない。生成予定一覧には、作業ツリーに残っている未追跡 `Text_blog_data/cosplay.txt` の1行が site-state の走査で入った。その原文ファイル自体は commit していない。

### 決定

- 求人カテゴリの固定CTAは、左が「女の子一覧」、右が「求人情報はコチラ」。誘導文は「女の子一覧と求人情報も、こちらからご覧ください。」
- 著者と公開日は原稿にないため JSON-LD に入れない。FAQ と女の子紹介カードは置かない。
- `#C58B52` は既存のキャラメルブラウン `#A87545` およびシャンパンゴールド `#B68C52`、`#B59A68` と別テーマにする。既存記事の CSS 更新キーは、今回の記事に必要なファイル以外を変えない指示に合わせ、更新しない。

### 結果

- 記事の公開と、本番URL・トップ・ブログ一覧・サイトマップの確認が完了した。

## 現在

- Remaining Work: None
- Next Action: None
