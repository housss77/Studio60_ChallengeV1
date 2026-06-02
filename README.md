# Studio60 Challenge V1

French version available at the bottom of this file.

WordPress challenge project built with a custom theme based on Underscores.

Live site: https://challenge.bpm2025.ch/

GitHub repository: https://github.com/housss77/Studio60_ChallengeV1.git

## Overview

This project is Version 1 of the Studio60 technical challenge. It is a WordPress website deployed on real hosting, with a custom one-page homepage and dynamic content managed from the WordPress admin dashboard.

The theme started from Underscores and was adapted for the Studio60 challenge requirements.

## Main Features

- One-page homepage with sections:
  - Hero
  - About
  - Services
  - Projects
  - Contact
- Custom header with navigation.
- Custom footer.
- Responsive layout for desktop and mobile.
- Archive and single pages for Services and Projects.
- Dynamic Services and Projects via Custom Post Types.
- ACF fields for editable homepage and project metadata.
- WPML support for French/English content and theme strings.
- Gravity Forms integration for the contact form.

## WordPress Structure

The theme registers two Custom Post Types:

- `service`
- `projet`

The homepage uses ACF fields such as:

- `hero_title`
- `hero_subtitle`
- `hero_button_text`
- `hero_button_url`
- `hero_image`
- `about_text`

Project metadata uses ACF fields such as:

- `project_client`
- `technologies`
- `lien_du_projet`
- `project_url`

## Plugins Used

- Advanced Custom Fields
- WPML Multilingual CMS
- WPML String Translation
- ACFML
- Gravity Forms

## Deployment

Deployment is currently handled by SFTP to the active WordPress theme folder:

```text
./sites/challenge.bpm2025.ch/wp-content/themes/studio60-challenge
```

After uploading files:

1. Purge the WordPress/site cache.
2. Hard refresh the browser.
3. Check the stylesheet version query string if needed.

## GitHub Deployment Sync

The repository includes a GitHub Actions workflow:

```text
.github/workflows/deploy.yml
```

It deploys the theme by SFTP when changes are pushed to the `main` branch.

Required GitHub repository secrets:

- `SFTP_HOST`
- `SFTP_USERNAME`
- `SFTP_PASSWORD`
- `SFTP_PORT`
- `SFTP_REMOTE_PATH`

Recommended values:

```text
SFTP_HOST=hp4vv3.ftp.infomaniak.com
SFTP_PORT=22
SFTP_REMOTE_PATH=./sites/challenge.bpm2025.ch/wp-content/themes/studio60-challenge
```

The username and password must be added in GitHub Secrets, not committed to the repository.

## Important Security Note

Do not commit `.vscode/sftp.json`.

This file contains SFTP credentials and is intentionally ignored by Git.

## Admin Checklist

Before final review, confirm in WordPress:

- The homepage is set under **Settings > Reading**.
- FR and EN menus are assigned correctly.
- WPML String Translation entries are translated.
- Services and Projects are translated where required.
- Featured images are connected in WPML Media Translation.
- Gravity Forms contact form is inserted on the homepage.

## Development Notes

Useful PHP syntax checks:

```bash
php -l front-page.php
php -l functions.php
php -l header.php
php -l footer.php
php -l archive-projet.php
php -l archive-service.php
php -l single-projet.php
php -l single-service.php
```

---

# Studio60 Challenge V1 - Version française

Projet WordPress réalisé pour la Version 1 du challenge technique Studio60.

Site en ligne : https://challenge.bpm2025.ch/

Dépôt GitHub : https://github.com/housss77/Studio60_ChallengeV1.git

## Présentation

Ce projet est la première version du challenge technique Studio60. Il s’agit d’un site WordPress installé sur un hébergement réel, avec un thème personnalisé basé sur Underscores.

Le site contient une page d’accueil one-page, des contenus dynamiques administrables depuis WordPress, ainsi que des pages archives et détails pour les services et les projets.

## Fonctionnalités principales

- Page d’accueil structurée en sections :
  - Hero
  - À propos
  - Services
  - Projets / Réalisations
  - Contact
- Header personnalisé avec navigation.
- Footer personnalisé.
- Design responsive desktop et mobile.
- Pages archives et pages détail pour les Services et les Projets.
- Services et Projets gérés via Custom Post Types.
- Champs personnalisés ACF pour la page d’accueil et les métadonnées projets.
- Gestion bilingue FR / EN avec WPML.
- Formulaire de contact via Gravity Forms.

## Structure WordPress

Le thème déclare deux Custom Post Types :

- `service`
- `projet`

La page d’accueil utilise notamment les champs ACF suivants :

- `hero_title`
- `hero_subtitle`
- `hero_button_text`
- `hero_button_url`
- `hero_image`
- `about_text`

Les projets utilisent notamment les champs ACF suivants :

- `project_client`
- `technologies`
- `lien_du_projet`
- `project_url`

## Plugins utilisés

- Advanced Custom Fields
- WPML Multilingual CMS
- WPML String Translation
- ACFML
- Gravity Forms

## Déploiement

Le déploiement actuel se fait par SFTP vers le dossier du thème actif :

```text
./sites/challenge.bpm2025.ch/wp-content/themes/studio60-challenge
```

Après chaque upload :

1. Purger le cache WordPress/site.
2. Faire un hard refresh du navigateur.
3. Vérifier la version du fichier CSS si nécessaire.

## Synchronisation GitHub / hébergement

Le dépôt GitHub inclut un workflow GitHub Actions :

```text
.github/workflows/deploy.yml
```

Ce workflow déploie le thème par SFTP à chaque push sur la branche `main`.

Secrets GitHub requis :

- `SFTP_HOST`
- `SFTP_USERNAME`
- `SFTP_PASSWORD`
- `SFTP_PORT`
- `SFTP_REMOTE_PATH`

Valeurs recommandées :

```text
SFTP_HOST=hp4vv3.ftp.infomaniak.com
SFTP_PORT=22
SFTP_REMOTE_PATH=./sites/challenge.bpm2025.ch/wp-content/themes/studio60-challenge
```

Le nom d’utilisateur et le mot de passe doivent être ajoutés dans GitHub Secrets, jamais dans le dépôt.

## Note de sécurité

Ne pas commit le fichier `.vscode/sftp.json`.

Ce fichier contient des identifiants SFTP et est volontairement ignoré par Git.

## Checklist admin

Avant la revue finale, vérifier dans WordPress :

- La page d’accueil est définie dans **Réglages > Lecture**.
- Les menus FR et EN sont bien assignés.
- Les chaînes WPML String Translation sont traduites.
- Les Services et Projets sont traduits si nécessaire.
- Les images mises en avant sont connectées via WPML Media Translation.
- Le formulaire Gravity Forms est bien présent sur la page d’accueil.

## Notes de développement

Commandes utiles pour vérifier la syntaxe PHP :

```bash
php -l front-page.php
php -l functions.php
php -l header.php
php -l footer.php
php -l archive-projet.php
php -l archive-service.php
php -l single-projet.php
php -l single-service.php
```
