# ブログ作成の Cursor 引き継ぎ

Updated: 2026-12-04

## 1. 目的と境界

この文書は、2026-12-04 に別PCの Cursor 上の Grok へ、Candy のブログ作成を引き継ぐための入口である。

ブログの構造、作成順序、画像、SEO、Git、本番公開の正本は、第3節の既存管理書である。この文書はそれらを再定義しない。この日付より後の記事状態は、各案件の最新進捗記録で判定する。

## 2. 受け手と作業場所

- 受け手は、別PCの Cursor で作業する Grok である。
- 作成元PCのワークスペースは `C:\Codex\Candy` である。別PCのパスは、この文書の作成時には未確認である。
- 別PCでは、最初にそのPC上の `AGENTS.md` を読み、次に `management/INDEX.md` を読む。

## 3. 作業前に読む管理書

| 用途 | 管理書 |
|---|---|
| 指示の優先順位、回答形式、質問時の作業禁止 | `AGENTS.md` |
| 管理書の所在 | `management/INDEX.md` |
| ブログの正規仕様 | `management/specs/CANDY_BLOG_PAGE_GENERATION_SPEC.md` |
| 完成記事の作成順序と完了確認 | `management/specs/BLOG_CREATION.md` |
| URLとタイトルだけのテンプレート準備 | `management/template/BLOG_TEMPLATE.md` |
| 共通生成、一覧、TOP最新15件 | `management/specs/CANDY_PAGE_GENERATION_GOVERNANCE.md` |
| 画像 | `management/specs/IMAGE_MANAGEMENT.md` |
| 女の子情報 | `management/specs/CANDY_GIRL_INFORMATION_MANAGEMENT.md` |
| SEO | `management/specs/CANDY_SEO_SPEC.md` |
| 生成管理書の更新 | `management/specs/CANDY_OPERATION_BASICS.md` |
| Git | `management/GIT_MANAGEMENT.md` |
| 本番公開 | `management/specs/CANDY_PRODUCTION_MIGRATION_MASTER.md` |
| サーバーと READ-ONLY SSH | `management/SERVER_MANAGEMENT.md` |
| 履歴 | `management/HISTORY.md`、`management/HISTORY_LIST.md` |
| 編集用HTMLテンプレート | `HP/source/template_kagoshima-deliveryhealth-blog.html` |
| ブログCSS | `HP/css/blog.css` |

`candy_blog_page.py` の成功だけでは、スタッフブログの体裁と公開可否を満たしたことにしない。正規仕様第2.1節に従う。

## 4. 依頼の受け方

ユーザーは、完成原稿を会話で渡し、公開URL、記事タイトル、ポイント色、ブログカテゴリ（`一般` または `求人` の一方）、配置済み画像を指定する。カテゴリが無い、または両方併記のままの場合は、作成前に確認する。

メッセージに `?` または `？` が1つでもある場合は、`AGENTS.md` に従い回答だけを行い、ファイル変更、Git、本番公開は行わない。

Git の状態を変える操作とデータベース操作は、その操作を明示した許可があるときだけ行う。`main` への push は、対象に公開ファイルが含まれると本番デプロイを起動する。GitHub 保存だけで本番公開しない場合は、`GIT_MANAGEMENT.md` に従い `[skip ci]` を付ける。

1記事を1案件として `HISTORY.md` に記録する。その記事と無関係な未追跡ファイルは、同じコミットに含めない。

ローカル検証は、記事とTOPのブログ欄を、PC幅とスマートフォン幅の両方で行う。ローカル表示の成功を本番公開の確認にしない。

## 5. 2026-12-04 に確認した状態

確認したコマンドは、このワークスペースでの `git status --short --branch --untracked-files=all`、`git rev-parse HEAD`、`git remote -v` である。ライブ GitHub の SHA 照合は、この引き継ぎの作成時には行っていない。

