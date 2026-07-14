// Rufus Scraper — Scrapeless Scraping API (Go example)
//
// Docs:  https://docs.scrapeless.com/en/scraping-api/quickstart/introduction/
// Token: https://app.scrapeless.com/passport/login?redirect=/quick-start
//
// Run:
//
//	export SCRAPELESS_API_TOKEN="your_api_token"
//	go run example.go
package main

import (
	"bytes"
	"encoding/json"
	"fmt"
	"io"
	"net/http"
	"os"
	"time"
)

const apiURL = "https://api.scrapeless.com/api/v1/scraper/request"

func main() {
	apiToken := os.Getenv("SCRAPELESS_API_TOKEN")
	if apiToken == "" {
		apiToken = "YOUR_API_TOKEN"
	}

	payload := map[string]any{
		"actor": "scraper.amazon",
		"input": map[string]any{
			"type":     "rufus",
			"keywords": "best noise cancelling headphones",
			"domain":   "www.amazon.com",
			// Add an "asin" to ask a product-aware question about one item:
			// "asin": "B0GN4CFF6H",
		},
	}

	body, err := json.Marshal(payload)
	if err != nil {
		panic(err)
	}

	req, err := http.NewRequest(http.MethodPost, apiURL, bytes.NewReader(body))
	if err != nil {
		panic(err)
	}
	req.Header.Set("Content-Type", "application/json")
	req.Header.Set("x-api-token", apiToken)

	client := &http.Client{Timeout: 180 * time.Second}
	resp, err := client.Do(req)
	if err != nil {
		panic(err)
	}
	defer resp.Body.Close()

	raw, err := io.ReadAll(resp.Body)
	if err != nil {
		panic(err)
	}
	if resp.StatusCode >= 300 {
		panic(fmt.Sprintf("request failed: %d %s", resp.StatusCode, raw))
	}

	var data struct {
		Result struct {
			UserQuery     string `json:"user_query"`
			InferenceText string `json:"inference_text"`
		} `json:"result"`
	}
	if err := json.Unmarshal(raw, &data); err != nil {
		panic(err)
	}

	fmt.Println("Query: ", data.Result.UserQuery)
	fmt.Println("\nAnswer:\n", data.Result.InferenceText)

	var pretty bytes.Buffer
	_ = json.Indent(&pretty, raw, "", "  ")
	fmt.Println("\nRaw response:\n", pretty.String())
}
