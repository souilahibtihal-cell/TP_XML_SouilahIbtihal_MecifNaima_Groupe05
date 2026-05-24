(: OPÉRATION 1 — Insertion sécurisée d'un nouveau membre complet en catégorie C2 :)
insert node
  <membre id="M012" categorieRef="C2">
    <nom>Zerrouk</nom>
    <prenom>Lyna</prenom>
    <email>l.zerrouk@club.dz</email>
  </membre>
into doc("club.xml")//membres

,

(: OPÉRATION 2 — Altération de la valeur de l'attribut coefficient du concours CO2 :)
replace value of node doc("club.xml")//concours[@id="CO2"]/@coefficient with "2.0"

,

(: OPÉRATION 3 — Suppression complète du nœud participant M003 au sein du concours CO1 :)
delete node doc("club.xml")//concours[@id="CO1"]//participant[@membreRef="M003"]