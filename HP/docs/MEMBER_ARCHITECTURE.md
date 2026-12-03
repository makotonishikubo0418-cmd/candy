# 会員マイページ — 横展開アーキテクチャ

> Source-attached technical reference. The canonical management owner is [`CANDY_OTHER_PAGES_MANAGEMENT.md`](../../codex/docs/CANDY_OTHER_PAGES_MANAGEMENT.md). This file is the technical index for [`PHASE1_API.md`](PHASE1_API.md), [`PHASE2_API.md`](PHASE2_API.md), [`PHASE3_API.md`](PHASE3_API.md), [`PHASE4_API.md`](PHASE4_API.md), [`PHASE5_API.md`](PHASE5_API.md), and [`PHASE6_API.md`](PHASE6_API.md), and is outside the formal management-document tree.
>
> Actual code and SQL files are the source for static implementation behavior. Database migrations, live schemas, credentials, enabled integration state, scheduler state, server placement, and production behavior remain `UNVERIFIED` until checked through the applicable route in `codex/WORK_ROUTING.md`. Do not execute database, cron, deployment, or external-service operations from this reference alone.

## 方針

| 項目 | 内容 |
|------|------|
| DB | `fsg_db` に **店舗共通**テーブル（`customers_*`） |
| 店舗識別 | 全主要テーブルに `club_id` |
| 電話番号 | **店舗ごと**ユニーク `(club_id, phone)` |
| サイト | 店舗ごとに別ディレクトリ（例: `candy_new`, 将来 `after5_new`） |
| 共通ロジック | `includefile/member/` を各サイトから require（または symlinks） |
| CTI | 本番 `cti` DB 参照。履歴は `tasks.club_id = MEMBER_CLUB_ID` で絞る |

## 店舗ごとの設定（各サイト先頭で定義）

```php
// candy_new/includefile/member/config.php
define('MEMBER_CLUB_ID', 2);           // CANDY
define('MEMBER_CLUB_NAME', 'CANDY');
define('MEMBER_COOKIE_PREFIX', 'candy'); // Cookie名: candy_member_session 等
```

他店舗展開時は **MEMBER_CLUB_ID だけ変更**（テーブル・API fno は共通）。

## テーブル一覧

### Phase1（`sql/001_phase1_member.sql`）

| テーブル | 説明 |
|----------|------|
| `customers_accounts` | 会員マスタ |
| `customers_sms_codes` | SMS認証 |
| `customers_remember_tokens` | 30日ログイン維持 |
| `customers_sessions` | セッション |
| `customers_audit_logs` | 監査ログ |
| `customers_legal_documents` | 店舗別 規約・PP |

### Phase2以降（`sql/002_phase2plus_member.sql`）

| テーブル | Phase | 単体SQL |
|----------|-------|---------|
| `customers_girl_evaluations` | 2 | `sql/002_phase2_member.sql` |
| `customers_favorites` | 3 | `sql/003_phase3_member.sql` |
| `customers_mypage_info` / `_read` | 4 | `sql/004_phase4_member.sql` |
| `customers_email_codes` / `customers_notification_settings` / `customers_info_mail_log` | 5 | `sql/005_phase5_member.sql` |

## 横展開チェックリスト（新店舗追加時）

1. サイト用ディレクトリ作成（既存 candy をコピー）
2. `MEMBER_CLUB_ID` を設定
3. `customers_legal_documents` に当店舗の規約・PP を INSERT
4. control に当店舗用お知らめ管理（Phase4、`club_id` フィルタ）
5. ヘッダーにログイン・マイページリンク
6. この設計では共通テーブルを前提とする。対象環境でマイグレーションが不要かどうかは、実行前にライブスキーマと適用履歴を確認する

## Cookie / セッション

「ログインを維持する」未選択時のセッションは、ブラウザ終了で消えるCookie（有効期限なし）で、サーバー側の有効期限は無操作60分（`MemberAuth::idleTimeout`、`MEMBER_IDLE_TIMEOUT` で変更可）。ログイン中の操作ごとに有効期限を「今から60分」まで延ばす（長い期限は短くしない）。選択時は従来どおり24時間のセッションと30日の維持トークン。

同一ドメインで複数店舗を運ぶ場合は `MEMBER_COOKIE_PREFIX` で衝突回避。  
店舗ごとに別ドメイン（`55810.com` 等）なら `member_session` 固定でも可。

## CTI guest 紐づけ

- 電話番号は CTI `guests` 全体で照合（グループ共通顧客DB）
- 会員アカウントは **店舗ごと**（同番号でも CANDY / 他店で別 `customers_accounts.id`）
- 利用履歴 API は常に `WHERE club_id = MEMBER_CLUB_ID`

## イベントガチャ（実装メモ）

- CTI DB テーブル: `gacha_campaigns` / `gacha_prizes` / `gacha_plays`（SQL は `cti_new/sql/alter_event_gacha.sql`）
- 管理: CTI マスター登録 → イベントガチャ（fno 867/868）
- マイページ: `MemberGacha.php`、API fno `204`（状態）/ `205`（抽選）。当選は `coupon_tickets`（`source_type=event_gacha`）
- 抽選はサーバー側のみ。開催外はセクション非表示。SQL 未適用時の実行結果は未検証

