<?php

require_once "database.php";
require_once "alert.php";
function sanitizeInput($input){
    global $conn;
    $output = trim($input);
    $output = mysqli_escape_string($conn,$output);
    $output = htmlentities($output);
    return $output;
}

function loginUser(){
    global $conn;
    if (isset($_POST['login'])) {
        $username = $_POST["username"];
        $password = $_POST["password"];
    
        // Validate credentials against the database
        $stmt = $conn->prepare("SELECT * FROM users WHERE username = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();
        $user = $result->fetch_assoc();
    
        if ($user && password_verify($password, $user["password"])) {
            // Successful login
            if ($user["status"] == "council") {
                // Redirect admins to their dashboard
                $_SESSION['adminid'] = $user["userid"];
                $_SESSION['SuccessMessage'] = "Welcome admin";
                header("Location: ../dashboard.php");
                exit;
            } else {
                // Redirect workers to their dashboard
               $_SESSION['workerid'] =  $user["userid"];
               $_SESSION['SuccessMessage'] = "Welcome worker";
                header("Location: ../dashboard.php");
                exit;
            }
        } else {
            // Invalid login
            $_SESSION['ErrorMessage'] = "Invalid username or password. Please try again.";
            header("Location: ../index.php"); // Redirect back to login page
            exit;
        }
    }
}
loginUser();


function registerbirth(){
if(isset($_POST['registerbirth'])){
    global $conn;
    $givenname = $_POST['given_name'];
    $surname = $_POST['surname'];
    $bornon =date('Y-m-d', strtotime($_POST['born_on'])); 
    $bornat = $_POST['born_at'];
    $gender = $_POST['gender'];
    $fathername = $_POST['father_name'];
    $fatherbornat = $_POST['father_born_at'];
    $fatherbornon =date('Y-m-d', strtotime($_POST['father_born_on']));
    $fatherresidentat = $_POST['father_resident_at']; 
    $fatheroccupation = $_POST['father_occupation'];
    $fatherrefdoc = $_POST['father_ref_doc'];
    $mothername = $_POST['mother_name'];
    $motherbornat = $_POST['mother_born_at'];
    $motherbornon =date('Y-m-d', strtotime($_POST['mother_born_on']));
    $motherresidentat = $_POST['mother_resident_at']; 
    $motheroccupation = $_POST['mother_occupation'];
    $motherrefdoc = $_POST['mother_ref_doc'];
    $drawnupon =date('Y-m-d', strtotime(date('Y-m-d')));
   
    $userid = isset($_SESSION['adminid']) ? $_SESSION['adminid'] : $_SESSION['workerid'];
    $regnum = RAND(1000000000,9999999999);

    // $stmt = $conn->prepare("SELECT regnum FROM birthform WHERE regnum = ? ");   
    // $stmt->bind_param("i", $reg);
    // $stmt->execute();
    // $result = $stmt->get_result();
    // $username = $result->fetch_assoc();
    
    // Create a prepared statement
    $sql = "INSERT INTO birthform (regnum, givenname, surname, born_on, born_at, sex, father_name, father_born_at, father_born_on, father_resident_at, father_occupation, father_ref, mother_name, mother_born_at, mother_born_on, mother_resident_at, mother_occupation, mother_ref_doc, drawn_up_on) 
    VALUES ('$regnum', '$givenname', '$surname',' $bornon', '$bornat', '$gender', '$fathername', '$fatherbornat', '$fatherbornon', '$fatherresidentat', '$fatheroccupation', '$fatherrefdoc', '$mothername',' $motherbornat',' $motherbornon',' $motherresidentat',' $motheroccupation', '$motherrefdoc',' $drawnupon')";

    // Bind the parameters and execute the statement
    // $stmt = $conn->prepare($sql);
    // $stmt->bind_param("issssssssssisssssis", $regnum, $givenname, $surname, $born_on, $born_at, $gender, $father_name, $father_born_at, $father_born_on, $father_resident_at, $father_occupation, $father_ref_doc, $mother_name, $mother_born_at, $mother_born_on, $mother_resident_at, $mother_occupation, $mother_ref_doc, $drawn_up_on);
    $res = mysqli_query($conn, $sql);
    
    if ($res) {
      $_SESSION['SuccessMessage'] = "birth certificate form filled successfully";
    header("Location: ../dashboard.php");
    exit;
        } else {
            $_SESSION['ErrorMessage'] = "failed. Please try again";
            header("Location: ../registerbirth.php");
            exit;
    }
}
}
registerbirth();

function getUsername($id){
    global $conn;
    $stmt = $conn->prepare("SELECT * FROM users WHERE userid = ? ");   
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $username = $result->fetch_assoc();
    return $username['full_names'];
}

function adduser(){
    if(isset($_POST['addworker'])) {
        global $conn;
        $email = $_POST['email'];
        $username = $_POST["username"];
        $password = $_POST["password"];
        $cpassword = $_POST["cpassword"];
    
        $sql = "SELECT * FROM users WHERE username='$username'";
        $result = mysqli_query($conn, $sql);
        $num = mysqli_num_rows($result);
    
        if ($num == 0) {
            if ($password == $cpassword) {
                $hash = password_hash($password, PASSWORD_DEFAULT);
                $stmt = $conn->prepare("INSERT INTO users (username, email, password) VALUES (?, ?, ?)");
                $stmt->bind_param("sss", $username, $email, $hash);
                $stmt->execute();
                if ($stmt) {
                    $_SESSION['SuccessMessage'] = "New user Created Successfully";
                    header("Location: ../manageuser.php");
                    exit();
                }
            } else {
                $_SESSION['ErrorMessage'] = "Passwords Dont Match.";
                header("Location: ../adduser.php");
                exit();
            }
        } else {
            $_SESSION['ErrorMessage'] = "Username not available";
            header("Location: ../addworkers.php");
             exit();

                
        }
    }
}
adduser();

function registermarriage(){
    if(isset($_POST['registermarriage'])){
        global $conn;
        $bridegivenname = $_POST['bride_given_name'];
        $bridesurname = $_POST['bride_surname'];
        $brideidnum = $_POST['bride_id_num'];
        $brideplaceofbirth = $_POST['bride_place_of_birth'];
        $bridebornon =date('Y-m-d', strtotime($_POST['bride_born_on'])); 
        $bridefathername = $_POST['bride_father_name'];
        $bridemothername = $_POST['bride_mother_name'];
        $bridefamilyhead = $_POST['bride_family_head'];
        $bridewitnessname = $_POST['bride_witness_name'];
        $brideprofession = $_POST['bride_profession'];
        $bridenationality = $_POST['bride_nationality'];
        $brideresidentat = $_POST['bride_resident_at'];
        $groomgivenname = $_POST['groom_given_name'];
        $groomsurname = $_POST['groom_surname'];
        $groomidnum = $_POST['groom_id_num'];
        $groomplaceofbirth = $_POST['groom_place_of_birth'];
        $groombornon =date('Y-m-d', strtotime($_POST['groom_born_on'])); 
        $groomfathername = $_POST['groom_father_name'];
        $groommothername = $_POST['groom_mother_name'];
        $groomfamilyhead = $_POST['groom_family_head'];
        $groomwitnessname = $_POST['groom_witness_name'];
        $groomprofession = $_POST['groom_profession'];
        $groomnationality = $_POST['groom_nationality'];
        $groomresidentat = $_POST['groom_resident_at'];
        $marriagetype = $_POST['marriage_type'];
        $objections = $_POST['objections'];
        $matrimonialregime = $_POST['matrimonial_regime'];
        $drawnupon =date('Y-m-d', strtotime(date('Y-m-d')));
       
       
        $userid = isset($_SESSION['adminid']) ? $_SESSION['adminid'] : $_SESSION['workerid'];
        $regnum = RAND(1000000000,9999999999);

        // $stmt = $conn->prepare("SELECT regnum FROM marriageform WHERE regnum = ? ");   
        // $stmt->bind_param("i", $reg);
        // $stmt->execute();
        // $result = $stmt->get_result();
        // $username = $result->fetch_assoc();
        
        // Create a prepared statement
        $sql = "INSERT INTO marriageform (regnum, bride_given_name, bride_surname, bride_id_num, bride_place_of_birth, bride_born_on, bride_father_name, bride_mother_name, bride_family_head, bride_witness_name, bride_profession, bride_nationality, bride_resident_at,  groom_given_name, groom_surname, groom_id_num, groom_place_of_birth, groom_born_on, groom_father_name, groom_mother_name, groom_family_head, groom_witness_name, groom_profession, groom_nationality, groom_resident_at, marriage_type, objections, matrimonial_regime, drawn_up_on ) 
        VALUES ('$regnum', '$bridegivenname', '$bridesurname',' $brideidnum', '$brideplaceofbirth', '$bridebornon', '$bridefathername', '$bridemothername', '$bridefamilyhead',' $bridewitnessname',' $brideprofession', '$bridenationality',' $brideresidentat',  '$groomgivenname', '$groomsurname', '$groomidnum', '$groomplaceofbirth', '$groombornon',' $groomfathername', '$groommothername',' $groomfamilyhead', '$groomwitnessname', '$groomprofession', '$groomnationality', '$groomresidentat', '$marriagetype',' $objections', '$matrimonialregime',  $drawnupon')";
    
        // Bind the parameters and execute the statement
        // $stmt = $conn->prepare($sql);
        // $stmt->bind_param("issssssssssisssssis", $regnum, $givenname, $surname, $born_on, $born_at, $gender, $father_name, $father_born_at, $father_born_on, $father_resident_at, $father_occupation, $father_ref_doc, $mother_name, $mother_born_at, $mother_born_on, $mother_resident_at, $mother_occupation, $mother_ref_doc, $drawn_up_on);
        $res = mysqli_query($conn, $sql);
        
        if ($res) {
          $_SESSION['SuccessMessage'] = "marriage certificate form filled successfully";
        header("Location: ../dashboard.php");
        exit;
            } else {
                $_SESSION['ErrorMessage'] = "failed. Please try again";
                header("Location: ../registermarriage.php");
                exit;
        }
           
    } 
}
registermarriage();

