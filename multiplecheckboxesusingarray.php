
<html>
<body>

<form method="post" action="">

    Select your favourite ice cream:

    <br>

    Vanilla
    <input type="checkbox" name="ice[]" value="Vanilla">

    Chocolate
    <input type="checkbox" name="ice[]" value="Chocolate">

    Strawberry
    <input type="checkbox" name="ice[]" value="Strawberry">

    <br>

    <input type="submit" value="Submit">

</form>

<?php

if (isset($_POST['ice']))
{
    $ice = $_POST['ice'];

    foreach($ice as $item)
        echo "$item<br>";
}

?>

</body>
</html>
