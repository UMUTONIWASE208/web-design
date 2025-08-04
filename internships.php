<?php
// You can replace this with actual DB data in the future
$internships = [
  ["company" => "MTN Rwanda", "position" => "IT Intern", "location" => "Kigali"],
  ["company" => "BK TechHouse", "position" => "Web Developer Intern", "location" => "Remera"],
  ["company" => "Irembo", "position" => "Data Analyst Intern", "location" => "Kigali"],
];
?>

<!DOCTYPE html>
<html>
<head>
  <title>Available Internships</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <header><h1>Internship Opportunities</h1></header>
  <section>
    <table border="1" align="center" cellpadding="10">
      <tr><th>Company</th><th>Position</th><th>Location</th></tr>
      <?php foreach ($internships as $job): ?>
        <tr>
          <td><?= htmlspecialchars($job["company"]) ?></td>
          <td><?= htmlspecialchars($job["position"]) ?></td>
          <td><?= htmlspecialchars($job["location"]) ?></td>
        </tr>
      <?php endforeach; ?>
    </table>
  </section>
</body>
</html>