# デザインシステム設計ガイド

## 1. 目的と基本原則

デザインシステムは、ブランドの意図を一貫したUIと実装に結び付ける共有基盤である。色や部品の一覧に留めず、利用者の課題、操作の意味、実装規約、アクセシビリティをデザイナーと開発者が共有できるようにする。

### 1.1 デザイン原則

- **目的に沿う:** 装飾より、利用者が情報を理解してタスクを完了することを優先する。
- **一貫性を保つ:** 同じ意味・操作には同じ視覚表現、文言、挙動を使う。
- **階層を明確にする:** 重要度は色だけでなくサイズ、位置、余白、ラベルでも伝える。
- **必要な範囲で柔軟にする:** 共通ルールを基盤にし、例外は目的と理由を明確にする。
- **アクセシブルにする:** WCAG 2.2 AAを目標に、コントラスト、キーボード操作、読み上げ、拡大表示を設計段階から考慮する。
- **実装可能性を守る:** トークンとコンポーネントは実際の技術スタックで再利用・検証できる形にする。

### 1.2 ブランドとUIの一貫性

ブランド色や書体をそのまま全UIに適用するのではなく、背景、本文、操作、状態など役割に翻訳する。ブランドらしさと可読性が競合するときは、可読性と操作の明確さを優先する。FC大阪CRAVOではピンク `#E30098` と水色 `#6DC9F2` をブランド色として扱い、薄い背景色と濃い本文色を併用する。水色上の白文字や、コントラスト不足の小さな文字は避け、実際の組み合わせを測定する。

## 2. デザイントークン

### 2.1 管理方針

1. 生の値（primitive）と用途を表す意味ベース（semantic）トークンを分ける。
2. UIでは可能な限り意味ベーストークンを参照する。たとえば `--color-brand-pink` ではなく、用途に応じて `--color-action-primary` や `--color-text-primary` を使う。
3. 色、間隔、形状などの値をコンポーネントごとに重複定義しない。テーマ変更やブランド変更はトークン層で行う。
4. 新しい値を増やす前に既存スケールで代用できないか確認し、例外には理由を記録する。
5. ダークテーマを提供する場合も同じ意味ベース名を維持し、値だけ切り替える。

### 2.2 トークンの分類と目安

| 分類 | 意味ベーストークン例 | 用途・決め方 |
|---|---|---|
| プライマリーカラー | `--color-action-primary`, `--color-action-primary-hover` | 主操作・主要リンク。ブランド色を使う場合は文字とのコントラストを確認する。 |
| セカンダリーカラー | `--color-action-secondary`, `--color-surface-accent` | 補助操作や水色などの広い面。情報の主役を奪わない彩度にする。 |
| アクセントカラー | `--color-accent` | 限定的な強調。ブランド色と状態色を混同しない。 |
| 背景色 | `--color-bg`, `--color-surface`, `--color-surface-muted` | ページ、コンテンツ面、控えめな領域を区別する。 |
| テキストカラー | `--color-text-primary`, `--color-text-secondary`, `--color-text-inverse` | 本文、補足、濃色面上の文字。背景とのコントラストを検証する。 |
| ボーダーカラー | `--color-border`, `--color-border-strong` | 区切りと入力境界。色だけに頼らず形状やラベルも利用する。 |
| 成功・警告・エラー | `--color-status-success`, `--color-status-warning`, `--color-status-error`, `--color-status-info` | 意味の明確な色とテキスト・アイコンを併用し、ブランド色とは分離する。 |
| スペーシング | `--space-1`〜`--space-8` | 4pxを基準とした例: 4, 8, 12, 16, 24, 32, 48, 64px。密度と画面幅で選ぶ。 |
| 角丸 | `--radius-sm`, `--radius-md`, `--radius-lg`, `--radius-pill` | 小さな入力、標準面、大きな面、完全な円形に限定して使う。 |
| シャドウ | `--shadow-sm`, `--shadow-md`, `--shadow-overlay` | 階層・浮遊を示す箇所に限定する。境界線の代用として濫用しない。 |
| ボーダー | `--border-width`, `--border-width-strong`, `--border-style` | 通常は1pxの実線。フォーカスは別の明瞭なリングで表す。 |
| Z-index | `--z-base`, `--z-sticky`, `--z-dropdown`, `--z-overlay`, `--z-toast` | 層の用途ごとに段階化し、局所的な巨大値を避ける。 |
| アニメーション | `--duration-fast`, `--duration-normal`, `--duration-slow`, `--ease-standard` | 例: 120ms, 200ms, 300ms。状態変化は短く、動きを減らす設定に対応する。 |

