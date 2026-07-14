// Rufus Scraper — Scrapeless Scraping API (Java example)
//
// Docs:  https://docs.scrapeless.com/en/scraping-api/quickstart/introduction/
// Token: https://app.scrapeless.com/passport/login?redirect=/quick-start
//
// Run (Java 11+, uses the built-in HttpClient):
//   export SCRAPELESS_API_TOKEN="your_api_token"
//   java Example.java

import java.net.URI;
import java.net.http.HttpClient;
import java.net.http.HttpRequest;
import java.net.http.HttpResponse;
import java.time.Duration;

public class Example {

    private static final String API_URL = "https://api.scrapeless.com/api/v1/scraper/request";

    public static void main(String[] args) throws Exception {
        String apiToken = System.getenv().getOrDefault("SCRAPELESS_API_TOKEN", "YOUR_API_TOKEN");

        // Add an "asin" field inside "input" to ask a product-aware question about one item.
        String payload = """
            {
              "actor": "scraper.amazon",
              "input": {
                "type": "rufus",
                "keywords": "best noise cancelling headphones",
                "domain": "www.amazon.com"
              }
            }
            """;

        HttpClient client = HttpClient.newBuilder()
                .connectTimeout(Duration.ofSeconds(30))
                .build();

        HttpRequest request = HttpRequest.newBuilder()
                .uri(URI.create(API_URL))
                .timeout(Duration.ofSeconds(180))
                .header("Content-Type", "application/json")
                .header("x-api-token", apiToken)
                .POST(HttpRequest.BodyPublishers.ofString(payload))
                .build();

        HttpResponse<String> response = client.send(request, HttpResponse.BodyHandlers.ofString());

        if (response.statusCode() >= 300) {
            throw new RuntimeException("Request failed: " + response.statusCode() + " " + response.body());
        }

        System.out.println("HTTP status: " + response.statusCode());
        System.out.println("Raw response:\n" + response.body());
    }
}
