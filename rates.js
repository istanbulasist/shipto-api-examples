const body = {
  from: { country: 'US', postal_code: '10001' },
  to: { country: 'DE', postal_code: '10117' },
  parcel: { weight_g: 2400, length_mm: 300, width_mm: 200, height_mm: 150 },
};
fetch('https://shipto.world/api/v1/rates', {
  method: 'POST',
  headers: { Authorization: 'Bearer ' + process.env.SHIPTO_KEY, 'Content-Type': 'application/json' },
  body: JSON.stringify(body),
}).then((r) => r.json()).then((j) => console.log(JSON.stringify(j, null, 2)));
