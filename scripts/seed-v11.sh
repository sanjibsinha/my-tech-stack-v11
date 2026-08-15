#!/usr/bin/env bash

set -e

echo "========================================="
echo " My Tech Stack Theme V1.1 Test Seeder"
echo "========================================="

echo
echo "Checking WordPress..."
ddev wp core is-installed

echo
echo "Creating test categories..."

ddev wp term create category "Technology" \
    --slug=technology \
    --porcelain 2>/dev/null || true

ddev wp term create category "Development" \
    --slug=development \
    --porcelain 2>/dev/null || true

echo
echo "Creating test tags..."

ddev wp term create post_tag "WordPress" \
    --slug=wordpress \
    --porcelain 2>/dev/null || true

ddev wp term create post_tag "DDEV" \
    --slug=ddev \
    --porcelain 2>/dev/null || true

echo
echo "Creating pages..."

ddev wp post create \
    --post_type=page \
    --post_title="About" \
    --post_name=about \
    --post_status=publish \
    --post_content="<p>This is the V1.1 development version of My Tech Stack.</p><p>This page exists as a test fixture for the WordPress theme.</p>" \
    --porcelain 2>/dev/null || true

ddev wp post create \
    --post_type=page \
    --post_title="Contact" \
    --post_name=contact \
    --post_status=publish \
    --post_content="<p>This is the test Contact page for My Tech Stack Theme V1.1.</p>" \
    --porcelain 2>/dev/null || true

echo
echo "Creating blog posts..."

POST_ID=$(ddev wp post create \
    --post_type=post \
    --post_title="Building a Fast WordPress Theme from Scratch" \
    --post_status=publish \
    --post_content="<p>This is a V1.1 test article.</p><p>The purpose of this post is to test the single-post template, excerpts, categories, tags and navigation.</p>" \
    --post_excerpt="A test article for the My Tech Stack Theme V1.1 development environment." \
    --porcelain)

ddev wp post term set "$POST_ID" category technology development
ddev wp post term set "$POST_ID" post_tag wordpress ddev

POST_ID=$(ddev wp post create \
    --post_type=post \
    --post_title="Why Lightweight WordPress Still Matters" \
    --post_status=publish \
    --post_content="<p>This is another V1.1 test article.</p><p>This post deliberately has no featured image so that we can test the no-thumbnail template branch.</p>" \
    --post_excerpt="A second test article without a featured image." \
    --porcelain)

ddev wp post term set "$POST_ID" category technology

ddev wp post create \
    --post_type=post \
    --post_title="DDEV as a WordPress Development Laboratory" \
    --post_status=publish \
    --post_content="<p>This article is part of the V1.1 test dataset.</p><p>It exists to populate the homepage and blog archive.</p>" \
    --post_excerpt="Testing WordPress development with DDEV." \
    --porcelain

echo
echo "Creating repositories..."

REPO_ID=$(ddev wp post create \
    --post_type=repository \
    --post_title="V1.1 Test Repository" \
    --post_status=publish \
    --post_content="<p>This repository exists to test the Repository custom post type.</p><p>It should appear correctly on the repository archive and single repository page.</p>" \
    --post_excerpt="A test repository for My Tech Stack Theme V1.1." \
    --porcelain)

ddev wp post meta update "$REPO_ID" github_url \
    "https://github.com/example/v1-test-repository"

REPO_ID=$(ddev wp post create \
    --post_type=repository \
    --post_title="WordPress API Playground" \
    --post_status=publish \
    --post_content="<p>A second repository used to test archive layouts and multiple repository cards.</p>" \
    --post_excerpt="A second repository fixture." \
    --porcelain)

ddev wp post meta update "$REPO_ID" github_url \
    "https://github.com/example/wordpress-api-playground"

echo
echo "Creating applications..."

APP_ID=$(ddev wp post create \
    --post_type=application \
    --post_title="V1.1 Test Application" \
    --post_status=publish \
    --post_content="<p>This application exists to test the Application custom post type.</p><p>It contains all metadata fields used by the V1.0 theme.</p>" \
    --post_excerpt="A complete application test fixture." \
    --porcelain)

ddev wp post meta update "$APP_ID" download_url \
    "https://example.com/download/application"

ddev wp post meta update "$APP_ID" button_text \
    "Download Application"

ddev wp post meta update "$APP_ID" download_url_2 \
    "https://github.com/example/v1-test-application"

ddev wp post meta update "$APP_ID" button_text_2 \
    "View Source"

ddev wp post meta update "$APP_ID" app_version \
    "1.1.0"

APP_ID=$(ddev wp post create \
    --post_type=application \
    --post_title="Minimal Test Application" \
    --post_status=publish \
    --post_content="<p>This application deliberately contains only partial metadata.</p><p>It is used to test how the template behaves when optional fields are missing.</p>" \
    --post_excerpt="An application fixture with incomplete metadata." \
    --porcelain)

ddev wp post meta update "$APP_ID" download_url \
    "https://example.com/download/minimal"

ddev wp post meta update "$APP_ID" button_text \
    "Download"

ddev wp post meta update "$APP_ID" app_version \
    "0.5.0"

echo
echo "Flushing rewrite rules..."

ddev wp rewrite flush

echo
echo "========================================="
echo " Seeding completed successfully!"
echo "========================================="

echo
echo "Content summary:"
ddev wp post list \
    --post_type=post,repository,application \
    --post_status=publish \
    --fields=ID,post_type,post_title,post_status \
    --format=table

echo
echo "Done."
