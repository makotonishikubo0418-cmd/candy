# 待機時間ブログの作成と公開 経過記録 20261211_1

- History: [`20261211_CREATE_blog-waiting-time.md`](../20261211_CREATE_blog-waiting-time.md)
- Record Date: 2026-12-11
- Sequence: 1
- Status: In Progress

## 記録

### 確認済み事実

- `C:\Codex\FSG\Candy` の HEAD はライブ `main` `9c18080879dd4f8ab40ac127f16dc4eacf27885e` と一致し、ahead 0 / behind 0。未コミットは `Text_hotel_data/画像データ/kagoshimadaiichihotelkamoike_2.jpg` の1件だけで、今回の対象と重ならない。作業ツリーは未コミットがあるため同期済みではない。
- ローカルブランチは `main` のみ。ライブ GitHub には `main` と同じ SHA と `feature/member-loyalty-mypage` `eec1bd3046f614d90fff30f31ad5f96ecaae1c45` がある。
- 作成前のブログ一覧とTOP最新15件の対応は一致していた。同一 slug の既存ファイルはなかった。
- 画像5点はデスクトップの同じ相対パスにあり、いずれも JPEG 1000×750。リポジトリ内へコピーした。コピー元は削除していない。

### 決定

- 作業ブランチは `C:\Codex\FSG\Candy` の `main`。
- ポイント色 `#A68BC4` は既存テーマにないため、`blog-theme-lavender-a68bc4` を `blog.css` に追加した。
- `blog.css` の参照 `v` は LF バイト列の SHA-256 先頭8桁 `bda05d38` とし、新記事と正式テンプレートだけを更新した。既存記事の `v` は変更していない。
- ブログカテゴリは求人。CTAは左が「女の子一覧」`./girls_list.php` `blog-cta-link is-primary`、右が「求人情報はコチラ」`./kagoshima-deliveryhealth-blog-privacy-measures.php` `blog-cta-link is-secondary`。誘導文は「女の子一覧と求人情報も、こちらからご覧ください。」
- 著者と日付は JSON-LD に入れない。FAQ と女の子紹介はない。
- 本文リンク2件は指定範囲だけをリンクにし、`👉` はリンクの外に置いた。関連記事欄の6件だけ `class="fade"`。

### 対応

- 公開PHP、source HTML、dataset、画像5枚、`dataset_base.php`、ブログ一覧末尾、TOP最新15件、サイトマップ、生成管理書を追加または更新した。
- 関連リンクは共通ロジックの結果で、ブログが petitegirl、slendergirl、glamourgirl、エリアが kinkocho、jiyugaoka、arata。本文リンクは bedtime-habit と private-waiting-room。
- `candy-site-state.cmd check --target waiting-time` は structure=COMPLETE、seo=OK、images=OK、list=1、sitemap=1、issues=NONE、CHECK=OK。state fingerprint は `sha256:39fb0ff907115ac2535d71d13163658c3f4979f0ae735746ffdf7fb174df130a`。
- ローカル表示は `http://127.0.0.1:8765/`。記事は幅1920（clientWidth 1910）と幅390で横スクロールなし。アクセントは `#A68BC4`。画像5枚の `currentSrc` は画像URL、`naturalWidth` 1000、`naturalHeight` 750。CTAは幅1920で横並び（各362×60、同じY）、幅390でも横並び（各147×56、同じY）。TOPブログ欄は幅1280（clientWidth 1270）と幅390で15件、先頭が体臭・口臭、末尾が本記事、一覧ボタンは枠の外、横スクロールなし。PCの枠幅は1050。スマートフォンの枠幅は390、最長リンク幅は369。

### 結果

- ローカルの記事一式と表示確認は完了した。`php -l` は未実施。
- commit、push、本番反映は未実施。

## 現在

- Remaining Work: 対象ファイルだけを commit して `origin/main` へ push し、本番URLの公開を確認する。`Text_hotel_data/画像データ/kagoshimadaiichihotelkamoike_2.jpg` は含めない。
- Next Action: commit と push の後、GitHub Actions と本番ページを確認する。
