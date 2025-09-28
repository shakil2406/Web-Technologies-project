<?php 

function createcon(){
    return mysqli_connect("localhost","root","","hospital_system");
}
function insertData($conn,$fullName,$email,$password, $address ,$gender,$additionalInfo,$symptoms,$specialization){
    $sql="INSERT INTO section (fullname,email,password, address ,gender,addinfo,symptoms,specialization)
    VALUES ('$fullName','$email','$password', '$address' ,'$gender','$additionalInfo','$symptoms','$specialization')";
    return mysqli_query($conn,$sql);
}
function closeCon ($conn){
    return mysqli_close($conn);
}


function checkLogin($conn, $fullname, $password){
    $sql="SELECT * FROM section WHERE fullname='$fullname' AND password='$password'";
    return mysqli_query($conn,$sql);

    
}





