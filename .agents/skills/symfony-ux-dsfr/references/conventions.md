# Référence Symfony UX DSFR

## Générer un composant standard

### PHP

Créer la classe dans `src/Twig/Components/<Nom>.php` :

- namespace `SymfonyUxDsfr\Twig\Components` ou sous-espace correspondant ;
- `#[AsTwigComponent]` sur la classe ;
- propriétés publiques avec `#[ExposeInTemplate]` ;
- `#[PreMount]` avec `OptionsResolver` pour les options connues ;
- `setIgnoreUndefined()` pour ne pas bloquer les attributs HTML inconnus ;
- `setDefaults()`, puis `setAllowedTypes()` et `setAllowedValues()` selon les besoins ;
- retour `resolve($data) + $data`.

### Twig

Créer le template dans `src/Resources/templates/components/<Nom>.html.twig` :

- reprendre exactement les DSFR CSS classes du composant concerné ;
- calculer les variantes à partir des propriétés PHP validées ;
- utiliser `attributes.defaults()` pour ajouter les attributs par défaut ;
- conserver les blocs Twig pertinents pour personnaliser titres, contenus ou pieds ;
- utiliser `:option="expression"` pour les valeurs dynamiques lors des compositions imbriquées ;
- ajouter une icône via la convention DSFR `fr-icon-<nom>` plutôt qu’un SVG ad hoc si la documentation le prévoit.

### Démo

Créer ou mettre à jour `src/Resources/templates/demo/components/<Nom>.html.twig`.

La démo doit :
- respecter les conventions décrite dans [documentation.md](documentation.md) ;

Puis vérifier `src/Controller/ComponentsDemoController.php`. Ajouter une route seulement si le contrôleur ne centralise pas déjà la démo.

## Générer une famille imbriquée

Exemple : `Header/Brand`.

- classe : `src/Twig/Components/Header/Brand.php` ;
- template : `src/Resources/templates/components/Header/Brand.html.twig` ;
- appel : `<twig:UxDsfr:Header:Brand ... />` ;
- réutiliser les sous-composants avec le même préfixe `UxDsfr` ;
- transmettre les expressions avec la syntaxe à deux-points : `:service_logo="service_logo"` ;
- exposer les textes personnalisables avec des blocs plutôt que de concaténer du HTML hors du template.

## Générer une modification de configuration

Inspecter ensemble :

1. `src/DependencyInjection/Configuration.php` : arborescence Symfony Config.
2. `src/DependencyInjection/DsfrExtension.php` : préconfiguration des extensions et globals.
3. `src/Resources/config/services.yaml` : services publics/autowired.
4. `src/Resources/templates/assets/*.html.twig` : chargement Encore/importmap/aucun.
5. `webpack.config.js` : Entrées Encore, public path et fichiers copiés.

Conserver les valeurs compatibles avec Symfony 6.4 et 7.4 sauf demande explicite.

## Générer une modification des assets

Entrées actuelles :

- `dsfr` : DSFR principal ;
- `dsfr-hljs` : coloration syntaxique ;
- `dsfr-demo` : comportements propres à la galerie.

Vérifier aussi :

- `src/Resources/assets/index.js` ;
- `src/Resources/assets/dsfr/index.js` ;
- `src/Resources/assets/hljs.js` ;
- `src/Resources/assets/demo.js` ;
- les fichiers copiés depuis `@gouvfr/dsfr/dist` ;
- les manifestes produits dans `src/Resources/public/`.

Ne pas ajouter une seconde initialisation DSFR si le bundle charge déjà `dsfr.module.min.js`.

## Générer une modification de formulaires

Le fichier `src/Resources/templates/form/form_dsfr_layout.html.twig` doit :

- continuer à utiliser `{% use "form_div_layout.html.twig" %}` ;
- ajouter les classes DSFR par fusion des attributs existants ;
- ne pas écraser les classes applicatives déjà présentes ;
- préserver les blocs Symfony et leurs variables standard.

## Checklist accessibilité

Pour chaque composant :

- conserver le libellé visible ou `title` pertinent ;
- ajouter `aria-controls`, `aria-expanded`, `aria-disabled` ou les attributs requis par le DSFR ;
- ne pas remplacer un élément natif de formulaire uniquement pour le style ;
- utiliser les règles RGAA/DSFR plutôt qu’un ARIA inventé ;
- vérifier le focus, les états disabled/error/success et la navigation clavier ;
- tester les liens et boutons selon leur fonction réelle : navigation pour les liens, action pour les boutons.

## Checklist avant livraison

- [ ] Les options PHP sont résolues et validées.
- [ ] `setIgnoreUndefined()` est activé lorsque les attributs HTML arbitraires doivent passer.
- [ ] Les classes DSFR sont exactes.
- [ ] `attributes.defaults(...)` fusionne les attributs.
- [ ] Les sous-composants utilisent `<twig:UxDsfr:...>`.
- [ ] Les chaînes visibles passent par le domaine de traduction `dsfr`.
- [ ] La démo reflète l’implémentation réelle.
- [ ] Les assets partagés restent compatibles Encore, importmap et `none`.
- [ ] Le code passe les vérifications PHP disponibles.

## Commandes

### Installation

```bash
composer install
npm install
```

### Qualité

```bash
vendor/bin/php-cs-fixer fix --dry-run --diff
vendor/bin/phpstan analyse src
vendor/bin/phpunit
vendor/bin/phpunit tests/SomeTest.php
vendor/bin/phpunit --filter SomeTest
```

Ne pas lancer `npm test`.

### Assets

```bash
npx encore dev
npx encore production
```

### Docker

```bash
docker run -it -v $(pwd):/app -w /app composer install
docker run -it -v $(pwd):/app -w /app php vendor/bin/php-cs-fixer fix --dry-run --diff
docker run -it -v $(pwd):/app -w /app php vendor/bin/phpstan analyse src
docker run -it -v $(pwd):/app -w /app node npm install
docker run -it -v $(pwd):/app -w /app node npx encore dev
```

