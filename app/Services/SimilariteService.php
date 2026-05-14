<?php

namespace App\Services;

use App\Models\Memoire;

class SimilariteService
{
    private array $stopwords = [
        'le', 'la', 'les', 'de', 'du', 'des', 'un', 'une', 'et', 'en',
        'est', 'que', 'qui', 'dans', 'il', 'elle', 'ils', 'elles', 'nous',
        'vous', 'ce', 'se', 'sa', 'son', 'sur', 'par', 'pour', 'au', 'aux',
        'avec', 'sans', 'ou', 'si', 'mais', 'donc', 'car', 'ni', 'comme',
        'plus', 'très', 'bien', 'aussi', 'cette', 'ces', 'mes', 'tes', 'ses',
        'notre', 'votre', 'leur', 'leurs', 'mon', 'ton', 'ma', 'ta', 'à',
        'the', 'a', 'an', 'of', 'in', 'is', 'it', 'to', 'and', 'for',
    ];

    public function calculerTFIDF(string $texte): array
    {
        $texte = mb_strtolower($texte);
        $texte = preg_replace('/[^a-zàâäéèêëîïôùûüç\s]/u', ' ', $texte);
        $tokens = preg_split('/\s+/', $texte, -1, PREG_SPLIT_NO_EMPTY);
        $tokens = array_filter($tokens, fn ($t) => strlen($t) > 2 && !in_array($t, $this->stopwords));
        $tokens = array_values($tokens);

        if (empty($tokens)) {
            return [];
        }

        $tf = array_count_values($tokens);
        $total = count($tokens);
        $tfidf = [];

        foreach ($tf as $terme => $count) {
            $tfidf[$terme] = $count / $total;
        }

        return $tfidf;
    }

    public function similariteCosinus(array $v1, array $v2): float
    {
        if (empty($v1) || empty($v2)) {
            return 0.0;
        }

        $termes = array_unique(array_merge(array_keys($v1), array_keys($v2)));
        $produit = 0.0;
        $norme1 = 0.0;
        $norme2 = 0.0;

        foreach ($termes as $terme) {
            $a = $v1[$terme] ?? 0.0;
            $b = $v2[$terme] ?? 0.0;
            $produit += $a * $b;
            $norme1  += $a * $a;
            $norme2  += $b * $b;
        }

        $denominateur = sqrt($norme1) * sqrt($norme2);

        if ($denominateur == 0) {
            return 0.0;
        }

        return $produit / $denominateur;
    }

    public function calculerSimilariteMax(Memoire $nouveau): float
    {
        $vecteurNouveau = $this->calculerTFIDF($nouveau->resume);

        if (empty($vecteurNouveau)) {
            return 0.0;
        }

        $scoreMax = 0.0;

        Memoire::publie()
            ->where('id', '!=', $nouveau->id)
            ->select('id', 'resume')
            ->each(function (Memoire $existant) use ($vecteurNouveau, &$scoreMax) {
                $vecteurExistant = $this->calculerTFIDF($existant->resume);
                $score = $this->similariteCosinus($vecteurNouveau, $vecteurExistant);
                if ($score > $scoreMax) {
                    $scoreMax = $score;
                }
            });

        return $scoreMax;
    }
}
