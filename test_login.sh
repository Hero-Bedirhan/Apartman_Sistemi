#!/bin/bash

echo "=== Login Test ==="
echo ""
echo "Testing login functionality..."
echo ""

# Test login with curl
RESPONSE=$(curl -L -c cookies.txt -b cookies.txt -X POST http://localhost:8888/login \
  -d "email=admin@apartman.com" \
  -d "password=12345678" \
  -d "csrf_token=test" \
  -s -w "\n%{http_code}")

HTTP_CODE=$(echo "$RESPONSE" | tail -n1)
echo "HTTP Response Code: $HTTP_CODE"
echo ""

if [ "$HTTP_CODE" = "200" ] || [ "$HTTP_CODE" = "302" ]; then
    echo "✓ Login request successful"
else
    echo "✗ Login request failed"
fi

# Clean up
rm -f cookies.txt

echo ""
echo "=== Manual Test Instructions ==="
echo "1. Open browser in incognito/private mode"
echo "2. Go to: http://localhost:8888/"
echo "3. You should see the login page"
echo "4. Try logging in with:"
echo "   - Email: admin@apartman.com"
echo "   - Password: 12345678"
echo ""
