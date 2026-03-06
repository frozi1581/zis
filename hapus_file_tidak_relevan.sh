#!/bin/bash

# ============================================================
#  Script: hapus_file_tidak_relevan.sh
#  Deskripsi: Hapus file yang tidak relevan dengan aplikasi
#             Zakat (ZIS) Masjid - CodeIgniter
#  Author: Generated via analisis project
#  PERINGATAN: Jalankan dari ROOT directory project CI kamu!
#              Contoh: bash hapus_file_tidak_relevan.sh
# ============================================================

# --- Warna output ---
RED='\033[0;31m'
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
CYAN='\033[0;36m'
BOLD='\033[1m'
RESET='\033[0m'

echo ""
echo -e "${BOLD}${CYAN}============================================================${RESET}"
echo -e "${BOLD}${CYAN}  HAPUS FILE TIDAK RELEVAN — Aplikasi ZIS Masjid           ${RESET}"
echo -e "${BOLD}${CYAN}============================================================${RESET}"
echo ""

# --- Deteksi root project CodeIgniter ---
if [ ! -f "index.php" ] || [ ! -d "application" ]; then
    echo -e "${RED}[ERROR] Script harus dijalankan dari ROOT directory project CodeIgniter!${RESET}"
    echo -e "        Pastikan ada file ${YELLOW}index.php${RESET} dan folder ${YELLOW}application/${RESET} di sini."
    echo -e "        Contoh: cd /var/www/html/zakat && bash hapus_file_tidak_relevan.sh"
    exit 1
fi

echo -e "${GREEN}[OK] Root project CodeIgniter terdeteksi: $(pwd)${RESET}"
echo ""

# ============================================================
#  DAFTAR FILE TIDAK RELEVAN
# ============================================================
# Semua path relatif dari ROOT project CodeIgniter
# (misal: application/controllers/mesjid/M_kepemilikan2.php)
#
# Sesuaikan path jika struktur folder kamu berbeda!
# ============================================================

CONTROLLER_DIR="application/controllers"

FILES_TO_DELETE=(

    # ----------------------------------------------------------
    # KATEGORI 1: Modul KKMS (Saham/Koperasi) — bukan modul zakat
    # ----------------------------------------------------------
    "$CONTROLLER_DIR/mesjid/M_kepemilikan2.php"
    "$CONTROLLER_DIR/mesjid/M_penjualan.php"
    "$CONTROLLER_DIR/mesjid/M_penjualan2.php"
    "$CONTROLLER_DIR/mesjid/M_vendor.php"

    # ----------------------------------------------------------
    # KATEGORI 2: Lookup untuk sistem saham (WOS/KKMS)
    # ----------------------------------------------------------
    "$CONTROLLER_DIR/mesjid/LU_help.php"
    "$CONTROLLER_DIR/mesjid/Lookup.php"

    # ----------------------------------------------------------
    # KATEGORI 3: Notifikasi WA hardcoded PT WIKA BETON
    # ----------------------------------------------------------
    "$CONTROLLER_DIR/mesjid/M_Sent_Notif.php"

    # ----------------------------------------------------------
    # KATEGORI 4: Navbar tidak relevan (label "Utilitas Produksi")
    # ----------------------------------------------------------
    "application/views/shared/navbar.php"

)

# ============================================================
#  TAMPILKAN DAFTAR FILE YANG AKAN DIHAPUS
# ============================================================
echo -e "${BOLD}Daftar file yang akan dihapus:${RESET}"
echo ""

FOUND=0
NOT_FOUND=0

for FILE in "${FILES_TO_DELETE[@]}"; do
    if [ -f "$FILE" ]; then
        echo -e "  ${RED}[ADA]${RESET}  $FILE"
        ((FOUND++))
    else
        echo -e "  ${YELLOW}[TIDAK DITEMUKAN]${RESET}  $FILE"
        ((NOT_FOUND++))
    fi
done

echo ""
echo -e "  Total ditemukan  : ${GREEN}${FOUND} file${RESET}"
echo -e "  Tidak ditemukan  : ${YELLOW}${NOT_FOUND} file${RESET} (mungkin path berbeda atau sudah dihapus)"
echo ""

if [ "$FOUND" -eq 0 ]; then
    echo -e "${YELLOW}[INFO] Tidak ada file yang ditemukan. Periksa path di dalam script ini.${RESET}"
    exit 0
fi

# ============================================================
#  BACKUP SEBELUM HAPUS (opsional tapi sangat disarankan)
# ============================================================
BACKUP_DIR="./backup_hapus_$(date +%Y%m%d_%H%M%S)"

echo -e "${CYAN}[BACKUP] Backup akan disimpan di: ${BOLD}${BACKUP_DIR}${RESET}"
echo ""

read -p "$(echo -e ${BOLD}"Buat backup sebelum hapus? [Y/n]: "${RESET})" DO_BACKUP
DO_BACKUP="${DO_BACKUP:-Y}"

if [[ "$DO_BACKUP" =~ ^[Yy]$ ]]; then
    mkdir -p "$BACKUP_DIR"
    for FILE in "${FILES_TO_DELETE[@]}"; do
        if [ -f "$FILE" ]; then
            DEST="$BACKUP_DIR/$(dirname $FILE)"
            mkdir -p "$DEST"
            cp "$FILE" "$DEST/"
        fi
    done
    echo -e "${GREEN}[OK] Backup selesai → ${BACKUP_DIR}${RESET}"
    echo ""
fi

# ============================================================
#  KONFIRMASI HAPUS
# ============================================================
echo -e "${RED}${BOLD}PERINGATAN: Tindakan ini tidak bisa dibatalkan (kecuali dari backup)!${RESET}"
echo ""
read -p "$(echo -e ${BOLD}"Lanjut hapus ${FOUND} file? Ketik 'HAPUS' untuk konfirmasi: "${RESET})" CONFIRM

if [ "$CONFIRM" != "HAPUS" ]; then
    echo ""
    echo -e "${YELLOW}[BATAL] Tidak ada file yang dihapus.${RESET}"
    exit 0
fi

# ============================================================
#  PROSES HAPUS
# ============================================================
echo ""
echo -e "${BOLD}Menghapus file...${RESET}"
echo ""

DELETED=0
FAILED=0

for FILE in "${FILES_TO_DELETE[@]}"; do
    if [ -f "$FILE" ]; then
        rm "$FILE"
        if [ $? -eq 0 ]; then
            echo -e "  ${GREEN}[HAPUS OK]${RESET}  $FILE"
            ((DELETED++))
        else
            echo -e "  ${RED}[GAGAL]${RESET}    $FILE"
            ((FAILED++))
        fi
    fi
done

# ============================================================
#  RINGKASAN
# ============================================================
echo ""
echo -e "${BOLD}${CYAN}============================================================${RESET}"
echo -e "${BOLD}  SELESAI${RESET}"
echo -e "${CYAN}============================================================${RESET}"
echo -e "  Berhasil dihapus : ${GREEN}${DELETED} file${RESET}"
echo -e "  Gagal dihapus    : ${RED}${FAILED} file${RESET}"
if [[ "$DO_BACKUP" =~ ^[Yy]$ ]]; then
echo -e "  Backup tersimpan : ${CYAN}${BACKUP_DIR}${RESET}"
fi
echo ""
echo -e "${YELLOW}[CATATAN] Setelah ini, pastikan tidak ada route/link di aplikasi${RESET}"
echo -e "${YELLOW}          yang masih mengarah ke file yang sudah dihapus.${RESET}"
echo ""
