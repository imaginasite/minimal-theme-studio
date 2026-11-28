# Configuration du chat — 0.77.0

Les contrôles Fournisseur, Modèle, Tester la connexion et Paramètres IA sont désormais dans **Réglages → Minimal Theme Studio**. Enregistrer les réglages IA conserve ces préférences pour le site. Elles sont réservées aux administrateurs et ne sont pas des données du thème. La configuration des clés reste dans les connecteurs WordPress.

Le chat du projet conserve les échanges, références, propositions et leur application. Il affiche le fournisseur/modèle préférés et un accès aux réglages dans un nouvel onglet. Après enregistrement des préférences, recharger Studio ; enregistrer d’abord le projet s’il contient des modifications. Les descriptions des anciennes versions ci-dessous documentent l’évolution des contrôles désormais déplacés.

# Assistant de design — 0.75.3

Ouvrir un projet, puis l’onglet **IA** à droite. Décrire l’ambiance ou les ajustements souhaités et, éventuellement, joindre une image depuis la médiathèque WordPress. Le bouton **Proposer** effectue une demande au fournisseur IA.

## Format des propositions

Le chat transmet désormais un contexte ciblé et demande des fragments WordPress + réglages Studio. La couche de traduction refuse les propriétés non prises en charge avec leur chemin précis, puis utilise le moteur de validation existant. Le format précédent reste accepté. Catalogue et exemples : [DESIGN-PROTOCOL.md](DESIGN-PROTOCOL.md).

## Configuration

Le chat utilise le client IA natif de WordPress (`wp_ai_client_prompt`) et les fournisseurs enregistrés et configurés dans son registre. Aucun fournisseur n’est imposé et aucune clé API n’est stockée par Studio. WordPress 7.0+ fournit ce client ; sur une installation qui ne l’expose pas, le Studio reste utilisable et le chat indique son indisponibilité.

Le menu **Fournisseur** propose les connexions configurées. **Automatique · WordPress** laisse le client natif sélectionner un modèle compatible parmi les fournisseurs disponibles. Le fournisseur et le modèle effectivement utilisés sont indiqués sous la proposition. Une connexion configurée ne garantit pas que son modèle accepte toutes les demandes, notamment les images. Les politiques et filtres du client WordPress restent respectés.

MCP Adapter et l’interrupteur d’exposition des Abilities ne sont pas nécessaires pour le chat intégré. Ils restent utilisables séparément pour un assistant extérieur. Le sélecteur choisit un fournisseur configuré dans le contexte WordPress courant, pas une clé indépendante par projet ou par utilisateur.

## Proposition et application

1. **Proposer** renvoie une explication et des changements validés. Aucun projet n’est enregistré et aucun thème actif n’est modifié.
2. **Prévisualiser** affiche temporairement le résultat sur la planche. Les réglages du projet restent inchangés ; les éléments de cet aperçu temporaire ne sont pas éditables. **Fermer** retrouve le projet.
3. Une nouvelle consigne peut affiner la proposition encore non appliquée. La liste des changements reste calculée par rapport au projet courant, pas uniquement à la proposition précédente.
4. **Appliquer** ajoute le résultat au brouillon local en une étape d’historique. **Annuler** peut revenir en arrière.
5. **Enregistrer** conserve ensuite le projet dans WordPress. L’installation et l’export gardent leur fonctionnement habituel.

Si le projet a changé manuellement pendant ou après la génération, la proposition est signalée comme obsolète et ne peut plus être appliquée. Une nouvelle demande utilise alors le projet courant. Le chat ne persiste pas ses échanges ; un rechargement, un changement de projet ou **Nouveau** termine cette conversation.

## Images et sources

Une référence JPEG, PNG ou WebP est lue localement dans les uploads WordPress. Le chat privilégie une miniature existante ; limites de 3 Mo et 4 mégapixels pour le fichier transmis, avec les contrôles habituels du Studio sur l’original. Aucun téléchargement depuis une URL fournie par le modèle. Les SVG ne sont pas des entrées visuelles prises en charge ici ; cela ne modifie pas leur utilisation habituelle comme assets du thème.

L’image aide à proposer une palette, des proportions, une famille disponible proche et des styles de composants. Elle n’est pas ajoutée aux assets du projet ou du thème. La copie fidèle d’une mise en page n’est pas l’objectif du Studio. Cette version ne consulte pas les URL : fournir une capture pour une référence de site.

## Données envoyées et limites

Le fournisseur reçoit les réglages de design du projet, les noms des polices disponibles, les règles et unités du Studio, les échanges récents et l’image sélectionnée. Les exemples de contenu et la planche de composants sont omis du contexte. Les clés API ne sont jamais ajoutées au prompt. La facturation éventuelle dépend de votre contrat avec le fournisseur.

