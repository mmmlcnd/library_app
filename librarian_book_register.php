<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>資料の登録・削除</title>
</head>
<body>

    <h1>資料の追加・削除</h1>

    <!-- 新資料登録フォーム -->
    <h2>資料の追加</h2>
    <form>
        <label for="title">タイトル：</label>
        <input type="text" name="title" id="title" required>

        <label for="author">著者：</label>
        <input type="text" name="author" id="author" required>

        <label for="isbn">ISBN：</label>
        <input type="text" name="isbn" id="isbn">

        <label for="publisher">出版社：</label>
        <input type="text" name="publisher" id="publisher">

        <label for="year">出版年：</label>
        <input type="number" name="year" id="year" min="1000" max="9999">

        <label for="category">カテゴリー：</label>
        <input type="text" name="category" id="category">

        <button type="submit">資料を追加する</button>
    </form>

    <!-- 新採番ルールID登録フォーム -->
    <h2>資料の新ID付与</h2>
    <form>
        <label for="legacy_book_id">旧ID：</label>
        <input type="text" name="legacy_book_id" id="legacy_book_id">

        <button type="submit">資料を表示する</button>
    </form>

    <!-- 削除フォーム -->
    <h2>資料の削除</h2>
    <form>
        <label for="book_id">ID：</label>
        <input type="text" name="book_id" id="book_id">

        <button type="submit">削除する資料を表示する</button>
    </form>

    <a href="login_librarian.php">「ログイン」画面へ戻る</a>

</body>
</html>
