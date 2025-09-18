<!DOCTYPE html>
<html lang="ja">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>管理者ログイン</title>
  </head>
  <body>
    <h1>ログイン</h1>
    <form>
      <label for="administrator_id">管理者ID：
      </label>
      <input type="text" id="administrator_id" name="administrator_id" required>

      <label for="administrator_password">パスワード：</label>
      <input type="password" id="administrator_password" name="administrator_password" required>

      <button type="submit">ログイン</button>
    </form>
  </body>
</html>
