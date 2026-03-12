<?php
function is_prime($n) {
    if ($n < 2) return false;
    if ($n == 2) return true;
    if ($n % 2 == 0) return false;
    $r = (int) sqrt($n);
    for ($i = 3; $i <= $r; $i += 2) {
        if ($n % $i == 0) return false;
    }
    return true;
}

$n1 = isset($_POST['n1']) ? intval($_POST['n1']) : null;
$n2 = isset($_POST['n2']) ? intval($_POST['n2']) : null;

if ($n1 === null || $n2 === null) {
    echo "Please submit the form.";
    exit;
}

if ($n1 > $n2) {
    $tmp = $n1; $n1 = $n2; $n2 = $tmp;
}

$primes = array();
for ($i = $n1; $i <= $n2; $i++) {
    if (is_prime($i)) $primes[] = $i;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Primes between <?php echo htmlspecialchars($n1) ?> and <?php echo htmlspecialchars($n2) ?></title>
</head>
<body>
  <h2>Prime numbers between <?php echo $n1 ?> and <?php echo $n2 ?></h2>
  <?php if (count($primes) > 0): ?>
    <p><?php echo implode(", ", $primes); ?></p>
  <?php else: ?>
    <p>No prime numbers in this range.</p>
  <?php endif; ?>
  <p><a href="index.html">Back</a></p>
</body>
</html>
