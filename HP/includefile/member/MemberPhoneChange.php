<?php

/** One cross-schema transaction; the original CTI guest remains the owner of every ledger. */
class MemberPhoneChange
{
    private $db;
    private $cti;

    public function __construct(MemberDb $db)
    {
        $schema = (string) MEMBER_CTI_DB;
        if (!preg_match('/^[A-Za-z0-9_]+$/D', $schema)) throw new RuntimeException('invalid_cti_schema');
        $this->db = $db;
        $this->cti = '`' . $schema . '`.';
    }

    private function rows($sql)
    {
        return $this->db->checkedRows($sql);
    }

    private function one($sql)
    {
        $rows = $this->rows($sql);
        return $rows ? $rows[0] : null;
    }

    private function execute($sql)
    {
        $this->db->checkedQuery($sql);
    }

    private function digits($column)
    {
        foreach (array('-', '－', ' ', '　', '.', '(', ')', '+') as $ch) {
            $column = "REPLACE({$column}, '" . $this->db->escape($ch) . "', '')";
        }
        return $column;
    }

    public function change(array $expected, $phone, $action)
    {
        if (!$this->db->isLocalConnection() || !in_array((string) MEMBER_CTI_HOST, array('localhost', '127.0.0.1'), true)) {
            return array('status' => -2, 'message' => '電話番号の引き継ぎには同じDBサーバーへの接続設定が必要です。開発担当者に確認してください');
        }
        if (!in_array($action, array('add', 'change_primary'), true) || !MemberUtil::isValidPhone($phone)) {
            return array('status' => -2, 'message' => '電話番号または操作が不正です');
        }
        $memberId = (int) $expected['id'];
        $clubId = (int) MEMBER_CLUB_ID;
        $phoneSql = "'" . $this->db->escape($phone) . "'";
        $key = 'mpc_' . substr(hash('sha256', $phone), 0, 40);
        $locked = false; $started = false;
        try {
            if (!$this->db->supportsAtomicMemberChanges((string) MEMBER_CTI_DB)) {
                throw new RuntimeException('member_phone_transactional_tables_required');
            }
            $lock = $this->one("SELECT GET_LOCK('{$key}', 5) AS acquired");
            if (!$lock || (int) $lock['acquired'] !== 1) throw new RuntimeException('電話番号の更新処理が混み合っています。再度お試しください');
            $locked = true;
            $this->execute('START TRANSACTION'); $started = true;
            $guestId = (int) ($expected['guest_id'] ?? 0);
            $guest = $guestId > 0 ? $this->one("SELECT * FROM {$this->cti}guests WHERE id = {$guestId} FOR UPDATE") : null;
            $member = $this->one("SELECT * FROM customers_accounts WHERE id = {$memberId} AND club_id = {$clubId} FOR UPDATE");
            if (!$member || $member['status'] !== 'active' || (int) ($member['guest_id'] ?? 0) !== $guestId || ($guestId > 0 && !$guest)) {
                throw new RuntimeException('会員情報が更新されています。再ログインしてからお試しください');
            }
            $oldPhone = (string) $member['phone'];
            $phones = $this->rows("SELECT * FROM customers_phones WHERE member_id = {$memberId} ORDER BY id FOR UPDATE");
            $existing = null; $primary = null;
            foreach ($phones as $row) {
                if ((string) $row['phone'] === $phone) $existing = $row;
                if ((int) $row['is_primary'] === 1) $primary = $row;
            }
            if (($action === 'add' && $existing) || ($action === 'change_primary' && $oldPhone === $phone)) {
                throw new RuntimeException('この電話番号は既に登録されています');
            }
            if ($action === 'add' && count($phones) >= 3) throw new RuntimeException('電話番号は最大3件まで登録できます');
            $other = $this->one("SELECT a.id FROM customers_accounts a LEFT JOIN customers_phones p ON p.member_id = a.id"
                . " WHERE a.club_id = {$clubId} AND a.id <> {$memberId} AND a.status = 'active' AND (a.phone = {$phoneSql} OR p.phone = {$phoneSql}) LIMIT 1 FOR UPDATE");
            if ($other) throw new RuntimeException('この電話番号は別の会員に登録されています。本部に確認してください');
            $matches = array();
            foreach (array('tel0', 'tel1', 'tel2') as $col) {
                $d = $this->digits($col);
                // Retain the existing phone-match convention, but never merge another guest automatically.
                $tail = $this->db->escape(substr($phone, -10));
                $matches[] = "({$d} = {$phoneSql} OR RIGHT({$d}, 10) = '{$tail}')";
            }
            $guests = $this->rows("SELECT * FROM {$this->cti}guests WHERE " . implode(' OR ', $matches) . ' ORDER BY id FOR UPDATE');
            foreach ($guests as $found) {
                $id = (int) $found['id'];
                if ($guestId > 0 && $id !== $guestId) throw new RuntimeException('別の顧客情報と電話番号が重なります。履歴を保護するため本部に確認してください');
                if ($guestId === 0) { $guestId = $id; $guest = $found; }
                elseif ($id !== $guestId) throw new RuntimeException('顧客情報が複数あります。本部に確認してください');
            }
            if ($guest) {
                $slot = null; $already = false;
                foreach (array('tel0', 'tel1', 'tel2') as $col) {
                    $value = MemberUtil::normalizePhone($guest[$col] ?? '');
                    if ($value === $phone) $already = true;
                    if ($action === 'change_primary' && $value === MemberUtil::normalizePhone($oldPhone)) $slot = $col;
                }
                if (!$already && $slot === null) foreach (array('tel0', 'tel1', 'tel2') as $col) {
                    if (trim((string) ($guest[$col] ?? '')) === '') { $slot = $col; break; }
                }
                if (!$already) {
                    if ($slot === null) throw new RuntimeException('顧客情報の電話番号が3件登録されています。本部に確認してください');
                    $this->execute("UPDATE {$this->cti}guests SET {$slot} = {$phoneSql} WHERE id = {$guestId}");
                }
            }
            if ($action === 'change_primary' && $existing) {
                $pid = (int) $existing['id'];
                $this->execute("UPDATE customers_phones SET is_primary = CASE WHEN id = {$pid} THEN 1 ELSE 0 END WHERE member_id = {$memberId}");
            } elseif ($action === 'change_primary' && $primary) {
                $pid = (int) $primary['id'];
                $this->execute("UPDATE customers_phones SET phone = {$phoneSql}, updated_at = NOW() WHERE id = {$pid} AND member_id = {$memberId}");
            } else {
                $isPrimary = !$phones || $action === 'change_primary' ? 1 : 0;
                $this->execute("INSERT INTO customers_phones (club_id, member_id, phone, is_primary) VALUES ({$clubId}, {$memberId}, {$phoneSql}, {$isPrimary})");
            }
            $mainPhone = $action === 'change_primary' || !$phones ? $phoneSql : "'" . $this->db->escape($oldPhone) . "'";
            $guestSql = $guestId > 0 ? (string) $guestId : 'NULL';
            $this->execute("UPDATE customers_accounts SET phone = {$mainPhone}, guest_id = {$guestSql}, updated_at = NOW() WHERE id = {$memberId}");
            $oldSql = "'" . $this->db->escape($oldPhone) . "'";
            $this->execute("INSERT INTO {$this->cti}member_phone_changes (guest_id, member_account_id, club_id, action, old_phone, new_phone, created_at) VALUES ({$guestId}, {$memberId}, {$clubId}, '{$action}', {$oldSql}, {$phoneSql}, NOW())");
            if ($action === 'change_primary') {
                $this->execute("UPDATE customers_sessions SET revoked_at = NOW() WHERE member_id = {$memberId} AND revoked_at IS NULL");
                $this->execute("UPDATE customers_remember_tokens SET revoked_at = NOW() WHERE member_id = {$memberId} AND revoked_at IS NULL");
            }
            $this->execute('COMMIT'); $started = false;
            return array('status' => 0, 'message' => $action === 'change_primary' ? '電話番号を変更しました' : '電話番号を登録しました');
        } catch (Throwable $error) {
            if ($started) { try { $this->db->query('ROLLBACK'); } catch (Throwable $ignored) {} }
            // SQL/connection failures expose no details; only our fixed business messages leave this class.
            $allowed = array('電話番号の更新処理が混み合っています。再度お試しください',
                '会員情報が更新されています。再ログインしてからお試しください', 'この電話番号は既に登録されています',
                '電話番号は最大3件まで登録できます', 'この電話番号は別の会員に登録されています。本部に確認してください',
                '別の顧客情報と電話番号が重なります。履歴を保護するため本部に確認してください',
                '顧客情報が複数あります。本部に確認してください', '顧客情報の電話番号が3件登録されています。本部に確認してください');
            $message = in_array($error->getMessage(), $allowed, true)
                ? $error->getMessage() : '電話番号を保存できませんでした。時間をおいて再度お試しください。続く場合は本部へお問い合わせください';
            if (!in_array($error->getMessage(), $allowed, true)) {
                $category = in_array($error->getMessage(), array('member_phone_database_error', 'member_phone_transactional_tables_required'), true)
                    ? $error->getMessage() : 'member_phone_update_failed';
                error_log('[MemberPhoneChange] ' . $category);
            }
            return array('status' => -2, 'message' => $message);
        } finally {
            if ($locked) { try { $this->db->query("SELECT RELEASE_LOCK('{$key}')"); } catch (Throwable $ignored) {} }
        }
    }
}
