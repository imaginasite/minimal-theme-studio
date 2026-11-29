# Vérifications — styles de section et de carte

- `tests/group-styles.php` vérifie la migration des projets, les variantes portant le même slug, les champs hérités, les contrôles de l’inspecteur, la suppression, l’export natif et l’absence de média de démonstration. Les propositions IA, Abilities et MCP Adapter passent par la même validation. Les permissions et le rejet d’une révision obsolète sont couverts.
- WordPress 7.1.5 et Chromium couvrent l’ajout en bas de la grille, le défilement, l’édition manuelle et par commande, Annuler/Rétablir et les deux types de retrait. Dans Gutenberg et sur le site, le thème exporté avec Studio désactivé couvre les variantes Groupe, une carte imbriquée dans une section sombre, une surcharge locale de paragraphe et un Groupe ordinaire. Le parcours rouvre les blocs après enregistrement pour vérifier leur validité.
- Les parcours existants de l’inspecteur et des commandes passent. Plugin Check 2.2.0 passe sur les fichiers distribuables. Les 43 contrôles de `tests/design.php` passent, dont le minimum de cinq couleurs, l’héritage du fond global des boutons et la surcharge explicite par un fond transparent.

# Vérifications — 0.80.52

- Grille désactivée au départ dans Page d’exemple, Couleurs et Composants, activée dans Typographie. Choix conservé séparément pendant la session d’édition, y compris entre Page et Typographie qui partagent le même moteur d’aperçu. Les guides restent activables et ne modifient pas la disposition des textes.
- Article en premier, puis référence H1–H6, puis exemples supplémentaires. L’article réunit titres, paragraphes, UL, OL, citation, code préformaté et légende dans le rythme natif du thème. Pas d’étiquette entre les blocs, de séparateur de démonstration ou de faux média sous la légende. Les IDs existants restent uniques et compatibles avec les types enregistrés. H4–H6 utilisent les références visibles de la hiérarchie dans l’inspecteur.
- Nouveaux styles de titre, liste et bouton ajoutés à la fin de leur vue. Ordre commun des exemples de texte et des composants textuels, après les exemples déjà présents, même avec des dates d’import ultérieures. Une création depuis un exemple fixe conserve le style de l’exemple initial ; les choix de variantes existantes restent possibles. Nuancier inchangé.
- 42 contrôles PHP dans tests/typography-flow.php : structure naturelle, ordre des sections, composants textuels présents une seule fois, stabilité des IDs, chronologie des exemples mélangés, libellés et retrait, absence de changement du projet et absence du nouvel habillage dans l’export. Test Node du prochain ordre d’ajout et des dates importées, avec immutabilité.
- WordPress 7.1.5 / Chromium, tests/typography-flow.cjs : quatre états initiaux de grille et mémoire indépendante ; géométrie identique avant/après masquage des guides ; marge native après liste ; même H3 à 33 px de référence dans l’article et la hiérarchie. Ajouts successifs de titre, liste, paragraphe et bouton en dernier, défilement effectif vers les nouveaux styles, exemples par défaut préservés. H4–H6 éditables, aucun débordement à 1024/768 px, aucune erreur JavaScript. Captures internes examinées.
- Parcours ui-coherence.cjs réussi : mise en page responsive, coefficients, arrière-plan, nuancier, tailles fluides, variantes et retraits conservés. Parcours commands-ui.cjs réussi : modification des champs et de l’aperçu, une commande par étape d’Annuler/Rétablir, parties/états, styles isolés, réponses obsolètes écartées, fournisseur simulé sans appel IA payant.
- 703 contrôles PHP réussis : nouveau flux 42, exemples 29, démo 22, libellés 32, page/sélection 200, rythme 17, paramètres IA 117, export des images 40, commandes 26 et intégration 178. Les anciennes attentes de sections isolées ont été actualisées dans le test des libellés. Syntaxe : 108 fichiers PHP et 26 scripts d’assets JavaScript.
- Format du projet et styles exportés conservés. L’organisation de l’article, les guides et les préférences d’affichage restent propres au Studio. Les 40 vérifications d’isolation des images de 0.80.51 passent toujours. Projets des parcours navigateur supprimés en fin de test.

# Vérifications — 0.80.51

- Séparation explicite des médias d’aperçu et des médias de style à l’export. La collecte parcourt uniquement les références du projet fourni ; aucune collecte de la médiathèque globale ni des autres projets. Les fonds, décorations, puces et séparateurs actifs sont conservés, y compris dans les variantes hors grille. La miniature du thème explicitement choisie conserve son emplacement screenshot.png/jpg.
- 40 contrôles dans tests/image-export-scope.php avec deux projets réellement enregistrés et onze médias distincts : fichiers exacts, isolation A/B/A, absence des illustrations et des médias non utilisés, originaux plutôt que miniatures WordPress, déduplication d’un média partagé, états de survol, styles hors grille, retrait des usages et modes Image désactivés. Une image d’aperçu réutilisée explicitement dans un style est exportée pour ce style. Les deux vrais ZIP sont ouverts et leur inventaire est contrôlé. Projets, médias et compte de test nettoyés en fin de parcours.
- Les illustrations de charte restent disponibles dans les aperçus des quatre chartes, sans copie dans le thème. Aucun HTML d’export ne contient leur base64, une URL de médiathèque source ou une référence vers un fichier de charte absent. Une ancienne image de démonstration manquante ne bloque plus l’export.
- La composition Image et texte et le modèle Typographie utilisent le balisage vide canonique de core/image, sans URL source. WordPress/Gutenberg 7.1.5 valide les deux blocs et leur sérialisation ; la composition complète ne contient aucun bloc invalide. La composition automatique Image de charte est retirée, les neuf compositions courantes sont reconnues par WordPress.
- Chromium : illustration toujours présente dans l’aperçu du Studio ; aide Aperçu uniquement sur le composant Image, sans indication contradictoire d’export. Téléchargement réel via le bouton Exporter, archive ouverte et vérifiée sans fichier d’illustration ni binaire intégré au HTML. Aucun appel IA, aucune erreur JavaScript. Projet et brouillon Gutenberg de test supprimés ; capture interne examinée.
- 647 contrôles PHP réussis : isolation des images 40, images 45, contextes 48, compositions/animations 26, page exemple/sélection 200, arrière-plan 26, CSS additionnel 28, ressources/sécurité 30, commandes 26 et intégration 178. Deux anciennes attentes de feuilles CSS séparées ont été mises à jour dans le test de ressources pour le CSS additionnel natif déjà utilisé depuis 0.80.47. Tests JavaScript des commandes, inspecteur, styles et couleurs générales réussis. Syntaxe : 107 fichiers PHP et 26 scripts d’assets JavaScript.
- Aucun changement du format enregistré des projets ou des styles natifs. Les références de médias continuent de venir des choix de l’utilisateur. Le thème exporté reste autonome et utilise des chemins locaux pour les images de style réellement nécessaires.

# Vérifications — 0.80.50

- Nouveau champ ouvert dans Élément, après le choix du style et avant la partie/l’état. Présence unique, bouton d’application et touche Entrée, réglages manuels conservés. L’historique Annuler/Rétablir existant reçoit une étape par commande ; aucun bouton d’annulation ajouté.
- Tests du parseur : commandes combinées, parties françaises/anglaises, états, couleurs nommées du nuancier, références, hex abrégés et alpha, polices disponibles, longueurs, padding/margin, reset explicite et refus d’une reconnaissance partielle. Les commandes exactes n’appellent pas le fournisseur IA.
- 26 contrôles PHP dédiés : H3 à 33 px dans le champ de référence, rang détaché et adaptation conservée ; export fluide natif et italique ; placeholder distinct, exporté dans le CSS additionnel ; bordures du formulaire et du bouton partagé sans changement d’épaisseur/rayon/style ; groupes sans bordure préservés ; variante d’onglets et état actif isolés ; suppression d’une valeur locale. Cibles, états, propriétés, polices et couleurs inconnus refusés. Le fournisseur SDK simulé reçoit uniquement le contexte du composant et les tokens disponibles. Les modifications globales hors enveloppe sont refusées. Session autorisée obligatoire.
- Parcours WordPress 7.1.5 / Chromium dans tests/commands-ui.cjs : champs, aperçu et sauvegarde synchronisés ; une seule annulation restaure l’ensemble de la commande, Rétablir la réapplique et deux commandes restent deux étapes. Raffinement manuel après commande, formulaire/placeholder/bordure/bouton, onglet actif dans une variante, réponse IA simulée appliquée directement. Réponse retardée après changement de sélection ou de champ manuel écartée. Aucune erreur JavaScript ; captures internes examinées. Aucun appel IA payant.
- Régression complète de l’interface dans tests/ui-coherence.cjs : regroupement responsive, coefficients, stabilité verticale à 170 px avant/après modification et sauvegarde, couleur du fond unique, ouverture du nuancier, H3 fluide, variantes, retrait d’exemple et suppression de style. Aucun débordement aux largeurs testées. Projets de test supprimés.
- 631 contrôles PHP réussis : commandes 26, chat 75, variantes 16, parties 23, styles de blocs 25, rythme 17, couleurs générales 39, adaptation 52, paramètres IA 117, fluidité WordPress 36, CSS additionnel 28, intégration 177. Tests JavaScript des commandes, adaptation, styles, exemples, couleurs générales, fluidité, inspecteur et chat réussis. Syntaxe : 106 fichiers PHP et 26 scripts d’assets JavaScript.
- Réutilisation du validateur et de l’adaptateur natif existants. Aucun nouveau format de projet, dépendance de thème, mécanisme d’annulation ou changement des valeurs responsive par défaut. Les demandes libres passent par le fournisseur déjà configuré ; leur qualité avec un fournisseur réel reste liée au modèle utilisé. Pas de sauvegarde, installation ou activation automatique du thème.

# Vérifications — 0.80.49

- WordPress 7.1.5 / Chromium, projet de test isolé : fluidité, suivi du rythme, liaison contenu/textes, bornes et coefficients dans Général → Mise en page. Aucune commande responsive dans l’onglet Typographie ; ses cinq tailles Gutenberg sont conservées sous Échelle et hiérarchie.
- Projet initial à 117,5 %, bornes 360–2400 px : navigation sans changement de données, coefficients liés saisis une seule fois, déliaison et modification indépendante du contenu, reliaison, désactivation/réactivation de la fluidité WordPress, sauvegarde et rechargement vérifiés. Aucune modification des défauts 400–2000 px / 112,5 %.
- Géométrie mesurée : départ de la zone de travail à 170 px avant modification, 170 px après modification et 170 px après sauvegarde. Notifications hors du flux, statut et export dans l’en-tête. Aucune bande d’aide conditionnelle ne déplace la grille.
- H3 en mode fluide : référence personnalisée 33 px, aperçu mesuré 34,3475 px et aide affichée 34,35 px ; taille et adaptation conservées. Les mesures effectives ne sont jamais écrites dans la référence. Libellé de l’interligne corrigé pour désigner sa valeur de référence.
- Variantes d’onglets : alignement centré, retour à la ligne désactivé, intervalle de barre 2 unités et barre/panneaux 3 unités. Valeurs sauvegardées uniquement sur la variante ; style par défaut inchangé. Accordéons : intervalles conteneur 2 unités / élément 1 unité, sauvegarde valide. La copie de l’état ouvert n’ajoute plus l’indicateur réservé aux onglets.
- Couleurs : entrée dans la vue ouvre Général, palette et attributions, sans sélecteur ouvert. Clic sur une surface colorée sans ouverture de palette, clic sur une vraie pastille avec ouverture. Couleur de fond présente une seule fois dans Arrière-plan du site ; choix Accent 2 puis champ vide/null sauvegardés.
- Retrait d’un exemple de titre puis d’onglets : définitions de styles conservées. Suppression d’un style d’accordéon : définition supprimée et exemples revenus au style par défaut. Aucun débordement horizontal constaté à 1024 et 768 px ; aucune erreur JavaScript sur le parcours. Captures internes examinées.
- Régressions PHP : 530 contrôles réussis — variantes composées 16, parties 23, styles de blocs 25, rythme des composants 17, styles généraux 39, adaptation 52, paramètres IA 117, tailles WordPress 36, CSS additionnel 28, intégration 177. Assertions anciennes d’héritage des polices corrigées pour accepter les propriétés laissées naturellement au parent. Tests JavaScript d’adaptation, styles, exemples, couleurs, fluidité WordPress et inspecteur réussis. Syntaxe de 104 fichiers PHP et 25 scripts JavaScript vérifiée.
- Audit de six configurations existantes : données de projet et theme.json exporté, CSS compris, strictement identiques à 0.80.48. Les nouveaux réglages de variantes sont couverts séparément jusqu’à leur export natif et leurs sélecteurs CSS. Format de projet et schémas IA inchangés ; aucun appel IA payant ni modification d’un site externe ou du thème actif.
- Régression reproductible dans tests/ui-coherence.cjs : requiert une installation WordPress jetable, Playwright et MTS_QA_URL / MTS_QA_USER / MTS_QA_PASSWORD. Exécutable et arguments Chromium optionnels via MTS_QA_BROWSER / MTS_QA_BROWSER_ARGS. Le projet temporaire est supprimé en fin de parcours.

# Vérifications — 0.80.48

- Interface WordPress 7.1.5 / Chromium : ordre des panneaux Général, options secondaires repliées, réglages de fluidité regroupés et option WordPress masquée au départ. Modification de la borne à 2400 px et du plafond à 125 %, sauvegarde/rechargement et désactivation/réactivation de l’option vérifiées.
- Lien depuis Mise en page : ouvre l’onglet Typographie et les deux panneaux concernés, y compris si le parent était fermé. L’aperçu de mise en page est limité à Général. Navigation clavier Fin corrigée vers le quatrième onglet.
- H3 : saisie directe de 33 px en Tous les textes fluides, référence personnalisée conservée et fluidité maintenue. Boutons P/H1–H6 déplacés près du titre, dimensions et bordures stables après changement de niveau ; absence en vue Couleurs maintenue.
- Variante de titre : création et exemple supplémentaire conservés. Onglets : style avant partie, création depuis le panneau englobant toutes les parties, nouvel exemple sélectionné et retour à Normal lors du changement de style. Parcours des parties d’accordéon, formulaire, tableau, image, navigation et pagination ; inspecteur sans débordement à 1100 px. Aucune erreur JavaScript pendant le parcours.
- Pastilles : couleur effective visible avec champ vide, application explicite puis effacement et sauvegarde à null ; aucune matérialisation automatique d’une couleur locale. Tests unitaires des noms, valeurs vides et alpha réussis. Captures de contrôle examinées.
- Audit avant/après : projets et theme.json natifs strictement identiques hors CSS complémentaire. Comparaison de rendu sur six configurations (définition historique, quatre chartes, projet personnalisé), trois largeurs 400/1200/2400 px et états normal/actif/survol ; couleurs, typographie, dimensions, espacements, bordures, listes, héritage de groupe, valeurs locales, champs et placeholders identiques. Seuls les effets de liste répétés et leur règle de marqueur adjacente sont simplifiés à la source.

- Régressions PHP réussies : design, parties de composants (23), rythme des composants (17), formulaires (35), styles généraux (39), adaptation (52), paramètres IA (117), tailles WordPress fluides (36), parties de modèle (28), CSS additionnel (28) et intégration. Tests JavaScript d’adaptation, styles, exemples de texte, niveaux de titres, hiérarchie, historique, couleurs générales, fluidité WordPress et inspecteur réussis. Syntaxe des 103 fichiers PHP et 25 scripts JavaScript vérifiée.
- Éditeur de site réel : CSS généré présent dans CSS additionnel ; édition/sauvegarde d’une règle puis rendu modifié sur le site vérifiés et données de test restaurées. Champs, placeholder indépendant, défilement fluide/réduction des animations vérifiés avec le thème exporté.
- Aucun appel IA payant, changement de format de projet, modification d’un site externe ou changement persistant du thème actif.

# Vérifications — 0.80.47