- ブランチは `main`。HEAD は `17c65da49ef1dd3a50a1e6c0df83325194a54fa5`。
- `git status` の先頭行は `## main...origin/main` で、ahead / behind の件数表示はなかった。
- remote は `https://github.com/makotonishikubo0418-cmd/candy.git`。
- 未追跡は次の4件だけである。
  - `Text_blog_data/cosplay.txt`
  - `management/history/records/20261202_CREATE_blog-body-type_20261202_2.md`
  - `management/history/records/20261202_CREATE_blog-cosplay_20261202_4.md`
  - `management/history/records/20261204_CREATE_blog-staff-training_20261204_2.md`
- この引き継ぎ書自体は、作成時点では未追跡である。許可された commit と push が終わるまで、GitHub 上の別PCには届かない。

最新進捗記録の `Status` が `Completed` で、`Remaining Work` がなし、または「未確認事項を除く」なしだった記事は、作り直さない。

| 日付 | 案件 | 最新記録の状態 |
|---|---|---|
| 2026-12-04 | `staff-training`、`romantic-girls`、`40-questions`、`kiss` | Completed |
| 2026-12-03 | `work-clothes`、`mens-hands`、`quit` | Completed |

`staff-training` の記事公開コミットは上記 HEAD である。その完了記録 `_2` は未追跡のため、clone しただけの作業ツリーには無い。

進行中の新規ブログ案件は、この確認時点の `HISTORY_LIST.md` 先頭と、上記最新記録の範囲では無い。次の原稿が届いてから新しい案件を始める。

## 6. 引き継ぎ時点で残っている事項

次の項目は、この引き継ぎでは解消していない。新しい記事の作成に混ぜて修正しない。

- `20261202_CREATE_blog-cosplay` の最新記録は、`blog.css` の `?v` と LF 実ファイルの SHA-256 先頭8桁の不一致を、別案件として後日対応すると決定している。`HISTORY_LIST.md` と `management/specs/CANDY_FIX_BACKLOG.md` を、この作成時に `blog.css`、`autocrlf`、参照バージョンで検索し、専用案件は見つからなかった。`kiss` と `romantic-girls` の完了記録も、この不一致を未解決として残している。
- `20261202_CREATE_blog-smile` の最新記録は `Waiting for Response` である。残作業は `CANDY_UPCOMING_BLOG_PAGES.tsv` の `Text_blog_data/smile.txt` 行の扱いを、ユーザーが決めることである。この引き継ぎの作成時に、そのTSVは再確認していない。
- 第5節の未追跡4件は、新しい記事のコミットに含めない。`cosplay.txt` は、過去の複数案件で無関係な未追跡ファイルとして除外されている。

## 7. SSH

ユーザーは、Candy の SSH フォルダは移動済みであると申告した。この文書の作成時に、移動先のパス、フォルダ名、中身は確認していない。秘密鍵、パスワード、`known_hosts` の中身は、この文書にもリポジトリにも書かない。

ブログの本番公開は、`CANDY_PRODUCTION_MIGRATION_MASTER.md` の GitHub Actions で行う。通常のブログ公開に、この SSH フォルダは使わない。

READ-ONLY のサーバー確認だけが `management/scripts/Invoke-LiveServerRead.ps1` を使う。このスクリプトは次のパスを固定で参照する。

- `%USERPROFILE%\.ssh\candy_readonly_rsa`
- `%USERPROFILE%\.ssh\candy_readonly_known_hosts`

どちらかが無い場合、スクリプトは SSH 接続の前に停止する。別PCでパスが違う場合は、接続する前にユーザーへ実際のパスを確認する。推測でパスを作らない。ホスト鍵確認の無効化はしない。接続条件の正本は `SERVER_MANAGEMENT.md` 第3節と第9.2節である。同第9.2節にある `C:\Codex\Candy\scripts\Invoke-LiveServerRead.ps1` は、このワークスペースの現行スクリプトのパスではない。現行ファイルは `management/scripts/Invoke-LiveServerRead.ps1` である。
