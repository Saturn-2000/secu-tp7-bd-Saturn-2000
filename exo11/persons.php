<?php
$pdo = new PDO("mysql:host=localhost;dbname=db_persons;charset=utf8", "root", "");

# here we use PDO as the course	(slide )77 and 
/*"mysql:host=localhost;dbname=db_persons;charset=utf8", "root", ""the connection settings:
 host, port, dbname, user root, password empty (by default). (slide 80-81)*/
 #new PDO(...) creating an instance of the PDO class connects PHP to MySQL (slide 82)

$rows = $pdo->query("SELECT * FROM PERSON")->fetchAll(PDO::FETCH_ASSOC);

#"SELECT * FROM PERSON" building the query we plan to execute (slide 83)
/*->query(...)->fetchAll(PDO::FETCH_ASSOC) executing the query and 
storing the results in an associative array (slide 84)*/
//foreach ($rows as $r)	looping over the data to display it (slide 84)

?>
<h2>Result:</h2>

<table border="1">
<?php foreach ($rows as $r): ?>
  <tr>
    <td><?= $r['id'] ?></td>
    <td><?= $r['nom'] ?></td>
    <td><?= $r['prenom'] ?></td>
    <td><?= $r['points'] ?></td>
  </tr>
<?php endforeach; ?>
<!--
 for the html part : On peut recuperer tous les
champs et afficher sous forme
de tableau HTML <table>, <tr>, <td> with $r['id'], $r['nom'],
 … getting all the fields and displaying them in an HTML table. (slide 85)
-->

</table>



