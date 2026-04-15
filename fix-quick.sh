#!/bin/bash
export PHP_INI_SCAN_DIR=":"

# 1. Featured image for post 1016
echo "Downloading image..."
curl -sL -o /tmp/emdash-featured.jpg "https://images.unsplash.com/photo-1620287341056-49a2f1ab2fdc?q=80&w=2370&auto=format&fit=crop"
echo "Importing..."
wp media import /tmp/emdash-featured.jpg --post_id=1016 --featured_image --title="emdash-featured"
rm -f /tmp/emdash-featured.jpg

# 2. Set author to user 1 on all posts
echo "Fixing authors..."
for ID in $(wp post list --post_type=post --field=ID --format=csv); do
  wp post update "$ID" --post_author=1
done

echo "DONE"
