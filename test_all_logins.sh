#!/bin/bash
echo "=== TEST ADMIN LOGIN ==="
curl -s -X POST "http://localhost:8000/api/login" \
  -H "Content-Type: application/x-www-form-urlencoded" \
  --data-urlencode "email=admin@hospital.com" \
  --data-urlencode "password=admin123"

echo ""
echo ""
echo "=== TEST DOKTER LOGIN ==="
curl -s -X POST "http://localhost:8000/api/login" \
  -H "Content-Type: application/x-www-form-urlencoded" \
  --data-urlencode "email=dokter@hospital.com" \
  --data-urlencode "password=dokter123"

echo ""
echo ""
echo "=== TEST PASIEN LOGIN ==="
curl -s -X POST "http://localhost:8000/api/login" \
  -H "Content-Type: application/x-www-form-urlencoded" \
  --data-urlencode "email=pasien@hospital.com" \
  --data-urlencode "password=pasien123"
