# security-app-practice

## 概要

COACHTECH 教材 10-6-6: Webセキュリティハンズオン演習で作成した成果物です。

- 1.コントローラ「ContactController.php」の作成
- 2.ルーティング　web.phpの作成

## 使用技術

- PHP 8.5.5
- Laravel 10.50.2
- Laravel Sail / Docker（開発環境）

## 学んだこと

- CSRF保護「@csrf」の役割
- XSS対策 {{ }}構文の役割

## 動作確認

・動作確認URL: http://localhost/contact
　　→画面の正常動作を確認　済

・ブレードを修正して以下を確認
　　→@csrfを削除して送信すると419 Page Expiredエラーになる（CSRF保護の確認）
　　　⇒「419　ページ有効期限切れ」を確認
　　→ メッセージ欄に<script>alert('XSS')</script>を入力しても実行されない（XSS対策の確認）
　　　⇒ 送信完了画面に以下のように表示されることを確認

```
--------------------------------------------
メッセージ：
<script>alert('XSS')</script>
--------------------------------------------
```

## 動作確認のスクショ

![テスト実行結果](result.png)