- Export natif dans theme.json/styles.css, sections nommées et règles exactes dédupliquées ; enqueues et feuilles séparées supprimés. Propriétés structurées natives conservées. Les sélecteurs d’état des champs gardent leur priorité sur le style normal natif.
- Placeholder indépendant : absence de règle par défaut, aucune opacité forcée lors d’une couleur explicitement choisie, aides séparées. Défilement fluide optionnel, activé par défaut, soumis à prefers-reduced-motion:no-preference. Paramètres exposés aux IA.
- Rendu WordPress 7.1.5 et Chromium : couleurs, padding, rayon et placeholder distinct des aides ; lecture seule après transition ; smooth scroll réel et arrêt si réduction des animations. Aucun chargement des quatre anciennes feuilles CSS.
- Éditeur de site réel : base présente dans le champ CSS additionnel, édition du champ, sauvegarde WordPress puis effet visible sur le site (rayon local de 19 px). Restauration des seules données de test. Capture du champ examinée, aucune erreur JavaScript.
- Images décoratives inline : référence portable file:./assets/images dans le ZIP, résolution à l’exécution par le thème vers le site de destination. Source locale et binaire conservés, sans URL de la médiathèque source.
- Contrôles PHP : CSS natif et images portables, formulaires (35), couleurs générales (39), images (45), navigation/pagination (27), adaptation (52), compositions/animations (27), paramètres IA (117), chat (75), Abilities (36), tailles fluides (36), parties de modèle (28) et intégration. Vérification Chromium indépendante de la fusion native core/thème/utilisateur : héritage des groupes, styles locaux et variantes utilisateur prioritaires. Tests JavaScript des rôles, typos fluides et inspecteur réussis. Syntaxe PHP/JavaScript vérifiée.
- Limite documentée : le CSS utilisateur existant est prioritaire sur la base du thème ; aucune migration automatique ni écriture de ces données n’est exportée. Aucun appel IA payant ni changement persistant du thème actif.

# Vérifications — 0.80.46

- Deux fichiers HTML natifs dans parts/, métadonnées et zones dans theme.json. Les quatre modèles exportés appellent en-tête / main / pied de page ; suppression du titre de site dupliqué dans leur contenu. Pas de wrapper header/footer imbriqué et pas de H1 ajouté par le titre de site.
- En-tête : logo natif, titre natif et navigation avec liste des pages, sans identifiant de menu ni marque de démonstration. Pied de page : titre et slogan. Largeurs et espacements hérités du thème ; aucune nouvelle dépendance ou feuille de style spécifique.
- 28 contrôles PHP dédiés : structure, archives, reconnaissance par WordPress, libellés et zones, rendu sémantique et priorité d’une personnalisation enregistrée par l’éditeur. Régressions d’intégration, 27 compositions/animations et 36 tailles fluides réussies. Syntaxe des 102 fichiers PHP vérifiée.
- Chromium / WordPress 7.1.5 : rendu du thème réellement exporté à 1 440 et 375 px, un seul header/main/footer, navigation mobile opérationnelle, aucun débordement horizontal. Validation native des blocs des parties et du modèle Page. En-tête ouvert comme wp_template_part dans l’éditeur de site, avec le titre En-tête et des blocs valides. Captures examinées, aucune erreur JavaScript. Aucun changement persistant du thème actif.

# Vérifications — 0.80.45

- Nouveau booléen adaptation.forceWordPressTypography : défaut activé, migration à la lecture, validation stricte, sauvegarde/rechargement du toggle Typographie, contrôle via Abilities/chat, préservation lors des changements de profil. Les projets en tailles constantes restent inchangés.
- Export conditionnel de deux fichiers autonomes : inc/fluid-typography.php et assets/editor-fluid-typography.js. Configuration dans theme.json, chargement par functions.php ; aucun script de cette fonction côté visiteurs. Aucune dépendance à MTS_Project ou au plugin dans le thème.
- Interpolation identique à celle du Studio, référence rem à 16 px ; px/rem, mode tous/titres seuls, arrêt aux bornes, pourcentages personnalisés, valeurs vides, formules préexistantes et Fit text. Lecture des préréglages WordPress par origine, priorité custom sur theme/default. Valeurs enregistrées conservées ; parent/enfant traités séparément.
- Navigateur WordPress 7.1.5 avec thèmes réellement exportés et sans activation persistante : 320, 400, 1 200, 2 000 et 2 500 px. Paragraphe et bouton 14 px : 14 / 14 / 14,875 / 15,75 / 15,75 px. Titre 28 px, préréglage utilisateur 30 px et préréglage du thème également vérifiés ; clamp explicite conservé.
- Gutenberg réel : blocs natifs valides, tailles calculées selon la largeur de l’iframe, redimensionnement, saisie actualisée, suppression de la valeur locale, bouton, préréglage ajouté dans les styles WordPress, références et contenu sérialisé non réécrits. Modes Titres et fonction désactivée vérifiés sur site et éditeur. Toggle désactivé puis sauvegardé/rechargé, réactivé et sauvegardé. Captures examinées ; aucune erreur JavaScript.
- 392 contrôles PHP réussis : 36 tailles WordPress, 52 adaptation, 36 Abilities, 11 REST, 75 chat, 28 création IA, 117 schémas de paramètres et 37 fragments natifs. Tests JavaScript de conversion et d’adaptation réussis. Syntaxe des 101 fichiers PHP et 25 scripts JavaScript vérifiée. Aucun appel IA payant.

# Vérifications — 0.80.44

- Nuancier unique directement sous Couleurs et ombres, sans titres principale/secondaire. Une seule entrée éditable par couleur ; ajout puis attributions puis ombres. Couleurs et usages existants conservés.
- Listes d’attribution avec pastilles dans la valeur sélectionnée et les options ; état vide conservé. Clavier : ouverture, flèches, début/fin, sélection et Échap. Dimensions vérifiées (champ 36 px, pastille 14 px), couleurs calculées présentes. Captures du nuancier, des attributions et du menu ouvertes examinées.
- WordPress 7.1.5 / Chromium : unicité des couleurs, ordre des panneaux, quatorze attributions, sélection/effacement, ajout indépendant, sauvegarde/rechargement, absence d’erreur JavaScript. Image/dégradé toujours accessibles ; fond dans les attributions.
- Audit des paramètres persistants et propriétés de styles, schémas détaillés des collections, effets, dimensions, polices, couleurs, options Gutenberg et métadonnées. Nouvelle Ability get-parameter-schema testée par l’API native et REST avec les mêmes permissions. Paramètres temporaires d’interface et accès fournisseur exclus du contrat de conception.
- Chat : schéma brut partagé, valeurs courantes nécessaires pour conserver les collections, un seul schéma de styles partagé, unités explicites et médias connus. Modèle de validation commun inchangé. Fusion ciblée des sélections de texte par indice sans effacer les autres attributions. Aucun appel IA payant.
- 343 contrôles PHP réussis : 117 schémas/paramètres (dont toutes les chartes), 36 Abilities, 11 REST, 75 chat, 28 création de styles, 37 fragments natifs et 39 styles généraux. Contrôles JavaScript des rôles de couleur réussis ; syntaxe des 99 fichiers PHP et 24 scripts JavaScript valide. Aucune activation de thème.

# Vérifications — 0.80.43

- Réorganisation de présentation uniquement : une édition par couleur, cinq couleurs principales, couleurs fonctionnelles/personnalisées séparées, listes d’attributions sans sélecteur de couleur dupliqué et repliées par défaut. Fond du site déplacé dans les attributions. Aucun changement des générateurs ni du modèle.
- Navigateur WordPress réel : absence de Styles par défaut et de boutons de couleur dupliqués dans Général, cinq références principales, chaque référence présente une seule fois ; quatorze listes dans les attributions ; valeur vide conservée. Image de fond toujours accessible, couleur retirée du panneau d’arrière-plan.
- Ajout d’une couleur supplémentaire sans modifier les attributions, affectation au texte, sauvegarde/rechargement du texte, du fond du site et du champ Titres vide. Autres réglages d’arrière-plan conservés. Aucun message d’erreur JavaScript. Captures examinées.
- Syntaxe JavaScript vérifiée ; tests purs des rôles de couleur réussis. Fichiers de modèle et d’export identiques à la 0.80.42.

# Vérifications — 0.80.42

- Nouveau modèle globalStyles validé : texte, titres, liens/survol, boutons, surfaces, fonds de champs/panneaux, bordures, focus et états fonctionnels. Références au nuancier, hex avec alpha et valeurs vides. Contrats IA/Abilities actualisés ; couleur native de racine traduite vers le réglage général.
- Couleur de texte native à la racine pour tous les projets, avec ou sans charte. Titres et textes sans exception suivent leur parent. Paragraphes : suppression des répétitions typographiques identiques à la racine. Rôles non héritables appliqués aux seuls composants concernés, également exportés comme variables personnalisées.
- Migration des anciennes affectations automatiques correspondant à la charte ; couleurs personnalisées différentes et variantes conservées. Le fond Base des anciens projets reste explicite ; effacer un nouveau fond retire réellement sa couleur. Signature/annulation de charte prennent en compte les réglages généraux.
- Champs de couleur vides sans libellé de remplacement. Légendes et démonstrations du nuancier utilisent les réglages effectifs. Effacer une couleur locale ne copie pas une valeur calculée dans le projet. Focus personnalisé du bouton parent conservé par les variantes.
- 39 contrôles PHP des nouveaux réglages : formats/refus, migration, persistance, rôles, couleurs locales, champs vides, export, palette optionnelle supprimée, focus et schémas partagés. Tests JavaScript des rôles, historique, textes, rythme, adaptation, chartes et inspecteur.
- WordPress 7.1.5 : rendu Chromium des CSS autonomes avec fusion native core/theme/custom, sans activation du thème. Couleur générale appliquée aux nouveaux paragraphes, titres et listes ; groupe parent blanc et typographie propre respectés ; couleur locale prioritaire ; choix utilisateur globaux de texte/titres/liens/boutons prioritaires ; style supplémentaire de bouton enregistré dans WordPress et choisi via classe is-style-editor-custom prioritaire.
- Interface réelle : choix de couleur générale, sélection/effacement de la couleur des titres, sauvegarde/rechargement, vue Couleurs et légendes dynamiques, sélection/effacement d’une couleur locale H3 puis retour à la couleur parent. Création et affectation atomiques d’une nouvelle couleur depuis le champ général vérifiées. Aucun message d’erreur JavaScript.
- Régressions ciblées : fragments theme/studio, chartes, images/tableaux/focus, arrière-plans, création IA, Abilities, chat, images et listes UL/OL. Syntaxe des 97 fichiers PHP et des 24 scripts JavaScript vérifiée. Aucun appel IA payant.

# Vérifications — 0.80.40

- Lien × Supprimer dans le libellé des composants de design.canvas uniquement ; aucun lien sur les composants fixes. Même apparence que la suppression des exemples de texte.
- Message iframe contrôlé par la source et le canal existants, ID limité aux exemples présents. Suppression ciblée de canvas et nettoyage de la sélection/vue temporaire ; définitions de styles conservées ; aperçu IA reste protégé.
- Navigateur : ajout/suppression de Bouton, Onglets et Image et figure, longueur de canvas rétablie et styles conservés à chaque fois ; séparateur fixe sans lien, Annuler rétablit le dernier exemple. Aucune erreur JavaScript. Syntaxe app.js/preview.js valide.

# Vérifications — 0.80.39

- Contrat studio.createStyles partagé chat/Abilities : types autorisés, définitions ajoutées avant les propriétés et états, sans remplacement des listes existantes. Références heading--slug et parties tabs/accordion prises en charge.
- 28 contrôles : bouton Dashed créé avec bordure 1 px, couleur liée Accent 1 et survol noir ; familles restantes, titres par niveau, UL/OL, parties composées, exemples, export/registre natif, sauvegarde, refus des doublons, limites, états et polices indisponibles. Chemin réel du SDK WordPress exécuté avec fournisseur local déterministe, sans appel payant.
- Navigateur : création via chat simulé avec validation PHP réelle, aperçu du bouton Dashed (blanc/bordure dashed 1 px), application et survol (texte/bordure noirs, fond blanc), sélection du nouveau bouton ; création d’un style H3, aperçu Typographie et sélection Display après application. Aucune erreur JavaScript.
- Régressions : 37 fragments theme/studio, 35 Abilities et 75 chat ; syntaxe PHP/JS.

# Vérifications — 0.80.38

- Cause du readonly : le champ de taille du texte natif était volontairement verrouillé tant que scaleLinked était vrai ; ce lien est distinct de l’adaptation fluide. L’accès passait par un choix explicite Taille personnalisée.
- Correction : saisie directe permise pour P et H1–H6 ; mise à jour atomique de la référence et de scaleLinked=false, rang conservé pour rétablissement, adaptation et autres éléments préservés. Les overrides de taille natifs hérités d’anciens projets sont retirés quand la référence est éditée.
- Navigateur : profil Lecture fluide/tout fluide, H3 lié au rang 2 puis saisie directe 31,5 px, menu passé à Taille personnalisée, autres éléments/adaptation inchangés. Rendu calculé 31,5 px à 375 px et 35,2406 px à 1920 px ; sélection d’un rang rétablit la liaison ; champs de tous les autres textes accessibles ; aucune erreur JS.
- Projet issu du navigateur revalidé : sauvegarde/relecture et export theme.json conservent H3 personnalisé à 1,96875 rem multiplié par l’unité fluide. Syntaxe JS vérifiée.

# Vérifications — 0.80.37

- Nouveau panneau Général : couleur avec valeur héritée Base et référence au nuancier, image locale, taille/position/répétition/défilement, GradientPicker natif linéaire/radial avec transparence. Suppression distincte de l’image ou du dégradé, sans bouton Effacer de gradient en double.
- Persistance siteBackground, migration des anciens projets, validation bornée des dégradés et valeurs, média dans le pipeline commun et ses budgets. Suppression d’une couleur ou changement de charte préserve l’apparence des références disparues.
- Export natif : styles.color.background, color.gradient seul ou background.gradient avec image ; styles.background.backgroundImage.url file:./assets/images/…, sans ID ou URL de la médiathèque source. Image + dégradé déclare WP 7.1 et son schéma. Aucun script supplémentaire.
- Contrat des assistants mis à jour ; couleurs de fond natives acceptées, aucune invention d’image autorisée dans le chat.
- 26 contrôles de fond, 37 de fragments, 45 d’images, 35 Abilities et 75 du chat réussis. Navigateur : sélection de couleur/média native, couches réelles dans l’iframe, placement et retrait, sans erreur JS. Capture inspectée.
- Thème exporté rendu par WP_Theme_JSON et resolve_theme_file_uris : gradient + image locale accessibles en HTTP, couleur, taille, position, répétition et défilement vérifiés sans CSS du Studio et sans changement du thème actif.

# Vérifications — 0.80.36

- Sélecteur UL/OL déplacé à côté du titre Liste ; suppression de la rangée supérieure. Boutons de 34 × 26 px avec bordure constante, focus accessible et état actif.
- Navigateur : alignement sur le titre, dimensions inchangées lors du basculement, sélection OL fonctionnelle, aucune erreur JavaScript. Capture inspectée. Changement de présentation uniquement.

# Vérifications — 0.80.35

- Types UL et OL sélectionnables dans le panneau Élément ; styles, variantes et marqueurs indépendants, OL ajouté aux exemples fixes de Typographie. Variantes OL typées dans listStyles, anciens projets et variantes UL préservés.
- CSS : puces/illustrations et CSS avancé UL confinés à ul ; styles OL confinés à ol. Les valeurs partagées core/list de theme.json ne sont plus utilisées pour diffuser les réglages du composant. Le rythme reste distinct pour chaque type. Une OL par défaut ne force aucun marqueur, afin de préserver ses formats natifs.
- Validation : séparation des cibles et exemples, conservation des variantes au changement de charte, limite de 16 variantes par type ; styles OL sans image. Les assistants découvrent la cible ordered-list.
- 14 contrôles des listes, 24 de démonstration/atelier, 45 d’images, 37 de fragments natifs, 35 Abilities et 75 du chat réussis.
- Navigateur Studio : UL/OL, marqueurs indépendants, style OL ajouté en bas, choix de styles filtré par type, absence d’erreurs. Gutenberg : nouvelle feuille exportée isolée des anciens styles du thème de test, passage UL → OL → UL, numérotation décimale et alphabétique, départ 3, ordre inversé, variante romaine et sérialisation des blocs valides. Aucun changement du thème actif.

