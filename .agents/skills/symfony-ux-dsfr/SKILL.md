---
name: symfony-ux-dsfr
license: MIT
description:
  Utiliser ce skill pour modifier, étendre ou documenter le bundle Symfony UX DSFR. Il couvre les composants Twig/UX, les templates DSFR, OptionsResolver, les attributs HTML, le thème de formulaires, les traductions, les assets Encore ou importmap, les pages de démonstration et les validations du dépôt.
metadata:
  version: 1.0.0
---

# Symfony UX DSFR

Ce bundle adapte les composants du Design System de l’État français à Symfony UX TwigComponent. Toute modification doit préserver son caractère de bibliothèque Symfony, sa compatibilité PHP/Symfony et ses conventions DSFR.

## Déclenchement

Utiliser ce skill lorsque l’utilisateur demande :
- d’ajouter ou modifier un composant dans `src/Twig/Components/` ;
- d’écrire ou corriger un template dans `src/Resources/templates/components/` ;
- d’étendre le thème de formulaires ou le bundle DI/Encore ;
- d’ajouter une démonstration ou de la documentation de composant ;
- de vérifier le code PHP/Twig selon les conventions du dépôt.

Pour une question générale de choix entre Stimulus, Turbo ou LiveComponent, utiliser d’abord le skill `symfony-ux`. Pour les règles DSFR pures ou RGAA sans intégration Symfony, utiliser `dsfr-skill`.

## Architecture obligatoire

- `src/Twig/Components/` : classes PHP PascalCase des Twig Components.
- `src/Resources/templates/components/` : templates Twig avec la même structure que les classes.
- Les familles imbriquées utilisent des sous-répertoires : `Header/Brand.php` correspond à `Header/Brand.html.twig` et au composant Twig `UxDsfr:Header:Brand`.
- `src/DependencyInjection/DsfrExtension.php` : chemins Twig, préfixe `UxDsfr`, traductions, thème de formulaires et builds webpack.
- `src/Resources/config/services.yaml` : autowiring des composants et contrôleurs.
- `src/Resources/assets/` : entrées JavaScript/SCSS DSFR.
- `src/Resources/public/` : assets compilés servis sous `/bundles/symfonyuxdsfr/`.
- `src/Resources/templates/demo/components/` : démonstrations par composant.
- `src/Resources/translations/dsfr.fr.yaml` : chaînes du bundle.

## Créer ou modifier un composant

1. Créer `src/Twig/Components/Nom.php`.
2. Ajouter `#[AsTwigComponent]`.
3. Déclarer les propriétés publiques exposées avec `#[ExposeInTemplate]`.
4. Ajouter `#[PreMount]` avec `OptionsResolver` pour les options enum, les types et les valeurs par défaut.
5. Créer `src/Resources/templates/components/Nom.html.twig`.
6. Utiliser les classes DSFR exactes, les blocs Twig utiles et `attributes.defaults(...)`.
7. Ajouter ou mettre à jour la démonstration et, si nécessaire, la documentation.

Exemple minimal :

```php
#[AsTwigComponent]
class Alert
{
    #[ExposeInTemplate]
    public string $type = 'info';

    #[PreMount]
    public function preMount(array $data): array
    {
        $resolver = new OptionsResolver();
        $resolver->setIgnoreUndefined();
        $resolver->setDefaults(['type' => 'info']);
        $resolver->setAllowedValues('type', ['info', 'warning', 'error', 'success']);

        return $resolver->resolve($data) + $data;
    }
}
```

```twig
<div {{ attributes.defaults({ 'class': 'fr-alert fr-alert--' ~ type }) }}>
    {% block content %}{% endblock %}
</div>
```

## Règles PHP

- Respecter PHP 8.3 et `declare(strict_types=1)`.
- Préférer les classes non finales sauf besoin explicite, sauf convention locale différente.
- Toujours appeler `setIgnoreUndefined()` pour préserver les attributs HTML inconnus et les données sans option déclarée.
- Utiliser `setAllowedValues()` pour les variantes, tailles, types et valeurs enum.
- Utiliser `setAllowedTypes()` pour les propriétés complexes ou les icônes.
- Conserver `resolve($data) + $data` pour les options résolues tout en laissant passer les attributs HTML arbitraires.
- Ne pas dupliquer la configuration des classes dans Twig si elle peut être validée et exposée par PHP.
- Préférer une propriété typée nullable pour une option réellement optionnelle.

## Règles Twig

- Utiliser les classes DSFR exactes : `fr-`, `fr-{composant}__{élément}`, `fr-{composant}--{variante}`.
- Fusionner les attributs avec `{{ attributes.defaults({...}) }}`.
- Ne pas écraser `class`, `id`, `aria-*` ou les attributs de données transmis par le composant appelant.
- Utiliser `:option="expression"` pour transmettre des expressions PHP/Twig, tableaux ou booléens.
- Composer avec `<twig:UxDsfr:...>` plutôt qu’avec des inclusions manuelles du markup.
- Préserver les blocs nommés utiles pour les titres, contenus, pieds de page et sous-éléments.
- Préférer PHP/Twig au JavaScript maison. Le DSFR fournit déjà les interactions lorsque les scripts sont chargés.
- Utiliser les traductions avec `{{ 'cle'|trans({}, 'dsfr') }}`.
- Utiliser les attributs ARIA requis par chaque composant DSFR et conserver les interactions clavier natives.

