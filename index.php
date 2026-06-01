<?php 
	
	// $name = "John Doe ";
	// $age = "12";
	
	// echo str_replace('John', 'Wanna', $name);

	// echo $age++;
	// echo $age;

	// $age += 20;

	// echo $age;

	// echo floor($age);
	// echo ceil($age);

	// $nameOne = ['shaun', 'aeron', 'japanese', 'yoshiki'];
	// $age = 21;
	// $name = [2];

	// print_r($nameOne);

	// print_r($age);
	// print_r($name);
	// echo count($nameOne);

	// $blogs = [
	// 	['Title'=>'Mario Party', 'Author'=>'Mario', 'Content'=>'Lorem', 'Likes' => 30],
	// 	['Title'=>'Yoshi Kobayashi', 'Author'=>'Nice', 'Content'=>'Ipsum', 'Likes' => 50],
	// 	['Title'=>'Norman Mangusin', 'Author'=>'Norm', 'Content'=>'Lorep', 'Likes' => 60]
	// ];

	// print_r($blogs);

	// echo $blogs[1]['Author'];

	// $pop = array_pop($blogs);

	// print_r($pop);

	// echo count($blogs);
	// echo count($pop);

	// $prutas = ['Apple', 'Mango', 'Bayabas', 'Banana'];

	// $remove = array_pop($prutas);

	// echo "Ang tinanggal na prutas ay: " .$remove. "\n";

	// echo "Ang mga natitirang prutas sa basket mo \n";
	// print_r($prutas);

	// $colors = ['red', 'blue', 'white', 'green'];
	// echo $colors[2];

	// $movies = ['Iron Man', 'Thor', 'Captain America', 'Batman'];
	// $remove = array_pop($movies);
	// array_push($movies, 'Avengers');

	// echo "hindi kasali si\n" .$remove. "\nsa movies papalitan natin siya ng " .$movies[3]. "<br>";
	// echo "Updated List:<br>"; 
	// print_r($movies);

	// echo "<br>Ang bilang ng movies ay \n", count($movies);

// 	$Students = [
// 	['Fullname'=>'Prince Albert C. Penaflor'],
// 	['Fullname'=>'Johnny Columbrites J. Vivas'],
// 	['Fullname'=>'Andre Polb C. Concepcion'], 
// 	['Fullname'=>'Walter White B. Gonzales']
// ];
// 	echo "Ang mga original students ay sina:<br>";

	// foreach ($Students as $student) {
	// 	echo '-' .$student['Fullname']. "<br>";
	// }

	// for ($i=0; $i < count($Students); $i++) { 
	// 	echo $Students[$i, "Fullname"];
	// }

	// $i = 1;
	// while ($i < 10) {
	//    if($i == 3);
	//    echo $i;
	//    $i++;
	// }

	// for ($i=0; $i < count($Students) ; $i++) { 
	// 	echo "HAHA<br>";
	// }

	// $Parts = [
 	// 	['name' => 'Brake Lever', 'Price' => '1500'],
 	// 	['name' => 'Corsa Tires', 'Price' => '7500'],
 	// 	['name' => 'Ball Bearing', 'Price' => '400'],
 	// 	['name' => 'Pulley Set', 'Price' => '3500'],
 	// 	['name' => 'JVT Suspension', 'Price' => '8500'],
 	// 	['name' => 'Flat Seat', 'Price' => '7900'],
 	// ]; 

 	// foreach ($Parts as $part) {
 	// 	if ($part['Price'] == 1500) {
 	// 		 echo $part['name'] . '<br>';
 	// 	} elseif ($part['Price'] < 200) {
 	// 		echo $part['name'] . '<br>';
 	// 	} 
 	// }

 	// $price = 20;

 	// if ($price < 30) {
 	// 	echo "Tumpak!";
 	// } elseif ($price < 30) {
 	// 	echo "elseif condition met";
 	// }
 	// else {
 	// 	echo "Hindi talaga!";
 	// }

 	// $barya = 3;
 	// while ($barya > 0) {
 	// 	echo "ang barya mo \n";
 	// 	$barya--;
 	// }
	
	// $txt1 = "Learn PHP";
	// $txt2 = "W3Schools.com";

	// echo "<h2>$txt1<h2/>";
	// echo "<p>Study PHP at $txt2<p/>";

	// $name = 'Linus';
	// echo '<h1>Hello $name</h1>';
	// echo "<h1>Hello $name</h1>";

	// $name = 'Linus';
	// print '<h1>Hello $name</h1>';
	// print "<h1>Hello " . $name . "</h1>";
	 
	include('config/db_connect.php');

	// write query & get result 
	$sql = 'SELECT title, ingredients, id FROM pizzas ORDER BY created_at';

	// make query & get result
	$result = mysqli_query($conn, $sql);

	//fetch the resulting rows as an array
	$pizzas = mysqli_fetch_all($result, MYSQLI_ASSOC);

	// free result from memory
	mysqli_free_result($result);

	// close connection
	mysqli_close($conn);

	// explode(',', $pizzas['ingredients']);

 ?>

 <!DOCTYPE html>
 <html>
 		<?php include('templates/header.php'); ?>

 		<h4 class="center grey-text">Pizzas!</h4>
 		<div class="container">
 			<div class="row">
 				
 				<?php foreach ($pizzas as $pizza): ?>

 					<div class="col s6 md3">
 						<div class="card z-depht-0">
 							<img src="img/pizza.png" class="pizza">
 							<div class="card-content center">
 								<h6><?php echo htmlspecialchars($pizza['title']); ?></h6>
 								<ul>
 									<?php foreach(explode(',', $pizza['ingredients']) as $ing): ?>
 										<li><?php echo htmlspecialchars($ing); ?></li>
 									<?php endforeach; ?>
 								</ul>
 							</div>
 							<div class="card-action right-align">
 								<a class="brand-text" href="details.php?id=<?php echo $pizza['id'] ?>">more info</a>
 							</div>
 						</div>
 					</div>

 				<?php endforeach; ?>

 				<?php if(count($pizzas) >= 3): ?>
 					<p>There are 2 or more pizzas</p>
 				<?php else: ?>
 					<p>there less than 3 pizzas</p>
 				<?php endif; ?>

 			</div>
 		</div>

 		<?php include('templates/footer.php'); ?>
 </html>

