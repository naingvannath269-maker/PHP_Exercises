<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Insert Book to database</title>
    <style>
        form {
            display: flex;
            flex-direction: column;
            width: 300px;
        }
        label, input, select, button {
            margin-bottom: 10px;
        }
    </style>
</head>
<body>
    <?php
        require_once "import/db.php";
        if(isset($_POST['submit'])){
            $title = $_POST['book_title'];
            $author_id = $_POST['book_author'];
            $publication_date = $_POST['publication_date'];

            $sql = "INSERT INTO book (book_title, author_id, publication_date) VALUES (:title, :author_id, :publication_date)";
            $stmt = $pdo->prepare($sql);
            $stmt->bindParam(':title', $title);
            $stmt->bindParam(':author_id', $author_id);
            $stmt->bindParam(':publication_date', $publication_date);

            if($stmt->execute()){
                echo "Book inserted successfully!";
            } else {
                echo "Error inserting book.";
            }
        }
    ?>
    <form method="POST" action="">
        <label for="book_title">Book Title:</label>
        <input type="text" name="book_title" id="book_title" required>
        <label for="book_author">Book Author:</label>
        <?php
            $sql = "SELECT * FROM author";
            $stmt = $pdo->prepare($sql);
            $stmt->execute();
            $authors = $stmt->fetchAll(PDO::FETCH_ASSOC);
            echo '<select name="book_author" id="book_author" required>';
            foreach ($authors as $author) {
                echo '<option value="' . $author['author_id'] . '">' . $author['author_name'] . '</option>';
            }
            echo '</select>';
        ?>
        <label for="publication_date">Publication Date:</label>
        <input type="date" name="publication_date" id="publication_date">
        <button type="submit" name="submit">Insert</button>
    </form>
</body>
</html>