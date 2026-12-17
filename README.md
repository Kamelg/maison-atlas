# Maison Atlas — Boucherie & Épicerie (Bastogne)

Thème WordPress bloc **maison-atlas** et extension **maison-atlas-core** (commande en ligne avec retrait en magasin, promotions, formulaires, SEO).

## Démonstration

[Ouvrir la démo dans WordPress Playground](https://playground.wordpress.net/?blueprint-url=https://raw.githubusercontent.com/Kamelg/maison-atlas/main/dist/blueprint.json)

La démo s'exécute entièrement dans le navigateur : rien n'est enregistré, chaque visite repart de zéro.

## Contenu

- `wp-content/themes/maison-atlas/` — thème
- `wp-content/plugins/maison-atlas-core/` — extension
- `dist/` — zips installables, blueprint Playground et script qui le génère
- `sources/` — logo d'origine

## Régénérer les zips et le blueprint

```sh
cd wp-content/themes && zip -qr ../../dist/maison-atlas-theme.zip maison-atlas
cd ../plugins && zip -qr ../../dist/maison-atlas-core.zip maison-atlas-core
cd ../.. && python3 dist/creer-blueprint.py https://raw.githubusercontent.com/Kamelg/maison-atlas/main/dist/ dist/blueprint.json
```
