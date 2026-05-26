#!/bin/bash

set -euo pipefail

BACKUP_DIR="/mnt/c/Users/Admin/Desktop/dev/MyCitizenAlert/backup"
DATE=$(date +%Y%m%d_%H%M%S)
DB_NAME="mycitizenalert"
DB_USER="root"
DB_PASS="root"
DB_HOST="127.0.0.1"
RETENTION_DAYS=7

mkdir -p "$BACKUP_DIR"

echo "[$(date)] Démarrage backup CitizenAlert..."

mysqldump \
    -h "$DB_HOST" \
    -u "$DB_USER" \
    -p"$DB_PASS" \
    --single-transaction \
    --routines \
    --triggers \
    --add-drop-table \
    "$DB_NAME" | gzip > "$BACKUP_DIR/citizenalert_$DATE.sql.gz"

if [ $? -eq 0 ]; then
    echo "[$(date)] ✅ Backup créé : citizenalert_$DATE.sql.gz"
else
    echo "[$(date)] ❌ Erreur lors du backup"
    exit 1
fi

find "$BACKUP_DIR" -name "citizenalert_*.sql.gz" -mtime +$RETENTION_DAYS -delete
echo "[$(date)] 🧹 Anciens backups supprimés (> $RETENTION_DAYS jours)"

SIZE=$(du -sh "$BACKUP_DIR/citizenalert_$DATE.sql.gz" | cut -f1)
echo "[$(date)] 📦 Taille : $SIZE"
echo "[$(date)] ✅ Backup terminé avec succès"