## Nommage

- Classe PHP : `PascalCase`.
- Sous-familles : dossier PHP et Twig correspondant.
- Template : `kebab-case` ou structure issue du composant ; le nommage existant reste la référence.
- Composant Twig : préfixe `UxDsfr`, par exemple `HeaderNav` devient `UxDsfr:Header:Nav`.
- Variantes PHP : valeurs anglaises simples et stabilisées, comme `primary`, `secondary`, `sm`, `md`, `lg`.

## Bundle et configuration

Le bundle fournit trois modes d’intégration DSFR :

```yaml
dsfr:
    dsfr_integration_mode: encore # ou importmap ou none
    form_theme: true
    search:
        form_action: null
        form_method: null
        input_name: search
```

- `encore` : charge le build `dsfr` configuré dans le bundle.
- `importmap` : attend une entrée applicative `dsfr` importée depuis AssetMapper.
- `none` : laisse l’application fournir elle-même les blocs `stylesheets` et `javascripts`.
- Ne pas modifier ces contrats sans vérifier `Configuration.php`, `DsfrExtension.php`, `webpack.config.js` et les templates `assets/*.html.twig` ensemble.
- Le thème global doit être désactivé avec `form_theme: false` seulement si l’application veut appliquer `@UxDsfr/form/form_dsfr_layout.html.twig` localement.

## Assets

- Le build principal est l’entrée Encore `dsfr`, avec `dsfr-hljs` et `dsfr-demo` selon les besoins.
- Les fontes, artwork, icônes et images DSFR doivent rester copiés depuis `node_modules/@gouvfr/dsfr/dist` ou être gérés via l’intégration choisie.
- Ne pas supposer un chemin absolu dans les templates ; utiliser les helpers Symfony Asset/Encore.
- Lors d’une modification partagée des assets, vérifier `webpack.config.js`, `src/Resources/assets/index.js`, les templates d’assets et `DsfrExtension.php`.

## Formulaires

Le thème `src/Resources/templates/form/form_dsfr_layout.html.twig` complète les classes DSFR des formulaires Symfony :

- `fr-label` sur les labels ;
- `fr-select` sur les listes déroulantes repliées ;
- `fr-input` sur les champs texte simples.

Conserver l’utilisation de blocs Symfony existants et fusionner les classes au lieu de les remplacer.

## Démonstrations et documentation

- Ajouter une démonstration dans `src/Resources/templates/demo/components/` pour chaque composant public.
- Enregistrer la route dans `ComponentsDemoController.php` si elle n’est pas déjà générée ou centralisée.
- La page de démo doit montrer les variantes importantes et fournir des exemples Twig copiables.
- Garder les exemples cohérents avec les classes, options et blocs réellement implémentés.
- Ne pas décrire une option inexistante dans le PHP ou le template.
- Pour des pages de développement, utiliser les routes préfixées du bundle et ne pas les considérer comme du code applicatif obligatoire.

## Workflow de modification

Après une modification :

```bash
vendor/bin/php-cs-fixer fix --dry-run --diff
vendor/bin/phpstan analyse src
npx encore dev
```

Pour un fichier PHPUnit existant :

```bash
vendor/bin/phpunit tests/SomeTest.php
vendor/bin/phpunit --filter SomeTest
```

Ne pas utiliser `npm test` : le script du dépôt est un placeholder qui échoue.

Avec Docker, respecter les conventions du dépôt :

```bash
docker run -it -v $(pwd):/app -w /app composer install
docker run -it -v $(pwd):/app -w /app php vendor/bin/php-cs-fixer fix --dry-run --diff
docker run -it -v $(pwd):/app -w /app node npm install
```

## Anti-patterns

- Inventer des classes DSFR ou des variantes non présentes dans la documentation officielle.
- Valider les attributs uniquement dans Twig alors que PHP peut les résoudre.
- Écraser `attributes` au lieu de l’étendre avec `attributes.defaults(...)`.
- Dupliquer le JS DSFR ou contester son cycle d’initialisation.
- Utiliser une balise `<a>` pour une action ou `<button>` pour une navigation sans vérifier le rôle sémantique.
- Omettre `setIgnoreUndefined()` et perdre les attributs HTML arbitraires transmis au composant.
- Ajouter du JavaScript ou du CSS applicatif dans le bundle pour remplacer une fonctionnalité DSFR native.
- Modifier `DsfrExtension.php` sans vérifier les options de configuration et les templates associés.
- Ajouter une démo avec des options ou blocs que le composant réel n’expose pas.

## Références détaillées

Consulter [references/conventions.md](references/conventions.md) pour :
- les modèles complets de création de composant ;
- les conventions par famille de composants ;
- les commandes Docker recommandées ;
- les points de contrôle pour les composants, assets, formulaires et démos.

Consulter [references/documentation.md](references/documentation.md) pour :
- les conventions de documentation et de démonstration ;
