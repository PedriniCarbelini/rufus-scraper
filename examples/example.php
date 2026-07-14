<?php
/**
 * Rufus Scraper — Scrapeless Scraping API (PHP example)
 *
 * Docs:  https://docs.scrapeless.com/en/scraping-api/quickstart/introduction/
 * Token: https://app.scrapeless.com/passport/login?redirect=/quick-start
 *
 * Run (requires the php-curl extension):
 *   export SCRAPELESS_API_TOKEN="your_api_token"
 *   php example.php
 */

$apiUrl = "https://api.scrapeless.com/api/v1/scraper/request";
$apiToken = getenv("SCRAPELESS_API_TOKEN") ?: "YOUR_API_TOKEN";

$payload = [
    "actor" => "scraper.amazon",
    "input" => [
        "type"     => "rufus",
        "keywords" => "best noise cancelling headphones",
        "domain"   => "www.amazon.com",
        // Add an "asin" to ask a product-aware question about one item:
        // "asin" => "B0GN4CFF6H",
    ],
];

$ch = curl_init($apiUrl);
curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_POST           => true,
    CURLOPT_TIMEOUT        => 180,
    CURLOPT_HTTPHEADER     => [
        "Content-Type: application/json",
        "x-api-token: " . $apiToken,
    ],
    CURLOPT_POSTFIELDS => json_encode($payload),
]);

$response = curl_exec($ch);
if ($response === false) {
    fwrite(STDERR, "Request failed: " . curl_error($ch) . PHP_EOL);
    exit(1);
}

$status = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

if ($status >= 300) {
    fwrite(STDERR, "Request failed: HTTP {$status}\n{$response}\n");
    exit(1);
}

$data = json_decode($response, true);
$result = $data["result"] ?? [];

echo "Query:  " . ($result["user_query"] ?? "") . PHP_EOL;
echo PHP_EOL . "Answer:" . PHP_EOL . ($result["inference_text"] ?? "") . PHP_EOL;

foreach (($result["products"] ?? []) as $product) {
    echo "- [" . ($product["section"] ?? "") . "] " . ($product["asin"] ?? "") . " " . ($product["title"] ?? "") . PHP_EOL;
}

echo PHP_EOL . "Raw response:" . PHP_EOL;
echo json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) . PHP_EOL;
