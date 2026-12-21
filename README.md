# FC大阪CRAVO公式Webサイト

FC大阪CRAVOの公式WebサイトをWordPressオリジナルテーマとして再構築するプロジェクトです。

現行Lovableサイトの情報設計を参考に、FC大阪CRAVO独自のスポーツクラブ向け情報構成と管理画面を実装しています。

## 技術構成

- CMS：WordPress
- テーマ：完全オリジナルテーマ `fc-osaka-cravo`
- 言語：PHP / HTML / CSS / JavaScript
- データベース：MariaDB / MySQL
- ローカル環境：Local for Mac
- サーバー予定：さくらインターネット
- バージョン管理：GitHub
- フォーム：WordPress管理画面で確認できる標準機能を優先

## ローカル環境

```text
ドメイン: http://fcosakacravo.local
WordPress: app/public/
テーマ: app/public/wp-content/themes/fc-osaka-cravo/
データベース名: local
PHP: 8.2
MySQL: 8.0
```

ローカル環境では、`app/public/wp-config.php`にLocal MySQLのソケット接続を設定しています。

```text
DB_HOST=localhost:/Users/kento/Library/Application Support/Local/run/iEb7p9nli/mysql/mysqld.sock
```

本番環境へ配置する場合は、さくらインターネットのDBホスト・DB名・ユーザー名・パスワードへ変更してください。

## テーマ構成

```text
app/public/wp-content/themes/fc-osaka-cravo/
├── style.css
├── functions.php
├── front-page.php
├── header.php
├── footer.php
├── index.php
├── page.php
├── single.php
├── single-match.php
├── archive.php
├── 404.php
├── inc/
│   ├── setup.php
│   ├── enqueue.php
│   ├── custom-post-types.php
│   ├── taxonomies.php
│   ├── custom-fields.php
│   ├── ranking-admin.php
│   ├── theme-settings.php
│   ├── security.php
│   └── page-router.php
├── page-templates/
│   ├── page-fan.php
│   ├── page-player.php
│   ├── page-partner.php
│   ├── page-club.php
│   ├── page-team.php
│   ├── page-matches.php
│   ├── page-news.php
│   ├── page-gallery.php
│   ├── page-school.php
│   └── page-contact.php
├── template-parts/
│   ├── pages/ (各ページ専用コンポーネント)
│   ├── components/
│   │   ├── page-hero.php
│   │   └── section-heading.php
│   ├── home/
│   │   ├── hero.php
│   │   ├── match-center.php
│   │   ├── news.php
│   │   ├── explore.php
│   │   ├── vision.php
│   │   ├── academy.php
│   │   └── instagram.php
│   └── partners.php
└── assets/
    ├── css/
    │   ├── main.css
    │   └── components/ (共通・ページ・UIパーツごとのCSS)
    ├── js/main.js
    └── images/
```

公開ページは `template-parts/pages/` のページ専用コンポーネントから構成し、トップページのセクションは `template-parts/home/` に分割しています。共通のページヒーローとセクション見出しは `template-parts/components/` で再利用します。CSSは `assets/css/components/` に機能別に置き、`inc/enqueue.php` で依存順に読み込みます。

## サイトマップとページ階層

### トップ

```text
/                              トップページ
├── ヒーロー
├── NEXT MATCH / LATEST RESULT
├── お知らせ・カテゴリー
├── ランキング
├── OFFICIAL PARTNER
├── INSTAGRAM
├── アカデミー案内
├── クイックリンク
├── クラブビジョン
└── 入団希望者CTA
```

### お知らせ・イベント

```text
/news/                         ニュース一覧
├── /news/category/team/       チーム
├── /news/category/match/      試合
├── /news/category/event/      イベント
├── /news/category/player/     選手
├── /news/category/school/     スクール
└── /news/category/sponsor/    スポンサー

/events/                       イベント一覧
/gallery/                      フォトギャラリー
```

### 試合

```text
/matches/                      試合一覧・シーズン切替
├── ?season=2026-2027          選択シーズンの試合
├── 試合予定
├── 試合結果
├── 延期・中止
└── /matches/<投稿スラッグ>/   試合詳細

/schedule/                     試合日程ページ
```

### チーム

```text
/team/                         チーム情報
├── /players/                  選手一覧
│   └── /player/<投稿スラッグ>/ 選手詳細
└── /staff/                    チームスタッフ
    └── /staff/<投稿スラッグ>/ スタッフ詳細
```

### クラブ

```text
/club/                         クラブ紹介
├── クラブ理念
├── クラブプロフィール
├── クラブの歴史
├── 活動方針
└── アクセス

/about/                        Lovable移行用クラブ紹介
/club/access/                  アクセス
```

### ファン

```text
/fan/                          ファン・サポーター
├── /matches/                  試合情報
├── /news/                     ニュース
├── /players/                  選手
├── /staff/                    スタッフ
├── /events/                   イベント
├── /gallery/                  フォトギャラリー
└── グッズショップ             外部リンク

/supporters/                   Lovable移行用ファンページ
```

### 入団希望者

```text
/player/                       入団希望者ページ
/join/                         チームを探している選手
/recruit/                      選手募集
└── 入団応募フォーム           管理画面で受付・閲覧
```

### スクール・レッスン

```text
/school/                       スクール・アカデミー
├── スクール一覧
├── 対象年齢
├── 開催曜日
├── 会場
├── 料金
└── 体験申込み

/personal/                     パーソナルレッスン
└── /lesson/                   レッスン・活動
```

### パートナー

```text
/partner/                      パートナー・スポンサー
├── /sponsor/                  スポンサー募集
├── /partners/                 企業・パートナー紹介
├── 協賛メリット
├── 協賛プラン
├── 広告掲載メニュー
└── 問い合わせ
```

