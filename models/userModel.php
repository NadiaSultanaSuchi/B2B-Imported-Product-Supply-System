<?php
require_once("dbConnect.php");

function authUser($email)
{ 
    $conn = dbConnect(); 
    $sql = "SELECT * FROM users WHERE email='$email'";
     $result = mysqli_query($conn, $sql); 
     if(mysqli_num_rows($result) == 1){
         return mysqli_fetch_assoc($result);
          } 
          return null;
           }

 function registerUser($username, $business_name, $email, $phone, $password, $security_question, $security_answer,$role = "Business User"
) {
    $conn = dbConnect();

    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
    $hashedAnswer   = password_hash($security_answer, PASSWORD_DEFAULT);

    $sql = "INSERT INTO users
            (username, business_name, email, phone, password, role,
             security_question, security_answer, status, created_at)
            VALUES
            ('$username', '$business_name', '$email', '$phone',
             '$hashedPassword', '$role',
             '$security_question', '$hashedAnswer',
             'Active', NOW())";

    return mysqli_query($conn, $sql);
}

function insertUser($username, $email, $phone, $business_name, $role, $password, $status)
{
    $conn = dbConnect();

    $sql = "INSERT INTO users
            (username, email, phone, business_name, role, password, status)
            VALUES
            ('$username', '$email', '$phone', '$business_name', '$role', '$password', '$status')";

    mysqli_query($conn, $sql);
}

function updateUser($userId, $username, $email, $phone, $business_name, $role, $status)
{
    $conn = dbConnect();

    $query = "UPDATE users
              SET
                username = '$username',
                email = '$email',
                phone = '$phone',
                business_name = '$business_name',
                role = '$role',
                status = '$status'
              WHERE userId = $userId";

    mysqli_query($conn, $query);
    return mysqli_affected_rows($conn) > 0;
}


function deleteUser($user_Id)
{
    $conn = dbConnect();

    $query = "DELETE FROM users WHERE userId = $user_Id";

    mysqli_query($conn, $query);
    return mysqli_affected_rows($conn) > 0;
}


function getAllUsersFromDB()
{
    $conn = dbConnect();

    $query = "SELECT * FROM users";
    $result = mysqli_query($conn, $query);

    $users = [];

    while ($row = mysqli_fetch_assoc($result)) {
        $users[] = $row;
    }

    return $users;
}



function searchUser($userId)
{
    $conn = dbConnect();

    $query = "SELECT * FROM users WHERE userId = $userId";
    $result = mysqli_query($conn, $query);

    if(mysqli_num_rows($result) > 0){
        return mysqli_fetch_assoc($result);
    }

    return null;
}

function getTotalUsers()
{
    $conn = dbConnect();
    $query = "SELECT COUNT(*) AS total FROM users";
    $result = mysqli_query($conn, $query);
    $row = mysqli_fetch_assoc($result);
    return $row['total'];
}




function updatePassword($email, $hashedPassword)
{
    $conn = dbConnect();
    $sql = "UPDATE users SET password='$hashedPassword' WHERE email='$email'";
    return mysqli_query($conn, $sql);
}

function getUserByEmail($email)
{
    $conn = dbConnect();
    $sql = "SELECT * FROM users WHERE email='$email'";
    $result = mysqli_query($conn, $sql);
    return mysqli_fetch_assoc($result);
}

function updateAdminPassword($email, $password)
{
    $conn = dbConnect();
    $sql = "UPDATE users SET password='$password' WHERE email='$email' AND role='Admin'";
    return mysqli_query($conn, $sql);
}

function updateBusinessUserPassword($email, $hashedPassword)
{
    $conn = dbConnect();
    $sql = "UPDATE users SET password='$hashedPassword' WHERE email='$email' AND role='Business User'";
    return mysqli_query($conn, $sql);
}


function getUserById($userId) {
    $conn = dbConnect();
    $sql = "SELECT userId, username, role, business_name, phone, email 
            FROM users 
            WHERE userId = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "i", $userId);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    return mysqli_fetch_assoc($result);
}

function updateUserProfile($userId, $username, $businessName, $phone, $email) {
    $conn = dbConnect();
    $sql = "UPDATE users 
            SET username = ?, business_name = ?, phone = ?, email = ?
            WHERE userId = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "ssssi",
        $username, $businessName, $phone, $email, $userId
    );

    return mysqli_stmt_execute($stmt);
}