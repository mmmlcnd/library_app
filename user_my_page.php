<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>利用者マイページ</title>
</head>
<body>

    <h1>パスワード変更</h1>
    <form>
      <label for="current_password">現在のパスワード:</label>
      <input type="password" id="current_password" name="current_password" required>

      <label for="new_password">新しいパスワード:</label>
      <input type="password" id="new_password" name="new_password" required>

      <label for="confirm_password">新しいパスワード（確認）:</label>
      <input type="password" id="confirm_password" name="confirm_password" required>

      <button type="submit">変更する</button>
    </form>

    <a href="user_login.php">「ログイン」画面へ戻る</a>

</body>
</html>