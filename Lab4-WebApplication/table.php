<!DOCTYPE html>
<html>
<head>
  <title>Multiplication Table</title>
</head>
<body>
  <form method="post">
    Rows: <input type="number" name="rows">
    Columns: <input type="number" name="cols">
    <input type="submit" value="Generate">
  </form>

  <?php
  if ($_POST) {
    $rows = $_POST['rows'];
    $cols = $_POST['cols'];
    echo "<table border='1'>";
    for ($i = 1; $i <= $rows; $i++) {
      echo "<tr>";
      for ($j = 1; $j <= $cols; $j++) {
        echo "<td>" . ($i * $j) . "</td>";
      }
      echo "</tr>";
    }
    echo "</table>";
  }
  ?>
</body>
</html>
