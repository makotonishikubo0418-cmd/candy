# プロフィール写真ブログ作成開始

- History: [`20261201_CREATE_blog-profile-photo.md`](../20261201_CREATE_blog-profile-photo.md)
- Record Date: 2026-12-01
- Sequence: 1
- Status: In Progress

## 記録

### 確認済み事実

- 公開URL・タイトル・カテゴリ求人・ポイント色 `#9575B5`・画像4点・内部リンク2件が指定された。
- 同一slugの既存公開ファイルはなく、指定画像は未追跡でローカルに存在する。
- `main` は origin/main と同一 SHA `595bd9a78ae17209dffce8a6173b033c03871b3c`。未追跡に本件画像と無関係な `telling-friends` 画像がある。
- `blog-theme-calm-lavender` は `#9275B6` で、指定 `#9575B5` と同一色ではない。

### 決定

- 正式テンプレート直適用で作成する。ポイント色は `blog-theme-lavender-purple`（`#9575B5`）を `blog.css` に新規追加する。
- 女の子紹介ブロックと FAQ は原稿にないため、ItemList／FAQPage JSON-LD は付けない。
- 著者は原文の「まいまい」を Article JSON-LD に記載し、日付は追加しない。

## 現在

- Remaining Work: 記事一式の作成、ローカル検証、git add/commit/push、本番公開確認
- Next Action: HTML/PHP/dataset/一覧/TOP/サイトマップ/CSSを作成する
