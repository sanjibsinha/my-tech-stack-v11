#!/usr/bin/env bash

set -e

echo "========================================="
echo " My Tech Stack Theme V1.1 Demo Reset"
echo "========================================="

echo
echo "Checking WordPress..."
ddev wp core is-installed

echo
echo "Deleting seeded applications..."

ddev wp post delete \
    $(ddev wp post list \
        --post_type=application \
        --post_status=publish \
        --title="V1.1 Test Application" \
        --format=ids) \
    --force 2>/dev/null || true

ddev wp post delete \
    $(ddev wp post list \
        --post_type=application \
        --post_status=publish \
        --title="Minimal Test Application" \
        --format=ids) \
    --force 2>/dev/null || true

echo
echo "Deleting seeded repositories..."

ddev wp post delete \
    $(ddev wp post list \
        --post_type=repository \
        --post_status=publish \
        --title="V1.1 Test Repository" \
        --format=ids) \
    --force 2>/dev/null || true

ddev wp post delete \
    $(ddev wp post list \
        --post_type=repository \
        --post_status=publish \
        --title="WordPress API Playground" \
        --format=ids) \
    --force 2>/dev/null || true

echo
echo "Deleting seeded blog posts..."

ddev wp post delete \
    $(ddev wp post list \
        --post_type=post \
        --post_status=publish \
        --title="Building a Fast WordPress Theme from Scratch" \
        --format=ids) \
    --force 2>/dev/null || true

ddev wp post delete \
    $(ddev wp post list \
        --post_type=post \
        --post_status=publish \
        --title="Why Lightweight WordPress Still Matters" \
        --format=ids) \
    --force 2>/dev/null || true

ddev wp post delete \
    $(ddev wp post list \
        --post_type=post \
        --post_status=publish \
        --title="DDEV as a WordPress Development Laboratory" \
        --format=ids) \
    --force 2>/dev/null || true

echo
echo "Deleting seeded pages..."

ddev wp post delete \
    $(ddev wp post list \
        --post_type=page \
        --post_status=publish \
        --title="About" \
        --format=ids) \
    --force 2>/dev/null || true

ddev wp post delete \
    $(ddev wp post list \
        --post_type=page \
        --post_status=publish \
        --title="Contact" \
        --format=ids) \
    --force 2>/dev/null || true

echo
echo "Deleting test categories..."

ddev wp term delete category technology 2>/dev/null || true
ddev wp term delete category development 2>/dev/null || true

echo
echo "Deleting test tags..."

ddev wp term delete post_tag wordpress 2>/dev/null || true
ddev wp term delete post_tag ddev 2>/dev/null || true

echo
echo "Flushing rewrite rules..."

ddev wp rewrite flush

echo
echo "========================================="
echo " Demo reset completed successfully!"
echo "========================================="

echo
echo "Remaining content:"
ddev wp post list \
    --post_type=post,repository,application \
    --post_status=publish \
    --fields=ID,post_type,post_title,post_status \
    --format=table

echo
echo "Done."