### 2.3 CSSカスタムプロパティ例

以下は初期値の例であり、実際のブランドガイドやコントラスト測定に合わせて決定する。

```css
:root {
  /* Primitive palette */
  --palette-pink: #e30098;
  --palette-sky: #6dc9f2;
  --palette-pink-soft: #fff1f8;
  --palette-sky-soft: #eaf8fd;
  --palette-ink: #20232a;
  --palette-muted: #5b6470;
  --palette-white: #fff;
  --palette-line: #d9e0e5;
  --palette-green: #176b45;
  --palette-amber: #805500;
  --palette-red: #b42318;

  /* Semantic tokens */
  --color-bg: var(--palette-white);
  --color-surface: var(--palette-white);
  --color-surface-muted: #f6f8f9;
  --color-surface-accent: var(--palette-sky-soft);
  --color-text-primary: var(--palette-ink);
  --color-text-secondary: var(--palette-muted);
  --color-text-inverse: var(--palette-white);
  --color-action-primary: var(--palette-pink);
  --color-action-primary-hover: #bd007e;
  --color-action-secondary: var(--palette-sky);
  --color-border: var(--palette-line);
  --color-border-strong: #89939d;
  --color-status-success: var(--palette-green);
  --color-status-warning: var(--palette-amber);
  --color-status-error: var(--palette-red);
  --color-focus: #174ea6;

  --space-1: 0.25rem;
  --space-2: 0.5rem;
  --space-3: 0.75rem;
  --space-4: 1rem;
  --space-6: 1.5rem;
  --space-8: 2rem;
  --radius-sm: 0.25rem;
  --radius-md: 0.5rem;
  --radius-lg: 0.75rem;
  --radius-pill: 999px;
  --border-width: 1px;
  --shadow-sm: 0 1px 3px rgb(20 30 40 / 12%);
  --shadow-md: 0 8px 24px rgb(20 30 40 / 16%);
  --z-sticky: 100;
  --z-dropdown: 200;
  --z-overlay: 300;
  --z-toast: 400;
  --duration-fast: 120ms;
  --duration-normal: 200ms;
  --duration-slow: 300ms;
  --ease-standard: cubic-bezier(0.2, 0, 0, 1);
}

:focus-visible {
  outline: 3px solid var(--color-focus);
  outline-offset: 2px;
}

@media (prefers-reduced-motion: reduce) {
  *,
  *::before,
  *::after {
    scroll-behavior: auto !important;
    animation-duration: 0.01ms !important;
    animation-iteration-count: 1 !important;
    transition-duration: 0.01ms !important;
  }
}
```

WCAGのコントラスト比は通常テキストで4.5:1以上、大きな文字で3:1以上を目安に測定する。UI部品やフォーカス表示にも十分な識別性を確保し、色の見え方は実際の背景と状態で検証する。

## 3. コンポーネント設計

各部品は目的、操作、状態、エラー時の挙動を定めてから実装する。状態色だけで意味を伝えず、テキスト・アイコン・形状を補助的に使う。

