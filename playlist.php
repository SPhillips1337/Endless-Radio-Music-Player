<?php
header('Content-Type: application/json');

$musicDir = './';
$files = [];

// Get all files from the directory
$allFiles = scandir($musicDir);

// Filter for music files and remove the . and .. entries
foreach ($allFiles as $file) {
    if ($file !== '.' && $file !== '..' && is_file($file)) {
        // Check for common music file extensions
        $extension = pathinfo($file, PATHINFO_EXTENSION);
        if (in_array(strtolower($extension), ['mp3', 'mkv', 'mp4', 'ogg', 'flac'])) {
            $files[] = $file;
        }
    }
}

// Encode the file list as JSON and output it
echo json_encode($files);
?>
