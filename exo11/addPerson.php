
<?php
$pdo = new PDO("mysql:host=localhost;dbname=db_persons;charset=utf8", "root", "");
//new PDO(...) the same connection as in exercise 12 (slide 81-82).

$st = $pdo->prepare("INSERT INTO PERSON (nom, prenom, points) VALUES (nom:, prenom:, points:)");
/*INSERT INTO PERSON (...) VALUES (...) building the insert query slide (91-92)*/
/*prepares the SQL request without the values yet with placeholders, This protects against
 SQL injection, since the user's input is never pasted directly into the SQL text.
  id is not listed because it is auto-incremented by MySQL. */

$st->execute([$_POST['valNom'], $_POST['valPrenom'], $_POST['valPoints']]);
// running the query with the received form values slide 92
/*runs the request. $_POST[...] reads what the form sent, using the name attributes.
The three values replace the three placeholders in order. */

header("Location: persons.php");
// the redirection to another PHP page slide (93)
exit;