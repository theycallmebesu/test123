<?php  
	require __DIR__ . "/connect.php";

	$sql = "Select m.movie_id, m.title, m.release_year, g.genre_id from mv_movies as m JOIN mv_genres as g  ON m.genre_id=g.genre_id;";
	$c_data = $pdo -> prepare($sql);
	$c_data -> execute();
	$students = $c_data-> fetchAll();

	$errors = [];
	$full_name = '';
	$age = '';
	$course_selected = '';

	if ($_SERVER['REQUEST_METHOD'] === "POST") {
		$full_name = trim($_POST['full_name'] ?? '');
		$age = trim($_POST['age'] ?? '');
		$course_selected = trim($_POST['course_selected'] ?? '');

		if ($full_name === '') {
			$errors[]= "Name cannot be empty.";
		}
		

		$check_id = $pdo -> prepare("SELECT genre_id FROM mv_genres WHERE genre_id = :ID;");
		$check_id -> execute(["ID" => $course_selected]);

		if (!$check_id -> fetch()) {
			$errors[] = "Selected genre doesnot exist";	
		};


		if (!$errors) {
			$add = $pdo -> prepare('INSERT INTO mv_movies (title, release_year, genre_id) VALUES (:name, :age, :course_id);');
			$add -> execute(["name" => $full_name, "age" => $age, "course_id" => $course_selected]);

			header("Location: index.php");
			exit();
		};
	}


?>
<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Fetch</title>
</head>
<body>

	<?php foreach ($errors as $error){ ?>
		<p> <?=htmlspecialchars($error)?> </p>
	<?php } ?>

	<form method="POST">
		<input type="text" name="full_name" placeholder="Full Movie Name">
		<input type="number" name="age" placeholder="release year">
		<input type="number" name="course_selected" placeholder="Genre ID">
		<button type="submit">Submit</button>

	</form>
	<!-- <table>
		<tr> <th>course_id</th> <th>course_name</th> </tr>
		<?php foreach ($students as $student) { ?>
			<tr>
				<td><?=htmlspecialchars($student['genre_id'])?></td>
				<td><?=htmlspecialchars($student[''])?></td>
			</tr>
		<?php } ?>
	</table> -->

	<a href="index.php">Back</a>
</body>
</html>