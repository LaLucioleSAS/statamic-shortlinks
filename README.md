# Statamic Short Links

Un lien court unique par entrée (`https://liencourt.mondomaine.fr/a3k9xz2`), stable même si le slug change, avec QR code téléchargeable (SVG / PNG) dans le panneau de contrôle.

Compatible **Statamic 6** (Vue 3). PHP ≥ 8.2.

## Installation

Dans le projet Statamic, en développement local (addon dans `addons/acme/shortlinks`) :

```json
"repositories": [{ "type": "path", "url": "addons/acme/shortlinks" }]
```

```bash
composer require acme/statamic-shortlinks
```

Build des assets du CP (une seule fois, à refaire si le composant Vue change) :

```bash
cd addons/acme/shortlinks
npm install   # @statamic/cms pointe vers ./vendor/... : adaptez le chemin dans package.json
npm run build
cd ../../..
php artisan vendor:publish --provider="Acme\ShortLinks\ServiceProvider" --force
```

> Dans `package.json`, `@statamic/cms` doit pointer vers `vendor/statamic/cms/resources/dist-package` du **projet**. Avec un addon dans `addons/acme/shortlinks`, utilisez `file:../../../vendor/statamic/cms/resources/dist-package`.
> Commitez ensuite `resources/dist` pour que les utilisateurs de l'addon n'aient pas à builder.

Configuration (optionnel) :

```bash
php artisan vendor:publish --tag=shortlinks-config
```

`.env` :

```
SHORTLINK_DOMAIN=liencourt.mondomaine.fr
SHORTLINK_SCHEME=https
```

`collections` vide = toutes les collections.

## DNS / serveur

`liencourt.mondomaine.fr` doit pointer vers **la même application** (même vhost / alias) que `mondomaine.fr`.

## Blueprint

```yaml
-
  handle: short_link
  field:
    type: short_link
    display: Lien court
    visibility: computed
```

Le champ n'est pas éditable et n'est jamais stocké dans l'entrée. Le code est conservé dans `content/short-links.yaml` (`code: id-de-l-entrée`) : la redirection est calculée à partir de l'ID, donc un changement de slug ne casse rien.

## Entrées existantes

Pour generer un lien unique à chaque entrée deja existante, vous pouvez utiliser la commande suivante :
```bash
php artisan shortlinks:generate
```

## Antlers

Dans votre template, plusieurs tags sont disponibles :
```antlers
{{ short_link }}
{{ short_link:code }}
{{ short_link:qr size="300" }}
```

## Notes

- Redirection en 302, 404 si l'entrée est supprimée ou non publiée.
- Supprimer une entrée libère son code.
- Le fichier YAML doit être versionné / partagé entre environnements, comme le contenu.
