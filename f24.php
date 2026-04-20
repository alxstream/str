<?php
// 1. Target HLS stream
$url = 'https://live.france24.com/hls/live/2037218/F24_EN_HI_HLS/master_5000.m3u8';
$baseUrl = 'https://live.france24.com/hls/live/2037218/F24_EN_HI_HLS/';

// 2. Set a standard browser User-Agent to bypass CDN blocks
$options = [
    'http' => [
        'method' => "GET",
        'header' => "User-Agent: Mozilla/5.0 (Windows NT 10.0; Win64; x64)\r\n" .
                    "Accept: */*\r\n"
    ]
];
$context = stream_context_create($options);

// 3. Fetch the m3u8 manifest
$m3u8 = @file_get_contents($url, false, $context);

if ($m3u8 === FALSE) {
    http_response_code(404);
    die("Stream currently unavailable.");
}

// 4. Parse the manifest and rewrite relative paths to absolute URLs
$lines = explode("\n", $m3u8);
$output = "";

foreach ($lines as $line) {
    $line = trim($line);
    
    // If the line is a chunk (.ts) or another playlist and isn't already an absolute URL
    if (!empty($line) && strpos($line, '#') !== 0 && strpos($line, 'http') !== 0) {
        $line = $baseUrl . $line;
    }
    
    $output .= $line . "\n";
}

// 5. Serve the modified manifest back to the player
header('Content-Type: application/vnd.apple.mpegurl');
header('Access-Control-Allow-Origin: *'); // Good practice for web players
echo $output;
?>
