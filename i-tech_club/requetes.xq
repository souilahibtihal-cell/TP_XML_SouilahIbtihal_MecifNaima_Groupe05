(: Q1 — Liste complète des membres avec jointure de leur catégorie :)
<membres>{
  for $m in doc("club.xml")//membre
  let $cat := doc("club.xml")//categorie[@id = $m/@categorieRef]
  return
    <membre id="{$m/@id}">
      <nomComplet>{$m/prenom/text()} {$m/nom/text()}</nomComplet>
      <email>{$m/email/text()}</email>
      <categorie>{$cat/@libelle/string()}</categorie>
    </membre>
}</membres>

,

(: Q2 — Liste des concours ordonnés par ordre chronologique :)
<listeConcours>{
  for $c in doc("club.xml")//concours
  let $cat := doc("club.xml")//categorie[@id = $c/@categorieRef]
  order by xs:date($c/@date) ascending
  return
    <concours id="{$c/@id}">
      <titre>{$c/titre/text()}</titre>
      <date>{$c/@date/string()}</date>
      <coefficient>{$c/@coefficient/string()}</coefficient>
      <categorie>{$cat/@libelle/string()}</categorie>
    </concours>
}</listeConcours>

,

(: Q3 — Calcul du score global de chaque participant (Formule : (complexite + temps) * coef) :)
<resultatsScores>{
  for $c in doc("club.xml")//concours
  let $coeff := xs:decimal($c/@coefficient)
  return
    <concours titre="{$c/titre/text()}">
      {
        for $p in $c//participant
        let $m := doc("club.xml")//membre[@id = $p/@membreRef]
        let $scoreBrut := (xs:integer($p/complexite) + xs:integer($p/tempsExecution)) * $coeff
        return
          <candidat id="{$p/@membreRef}">
            <nom>{$m/nom/text()}</nom>
            <prenom>{$m/prenom/text()}</prenom>
            <score>{round($scoreBrut * 100) div 100}</score>
          </candidat>
      }
    </concours>
}</resultatsScores>

,

(: Q4 — Extraction automatique des gagnants par concours avec gestion complète des ex-æquo :)
<vainqueurs>{
  for $c in doc("club.xml")//concours
  let $coeff := xs:decimal($c/@coefficient)
  let $scores := for $p in $c//participant 
                 return (xs:integer($p/complexite) + xs:integer($p/tempsExecution)) * $coeff
  let $scoreMax := max($scores)
  return
    <concours titre="{$c/titre/text()}" scoreMaximal="{round($scoreMax * 100) div 100}">
      {
        for $p in $c//participant
        let $m := doc("club.xml")//membre[@id = $p/@membreRef]
        let $score := (xs:integer($p/complexite) + xs:integer($p/tempsExecution)) * $coeff
        where $score = $scoreMax
        return
          <vainqueur>
            <nom>{$m/nom/text()}</nom>
            <prenom>{$m/prenom/text()}</prenom>
          </vainqueur>
      }
    </concours>
}</vainqueurs>

,

(: Q5 — Filtrage sélectif et tri alphabétique des membres d'une catégorie donnée :)
let $categorieCible := "Intelligence Artificielle"
return
<membresDeLaCategorie nom="{$categorieCible}">{
  for $m in doc("club.xml")//membre
  let $cat := doc("club.xml")//categorie[@id = $m/@categorieRef]
  where $cat/@libelle = $categorieCible
  order by $m/nom ascending, $m/prenom ascending
  return
    <membre id="{$m/@id}">
      <nom>{$m/nom/text()}</nom>
      <prenom>{$m/prenom/text()}</prenom>
      <email>{$m/email/text()}</email>
    </membre>
}</membresDeLaCategorie>