# Vérifications — 0.80.34

- Compositions natives exportées : introduction, services, appel à l’action, témoignage, offres, coordonnées, FAQ, onglets, image et image/texte conditionnelles à l’image de charte. Noms et slugs propres au thème ; aucun ajout automatique aux pages. Les patterns nécessitant des blocs absents sont retirés de l’inserteur.
- Deux options persistées indépendantes, désactivées par défaut : CSS et JavaScript. Même source dans l’aperçu et l’export ; script autonome chargé en pied de page uniquement si activé. Le thème installé utilise le même export.
- Script : observe la visibilité native sans remplacer les contrôleurs ; entrée animée, copie visuelle inerte et temporaire à la fermeture, navigation clavier native, clics rapides, nettoyage et réduction des mouvements. Les transitions ne touchent pas les dimensions de mise en page.
- 27 contrôles PHP : validation, reprise des anciens projets, persistance, export ZIP, indépendance, détection par WP_Theme, présence des fichiers et aperçu. 35 contrôles Abilities et 75 contrôles du chat réussis. Syntaxes JS/PHP et functions.php du thème vérifiées.
- Navigateur : les dix compositions sont analysées sans bloc invalide par Gutenberg. Test du thème autonome avec les interactions natives réelles : accordéon ouvrir/fermer, onglets, flèches + Entrée, six clics rapides, aucun contenu bloqué ; réduction des mouvements sans animation. Options du Studio activées puis désactivées avec vérification de l’iframe réelle. Aucune erreur JavaScript. Aucun changement du thème actif pendant les tests.

# Vérifications — 0.80.33

- Polices IA : choix globaux limités aux identifiants du catalogue disponible ; headingFont autorise inherit, defaultFont ne l’autorise pas. Les deux valeurs courantes sont désormais explicites dans le contexte Studio.
- Adaptateur natif : conversion des noms de familles, libellés exacts du catalogue et références WordPress disponibles vers les identifiants stockés, avant validation. Aucune installation/téléchargement ni substitution arbitraire de police inconnue.
- 25 contrôles : identifiants/noms/libellés/références, héritage, override individuel préservé, persistance, export racine et H1–H6, présence des fichiers de police référencés, refus ciblé des familles inconnues. 37 contrôles de fragments et 75 contrôles du chat simulé réussis. Aucun appel réel au modèle Google.

# Vérifications — 0.80.32

- Seconde erreur IA : le contrat transmis ne comportait pas de schéma explicite de theme.settings. Ajout du schéma des réglages réellement importables, avec propriétés supplémentaires interdites ; consignes précisant les chemins des polices et distinguant valeurs éditables et options de prise en charge WordPress.
- Les refus citent désormais le champ précis pour settings, settings.color et settings.layout, avec le chemin approprié pour modifier les polices/dimensions. Le contenu exact de la réponse utilisateur refusée n’est pas disponible.
- 16 contrôles de contrat : rejet cohérent des champs non pris en charge, chemins précis, demande moderne/chaleureuse, palette et police appliquées, persistance et export. 37 contrôles de fragments natifs et 75 contrôles du chat réussis. Fournisseurs locaux simulés, aucun appel Gemini facturé.

# Vérifications — 0.80.31

- Audit de l’adaptateur IA après les ajouts récents. Schémas des enums rythme/adaptation et bornes des profils explicités ; consignes différenciant adaptation fluide et rythme recommandé/personnalisé, sans remplacement arbitraire d’une valeur invalide ni nouvel appel payant automatique.
- Adaptateur natif : rayon uniforme ou rayons indépendants, mise à jour partielle, effacement, limites, snapshot et export. Les autres angles sont conservés ; un rayon uniforme remplace les overrides précédents.
- Contexte : listes, code, légendes, séparateurs, images et tableaux reconnus ; catalogue général enrichi des parties de composants ; style personnalisé sélectionné fourni au modèle ; alpha documenté.
- 24 contrôles de compatibilité, 37 contrôles de fragments natifs, 75 contrôles du chat avec fournisseurs locaux simulés, 35 contrôles Abilities et tests JavaScript du chat réussis. Syntaxe PHP vérifiée. Aucun appel réel à Gemini ni validation de son comportement stochastique.

# Vérifications — 0.80.30

- Notices d’adaptation retirées des réglages de l’élément et du panneau Typography ; le réglage global et le calcul des tailles restent identiques.
- Texte de décompte des exemples retiré sous Supprimer ce style.
- Navigateur : création et suppression du style Display, absence des notices et du décompte, maintien du rang dans l’échelle, aucune erreur JavaScript.

# Vérifications — 0.80.29

- Interface commune compacte : Style + select sur une ligne, ajout et suppression conditionnelle en dessous, sans panneau repliable ni chemin redondant.
- Navigateur : titres, paragraphe, liste, bouton, séparateur, onglets et accordéon : sélection, création et suppression réussies, sans double bouton Supprimer ni erreur JavaScript. Styles composés toujours avant le choix de partie. Capture inspectée.
- Styles par défaut et styles natifs protégés restent non supprimables. Aucune modification du format de stockage ni de l’export.

# Vérifications — 0.80.28

- Border : style et couleur côte à côte ; quatre rayons d’angle en px avec liaison indépendante des épaisseurs.
- Navigateur : alignement, modification liée des quatre angles, modification déliée d’un angle et absence d’erreurs JavaScript vérifiés.
- 14 contrôles de validation, persistance, export natif, CSS, compatibilité des anciens rayons et rejet des valeurs invalides ; 23 contrôles des parties de composants et 52 contrôles des effets réussis.

# Vérifications — 0.80.27

- Navigateur : quatre vues, bouton mesuré à 142,203125 × 36 px, bordure 1 px, line-height 20 px, texte 13 px/600 et padding 0 12 px. Barre mesurée à 53 px dans chaque vue.
- Ouverture/fermeture, focus et désactivation : dimensions identiques avant/après, aucune erreur JavaScript. Boutons natifs de menu et secondaires unifiés sans changement de comportement.
- CSS uniquement ; projet et export inchangés.

# Vérifications — 0.80.26

- Navigateur : sélection d’un titre dans Couleurs, groupe Élément à modifier absent et réglages du texte présents. Retour à Typographie, sélecteur de nouveau visible. Aucune erreur JavaScript.
- Syntaxe app.js validée ; présentation conditionnelle uniquement.

# Vérifications — 0.80.25

- Navigateur : italique appliqué puis désactivé dans le rendu réel ; casse exclusive, second clic désactivant la capitalisation ; souligné et barré combinables, retrait indépendant ; ancien select absent. Aucune erreur JavaScript ; capture inspectée.
- 21 contrôles de typographie : validation, persistance, propriétés natives fontStyle/textTransform/textDecoration, propagation aux textes de panneaux et citations, export et rejet des valeurs invalides.
- 23 contrôles des parties de composants et 37 contrôles des modifications natives réussis. Test de propriété non prise en charge adapté à fontVariant puisque fontStyle est désormais pris en charge.
- Syntaxes PHP et JavaScript validées.

# Vérifications — 0.80.24

- Navigateur : menu direct avec 11 choix, sans select Type de texte. Ajout direct d’un H2 puis d’une liste, exemples présents dans la grille. Aucune erreur JavaScript.
- Menu WordPress natif, deux groupes de contrôles et icônes ; syntaxe text-examples.js validée. Modèle de projet et export inchangés.

# Vérifications — 0.80.23

- Navigateur : panneau de style au-dessus de Partie à modifier pour onglets et accordéons ; ordre conservé après sélection des panneaux et de la barre.
- Création depuis la partie Panneau : le nouveau style contient tabs, tabs-list, tabs-container, tabs-panels et tabs-panel. Nouveau spécimen sélectionné dans la grille. Aucune erreur JavaScript ; capture inspectée.
- 23 contrôles des parties de composants réussis, dont export des blocs natifs et styles de panneaux. Syntaxes design-ui.js et styles-ui.js validées.
- Les parties sont regroupées après les contrôles globaux de style pour tous les composants composés. En-tête centré sur le composant et son style ; réglages, stockage et export inchangés.

# Vérifications — 0.80.22

- Navigateur : rythme horizontal sans verticales répétées, deux limites de largeur, colonnes réelles présentes. Rythme désactivé avec Structure visible et poignée masquée ; Structure désactivée avec rythme visible.
- Couleurs : grille masquée à la première ouverture ; retour à Typographie avec grille rétablie. Zone ambre d’espacement visible au survol. Redimensionnement à 1200 px avec repères recalculés, déplacement clavier et remise à zéro vérifiés. Aucune erreur JavaScript.
- Surcouches sans interaction avec le contenu ; aucun changement du projet ou du thème exporté. Sélection cyan à 4 %, limites ardoise à 30 %, colonnes à 4 %, contours à 15 %, mesures ambre à 10 %.
- Syntaxes app.js et preview.js validées.

# Vérifications — 0.80.21

- Navigateur : sélection d’un H1, boutons affichant le nom de palette effectif au lieu de color/background ; sélection Accent 1 reflétée dans le bouton. Aucune erreur JavaScript.
- Valeur propre de l’élément distincte de sa valeur d’affichage héritée ; actions Effacer/réinitialiser inchangées. Couleurs libres affichées par leur valeur et transparence nommée. Noms longs tronqués avec infobulle conservée.
- Syntaxe design-ui.js validée. Présentation uniquement, format des projets et export inchangés.

# Vérifications — 0.80.20

- Documentation WordPress vérifiée : Base et Contrast recommandés ; accents numérotés utilisés dans Twenty Twenty-Five, sans norme universelle imposant les autres noms. Slugs existants conservés.
- Navigateur : Base, Contrast, Accent 1 et Accent 2 dans le nuancier ; Texte : Contrast et Lien : Accent 1 dans les exemples ; absence de Texte : Texte et Fond : Surface. Aucune erreur JavaScript.
- Migration des noms automatiques Fond/Texte/Action/Surface/Bordure vérifiée : couleurs, références et noms personnalisés conservés, validation idempotente ; noms et références exportés vérifiés.
- 60 contrôles rôles/opacité et 48 cas du nuancier réussis. Syntaxes PHP et JavaScript validées.

# Vérifications — 0.80.19

- Cause : wrappers de démonstration et règle margin-block:0 !important neutralisant les espacements de la section Autres textes. Rendu en blocs natifs frères dans un flux WordPress, retrait de la neutralisation. Les exemples ajoutés utilisent également les blocs natifs.
- Navigateur : liste, citation et code frères directs ; marge de liste 8 px, intervalles liste/citation et citation/code mesurés à 32 px pour une unité de 8 px. Aucune erreur JavaScript.
- 17 contrôles du rythme des composants, 21 exemples textuels et 23 demo/workshop réussis. Valeurs liées à l’unité, zéro explicite et CSS personnalisé prioritaires, styles natifs exportés vérifiés par la suite existante.
- Syntaxe PHP validée ; réglages de projet et styles exportés inchangés.

# Vérifications — 0.80.18

- Navigateur : création de styles titre, liste et bouton, exemples créés, vue correcte, sélection et défilement vers le nouveau bouton vérifiés. Menu natif groupé, listes absentes du menu Composants et séparateur présent. Aucune erreur JavaScript ; capture inspectée.
- 21 contrôles exemples de texte, 23 demo/workshop et 60 rôles/opacité réussis. Contrôles supplémentaires : ordre mixte H1/liste/H2 conservé après validation ; métadonnées d’ordre invalides rejetées.
- Les IDs existants, styles exportés et instances sauvegardées sont conservés. La nouvelle organisation concerne les aperçus. Les nouveaux styles de texte ne réaffectent pas leur source.
- Grille : grands carreaux de 4 unités bleu-violet (.20), subdivisions horizontales bleu clair (.13). Fonds des blocs et fluidité inchangés.
- Syntaxes PHP et JavaScript validées.

# Vérifications — 0.80.17

- Navigateur : poignée de 16 px de haut, déplacement souris et clavier, rappel du décalage par vue et réinitialisation. Après défilement de 700 px, poignée maintenue dans la zone visible ; clavier et réinitialisation fonctionnels. Aucune erreur JavaScript.
- Transmission des limites visibles de l’aperçu tenant compte de son facteur de réduction ; pas de grille et fluidité inchangés.
- Syntaxes app.js et preview.js validées.

# Vérifications — 0.80.16

- Navigateur : décalage de 3 px au clavier, changement de vue avec décalage indépendant puis restauration, glissement de 25 px, retour à zéro par icône. Aucune erreur JavaScript ; capture inspectée.
- Contrôles visibles uniquement avec la grille. Déplacement du fond de grille uniquement ; contenu et origine de masquage inchangés. État de session séparé du projet et des exports.
- Syntaxes app.js et preview.js validées.

# Vérifications — 0.80.15

- 60 contrôles rôles/opacité : quatre chartes valides, huit couleurs, références des composants, hex alpha conservé après validation et dans theme.json/ZIP, rejet de couleurs malveillantes.
- 36 contrôles chartes, 48 cas du nuancier, 26 styles de boutons, 23 parties de composants et 23 démos réussis. Assertions adaptées à la nouvelle palette et à la couleur héritée des panneaux.
- Navigateur : tableau présent sous le nuancier ; curseur Alpha natif modifié au clavier, couleur #f9fafbf2 reçue dans le projet sans erreur JavaScript. Capture inspectée.
- Les projets existants gardent leurs couleurs et leurs styles explicites ; les nouvelles chartes utilisent les huit rôles. Les exemples fixes ne sont pas exportés.
- Syntaxes PHP et JavaScript validées.

# Vérifications — 0.80.14

- 23 contrôles demo/workshop réussis.
- Navigateur : ajout de H2 après le rythme et le séparateur, défilement vers le texte ; ajout de bouton dans Composants avec défilement. Aucune erreur JavaScript.
- Palette conservant son ajout dans le nuancier. Syntaxes JavaScript validées.

# Vérifications — 0.80.13

- Navigateur : clics sur fonds de cartes, messages et titres sans message palette-select ; sélection de texte conservée. Clic sur pastille déclenchant palette-select. Aucun tabindex ou titre de modification sur les fonds, aucune erreur JavaScript.
- Sélecteur DOM réservé aux boutons du nuancier ; activation clavier native des boutons conservée.
- Syntaxes JavaScript et PHP validées.

# Vérifications — 0.80.12

- 23 contrôles demo/workshop réussis : composition, composants, séparation des aperçus et absence de modification du projet ou des styles exportés. Assertion adaptée au retrait des caractères.
- Navigateur : vue Couleurs conservée et sélectionnable ; Typographie, titres isolés et rythme visibles ; caractères absents ; formulaire de la page complète conservé. Aucune erreur JavaScript, capture inspectée.
- Syntaxes JavaScript et PHP validées.

# Vérifications — 0.80.11

- Navigateur : titre et actions en première ligne, retour et état de sauvegarde en seconde. Capture inspectée.
- Cause du vide identifiée dans l’aperçu : padding du conteneur main et marge de flux après la comparaison masquée. Neutralisation ciblée à la page complète ; début de son en-tête mesuré à 0 px dans l’iframe. Grille démarrant à 0 px et couvrant la navigation. Les autres vues et le CSS exporté restent inchangés.
- Syntaxe app.js et preview.js validée.

# Vérifications — 0.80.10

- Navigateur : retour au-dessus du titre, modification du nom par icône puis annuler/rétablir fonctionnels ; actions conservées à droite et identité du plugin en pied de page.
- Neuf options de prévisualisation sélectionnées : automatique, 375, 430, 768, 1024, 1366, 1440, 1920 et 2560 px. Champ de largeur personnalisée retiré, bouton Adapter fonctionnel, aperçu chargé et capture inspectée.
- Opacité des lignes verticales/horizontales portée à .09/.14 ; teintes de fond des blocs .035/.065 inchangées. Syntaxe JavaScript validée, aucune erreur de navigateur.

# Vérifications — 0.80.9

- Alignement titre/date et date à droite mesurés avec vignette, avant et après fermeture de la popup Renommer et du formulaire Informations. Actions sur une ligne indépendante.
- Ordinateur et largeur 390 px, aucun débordement ni erreur JavaScript. Capture inspectée, syntaxe validée. Changement de présentation uniquement.