<!--  <!DOCTYPE html>
 <html>
 <head>
 	<meta charset="utf-8">
 	<meta name="viewport" content="width=device-width, initial-scale=1">
 	<title>my first PHP</title>
 </head>
 <body> -->
 	<!-- <h1>LOOPS</h1>

 	<h1><?php 
 	// for ($i=5; $i >= 1; $i--) { 
 	// echo "$i... <br />";
 	// } echo "Happy new Year<br>";

 	// $store = [
  //   "Kape" => 15,
  //   "Asukal" => 45,
  //   "Tinapay" => 60
	// ];
	

	// foreach ($store as $inom => $value) {
	// 	echo "<br />Ang presyo ng $inom ay $value pesos.";
	// } 

	// echo "<br><br>";
	// $alkanse = 0;
	// while ($alkanse < 50) {
	// 	$alkanse += 10;
	// 	echo "Naghulog ng 1o Pesos. Mayroon na akong $alkanse pesos. <br>";		
	// }

	// $age = 12;
	// function mytest(){
	// global $age;
	// echo "My age is $age years old <br>";

	// }
	// mytest();

	// echo "my age is $age <br><br>";

	// function jack(){
	// 	static $x = 0;
	// 	echo "$x<br>";
	// 	$x++;
	// }

	// jack();
	// jack();
	// jack();
	// jack();

	// $name = "linus<br>";
	// function myflex(){
	// 	$name = 'tobias';
	// }

	// myflex();
	// echo $name;

	// $fullname = "Antonio Montana";
	// function names(){
	// 	global $fullname;
	// 	echo "warrup mr $fullname";
	// 	$fullname = 'JACK';
	// }

	// names();
	// echo "$fullname<br>";
	// var_dump($fullname);

	// $t = "<br>Prince Albert C. Penaflor";
	// echo strtolower($t);
	// echo strtoupper($t);
	// echo str_replace("Prince", "Karl", $t);
	// echo strrev($t);

	// echo "<br>", "Mario" == "Mario";

	// $age = 18;
	// if ($age >= 18) {
	// 	echo "Pasok ka, Pwede ka nang uminom!";
	// } else {
	// 	echo "Bawal ka pa boi, Mag gatas ka muna <br />";
	// }

	// $score  = 70;

	// if ($score >= 90 && $score <= 100) {
	// 	echo "<br>Grade: A (Ang galing!)";
	// } else if ($score >= 80 && $score < 89) {
	// 	echo "<br>Grade: B (Sipagan pa!)";
	// } else if ($score >= 75 && $score < 79) {
	// 	echo "<br>Grade: C (Pasang Awa!)";
	// } else {
	// 	echo "<br>Grade: F (Bagsak, Bawi sa susunod!)";
	// }

	// $total_gastos  = 2000;
	// $is_member = true;

	// if ($total_gastos >= 1000 && $is_member == true) {
	// 	echo "<br>Congratulations! May 10% discount ka.";
	// } else {
	// 	echo "<br>Regular price ang babayaran mo.";
	// }

	// $inventory = [
	//     ["name" => "Laptop", "price" => 35000, "stock" => 5],
	//     ["name" => "Mouse", "price" => 500, "stock" => 0],
	//     ["name" => "Keyboard", "price" => 1200, "stock" => 12],
	//     ["name" => "Monitor", "price" => 7000, "stock" => 3]
	// ];

	// echo "<h3>--- E-Commerce Product Status ---</h3>";

	// foreach ($inventory as $product) {
	//     // 1. I-check kung may stock o wala
	//     if ($product['stock'] > 0) {
	//         echo "Product: " . $product['name'] . " | Price: ₱" . $product['price'] . " | Status: Available";
	        
	//         // 2. Bonus Condition: Free Shipping para sa mamahaling aytem
	//         if ($product['price'] > 5000) {
	//             echo " <b>[✨ Eligible para sa Free Shipping!]</b>";
	//         }
	        
	//         echo "<br>";
	//     } else {
	//         // Kapag 0 ang stock
	//         echo "Product: " . $product['name'] . " | Status: <span style='color: red;'>💥 OUT OF STOCK</span><br>";
	//     }
	// }

	// $name = 'prince';

	// if ($name === 'prince') {
	// 	echo 'okay ka ah';
	// } else {
	// 	echo "aray ko!";
	// }

 	// for ($i=0; $i < 10 ; $i++) { 
 	// 	if ($i == 5) {
 	// 		continue;
 	// 	} echo $i;
 	// }
 	// for ($i=10; $i >= 1; $i--) { 	
 	// 	echo "<br />Bomb detonating in $i...<br>";
 	// 	if ($i === 7) {
 	// 		echo "bombe defused!";	
 	// 		break;
 	// 	} 
	// }	

	// $packages = [150, 0, 350, 0, 500, -1, 1000];

	// foreach ($packages as $package) {
	// 	if ($package === 0) {
	// 		echo "Slipped an empty box! Skipping...";
	// 		continue;
	// 	} elseif ($package < 0) {
	// 		echo "System stopped: Jackpot / Error code detected!<br>";
	// 		break;
	// 	} else {
	// 		echo "<br><br>Processing package worth $package...<br>";
	// 	}	
	// }

	// function

	// function sayHello($name){
	// 	echo "Good morning $name";
	// }
	// // sayHello('Karl!');

	// function formatProduct($product){
	// 	echo "{$product['name']} costs {$product['price']} to buy <br />";
	// 	return "{$product['name']} costs {$product['price']} to buy <br />";
	// }
	// formatProduct(['name' => 'brake lever', 'price' => 20]);
	// $formatted = formatProduct(['name' => 'corsa tires', 'price' => 50]);
	// echo $formatted;

	// echo "<h3>Level 1: Currency Converter</h3>";

	// function convertToDollar($peso) {
	//     return $peso / 56; // Ibinabalik ang resulta ng computation
	// }

	// $dollar_value = convertToDollar(1000);
	// // Ginamit natin ang number_format() para 2 decimal places lang ang lumabas
	// echo "Ang 1000 pesos mo ay nagkakahalaga ng $" . number_format($dollar_value, 2) . "<br>";

 	// $name = 'prince';
	// function myName(){
	// 	global $name;
	// 	echo "my name $name";
	// }
	// myName();

 	// include('ninja.php');
 	// require('ninja.php');

 	// echo 'end of PHP';

 	// include ('templates/header.php');
 	// include ('templates/footer.php');
 	
 	?></h1>
</html>
