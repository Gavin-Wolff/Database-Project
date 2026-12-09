<?php

    session_start();

    if(!($_SESSION['uid'] == 1)){
        header("Location: index.php");
        exit;
    }

    /*
    currently the functionality is not implemented...i will do it later today. the purpose of it will be to add items to the db from a console 
    rather than the DB every time. I remember one of the professors making a comment about that in demo 1, so thats what the point of this is.
    */
?>