# Vérifications — 0.80.8

- Navigateur : export ZIP et installation native depuis une carte de projet de test, sans ouverture de l’éditeur. Deuxième installation : confirmation obligatoire, annulation puis remplacement confirmé vérifiés.
- Chaque fichier du ZIP comparé octet par octet avec le thème installé : identiques. Thème actif inchangé ; projet et thème de test supprimés.
- Affichage à 390 px sans débordement, aucune erreur JavaScript ; syntaxe validée. Permissions et protection de remplacement réutilisent les mécanismes existants.

# Vérifications — 0.80.7

- 22 contrôles theme-screenshot, 17 contrôles theme-info et 130 contrôles projects réussis. Image conservée après sauvegarde du design, changement de charte et duplication ; fichier exporté identique à la source ; capture reconnue par WordPress après installation native ; retrait effectif de l’export ; erreur explicite pour image indisponible.
- Navigateur : téléversement réel par la médiathèque, sélection, sauvegarde, rechargement, ouverture du sélecteur de remplacement, retrait et sauvegarde. Vignette de 40 px, hauteur de carte identique avant/après. Capture inspectée ; aucun débordement à 390 px ni erreur JavaScript.

# Vérifications — 0.80.6

- 17 contrôles theme-info réussis : anciens projets, sauvegarde/réouverture, design inchangé, conflit de révision, conservation après sauvegarde du design/changement de charte/duplication, en-tête exporté, rejet des valeurs invalides et prévention d’injection de commentaire/en-tête. Installation native et lecture des champs par WP_Theme vérifiées sur site jetable ; thème de test supprimé. Isolation entre utilisateurs vérifiée.
- 130 contrôles projects réussis.
- Navigateur : saisie, sauvegarde, rechargement, annulation sans sauvegarde et restauration des valeurs initiales. Capture inspectée, affichage à 390 px sans débordement, aucune erreur JavaScript.

# Vérifications — 0.80.5

- Vue projets uniquement : deux colonnes sur ordinateur, une colonne à 390 px ; absence d’en-tête de tableau et de débordement horizontal. Capture inspectée. Aucun changement aux actions ni aux réglages.
- Syntaxe JavaScript validée, aucune erreur JavaScript dans le navigateur.

# Vérifications — 0.80.4

- Navigateur WordPress : création, renommage, ouverture par titre et URL directe, annulation puis confirmation de suppression vérifiés. Titres sous forme de liens natifs, actions discrètes et ajout aligné au titre.
- Réglages : sections visibles sans panneaux repliables ; sauvegarde puis rechargement des réglages IA vérifiés, valeur initiale restaurée. Suite tool-settings : 10 contrôles réussis.
- Présentation inspectée sur ordinateur ; projets et réglages à 390 px sans débordement horizontal. Aucune erreur JavaScript. Syntaxe des fichiers JavaScript modifiés validée.
- Modification de l’interface administrative uniquement : génération des thèmes et données de projet inchangées. Aucun appel réel à un fournisseur IA externe.

# Vérifications — 0.80.3

Audit sur WordPress 7.1.4, PHP et base SQLite de test, sans accès au site de production.

- Défaut reproduit : séparateur de 100 % mesuré à 768 px dans le Studio mais 100 px dans Gutenberg et sur le thème autonome. La règle native `.wp-block-separator:not(.is-style-wide):not(.is-style-dots)` prenait priorité sur le CSS exporté. Correction limitée à la largeur, avec variable propre à chaque variante ; aucun `!important`. Image étirée par défaut, choix explicites contain/repeat conservés.
- Sauvegarde réelle dans le Studio : projet avec 16 composants, image de médiathèque, police Work Sans, palette, variantes titre/paragraphe, effets et états. Modification de la hauteur du séparateur, enregistrement puis rechargement/réouverture : valeur et image conservées. Égalité du projet sauvegardé et rouvert vérifiée côté serveur.
- Installation par le mécanisme du plugin et activation sur le site de test : 18 fichiers installés identiques octet par octet à ceux du ZIP exporté. Plugin désactivé pour les contrôles Gutenberg et site public. Images et polices locales disponibles sans dépendance au plugin.
- Gutenberg : 66 blocs valides, aucune récupération requise. Styles calculés identiques entre éditeur et site pour paragraphe personnalisé, titre personnalisé, bouton, liste, citation, code, champ de formulaire, en-tête du tableau, onglet et accordéon. Valeurs attendues vérifiées (couleur, taille, graisse, rayon). Modification de couleur dans Gutenberg, sauvegarde, rechargement et affichage public : modification conservée et prioritaire sur le thème.
- Séparateurs normal et variante : 100 % dans l’éditeur et sur le site ; variante à 40 % conservée ; hauteur enregistrée de 80 px conservée. Vérification responsive à 375 et 1600 px. Capture du motif inspectée. Onglets et accordéons natifs fonctionnels, couleur du bouton au survol correcte ; aucune ressource du thème manquante ni erreur JavaScript.
- 58 suites PHP/JS de l’audit passent après correction de fixtures anciennes (version de projet, texte de démonstration, contexte React, police locale et compte de test). Vérifications ciblées après correction : images 45, sécurité 30, intégration 170, styles de blocs 25, effets 52, installation 21. L’installation échouée restaure les fichiers précédents ; remplacement préserve les styles Gutenberg (suite installer).
- Portée : site simple sur la version WordPress indiquée. Multisite, autres versions WordPress et appels réels aux fournisseurs IA externes non exercés dans cet audit. Les formulaires d’exemple montrent les styles ; aucun service d’envoi de formulaires n’est fourni. Les contenus de la page de prévisualisation ne constituent pas un constructeur de pages exportées.

# Vérifications — 0.80.2

- Navigateur à 1600 px : page/navigation/footer 1600 px ; introduction/cartes/formulaire 1568 px (grande largeur disponible, marges du projet de 16 px) ; rédaction/tableau/FAQ centrés à 768 px. Titres, Couleurs et Composants tous mesurés à 768 px ; ajout d’un tableau dans Composants vérifié.
- À 768 et 320 px : navigation/footer couvrent la fenêtre ; contenu et grande largeur s’adaptent aux marges intérieures, aucun débordement horizontal. Aucune erreur JS. Capture inspectée ; mesures issues des rectangles réels dans l’iframe.
- Suites landing-page, demo, component-rhythm, text-instances et integration passent. Syntaxe PHP validée. Styles et conteneurs propres à la prévisualisation, réglages du projet et export inchangés.

# Vérifications — 0.80.1

- Quatre chartes : titres, paragraphes, cartes, navigation, tableau, FAQ, légende et libellés de formulaire contextualisés. Réutilisation des quatre images WebP existantes, priorité de l’image personnalisée conservée. Structure commune de 21 instances de texte et 13 composants ; identifiants historiques et indices des textes conservés inchangés, indices supprimés réservés.
- Navigateur : quatre chartes, une seule image, une FAQ, aucun catalogue typographique/marques/statistiques/offres. Image différente pour chaque charte ; sélection texte ouvre Élément sans nuancier. Sélection des parties tableau/citation/image/formulaire et ouverture d’accordéon vérifiées. Aucune erreur JS. Captures des quatre introductions et des cartes/formulaire inspectées.
- Mesures du rythme h2→p / p→p : standard 12/16 px, atelier 16/24 px, classique 12/20 px, éditorial 8/16 px dans la configuration de test. Paragraphes et titres sont des frères directs, sans groupe intermédiaire. Sections avec un seul espacement supérieur issu de la palette, aucun double padding vertical. À 320 px, aucune des quatre chartes ne déborde horizontalement.
- Suites landing-page (194), demo (23), component-rhythm (17), color-demo (48), navigation (27), text-instances (1132), text-examples (21), preview-labels (26), contexts (48), integration (170) et security (30) passent. Export autonome inchangé ; nouvelle composition non exportée.

# Vérifications — 0.80.0

- Nouvelle page : 402 contrôles de blocs enregistrés, identifiants stables, sélection et variantes ciblées, absence de scripts/modales et séparation de l’export. Conservation des 324 identifiants de texte précédents ; les nouveaux commencent à 324.
- Navigateur WordPress : création et modification d’un pré-titre individuel, sélection des parties tableau/citation/image/liste/code/navigation/accordéon/formulaire. Ouverture d’un accordéon au deuxième clic corrigée. Fermeture du nuancier lors d’une sélection dans la page et annulation d’une ouverture différée ; vue Titres préservée. Largeur mobile 320 px sans débordement horizontal, capture inspectée. Aucune erreur JS.
- Formulaire fourni en bloc HTML, sélection des champs/libellés/choix/envoi dans le Studio, soumission neutralisée dans l’aperçu ; aucun service d’envoi ajouté. Les illustrations SVG sont propres à la démonstration. Aucun script de popup ni dépendance supplémentaire.

# Vérifications — 0.79.2

- Navigateur : actions des groupes Espacements/Border alignées verticalement sur leur titre, boutons indépendants du repli sans boutons imbriqués. Aucune flèche de réinitialisation isolée dans une ligne de contenu. Reset ciblé, désactivation conditionnelle, clic panneau fermé conservant son état fermé, touche Entrée panneau ouvert conservant son état ouvert. Capture inspectée, aucune erreur JS.
- Suites inspector et reset-summary passent ; syntaxes panels.js, effects-ui.js et inspector-ui.js validées. Réutilisation du composant WordPress, aucune dépendance ajoutée.

# Vérifications — 0.79.1

- Navigateur : quatre chartes, 28 états initiaux H1–H6/paragraphe désactivés ; modification puis retour exact à la référence, réinitialisation interligne, graisse, padding, icônes par propriété. Boutons élément/rythme de mêmes styles calculés ; captures inspectées. Rythme : modification clavier active, retour manuel désactive, remise à zéro désactive. Hiérarchie désactivée initialement. Aucune erreur JS.
- Nouveau test reset-summary.cjs : référence de charte, restauration ciblée et immuable, autres niveaux/variantes/polices/échelle préservés, détection selon les valeurs plutôt que métadonnées. Suites inspector, rhythm, hierarchy et history passent ; syntaxes JS validées.

# Vérifications — 0.79.0

- Navigateur : 59 libellés de champs vérifiés sur des sélections de texte et composants, mêmes taille 11 px, graisse 600, majuscules et interligne 1,4. Repères Top/Right/Bottom/Left conservés en petit et casse normale. Panneaux Espacements/Bordures/CSS et autres champs inspectés ; aucune erreur JS.
- Capture des panneaux inspectée ; syntaxe effects-ui.js validée. Règle commune CSS et classes de présentation uniquement, aucun changement des valeurs ou calculs.

# Vérifications — 0.78.9

- Navigateur : styles calculés des deux titres Palettes WordPress et Outils de l’éditeur identiques au libellé Typographie (taille, graisse, casse, couleur, interligne). Aucune erreur JS. CSS uniquement.

# Vérifications — 0.78.8

- Navigateur : comparaison des styles calculés avec le libellé Typographie ; Espace entre les blocs et Marges intérieures du site ont exactement les mêmes taille, graisse, casse, couleur et interligne. Capture inspectée ; ordre et accessibilité inchangés, aucune erreur JS. CSS uniquement.

# Vérifications — 0.78.7

- Navigateur : Avancé avant Espacements ; deux libellés avec mêmes police, graisse, casse, couleur et interligne mesurés. Section visible, sélecteur accessible, capture inspectée, aucune erreur JS. Syntaxes adaptation.js et layout-ui.js validées. Organisation et styles UI uniquement, aucun changement de calcul.

# Vérifications — 0.78.6

- Navigateur : Modifier ↗ rétabli, lien externe inchangé ; infobulle WordPress avec classe dédiée, largeur mesurée ≤ 240 px et texte sur plusieurs lignes. Capture inspectée, aucune erreur JS. Syntaxe chat-ui.js validée. CSS uniquement pour le redimensionnement, aucune bibliothèque ajoutée.

# Vérifications — 0.78.5

- Navigateur : modèle et lien Modifier sur la même ligne, accès aux réglages en nouvel onglet conservé ; introduction et log vide masqués ; champ associé à Votre demande ; suggestions disponibles au survol de l’icône info via Tooltip WordPress. Capture inspectée, aucune erreur JS. Syntaxe chat-ui.js validée.

# Vérifications — 0.78.4

- Icône native WordPress dashicons-editor-removeformatting à gauche de Nouveau. Navigateur : rendu inspecté, libellé accessible conservé, icône décorative masquée aux lecteurs d’écran, bouton fonctionnel, aucune erreur JS. Syntaxe chat-ui.js validée.

# Vérifications — 0.78.3

- Libellés visibles et légende accessible du padding renommés : Espacement entre les blocs, Marges intérieures du site. Syntaxe layout-ui.js validée ; modification de texte uniquement, valeurs et comportement inchangés.

# Vérifications — 0.78.2

- Suppression des deux aides demandées dans Typographie. Navigateur : panneau Comment choisir et texte sous police des titres absents ; sélecteurs police/hiérarchie et lien de gestion toujours accessibles. Aucune erreur JS. Syntaxe app.js validée. Modification de contenu UI uniquement.

# Vérifications — 0.78.1

- Navigateur : deux champs de 80 px, même hauteur/police/padding et même style de libellé ; capture inspectée. Sélecteur unique, quatre modes et absence des anciens interrupteurs dans Avancé. Liaison/déliaison, profils, pourcentages et sauvegarde/réouverture passent ; aucune erreur JS.
- Tests adaptation JS, 52 contrôles adaptation PHP et 26 dimensions passent. Syntaxes layout-ui.js et adaptation.js validées. Schéma et calculs inchangés.

# Vérifications — 0.78.0

- Adaptation JS : profils, limites, immutabilité, liaison bidirectionnelle et déliaison conservés. Adaptation PHP : 52 contrôles ; dimensions : 26 ; intégration/export : 170. Tous passent.
- Navigateur : structure Général, liaison unique, champ commun, exemple 720 → 810 px, modification liée, déliaison sans perte, reliaison depuis la typographie, minima synchronisés, deux états partiels des largeurs, désactivation, trois profils, sauvegarde/rechargement/réouverture. Aucune erreur JS ; capture inspectée.
- Syntaxes des quatre fichiers JS modifiés vérifiées. Aucun changement de schéma, de valeurs sauvegardées ou de calculs CSS.

# Vérifications — 0.77.2

- Navigateur : les boutons Ajouter une couleur et Ajouter une ombre ont tous deux une hauteur de 36 px, un texte de 13 px et un padding de 4 px / 12 px. Ajout des couleurs et des ombres vérifié ; aucune erreur JavaScript. Capture inspectée.
- Syntaxe effects-ui.js validée. Modification visuelle uniquement.

# Vérifications — 0.77.1

- Navigateur : lien Gérer les polices et libellé de la police du thème sur la même ligne ; sélecteur toujours associé à son libellé accessible. Aucune erreur JS, capture inspectée.
- Syntaxe app.js vérifiée. Modification visuelle uniquement.

# Vérifications — 0.77.0

- Réglages : 10 contrôles REST sur refus anonyme, refus d’un rôle disposant seulement de edit_theme_options, sauvegarde administrateur, découverte des préférences, exclusion du projet, rejet des valeurs invalides et conservation après refus.
- Chat 75 contrôles, intégration/export 170, Abilities 35 ; syntaxes PHP/JS vérifiées.
- Navigateur : écran WordPress des réglages, catalogue/modèle/test, sauvegarde et rechargement des préférences, accès depuis les projets, absence des panneaux IA/limites dans Général et chat compact capable de générer une proposition. Aucune erreur JS ; captures inspectées.
- Fournisseurs de test déterministes, sans appel API payant. Préférences site séparées des projets ; clés API inchangées dans les connecteurs. Les onglets Studio déjà ouverts doivent être rechargés après modification des préférences.

# Vérifications — 0.76.4

- Focus automatique natif conservé après clarification : aucun changement de valeur à l’ouverture. L’icône Effacer partage le composant des boutons de réinitialisation ; flèche extérieure alignée sur le tracé de l’en-tête.
- Suite JS inspecteur et syntaxes JS validées. Parcours navigateur sélection/effacement/ajout/gestion/transparence passé, sans erreur JS.

# Vérifications — 0.76.3

