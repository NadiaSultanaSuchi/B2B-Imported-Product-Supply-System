<?php
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
    $host="localhost";
    $user="root";
    $dbpass = "";

    $dbName="b2b imported product supply system";
    $port=3306;

    function dbConnect()
    {
        global $host;
        global $user;
        global $dbpass;
        global $dbName;
        global $port;
        $conn=mysqli_connect($host, $user, $dbpass, $dbName, $port);

        if(!$conn)
    {
        die(mysqli_connect_error());
    }

    return $conn;
}

    

    


?>