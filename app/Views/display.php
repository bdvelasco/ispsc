<html>
<head>
<title>Sample</title>
</head>
<body>

<form action="<?php echo base_url() ?>display" method="get" name="form" id="form">
 
 <label>Number 1:</label>
 <br />
 <input id="n1" name="n1" type="number" />

 <br />

 <label>Number 2:</label> 
 <br />
 <input id="n2" name="n2" type="number" />

 <br />

 <label>Operators:</label>
 <br />
 <select id="operators" name="operators">
  <option value="1">ADDITION</option>
  <option value="2">SUBTRACTION</option>
  <option value="3">DIVISION</option>
  <option value="4">MULTIPLICATION</option>
 </select>

 <button id="action" name="action" value="1" type="submit">compute</button>

 <?php if (!empty($answer)): ?>
    The answer is <?= $answer ?>
 <?php endif; ?>
</form>
</body>
</html>