- Navigateur : absence de coche, de grand aperçu et de bouton − ; sélection, Effacer sans suppression du nuancier, ajout nommé et application de sa variable, navigation vers le nuancier et sélection de la transparence. Aucune erreur JS.
- Syntaxe JS vérifiée ; modifications visuelles, format du projet et export conservés.

# Vérifications — 0.76.2

- Navigateur : sélection et coche, effacement sans suppression de palette, création nommée et attribution atomique d’une référence palette, navigation vers le nuancier et retrait par − sans suppression du préréglage. Aucune erreur JS ; capture inspectée.
- Syntaxes design-ui.js et app.js vérifiées. Les valeurs directes historiques restent préservées ; les nouveaux choix du sélecteur utilisent des préréglages (ou transparent pour un fond).
- Modification de l’interface et du parcours local, moteur d’export conservé.

# Vérifications — 0.76.1

- Navigateur : ajout de la pastille vide sans création immédiate d’une référence, ouverture du sélecteur, définition du nom et validation, retrait de l’état provisoire et création de la pastille. Choix d’une référence dans le sélecteur compact, nom accessible et tooltip présents, survol gris clair. Aucune erreur JS, capture inspectée.
- Syntaxe JS validée. Changements de présentation et parcours locaux ; format des projets et export inchangés.

# Vérifications — 0.76.0

- Images : 42 contrôles, dont décorations sur texte et variantes, export unique des assets partagés, ciblage des titres, liens, onglets et libellés d’accordéon, conservation de margin auto et refus sur padding.
- Non-régression : intégration/export 170, effets 52, adaptation 52, sécurité 30, traduction des propositions 37. Syntaxes PHP/JS validées.
- Navigateur : panneau image replié initialement sur H1, sélection du média natif, décoration dans l’aperçu, saisie de margin auto et conservation dans le projet. Aucune erreur JS ; capture inspectée.
- Décorations de texte et de libellés configurées sur l’état normal ; boutons conservant leur réglage hover existant. Images décoratives contenues sans déformation dans une boîte carrée. Aucun rendu d’image sémantique ni constructeur de mise en page ajouté.

# Vérifications — 0.75.5

- Navigateur : bouton masqué en mode automatique, absence du sélecteur avant chargement, remplacement du bouton par la sélection, choix explicite du modèle avant test, changement de fournisseur et parcours de proposition/aperçu/application/annulation. Erreurs et repli du panneau conservés, aucune erreur JS. Capture des réglages et espacements inspectée.
- Syntaxe JS et suite JS chat passées. Modifications limitées au parcours et à la présentation de l’interface ; PHP et exports inchangés.

# Vérifications — 0.75.4

- Panneau Fournisseur rendu avec le même PanelBody WordPress que les autres panneaux de l’inspecteur ; le chevron typographique est supprimé.
- Notices d’erreur du chat espacées verticalement de 12 px.
- Syntaxe et suite JS chat vérifiées. Navigateur : ouverture/repli du panneau natif, modèles et test, génération, aperçu/application/annulation et réouverture sur erreur ; aucune erreur JS, capture inspectée. Modification visuelle ; logique de connexion et exports conservés.

# Vérifications — 0.75.3

- Interface navigateur : chargement des modèles, choix explicite et test réussi, repli à l’envoi, ouverture automatique sur diagnostic fournisseur, fermeture manuelle et maintien fermé pour une erreur de proposition. Conservation des parcours aperçu/application/annulation, références média et protection des propositions obsolètes. Aucune erreur JS ; capture inspectée.
- Syntaxe JS et suite JS chat passées. Modification limitée à la présentation et aux états de l’interface ; moteur PHP et export inchangés.
- Vérifications effectuées avec fournisseurs déterministes via le client natif WordPress, sans appels API payants.

# Vérifications — 0.75.2

- 75 contrôles chat : catalogue de modèles texte, modèle explicitement choisi, refus sans substitution d’un modèle inconnu, test minimal sans données de projet et sans proposition, quotas à zéro et crédits épuisés, permissions et diagnostics existants.
- Découverte/compatibilité des propositions : 11 contrôles ; syntaxe PHP et JS et suite JS chat validées.
- Navigateur : chargement des modèles, sélection explicite, test réussi affiché, puis génération/aperçu/application/annulation, image et modifications ciblées. Aucune erreur JS, capture inspectée.
- Fournisseurs déterministes via le SDK natif. Aucun accès aux clés ni à la configuration locale de l’utilisateur. Le test minimal est un outil de diagnostic et ne garantit pas le quota des requêtes de design complètes.

# Vérifications — 0.75.1

Environnement : WordPress 7.1.4, PHP 8.4, SQLite et Chromium.

- Chat : 68 contrôles, dont classification des exceptions réelles du SDK en erreurs réseau, délai, TLS, DNS, authentification, quota, limitation, modèle, paramètres, contexte et budget. Vérification des erreurs inconnues sans fausse cause distante, de l’absence de données brutes dans les réponses, du diagnostic REST et de la libération du verrou après échec.
- Les choix explicites de budget et délai arrivent au modèle du SDK ; les valeurs non autorisées sont refusées et les valeurs par défaut restent conservées.
- Navigateur : chaîne de génération/aperçu/application/annulation et image conservée ; contrôle des options, d’une notice d’erreur simulée sur le transport HTTP, de la conservation de la consigne et du projet sans relance automatique. Capture inspectée, sans erreur JS.
- Non-régression : traduction native 37, découverte 11, sécurité 30, intégration/export 170 ; suite JS chat et syntaxes PHP/JS passées.
- Les fournisseurs sont déterministes. Aucun appel avec la clé de l’utilisateur ni accès à son site local : le correctif facilite le diagnostic mais ne confirme pas la cause de sa panne. Les contraintes PHP/proxy et la configuration des fournisseurs restent externes.
- Les sources, tests et documentation sont inclus ; l’environnement de test, les captures, comptes et bases en sont exclus.

# Vérifications — 0.75.0

Environnement : WordPress 7.1.4, PHP 8.4, SQLite et Chromium.

- Adaptateur de propositions : 37 contrôles sur le vocabulaire natif, les conversions px/rem et unités de grille, les couleurs référencées, le rang et la taille personnalisée, les états, les panneaux, les modifications groupées et les erreurs avec chemin précis.
- Découverte : 11 contrôles sur les deux nouvelles Abilities, les schémas, la prévisualisation, l’écriture avec révision, la compatibilité historique et le refus des formats mélangés.
- Chat : 32 contrôles, dont propositions natives, contexte ciblé, sélection réelle de l’inspecteur, permissions, limites, image et fournisseurs indépendants via le SDK natif.
- Navigateur : découverte des fournisseurs, proposition/affinement, aperçu sans mutation, application/annulation, référence choisie dans la médiathèque, image, protection contre les propositions obsolètes et réduction ciblée des boutons sans modifier les titres. Capture inspectée, sans erreur JavaScript.
- Non-régression : Abilities 35, REST 10, projets 130, sécurité 30, intégration/export 170, adaptation 52, réinitialisation des chartes 60, installation/restauration 21. Suites JS chat, adaptation, historique et assets d’aperçu passées. Syntaxes PHP/JS vérifiées.
- Les tests de génération utilisent des fournisseurs locaux déterministes du SDK WordPress, pas un modèle commercial ou un petit modèle local réel. Ils vérifient le protocole et son application, sans garantir la qualité esthétique ni le respect des instructions de tout modèle.
- Le format natif reste un sous-ensemble explicitement documenté de theme.json, pas un importeur complet. Les validations du projet, exports, révisions et confirmations existants sont conservés. Aucun environnement de test ni compte inclus dans le ZIP.

# Vérifications — 0.74.0

Environnement : WordPress 7.1.4, PHP 8.4, SQLite et Chromium.

- 27 contrôles dédiés au chat : découverte de fournisseurs configurés sans fournisseur imposé, sélection explicite/automatique via le vrai SDK WordPress, génération d’une proposition sans sauvegarde, image inline et refus par un fournisseur texte seul, historique, isolation des données d’exemple, JSON/CSS dangereux, budgets, rôle système interdit, désactivation native de l’IA, verrou et endpoint REST authentifié.
- Suite JS : différences calculées depuis le brouillon, affinement d’une proposition non appliquée, valeurs nulles et chemins de palette.
- Navigateur : onglet IA, fournisseurs, génération et affinement, aperçu temporaire sans mutation, fermeture, application au brouillon et Annuler, image choisie via la médiathèque, proposition avec image, blocage après modification manuelle, affichage et absence d’erreurs JS. Captures inspectées.
- Non-régression : Abilities 35, REST Abilities 10, projets 130, sécurité 30, intégration/export 170, adaptation 52, réinitialisation des chartes 60, installation/restauration 21. Suites JS adaptation, historique et assets d’aperçu passées. Syntaxes PHP/JS vérifiées.
- Les fournisseurs de test sont des implémentations locales déterministes du SDK, dont un modèle texte uniquement. Aucun appel API payant ou test avec les identifiants du site utilisateur. Ils ne sont pas enregistrés par le plugin livré ; leur fixture est uniquement incluse explicitement par les tests.
- Le chat n’embarque ni client SDK supplémentaire, ni identifiant fournisseur. Il utilise celui de WordPress et reste indépendant de l’exposition MCP. Guides CHAT.md et AI.md inclus ; bases, configurations de test, comptes et captures exclus du ZIP.

# Vérifications — 0.73.0

Environnement : WordPress 7.1.4, PHP 8.4, SQLite et Chromium.

- 35 contrôles dédiés aux Abilities : registre natif, autorisation explicite, permissions, isolation des comptes, création/duplication, propositions sans écriture, modifications groupées, révisions obsolètes, types et champs inconnus, CSS, charte, échelle, tailles personnalisées, hiérarchie, rythme, valeurs nulles et profils/liaisons responsive.
- 10 contrôles REST : routes natives, lecture/écriture, proposition, conflit 409, refus des écritures par GET, réglage réservé à l’administrateur, révocation immédiate et refus anonyme.
- Navigateur : panneau Général → Connexion IA, activation/désactivation persistante, catalogue et appels HTTP authentifiés, proposition puis enregistrement et conflit de révision, révocation, rechargement et absence d’erreur JavaScript. Capture inspectée.
- Non-régression : projets 130, sécurité 30, intégration/export 170, adaptation 52, remise à zéro des chartes 60, installation/restauration 21. Syntaxes PHP/JS vérifiées.
- MCP Adapter n’est pas embarqué ni installé dans cet environnement. Les métadonnées d’exposition compatibles sont enregistrées ; les appels ont été vérifiés via les Abilities natives et leur API REST. La connexion à un client MCP tiers et son authentification nécessitent une configuration séparée.
- Aucun secret, environnement de test, capture ou base de données inclus dans le ZIP. Le guide AI.md explique les actions, unités, authentification et limites.

# Vérifications — 0.72.0

Environnement : WordPress 7.1.4, PHP 8.4, SQLite et Chromium. Copie de base indépendante pour le réseau multisite.

- Projets : 130 contrôles, dont refus de suppression obsolète, limite de création/duplication, édition à la limite, capacité libérée après suppression et résumés de liste.
- Multisite : 10 contrôles sur un réseau de test, migration au site principal après visite du sous-site, conservation des originaux, isolation des listes, lecture et suppression entre sites.
- Assets d’aperçu : 4 contrôles PHP et suite JS sur reconstruction, réutilisation, éviction, cache manquant et limite de 64 entrées.
- Non-régression PHP : sécurité 30, intégration/export 170, adaptation 52, layout 26, effets 52, navigation 27, réinitialisation des chartes 60, installation/restauration 21, bibliothèque de polices 23, polices intégrées 137, exemples de texte 21, niveaux de titres 18, formulaires 35.
- Suites JS : adaptation, historique, assets d’aperçu.
- Navigateur : synchronisation/déliaison responsive, annuler, sauvegarde/rechargement, cache des assets et absence d’erreurs JS. La première réponse transmet l’image ; les réponses suivantes la réutilisent ; le rechargement reconstruit le cache. Application de la charte Éditorial contemporain : Inter et EB Garamond chargées, puis aucune retransmission des cinq assets à la modification suivante.
- Syntaxes PHP/JS vérifiées. Sources, licences et tests inclus ; bases, comptes, captures et environnements de test exclus du ZIP.

# Vérifications — 0.30.0

Environnement : WordPress 7.1.4, PHP 8.4.27, SQLite pour le site de test, Chromium sans interface.

- 27 nouveaux contrôles PHP : charte Premium, fontes natives, palette et échelle, poids des titres/variantes, panneaux, interlignes cohérents avec l’unité 5 px, métadonnées, mode Mixte, retour à Standard et export sans fichiers de police. Signature identique entre PHP et JavaScript.
- Suites existantes passées : chartes 36, adaptation 41, formulaires 35, contenus 22, images/tableaux/focus 24, intégration 171, design 42, effets 52, styles de boutons 26, médias 32, projets 18, parties 23, indicateur 17, dimensions 22, préréglages/migrations 59, ombres 20, variantes 25. Suites JS et syntaxes PHP/JS vérifiées.
- Navigateur : deux cartes, sélection, annulation sans changement, application, annulation vers Standard, conservation de Lecture fluide, statut avant/après sauvegarde/rechargement et téléchargement du ZIP vérifiés. Deux colonnes sur grand écran et empilement sur petit écran ; interface sans débordement à 600 px. Aucune erreur JS ni avertissement React de clés. Captures examinées.
- Apparence : Georgia régulier pour les titres, Arial pour les paragraphes, ivoire réel dans l’aperçu, boutons bordeaux avec rayon 2 px, espaces de panneaux renforcés, et polices des accordéons vérifiés dans les styles calculés.
- Thème installé, plugin désactivé : à 375 et 2000 px, couleurs, familles, tailles, interlignes, boutons, champs et comportements natifs des onglets/accordéons correspondent à l’aperçu. Pas de débordement horizontal global. La référence 17 px devient 19,125 px en Lecture fluide à 2000 px, avec interligne 31,5 px.
- Éditeur WordPress natif : Georgia régulier, Arial, couleurs des boutons, onglets et champs du thème conservés. JSON conforme au schéma officiel 6.9 ; cinq tailles partagées ; Georgia sans fontFace ni fichier à télécharger.
- Sources et tests inclus dans le ZIP du plugin, environnement et captures de test exclus.

# Vérifications — 0.29.0

Environnement : WordPress 7.1.4, PHP 8.4.27, SQLite pour le site de test, Chromium sans interface.

- 36 contrôles dédiés aux chartes : non-application aux anciens projets, conservation des dimensions/grille/adaptation/planche/médias/noms de variantes, styles complets, couleurs réutilisables, focus des composants/variantes, métadonnées et nouveaux projets Standard. Signature vérifiée identique entre PHP et JavaScript. Suite JS : statut et annulation ciblée sans mutation.
- Toutes les suites précédentes passent : adaptation 41, formulaires 35, contenus 22, images/tableaux/focus 24, intégration 171, design 42, effets 52, styles de boutons 26, médias 32, projets 18, parties 23, indicateur 17, dimensions 22, préréglages/migrations 59, ombres 20 et variantes 25. Suites JS de profils, références, rythme et variantes passées. Syntaxe de toutes les sources PHP et JS vérifiée.
- Navigateur : ouverture du sélecteur au-dessus de la grille, annulation sans effet, application et annulation visuelle, statut Standard puis personnalisé après modification puis Standard après réapplication/sauvegarde/rechargement vérifiés. Profil Lecture fluide conservé.
- Rendu à 2000 px : Arial, boutons gris de 18 px issus d’une référence 16, contour transparent, rayons 4 px, panneaux avec padding 18 px, fonds et états actifs sobres. Focus réglable de 3 px sur onglets et accordéons vérifié dans l’aperçu. Aucune erreur JS ni avertissement React de clés ; interface sans débordement à 600 px. Captures examinées.
- Le thème exporté a été installé et le plugin désactivé. À 375 et 2000 px : typographie, palette, boutons, panneaux, adaptation et comportement natif des onglets/accordéons conservés, navigation au clavier/focus vérifiés, sans débordement horizontal global.
- L’éditeur WordPress natif charge Arial et les styles des boutons, onglets et champs du thème autonome. JSON conforme au schéma officiel 6.9 ; six couleurs et cinq tailles ; aucune police Arial ni framework Bootstrap à télécharger.
- Code source et tests inclus dans le ZIP du plugin ; environnement et captures de test exclus.

