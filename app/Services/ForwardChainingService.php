<?php

namespace App\Services;

use App\Models\Gejala;
use App\Models\Penyakit;
use App\Models\Diagnosa;

class ForwardChainingService
{

  const MINIMUM_CONFIDENCE = 40;

  /**
   * Proses diagnosa menggunakan Forward Chaining
   * 
   * @param array $selectedGejalaIds Array of gejala IDs yang dipilih user
   * @param int $userId
   * @return array Result diagnosa
   */
  public function diagnose(array $selectedGejalaIds, int $userId): array
  {
    $penyakits = Penyakit::with('gejalas')->get();

    $results = [];

    foreach ($penyakits as $penyakit) {
      $ruleGejalaIds = $penyakit->gejalas->pluck('id')->toArray();

      $matchedGejalaIds = array_intersect($selectedGejalaIds, $ruleGejalaIds);
      $matchCount = count($matchedGejalaIds);
      $totalRuleGejalas = count($ruleGejalaIds);

      $confidence = $totalRuleGejalas > 0
        ? ($matchCount / $totalRuleGejalas) * 100
        : 0;

      if ($matchCount > 0 && $confidence >= self::MINIMUM_CONFIDENCE) {
        $results[] = [
          'penyakit' => $penyakit,
          'matched_count' => $matchCount,
          'total_rule_gejalas' => $totalRuleGejalas,
          'confidence' => round($confidence, 2),
          'matched_gejala_ids' => $matchedGejalaIds,
          'is_complete_match' => $matchCount === $totalRuleGejalas
        ];
      }
    }

    usort($results, function ($a, $b) {
      if ($a['is_complete_match'] && !$b['is_complete_match']) {
        return -1;
      }

      if (!$a['is_complete_match'] && $b['is_complete_match']) {
        return 1;
      }

      return $b['confidence'] <=> $a['confidence'];
    });

    $bestMatch = !empty($results) ? $results[0] : null;

    if ($bestMatch) {
      $diagnosa = Diagnosa::create([
        'user_id' => $userId,
        'gejala_ids' => $selectedGejalaIds,
        'penyakit_id' => $bestMatch['penyakit']->id,
        'confidence' => $bestMatch['confidence'],
        'matched_gejalas' => $bestMatch['matched_gejala_ids']
      ]);
    } else {
      $diagnosa = Diagnosa::create([
        'user_id' => $userId,
        'gejala_ids' => $selectedGejalaIds,
        'penyakit_id' => null,
        'confidence' => 0,
        'matched_gejalas' => []
      ]);
    }

    return [
      'diagnosa' => $diagnosa,
      'best_match' => $bestMatch,
      'all_possibilities' => $results,
      'selected_gejalas' => Gejala::whereIn('id', $selectedGejalaIds)->get()
    ];
  }

  /**
   * Get confidence level text
   */
  public function getConfidenceLevel(float $confidence): string
  {
    if ($confidence === 100) {
      return 'Sangat Yakin (100%)';
    } elseif ($confidence >= 80) {
      return 'Yakin Tinggi';
    } elseif ($confidence >= 60) {
      return 'Yakin Sedang';
    } elseif ($confidence >= 40) {
      return 'Yakin Rendah';
    } else {
      return 'Tidak Yakin';
    }
  }

  /**
   * Get minimum confidence threshold
   */
  public function getMinimumConfidence(): int
  {
    return self::MINIMUM_CONFIDENCE;
  }
}