La réponse est traitée comme des données JSON, jamais comme du code à exécuter. Le moteur de proposition des Abilities valide les mêmes valeurs, CSS, tailles, liaisons et ressources que le Studio. L’IA n’a aucun outil d’installation, de suppression, de navigation ou d’accès arbitraire aux fichiers.

- Une génération simultanée par compte et par site, sans boucle de relance automatique.
- Consigne : 6 000 octets ; historique transmis : 32 Ko et 12 messages maximum ; interface conservant les 12 derniers messages et transmettant les 8 derniers qui tiennent dans le budget.
- Contexte textuel complet : 160 Ko ; réponse : 32 Ko, avec génération plafonnée à 2 048 tokens par défaut (4 096 ou 8 192 sur choix explicite).
- Les différences affichées sont limitées aux 30 premières ; la configuration validée complète reste celle appliquée.

Le fonctionnement a été testé avec le vrai client natif WordPress et des fournisseurs locaux déterministes, dont un limité au texte. Aucun appel à une API payante ni test avec les identifiants du site utilisateur n’a été effectué.

## Diagnostic d’une génération refusée

« Connecté » dans les réglages WordPress confirme la configuration du connecteur, pas la réussite de chaque génération. Le Studio distingue les erreurs reconnues : authentification, quota, limitation temporaire, contexte trop long, budget de sortie épuisé, délai, certificats, DNS, réseau, modèle inaccessible, paramètres incompatibles et refus du service. Les réponses non reconnues restent signalées sans diagnostic inventé.

La notice fournit un diagnostic partageable (catégorie, code WordPress reconnu, éventuel statut HTTP réellement fourni par le service). Les corps bruts, messages arbitraires, en-têtes, clés et prompts d’erreur ne sont ni retournés ni journalisés par le Studio. Les autres extensions et la configuration de journalisation de WordPress restent indépendantes.

**Paramètres IA** permet un budget explicite de 2 048, 4 096 ou 8 192 tokens. Certains modèles consomment aussi ce budget pour leur raisonnement ; l’augmenter peut augmenter le coût. Le délai reste celui de WordPress par défaut ; on peut demander 60 ou 90 secondes. Cela ne relève pas les limites PHP/proxy et n’effectue aucune relance automatique. Ces choix restent dans la session du panneau, pas dans le thème exporté.

Une installation locale peut joindre une API distante si PHP a un accès réseau sortant et des certificats CA valides. Aucune URL publique du site local ni MCP Adapter n’est nécessaire pour ce chat. Le chat ne consulte toujours pas les sites cités par URL : joindre une capture de la référence.

## Test minimal et modèle — 0.75.2

Choisir un fournisseur, puis **Charger les modèles**. Le menu Modèle affiche jusqu’à 150 modèles de génération de texte du catalogue natif. Cela ne garantit ni leur gratuité, ni leur quota effectif. Le choix explicite utilise exactement ce modèle ; un échec ne provoque pas de remplacement silencieux par un autre. Automatique conserve la sélection native WordPress.

**Tester la connexion** envoie uniquement « Reply with OK. » et une courte instruction système. Aucun design, historique ou image n’est envoyé au fournisseur. Le test utilise le quota API, avec un plafond de 2 048 tokens pour permettre le raisonnement éventuel du modèle. Il partage le verrou de génération et ne relance pas automatiquement. Il confirme une génération de texte, sans garantir les images, le JSON ni le quota d’une proposition plus volumineuse.

Un HTTP 429 non qualifié n’est plus présenté comme forcément temporaire. Les messages reconnus de quota gratuit nul et de crédits épuisés sont classés quota. Un test refusé et une proposition refusée doivent être comparés avec le même fournisseur et le même modèle.

## Panneau Fournisseur — 0.75.3

La configuration est ouverte au départ. Elle regroupe fournisseur, modèle, test, résultat, paramètres IA et accès aux connecteurs. Un test réussi garde sa notice visible ; le premier envoi replie la configuration. Une proposition réussie confirme aussi la connexion et replie le panneau. Son titre conserve le fournisseur et le modèle effectivement utilisés.

Un diagnostic fournisseur ou un échec du test ouvre la configuration. Une erreur de proposition sans diagnostic de connexion reste dans le chat. Le panneau reste ouvrable et fermable au clavier et à la souris, sans relancer de test ni perdre les réglages. Les échanges disposent d’une plus grande hauteur lorsqu’il est fermé.

## Sélection du modèle — 0.75.5

En mode fournisseur Automatique, WordPress conserve sa sélection native et le bouton de chargement des modèles est masqué. Lorsqu’un fournisseur est choisi, **Charger les modèles** apparaît à la place du sélecteur. Après chargement, ce bouton est remplacé par **Modèle → Choisir un modèle**. Il faut sélectionner un modèle avant de tester ou proposer depuis l’interface avec ce fournisseur. Changer de fournisseur efface le catalogue et le choix précédents. Une liste vide affiche une erreur et conserve le bouton pour réessayer. Les espacements internes du panneau utilisent une séparation régulière de 16 px.