| コンポーネント | 用途・設計ルール | 主な状態・実装上の注意 |
|---|---|---|
| Button | その場の操作を実行する。遷移はリンクにする。主・副・危険操作の優先順位を示す。 | default, hover, focus, active, disabled, loading。`button`を使い、フォーム内は適切な`type`を指定。連打を防ぎ、処理中も名前を維持する。 |
| Input | 短い一行の入力。ラベル、形式、必須、補足を近接させる。 | empty, filled, focus, invalid, disabled, readonly。適切な`type`と`autocomplete`を設定し、エラーを`aria-describedby`で関連付ける。 |
| Select | 限られた選択肢から単一値を選ぶ。項目が多い場合は検索可能な選択UIを検討する。 | placeholder, selected, focus, invalid, disabled。ネイティブ`select`を優先し、独自UIではキーボード操作と読み上げを実装する。 |
| Checkbox | 独立した複数選択や同意。選択肢ごとのラベルを明示する。 | unchecked, checked, indeterminate, focus, disabled, invalid。親ラベルでクリック領域を広げ、グループには`fieldset`/`legend`を使う。 |
| Radio | 同じ選択肢群から一つを選ぶ。選択肢の比較を見せる。 | unchecked, checked, focus, disabled, invalid。共通の`name`とグループ名を設定し、複数選択には使わない。 |
| Toggle | 二値設定を即時に切り替える。変更がすぐ反映される設定向け。 | on, off, focus, disabled, pending。状態名をラベルで示す。確認が必要な操作やフォーム送信前の選択にはcheckboxを使う。 |
| Textarea | 複数行の自由入力。予想文字数、上限、必要な書式を伝える。 | empty, filled, focus, invalid, disabled。長さ制限は明示し、内容を黙って切り捨てない。 |
| Form | 関連入力をまとめ、送信と検証を行う。順序は利用者の作業順にする。 | pristine, editing, submitting, success, error。各入力にラベル、必須表示、エラー要約を設け、サーバー側検証も行う。 |
| Card | 独立した情報または操作のまとまりを表す。情報をすべてカード化しない。 | hover/focusはカード全体が操作可能な場合のみ。見出し構造を保ち、ネストした操作を混乱させない。 |
| Modal | 現在の作業を一時的に中断する短いタスクに使う。 | opening, open, closing。名前付け、フォーカス移動・閉じた後の復帰、Escape、背景操作制御を実装する。長い内容や主要ナビゲーションには使わない。 |
| Dialog | 確認・判断を求める対話。破壊的操作は結果を具体的に説明する。 | open, busy, error。`dialog`/`alertdialog`の意味を適切に使い、初期フォーカスとボタン順を慎重に決める。 |
| Dropdown | 補助アクションや選択肢を一時表示する。単一選択・メニュー・コンボボックスを区別する。 | open/closed, focused, selected, disabled。Escape、矢印キー、外側クリック、フォーカス復帰を扱う。 |
| Navigation | ページまたは画面間を移動するリンク群。現在地を示す。 | default, current, focus, expanded。`nav`に識別名を付け、現在ページを`aria-current="page"`で示す。 |
| Header | ブランド、主要操作、グローバルナビをまとめる。 | sticky時も本文を隠さず、狭幅で操作を維持する。ロゴの代替テキストとスキップリンクを考慮する。 |
| Sidebar | 補助ナビや関連情報を配置する。階層と現在地を明示する。 | expanded/collapsed, current, focus。小画面ではドロワー等に再構成し、キーボードから開閉可能にする。 |
| Breadcrumb | ページ階層内の上位へ戻る経路を示す。 | 現在位置はリンクにしない。`nav`と`aria-label`を使い、モバイルでは過剰に幅を使わない。 |
| Tabs | 同一文脈のパネルを切り替える。選択によりURLや状態を維持すべきか決める。 | selected, focus, disabled。WAI-ARIA Tabs Patternに沿って矢印キーとパネル関連付けを実装する。長い選択肢には使わない。 |
| Table | 行列でデータを比較する。列見出しと単位を明確にする。 | sort, selected, loading, empty。`table`, `th`, `scope`を使い、モバイルでは列選択・優先度調整などを検討する。 |
| Pagination | 大量データのページ移動。件数や現在範囲を示す。 | current, disabled, focus, loading。現在ページをプログラム的にも示し、前後だけでなく移動先を理解できるようにする。 |
| Badge | 短いカテゴリや状態を補足する。 | 状態を色だけで示さず、短いラベルを付ける。アクション可能な見た目にしない。 |
| Alert | ページ内に重要な状態・結果を表示する。 | info, success, warning, error。見出しと次の行動を示し、緊急度に応じて`role`を選択する。 |
| Toast | 一時的な操作結果を非遮断で知らせる。 | success, error, dismissible。読み上げ可能にし、時間だけで消えて重要情報を失わせない。重要なエラーは永続表示する。 |
| Tooltip | 不明瞭なアイコン等の短い補足を示す。 | hover/focusで表示し、Escape等で閉じる。必須情報や操作可能な内容をTooltipだけに隠さない。 |
| Avatar | 人物・チームの識別を補助する。 | 画像、イニシャル、汎用代替を用意する。装飾画像なら空alt、識別情報なら適切な名前を提供する。 |
| Loading | 非同期処理中であることと対象を示す。 | 短時間なら小さな状態表示、長時間なら進捗・待機の説明を出す。レイアウトの跳ねを抑え、必要に応じて`aria-busy`を使う。 |
| Empty State | データがない理由と次の行動を示す。 | 初回、検索結果なし、権限不足などを区別する。関連する説明と実行可能な次の操作を示す。 |

