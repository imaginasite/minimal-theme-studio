# Propositions de design — protocole 1 (Studio 0.75.1)

Le chat utilise désormais des fragments de `theme.json` pour les propriétés WordPress et un objet `studio` pour les règles propres au Studio. Il ne s’agit pas d’un importeur complet de thèmes. Les propriétés non représentables sont refusées, avec leur chemin ; elles ne sont pas silencieusement supprimées. Aucune lecture distante du schéma WordPress n’est nécessaire au fonctionnement.

## Exemple

```json
{
  "summary": "Des titres classiques et des boutons plus compacts.",
  "theme": {
    "settings": {
      "color": {
        "palette": [{ "slug": "accent", "color": "#693647" }]
      }
    },
    "styles": {
      "typography": { "fontFamily": "var:preset|font-family|serif" },
      "elements": {
        "button": {
          "typography": { "fontSize": "14px", "fontWeight": "500" },
          "spacing": { "padding": { "top": "8px", "bottom": "8px", "left": "16px", "right": "16px" } },
          "color": { "background": "var:preset|color|accent" },
          ":hover": { "color": { "background": "#452432" } }
        }
      }
    }
  },
  "studio": {
    "headingFont": "georgia",
    "scale": { "ratio": 1.25 },
    "ranks": { "h3": 2 }
  }
}
```

Une proposition peut omettre `theme` ou `studio`. Une réponse de clarification peut se limiter à `summary`. Le champ facultatif `chart` applique une charte avant les modifications. Le format précédent `changes` reste accepté, mais ne peut pas être mélangé à `theme` ou `studio` dans le même appel.

## Découverte progressive pour les assistants externes

1. `minimal-theme-studio/list-projects` : trouver le projet accessible.
2. `minimal-theme-studio/get-design-overview` avec `project_id` : résumé compact, révision, palette, polices, ombres, chartes, profils, cibles et règles Studio.
3. `minimal-theme-studio/get-element-schema` avec `project_id` et `element` : chemins utilisables, états exacts, valeurs de référence et propriétés autorisées pour la cible.
4. `preview-changes` puis `update-project` : même contrôle de révision et même moteur que précédemment. Les paramètres `theme` et `studio` remplacent ici `changes`.

Il existe maintenant neuf Abilities. Les schémas d’éléments sont produits par le même tableau de correspondance que le traducteur et sont utilisés pour sa validation. Les limites de propriétés proviennent des plages existantes du Studio. La validation finale du projet reste l’autorité sur les contraintes et relations entre réglages.

## Sous-ensemble pris en charge

| Entrée | Destination / comportement |
|---|---|
| `theme.settings.color.palette` | Mise à jour par slug, couleurs omises conservées ; nouvelle couleur avec nom requis |
| `theme.settings.layout.contentSize` | Largeur de lecture de référence, convertie en multiple entier de grille |
| `theme.settings.layout.wideSize` | Plafond de grande largeur ; conserve le choix fluide et sa borne de départ |
| `theme.styles.typography.fontFamily` | Police globale du thème |
| `theme.styles.typography.fontSize` | Référence de l’échelle et texte courant lié au rang zéro |
| `theme.styles.typography.lineHeight` | Multiplicateur de référence du texte courant |
| `theme.styles.elements.h1` … `h6`, `button`, `link` | Styles de la cible concernée |
| `theme.styles.blocks` | Blocs du catalogue retourné par la découverte, dont paragraphes, boutons, listes, citations et panneaux natifs |
| `studio.elements.<cible>.<état>` | Styles ciblés des parties Studio, contrôles de formulaire et variantes déjà présentes |

Les styles d’élément autorisent : `typography.fontFamily`, `fontSize`, `lineHeight`, `fontWeight`, `letterSpacing`, `textDecoration` ; `color.text/background` ; `border.color/width/style/radius` ; `spacing.padding/margin/blockGap` ; `shadow` sous forme de préréglage.

Les états dépendent réellement de la cible. Par exemple les onglets ont normal/hover/active/focus ; un panneau n’a que normal. Utiliser `get-element-schema` et ses `statePaths`. Les pseudo-états natifs pris en charge sont `:hover`, `:focus-visible`, `:active`, `:disabled`, `:read-only` et `:invalid`, uniquement pour les cibles compatibles.

Ne pas inventer un bloc WordPress pour une signature de citation, un champ ou un bouton d’onglet : utiliser par exemple `studio.elements.quote-cite`, `form`, `tabs`, `tabs-list` ou `tabs-panel`. Le schéma fournit les cibles et les chemins précis, y compris les variantes existantes.

