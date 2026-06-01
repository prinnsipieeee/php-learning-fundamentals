<?php 
// $favcolor = 'black';

// $text = match ($favcolor) {
// 	"red" => "your fav color is red",
// 	"black" => "your fav color is black\n",
// 	"blue" => "your fav color is blue",
// 	default => "wala kang buhay na kulay! <br />",
// };
//  echo $text;

// switch ($favcolor) {
// 	case 'black':
// 		echo "your fav color is black";
// 		break;
// 	case 'blue':
// 		echo "your fav color is blue";
// 		break;
// 	default:
// 		echo "walang buhay";
// 		break;
// }
// 	$i = 3;
// 	if($i > 4){
// 		echo "\nmama mo blue";
// 	} else {
// 		echo "\nedi wow";
// 	}

// $students = [
// 	['name' => 'John Doe', 'age' => '23', 'grade' => '89'],
// 	['name' => 'Prince Penaflor', 'age' => '25', 'grade' => '78'],
// 	['name' => 'Johny Niepes', 'age' => '29', 'grade' => '90' ],
// 	['name' => 'Jaycelyn Penaflor', 'age' => '21', 'grade' => '22']
// ];

// 	foreach ($students as $student){
// 		echo '-' .$student['name']. "\n";
// 	}

	$a = 0;
	// while($a < 100){
	// 	echo $a;
	// 	$a+= 10;
	// }
	do {
		if($a == 10) break;
		echo $a;
		$a++;
	} while ($a < 4);
?>