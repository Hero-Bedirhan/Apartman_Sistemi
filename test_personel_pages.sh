#!/bin/bash

# Personel Paneli Sayfa Testi
echo "========================================="
echo "Personel Paneli Sayfa Testi"
echo "========================================="
echo ""

# Login yap ve cookie al
echo "1. Login işlemi yapılıyor..."
COOKIE_JAR="/tmp/personel_cookie.txt"
rm -f $COOKIE_JAR

curl -c $COOKIE_JAR -X POST http://localhost:8080/login \
  -d "email=personel@site.com" \
  -d "password=password" \
  -L -s -o /dev/null -w "Login Status: %{http_code}\n"

echo ""
echo "2. Personel Dashboard testi..."
STATUS=$(curl -b $COOKIE_JAR -s -o /dev/null -w "%{http_code}" http://localhost:8080/staff/dashboard)
if [ "$STATUS" -eq 200 ]; then
    echo "✓ Dashboard: OK (HTTP $STATUS)"
else
    echo "✗ Dashboard: HATA (HTTP $STATUS)"
fi

echo ""
echo "3. Görevlerim sayfası testi..."
STATUS=$(curl -b $COOKIE_JAR -s -o /dev/null -w "%{http_code}" http://localhost:8080/staff/tickets)
if [ "$STATUS" -eq 200 ]; then
    echo "✓ Görevlerim: OK (HTTP $STATUS)"
else
    echo "✗ Görevlerim: HATA (HTTP $STATUS)"
fi

echo ""
echo "4. Performans sayfası testi..."
STATUS=$(curl -b $COOKIE_JAR -s -o /dev/null -w "%{http_code}" http://localhost:8080/staff/stats)
if [ "$STATUS" -eq 200 ]; then
    echo "✓ Performans: OK (HTTP $STATUS)"
else
    echo "✗ Performans: HATA (HTTP $STATUS)"
fi

echo ""
echo "5. Bildirimler sayfası testi..."
STATUS=$(curl -b $COOKIE_JAR -s -o /dev/null -w "%{http_code}" http://localhost:8080/staff/notifications)
if [ "$STATUS" -eq 200 ]; then
    echo "✓ Bildirimler: OK (HTTP $STATUS)"
else
    echo "✗ Bildirimler: HATA (HTTP $STATUS)"
fi

echo ""
echo "6. Talep detay sayfası testi..."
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
