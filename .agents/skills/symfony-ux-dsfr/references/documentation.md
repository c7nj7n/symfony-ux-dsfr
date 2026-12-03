# Documentation et démonstration des composants

Cette référence décrit comment documenter un composant de manière fidèle à son implémentation PHP/Twig et à la galerie de démonstration du bundle.

## Périmètre

Une contribution documentée comprend généralement :

- la classe dans `src/Twig/Components/` ;
- le template dans `src/Resources/templates/components/` ;
- une page dans `src/Resources/templates/demo/components/` ;
- l’entrée correspondante dans `ComponentsDemoController.php` ;
- l’entrée correspondante dans `demo/layout/nav.html.twig` ;
- éventuellement des traductions dans `dsfr.fr.yaml` ;
- éventuellement des images dans `src/Resources/assets/images/`.

Il n’est pas nécessaire de créer un fichier Markdown séparé dans `doc/components/` tant que cette documentation n’existe pas dans le dépôt.

## Architecture de la galerie

`ComponentsDemoController.php` monte les démonstrations sous `/components` via l’attribut `#[Route('/components', 'dsfr_components')]`. La route routable `/dsfr-demo` est un préfixe applicatif déclaré dans `config/routes.yaml` par l’hôte ; elle est distincte du préfixe interne du contrôleur.

Chaque action Symfony doit rendre le template portant le nom du composant :

```php
#[Route('/Callout', '_Callout')]
public function Callout()
{
    return $this->render('@UxDsfr/demo/components/Callout.html.twig');
}
```

Les routes de composants doivent être nommées `dsfr_components_<Nom>`. Elles sont utilisées par la navigation latérale avec `path()` et `app.current_route`.

Le fichier `src/Resources/config/routing.yaml` charge `src/Controller/` avec `type: attribute`.

## Gabarits communs

Toutes les pages de composant étendent en général :

```twig
{% extends '@UxDsfr/demo/components.html.twig' %}
```

La page commune apporte :

- le squelette de page `demo/components/page.html.twig` ;
- l’entrée Webpack `dsfr-demo` ;
- l’en-tête, le body, le pied de page et le fil d’Ariane ;
- la navigation latérale des composants ;
- une mise en deux colonnes ;
- un bloc principal nommé `text_content`.

Structure attendue :

```twig
{% extends '@UxDsfr/demo/components.html.twig' %}

{% block text_content %}
    <h1 class="fr-h1">Nom</h1>

    {# Démonstrations réelles #}

    <h2 class="fr-h3">Options</h2>
    {# Liste ou tableau des options #}
{% endblock %}
```

Ne pas dupliquer les classes de navigation, Header, Footer ou Layout dans chaque démonstration sauf pour rendre les blocs spécifiques à une page.

## Page index

Le template `demo/components/index.html.twig` est la page d’accueil de la galerie. Il reste lié à la navigation latérale mais peut être enrichi sans dupliquer la structure commune.

Toute nouvelle route publique doit être :

1. ajoutée au contrôleur ;
2. ajoutée à la navigation latérale ;
3. reliée à un template existant ;
4. vérifiée avec le nom de route `dsfr_components_<Nom>`.

## Structure d’une page de démonstration

Utiliser cette progression :
1. Titre et callout introductif ;
```
<h1 class="fr-h1">Nom du composant dans le DSFR (Nom du composant technique)</h1>
`Callout` introductif décrivant le rôle du composant.
```
2. Exemples de rendu et snippets de code ;
```
<h2 class="fr-h3">Exemples</h2>
```
2.1 Rendu réel du composant de base et snippet de code ;
```
<h3 class="fr-h4">Rendu</h3>
Ici le rendu réel du composant de base, sans les options facultatives.
<h4 class="fr-h5">Snippet de code</h4>
Comment appeler le composant dans Twig, sans les options facultatives.
```
2.2. Des variantes importantes, chacune avec un rendu et un snippet de code ;
```
<h3 class="fr-h4">Variante</h3>
<h4 class="fr-h5">Snippet de code</h4>
```
3. Options et blocs Twig disponibles.
```
<h2 class="fr-h3">Options</h2>
Tableau des propriétés publiques et les variantes autorisées.
Mentions des blocs Twig disponibles et des attributs transmis.
```
Conserver une indentation et des retours lignes cohérents pour les balises imbriquées et les blocs Twig. 

Les exemples doivent représenter les valeurs par défaut et au moins les variantes importantes. Ne pas documenter une option absente de la classe PHP ou du resolver.

## Appels de composants

Préférer la syntaxe Twig Components officielle du bundle :

```twig
<twig:UxDsfr:Callout
    color="blue-ecume"
    title="Titre"
    text="Texte"
/>
```

Pour une expression Twig, un tableau, un booléen ou une variable :

```twig
<twig:UxDsfr:Modal :concealingBackdrop="false" :items="items">
    Contenu
</twig:UxDsfr:Modal>
```

