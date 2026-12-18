<?php

function getResourcesByType($resources, $type) {
  return array_filter(
    $resources,
    fn($resource) => $resource["type"] === $type
  );
}

function getResourceSummaries($resources) {
  return array_map(
    fn($resource) => $resource["title"] . " (" . $resource["type"] . ")",
    $resources
  );
}

function formatCount($count) {
  return $count === 1 ? "1 resource" : $count . " resources";
}

function fileKind($path) {
  $ext = strtolower(pathinfo($path, PATHINFO_EXTENSION));
  if (in_array($ext, ['jpg', 'jpeg', 'png', 'webp'], true)) {
    return 'image';
  }
  if ($ext === 'mp4') {
    return 'video';
  }
  if ($ext === 'mp3') {
    return 'audio';
  }
  return 'other';
}

function handleUpload($file, &$errors) {
  $allowed = [
    'image/jpeg'      => 'jpg',
    'image/png'       => 'png',
    'image/webp'      => 'webp',
    'application/pdf' => 'pdf',
    'audio/mpeg'      => 'mp3',
    'video/mp4'       => 'mp4',
  ];
  $maxSize = 5 * 1024 * 1024;

  if ($file === null || $file['error'] === UPLOAD_ERR_NO_FILE) {
    return null;
  }
  if ($file['error'] !== UPLOAD_ERR_OK) {
    $errors[] = 'The upload failed. Please try again.';
    return null;
  }
  if ($file['size'] > $maxSize) {
    $errors[] = 'File is too large (maximum 5 MB).';
    return null;
  }
  $finfo = new finfo(FILEINFO_MIME_TYPE);
  $mime = $finfo->file($file['tmp_name']);
  if (!isset($allowed[$mime])) {
    $errors[] = 'Only JPG, PNG, WEBP, PDF, MP3 or MP4 files are allowed.';
    return null;
  }
  return [
    'tmp'  => $file['tmp_name'],
    'name' => bin2hex(random_bytes(16)) . '.' . $allowed[$mime],
  ];
}

function storeUpload($upload, &$errors) {
  $target = __DIR__ . '/uploads/' . $upload['name'];
  if (!move_uploaded_file($upload['tmp'], $target)) {
    $errors[] = 'The file could not be saved.';
    return null;
  }
  return 'uploads/' . $upload['name'];
}

function deleteUploadedFile($filePath) {
  if (!empty($filePath) && strpos($filePath, 'uploads/') === 0) {
    $path = __DIR__ . '/uploads/' . basename($filePath);
    if (is_file($path)) {
      unlink($path);
    }
  }
}