# Vérifications — 0.28.0

Environnement : WordPress 7.1.4, PHP 8.4.27, SQLite pour le site de test, Chromium sans interface.

- 41 contrôles PHP dédiés à l’adaptation : migration stable, bornes, tailles détachées, styles locaux/nommés, états, marges et padding directionnels, préservation des détails en pixels, cinq préréglages, référence de largeur indépendante, isolation du rythme Mixte, accordéons et export autonome. Suite JavaScript : profils immuables, calcul des facteurs, limites, rôles et état personnalisé.
- Suites de régression : intégration 171, formulaires 35, contenus 22, images/tableaux/focus 24, design 42, effets 52, styles de boutons 26, médias 32, projets 18, parties 23, indicateur 17, dimensions 22, préréglages/migrations 59, ombres 20 et variantes 25 passent. Suites JavaScript d’inspecteur, rythme et styles également passées. Syntaxe de toutes les sources PHP et JS vérifiée.
- Navigateur : profils Composition/Lecture/Mixte, activation automatique du suivi des espacements, état Personnalisé, taille locale modifiée, taille héritée personnalisée sans double agrandissement, espacements locaux en grille/pixels, interlignes, lecture indépendante et largeur personnalisée 1777 px vérifiés.
- À 2000 px : référence H1 40 → 45 px et interligne 48 → 54 ; bouton 20 → 22,5 et padding 16 → 18 en Lecture, bouton/padding stables en Mixte ; référence d’unité 8 → 9 en Lecture, grille principale 8 et repères titres 9 en Mixte. Bords/rayon/letter-spacing restent stables. Valeur locale du bouton portée ensuite à 24 → 27 px.
- À 1200 et 375 px : facteurs intermédiaire et minimal vérifiés. Sauvegarde/rechargement et téléchargement de l’export conservés. Le simulateur ajusté garde sa largeur CSS virtuelle ; interface sans débordement à 600 px. Aucune erreur JavaScript ni avertissement React de clés. Capture de l’interface examinée.
- Export Lecture installé, plugin désactivé : valeurs de texte/titres/composants, interlignes, padding local, rythme et largeur de lecture vérifiés à 375/1200/2000 px. Lecture maximale 768 → 816 → 864 px selon la largeur, réduite à l’espace disponible sur mobile. Pas de débordement horizontal global.
- Export Mixte installé, plugin désactivé : titres fluides, paragraphes et leurs espacements stables, boutons/listes/accordéons stables vérifiés à 375 et 2000 px.
- Éditeur WordPress natif : cinq tailles disponibles ; expressions et variables du thème chargées dans son iframe. Texte, H1 personnalisé et bouton local calculés selon la largeur réelle de l’éditeur, avec les mêmes facteurs que le site public.
- Exports des trois profils conformes au schéma officiel WordPress 6.9. L’adaptation est en CSS ; seul le script existant de calage optique du H1 est conservé. Sources et tests inclus, environnement de test exclu du ZIP du plugin.

# Vérifications — 0.27.0

Environnement : WordPress 7.1.4, PHP 8.4.27, SQLite pour le site de test, Chromium sans interface.

- 35 contrôles dédiés aux formulaires : validation des nouvelles cibles/états, références, CSS des aides/placeholder, focus de cases/radios, séparation des états, identifiants uniques, grille 8/5 px et export autonome.
- Suites existantes : intégration (171), contenus (22), images/tableaux/focus (24), design (42), effets (52), styles de boutons (26), médias (32), projets (18), parties de composants (23), indicateur (17), dimensions (22), préréglages/migrations (59), ombres (20), variantes (25) passent. Les suites JavaScript d’inspecteur, de rythme et de styles passent.
- Navigateur : clic sur labels/aides/cases, sept cibles, sélection des états, liens de palette, couleur d’accent native, placeholder, message d’erreur, focus, sauvegarde/rechargement et téléchargement du ZIP vérifiés. Aucun avertissement React de clés ni erreur JavaScript. Interface sans débordement à 375 px.
- Le thème téléchargé a été installé et activé avec le plugin désactivé. Vérification des erreurs explicites aria-invalid, de la validation native user-invalid après interaction, de l’absence de rouge initial sur le champ requis, des états readonly/disabled, du focus clavier des champs et cases, et de l’affichage sans débordement à 375 px.
- L’éditeur natif charge le CSS de formulaires du thème ; styles de labels, aides, cases et disabled vérifiés dans son iframe. Le navigateur conserve les contrôles natifs ; l’autofill n’est pas forcé par des couleurs ou hacks WebKit. Aucun automatisme d’envoi ajouté.
- JSON exporté conforme au schéma officiel 6.9 ; fonctions du thème exporté valides en PHP. Syntaxe de toutes les sources PHP et JavaScript vérifiée. Captures des formulaires examinées.
- Sources et tests inclus dans le ZIP du plugin, environnement de test exclu.

# Vérifications — 0.26.0

Environnement : WordPress 7.1.4, PHP 8.4.27, SQLite pour le site de test, Chromium sans interface.

- 24 nouveaux contrôles : validation, cibles image/tableau, héritage du focus des boutons, propriétés natives et CSS autonome. Les suites intégration (170), médias (32), effets (52), styles de boutons (26), contenus/formulaires (22) et projets (18) passent.
- Navigateur : ratio carré, rayon, texte alternatif, fond de figure, couleurs d’en-tête/lignes alternées et table-layout fixed vérifiés dans les styles calculés. Focus des liens/boutons/champs réglé, sauvegardé et retrouvé au rechargement ; export téléchargé. Aucune erreur JavaScript ni avertissement React de clés.
- Médiathèque native : sélection d’un SVG déjà autorisé dans WordPress, aperçu et export vérifiés ; original SVG présent dans assets/images. Aucun ajout de limite de format ou de poids par cette version.
- Export : JSON conforme au schéma officiel WordPress 6.9. Blocs core/image et core/table reconnus valides par le parseur Gutenberg, sans problème de validation.
- Thème installé et activé, plugin désactivé : image/tableau conservés et navigation par Tab vérifiée sur liens, boutons, input texte/email, textarea, select et submit. Contours personnalisés effectivement appliqués à :focus-visible ; cases à cocher avec focus natif.
- Pas de débordement global à 375 px sur le site public ; tableau à défilement interne. Interface sans débordement à 600 px. Captures du tableau et de l’inspecteur examinées.
- Syntaxe de tous les fichiers PHP et JavaScript vérifiée. Le ZIP du plugin contient son code source et les tests, sans environnement de test.

# Vérifications — 0.25.3

- Navigateur : alternance des icônes chaîne liée/séparée pour padding, margin et border ; état délié conservé après sauvegarde/rechargement.
- Nuanciers global et par élément : cinq préréglages, sélection et marqueur actif, modification du nom et du décalage avec mise à jour de l’élément lié, accès à la seconde couche de Contour, ajout de trois ombres et retour à la ligne vérifiés.
- Sauvegarde, reprise, export, modes None/Custom et affichage à 375 px vérifiés. Aucune erreur JavaScript ni avertissement React de clés ; capture du nuancier inspectée.
- Le ZIP exporte huit préréglages, dont le nom et les valeurs modifiés. JSON conforme au schéma officiel 6.9 ; 20 contrôles d’ombres, 170 d’intégration et suite des références passent.
- Modules PHP inchangés ; syntaxe JavaScript et intégrité du ZIP vérifiées.

# Vérifications — 0.25.2

- Navigateur : ouverture unique d’Espacements avec padding/margin immédiatement visibles et absence de boutons imbriqués pour ces deux groupes.
- Sections courtes directement visibles vérifiées : espaces du titre, valeurs exactes, espaces du séparateur, police par défaut et bords du site. Tableau des cinq tailles exportées conservé repliable.
- Valeurs exactes : trois champs alignés à droite de leurs libellés, groupe inférieur à 165 px de haut. Modifications rem/interligne/espacement appliquées à l’aperçu, sauvegardées et reprises après rechargement ; export ZIP vérifié.
- Aucun avertissement React de clés ni erreur JavaScript. Pas de débordement horizontal à 375 px. Capture des valeurs exactes inspectée.
- JSON de l’export conforme au schéma officiel 6.9 ; 170 contrôles d’intégration et suite des références passent. Modules PHP identiques à la version précédente ; syntaxe JavaScript vérifiée.

# Vérifications — 0.25.1

- Navigateur : titre et suppression alignés, texte de portée/renvois retirés, Typography sur deux colonnes (moins de 330 px de haut sur le bouton de référence), Edit/Reset de taille et graisse, line-height natif et sélection des familles de composants vérifiés.
- Contrôles directionnels : unité à droite des champs, liaison/déliaison, changement d’un côté indépendant et conversion grille 2 × 8 px → 16 px sans changement physique vérifiés.
- Suppression d’une citation, sauvegarde, rechargement et export contrôlés. Aucun avertissement React de clés ni erreur JavaScript. Pas de débordement à 600 px ou 375 px ; capture et détail typographique inspectés.
- JSON du ZIP exporté conforme au schéma officiel 6.9. 170 contrôles d’intégration, 52 d’effets, 18 de projets, suites JavaScript des références et des styles passent.
- Tous les modules PHP identiques à la version 0.25.0 : modèle, stockage et génération conservés. Syntaxe PHP/JavaScript et intégrité du ZIP vérifiées.

# Vérifications — 0.25.0

Environnement : WordPress 7.1.4, PHP 8.4, SQLite officielle, Chromium.

- Navigateur : quatre groupes généraux, cible/style/état/portée, personnalisation et rétablissement de taille sur bouton et H1, couleurs du survol, retour à l’héritage de police, accès direct à la source générale et sélection des neuf familles de composants vérifiés. Réglages de l’indicateur actif conservés.
- Sauvegarde, rechargement, reprise de sélection et export ZIP vérifiés. Aucun avertissement React de clés ni erreur JavaScript ; absence de débordement à 600 px et 375 px. Captures des deux onglets inspectées.
- Lecture seule de la planche et navigation entre les contextes : le projet reste enregistré, sans changement implicite des données.
- Suite JavaScript des références : lecture sans mutation, cascade d’état, valeurs calculées, rétablissement immuable et ciblé, isolation des styles, police racine et défaut monospace.
- 170 contrôles d’intégration, 22 de contenu/formulaires, 18 de projets, 23 de parties de composants, 17 de l’indicateur actif, suites de rythme et des sept familles de styles passés.
- JSON du véritable export conforme au schéma officiel 6.9. Aucun fichier d’inspecteur ou de contrôleur d’aperçu dans le thème exporté.
- Comparaison avec 0.24.0 : octets identiques pour le modèle, le stockage et tous les modules PHP de génération (typographie, composants, effets, images, polices, styles, mise en page et export).
- Syntaxe de tous les fichiers PHP et JavaScript vérifiée.

# Vérifications — 0.24.0

- 22 contrôles de contenu/formulaires : validation et reprise des données, schéma 6.9 et version minimale, styles communs textInput/select, bordures par côté, familles, légende, citation, code/préformaté, styles d’envoi dans le JSON/CSS et compatibilité des projets antérieurs.
- Navigateur : ajout et sélection des quatre éléments, couleurs, familles, espacement des caractères, style partagé entre champs texte/email/textarea/select, bordures, normal/survol du bouton d’envoi, sauvegarde/rechargement et export vérifiés. Aucune erreur JavaScript de l’application.
- JSON réel exporté validé avec le schéma officiel WordPress 6.9.
- Thème exporté installé, plugin désactivé : citation, code, légende, quatre types de champs et survol du bouton identiques à l’aperçu ; un seul bouton d’envoi dans le thème (la copie de survol reste propre à l’atelier). Pas de débordement à 375 px.
- Gutenberg accepte les blocs du spécimen : core/quote, core/code et les deux exemples core/html valides.
- 22 contrôles de bibliothèque de polices, dont une police utilisée uniquement par les champs embarquée dans les assets et référencée nativement dans le JSON. 170 contrôles d’intégration, 42 de design, 52 d’effets, 25 de styles de blocs et 18 de projets passent.
- Syntaxe de tous les fichiers PHP et JavaScript vérifiée.

# Vérifications — 0.23.0

Environnement : WordPress 7.1.4, PHP 8.4, SQLite officielle, Chromium.

- 18 contrôles de stockage : migration unique du brouillon, création, sauvegarde, reprise des propriétés, duplication indépendante, isolation entre utilisateurs, refus de sauvegarde obsolète, suppression confirmée, aucune recréation après suppression et identifiants/noms invalides refusés.
- Navigateur : brouillon existant récupéré avec unité 10 px, nouveau projet avec unité 8 px, ouverture, annulation du retour, enregistrement avant retour et abandon des modifications vérifiés. Copie modifiée sans affecter la source, export du thème de la copie, annulation/confirmation de suppression et persistance après rechargement vérifiés.
- Liste inspectée à 600 px : aucun débordement horizontal. Aucune erreur JavaScript de l’application. Seules des requêtes externes Gravatar échouent dans l’environnement de test.
- ZIP exporté intègre le nom du projet ouvert et un JSON lisible. Export existant inchangé : 170 contrôles d’intégration, 17 contrôles d’indicateur actif et suite de suppression des sept familles de styles passent.
- Syntaxe de tous les fichiers PHP et JavaScript vérifiée.

# Vérifications — 0.22.1

- 17 contrôles : validation, sauvegarde des propriétés, valeurs invalides refusées, indicateur limité à l’état actif des onglets, variantes nommées et CSS autonome exporté.
- Navigateur : affichage/masquage, épaisseur 6 px, couleur Accent 3, sauvegarde/rechargement, création d’une variante à 3 px et export, sans erreur JavaScript ni avertissement de clés React.
- CSS du ZIP exécuté avec le CSS natif WordPress dans une page indépendante : indicateur actif 3 px et couleur attendue ; onglet inactif sans indicateur.
- JSON exporté conforme au schéma officiel ; 170 contrôles d’intégration, 23 de parties et 25 de styles de blocs passent. Syntaxe des fichiers PHP et JavaScript modifiés vérifiée.

# Vérifications — 0.22.0

Environnement : WordPress 7.1.4, PHP 8.4.27, SQLite officielle et Chromium 145.

- Références WordPress : API register_block_style et manuel Block Style Variations, avec exemples officiels de styles pour core/heading et définition des styles via theme.json.
- 25 contrôles PHP supplémentaires : familles natives, affectations distinctes des paragraphes, style commun H1/H2, classes et attributs, variantes JSON, parties des composites, états, CSS avancé, migration, validation et retrait de l’enregistrement après suppression.
- Suite JavaScript de suppression : sept familles, retour au défaut, nettoyage des parties de composites, isolation des textes entre familles, préservation des préréglages natifs et immutabilité du projet initial.
- Interface : création et modification d’un style de chacune des sept familles, application d’un style commun à H1/H2 et d’un autre au premier paragraphe uniquement, modification des panneaux d’onglets et d’accordéons. Suppression de chaque style, retour au défaut de tous les exemples concernés, sauvegarde, rechargement et ZIP avant/après vérifiés. Aucun avertissement React de clés dupliquées ni erreur JavaScript ; capture inspectée ; pas de débordement à 600px.
- JSON avant/après conforme au schéma officiel 6.6. Aucun identifiant des styles supprimés dans les fichiers du second export.
- Thème du premier export activé et plugin désactivé : rendu des styles de titres, paragraphe et panneaux vérifié, vue 375px sans débordement. Gutenberg enregistre les sept familles de styles, et tous les blocs du spécimen sont valides.
- Régression : 170 contrôles d’intégration, 26 de boutons, 32 d’images/SVG, 42 de design, 52 d’effets, 23 de parties, 59 de tailles/migration, 22 de mise en page, 20 d’ombres et suite JavaScript de rythme passés.
- Syntaxe PHP et JavaScript vérifiée sur tous les fichiers.

# Vérifications — 0.21.1

Environnement : WordPress 7.1.4, PHP 8.4.27, SQLite officielle, Safe SVG 2.5.2 et Chromium 145.

