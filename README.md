# shipto API examples

Code examples for the [shipto](https://shipto.world/?utm_source=github&utm_medium=social) shipping API: get international shipping rates and create labels from your own store, ERP or script.

- Base URL: `https://shipto.world/api/v1`
- Auth: `Authorization: Bearer <key>` (`sk_test_...` for the sandbox, `sk_live_...` for production)
- Full spec: [openapi.yaml](openapi.yaml)

## Quick start

1. Create an account at https://shipto.world and make an API key in the dashboard.
2. Try a request (the sandbox key does not charge your balance):

```bash
curl https://shipto.world/api/v1/ping

curl -X POST https://shipto.world/api/v1/rates \
  -H "Authorization: Bearer $SHIPTO_KEY" \
  -H "Content-Type: application/json" \
  -d '{
    "from":   {"country": "US", "postal_code": "10001"},
    "to":     {"country": "DE", "postal_code": "10117"},
    "parcel": {"weight_g": 2400, "length_mm": 300, "width_mm": 200, "height_mm": 150}
  }'
```

The response is a list of offers sorted by price. `price_cents` is what the customer pays; pass the chosen `rate_id` (valid for 15 minutes) when creating a label.

## Examples

- [examples/rates.sh](examples/rates.sh): curl
- [examples/rates.py](examples/rates.py): Python (standard library only)
- [examples/rates.php](examples/rates.php): PHP 7+/8 (cURL)
- [examples/rates.js](examples/rates.js): Node.js 18+

Errors: `{"error": {"code": "...", "message": "..."}}`. Include the `X-Request-Id` response header when you contact support.

## Links

- Website: https://shipto.world/?utm_source=github&utm_medium=social
- Telegram: https://t.me/shiptoworldnow
