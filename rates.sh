#!/bin/sh
# Usage: SHIPTO_KEY=sk_test_... ./rates.sh
curl -s -X POST https://shipto.world/api/v1/rates \
  -H "Authorization: Bearer $SHIPTO_KEY" \
  -H "Content-Type: application/json" \
  -d '{"from":{"country":"US","postal_code":"10001"},"to":{"country":"DE","postal_code":"10117"},"parcel":{"weight_g":2400,"length_mm":300,"width_mm":200,"height_mm":150}}'
