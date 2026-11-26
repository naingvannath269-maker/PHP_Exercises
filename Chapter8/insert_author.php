<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Insert data to database</title>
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
    <h1>Insert data to database</h1>
    <?php
        require_once "import/db.php";

        if(isset($_POST['submit'])){
            $name = $_POST['author_name'];
            $email = $_POST['author_email'];
            $sex = $_POST['author_sex'];

            $sql = "INSERT INTO author (author_name,author_sex,author_email) VALUES (:name, :sex, :email)";
            $stmt = $pdo->prepare($sql);
            $stmt->bindParam(':name', $name);
            $stmt->bindParam(':sex', $sex);
            $stmt->bindParam(':email', $email);

            if($stmt->execute()){
                echo "Data inserted successfully!";
            } else {
                echo "Error inserting data.";
            }
        }
    ?>
    <form method="POST" action="">
        <label for="author_name">Name:</label>
        <input type="text" name="author_name" id="author_name" required>
        <label for="author_sex">Sex:</label>
        <select name="author_sex" id="author_sex" required>
            <option value="Male">Male</option>
            <option value="Female">Female</option>
        </select>
        <label for="author_email">Email:</label>
        <input type="email" name="author_email" id="author_email" required>
        <button type="submit" name="submit">Insert</button>
    </form>
</body>
</html>