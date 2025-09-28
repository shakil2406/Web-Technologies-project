<?php 
include "../control/action.php";
setcookie("khan","1",time()+86400);
if(!isset($_COOKIE["khan"])){
    echo "Welcome to my site";
}
else{
    echo "You have allready visited";
}

$_SESSION["user"]="Registration Sucessfull.Now time to login";



?>
<html>
<head>
    <title>Patient Form</title>
   <link rel="stylesheet" type="text/css" href="../css/mycs.css">
   <!-- <script src="../js/registrationjs.js"></script>-->
</head>
<body>
    <h1>Online Healthcare System - Patient Form</h1>
  <form id="PatientForm" action="" method="POST" enctype="multipart/form-data">

        <div class="exp">Please fillup this form</div>
        <fieldset>
            <legend>Personal Information</legend>
            <table>
              
                        <tr>
                            <td><label for="fullName">Full Name:</label></td>
                            <td><input type="text" id="fullName" class="center" name="fullName" placeholder="Enter your full name" ><p id ="fnameErrorr" class="error-message"><?php echo $fnameError ;?></p></td>
                        </tr>
                        
                        <tr>
                            <td><label for="email">Email:</label></td>
                            <td><input type="text" id="email" class="center" name="email" placeholder="Enter your email" ><p id="emailError" class="error-message"><?php echo $emailError ;?></p></td>
                        </tr>
                       
                        <tr>
                            <td><label for="password">Password:</label></td>
                            <td><input type="password" id="passowrd" class="center" name="password" class="center" placeholder="Enter your password" ><p id="passwordError" class="error-message"><?php echo $passwordError ;?></p></td>
                        </tr>
                       
                      
                        <tr>
                    <td><label for="address">Address:</label></td>
                    <td><input type="address" id="address"class="center" name="address" placeholder="Enter your Adress"><p id="addressError" class="error-message"><?php echo $addressError ;?></p></td>
</tr>

                        <tr>
                            <td><label for="gender">Gender:</label></td>
                            <td>
                                <input type="radio" id="male" name="gender" value="Male" >
                                <label for="male">Male</label>
                                <input type="radio" id="female" name="gender" value="Female">
                                <label for="female">Female</label>
                                <input type="radio" id="other" name="gender" value="Other">
                                <label for="other">Other</label>
                                <p id="genderError" class="error-message"><?php echo $genderError ;?></p>
                            </td>
                        </tr>

                        </table>
                        </div>
              </fieldset>
<br>
<div>
                        <fieldset>
            <legend>Medical Information</legend>
            <table >            
                        <tr>
                            <td><label for="additionalInfo">Medical Information:</label></td>
                            <td><textarea id="additionalInfo" class="over" name="additionalInfo"  placeholder="Any additional details" ></textarea><p id="infoError" class="error-message"><?php echo $additionalError ;?></td>
                        </tr>

                        <tr>
                    <td><label for="symptoms">Symptoms:</label></td>
                    <td><textarea id="symptoms" class="over" name="symptoms" placeholder="Enter some information"></textarea><p id="symptomsError" class="error-message"><?php echo $symptomsError ;?></td>
</td>
                </tr>

                
                <tr>
                            <td><label for="specialization">Specialization:</label></td>
                            <td>
                                <select id="specialization" name="specialization" >
                                    <option value="" disabled selected>Select your specialization</option>
                                    <option value="Cardiology">Cardiology</option>
                                    <option value="Dermatology">Dermatology</option>
                                    <option value="Pediatrics">Pediatrics</option>
                                    <option value="Orthopedics">Orthopedics</option>
                                    <option value="Neurology">Neurology</option>
                                    <p id="specialError" class="error-message"><?php echo $specialError ;?></p>
                                </select>
                                
                            </td>
                            
                        </tr>
                    </table>
               
            </div>
</fieldset>
            <div class="button-container">
                
                <input type="submit"name="submit" id="para1"  value="Submit">
                <input type="reset" id="para1"  value="Clear">
            </div>
        </form>
     
    
</body>
</html>
