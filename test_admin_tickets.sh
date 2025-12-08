#!/bin/bash

# Test the admin tickets page by logging in first and then accessing the tickets page

echo "Testing admin tickets page..."

# Get session by logging in
echo "1. Logging in as admin..."
LOGIN_RESPONSE=$(curl -s -c /tmp/cookies.txt -b /tmp/cookies.txt \
  -X POST http://localhost:8888/login \
  -d "email=admin@apartman.com" \
  -d "password=Admin123")

# Check if login was successful
if echo "$LOGIN_RESPONSE" | grep -q "dashboard"; then
  echo "   ✓ Login successful"
else
  echo "   ✗ Login failed"
  echo "   Response: $LOGIN_RESPONSE"
  exit 1
fi

# Access the tickets page
echo "2. Accessing /admin/tickets..."
TICKETS_RESPONSE=$(curl -s -b /tmp/cookies.txt http://localhost:8888/admin/tickets)

# Check if page loads successfully
if echo "$TICKETS_RESPONSE" | grep -q "Talepler"; then
  echo "   ✓ Page loaded successfully"
  
  # Check for specific elements
  if echo "$TICKETS_RESPONSE" | grep -q "Talep No"; then
    echo "   ✓ Table header found"
  else
    echo "   ✗ Table header not found"
  fi
  
  if echo "$TICKETS_RESPONSE" | grep -q "T-0000"; then
    echo "   ✓ Ticket numbers are displaying"
  else
    echo "   ⚠ No ticket numbers found (might be no tickets)"
  fi
  
  if echo "$TICKETS_RESPONSE" | grep -q "category_name"; then
    echo "   ✗ PHP variable not rendered properly"
  else
    echo "   ✓ PHP variables rendered correctly"
  fi
  
  # Save to file for inspection
  echo "$TICKETS_RESPONSE" > /tmp/admin_tickets_response.html
  echo "   Response saved to /tmp/admin_tickets_response.html"
  
else
  echo "   ✗ Page failed to load or has errors"
  echo "   Response length: ${#TICKETS_RESPONSE} bytes"
  
  # Check for PHP errors
  if echo "$TICKETS_RESPONSE" | grep -q "Fatal error\|Warning\|Notice"; then
    echo "   ✗ PHP errors detected:"
    echo "$TICKETS_RESPONSE" | grep -E "Fatal error|Warning|Notice" | head -5
  fi
  
  # Save error response
  echo "$TICKETS_RESPONSE" > /tmp/admin_tickets_error.html
  echo "   Error response saved to /tmp/admin_tickets_error.html"
fi

# Cleanup
rm -f /tmp/cookies.txt

echo ""
echo "Test completed!"
