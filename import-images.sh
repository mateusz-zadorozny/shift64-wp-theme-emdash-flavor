#!/bin/bash
export PHP_INI_SCAN_DIR=":"
wp post list --post_type=post --fields=ID,post_name --format=csv | tail -n +2 | while IFS=, read -r ID SLUG; do
  case "$SLUG" in
    co-to-jest-emdash-cms) URL="https://images.unsplash.com/photo-1558494949-ef010cbdcc31?w=1200&h=800&fit=crop" ;;
    emdash-vs-wordpress) URL="https://images.unsplash.com/photo-1551288049-bebda4e38f71?w=1200&h=800&fit=crop" ;;
    jak-zainstalowac-emdash-cms) URL="https://images.unsplash.com/photo-1629654297299-c8506221ca97?w=1200&h=800&fit=crop" ;;
    bezpieczenstwo-wtyczek-emdash) URL="https://images.unsplash.com/photo-1555949963-ff9fe0c870eb?w=1200&h=800&fit=crop" ;;
    emdash-serverless-cloudflare-workers) URL="https://images.unsplash.com/photo-1544197150-b99a580bb7a8?w=1200&h=800&fit=crop" ;;
    migracja-z-wordpress-do-emdash) URL="https://images.unsplash.com/photo-1506485338023-6ce5f36692df?w=1200&h=800&fit=crop" ;;
    emdash-open-source-licencja-mit) URL="https://images.unsplash.com/photo-1522071820081-009f0129c71c?w=1200&h=800&fit=crop" ;;
    wtyczki-emdash-cms) URL="https://images.unsplash.com/photo-1558618666-fcd25c85f82e?w=1200&h=800&fit=crop" ;;
    emdash-sztuczna-inteligencja-ai) URL="https://images.unsplash.com/photo-1677442136019-21780ecad995?w=1200&h=800&fit=crop" ;;
    monetyzacja-tresci-x402-emdash) URL="https://images.unsplash.com/photo-1554224155-6726b3ff858f?w=1200&h=800&fit=crop" ;;
    architektura-emdash-typescript-astro) URL="https://images.unsplash.com/photo-1461749280684-dccba630e2f6?w=1200&h=800&fit=crop" ;;
    przyszlosc-cms-emdash) URL="https://images.unsplash.com/photo-1451187580459-43490279c0fa?w=1200&h=800&fit=crop" ;;
    *) continue ;;
  esac
  echo "[$SLUG] Downloading..."
  TMP="/tmp/${SLUG}.jpg"
  curl -sL -o "$TMP" "$URL"
  if [ -f "$TMP" ] && [ -s "$TMP" ]; then
    echo "[$SLUG] Importing..."
    wp media import "$TMP" --post_id="$ID" --featured_image --title="$SLUG" || true
    rm -f "$TMP"
  else
    echo "[$SLUG] Download failed, skipping"
  fi
done
echo "DONE"
