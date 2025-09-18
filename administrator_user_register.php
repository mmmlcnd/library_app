<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <user_email_adress>利用者の登録・削除</user_email_adress>
</head>
<body>

    <h1>利用者の追加・削除</h1>

    <!-- 新資料登録フォーム -->
    <h2>利用者の追加</h2>
    <form>

        <label for="user_email_adress">メールアドレス：</label>
        <input type="text" name="user_email_adress" id="user_email_adress" required>

        <label for="user_name">氏名：</label>
        <input type="text" name="user_name" id="user_name" required>

        <label for="user_highschool">所属高校：</label>
        <input type="text" name="user_highschool" id="user_highschool" required>

        <label for="user_school_year">学年：</label>
        <input type="text" name="user_school_year" id="user_school_year" required>

        <button type="submit">利用者を追加する</button>
    </form>


    <!-- 削除フォーム -->
    <h2>利用者の削除</h2>
    <form>
        <label for="user_email_adress">メールアドレス：</label>
        <input type="text" name="user_email_adress" id="user_email_adress" required>

        <button type="submit">削除する利用者を表示する</button>
    </form>

    <a href="login_librarian.php">「ログイン」画面へ戻る</a>

</body>
</html>