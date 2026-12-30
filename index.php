<?php
require 'connect.php';

$title = "";
$minutes = "";
$genre_id = "";
$error = "";

if($_SERVER['REQUEST_METHOD'] === "POST"){
	$title = trim($_POST['title']??"");
	$minutes = trim($_POST['minutes']??"");
	$genre_id = trim($_POST['genre_id']??"");

	if($title === "" || mb_strlen($title) > 100){
		$error = "Title has an error";
	}elseif(!is_numeric($minutes) || is_null($minutes)){
		$error = "Minutes has an error";
	}elseif($genre_id === ""){
		$error = "Genre is not selected";
	}else{
		try{
			$sql = "INSERT INTO exam_movies(title,minutes,genre_id) VALUES (?,?,?)";
			$stmt = $pdo -> prepare($sql);
			$stmt -> execute([$title,$minutes,$genre_id]);

			header("Location:index.php");
			exit;
		}catch(PDOException $e){
			exit($e);
		}
	}
}

$sql = "SELECT movie_id,title,minutes,genre_name from exam_movies JOIN exam_genres ON exam_movies.genre_id = exam_genres.genre_id";
$stmt = $pdo->query($sql);
$movies = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Herald Movies</title>
	<link rel="stylesheet" href="styles.css"/>
</head>
<body>
	<header><h1>Herald Movies</h1></header>
	<main>
		<section>
		<form method="post">
			<span class="input"><label for="title">Title: </label><input type="text" name="title" id="title" value="<?=htmlspecialchars($title)?>"></span>
			<span class="input"><label for="minutes">Minute: </label><input type="number" name="minutes" id="minutes" value="<?=htmlspecialchars($minutes)?>"></span>
			<span class="input">
			<label for="genre">Choose a genre: </label>
			<select name="genre_id" id="genre_id" value="<?=htmlspecialchars($genre_id)?>">
				<option value="">Select a genre</option>
				<option value="1">Romance</option>
				<option value="2">Comedy</option>
				<option value="3">Horror</option>
			</select>
		</span>
			<button type="submit">Add Movie</button>
		</form>
		<?php if($error !== ""):?>
		<span id="error">Error: 
		<?=htmlspecialchars($error)?></span>
	<?php endif; ?>
	</section>
	<section class="table">
		<h2>Movies List (In Table format)</h2>
		<table>
				<th>Title</th>
				<th>Minutes</th>
				<th>Genre</th>

				<?php foreach ($movies as $movie): ?>
					<tr>
					<td><?=htmlspecialchars($movie['title'])?></td>
					<td><?=htmlspecialchars($movie['minutes'])?></td>
					<td><?=htmlspecialchars($movie['genre_name'])?></td>
					<td><a href="edit.php?id=<?=htmlspecialchars($movie["movie_id"])?>">Edit</a></td>
					<td><a href="delete.php?id=<?=htmlspecialchars($movie["movie_id"])?>">Delete</a></td>
					<tr>
				<?php endforeach;?>
		</table>
	</section>
	<section class="card-container">
		<h2>Movies List (In Card format)</h2>
		<div class="container">
			<?php foreach ($movies as $movie): ?>
				<div class="card">
					<span><i class="input-label">Title:</i> <span><?=htmlspecialchars($movie['title'])?></span></span>
					<span><i class="input-label">Minutes:</i> <span><?=htmlspecialchars($movie['minutes'])?></span></span>
					<span><i class="input-label">Genre:</i> <span><?=htmlspecialchars($movie['genre_name'])?></span></span>
				</div>
			<?php endforeach;?>
		</div>
	</section>
	</main>
</body>
</html>