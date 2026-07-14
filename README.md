# Rufus Scraper

<p align="center">
  <a href="https://app.scrapeless.com/passport/login?redirect=/quick-start&utm_source=github&utm_medium=repo&utm_campaign=rufus_scraper" target="_blank">
    <img src="./assets/banner.svg" alt="Scrapeless Rufus Scraper - collect Amazon Rufus shopping recommendations with one API call" width="100%" />
  </a>
</p>

<p align="center">
  <a href="https://app.scrapeless.com/passport/login?redirect=/quick-start&utm_source=github&utm_medium=repo&utm_campaign=rufus_scraper">
    <img alt="Try Scrapeless" src="https://img.shields.io/badge/Try%20Scrapeless-Start%20Free-1A73E8?style=for-the-badge" />
  </a>
  <a href="https://www.scrapeless.com/en/blog?utm_source=github&utm_medium=repo&utm_campaign=rufus_scraper">
    <img alt="Blog" src="https://img.shields.io/badge/Blog-Web%20Scraping%20Guides-22C55E?style=for-the-badge" />
  </a>
  <a href="https://x.com/Scrapelessteam">
    <img alt="X" src="https://img.shields.io/badge/X-Scrapeless-000000?style=for-the-badge" />
  </a>
  <a href="https://www.linkedin.com/company/scrapeless/">
    <img alt="LinkedIn" src="https://img.shields.io/badge/LinkedIn-Scrapeless-0A66C2?style=for-the-badge" />
  </a>
</p>

Collect Amazon Rufus shopping recommendations through the **Scrapeless Scraping API** (`scraper.amazon`, type `rufus`), including the synthesized answer, the grouped-and-ranked product picks with Rufus's rationale, and the follow-up questions Rufus suggests, without reverse-engineering the Amazon app, maintaining browsers, or building your own anti-blocking stack.

Rufus is Amazon's in-app generative shopping assistant. Use this repo when you need a repeatable way to monitor which products Rufus recommends for a query, how it groups and ranks them, which questions it suggests next, or to ask Rufus a **product-aware** question about a specific ASIN.

- **Full documentation:** https://docs.scrapeless.com/en/scraping-api/quickstart/introduction/
- **Get your `x-api-token`:** https://app.scrapeless.com/passport/login?redirect=/quick-start
- **API endpoint:** `POST https://api.scrapeless.com/api/v1/scraper/request`

## How it works

Send a single `POST` request to the Scrapeless Scraping API with your token in
the `x-api-token` header. The body specifies the actor (`scraper.amazon`) and an
`input` object with `type: "rufus"`, your `keywords` (the shopping question),
and the storefront `domain`. The API returns the result synchronously in
`result`.

```http
POST https://api.scrapeless.com/api/v1/scraper/request
Content-Type: application/json
x-api-token: <YOUR_API_TOKEN>
```

## Quick start (curl)

```bash
curl 'https://api.scrapeless.com/api/v1/scraper/request' \
  --header 'Content-Type: application/json' \
  --header 'x-api-token: YOUR_API_TOKEN' \
  --data '{
    "actor": "scraper.amazon",
    "input": {
      "type": "rufus",
      "keywords": "best noise cancelling headphones",
      "domain": "www.amazon.com"
    }
  }'
```

## Product-aware questions (ASIN)

Add an `asin` to scope the question to one specific product. With the ASIN set,
Rufus answers about that exact item instead of the whole category:

```bash
curl 'https://api.scrapeless.com/api/v1/scraper/request' \
  --header 'Content-Type: application/json' \
  --header 'x-api-token: YOUR_API_TOKEN' \
  --data '{
    "actor": "scraper.amazon",
    "input": {
      "type": "rufus",
      "keywords": "Is this good for the gym and running?",
      "domain": "www.amazon.com",
      "asin": "B0GN4CFF6H"
    }
  }'
```

Ask the same question **without** the `asin` and Rufus replies with a generic
"which product are you asking about?" — the ASIN is what makes the answer
product-specific.

## Response shape

The Scraping API returns the answer synchronously (fields shown are from a live
run; text and lists are trimmed and illustrative):

```json
{
  "metadata": { "type": "rufus", "rawUrl": "https://..." },
  "result": {
    "request_context": { "requestId": "...", "sessionId": "..." },
    "user_query": "best noise cancelling headphones",
    "inference_text": "Here are some of the best noise-cancelling headphones ...",
    "content_blocks": [
      {
        "type": "product_section",
        "title": "Top Picks - Best ANC",
        "products": [{ "asin": "B0...", "title": "...", "rationale": "..." }]
      }
    ],
    "products": [{ "asin": "B0...", "title": "...", "section": "Top Picks - Best ANC" }],
    "related_questions": ["Compare battery life", "Best for travel"],
    "sources": []
  }
}
```

### Top-level fields

