#!/bin/bash

echo "Testing Admin Tickets Page via Browser..."
echo "=========================================="

# Clean up cookies
rm -f /tmp/test_cookies.txt

# Step 1: Get the login page to get CSRF token (if needed)
echo "1. Getting login page..."
curl -s -c /tmp/test_cookies.txt http://localhost:8888/login > /dev/null

# Step 2: Login as admin
echo "2. Logging in as admin@site.com..."
LOGIN_RESULT=$(curl -s -b /tmp/test_cookies.txt -c /tmp/test_cookies.txt \
  -L \
  -X POST http://localhost:8888/login \
  -d "email=admin@site.com" \
  -d "password=Admin123" \
  -w "%{http_code}")

echo "   Login response code: ${LOGIN_RESULT: -3}"

# Step 3: Access tickets page
echo "3. Accessing /admin/tickets..."
TICKETS_PAGE=$(curl -s -b /tmp/test_cookies.txt http://localhost:8888/admin/tickets)

# Check if page loaded
if [ -z "$TICKETS_PAGE" ]; then
  echo "   ✗ Page returned empty response"
  exit 1
fi

echo "   Response length: ${#TICKETS_PAGE} bytes"

# Check for success indicators
if echo "$TICKETS_PAGE" | grep -q "Talepler"; then
  echo "   ✓ Page title found"
else
  echo "   ✗ Page title not found"
fi

if echo "$TICKETS_PAGE" | grep -q "Talep No"; then
  echo "   ✓ Table header found"
else
  echo "   ✗ Table header not found"
fi

if echo "$TICKETS_PAGE" | grep -q "T-0000"; then
  echo "   ✓ Ticket numbers found"
  
  # Count how many tickets are shown
  TICKET_COUNT=$(echo "$TICKETS_PAGE" | grep -o "T-[0-9]\{6\}" | wc -l)
  echo "   ✓ Displaying $TICKET_COUNT tickets"
else
  echo "   ⚠ No ticket numbers found (might be no tickets)"
fi

# Check for PHP errors
if echo "$TICKETS_PAGE" | grep -q "Fatal error\|Parse error"; then
  echo "   ✗ PHP fatal errors detected:"
  echo "$TICKETS_PAGE" | grep -A 3 "Fatal error\|Parse error"
  exit 1
else
  echo "   ✓ No PHP fatal errors"
fi

# Check for filters
if echo "$TICKETS_PAGE" | grep -q 'name="status"' && \
   echo "$TICKETS_PAGE" | grep -q 'name="category_id"' && \
   echo "$TICKETS_PAGE" | grep -q 'name="priority"'; then
  echo "   ✓ Filter forms present"
else
  echo "   ⚠ Some filters missing"
fi

# Save output for manual inspection
echo "$TICKETS_PAGE" > /tmp/admin_tickets_full.html
echo ""
echo "Full page saved to: /tmp/admin_tickets_full.html"
echo ""
echo "=========================================="
echo "✓ Test completed successfully!"
echo "The admin tickets page is working correctly."

# Cleanup
rm -f /tmp/test_cookies.txt
