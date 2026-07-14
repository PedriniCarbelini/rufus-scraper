/**
 * Rufus Scraper — Scrapeless Scraping API (Node.js example)
 *
 * Docs:  https://docs.scrapeless.com/en/scraping-api/quickstart/introduction/
 * Token: https://app.scrapeless.com/passport/login?redirect=/quick-start
 *
 * Run (Node.js 18+, uses the built-in fetch):
 *   export SCRAPELESS_API_TOKEN="your_api_token"
 *   node example.js
 */

const API_URL = "https://api.scrapeless.com/api/v1/scraper/request";
const API_TOKEN = process.env.SCRAPELESS_API_TOKEN || "YOUR_API_TOKEN";

const payload = {
  actor: "scraper.amazon",
  input: {
    type: "rufus",
    keywords: "best noise cancelling headphones",
    domain: "www.amazon.com",
    // Add an "asin" to ask a product-aware question about one item:
    // asin: "B0GN4CFF6H",
  },
};

async function main() {
  const response = await fetch(API_URL, {
    method: "POST",
    headers: {
      "Content-Type": "application/json",
      "x-api-token": API_TOKEN,
    },
    body: JSON.stringify(payload),
  });

  if (!response.ok) {
    throw new Error(`Request failed: ${response.status} ${await response.text()}`);
  }

  const data = await response.json();
  const result = data.result || {};

  console.log("Query: ", result.user_query);
  console.log("\nAnswer:\n", result.inference_text || "");

  for (const product of result.products || []) {
    console.log(`- [${product.section}] ${product.asin} ${product.title}`);
  }

  console.log("\nFollow-up questions:", result.related_questions || []);

  console.log("\nRaw response:\n", JSON.stringify(data, null, 2));
}

main().catch((err) => {
  console.error(err);
  process.exit(1);
});
