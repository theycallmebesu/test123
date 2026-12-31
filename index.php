<?php  
    require __DIR__ . "/connect.php";

    $sql = "Select m.movie_id, m.title, m.release_year, g.genre_id from mv_movies as m JOIN mv_genres as g  ON m.genre_id=g.genre_id;";

    $c_data = $pdo -> prepare($sql);
    $c_data -> execute();
    $students = $c_data-> fetchAll();

?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Fetch</title>
</head>
<body>
    <table>
        <tr> <th>movie ID</th> <th>title</th> <th>release year</th> <th>genre ID</th>  <th>actions</th> </tr>
        <?php foreach ($students as $student) { ?>
            <tr>
                <td><?=htmlspecialchars($student['movie_id'])?></td>
                <td><?=htmlspecialchars($student['title'])?></td>
                <td><?=htmlspecialchars($student['release_year'])?></td>
                <td><?=htmlspecialchars($student['genre_id'])?></td>
                <!-- <td><?=htmlspecialchars($student['course_name'])?></td>
                <td><?=htmlspecialchars($student['credits'])?></td> -->
                <td>
                    <a href="edit.php?id=<?=(int) $student['genre_id']?>">Edit</a>
                    <a href="delete.php?id=<?=(int) $student['genre_id']?>">Delete</a>
                </td>
            </tr>
        <?php } ?>
    </table>

    <a href="add.php">Add a Movie</a>
</body>
</html>