- Sélection native wp.media : retrait de la liste MIME et des limites 8/40 Mo propres à l’atelier. Les pièces jointes reconnues comme images par WordPress sont acceptées, dont image/svg+xml ; plus de test getimagesize bloquant les SVG.
- Navigateur avec Safe SVG : import d’un vrai SVG dans la médiathèque, sélection sur séparateur, bouton et liste, rendu SVG dans l’aperçu, trois modes de séparateur, sauvegarde/rechargement et export vérifiés.
- Douze transitions Ligne/Large/Pointillés/Motif : un seul sélecteur de style et un seul panneau d’apparence à chaque étape, sans avertissement React de clés dupliquées. Inspecteur remonté proprement lors du changement de style et clés explicites des sections ; libellé du sélecteur conservé pour l’accessibilité.
- 32 contrôles d’images passés, dont quatre nouveaux contrôles de SVG : métadonnées natives acceptées, copie exacte des octets, extension svg conservée, MIME de l’aperçu.
- Régression : 170 contrôles d’intégration, 26 de boutons, 42 de design, 52 d’effets, 23 de parties de composants, 59 de tailles/migration, 22 de mise en page, 20 d’ombres et suite JavaScript de rythme.
- ZIP téléchargé conforme au schéma officiel ; fichiers SVG inclus. Thème activé avec Studio et Safe SVG désactivés : SVG des boutons/listes/séparateurs servis depuis les assets du thème, état de survol conservé, aucun débordement à 375px ; blocs valides et images résolues dans Gutenberg.
- Capture inspectée, aucune erreur JavaScript et syntaxe PHP/JavaScript vérifiée.

# Vérifications — 0.21.0

Environnement : WordPress 7.1.4, PHP 8.4.27, SQLite officielle et Chromium 145.

- 28 nouveaux contrôles : identifiants d’images et modes, fichier local, copie exacte, déduplication entre familles, aperçu isolé, références relatives, bouton/hover, puces sans répétition, séparateur répété et dimensionné sur la grille, mode inutilisé non exporté, médias manquants et chemins hors envois rejetés.
- Régression : 170 contrôles d’intégration, 26 de styles de boutons, 42 de design, 52 d’effets, 23 de parties de composants, 59 de tailles/migration, 22 de mise en page, 20 d’ombres et suite JavaScript de rythme passés.
- Navigateur : import réel d’un PNG dans la médiathèque native, réutilisation sur bouton/liste/séparateur, icône après le texte de 24px et survol de 28px, puces à 4px de décalage, création d’un style de séparateur Motif, répétition horizontale et hauteur de 6 unités (48px). Sauvegarde, rechargement, téléchargement et vue 600px vérifiés sans erreur JavaScript ; capture inspectée.
- ZIP effectivement téléchargé : theme.json conforme au schéma officiel WordPress 6.6, un seul fichier image malgré plusieurs identifiants de média contenant les mêmes octets, aucune URL d’envoi du site source dans le CSS.
- Thème activé, plugin désactivé : icône et survol, puces et séparateur conservés ; image du thème répondant HTTP 200 ; aucun débordement à 375px. Dans Gutenberg, les blocs du spécimen sont valides, le style du séparateur est enregistré et les images sont chargées depuis assets/images du thème.
- Aucun fichier de la médiathèque n’est modifié ou supprimé par les contrôles du plugin. Les images sélectionnées ne sont que lues puis copiées à l’export.
- PHP et JavaScript : syntaxe vérifiée sur tous les fichiers.

# Vérifications — 0.20.0

Environnement : WordPress 7.1.4, PHP 8.4.27, SQLite officielle et Chromium 145.

- 26 nouveaux contrôles : Contour natif, migration conservant Plein, styles nommés et références de palette, fonds transparents, marges, survol, CSS ciblé, classes et attributs des blocs, enregistrement autonome et validation des identifiants.
- Régression : 170 contrôles d’intégration, 42 de design, 52 d’effets, 23 de parties de composants, 59 de préréglages/migration et 22 de mise en page. Suite JavaScript de rythme passée.
- Navigateur : sélection Plein/Contour, rendu transparent avec bordure de 1px, création de Secondaire depuis Contour, couleurs normales/survol propres au style, plusieurs exemples avec des styles différents et isolation vis-à-vis des réglages du bouton Plein. Sauvegarde, rechargement, téléchargement du thème et absence de débordement à 600px vérifiés. Capture inspectée ; aucune erreur JavaScript.
- JSON du ZIP téléchargé validé contre le schéma officiel WordPress 6.6, incluant les variantes native outline et personnalisée mts-bouton-1.
- Thème exporté activé et plugin désactivé : couleurs normales/survol, bordure et transparence vérifiées à 1600px et 375px. Dans Gutenberg, Contour et Secondaire sont enregistrés et tous les blocs du spécimen sont valides, dont les classes is-style-outline et is-style-mts-bouton-1.
- La prévisualisation conserve désormais le conteneur natif du bouton lors du dédoublement normal/survol, pour reproduire les sélecteurs de variantes du thème autonome.
- Syntaxe PHP/JavaScript vérifiée sur tous les fichiers.

# Vérifications — 0.19.0

Environnement : WordPress 7.1.4, PHP 8.4.27, SQLite officielle, Chromium 145.

- Sept sections générales utilisent le même composant PanelBody, le même chevron et des styles calculés identiques pour taille, graisse, hauteur et marges internes des en-têtes. Aucun triangle HTML restant dans les panneaux de configuration.
- Navigateur : ouverture/repli de toutes les sections, touches Entrée et Espace, sous-sections de l’échelle, du rythme, des dimensions, des ombres et des textes ; conservation des valeurs et des états d’ouverture après repli du parent et changement de contexte. Les repères de mise en page s’affichent et se masquent avec Dimensions du site.
- Vérification des cinq familles ajoutées : boutons, liens, listes, onglets et accordéons. Replis internes des marges et bordures, couleurs, typographie, ombres et CSS avancé. Replier les réglages n’ajoute pas de modification au projet.
- Correction d’identifiants React dupliqués entre typographie et effets des textes, qui pouvaient laisser apparaître deux inspecteurs après un changement de titre.
- Téléchargement réel du thème et interface à 600px vérifiés ; aucune erreur JavaScript ; captures inspectées.
- Les fichiers de génération, de validation des projets et d’export sont identiques à la 0.18.1. 170 contrôles d’intégration PHP et suite JavaScript de rythme passent. Syntaxe PHP/JavaScript vérifiée.

# Vérifications — 0.18.1

- Référence : cinq préréglages officiels WordPress, valeurs comparées au theme.json du cœur 7.1.4 et au manuel développeur.
- 20 contrôles supplémentaires : cinq valeurs natives, couches de Contour, migration sans écrasement et sans double ajout, création et export d’une référence supplémentaire, édition de la seconde couche, filtres à plusieurs couches, validation et limite de douze.
- 170 contrôles d’intégration et 52 contrôles d’effets passés.
- Navigateur : projet 0.18.0 complété à cinq ombres sans modifier ses trois références ; ajout d’une sixième, nom Carte et flou de 30px ; sélection sur bouton et actualisation après changement global ; édition de la seconde couche Contour et rendu box-shadow/drop-shadow ; sauvegarde, rechargement et téléchargement du ZIP. Aucun message d’erreur JavaScript. Capture inspectée.
- Thème activé, plugin désactivé : ombre personnalisée réutilisable et filtre multicouche fonctionnels, interactions et mobile conservés. JSON du ZIP réel conforme au schéma officiel.
- PHP/JavaScript : syntaxe vérifiée sur les fichiers modifiés.

# Vérifications — 0.18.0

Environnement : WordPress 7.1.4, PHP 8.4.27, SQLite officielle, Chromium 145.

- Régression : 170 contrôles d’intégration, 42 de design, 23 de parties de composants, 22 de mise en page, 59 de préréglages/migration et suite JavaScript de rythme.
- 52 nouveaux contrôles : propriétés directionnelles natives, bordure haute uniquement, unités relatives/fixes, migration sans modification des anciens axes H/V, ombres référencées et personnalisées, filtres drop-shadow sans étendue, états, CSS ciblé et validation des entrées.
- Navigateur : liaison/déliaison des côtés, modification simultanée puis indépendante, conversion × unité → px sans changement visuel, bordure haute de 2px et autres côtés à 0 ; changement d’un préréglage global visible sur le bouton qui le référence ; CSS normal et survol ; brouillon invalide signalé sans remplacement de la version valide ; ombre de silhouette sur panneau d’onglet. Sauvegarde, rechargement et téléchargement vérifiés.
- H1 : marges internes et CSS avancé vérifiés dans l’aperçu. Bords du site directionnels vérifiés sur le conteneur natif à padding global.
- JSON de fixture couvrant tous les effets et JSON du ZIP effectivement téléchargé validés contre le schéma officiel WordPress.
- Thème exporté activé, plugin désactivé : padding indépendant 12/24/16/32px, bordure haute 2px, ombre native référencée après édition du préréglage, CSS de casse et opacité au survol, filtre de panneau, interactions natives des onglets/accordéons et absence de débordement à 375px.
- Captures internes inspectées ; aucun repère d’atelier exporté ni erreur JavaScript.

# Vérifications antérieures — 0.17.0

Environnement : WordPress 7.1.4, PHP 8.4.27, SQLite officielle et Chromium 145.

- 170 contrôles PHP de régression, 42 contrôles de design, 22 de mise en page et 59 de tailles/migration passés.
- 23 contrôles supplémentaires : validation des sept parties complémentaires, styles natifs, séparation des couleurs de barre et d’onglets, espacements, typographie des panneaux, préservation des anciens réglages et rejet des propriétés invalides.
- Parcours WordPress : barre compacte puis gap de 8 px, fond de barre indépendant, panneau d’onglet avec fond, padding H/V et texte de 20 px, sélection directe du second panneau, espace du conteneur, fond/padding du second panneau d’accordéon et rayon de l’élément. États ouverts conservés pendant les modifications. Sauvegarde, rechargement, téléchargement et largeur 600 px sans débordement vérifiés. Capture inspectée, aucune erreur JavaScript.
- JSON réel et projet couvrant toutes les parties validés contre le schéma officiel WordPress 6.6.
- Thème activé et plugin désactivé : onglets voisins avec gap de 8 px et alignement à gauche, clic sur le second panneau natif, fond, padding 24/16 px et texte 20 px corrects ; panneau d’accordéon avec fond/padding 16 px et élément arrondi à 8 px. Interactions natives opérationnelles, vue 375 px sans débordement ni erreur JavaScript.

Les états d’inspection sont temporaires ; ils ne modifient pas l’état initial des composants exportés. Les réglages de boîte sont exportés par partie et restent partagés pour tous les composants de ce type.

# Vérifications antérieures — 0.16.1

42 contrôles de design passés, dont migration de la marge uniforme des boutons, export horizontal et vertical séparé et rejet des valeurs négatives.

Parcours réel WordPress : les champs H et V occupent la première ligne, Avant et Après la seconde. Avec une grille de 8 px, H=4 et V=1 donnent 32 px à gauche/droite et 8 px en haut/bas dans l’aperçu. Sauvegarde/rechargement et export vérifiés. Le JSON réellement téléchargé contient 2rem horizontalement et 0.5rem verticalement et respecte le schéma officiel. Capture inspectée, aucune erreur JavaScript. Syntaxe PHP et JavaScript vérifiée.

# Vérifications antérieures — 0.16.0

Environnement : WordPress 7.1.4, PHP 8.4.27, Chromium 145 et SQLite officielle.

- 170 contrôles PHP de régression, 37 contrôles de design et 59 contrôles de préréglages/migration passés.
- 22 nouveaux contrôles : cinq identifiants d’espacement recommandés, références natives, largeurs en rem et clamp, cohérence des bornes, paramètres invalides, migration du projet, absence de reconversion du tracking en pixels, gouttière sur les exemples et absence des repères dans le thème exporté.
- Interface : panneau initialement replié ; ouverture et affichage des repères ; à 2560 px, grande largeur de 1792 px et contenu de 768 px par défaut. Changer le contenu en 50 rem donne 800 px ; changer la gouttière en Grand donne 32 px. Vue 375 px sans débordement. Sauvegarde, rechargement et téléchargement du ZIP vérifiés. Capture inspectée. Mode fixe : diminution de la largeur sous l’ancienne borne minimale et réactivation du mode fluide avec bornes cohérentes vérifiées. Les 39 blocs du spécimen restent valides dans le parseur Gutenberg.
- JSON final validé contre le schéma officiel. Le contenu de page est placé dans un conteneur pleine largeur avec mise en page interne contrainte, pour permettre les alignements larges.
- Plugin désactivé, page contenant des paragraphes, un groupe aligné large et des colonnes natives : contrôle à 320, 375, 768, 1920, 2560 et 3840 px. Pas de débordement. À 1920 px, la grande largeur atteint environ 1766 px ; à 2560 et 3840 px elle reste à 1792 px. Contenu plafonné à 800 px dans le projet testé. Gouttière des colonnes de 32 px, rythme entre paragraphes de 16 px, bords de 16 px. Aucun repère d’atelier ni erreur JavaScript.

# Vérifications antérieures — 0.15.0

Environnement : WordPress 7.1.4, PHP 8.4.27, Chromium 145 et SQLite officielle.

- 170 contrôles PHP de régression et 37 contrôles de design passés ; attentes de préréglages et de format adaptées au comportement demandé.
- 59 contrôles supplémentaires : cinq slugs constants, rapports 1,125/1,25/1,5 et références 16/20 px, rangs intermédiaires sans sixième taille, personnalisation H1 locale, légendes, migration positive/négative des anciens em et des états, absence de double conversion, export en pixels.
- Interface : tableau de cinq tailles dans Général ; passage au rapport 1,5 donnant 14/16/54/81/121,5 px. Passer l’unité de grille à 5 px ne change pas les tailles de police. H2 conserve 1,5 px d’espacement de caractères. Sauvegarde, rechargement et téléchargement du ZIP vérifiés, sans erreur JavaScript.
- ZIP réel validé contre le schéma officiel WordPress. Cinq tailles en rem, H4 intermédiaire conservé et espacement de caractères en pixels.
- Thème activé, plugin désactivé : cinq variables natives attendues, taille H4 de 36 px et espacement H2 de 1,5 px vérifiés.

# Vérifications antérieures — 0.14.2

Syntaxe PHP et JavaScript vérifiée. Les contrôles dédiés au design passent : 37 assertions, dont espacement positif/négatif, export en em pour H2 et les paragraphes, état de composant et rejet de valeur injectée.

Dans WordPress 7.1.4, vérification des sept cibles P/H1–H6 : graisse, soulignement et espacement relatif mis à jour dans l’aperçu. Contrôle de l’espacement sur les liens, boutons, listes, onglets et accordéons, puis sauvegarde, rechargement et export ZIP. Les dimensions historiques ne sont pas dupliquées. Les champs complémentaires héritent lorsqu’ils sont vides. Le theme.json téléchargé respecte le schéma officiel et contient les sept valeurs d’espacement attendues. Thème activé et plugin désactivé : graisse, décoration et espacement de H2/P ainsi que l’espacement du bouton sont vérifiés.

# Vérifications antérieures — 0.14.1

Palette déplacée après les réglages généraux de grille et de police. Cinq couleurs initiales ; les quatre couleurs existantes de la palette initiale sont conservées et complétées par Accent 3. Les palettes personnalisées d’une autre composition restent intactes.

Vérification navigateur WordPress : cinq pastilles de 28 px sur une rangée, ordre des panneaux, édition du nom et de l’hexadécimal dans le popup, propagation de la couleur aux listes qui la référencent, sauvegarde et rechargement. Contrôle à 600 px sans débordement. Capture de la palette inspectée. Syntaxe JavaScript et PHP et 32 contrôles de design passés.

Le modèle et les moteurs d’export sont inchangés ; seules la cinquième couleur initiale et la présentation de la palette évoluent.

# Vérifications antérieures — 0.14.0

Environnement : WordPress 7.1.4, PHP 8.4.27, intégration SQLite officielle, Chromium 145 sans interface. Cette version prolonge la branche 0.11.1.

## Vérifications automatiques

