# 目次
- [概要](#概要)
- [デモ・スクリーンショット](#デモスクリーンショット)
- [使用技術](#使用技術)
- [機能・特徴](#機能特徴)
- [ER図](#ER図)
- [利用手順](#利用手順)
- [環境構築手順](#環境構築手順)
- [初期データ](#初期データ)
- [学習メモ](#学習メモ)
- [作成者](#作成者)

# 概要
旅行の写真や、旅行中に入手したチケットなどをデジタルアルバムとして保存できるアプリです。

写真・チケット・訪れた都市（地図上に📍）・ToDoリスト・日記を記録し、旅行の思い出をデジタルに保存できます。
47都道府県を制覇しましょう！！

# デモ・スクリーンショット

# 使用技術
- PHP8.5.12
- Laravel 10
- MySQL
- React
- JavaScript
- HTML
- CSS
- Docker(Laravel sail)

# 機能・特徴
- 📷 写真、チケットやパンフレットをアップロードできる
- 📝 旅行中のToDo、日記を書き残せる
- 🗾 都道府県ごとに思い出を管理できる
- 📖 1旅行中につき1見開きでデータを保存する
- 📃 複数回訪れた場所はページが追加される
- 📋 都道府県ごとのWishリストを作成できる

# ER図
![ER図](docs/ER図.png)

※docs/ER図.pngを参照してください

# 利用手順
### 過去の記録の閲覧方法
- index画面では都道府県が表示されている。
- 訪れたことのある都道府県は、都道府県の形の中にユーザーが選択した写真を挿入することができる。
- 都道府県を押すとその都道府県の記録一覧画面へ推移する。
- 一覧画面から任意の記録を選択すると詳細画面へ推移する。
- 1旅行につき1見開きずつ記録が表示される。
- 写真は見開き1ページにつき4枚ずつ表示される。

### 記録の新規作成方法
- 都道府県の記録一覧画面の「✈　旅行を追加する」から新規作成画面へ推移する
- 各項目を入力し、保存ボタンを押す

# 環境構築手順

## 前提条件
- Git
- Docker Desktop
- Docker Compose

### リポジトリをクローン
```bash
git clone https://github.com/nara773work/HabitTracker
```

### ディレクトリに移動
```bash
cd ディレクトリ名
```

### 環境変数を設定
```bash
cp .env.example .env
```

### コンテナの起動
```bash
./vendor/bin/sail up -d
```

### PHPの依存関係のインストール
```bash
./vendor/bin/sail composer install
```

### アプリケーションキーを作成
```bash
./vendor/bin/sail artisan key:generate
```

### JavaScriptの依存関係をインストール
```bash
./vendor/bin/sail npm install
```

### DB作成・初期データ投入 
```bash
sail artisan migrate:fresh --seed
```
※初期データが不要な場合は以下のコマンドを実行してください

```bash
sail artisan migrate:fresh 
```

### Viteを起動
```bash
./vendor/bin/sail npm run dev
```

### リンクを作成する
```bash
sail artisan storage:link
```

### コードの整列
```bash
sail pint
```

### URL
以下のURLをブラウザで開き、ページが正常に表示されたら成功です。
http://localhost/47memories

### コンテナの停止
```bash
./vendor/bin/sail down
```

# 初期データ

# 学習メモ
### 学習したこと
- 外部キーを付けるのは子テーブルのほう
- 「create($request->validated())」で検証済みの値を使うという書き方になる

### 今後の改善予定

# 作成者
[奈良 那々美]-初心者エンジニア/ 作成期間:2026.12.03~12.25

