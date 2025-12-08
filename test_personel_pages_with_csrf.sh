#!/bin/bash

# Personel Paneli Sayfa Testi (CSRF Token ile)
echo "========================================="
echo "Personel Paneli Sayfa Testi (CSRF Token ile)"
echo "========================================="
echo ""

COOKIE_JAR="/tmp/personel_cookie.txt"
rm -f $COOKIE_JAR

# 1. Login sayfasını al ve CSRF token'ı çıkar
echo "1. CSRF token alınıyor..."
CSRF_TOKEN=$(curl -c $COOKIE_JAR -s http://localhost:8080/login | grep -o 'name="csrf_token" value="[^"]*"' | grep -o 'value="[^"]*"' | sed 's/value="//;s/"//')

if [ -z "$CSRF_TOKEN" ]; then
    echo "✗ CSRF token alınamadı!"
    exit 1
fi

echo "✓ CSRF token alındı: ${CSRF_TOKEN:0:20}..."

# 2. Login yap
echo ""
echo "2. Login işlemi yapılıyor..."
STATUS=$(curl -b $COOKIE_JAR -c $COOKIE_JAR -X POST http://localhost:8080/login \
  -d "email=personel@site.com" \
  -d "password=password" \
  -d "csrf_token=$CSRF_TOKEN" \
  -L -s -o /dev/null -w "%{http_code}")

echo "Login Status: $STATUS"

if [ "$STATUS" -ne 200 ]; then
    echo "✗ Login başarısız!"
    
    # Hata mesajını göster
    curl -b $COOKIE_JAR -c $COOKIE_JAR -X POST http://localhost:8080/login \
      -d "email=personel@site.com" \
      -d "password=password" \
      -d "csrf_token=$CSRF_TOKEN" \
      -L -s | grep -o '<div class="alert[^>]*>.*</div>' | head -1
    
    exit 1
fi

echo ""
echo "3. Personel Dashboard testi..."
STATUS=$(curl -b $COOKIE_JAR -s -o /dev/null -w "%{http_code}" http://localhost:8080/staff/dashboard)
if [ "$STATUS" -eq 200 ]; then
    echo "✓ Dashboard: OK (HTTP $STATUS)"
else
    echo "✗ Dashboard: HATA (HTTP $STATUS)"
fi

echo ""
echo "4. Görevlerim sayfası testi..."
STATUS=$(curl -b $COOKIE_JAR -s -o /dev/null -w "%{http_code}" http://localhost:8080/staff/tickets)
if [ "$STATUS" -eq 200 ]; then
    echo "✓ Görevlerim: OK (HTTP $STATUS)"
else
    echo "✗ Görevlerim: HATA (HTTP $STATUS)"
fi

echo ""
echo "5. Performans sayfası testi..."
STATUS=$(curl -b $COOKIE_JAR -s -o /dev/null -w "%{http_code}" http://localhost:8080/staff/stats)
if [ "$STATUS" -eq 200 ]; then
    echo "✓ Performans: OK (HTTP $STATUS)"
else
    echo "✗ Performans: HATA (HTTP $STATUS)"
fi

echo ""
echo "6. Bildirimler sayfası testi..."
STATUS=$(curl -b $COOKIE_JAR -s -o /dev/null -w "%{http_code}" http://localhost:8080/staff/notifications)
if [ "$STATUS" -eq 200 ]; then
    echo "✓ Bildirimler: OK (HTTP $STATUS)"
else
    echo "✗ Bildirimler: HATA (HTTP $STATUS)"
fi

echo ""
echo "7. Talep detay sayfası testi..."
STATUS=$(curl -b $COOKIE_JAR -s -o /dev/null -w "%{http_code}" http://localhost:8080/staff/tickets/1)
if [ "$STATUS" -eq 200 ]; then
    echo "✓ Talep Detay: OK (HTTP $STATUS)"
else
    echo "✗ Talep Detay: HATA (HTTP $STATUS)"
fi

# Temizlik
rm -f $COOKIE_JAR

echo ""
echo "========================================="
echo "Test tamamlandı!"
echo "========================================="
