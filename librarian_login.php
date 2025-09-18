<!DOCTYPE html>
<html lang="ja">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>司書ログイン</title>
  </head>
  <body>
    <h1>ログイン</h1>
    <form>
      <label for="librarian_id">司書ID：
      </label>
      <input type="text" id="librarian_id" name="librarian_id" required>

      <label for="librarian_password">パスワード：</label>
      <input type="password" id="librarian_password" name="librarian_password" required>

      <button type="submit">ログイン</button>
    </form>
  </body>
</html>
