<!DOCTYPE html>
<html>
<!--The whole form the insertion form with action="addPerson.php" and method="POST"(slide 90) -->
<head>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<form action="addPerson.php" method="POST">
  Nom: <input type="text" name="valNom" id="form_nom"><br>
  Prénom: <input type="text" name="valPrenom" id="form_prenom"><br>
  Points: <input type="text" name="valPoints" id="form_points"><br>

<!-- <input name="valNom">, valPrenom, valPoints the fields that send the data slide 90-->
<!-- name is the key PHP will use to read the value ($_POST['valNom']).-->
  <input type="submit" value="Insérer">
</form>
</body>
</html>