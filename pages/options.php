<?php
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: index.php?page=login");
    exit();
}
?>

<h2>Options</h2>
<p>This section is reserved for future administrative settings and system options.</p>
<!-- Example:
<form>
    <label for="setting1">System Setting 1:</label>
    <input type="text" id="setting1" name="setting1">
    <button type="submit">Save</button>
</form>
-->
