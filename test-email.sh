#!/bin/bash

# Colors
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
RED='\033[0;31m'
BLUE='\033[0;34m'
NC='\033[0m' # No Color

echo -e "${BLUE}================================================${NC}"
echo -e "${BLUE}  📧 Email Configuration Test - Arise Digital${NC}"
echo -e "${BLUE}================================================${NC}"
echo ""

# Check if .env exists
if [ ! -f .env ]; then
    echo -e "${RED}❌ File .env tidak ditemukan!${NC}"
    exit 1
fi

# Read email configuration
MAIL_MAILER=$(grep MAIL_MAILER .env | cut -d '=' -f2)
MAIL_HOST=$(grep MAIL_HOST .env | cut -d '=' -f2)
MAIL_USERNAME=$(grep MAIL_USERNAME .env | cut -d '=' -f2)
MAIL_FROM=$(grep MAIL_FROM_ADDRESS .env | cut -d '=' -f2 | tr -d '"')

echo -e "${YELLOW}📋 Current Configuration:${NC}"
echo "   MAIL_MAILER: $MAIL_MAILER"
echo "   MAIL_HOST: $MAIL_HOST"
echo "   MAIL_USERNAME: $MAIL_USERNAME"
echo "   MAIL_FROM: $MAIL_FROM"
echo ""

# Check if configuration is still default
if [[ "$MAIL_USERNAME" == *"your-email"* ]] || [[ "$MAIL_USERNAME" == "null" ]]; then
    echo -e "${RED}❌ Email belum dikonfigurasi!${NC}"
    echo ""
    echo -e "${YELLOW}📝 Langkah setup:${NC}"
    echo "   1. Buka file .env"
    echo "   2. Update MAIL_USERNAME dengan Gmail Anda"
    echo "   3. Update MAIL_PASSWORD dengan App Password Gmail"
    echo ""
    echo -e "${BLUE}ℹ️  Baca EMAIL_SETUP_GUIDE.md untuk instruksi lengkap${NC}"
    exit 1
fi

echo -e "${YELLOW}📧 Masukkan email tujuan untuk test:${NC}"
read -p "   Email: " TO_EMAIL

if [ -z "$TO_EMAIL" ]; then
    echo -e "${RED}❌ Email tidak boleh kosong!${NC}"
    exit 1
fi

echo ""
echo -e "${BLUE}⏳ Mengirim test email ke $TO_EMAIL...${NC}"
echo ""

# Test email via route
RESPONSE=$(curl -s "http://localhost:8000/test-email?to=$TO_EMAIL")

# Check if success
if [[ $RESPONSE == *"\"success\":true"* ]]; then
    echo -e "${GREEN}✅ Email berhasil dikirim!${NC}"
    echo ""
    echo -e "${YELLOW}📬 Silakan cek:${NC}"
    echo "   - Inbox email: $TO_EMAIL"
    echo "   - Folder Spam (jika tidak ada di inbox)"
    echo ""
    echo -e "${GREEN}🎉 Email configuration bekerja dengan baik!${NC}"
else
    echo -e "${RED}❌ Gagal mengirim email!${NC}"
    echo ""
    echo -e "${YELLOW}Response:${NC}"
    echo "$RESPONSE" | python3 -m json.tool 2>/dev/null || echo "$RESPONSE"
    echo ""
    echo -e "${BLUE}ℹ️  Troubleshooting:${NC}"
    echo "   - Pastikan App Password Gmail sudah benar"
    echo "   - Pastikan 2-Step Verification aktif di Gmail"
    echo "   - Cek storage/logs/laravel.log untuk detail error"
    echo "   - Baca EMAIL_SETUP_GUIDE.md untuk bantuan"
fi

echo ""
echo -e "${BLUE}================================================${NC}"
