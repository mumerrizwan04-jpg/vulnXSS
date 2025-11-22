<?php
$comments = file_exists("comments.txt") ? file("comments.txt") : [];
?>
<!DOCTYPE html><html><body>
<h2>Secure Comment Section (XSS Protected)</h2>
<form method="POST" action="submit.php">
<textarea name="comment" rows="4" cols="50"></textarea><br>
<button type="submit">Post Comment</button>
</form>
<h3>Comments:</h3>
<?php foreach($comments as $c) { echo htmlspecialchars($c, ENT_QUOTES, 'UTF-8') . "<br>"; } ?>
</body></html>