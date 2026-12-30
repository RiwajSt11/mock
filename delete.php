<?php 
	require 'connect.php';

	$id = filter_var($_GET['id']??"",FILTER_VALIDATE_INT);
	if($id === false || $id <= 0){
		header("Location:index.php");
		exit;
	}

	try {
	  $sql = "DELETE FROM exam_movies WHERE movie_id=?";
	  $stmt = $pdo -> prepare($sql);
	  $stmt -> execute([$id]);
	  header("Location:index.php");
	  exit;
	} catch(PDOException $e) {
		exit($e);
	}
?>