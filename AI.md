# Commandes d’élément — 0.80.50

Le champ **Modifier par une commande** de l’inspecteur utilise le fournisseur et le modèle enregistrés dans Réglages → Minimal Theme Studio pour les formulations libres. Les raccourcis CSS entièrement reconnus passent par le même validateur sans solliciter le fournisseur. L’exposition externe des Abilities reste indépendante et conserve son interrupteur et ses permissions.

Le point REST authentifié `POST /minimal-theme-studio/v1/command` reçoit le projet affiché, une consigne et la sélection `{type, style, part, state}`. Les raccourcis ajoutent `edits: [{part, state, style}]`, avec les propriétés natives du sous-ensemble existant. Sinon le client IA WordPress produit cette enveloppe structurée à partir des seuls réglages du composant, du nuancier et des noms/identifiants des polices disponibles. Aucun autre composant, réglage global, média, CSS libre ou création de style n’est accepté dans cette commande. Le protocole et les Abilities déjà présents permettent toujours aux clients externes de modifier les mêmes paramètres.

Pour une section ou une carte déjà nommée, sélectionnez `type: "section"` ou `type: "card"`, le slug de Studio et l’une des parties `container`, `headings`, `text`, `links` ou `buttons`. L’Assistant et les Abilities acceptent `studio.createStyles` et `studio.elements` dans la même proposition. Utilisez les références de rôle de la palette du projet lors d’une adaptation.

La réponse est validée par l’adaptateur natif et le modèle du projet, sans sauvegarde automatique. Le Studio applique le résultat en une étape de son historique et refuse une réponse devenue obsolète. Les champs de référence et l’adaptation responsive existants restent la source des tailles. La requête est soumise à la session et aux droits de l’inspecteur ; elle ne constitue pas un nouveau mécanisme d’authentification.

# Accès IA externes — 0.77.0

Le panneau Connexion IA est désormais dans **Réglages → Minimal Theme Studio**, réservé aux administrateurs du site. L’activation existante et les permissions des Abilities sont conservées. L’exposition externe reste indépendante du chat intégré et des préférences de fournisseur. Les paramètres propres aux thèmes restent dans Studio.

# Connexion IA — Minimal Theme Studio 0.75.1

Dans **Général → Connexion IA**, un administrateur peut activer l’exposition des actions. Désactivée par défaut. Le panneau affiche la disponibilité de l’API native et du MCP Adapter ; il ne configure aucun fournisseur IA et ne stocke aucun identifiant.

WordPress 6.9+ est nécessaire pour les Abilities. Les anciennes versions gardent le Studio et ses exports. MCP Adapter reste une extension facultative, installée séparément pour les clients MCP. Le Studio enregistre les indicateurs `meta.public`, `meta.show_in_rest` et `meta.mcp.public` selon l’interrupteur. Chaque exécution vérifie aussi l’état actuel, l’authentification et `edit_theme_options`. Désactiver interdit immédiatement l’exécution, même si un client a conservé le catalogue.

Les mots de passe d’application sont gérés dans le profil WordPress, pas dans Studio. Les clients qui exigent OAuth nécessitent une solution compatible distincte. L’adresse affichée correspond au serveur MCP par défaut ; si le site utilise un serveur personnalisé, son administrateur fournit son adresse.

## Protocole WordPress

Neuf Abilities sont disponibles. Les deux actions de découverte supplémentaires sont `get-design-overview` (project_id) et `get-element-schema` (project_id, element). Les actions preview-changes et update-project acceptent soit le champ historique changes, soit theme/studio. Ne pas mélanger les deux formats. Voir [DESIGN-PROTOCOL.md](DESIGN-PROTOCOL.md) pour les propriétés natives prises en charge, unités et exemples.

## Actions

Préfixe commun : `minimal-theme-studio/`.

| Nom | Entrée | Résultat |
|---|---|---|
| get-capabilities | `{}` | Chartes, polices, hiérarchies, projet par défaut, schéma des modifications, unités, propriétés et limites |
| list-projects | `{}` | Résumés des projets du compte sur le site courant |
| get-project | `project_id` | Configuration, révision et métadonnées des médias |
| create-project | `name`, `chart` facultatif | Nouveau projet enregistré |
| duplicate-project | `project_id`, `revision`, `name` | Copie indépendante de la révision lue |
| preview-changes | `project_id`, `revision`, `changes`, `chart` facultatif | Proposition validée, différences et `saved: false` |
| update-project | mêmes champs | Projet enregistré, nouvelle révision et `saved: true` |

L’installation, l’activation, l’export et la suppression ne sont pas exposés par ces actions. La proposition est une configuration normalisée, pas une image ni une prévisualisation ouverte automatiquement dans le navigateur.

