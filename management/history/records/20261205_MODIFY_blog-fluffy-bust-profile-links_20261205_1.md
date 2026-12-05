# 3件のプロフィールリンクを本文へ設定

- History: [`20261205_MODIFY_blog-fluffy-bust-profile-links.md`](../20261205_MODIFY_blog-fluffy-bust-profile-links.md)
- Record Date: 2026-12-05
- Sequence: 1
- Status: Completed

## 記録

### 確認済み事実

- 本文の該当3行だけを変更した。リンク文言は原文のまま。ララは `./girls.php?no=1493`、ルノは `./girls.php?no=1469`、マユミは `./girls.php?no=949`。マークアップは既存の女の子紹介リンクと同じ `strong` 内の `a.fade`。
- 本番プロフィールを確認した。`no=1493` はララで、好きな食べ物は茎わかめ。`no=1469` はルノで、身長168cm、Hカップ。`no=949` はマユミで、身長152cm。いずれも公開ページとして表示された。
- 在籍台帳のマユミは `LOCAL_ONLY` のまま。ララとルノの台帳行は引き続きない。台帳は変更していない。
- サイトマップ lastmod の同期は `changed=0`。生成文書の再生成後、`fluffy-bust` の検査は `structure=COMPLETE`、`seo=OK`、`images=OK`、`list=1`、`sitemap=1`、`issues=NONE`、`CHECK=OK`。
- ローカル表示で3リンクの文言と遷移先を確認した。本番の公開HTMLはこの変更を含んでいない。今回の指示に Git 操作と本番公開は含まれていない。

### 決定

- ユーザーが指定した公開URLを優先し、台帳が `LOCAL_ONLY` または未登録でも、指定の3行へプロフィールリンクを設定する。
- 絶対URLは、同一サイト内の既存形式 `./girls.php?no=` で設置する。
- 台帳の公開状態は、このリンク追加だけでは変更しない。

### 対応

- `HP/source/kagoshima-deliveryhealth-blog-fluffy-bust.html` の3行へリンクを追加し、生成文書を更新して対象検査を通した。

### 結果

- ローカルの記事本文に、指定3件のプロフィールリンクを設定した。

## 現在

- Remaining Work: None
- Next Action: None