## 4. コンポーネント化と保守性

### 4.1 Atomic Designの活用

Atomic Designは厳格な階層を作るためではなく、再利用の粒度を考える補助枠として使う。

- **Atoms:** Button、Input、Badge、アイコンなど、最小の意味ある部品。
- **Molecules:** FormField、検索入力、ナビゲーション項目など、少数部品の機能的なまとまり。
- **Organisms:** Header、フォーム、データテーブルなど、画面上で独立した領域。
- **Templates / Pages:** コンテンツ配置と画面固有データを結び付ける層。

プロジェクト固有のフレームワーク構造を優先し、階層名を導入すること自体を目的にしない。

### 4.2 責務、Props、variant、状態

- コンポーネントは一つの明確なUI責務を持ち、データ取得・ビジネスルール・表示を不必要に混在させない。
- Propsは利用者が決めるべき差だけを公開する。内部DOM属性の転送、必須/任意、イベントの意味を型で表現する。
- `variant`は意味のある少数の選択肢（`primary`, `secondary`, `danger`等）に限定する。任意の色や寸法を無制限に渡すAPIは避ける。
- UI状態の所有者を決める。単一コンポーネントの状態は局所管理し、複数部品で共有する必要がある場合だけ上位へ持ち上げる。
- 状態ごとに表示・操作・アクセシビリティ属性を揃え、見た目だけのdisabledやloadingにしない。

### 4.3 再利用の判断と分割しすぎ防止

複数箇所で同じ意味・挙動・変更理由を持つUI、またはテスト・アクセシビリティ対応を集約する価値のあるUIは共通化する。単に数行を抽出するだけで独自APIや複雑なPropsが増えるなら、局所実装の方が保守しやすい場合がある。画面固有のレイアウトは、十分な共通性が確認できるまでページ側に置く。コンポーネント数より、変更理由のまとまりと理解しやすさを基準にする。

## 5. デザイン品質とレビュー

- **視覚的階層:** ページの主目的、主要操作、補助情報が見た目から判別できる。
- **余白の統一:** 定義済みのスペーシングスケールを使い、関連要素と異なるグループの距離を区別する。
- **情報の優先順位:** 見出し、並び、強調、詳細の開閉がタスク順に合っている。
- **コントラスト・視認性:** 本文、状態、フォーカス、無効状態を実背景で確認する。小さい文字や薄い境界線を読み取りにくくしない。
- **操作性:** 押せる要素が押せると分かり、押した結果が予測可能で、処理中・成功・失敗が通知される。
- **アクセシビリティ:** セマンティックHTML、ラベル、キーボード操作、読み上げ、拡大、動きを減らす設定を確認する。

### 実装・レビュー用チェックリスト

- [ ] デザイン原則、ブランドの役割、利用者の主要タスクが説明できる。
- [ ] UI色は意味ベーストークン経由で指定され、類似の値が重複していない。
- [ ] 本文・操作・状態・フォーカスのコントラストを実測した。
- [ ] スペーシング、角丸、ボーダー、影、Z-index、モーションに一貫したスケールがある。
- [ ] 各コンポーネントの用途、Props、状態、エラー挙動が明確である。
- [ ] リンクとボタンを用途に応じて使い分け、すべての操作が機能する。
- [ ] キーボード操作、読み上げ、フォーカス復帰、フォームエラーを確認した。
- [ ] 共通化は変更理由と利用箇所に基づき、過度な抽象化を避けた。
- [ ] Loading、Empty、Error、Success、Disabledの表示が必要な箇所に揃っている。
- [ ] `prefers-reduced-motion`、レスポンシブ、テーマ切替の要件を確認した。