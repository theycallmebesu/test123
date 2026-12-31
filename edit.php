<?php  
	require __DIR__ . "/connect.php";

	$id = $_GET['id'] ?? '';

	if (!$id) {
		header("Location: index.php");
		exit();
	};

	$courses = $pdo -> query("SELECT * FROM mv_movies;") -> fetchAll();

	$sql = $pdo -> prepare("SELECT * FROM mv_movies WHERE genre_id = :ID;");
	$sql -> execute(["ID" => $id]);
	$students = $sql -> fetch();

	$errors = [];
	$full_name = '';
	$age = '';
	$course_selected = '';

	if ($_SERVER['REQUEST_METHOD'] === "POST") {
		$full_name = trim($_POST['full_name'] ?? '');
		$age = trim($_POST['age'] ?? '');
		$course_selected = trim($_POST['course_selected'] ?? '');

		if ($full_name === '') {
			$errors[]= "Movie Name cannot be empty.";
		}
		

		$check_id = $pdo -> prepare("SELECT movie_id FROM mv_movies WHERE movie_id = :ID;");
		$check_id -> execute(["ID" => $course_selected]);

		if (!$check_id -> fetch()) {
			$errors[] = "Selected course doesnot exist";	
		};


		if (!$errors) {
			$add = $pdo -> prepare('UPDATE mv_movies SET movie_id = :name, title = :age, release_year = :course WHERE movie_id = :id;');
			$add -> execute(["name" => $full_name, "age" => $age, "course" => $course_selected, "id" => $id]);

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
		<input type="text" name="full_name" value="<?=htmlspecialchars($students['movie_id'])?>">
		<input type="text" name="age" value="<?=htmlspecialchars($students['title'])?>">
		<input type="number" name="course_selected" value="<?=htmlspecialchars($students['genre_id'])?>">
		<button type="submit">Submit</button>

	</form>
	<table>
		<tr> <th>course_id</th> <th>course_name</th> </tr>
		<?php foreach ($courses as $course) { ?>
			<tr>
				<td><?=htmlspecialchars($course['movie_id'])?></td>
				<td><?=htmlspecialchars($course['title'])?></td>
			</tr>
		<?php } ?>
	</table>

	<a href="index.php">Back</a>
</body>
</html>
