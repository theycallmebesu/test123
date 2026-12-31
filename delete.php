<?php  
	require __DIR__ . "/connect.php";

	$id = $_GET['id'] ?? '';

	if (!$id) {
		header("Location: index.php");
		exit();
	};

	$sql = $pdo -> prepare("Select m.movie_id, m.title, m.release_year, g.genre_id from mv_movies as m JOIN mv_genres as g  ON m.genre_id=g.genre_id WHERE movie_id= :ID");	
	$sql -> execute(["ID" => $id]);
	$students = $sql -> fetch();

	if (!$students) {
		header("Location: index.php");
    	exit();
	};

	if ($_SERVER['REQUEST_METHOD'] === "POST") {
		$del = $pdo -> prepare("DELETE FROM mv_movies WHERE movie_id = :ID;");
		$del -> execute(["ID" => $id]);

		header("Location: index.php");
    	exit();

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
	<h1>Delete Student?</h1>
	<p>Are you sure you want to delete student: <?=htmlspecialchars($students['movie_id'])?> from course: <?=htmlspecialchars($students['title'])?> ?</p>
	<form method="POST">
		<button type="submit">Delete</button>
	</form>

	<a href="index.php">Cancel</a>
</body>
</html>
