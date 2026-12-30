<?php 
	require 'connect.php';

	$id = filter_var($_GET['id']??"",FILTER_VALIDATE_INT);
	if($id === false || $id <= 0){
		header("Location:index.php");
		exit;
	}

	$sql = "SELECT movie_id,title,minutes,genre_id from exam_movies WHERE movie_id=?";
	$stmt = $pdo->prepare($sql);
	$stmt -> execute([$id]);
	$movie = $stmt->fetch();

	if(!$movie){
		exit("Movie not found");
	}

	$title = $movie['title'];
	$minutes = $movie['minutes'];
	$genre_id = $movie['genre_id'];
	$error = "";

	if($_SERVER['REQUEST_METHOD'] === "POST"){
		$title = trim($_POST['title']??"");
		$minutes = trim($_POST['minutes']??"");
		$genre_id = trim($_POST['genre_id']??"");

		if($title === "" || mb_strlen($title) > 100){
			$error = "Title has an error";
		}elseif(!is_numeric($minutes)||$minutes==="" || (int)$minutes < 0){
			$error = "Minutes has an error";
		}elseif($genre_id === "null"){
			$error = "Genre has an error";
		}else{
			try{
				$sql = "UPDATE exam_movies
					SET title = ?, minutes= ?, genre_id = ?
					WHERE movie_id = ?;";
				$stmt = $pdo -> prepare($sql);
				$stmt -> execute([$title,$minutes,$genre_id,$id]);

				header("Location:index.php");
				exit;
			}catch(PDOException $e){
				exit($e);
			}
		}
	}
?>

<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Edit</title>
</head>
<body>
	<header><h1>Edit</h1></header>
	<main>
	<form method="post">
			<label for="title">Title</label><input type="text" name="title" id="title" value="<?=htmlspecialchars($title)?>">
			<label for="minutes">Minute</label><input type="number" name="minutes" id="minutes" value="<?=htmlspecialchars($minutes)?>">
			<label for="genre_id">Choose a genre:</label>
			<select name="genre_id" id="genre_id" value="<?=htmlspecialchars($genre_id)?>">
				<option value="">Select a genre</option>
				<option value="1" <?=$genre_id == 1 ?"selected":""?>>Romance</option>
				<option value="2" <?=$genre_id == 2 ?"selected":""?>>Comedy</option>
				<option value="3" <?=$genre_id == 3 ?"selected":""?>>Horror</option>
			</select>
			<button type="submit">Edit</button>
		</form>
		<span id="error">
		<?=htmlspecialchars($error)?></span>
	</main>
</body>
</html>