- Syntaxe PHP et JavaScript vérifiée ; suite de rythme JavaScript passée.
- 170 contrôles PHP de régression : le nombre inclut le nouveau fichier du thème ; attentes de format de projet adaptées à la version 8.
- 32 contrôles dédiés : migration v7, validation de la palette et des références, couleurs personnalisées, marqueurs, styles actifs, héritage explicite, contrôle des valeurs et rejet de séquences injectées, autonomie des variantes et minimum WordPress.
- theme.json final validé contre le schéma officiel WordPress 6.6 (format 3).
- Les 39 blocs du spécimen de test passent la validation du parseur Gutenberg, y compris les blocs natifs d’onglets et d’accordéons.

## Parcours réel dans WordPress

Ajout des cinq familles à la suite de la planche. Sélection contextuelle, création d’une variante Checklist, attribution d’Accent à la liste et à H1, changement d’Accent par le sélecteur natif, configuration du survol du bouton, sauvegarde et rechargement vérifiés. Les références suivent la nouvelle valeur. Les cinq exemples et la variante sont conservés. Téléchargement du ZIP réel réussi. Général reste actif à l’ouverture ; les messages de synchronisation de l’iframe ne changent plus l’onglet sans action de sélection.

Captures de l’inspecteur et de la planche de composants inspectées. Les largeurs 1050 et 600 px ne débordent pas ; correction des marges des titres de panneaux repliés sur mobile. Aucune erreur JavaScript dans le parcours.

## Thème autonome

Le thème généré depuis le projet sauvegardé est installé, activé et le plugin désactivé. Vérification des références de couleurs de H1, lien et liste, de la coche de checklist et des survols de lien/bouton. Les onglets natifs changent de panneau au clic et par clavier (focus avec les flèches puis Entrée). L’accordéon natif s’ouvre et se ferme. Le site à 375 px ne déborde pas. Aucun outil ni simulation de l’atelier n’est présent, aucune erreur JavaScript.

## Portée

Les styles des composants sont partagés par type ou variante, pas propres à chaque instance de la planche. Les réglages d’accordéon concernent le déclencheur. Les propriétés non couvertes par theme.json sont dans la feuille de composants exportée. Les coches ne sont pas des cases à cocher fonctionnelles. Les onglets natifs requièrent WordPress 7.1 ; les accordéons requièrent 6.9. Le moteur historique de typographie et le transfert des polices sont conservés.

# Vérifications antérieures — 0.11.1

Base exacte : ZIP 0.11.0 fourni par l’utilisateur. Seuls app.js, admin.css, les numéros de version et la documentation ont été modifiés. Comparaison octet pour octet : classes PHP, rythme, métriques, aperçu JS/CSS et tests identiques à la base.

## Interface

Parcours Chromium 145 avec les composants réels fournis par WordPress, sur une page de test isolée. Les réponses serveur sont simulées pour cette vérification d’interface ; aucune nouvelle validation complète de WordPress/PHP ou du thème autonome n’est revendiquée.

- Onglets Général et Élément : un seul panneau visible, tabulation et flèches gauche/droite, Début et Fin vérifiés.
- Nom, proportions, police et sélection conservés lors des changements d’onglet.
- Le message de sélection de H2 depuis l’iframe ouvre automatiquement Élément.
- L’indication de liaison est un paragraphe, sans rôle de bouton, sans tabIndex ni gestionnaire de clic. Cliquer cette information ne modifie pas la charge utile sauvegardée.
- Modifier Taille détache l’élément ; le bouton distinct de rétablissement le relie à l’échelle.
- Aucune erreur JavaScript. Pas de débordement horizontal à 1050 et 600 px.
- Capture de l’inspecteur Élément inspectée visuellement. Syntaxe JavaScript et suite existante de rythme passées.

Les vérifications antérieures ci-dessous concernent la base 0.11.0 et les versions précédentes.

# Vérifications — 0.11.0

Environnement : WordPress 7.1.4, PHP 8.4.27, SQLite via l’intégration officielle, Chromium sans interface.

## Contrôles de cette version

- Syntaxe PHP et JavaScript vérifiée.
- 169 contrôles PHP passés : cinq tailles, ordre, libellés et multiples exacts pour les bases 4, 8, 10 et 32 px ; contrôles margin/padding/blockGap activés ; choix prédéfinis WordPress désactivés ; variables CSS natives et cinq préréglages à l’origine du thème vérifiés.
- Le ZIP final de thème respecte le schéma officiel WordPress 6.6, format 3. L’export ne définit pas `spacingScale.steps: 0`, accepté par certaines versions du moteur mais rejeté par ce schéma. L’absence de cette échelle et `defaultSpacingSizes: false` permettent de conserver exactement les cinq choix du thème.

## Parcours navigateur

Les libellés **Interligne**, **Espace après**, **Taille de police (rem)**, **Interligne (× taille)** et **Espace après (× unité)** sont présents avec les valeurs attendues. Les intervalles de la planche conservent le rythme recommandé de la 0.10.0. Capture de l’inspecteur inspectée. Téléchargement du ZIP réussi sans erreur JavaScript.

## Gutenberg et export autonome

Le thème exporté est installé et activé, puis le plugin désactivé. Les réglages effectifs de Gutenberg proposent cinq préréglages : Très petit 0.5rem, Petit 1rem, Moyen 1.5rem, Grand 2rem et Très grand 4rem. La palette native par défaut est désactivée, et les marges, paddings et gaps sont activés. Le curseur natif de padding sélectionne effectivement le preset Très grand (`var:preset|spacing|rhythm-8`).

Une page publique utilisant les presets sur un groupe restitue un padding de 16 px, une marge de 32 px et un gap de 24 px, sans le plugin. La capture de Gutenberg montre les curseurs natifs.

# Vérifications antérieures — 0.10.0

Environnement : WordPress 7.1.4, PHP 8.4.27, SQLite via l’intégration officielle, Chromium sans interface.

## Contrôles de cette version

- Syntaxe PHP et JavaScript vérifiée.
- 147 contrôles d’intégration PHP passés : recommandations initiales, normalisation après changement typographique, conservation des personnalisations, migration des profils fixes ou déjà recommandés, exceptions et validation du mode.
- Suite JavaScript passée, avec transitions recommandé/personnalisé, absence de personnalisation sur une opération sans changement, conservation des valeurs manuelles et retour au rythme calculé courant.
- Accord exact entre PHP et JavaScript sur les valeurs et la signature de 12 configurations (grilles de 4, 8, 10 et 32 px ; rapports 1,125, 1,25 et 1,5).
- `theme.json` exporté validé contre le schéma officiel WordPress 6.6, format 3.

## Parcours navigateur

Le profil initial est recommandé et ses valeurs sont déjà appliquées : les neuf intervalles entre les dix blocs valent 16/16/36/12/32/16/16/16/8 px. Il n’existe plus de panneau ou de bouton de suggestions séparé. Le tableau montre les valeurs actuelles.

Passer au rapport 1,5 recalcule automatiquement les intervalles : H1 → paragraphe vaut 24 px et paragraphe → H2 vaut 76 px. Une modification manuelle de ce dernier à 80 px passe le rythme en mode personnalisé. Revenir au rapport 1,25 ne remplace pas les espacements personnalisés. Sauvegarde et rechargement les conservent.

Le bouton unique rétablit les recommandations correspondant au rapport courant. Les réglages entre paragraphes et ceux propres à un titre passent également en mode personnalisé. Le retour recommandé conserve la police et les proportions. Changer la grille en mode recommandé recalcule les espacements ; une famille serif ne détache pas le rythme. La sauvegarde du mode recommandé conserve le suivi. L’aperçu à 375 px ne déborde pas. Aucune erreur JavaScript pendant le parcours. Capture de l’interface inspectée.

## Export autonome

Le thème exporté est installé, activé et le plugin désactivé. Les dix blocs correspondent exactement à l’aperçu pour les familles, tailles, positions, hauteurs, marges, interlignes, lignes de base et calage optique. Les guides ne sont pas exportés et la vue mobile ne déborde pas.

# Vérifications antérieures — 0.9.0

Environnement : WordPress 7.1.4, PHP 8.4.27, SQLite via l’intégration officielle, Chromium sans interface.

## Contrôles de cette version

- Syntaxe PHP et JavaScript vérifiée.
- 135 contrôles d’intégration PHP et 89 assertions JavaScript passés.
- Le modèle de données, la génération du thème, l’intégration des polices, les calculs de rythme et les styles de l’aperçu sont identiques à la version 0.8.0 (comparaison des fichiers sources).

## Parcours navigateur

Les groupes de configuration générale et par élément ont des noms accessibles distincts. L’ordre général est vérifié : échelle, rythme, suggestions et police par défaut. Les suggestions sont fermées initialement ; le tableau devient visible au dépliage et l’application reste possible depuis le bouton permanent.

Après application des suggestions puis personnalisation du rapport et de H1, le bouton de réinitialisation restaure les intervalles 12/16/32/12/32/16/16/16/12 px dans la planche. Le rapport 1,2 et la famille serif propre à H1 sont conservés.

Un clic sur H2 sélectionne son inspecteur. Le bouton d’état détache sa taille et désactive le rang ; un second clic rétablit la liaison et le rang. Sauvegarde et rechargement conservent le projet.

Les valeurs de couleur calculées confirment les fonds neutres (`#f6f7f7`), le texte WordPress (`#1d2327`) et le bouton principal natif (`#3858e9` dans cette installation). Les captures de la configuration générale et de l’élément ont été inspectées. Les largeurs 1024 et 600 px ne débordent pas horizontalement ; la prévisualisation et l’inspecteur s’empilent à petite largeur. Aucun changement des repères cyan.

Le téléchargement du ZIP de thème fonctionne. Aucune erreur JavaScript pendant le parcours. Le fonctionnement autonome de l’export et l’intégration des polices sont couverts par les vérifications antérieures ci-dessous ; cette version ne modifie pas leur génération.

# Vérifications antérieures — 0.8.0

Environnement : WordPress 7.1.4, PHP 8.4.24, SQLite via l’intégration officielle, Chromium sans interface.

## Contrôles de cette version

- Syntaxe PHP et JavaScript vérifiée.
- 135 contrôles PHP : vérifications précédentes, famille globale, héritage initial de tous les niveaux, surcharges distinctes pour paragraphes et titres, retour au défaut, validation des valeurs globales et migration conservant l’apparence des brouillons.
- 20 contrôles d’intégration des polices, dont inclusion de la police globale dans le ZIP même lorsque les balises ont toutes une famille explicite.
- 89 assertions JavaScript de proportions, grille et espacements passées.
- Le `theme.json` exporté reste valide selon le schéma officiel WordPress 6.6 (format 3).

## Interface et thème autonome

Le choix global précède les réglages par élément. Changer le défaut met à jour les dix blocs hérités. De vrais clics sur H1 et un paragraphe dans la planche sélectionnent leur style : les personnalisations persistent lorsque la famille globale change. La surcharge des paragraphes n’affecte ni la racine du thème ni les titres hérités.

L’option **Police par défaut** rétablit le suivi du défaut actuel. La réinitialisation d’un niveau le relie également au défaut courant. La famille WordPress Manrope charge réellement dans l’iframe. La sauvegarde et le rechargement conservent la famille globale, les choix hérités et les personnalisations.

Un thème mixte (défaut Manrope, H1 serif) a été exporté, installé puis activé. Plugin désactivé et fichier de la bibliothèque source supprimé, les dix blocs publics correspondent exactement à l’aperçu : familles, tailles, positions, hauteurs, marges, interlignes et métriques de première ligne. Les vues à 375 px ne débordent pas ; aucun outil de conception n’est exporté. Aucune erreur JavaScript pendant ces parcours. La capture de l’interface a été inspectée.

# Vérifications antérieures — 0.7.0

Environnement : WordPress 7.1.4, PHP 8.4.24, SQLite via l’intégration officielle, Chromium sans interface. Le plugin ne dépend pas de SQLite.

## Contrôles de cette version

- Syntaxe PHP et JavaScript vérifiée.
- 120 contrôles PHP existants et 89 assertions JavaScript passés.
- 18 contrôles dédiés aux polices : installation par les routes REST natives, combinaison avec les familles système, conservation d’une plage de graisse variable, sélection et chargement, intégration exacte des octets dans le ZIP, déduplication, absence d’URL du site source, refus des chemins traversants et liens symboliques sortants, fichier manquant et conservation du brouillon après suppression d’une famille.
- `theme.json` exporté avec une police variable validé contre le schéma officiel WordPress 6.6, format version 3.

## Parcours navigateur et export

Manrope variable installée dans la bibliothèque native apparaît avec les choix système. Sa sélection pour H1 puis P charge réellement la police dans l’iframe opaque (`document.fonts`, état loaded), tandis que H2 conserve la famille système. La sauvegarde et le rechargement conservent les choix ; l’aperçu à 375 px ne déborde pas.

Le thème exporté est installé et activé. Le plugin est désactivé et le fichier de police de la bibliothèque source est supprimé. La police continue de charger depuis le dossier du thème. Les dix blocs reproduisent exactement les positions, dimensions, familles, tailles, interlignes, marges, lignes de base et calage optique de l’aperçu. L’affichage mobile et l’absence d’outils de conception dans le thème sont vérifiés. Aucune erreur JavaScript pendant les parcours.

La capture de l’interface a été inspectée. Les anciens parcours de grille, proportions et espacements sont documentés ci-dessous.

# Vérifications antérieures — 0.6.0

Environnement : WordPress 7.1.4, PHP 8.4.24, base locale SQLite via l’intégration officielle, Chromium sans interface. Le plugin ne dépend pas de SQLite.

## Contrôles automatiques

- Syntaxe de tous les fichiers PHP et JavaScript vérifiée.
- 120 contrôles PHP : validation, migrations, niveaux, valeurs d’espacement spécifiques, données de suggestion, CSS et ZIP.
- 89 assertions JavaScript : rythme, échelles, relations, tableau numérique de référence, application sans mutation, valeurs par niveau, réglages communs et détection des changements typographiques.
- theme.json exporté validé contre le schéma officiel WordPress 6.6, format version 3.

## Parcours navigateur

Le tableau présente les valeurs proposées avant tout clic. Les espacements de la 0.5 restent inchangés au départ. Après création d’un intervalle manuel de 20 px, changer le rapport à 1,5 ne l’écrase pas. Le tableau propose alors 108 px avant H1 et 24 px après ; le bouton applique réellement ces valeurs ainsi que les valeurs propres à H2 et H6.

Les changements de rang, d’interligne, de taille de référence et de grille réactivent le bouton, sans remplacer les espacements courants. Les valeurs appliquées correspondent aux résultats du tableau. Une poignée avant H2 modifie uniquement ce niveau, sans changer H3. Un réglage manuel après H2 ne change pas H1 ou H6.

La sauvegarde et le rechargement conservent les valeurs par niveau et l’état « suggestions appliquées ». Une modification manuelle réactive correctement le bouton. L’édition de l’espace avant H1 ne décale pas le premier H1, car cette règle ne s’applique que lorsqu’il suit un paragraphe.

Les intervalles restent identiques à 375 px malgré les retours à la ligne ; le spécimen ne déborde pas horizontalement. Les captures ont été inspectées et le parcours ne produit aucune erreur JavaScript.

## Export autonome

Le thème exporté a été installé, activé, puis le plugin désactivé. Les dix blocs correspondent à l’aperçu pour les positions, tailles, hauteurs, marges, interlignes, familles de polices et métriques de première ligne. Les règles distinctes par niveau sont présentes dans rhythm.css, notamment 52 px avant H1 et 16 px après H2 dans le projet manuel testé.

Le calage optique du premier H1 est conservé. Les outils de conception ne sont pas exportés. La page publique reste utilisable à 375 px, sans débordement horizontal ni erreur JavaScript.

## Limites

Les suggestions sont des heuristiques de Theme Studio, pas des règles officielles de Google ou Apple. Elles utilisent les boîtes de ligne et ne garantissent pas un résultat optimal pour tout contenu. Les relations sont évaluées entre titres et paragraphes directement adjacents d’un même conteneur.

Les réglages WordPress déjà enregistrés ou ceux de plugins tiers peuvent avoir priorité. Le calage optique du premier H1 utilise un script local sur le site public ; il ne déplace pas les textes modifiables de l’éditeur WordPress natif.