### 共通ページ

```text
/contact/                      お問い合わせ
/privacy/                      プライバシーポリシー
/terms/                        利用規約
```

## カスタム投稿タイプ

| 投稿タイプ | 管理URL | 用途 |
|---|---|---|
| `news` | `/wp-admin/edit.php?post_type=news` | ニュース |
| `player` | `/wp-admin/edit.php?post_type=player` | 選手 |
| `staff` | `/wp-admin/edit.php?post_type=staff` | スタッフ |
| `match` | `/wp-admin/edit.php?post_type=match` | 試合日程・結果 |
| `sponsor` | `/wp-admin/edit.php?post_type=sponsor` | スポンサー |
| `event` | `/wp-admin/edit.php?post_type=event` | イベント |
| `gallery` | `/wp-admin/edit.php?post_type=gallery` | 写真・ギャラリー |
| `school` | `/wp-admin/edit.php?post_type=school` | スクール |
| `lesson` | `/wp-admin/edit.php?post_type=lesson` | レッスン・活動 |
| `ranking` | `/wp-admin/edit.php?post_type=ranking` | 順位表 |
| `fc_submission` | `/wp-admin/edit.php?post_type=fc_submission` | 入団・スポンサー・一般問い合わせの受付 |

## 管理画面

WordPress管理画面のサイドメニュー「FC大阪CRAVO」から、主要コンテンツの件数、新規登録、一覧を確認できます。
ニュース・選手・試合などの専用項目は、ブロックエディターのメタボックスではなく、投稿タイプごとの専用入力フォームで登録します。公開状態などのWordPress標準操作は引き続き利用できます。
順位表は「順位表 > 一括入力」からチーム別の順位・勝点・試合数・得失点差を同じ表で登録・更新できます。空行への新規追加、既存行の公開状態維持、行単位のゴミ箱移動にも対応しています。

また、テーマ設定画面では以下を管理できます。

- メインカラー
- アクセントカラー
- 英字・日本語キャッチコピー
- グッズショップURL
- Instagram URL
- スクールInstagram URL
- X URL
- YouTube URL
- TikTok URL
- アカデミー公式URL
- GA4測定ID

メニューは「外観 > メニュー」で編集できます。

## 試合の管理項目

試合投稿には以下の項目があります。

- シーズン
- 試合日
- キックオフ時間
- 対戦相手
- HOME / AWAY
- 会場
- 大会名
- 得点
- 失点
- 試合状態（予定・終了・延期・中止）
- 試合レポート本文
- アイキャッチ画像

シーズンは試合投稿とは別に「試合 > シーズン管理」で登録し、試合フォームでは登録済みのシーズンを選択します。既存の試合に入力されているシーズンは、管理画面を開いた際にシーズンとして移行され、試合情報と一覧表示は維持されます。
新しい試合の登録では、直近の試合からシーズン・大会名・会場を入力できます（入力済みの欄は上書きしません）。試合日と対戦相手を入力すると試合名が自動作成され、必要に応じて編集できます。
試合詳細ページでは、日程・対戦カード・スコア・シーズン・大会・会場・レポートを専用レイアウトで表示します。

## 選手・スタッフの管理項目

### 選手

- 選手名
- 英語表記
- 背番号
- ポジション
- プロフィール写真
- 紹介文
- 経歴
- 出身地
- 身長
- 表示順

### スタッフ

- 氏名
- 役職
- プロフィール写真
- 経歴
- 紹介文
- 表示順

## フォーム受付

以下の3種類のフォームをWordPress内で受付できます。

- 入団応募・体験申し込み
- スポンサー問い合わせ
- 一般問い合わせ

送信内容は公開投稿ではなく、管理画面専用の `fc_submission` 投稿として保存されます。
送信時には以下を実行します。

- WordPress Nonce検証
- Honeypotによる簡易スパム対策
- IP単位の短時間レート制限
- 入力値のサニタイズ
- 管理者通知メール
- 応募者・問い合わせ者への自動返信メール
- 個人情報保護のための `private` 保存

## スポンサー・順位表

### スポンサー

- 企業名
- 企業ロゴ
- 企業URL
- 協賛ランク
- 紹介文
- 掲載開始日
- 掲載終了日
- 表示順

### 順位表

- 順位
- 勝点
- 試合数
- 得失点差

## Lovable移行

以下のLovableルートから確認できる本文をWordPress固定ページへ移行しています。

- `/about`
- `/team`
- `/players`
- `/staff`
- `/matches`
- `/schedule`
- `/news`
- `/events`
- `/gallery`
- `/school`
- `/personal`
- `/join`
- `/recruit`
- `/supporters`
- `/sponsor`
- `/partners`
- `/contact`
- `/privacy`
- `/terms`

デザイン・画像・文章のコピーではなく、Lovableで確認できる情報構成をWordPressのデータ設計へ移植しています。

実在しない選手、スポンサー、試合情報、順位を捏造して登録していません。

移行元Lovableサイトは公開停止後に302または301リダイレクトへ切り替えることを想定しています。

## 現在未完成の項目

- フォーム保存期間の自動削除ジョブ
- 個人情報保存期間と削除ジョブ
- reCAPTCHA等の外部スパム連携
- 公式ロゴ以外のクラブ撮影素材
- 試合・選手・スタッフ・スポンサーの実データ
- 順位表の実データ
- Instagram API連携
- GA4 / Search Console設定
- XMLサイトマップの本番設定
- さくらインターネット本番配置

これらの未完成項目を架空データで埋めず、管理画面から正式情報を登録できる構造として実装しています。
