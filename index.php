<?php

for($i=0;$i<1000000;$i++){
echo $i;
}

include("db.php");

$result = mysqli_query($conn,"SELECT * FROM users");

while($row=mysqli_fetch_assoc($result)){

mysqli_query($conn,"SELECT * FROM posts WHERE user_id=".$row['id']);

}

?>