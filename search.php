<?php

include "./db.php";
include "./clean.php";

$results = null;
//DETECT IF KEYWORD SUBMITTED
if(isset($_GET["keyword"])){

    $sanitized_keyword = sanitize($_GET["keyword"]);


    echo "keyword=" . $sanitized_keyword;


    //CONN to DB
    $db = new Database();
    //RUN SQL
    $results = $db->search($sanitized_keyword);
    //REPORT RESULTS
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Search</h1>

    <form action="search.php" method="GET">
        <input type="text" name="keyword">
        <input type="submit" name="submit">
</form>

<?php if($results): ?>
    <?php
    if($results->num_rows>0){
        while($row =mysql_fetch_assoc($results)){
            echo "preferred: " .$row["preferred"];
        }
    }else{
        echo "No results for" .$_GET["keyword"];
    }
?>
<?php endif;?>
</body>
</html>