Pour les familles imbriquées, conserver les noms complets :

```twig
<twig:UxDsfr:Layout:SideMenu title="Titre">
    <twig:UxDsfr:Layout:SideMenuList>
        <twig:UxDsfr:Layout:SideMenuItem href="#">Lien</twig:UxDsfr:Layout:SideMenuItem>
    </twig:UxDsfr:Layout:SideMenuList>
</twig:UxDsfr:Layout:SideMenu>
```

Ne pas remplacer `<twig:UxDsfr:...>` par des appels PHP ou des inclusions de templates lorsque le composant possède une classe Twig Component.

## Blocs Twig

Lorsqu’un composant expose des blocs personnalisables, les montrer en contexte :

```twig
<twig:UxDsfr:Modal id="modal-action">
    <twig:block name="title">Titre personnalisé</twig:block>
    <p>Contenu</p>
    <twig:block name="footer">
        <button class="fr-btn" type="button">Valider</button>
    </twig:block>
</twig:UxDsfr:Modal>
```

Pour les anciens exemples basés sur `{% block name %}`, conserver la même convention que celle du template réel. Les blocs Twig peuvent utiliser les formes suivantes :

- `<twig:block name="title">…</twig:block>` ;
- `{% block title %}…{% endblock %}` dans une instantiation composant ;
- des noms spécifiques tels que `content`, `footer`, `footer_content`, `footer_menu` ou `brand_service_title`.

Nommer dans la documentation chaque bloc public effectivement reconnu par le template.

## Options

Consulter d’abord la classe PHP et son `#[PreMount]` avant de rédiger les options :

- le tableau des valeurs autorisées doit provenir de `setAllowedValues()` ;
- les types doivent provenir de `setAllowedTypes()` ;
- les valeurs par défaut doivent correspondre aux propriétés ou à `setDefaults()` ;
- les constantes publiques peuvent alimenter les variantes affichées, par exemple `Callout::COLORS` ;
- les anciens noms acceptés par un resolver doivent être explicitement signalés comme rétrocompatibles.

Une liste courte peut être une liste HTML. Une famille imbriquée complexe peut utiliser une table DSFR avec les colonnes `Composant`, `Option`, `Effet`.

## Snippets de code

### Encodage des balises Twig

Les snippets visibles doivent être implémentés avec la macro héritée du template components : utiliser `‹` comme substitut temporaire de `<`, puis remplacer avec `replace({'‹': '<'})` avant l’affichage.

```twig
{% extends '@UxDsfr/demo/components.html.twig' %}

{% from '@UxDsfr/demo/components.html.twig' import snippet %}

{{ snippet('‹twig:UxDsfr:Callout text="Les parcelles et la commune sont préremplies à partir du point choisi." />') }}
```

La macro est particulièrement pratique lorsque le snippet contient plusieurs lignes ou des balises imbriquées.

```twig
{% extends '@UxDsfr/demo/components.html.twig' %}

{% from '@UxDsfr/demo/components.html.twig' import snippet %}

{{ snippet('‹twig:UxDsfr:Accordion:Group group="true">
    <twig:UxDsfr:Accordion accordionId="accordion-demo-1">
        <twig:block name="title">Première section</twig:block>
        <twig:block name="content"><p>Contenu de la première section.</p></twig:block>
    </twig:UxDsfr:Accordion>
    <twig:UxDsfr:Accordion accordionId="accordion-demo-2" :expanded="true">
        <twig:block name="title">Section ouverte</twig:block>
        <twig:block name="content"><p>Contenu déjà visible au chargement.</p></twig:block>
    </twig:UxDsfr:Accordion>
</twig:UxDsfr:Accordion:Group>') }}
```

### Coloration syntaxique

Utiliser `<pre><code>` avec une classe `language-*` :

- `language-html` pour les balises Twig affichées comme HTML ;
- `language-twig` pour une combinaison Symfony/Twig plus complexe ;
- `language-haml` pour les anciens exemples conservés ;
- `language-javascript`, `language-php` ou `language-xml` selon le contenu.

L’entrée `dsfr-demo` charge Highlight.js et applique `hljs.highlightElement()` sur tous les éléments `pre code` au chargement DOM.

Utiliser `<twig:UxDsfr:Highlight>` lorsque le style de bloc attendu doit être celui du composant DSFR. Le composant peut aussi envelopper directement `<pre><code>`.

Ne pas inventer de nouveau moteur de coloration dans les templates de démonstration.

## Données structurées

Pour les options qui attendent des tableaux ou des dictionnaires, préparer une variable Twig dans la démo :

```twig
{% set items = [
    { 'label': 'Premier', 'href': '#' },
    { 'label': 'Courant', 'current': true }
] %}

<twig:UxDsfr:Breadcrumb :items="items" />
```

Les valeurs structurées doivent être renseignées sans raccourci ni écriture ambiguë :