## ポイント・クーポン履歴（実装メモ）

- `MemberLoyalty.php` が CTI DB の `point_lots` / `point_ledger` / `coupon_tickets` / `coupon_ledger` を参照のみで読む
- API fno `206`（ポイント履歴）/ `207`（クーポン履歴）/ `208`（失効予定・失効済み）。履歴は30件ずつ
- CTI の失効処理がまだの期限切れ分も「失効」として表示（失効日＝有効期限の翌日）
- fno `203` の `notices` は直近14日に獲得したポイント・クーポンのお知らせ

## ログイン特典（実装メモ）

- `MemberLoginBonus.php`。設定は CTI `login_bonus_settings`、記録は CTI `login_bonus_plays`（SQL は CTI 側 `sauce/sql/create_login_bonus_plays.sql`）
- API fno `209`（当日のログイン記録・連続ログインボーナス付与・ルーレットの可否）/ `210`（ルーレット抽選・1日1回）
- 表・設定が無い、または両方「使わない」の場合はセクション非表示
- イベントガチャの当選上限・ポイント賞品は CTI 側 `sauce/sql/alter_event_gacha_caps.sql` の列がある場合だけ有効

## お誕生日特典（実装メモ）

- `MemberBirthday.php`。API fno `203`（会員ランク・ポイント）の取得前に `grantIfDue` を呼び、付与したクーポンは同じ応答の `notices` に「お誕生日特典 ○円分 を獲得しました」と出る
- 対象: `customers_accounts.birthday` が登録済みで、今日がその年の誕生日から30日以内（2/29生まれは、うるう年以外は3/1）。会員ページ側は期間内の補完付与として維持。2026-11-26のCTIローカル改修では別の `birthday_grant_job.php/.sh` を追加し、当日の全対象会員を走査する（初期対象CANDY、試行あり、本適用は既定無効、本番未登録）
- 金額: CTI `coupon_grant_rules` の `rule_type=birthday`・`active=1`。店舗の行を共通（club_id=0）より、会員ランク（CTI `guest_member.rank_code`、空はブロンズ）一致の行をランク未指定の行より優先。`rank_code` 列が無い環境は全ランク共通の行として読む。金額0・設定なしは付与しない
- 有効期限: 行の `expire_days`（-1 は無期限）。付与は `coupon_tickets` / `coupon_ledger`（`source_type=birthday`、ラベル「お誕生日特典」）
- 二重付与の防止: CTI `login_bonus_plays` に `kind=birthday`・`play_date=その年の誕生日` を記録（UNIQUE）。誕生日を変更しての再取得を防ぐため、前回付与から330日以内は付与しない。表が無い環境は付与しない。会員ページも日次ジョブもguests行をロックしてから既存付与を再確認する
- 失敗しても会員ページの表示は続ける（付与しなかった扱い）

## お知らせ本文・ニックネームの保存（2026-11-01修正）

- お知らせの `html_comment` は `MemberMypageInfo::sanitizeHtmlComment` で、許可タグ（p・br・b・strong・i・em・u・a・ul・ol・li・span・div）だけを残し、属性は class・style（expression・javascript・url( 等を含まないもの）・a の href（http・https・mailto・tel・サイト内のみ）と target=_blank（rel=noopener noreferrer を付ける）だけ残す。onclick 等のイベント属性と javascript: 等のリンク先は除く。DOMDocument が無い環境はイベント属性・style・危険なリンク先を正規表現で除く（改修案(12) #423）
- ニックネームは文字列として保存し、空欄は NULL にする。保存後に読み直して入力値と一致しなければ失敗として返す（#395）

## 電話番号変更時の会員情報保持（2026-11-26ローカル改修）

SMS確認後のAPI106は `MemberPhoneChange` を呼び、同じMySQLサーバーのInnoDB表だけを対象に会員番号・CTI電話・変更履歴・主番号変更時のセッション失効を1トランザクションで保存する。新番号単位のアドバイザリロックと会員/顧客行ロックを使用する。既に結び付いたguest_idは保持し、残高・利用履歴の所有者を付け替えない。別の顧客/会員の番号と重なる場合は、自動統合せず更新を拒否する。番号枠が埋まっている場合も上書きしない。SQL/接続エラーは秘匿し、変更はrollbackする。

変更履歴はCTIの追加表 `member_phone_changes` に保存し、CTI顧客詳細の「電話番号変更履歴」（828、既存CTI認証）で直近50件を確認する。主番号変更時の認証CookieはAPI側で削除する。`MemberAuth::linkCtiGuest` は既存guest_idを自動上書きしない。コード・SQL・サーバーの反映と実機確認は未実施。

コース名の履歴表示は `course_minutes` を優先し、旧行のみ名称の数字へフォールバックする。公開サイトでの結果は別途確認する。
