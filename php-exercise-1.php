<!--  TODO 1: Use `echo` to print your name, your favourite programming language, and why 
you like it. Example output: "My name is {insert your name}. My favourite programming 
language is PHP because it is easy to use." -->

<?php 
echo "My name is Saajidah.My favourite programming language is CSS because it gives me complete control over the visual presentation and layout "
?>

<p><br>

<!-- TODO 2: Write a script that calculates and prints the sum of two numbers (e.g., 15 + 25).  -->

<?php 
$num1 =20;
$num2 =75;
$sum = $num1 + $num2;

echo "The sum of $num1 and $num2 is : $sum";
?>

<p><br>

<!-- TODO 3: Create a PHP script to display today's date using the `date()` function.  
Format the output as "Today is [Day], [Month] [Date], [Year]." -->

<?php
echo "Today is " . date("l, F j, Y").".";
?>

<p><br>

<!-- TODO 4: Embed PHP into an HTML file to create a "Welcome" page.  
The PHP script should output: "Welcome to PHP Programming!" in an `<h1>` tag. -->

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Document</title>
</head>
<body>
  <?php
  echo "<h1>Welcome to PHP Programming!</h1>";
  ?>
</body>
</html>

<p><br>

<!-- TODO 5: Write a script that uses PHP to generate a random number between 1 and 100 
and outputs it with the message "Your lucky number today is: [number]."  -->

<?php
$randomNumber = rand(1, 100);
echo "Your lucky number today is :"." $randomNumber.";
?>