## Exemple de travail

1. Découvrir les possibilités, lister et lire le projet.
2. Retenir sa révision.
3. Préparer une modification avec `preview-changes` et examiner les différences.
4. Exécuter `update-project` pour enregistrer la modification demandée par l’utilisateur.
5. Utiliser la nouvelle révision pour la suite.

```json
{
  "project_id": "identifiant-retourne-par-le-studio",
  "revision": 12,
  "changes": {
    "defaultFont": "inter",
    "headingFont": "eb-garamond",
    "scale": { "base": 1, "ratio": 1.25 },
    "typography": { "h3": { "rank": 2, "scaleLinked": true } }
  }
}
```

Les objets se fusionnent récursivement ; les listes (palette, variantes, composants, ombres…) sont remplacées intégralement. Les champs absents sont conservés. Un objet partiel vide ne vide pas un objet existant. `null` est explicite : accepté uniquement par les propriétés qui le permettent, notamment les valeurs locales de style et certains espacements. Il n’y a pas de commande générique de suppression de clé.

La charte facultative est appliquée avant les changements, avec le même moteur que l’interface. Les changements de hiérarchie réattribuent les rangs ; les choix typographiques explicites du même appel prennent ensuite la priorité. Les tailles liées suivent l’échelle. Une `size` seule devient personnalisée. Les valeurs `spacing`, `headingGaps` ou `relations` explicites passent le rythme en personnalisé ; un `spacing.<élément>.after` seul active son exception.

Renseigner `adaptation.profile` applique le profil complet (composition, lecture ou mixte) et ses bornes par défaut, comme le sélecteur du Studio ; les autres valeurs explicites du même appel passent ensuite en priorité. Activer la liaison seule active les cibles compatibles.

Les facteurs du contenu et des textes restent synchronisés si la liaison responsive est active. Renseigner un seul facteur met à jour son correspondant. Renseigner deux facteurs contradictoires est refusé. Une cible stable délie les facteurs. Choisir la typographie stable/fluide ajuste aussi le suivi des espacements, sauf choix explicite du même appel.

## Unités

- `scale.base` et `typography.<élément>.size` : rem, avec référence 1 rem = 16 px.
- `typography.<élément>.lineHeight` : multiplicateur.
- `grid.base` : px.
- `layout.content`, `wideMin`, `wideMax`, `gutter`, `padding` : unités de grille ; les champs directionnels utilisent leur champ d’unité associé.
- `spacing`, `relations`, `headingGaps` : unités de grille.
- `design.styles` : mêmes propriétés que le projet ; tailles en rem, `line` multiplicateur, `letterSpacing` en px, espaces suivant leur unité. Consulter le catalogue et le projet avant modification.
- Facteurs d’adaptation : 1.25 signifie 125 %, et non 1,25 % ; bornes de fenêtre en px.

## Concurrence et accès

Aucun paramètre ne permet de choisir un autre utilisateur ou site. Un compte IA séparé dispose de ses propres projets. En multisite, l’isolation introduite dans la version 0.72 est conservée. Les limites de projets, médias, polices, CSS et requêtes restent appliquées.

Une révision obsolète produit un conflit 409. Un lot invalide ne modifie pas le projet. Une mise à jour sans changement conserve la révision. `preview-changes` ne sauvegarde pas de projet et n’installe pas de polices ; `update-project` utilise l’enregistrement habituel, qui peut installer les polices intégrées utilisées dans la bibliothèque native.

Après un enregistrement externe, rouvrir le projet dans Studio pour récupérer les changements. L’interface ne reçoit pas les modifications en direct et son historique Annuler/Rétablir ne contient pas les opérations du client IA. Une sauvegarde depuis une interface restée sur une ancienne révision sera refusée.

## API native et MCP

Les Abilities sont enregistrées sur les hooks natifs `wp_abilities_api_categories_init` et `wp_abilities_api_init`. Les clients MCP utilisent la découverte puis l’exécution du MCP Adapter ; ils n’ont pas besoin de connaître les routes REST du Studio.

Sans MCP, les routes natives de WordPress sont utilisables avec une authentification compatible :

- `GET /wp-json/wp-abilities/v1/abilities/minimal-theme-studio/get-project/run?input[project_id]=...` pour les actions en lecture seule (paramètres structurés `input[...]`, encodés dans l’URL ; sans paramètre pour les actions sans entrée).
- `POST /wp-json/wp-abilities/v1/abilities/minimal-theme-studio/update-project/run` avec `{ "input": { ... } }` pour les actions d’écriture.

Le plugin utilise les capacités WordPress et le compte authentifié ; aucun accès anonyme et aucune clé API propre au Studio.
