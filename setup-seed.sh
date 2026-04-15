#!/bin/bash
#
# EmDash Flavor — Setup & Seed
#
# cd /Users/mateuszzadorozny/LocalSites/cloud-cache/app/public
# bash wp-content/themes/emdash-flavor/setup-seed.sh
#

echo "======================================"
echo " EmDash Flavor — Setup"
echo "======================================"
echo ""

# Kill PHP imagick/xdebug warnings by disabling extension scanning for CLI
export PHP_INI_SCAN_DIR=":"

echo "[1/8] Ustawienia strony..."
wp option update blogname 'EmDash CMS Polska'
wp option update blogdescription 'Nowoczesny CMS od Cloudflare — open source alternatywa dla WordPress'
wp option update date_format 'j F Y'
wp option update time_format 'H:i'
wp option update WPLANG 'pl_PL'
wp option update timezone_string 'Europe/Warsaw'
wp option update posts_per_page '12'
wp option update default_comment_status 'open'
wp rewrite structure '/%postname%/' --hard

echo "[2/8] Theme..."
wp theme activate emdash-flavor

echo "[3/8] Autor..."
wp user update 1 --display_name='Mateusz Zadorożny' --first_name='Mateusz' --last_name='Zadorożny' --description='Programista i konsultant — shift64.com'

echo "[4/8] Cleanup domyślnego contentu..."
for ID in $(wp post list --post_type=post,page --field=ID --format=csv 2>/dev/null); do
  wp post delete "$ID" --force 2>/dev/null || true
done

echo "[5/8] Strony (front page + blog)..."
BLOG_PAGE_ID=$(wp post create --post_type=page --post_title='Blog' --post_name='blog' --post_status=publish --porcelain)
FRONT_PAGE_ID=$(wp post create --post_type=page --post_title='Strona główna' --post_name='strona-glowna' --post_status=publish --porcelain)
echo "  Blog ID: $BLOG_PAGE_ID, Front ID: $FRONT_PAGE_ID"
wp option update show_on_front 'page'
wp option update page_on_front "$FRONT_PAGE_ID"
wp option update page_for_posts "$BLOG_PAGE_ID"

echo "[6/8] Menu..."
wp menu delete 'Nawigacja główna' 2>/dev/null || true
MENU_ID=$(wp menu create 'Nawigacja główna' --porcelain)
wp menu item add-custom "$MENU_ID" 'Strona główna' '/'
wp menu item add-custom "$MENU_ID" 'O EmDash' '/o-emdash/'
wp menu item add-custom "$MENU_ID" 'Blog' '/blog/'
wp menu location assign "$MENU_ID" primary

echo "[7/8] Widgety..."
wp widget reset sidebar-1 2>/dev/null || true
wp widget reset footer-1 2>/dev/null || true
wp widget add search sidebar-1 --title='Szukaj'
wp widget add categories sidebar-1 --title='Kategorie' --count=1
wp widget add tag_cloud sidebar-1 --title='Tagi' --taxonomy=post_tag
wp widget add recent-posts sidebar-1 --title='Ostatnie wpisy' --number=5 --show_date=1
wp widget add archives sidebar-1 --title='Archiwum' --count=1
wp widget add text footer-1 --title='O stronie' --text='Polska strona poświęcona EmDash CMS — nowoczesnemu systemowi zarządzania treścią od Cloudflare. Poradniki, porównania i aktualności.'

echo "[8/8] Import contentu z WXR..."
wp plugin install wordpress-importer --activate 2>/dev/null || true
wp import wp-content/themes/emdash-flavor/emdash-import.xml --authors=skip

echo ""
echo "======================================"
echo " GOTOWE! Otwórz http://cloud-cache.local"
echo "======================================"
