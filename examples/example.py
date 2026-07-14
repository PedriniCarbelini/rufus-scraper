"""
Rufus Scraper — Scrapeless Scraping API (Python example)

Docs:  https://docs.scrapeless.com/en/scraping-api/quickstart/introduction/
Token: https://app.scrapeless.com/passport/login?redirect=/quick-start

Run:
    export SCRAPELESS_API_TOKEN="your_api_token"
    pip install requests
    python example.py
"""

import os
import json
import requests

API_URL = "https://api.scrapeless.com/api/v1/scraper/request"
API_TOKEN = os.environ.get("SCRAPELESS_API_TOKEN", "YOUR_API_TOKEN")

payload = {
    "actor": "scraper.amazon",
    "input": {
        "type": "rufus",
        "keywords": "best noise cancelling headphones",
        "domain": "www.amazon.com",
        # Add an "asin" to ask a product-aware question about one item:
        # "asin": "B0GN4CFF6H",
    },
}

headers = {
    "Content-Type": "application/json",
    "x-api-token": API_TOKEN,
}


def main():
    response = requests.post(API_URL, headers=headers, json=payload, timeout=180)
    response.raise_for_status()

    data = response.json()
    result = data.get("result", {})

    print("Query:  ", result.get("user_query"))
    print("\nAnswer:\n", result.get("inference_text", ""))

    for product in result.get("products", []) or []:
        print(f"- [{product.get('section')}] {product.get('asin')} {product.get('title')}")

    print("\nFollow-up questions:", result.get("related_questions", []))

    # Full response
    print("\nRaw response:\n", json.dumps(data, indent=2, ensure_ascii=False))


if __name__ == "__main__":
    main()
