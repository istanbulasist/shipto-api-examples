import json, os, urllib.request

body = {
    "from": {"country": "US", "postal_code": "10001"},
    "to": {"country": "DE", "postal_code": "10117"},
    "parcel": {"weight_g": 2400, "length_mm": 300, "width_mm": 200, "height_mm": 150},
}
req = urllib.request.Request(
    "https://shipto.world/api/v1/rates",
    data=json.dumps(body).encode(),
    headers={"Authorization": "Bearer " + os.environ["SHIPTO_KEY"], "Content-Type": "application/json"},
)
print(json.dumps(json.load(urllib.request.urlopen(req)), indent=2))