| Field      | Type   | Description                                     |
| ---------- | ------ | ----------------------------------------------- |
| `metadata` | object | Run metadata (`type`, `rawUrl`).                |
| `result`   | object | Rufus answer (fields below).                    |

### `result` fields

| Field                | Type   | Description                                                         |
| -------------------- | ------ | ------------------------------------------------------------------- |
| `request_context`    | object | Request/session identifiers for the captured answer.                |
| `user_query`         | string | The question sent to Rufus.                                         |
| `inference_text`     | string | Rufus's synthesized answer.                                         |
| `content_blocks`     | array  | Ordered text and `product_section` blocks (grouped, ranked picks).  |
| `products`           | array  | Flattened product list (`asin`, `title`, `section`, rationale).     |
| `related_questions`  | array  | Follow-up questions Rufus suggests.                                 |
| `sources`            | array  | Backing links, when present.                                        |

For the complete field list, see the [Scrapeless Scraping API documentation](https://docs.scrapeless.com/en/scraping-api/quickstart/introduction/).

## Code examples

Ready-to-run examples live in [`examples/`](./examples):

| Language | File                                       | Run                                         |
| -------- | ------------------------------------------ | ------------------------------------------- |
| Python   | [`example.py`](./examples/example.py)      | `pip install requests && python example.py` |
| Node.js  | [`example.js`](./examples/example.js)      | `node example.js` (Node 18+)                |
| Go       | [`example.go`](./examples/example.go)      | `go run example.go`                         |
| Java     | [`Example.java`](./examples/Example.java)  | `java Example.java` (Java 11+)              |
| PHP      | [`example.php`](./examples/example.php)    | `php example.php`                           |

All examples read the token from the `SCRAPELESS_API_TOKEN` environment variable:

```bash
export SCRAPELESS_API_TOKEN="your_api_token"
```

## Practical use cases

### Share-of-recommendation tracking

Run your category queries on a schedule and record which ASINs Rufus names, in which section, and in what order. Track how your product's share of Rufus recommendations changes over time.

### Product-page Q&A monitoring

Use the `asin` input to see how Rufus answers common buying questions about a specific product — fit, use case, comparisons — so you know what shoppers are being told at the point of decision.

### Competitor and assortment intelligence

Collect the grouped picks and rationale Rufus gives for "best X" prompts to understand how Amazon's assistant frames a category and where competitors appear.

### Dataset and workflow automation

Pipe Rufus answers into dashboards, spreadsheets, data warehouses, or alerting workflows through the synchronous API response.

## Why use Scrapeless for Rufus scraping?

| Benefit | What it means for your team |
| ------- | --------------------------- |
| One API call | Query Rufus through the same Scrapeless Scraping API used for other Amazon data. |
| Structured output | Receive the answer, grouped product sections, a flattened product list, and follow-up questions in a developer-friendly response. |
| Product-aware | Pass an `asin` to scope a question to one product for follow-up discovery. |
| Less maintenance | Avoid building app automation, selectors, proxy rotation, and anti-blocking logic yourself. |
| Production integration | Use API tokens and language examples to connect Rufus data to real applications quickly. |

## FAQ

### What is Rufus Scraper?

Rufus Scraper uses the Scrapeless Scraping API actor `scraper.amazon` with `type: "rufus"` to send a shopping question to Amazon Rufus and return structured answer data — the synthesized answer, grouped-and-ranked product picks with rationale, and suggested follow-up questions.

### How do I ask about a specific product?

Add an `asin` field to the `input`. Rufus then answers about that exact product. Without the `asin`, the same question gets a generic "which product?" reply.

### Do I need to run a browser or proxy pool?

No. This repo shows how to call the Scrapeless API. Scrapeless handles the scraping workflow behind the API, so your application only sends requests and processes the returned data.

### Is Rufus data available per query only?

Yes. A Rufus response is a snapshot of a recommendation for a specific query at a specific moment, not a catalog export. Capture answers over time to track changes.

### What should I consider before using AI scraping in production?

Make sure your use case complies with applicable laws, platform terms, privacy requirements, and your organization's data policies. Avoid collecting sensitive, private, or unauthorized information.

## Learn more

- [Scrapeless Scraping API documentation](https://docs.scrapeless.com/en/scraping-api/quickstart/introduction/)
- [Amazon Rufus data guide](https://www.scrapeless.com/en/blog/amazon-rufus-data)
- [Scrapeless dashboard](https://app.scrapeless.com/passport/login?redirect=/quick-start)
- [Scrapeless website](https://www.scrapeless.com/en)

## Contact us

Need help building a Rufus monitoring workflow or scaling Amazon recommendation collection?

- Join our [Discord](https://discord.gg/VU2vtbq7Q2).
- Contact us on [Telegram](https://t.me/scrapeless).
- For repo-specific issues or improvements, open an issue or pull request in this repository.
