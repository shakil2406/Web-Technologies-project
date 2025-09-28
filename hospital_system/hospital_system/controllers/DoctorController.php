<?php
session_start();
require_once __DIR__ . '/../models/Doctor.php';

header('Content-Type: application/json');
$action = $_GET['action'] ?? '';

if ($action == 'login') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    $doctorModel = new Doctor();

    if ($doctorModel->verifyPassword($email, $password)) {
        $doctor = $doctorModel->findByEmail($email);
        if ($doctor) {
            $_SESSION['doctor_email'] = $email;
            $_SESSION['doctor_name'] = $doctor['name'];

            echo json_encode(["status" => "success", "message" => "Login successful."]);
            exit;
        } else {
            echo json_encode(["status" => "error", "message" => "Doctor record not found."]);
            exit;
        }
    } else {
        echo json_encode(["status" => "error", "message" => "Invalid credentials."]);
        exit;
    }
}

if ($action == 'register') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $gender = $_POST['gender'] ?? '';
    $specialization = trim($_POST['specialization'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm = $_POST['confirm_password'] ?? '';

    $errors = [];
    if ($name == '') $errors[] = 'Name required.';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Valid email required.';
    if (!preg_match('/^[0-9]{8,15}$/', $phone)) $errors[] = 'Phone must be digits (8-15).';
    if ($password == '' || strlen($password) < 6) $errors[] = 'Password min 6 chars.';
    if ($password !== $confirm) $errors[] = 'Passwords do not match.';

    $upload_name = null;
    if (!empty($_FILES['profile_pic']['name'])) {
        $allowed = ['image/png','image/jpeg','image/jpg'];
        if ($_FILES['profile_pic']['size'] > 2 * 1024 * 1024) {
            $errors[] = 'Profile picture too large (max 2MB).';
        } elseif (!in_array($_FILES['profile_pic']['type'], $allowed)) {
            $errors[] = 'Invalid picture type.';
        } else {
            $ext = pathinfo($_FILES['profile_pic']['name'], PATHINFO_EXTENSION);
            $upload_name = uniqid('doc_') . '.' . $ext;
            move_uploaded_file($_FILES['profile_pic']['tmp_name'], __DIR__ . '/../public/uploads/' . $upload_name);
        }
    }

    if (!empty($errors)) {
        echo json_encode(["status" => "error", "message" => implode("<br>", $errors)]);
        exit;
    }

    $doctorModel = new Doctor();
    if ($doctorModel->findByEmail($email)) {
        echo json_encode(["status" => "error", "message" => "Email already registered."]);
        exit;
    }

    $hash = password_hash($password, PASSWORD_DEFAULT);
    $data = [
        'name'=>$name, 'email'=>$email, 'phone'=>$phone, 'gender'=>$gender,
        'specialization'=>$specialization, 'password'=>$hash, 'profile_pic'=>$upload_name
    ];

    if ($doctorModel->create($data)) {
        echo json_encode(["status" => "success", "message" => "Registration successful."]);
        exit;
    } else {
        echo json_encode(["status" => "error", "message" => "Registration failed. Try again."]);
        exit;
    }
}
$action = $_GET['action'] ?? '';

header('Content-Type: application/json; charset=utf-8');

if ($action == 'get_profile') {
    if (empty($_SESSION['doctor_email'])) {
        echo json_encode(['status'=>'error','message'=>'Not authenticated']);
        exit;
    }
    $model = new Doctor();
    $doc = $model->findByEmail($_SESSION['doctor_email']);
    if (!$doc) {
        echo json_encode(['status'=>'error','message'=>'Doctor not found']);
        exit;
    }
    // send selected fields
    $data = [
        'id' => $doc['id'],
        'name' => $doc['name'],
        'email' => $doc['email'],
        'phone' => $doc['phone'],
        'gender' => $doc['gender'],
        'specialization' => $doc['specialization'],
        'profile_pic' => $doc['profile_pic']
    ];
    echo json_encode(['status'=>'success','data'=>$data]);
    exit;
}

if ($action == 'update_profile') {
    if (empty($_SESSION['doctor_email'])) {
        echo json_encode(['status'=>'error','message'=>'Not authenticated']);
        exit;
    }

    $model = new Doctor();
    $doc = $model->findByEmail($_SESSION['doctor_email']);
    if (!$doc) {
        echo json_encode(['status'=>'error','message'=>'Doctor not found']);
        exit;
    }

    // Collect inputs (server-side validation)
    $name = trim($_POST['name'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $gender = $_POST['gender'] ?? '';
    $specialization = trim($_POST['specialization'] ?? '');

    $errors = [];
    if ($name == '') $errors[] = 'Name required.';
    if ($phone !== '' && !preg_match('/^[0-9]{8,15}$/', $phone)) $errors[] = 'Phone must be 8-15 digits.';
    if ($specialization == '') $errors[] = 'Specialization required.';

    // handle profile picture (optional)
    $upload_name = $doc['profile_pic']; // keep existing by default
    if (!empty($_FILES['profile_pic']['name'])) {
        $allowed = ['image/png','image/jpeg','image/jpg'];
        if ($_FILES['profile_pic']['size'] > 2 * 1024 * 1024) {
            $errors[] = 'Profile picture too large (max 2MB).';
        } elseif (!in_array($_FILES['profile_pic']['type'], $allowed)) {
            $errors[] = 'Invalid picture type.';
        } else {
            $ext = pathinfo($_FILES['profile_pic']['name'], PATHINFO_EXTENSION);
            $upload_name = uniqid('doc_') . '.' . $ext;
            move_uploaded_file($_FILES['profile_pic']['tmp_name'], __DIR__ . '/../public/uploads/' . $upload_name);
        }
    }

    if (!empty($errors)) {
        echo json_encode(['status'=>'error','message'=>implode(' ', $errors)]);
        exit;
    }

    $updateData = [
        'name' => $name,
        'phone' => $phone,
        'gender' => $gender,
        'specialization' => $specialization,
        'profile_pic' => $upload_name
    ];

    if ($model->updateProfile($doc['id'], $updateData)) {
        // update session name if changed
        $_SESSION['doctor_name'] = $updateData['name'];
        echo json_encode(['status'=>'success','message'=>'Profile updated successfully.']);
        exit;
    } else {
        echo json_encode(['status'=>'error','message'=>'Failed to update profile.']);
        exit;
    }
}
$action = $_GET['action'] ?? '';

if ($action === 'get_profile') {
    if (!empty($_SESSION['doctor_email'])) {
        $doctorModel = new Doctor();
        $doctor = $doctorModel->findByEmail($_SESSION['doctor_email']);
        if ($doctor) {
            echo json_encode(['status'=>'success','data'=>['name'=>$doctor['name'],'email'=>$doctor['email']]]);
        } else {
            echo json_encode(['status'=>'error','message'=>'Doctor not found']);
        }
    } else {
        echo json_encode(['status'=>'error','message'=>'Not logged in']);
    }
    exit;
}

if ($action === 'logout') {
    session_unset();
    session_destroy();
    header('Location: ../views/auth/login.php');
    exit;
}
?>
