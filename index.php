<?php  
require __DIR__.'/connect.php';
$errors="";

if($_SERVER['REQUEST_METHOD']==='POST'){
  $title = trim($_POST["title"]);
  $rating = trim($_POST["rating"]);

  if(!empty($title) && !empty($rating)){
  	  $stmt =$pdo->prepare( "INSERT INTO exam_movies (title, rating) VALUES (?, ?)");
  	  $stmt->execute([$title, $rating]);
  header('Location:index.php');
  exit;
  } else{
  	$errors ="Movie's Title and Rating is mandatory.";
  	echo($errors);
  }
}

$stmt =$pdo-> query("SELECT * FROM exam_movies");
$rating = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Dashboard</title>
	<link rel="stylesheet" href="style.css">
</head>
<body>
	<main>
	<h1> Movie Ratings </h1> 
		<form action="" method="POST"> 
  			<label for="title">Movie Title:</label>
  			<input type="text" id="title" name="title" required><br>

			<label for="rating">Choose a rating:</label>
			<select id="rating" name="rating">
  				<option value="1">1</option>
  				<option value="2">2</option>
  				<option value="3">3</option>
  				<option value="4">4</option>
  				<option value="5">5</option>
			</select>
  			<button type="submit"> Add </button>
		</form>

		<section class="main">
			<?php foreach($rating as $rate){?> 
				<div class="card">
					<h4> Title: <?php echo htmlspecialchars($rate['title'] );?></h4>
					<p> Ratings: <?php echo htmlspecialchars($rate['rating'] ?? '');?></p>
				</div>
			<?php } ?>
		</section>
	</main>

</body>
</html>