Les propriétés comme `fontStyle`, `textTransform`, les bordures par côté dans ce format natif, les dégradés, le CSS arbitraire et les modèles HTML ne sont pas traduits par cette première couche. Cela ne retire pas les réglages existants de l’interface ni les possibilités du format historique. Les nouvelles variantes ne sont pas créées par ce fragment natif ; les variantes existantes peuvent être ciblées.

## Unités, références et héritage

- Longueurs natives en `px` ou `rem`, avec référence 1 rem = 16 px ; zéro peut être sans unité.
- `lineHeight` est un multiplicateur sans unité ; le Studio calcule l’interligne effectif calé sur la grille.
- Les couleurs acceptent #RRGGBB/#RGB ou `var:preset|color|slug`. `transparent` est accepté pour un fond.
- Les familles utilisent de préférence `var:preset|font-family|slug`, choisi parmi les polices disponibles. Les fallbacks sont gérés à l’export.
- Les ombres utilisent `var:preset|shadow|slug` ou `none`.
- Les espacements peuvent utiliser `var:preset|spacing|30`, `40`, `50`, `60`, `70`, correspondant à ×1, ×2, ×3, ×4, ×8 de la grille. Les formes CSS `var(--wp--preset--...)` correspondantes sont aussi reconnues.
- Les préréglages de taille de police et les expressions `calc`/`clamp` ne sont pas des entrées de cette couche : utiliser une taille de référence ou `studio.ranks`. Le responsive est calculé par le Studio.
- Les champs absents sont conservés. `null` retire une surcharge locale lorsqu’elle peut être représentée. Pour la taille d’un titre/paragraphe de base, `fontSize: null` relie de nouveau sa taille au rang actuel ; pour sa famille, il rétablit l’héritage. Un interligne global/de base exige un multiplicateur explicite.
- Un `fontSize` explicite de H1–H6 ou du paragraphe devient personnalisé. Un changement de rang via `studio.ranks` relie la taille à l’échelle.
- Les paddings/margins par côté sont normalisés en unités de grille. Un côté modifié conserve les autres valeurs et les surcharges du même état. Une ancienne valeur en em/% qui ne peut pas être convertie sans hypothèse provoque une erreur ; renseigner les quatre côtés ou utiliser les contrôles existants.

`studio` expose les contrôles de grille, échelle, hiérarchie, rangs, dimensions, adaptation, rythme, relations, espacements de titres et familles globales. Le résumé fournit leur schéma et les valeurs de référence. Les opérations dépendantes sont validées ensemble, pas après chaque modification partielle. Les propriétés natives explicites passent après les réglages Studio du même appel.

## Chat intégré et petits modèles

Le chat reçoit aussi la cible et l’état sélectionnés dans l’inspecteur pour interpréter les demandes comme « ce titre ». Il demande une précision lorsque plusieurs parties sont plausibles. Cette indication ne remplace pas une demande explicite globale.

Le chat reçoit un résumé et les descriptions des éléments concernés, sans tout le projet interne ni toutes les propriétés de chaque composant. Les demandes explicites de boutons/onglets/liens/formulaires/textes sont routées de façon déterministe vers ces domaines. Une demande large, inconnue ou avec image reçoit les principales fondations du thème. Le catalogue complet des cibles reste indiqué ; le routage ne constitue pas une permission supplémentaire.

Le modèle choisit des paramètres ; le plugin calcule les tailles liées, le rythme et le responsive. Une proposition globale peut choisir une charte puis adapter les fondations, au lieu de renseigner chaque composant. Le budget de sortie est de 2 048 tokens par défaut, avec choix explicite de 4 096 ou 8 192 dans Paramètres IA, sans deuxième appel automatique. Les modèles doivent produire du texte JSON valide ; les images nécessitent toujours une capacité visuelle.

### Sections et cartes

Le catalogue `groupStyles` indique les deux familles du bloc `core/group`, leurs variantes et leurs parties. Une proposition peut créer `{ "type": "section", "slug": "dark", "name": "Sombre" }` dans `studio.createStyles` et renseigner simultanément `studio.elements.section--dark.normal` pour le conteneur ou `studio.elements.section-links--dark.normal` pour les liens. Les autres suffixes sont `headings`, `text` et `buttons`. Le bloc Groupe de base reste neutre. Les variations exportées portent le préfixe `mts-section-` ou `mts-card-`. Pour garder l’héritage, omettez les propriétés inchangées et envoyez `null` pour effacer une surcharge. Prévisualisez la proposition avec la révision courante avant de l’enregistrer.

Les tests utilisent des fournisseurs déterministes dans le vrai client WordPress : ils vérifient le protocole et les protections, pas la qualité créative ni le taux de réussite d’un petit modèle local particulier.
