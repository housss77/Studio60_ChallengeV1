# Studio60 Challenge - Version 1 Delivery Note

## Site URL

Live site: https://challenge.bpm2025.ch/

## Project Summary

This Version 1 was built as a WordPress website using the Underscores starter theme as the base. The site is structured as a one-page homepage with dynamic sections and additional archive/detail pages for services and projects.

## WordPress Admin Notes

The website uses the following WordPress tools and structure:

- **ACF** for custom editable fields, including homepage hero/about content and project metadata.
- **Custom Post Types** for dynamic content:
  - `service`
  - `projet`
- **WPML** for French/English bilingual content and string translation.
- **Gravity Forms** for the contact form.

Remaining text, images, services, projects, translations, and form content can be edited directly from the WordPress admin dashboard.

## Deployment

Deployment is currently handled by SFTP to the active WordPress theme folder:

```text
./sites/challenge.bpm2025.ch/wp-content/themes/studio60-challenge
```

After uploading code changes, the site cache should be purged and the browser should be hard-refreshed.

## GitHub Repository

GitHub repo: (https://github.com/housss77/Studio60_ChallengeV1.git)

Important: do not commit `.vscode/sftp.json`, because it contains SFTP credentials.

