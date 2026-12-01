# Statamic Short Links

Compatible **Statamic 6** (Vue 3). PHP ≥ 8.2.

## Installation
```

```bash
composer require laluciole/statamic-shortlinks
```


Publication de la configuration (optionnel) :

```bash
php artisan vendor:publish --tag=shortlinks-config
```

`.env` :

```
SHORTLINK_DOMAIN=liencourt.mondomaine.fr
SHORTLINK_SCHEME=https
```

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

## Templating

Dans votre template, plusieurs tags sont disponibles :
```antlers
{{ short_link }}
{{ short_link:code }}
{{ short_link:qr size="300" }}
```

