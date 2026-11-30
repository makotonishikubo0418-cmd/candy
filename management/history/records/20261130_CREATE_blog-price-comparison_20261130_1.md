# ローカル作成と表示検証

- History: [`20261130_CREATE_blog-price-comparison.md`](../20261130_CREATE_blog-price-comparison.md)
- Record Date: 2026-11-30
- Sequence: 1
- Status: In Progress

## 記録

### 確認済み事実

- slug `price-comparison` の既存同名公開ファイルはなかった。
- 公開PHP、source HTML、dataset、`dataset_base.php`、ブログ一覧末尾登録、TOP最新15件、サイトマップ、生成管理書を同期した。
- 既存共通テーマ `blog-theme-antique-gold` を使用した。実表示の `--blog-accent` は既存CSS値 `#a27b43`（指定HEX `#A68B5B` とは異なる既存値）。
- `candy-site-state.cmd check --target price-comparison` は `CHECK=OK`、対象ページは `structure=COMPLETE seo=OK images=OK list=1 sitemap=1`。
- ローカル HTTP（`127.0.0.1:55812`）で記事PC（1280）・SP（390）とTOPブログ欄を実表示確認し、画像3点は `naturalWidth/Height=1000x750`、横スクロールなし、一般CTA（女の子一覧 / 本日の出勤情報）、`./system.php` リンク、TOP末尾リンク（15件、最終が本件）を確認した。

### 決定

- FAQPage / 著者 / 日付は原稿にないため JSON-LD に含めない。
- 記事別CSSは作成せず、既存 `blog.css` の `blog-theme-antique-gold` を流用する。

### 対応

- 正式テンプレート構造で記事HTMLを作成し、関連記事は決定論的選定結果を配置した。

### 結果

- ローカル作成・検証は完了。GitHub反映と本番公開は未実施。

## 現在

- Remaining Work: 許可済みの git add・commit・push と本番公開確認
- Next Action: 対象ファイルのみを commit / push し、本番URLを確認する