- un partenaire : `link`, `asset`, `title` ;
- des sources : `label`, `href`, `cite` ;
- une liste de liens : `label`, `href`, `current` selon les classes réelles.

Lorsqu’une option attend une expression booléenne, utiliser `:<option>` plutôt qu’une chaîne `"true"` ou `"false"`.

## Images

Pour référencer une image locale de démonstration, utiliser l’AssetMapper/Symfony Asset :

```twig
{{ asset('bundles/symfonyuxdsfr/images/placeholder.1x1.png') }}
```

Les formats disponibles dans `src/Resources/assets/images/` sont notamment :

- `placeholder.1x1.png` ;
- `placeholder.16x9.png` ;
- `placeholder.9x16.png`.

Ne pas copier une URL externe dans un exemple si une image locale de démonstration existe déjà.

## Modes d’intégration

Les pages de démonstration utilisent Encore pour charger la galerie. La démo doit rester cohérente avec les trois modes du bundle :

- `encore` : entrée `dsfr-demo` via `encore_entry_*_tags` ;
- `importmap` : ne pas supposer que le build Encore existe ;
- `none` : permettre à l’hôte de fournir les assets ;

`components.html.twig` charge déjà `dsfr-demo` via la build nommée `dsfr`. Ne pas ajouter une initialisation DSFR supplémentaire dans une page de composant.

## Navigation latérale

Mettre à jour `demo/layout/nav.html.twig` avec :

- un `SideMenuItem` par route publique ;
- `:current="app.current_route == 'dsfr_components_<Nom>'"` ;
- `:href="path('dsfr_components_<Nom>')"` ;
- le libellé lisible du composant ;
- un sous-groupe pour les familles Layout si plusieurs routes leur sont consacrées.

Conserver la page courante grâce à `aria-current` ou aux propriétés DSFR du `SideMenuItem`, sans implémenter une logique ad hoc dans un JS de démonstration.

## Accessibilité de la documentation

Toute démonstration interactive doit être accessible :

- associer les boutons aux modales avec `aria-controls` ;
- fournir un titre aux modales ;
- préserver les attributs `aria-current`, `aria-expanded` et `aria-hidden` appropriés ;
- donner un texte alternatif aux images ;
- utiliser des titres hiérarchiques dans l’ordre ;
- utiliser `target="_blank"` uniquement avec `rel="noopener external"` et un libellé indiquant la nouvelle fenêtre ;
- ne pas reproduire une interaction DSFR native en JavaScript maison.

La documentation peut expliquer les contraintes RGAA, mais les règles précises du composant proviennent de la documentation DSFR officielle et des audits locaux.

## Différence rendu/documentation

Séparer clairement :

- le rendu réel du composant dans la galerie ;
- le code source affiché comme exemple ;
- les options décrites dans une liste ou une table ;
- les remarques de compatibilité ou de migration.

Ne pas faire exécuter dans le rendu un snippet uniquement destiné à la documentation, et ne pas afficher comme option une fonctionnalité qui n’est pas réellement branchée au composant.

## Checklist de complétion

- [ ] La classe PHP et les options `PreMount` ont été vérifiées.
- [ ] Le template réel a été vérifié.
- [ ] Une page `demo/components/<Nom>.html.twig` existe.
- [ ] Le contrôleur expose une route `/Nom` avec le bon nom `_Nom`.
- [ ] La navigation latérale contient le même composant.
- [ ] La page étend `@UxDsfr/demo/components.html.twig`.
- [ ] Le contenu principal est placé dans `text_content`.
- [ ] Au moins un rendu réel est présent.
- [ ] Les variantes ou états disponibles sont représentés.
- [ ] Les blocs Twig publics sont documentés.
- [ ] Les options proviennent de la classe PHP validée.
- [ ] Les snippets sont échappés et réellement copiables.
- [ ] Les booléens utilisent `:<option>`.
- [ ] Les tableaux utilisent une variable Twig et `:option="variable"`.
- [ ] Les icônes utilisent les noms DSFR sans `fr-icon-` dans l’option.
- [ ] Les images locales utilisent `asset(...)`.
- [ ] Les attributs ARIA sont présents lorsque requis.
- [ ] Les liens externes indiquent la nouvelle fenêtre et utilisent `rel="noopener external"`.
- [ ] Aucun script ajouté en dehors de `dsfr-demo` n’est nécessaire.

## Validation

Après modification d’une démonstration :

```bash
vendor/bin/php-cs-fixer fix --dry-run --diff
vendor/bin/phpstan analyse src
npx encore dev
```

Puis ouvrir la page via la route d’hôte configurée, souvent `/dsfr-demo/components/<Nom>`, et vérifier :

- l’affichage réel du composant ;
- les blocs et options ;
- les snippets ;
- la coloration Highlight.js ;
- la navigation latérale et l’état courant ;
- le comportement clavier et les modales ;
- les assets avec le mode `encore` actif.

Les modifications ne doivent pas lancer `npm test`, dont le script est un placeholder sans tests.

