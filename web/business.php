<?php
function get_db() {
    $connectionString = "mongodb://wai_web:wai_w3b@localhost:27017/wai";
    $manager = new MongoDB\Driver\Manager($connectionString);
    return $manager;
}


function uploadImage($file) {
    $uploadDir = 'images/';
    $thumbDir = 'images/thumbnails/';

    if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);
    if (!is_dir($thumbDir)) mkdir($thumbDir, 0777, true);

    if ($file['error'] !== UPLOAD_ERR_OK) {
        return ['ok' => false, 'msg' => 'Upload error code: ' . $file['error']];
    }

    $maxSize = 1048576; 
    if ($file['size'] > $maxSize) {
        return ['ok' => false, 'msg' => 'File exceeds 1MB limit.'];
    }

    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mimeType = $finfo->file($file['tmp_name']);
    $allowedTypes = ['image/jpeg', 'image/png'];

    if (!in_array($mimeType, $allowedTypes)) {
        return ['ok' => false, 'msg' => 'Invalid format. Only JPG and PNG are allowed.'];
    }

    $extension = ($mimeType === 'image/png') ? 'png' : 'jpg';
    $fileName = uniqid('img_', true) . '.' . $extension;
    $targetPath = $uploadDir . $fileName;

    if (move_uploaded_file($file['tmp_name'], $targetPath)) {
        createThumbnail($targetPath, $thumbDir . $fileName, $extension);
        return ['ok' => true, 'msg' => 'Image uploaded successfully.', 'filename' => $fileName];
    }

    return ['ok' => false, 'msg' => 'Failed to save file.'];
}

function createThumbnail($sourcePath, $destPath, $type) {
    $thumbWidth = 200;
    $thumbHeight = 125;

    list($width, $height) = getimagesize($sourcePath);
    $thumb = imagecreatetruecolor($thumbWidth, $thumbHeight);

    if ($type === 'png') {
        $source = imagecreatefrompng($sourcePath);
        imagealphablending($thumb, false);
        imagesavealpha($thumb, true);
    } else {
        $source = imagecreatefromjpeg($sourcePath);
    }

    imagecopyresampled($thumb, $source, 0, 0, 0, 0, $thumbWidth, $thumbHeight, $width, $height);

    if ($type === 'png') {
        imagepng($thumb, $destPath);
    } else {
        imagejpeg($thumb, $destPath, 90);
    }

    imagedestroy($thumb);
    imagedestroy($source);
}

function saveToDB($title, $author, $filename) {
    $mongo = get_db();
    $bulk = new MongoDB\Driver\BulkWrite;

    $doc = [
        'title' => $title,
        'author' => $author,
        'filename' => $filename,
        'upload_date' => new MongoDB\BSON\UTCDateTime()
    ];

    $bulk->insert($doc);
    $mongo->executeBulkWrite('wai.photos', $bulk);
}

function getPhotosFromDB() {
    $mongo = get_db();
    $query = new MongoDB\Driver\Query([], ['sort' => ['upload_date' => -1]]);
    
    try {
        $cursor = $mongo->executeQuery('wai.photos', $query);
        return $cursor->toArray();
    } catch (Exception $e) {
        return [];
    }
}


function uploadProfilePhoto($file) {
    $targetDir = 'ProfilesFoto/';
    if (!is_dir($targetDir)) mkdir($targetDir, 0777, true);

    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mimeType = $finfo->file($file['tmp_name']);
    $allowedTypes = ['image/jpeg', 'image/png'];

    if (!in_array($mimeType, $allowedTypes)) {
        return ['ok' => false, 'msg' => 'Only JPG and PNG allowed.'];
    }

    $extension = ($mimeType === 'image/png') ? 'png' : 'jpg';
    $uniqueName = uniqid('profile_', true) . '.' . $extension;
    $destPath = $targetDir . $uniqueName;

    $thumbWidth = 150; 
    
    if ($extension === 'png') {
        $source = imagecreatefrompng($file['tmp_name']);
    } else {
        $source = imagecreatefromjpeg($file['tmp_name']);
    }

    if (!$source) {
        return ['ok' => false, 'msg' => 'Error while trying to process the image.'];
    }

    list($width, $height) = getimagesize($file['tmp_name']);
    $thumbHeight = floor($height * ($thumbWidth / $width)); 

    $thumb = imagecreatetruecolor($thumbWidth, $thumbHeight);

    if ($extension === 'png') {
        imagealphablending($thumb, false);
        imagesavealpha($thumb, true);
    }

    imagecopyresampled($thumb, $source, 0, 0, 0, 0, $thumbWidth, $thumbHeight, $width, $height);

    $saved = false;
    if ($extension === 'png') {
        $saved = imagepng($thumb, $destPath);
    } else {
        $saved = imagejpeg($thumb, $destPath, 90);
    }

    imagedestroy($thumb);
    imagedestroy($source);

    if ($saved) {
        return ['ok' => true, 'filename' => $uniqueName];
    }
    return ['ok' => false, 'msg' => 'Error while trying to save thumbnail.'];
}

function registerUser($email, $login, $password, $file) {
    $mongo = get_db();

    $filter = ['login' => $login];
    $query = new MongoDB\Driver\Query($filter);
    $rows = $mongo->executeQuery('wai.users', $query);
    
    $existing = current($rows->toArray());
    if ($existing) {
        return ['ok' => false, 'msg' => 'Login already in use.'];
    }

    $photoResult = uploadProfilePhoto($file);
    if (!$photoResult['ok']) {
        return ['ok' => false, 'msg' => $photoResult['msg']];
    }

    $hash = password_hash($password, PASSWORD_DEFAULT);

    $bulk = new MongoDB\Driver\BulkWrite;
    $doc = [
        'email' => $email,
        'login' => $login,
        'password' => $hash,
        'profile_image' => $photoResult['filename'],
        'created_at' => new MongoDB\BSON\UTCDateTime()
    ];

    $bulk->insert($doc);
    
    try {
        $mongo->executeBulkWrite('wai.users', $bulk);
        return ['ok' => true];
    } catch (Exception $e) {
        return ['ok' => false, 'msg' => 'Data base error.'];
    }
}

function loginUser($login, $password) {
    $mongo = get_db();

    $filter = ['login' => $login];
    $query = new MongoDB\Driver\Query($filter);
    $rows = $mongo->executeQuery('wai.users', $query);
    $userArray = $rows->toArray();

    if (count($userArray) === 0) {
        return ['ok' => false, 'msg' => 'Login or password incorrect.'];
    }

    $user = $userArray[0];

    if (password_verify($password, $user->password)) {
        return [
            'ok' => true, 
            'user_id' => (string)$user->_id,
            'login' => $user->login,
            'profile_image' => $user->profile_image
        ];
    } else {
        return ['ok' => false, 'msg' => 'Login or password incorrect.'];
    }
}

function getPhotosByIds($idArray) {
    $mongo = get_db();
    $ids = [];

    foreach ($idArray as $id) {
        try {
            $ids[] = new MongoDB\BSON\ObjectId($id);
        } catch (Exception $e) {
            continue; 
        }
    }

    $filter = ['_id' => ['$in' => $ids]];
    $query = new MongoDB\Driver\Query($filter);
    
    try {
        $cursor = $mongo->executeQuery('wai.photos', $query);
        return $cursor->toArray();
    } catch (Exception $e) {
        return [];
    }
}
?>